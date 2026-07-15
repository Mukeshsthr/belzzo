<?php

namespace App\Services;

use App\Models\Order;
use App\Models\tbl_order;
use App\Models\tbl_order_activity;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class OrderActivityService
{
    private string $delhiveryToken;
    private string $razorpayKey;
    private string $razorpaySecret;

    public function __construct()
    {
        $this->delhiveryToken = (string) env('ONEDELIVERY_SECRET', env('DELHIVERY_API_TOKEN', ''));
        $this->razorpayKey    = (string) env('RAZORPAY_KEY', '');
        $this->razorpaySecret = (string) env('RAZORPAY_SECRET', '');
    }

    // ─────────────────────────────────────────────────────────────────
    // PUBLIC SYNC METHODS
    // ─────────────────────────────────────────────────────────────────

    /**
     * order_status = 1 — Normal Delivery (Delhivery forward AWB)
     */
    public function syncStatus1(Order $order): void
    {
        $awb = $this->awb($order);
        Log::info('[OrderSync] status1 START', $this->ctx($order, ['awb' => $awb]));

        if ($awb === '') {
            Log::info('[OrderSync] status1: no AWB — skip', $this->ctx($order));
            return;
        }

        $shipment = app(DelhiveryService::class)->trackShipmentForOrder(
            $awb,
            (string) ($order->order_no ?? '')
        );
        if (empty($shipment)) {
            Log::warning('[OrderSync] status1: Delhivery fetch failed/empty', $this->ctx($order, ['awb' => $awb]));
            return;
        }

        $delhivery = app(DelhiveryService::class);
        $cancelReason = $delhivery->resolveCancellationForActiveOrder(
            $shipment,
            $awb,
            (string) ($order->order_no ?? ''),
            (int) $order->order_activity
        );

        if ($cancelReason !== null) {
            app(ShipmentStatusSyncService::class)->markCancelledFromDelhivery(
                tbl_order::where('order_id', $order->order_id)->first(),
                ['ShipmentData' => [['Shipment' => $shipment]]],
                $cancelReason
            );
            return;
        }

        $tracking   = $delhivery->resolveForwardTracking($shipment);
        $latestStep = $tracking['stepId'];

        Log::info('[OrderSync] status1: step resolved', $this->ctx($order, [
            'awb'              => $awb,
            'statusCode'       => $tracking['statusCode'],
            'mainStatus'       => $tracking['status'],
            'latestStep'       => $latestStep,
            'current_activity' => (int) $order->order_activity,
        ]));

        if ($latestStep >= 1) {
            $this->updateStep($order, $latestStep, $latestStep >= 6);
        }
    }

    /**
     * order_status = 2 — Cancelled
     */
    public function syncStatus2(Order $order): void
    {
        Log::info('[OrderSync] status2 START', $this->ctx($order, [
            'payment_mode'     => $order->payment_mode ?? $order->payment_type ?? null,
            'current_activity' => (int) $order->order_activity,
        ]));

        if ($this->isCod($order)) {
            $targetStep = 2;
            $current    = (int) $order->order_activity;

            if ($current > $targetStep) {
                $this->forceCancellationStep($order, $targetStep);
            } elseif ($current < $targetStep) {
                $this->updateStep($order, $targetStep);
            }

            Log::info('[OrderSync] status2: COD branch', $this->ctx($order, [
                'targetStep' => $targetStep,
                'current'    => $current,
            ]));
            return;
        }

        $paymentId = trim((string) $order->razorpay_payment_id);
        if ($paymentId === '') {
            Log::info('[OrderSync] status2: no Razorpay payment id — set step 1', $this->ctx($order));
            $this->updateStep($order, 1);
            return;
        }

        $refundStatus = $this->fetchRazorpayRefund($paymentId, (int) $order->order_id);

        $latestStep = 1;
        if ($refundStatus !== null) {
            if (in_array($refundStatus, ['pending', 'processing'], true)) {
                $latestStep = 2;
            } elseif (in_array($refundStatus, ['processed', 'full', 'completed', 'refunded'], true)) {
                $latestStep = (int) $order->order_activity >= 3 ? 4 : 3;
            }
        }

        Log::info('[OrderSync] status2: Razorpay resolved', $this->ctx($order, [
            'payment_id'   => $paymentId,
            'refundStatus' => $refundStatus,
            'latestStep'   => $latestStep,
        ]));

        $this->updateStep($order, $latestStep);
    }

    /**
     * order_status = 3 — Replacement
     */
    public function syncStatus3(Order $order): void
    {
        $latestStep = null;
        Log::info('[OrderSync] status3 START', $this->ctx($order, [
            'pickup_awb'             => $order->pickup_awb_no ?? null,
            'replacement_forward_awb'=> $order->replacement_forward_awb ?? null,
            'current_activity'       => (int) $order->order_activity,
        ]));

        $returnAwb = trim((string) ($order->pickup_awb_no ?? ''));
        if ($returnAwb !== '') {
            $d = $this->fetchDelhivery($returnAwb, $order->order_id, true);
            if ($d !== null) {
                $st = $d['statusType'];
                $ms = $d['mainStatus'];
                if ($st === 'PU' || str_contains($ms, 'picked up')) {
                    $latestStep = 14;
                } elseif ($st === 'DL' || $ms === 'delivered') {
                    $latestStep = 15;
                }
                Log::info('[OrderSync] status3: reverse leg', $this->ctx($order, [
                    'awb'        => $returnAwb,
                    'statusType' => $st,
                    'mainStatus' => $ms,
                    'step'       => $latestStep,
                ]));
            }
        }

        $forwardAwb = trim((string) ($order->replacement_forward_awb ?? ''));
        if ($forwardAwb !== '') {
            $d = $this->fetchDelhivery($forwardAwb, $order->order_id);
            if ($d !== null) {
                $fms = $d['mainStatus'];
                $forwardStep = null;
                if (str_contains($fms, 'transit') || str_contains($fms, 'out for delivery')) {
                    $forwardStep = 17;
                } elseif ($fms === 'delivered') {
                    $forwardStep = 18;
                }
                if ($forwardStep !== null) {
                    $latestStep = max((int) $latestStep, $forwardStep);
                }
                Log::info('[OrderSync] status3: forward leg', $this->ctx($order, [
                    'awb'        => $forwardAwb,
                    'mainStatus' => $fms,
                    'step'       => $forwardStep,
                ]));
            }
        }

        if ($latestStep !== null) {
            $this->updateStep($order, (int) $latestStep, $latestStep >= 18);
        } else {
            Log::info('[OrderSync] status3: no step update', $this->ctx($order));
        }
    }

    /**
     * order_status = 4 — Return
     */
    public function syncStatus4(Order $order): void
    {
        $latestStep = null;
        Log::info('[OrderSync] status4 START', $this->ctx($order, [
            'pickup_awb'       => $order->pickup_awb_no ?? null,
            'current_activity' => (int) $order->order_activity,
        ]));

        $awb = trim((string) ($order->pickup_awb_no ?? ''));
        if ($awb !== '') {
            $d = $this->fetchDelhivery($awb, $order->order_id, true);
            if ($d !== null) {
                $st = $d['statusType'];
                $ms = $d['mainStatus'];
                if ($st === 'PU' || str_contains($ms, 'picked up')) {
                    $latestStep = 23;
                } elseif ($st === 'DL' || $ms === 'delivered') {
                    $latestStep = 24;
                }
                Log::info('[OrderSync] status4: reverse pickup', $this->ctx($order, [
                    'awb'        => $awb,
                    'statusType' => $st,
                    'mainStatus' => $ms,
                    'step'       => $latestStep,
                ]));
            }
        } else {
            Log::info('[OrderSync] status4: no pickup AWB', $this->ctx($order));
        }

        $paymentId = trim((string) $order->razorpay_payment_id);
        if ($paymentId !== '') {
            $refundStatus = $this->fetchRazorpayRefund($paymentId, (int) $order->order_id);
            if ($refundStatus !== null) {
                if (in_array($refundStatus, ['pending', 'processing'], true)) {
                    $latestStep = max((int) $latestStep, 25);
                } elseif (in_array($refundStatus, ['processed', 'full', 'completed', 'refunded'], true)) {
                    $latestStep = max((int) $latestStep, 26);
                }
                Log::info('[OrderSync] status4: refund status', $this->ctx($order, [
                    'payment_id'   => $paymentId,
                    'refundStatus' => $refundStatus,
                    'step'         => $latestStep,
                ]));
            }
        }

        if ($latestStep !== null) {
            $this->updateStep($order, (int) $latestStep);
        } else {
            Log::info('[OrderSync] status4: no step update', $this->ctx($order));
        }
    }

    // ─────────────────────────────────────────────────────────────────
    // PRIVATE HELPERS
    // ─────────────────────────────────────────────────────────────────

    private function mapForwardDeliveryStep(string $statusCode, string $mainStatus): ?int
    {
        if ($statusCode === 'X-UCI') {
            return 1;
        }
        if (in_array($statusCode, ['FMPUR-101', 'DTUP-203'], true)) {
            return 2;
        }
        if ($statusCode === 'X-PPOM') {
            return 3;
        }
        if (str_contains($mainStatus, 'transit')) {
            return 4;
        }
        if (str_contains($mainStatus, 'out for delivery')) {
            return 5;
        }
        if ($mainStatus === 'delivered') {
            return 6;
        }

        return null;
    }

    /**
     * Fetch Delhivery tracking for an AWB.
     */
    private function fetchDelhivery(string $awb, ?int $orderId = null, bool $reverse = false): ?array
    {
        Log::info('[OrderSync] fetchDelhivery START', [
            'order_id'  => $orderId,
            'awb'       => $awb,
            'reverse'   => $reverse,
            'has_token' => $this->delhiveryToken !== '',
        ]);

        try {
            // Forward shipments: reuse working DelhiveryService (Authorization header).
            if (!$reverse) {
                $shipment = app(DelhiveryService::class)->trackShipment($awb);
                if (empty($shipment)) {
                    Log::warning('[OrderSync] fetchDelhivery: DelhiveryService returned empty', [
                        'order_id' => $orderId,
                        'awb'      => $awb,
                    ]);
                    return null;
                }

                $parsed = [
                    'statusCode' => strtoupper($shipment['Status']['StatusCode'] ?? ''),
                    'mainStatus' => strtolower($shipment['Status']['Status'] ?? ''),
                    'statusType' => strtoupper($shipment['Status']['StatusType'] ?? ''),
                ];

                Log::info('[OrderSync] fetchDelhivery OK (forward)', [
                    'order_id' => $orderId,
                    'awb'      => $awb,
                    'parsed'   => $parsed,
                ]);

                return $parsed;
            }

            // Reverse pickup AWBs need Authorization header.
            $url = 'https://track.delhivery.com/api/v1/packages/json/?waybill=' . urlencode($awb);
            $request = Http::timeout(20);
            if ($this->delhiveryToken !== '') {
                $request = $request->withHeaders(['Authorization' => 'Token ' . $this->delhiveryToken]);
            }

            $resp = $request->get($url);

            Log::info('[OrderSync] fetchDelhivery HTTP (reverse)', [
                'order_id'    => $orderId,
                'awb'         => $awb,
                'http_status' => $resp->status(),
            ]);

            if (!$resp->successful()) {
                Log::warning('[OrderSync] fetchDelhivery HTTP error', [
                    'order_id'    => $orderId,
                    'awb'         => $awb,
                    'http_status' => $resp->status(),
                    'body'        => substr((string) $resp->body(), 0, 500),
                ]);
                return null;
            }

            $json     = $resp->json();
            $shipment = $json['ShipmentData'][0]['Shipment'] ?? null;
            if (empty($shipment)) {
                Log::warning('[OrderSync] fetchDelhivery: empty shipment payload', [
                    'order_id'      => $orderId,
                    'awb'           => $awb,
                    'response_keys' => is_array($json) ? array_keys($json) : [],
                ]);
                return null;
            }

            $parsed = [
                'statusCode' => strtoupper($shipment['Status']['StatusCode'] ?? ''),
                'mainStatus' => strtolower($shipment['Status']['Status'] ?? ''),
                'statusType' => strtoupper($shipment['Status']['StatusType'] ?? ''),
            ];

            Log::info('[OrderSync] fetchDelhivery OK (reverse)', [
                'order_id' => $orderId,
                'awb'      => $awb,
                'parsed'   => $parsed,
            ]);

            return $parsed;
        } catch (\Exception $e) {
            Log::warning('[OrderSync] fetchDelhivery exception', [
                'order_id' => $orderId,
                'awb'      => $awb,
                'error'    => $e->getMessage(),
            ]);
            return null;
        }
    }

    /**
     * Fetch Razorpay refund status from payment + refunds endpoints.
     */
    private function fetchRazorpayRefund(string $paymentId, ?int $orderId = null): ?string
    {
        Log::info('[OrderSync] fetchRazorpayRefund START', [
            'order_id'   => $orderId,
            'payment_id' => $paymentId,
            'has_keys'   => $this->razorpayKey !== '' && $this->razorpaySecret !== '',
        ]);

        if ($this->razorpayKey === '' || $this->razorpaySecret === '') {
            Log::error('[OrderSync] fetchRazorpayRefund: missing Razorpay credentials', ['order_id' => $orderId]);
            return null;
        }

        try {
            $paymentResp = Http::withBasicAuth($this->razorpayKey, $this->razorpaySecret)
                ->timeout(30)
                ->get("https://api.razorpay.com/v1/payments/{$paymentId}");

            Log::info('[OrderSync] fetchRazorpayRefund payment HTTP', [
                'order_id'    => $orderId,
                'payment_id'  => $paymentId,
                'http_status' => $paymentResp->status(),
            ]);

            if ($paymentResp->successful()) {
                $payment = $paymentResp->json();
                $refundStatus = strtolower((string) ($payment['refund_status'] ?? ''));
                $amount       = (int) ($payment['amount'] ?? 0);
                $amtRefunded  = (int) ($payment['amount_refunded'] ?? 0);

                if ($refundStatus === 'full' || ($amount > 0 && $amtRefunded >= $amount)) {
                    Log::info('[OrderSync] fetchRazorpayRefund: payment fully refunded', [
                        'order_id'     => $orderId,
                        'refundStatus' => 'processed',
                    ]);
                    return 'processed';
                }
                if ($amtRefunded > 0 || in_array($refundStatus, ['partial', 'pending'], true)) {
                    return 'processing';
                }
            }

            $refundResp = Http::withBasicAuth($this->razorpayKey, $this->razorpaySecret)
                ->timeout(30)
                ->get("https://api.razorpay.com/v1/payments/{$paymentId}/refunds");

            if (!$refundResp->successful()) {
                Log::error('[OrderSync] fetchRazorpayRefund HTTP error', [
                    'order_id'    => $orderId,
                    'payment_id'  => $paymentId,
                    'http_status' => $refundResp->status(),
                ]);
                return null;
            }

            $status = $refundResp->json()['items'][0]['status'] ?? null;
            $status = $status !== null ? strtolower((string) $status) : null;

            Log::info('[OrderSync] fetchRazorpayRefund OK', [
                'order_id'     => $orderId,
                'payment_id'   => $paymentId,
                'refundStatus' => $status,
            ]);

            return $status;
        } catch (\Exception $e) {
            Log::error('[OrderSync] fetchRazorpayRefund exception', [
                'order_id'   => $orderId,
                'payment_id' => $paymentId,
                'error'      => $e->getMessage(),
            ]);
            return null;
        }
    }

    /**
     * Update order_activity only if newStep is strictly greater than current.
     */
    private function updateStep(Order $order, int $newStep, bool $markComplete = false): void
    {
        $current     = (int) $order->order_activity;
        $orderStatus = (int) $order->order_status;

        if ($newStep <= $current) {
            Log::info('[OrderSync] updateStep: skipped (not advancing)', $this->ctx($order, [
                'current' => $current,
                'newStep' => $newStep,
            ]));
            return;
        }

        $updateData = ['order_activity' => $newStep];
        if ($markComplete) {
            $updateData['complete_status'] = 1;
        }

        $updated = Order::where('order_id', $order->order_id)->update($updateData);
        $order->order_activity = $newStep;

        $sequences = [
            1 => [1, 2, 3, 4, 5, 6],
            2 => [1, 2, 3, 4],
            3 => [11, 12, 13, 14, 15, 16, 17, 18],
            4 => [19, 20, 21, 22, 23, 24, 25, 26],
        ];
        $now      = Carbon::now('Asia/Kolkata');
        $sequence = $sequences[$orderStatus] ?? [$newStep];
        $inserted = 0;

        foreach ($sequence as $step) {
            if ($step > $current && $step <= $newStep) {
                $exists = tbl_order_activity::where('order_id', $order->order_id)
                    ->where('order_type', $orderStatus)
                    ->where('order_status', $step)
                    ->exists();

                if (!$exists) {
                    tbl_order_activity::insert([
                        'order_id'     => $order->order_id,
                        'order_type'   => $orderStatus,
                        'order_status' => $step,
                        'datetime'     => $now,
                    ]);
                    $inserted++;
                }
            }
        }

        Log::info('[OrderSync] updateStep: DB updated', $this->ctx($order, [
            'from'            => $current,
            'to'              => $newStep,
            'rows_updated'    => $updated,
            'activity_insert' => $inserted,
            'mark_complete'   => $markComplete,
            'ts'              => $now->toDateTimeString(),
        ]));
    }

    private function awb(Order $order): string
    {
        return trim((string) ($order->awb_no ?? $order->awb_number ?? ''));
    }

    /**
     * Reset cancellation activity when forward-delivery step was left on tbl_order.
     */
    private function forceCancellationStep(Order $order, int $targetStep): void
    {
        Order::where('order_id', $order->order_id)->update(['order_activity' => $targetStep]);
        $order->order_activity = $targetStep;

        for ($step = 1; $step <= $targetStep; $step++) {
            $exists = tbl_order_activity::where('order_id', $order->order_id)
                ->where('order_type', 2)
                ->where('order_status', $step)
                ->exists();

            if (!$exists) {
                tbl_order_activity::insert([
                    'order_id'     => $order->order_id,
                    'order_type'   => 2,
                    'order_status' => $step,
                    'datetime'     => Carbon::now('Asia/Kolkata'),
                ]);
            }
        }

        Log::info('[OrderSync] forceCancellationStep', $this->ctx($order, [
            'targetStep' => $targetStep,
        ]));
    }

    private function isCod(Order $order): bool
    {
        $pt = strtolower(trim((string) ($order->payment_mode ?? '')));
        return in_array($pt, ['cod', 'cash on delivery', 'cash on delevery'], true);
    }

    private function ctx(Order $order, array $extra = []): array
    {
        return array_merge([
            'order_id'       => $order->order_id,
            'order_status'   => $order->order_status,
            'order_activity' => $order->order_activity,
        ], $extra);
    }
}
