<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use App\Models\tbl_order;

class OneDeliveryService
{
    protected $baseUrl;
    protected $apiKey;

    public function __construct()
    {
        // Default to Delhivery tracking API endpoint; can override with ONEDELIVERY_API_URL
        $this->baseUrl = env('ONEDELIVERY_API_URL', 'https://track.delhivery.com/api/v1/packages/json/');
        $this->apiKey = env('ONEDELIVERY_SECRET', null);
    }

    /**
     * Fetch live status from Delhivery or Razorpay based on order_status
     * and update tbl_order.order_activity accordingly.
     *
     * order_status = 1 (Placed)      → Delhivery forward AWB (steps 1-6)
     * order_status = 2 (Cancelled)   → Razorpay refund check (steps 2-3)
     * order_status = 3 (Replacement) → Delhivery reverse pickup_awb_no (steps 14-15)
     *                                  + Delhivery forward replacement_forward_awb (steps 18-20)
     * order_status = 4 (Return)      → Delhivery reverse pickup_awb_no (steps 23-24)
     *
     * @param  tbl_order  $order
     * @return array|null  Raw API response or null on failure
     */
    public function trackShipment(tbl_order $order)
    {
        try {
            $orderId = $order->order_id;
            $status  = (int) $order->order_status;

            \Log::info('trackShipment START', ['order_id' => $orderId, 'order_status' => $status]);

            // ──────────────────────────────────────────────────────────────────
            // STATUS 1 — Order Placed
            // Fetch forward delivery tracking from Delhivery using awb_no
            // Step map: X-UCI→1, FMPUR-101/DTUP-203→2, X-PPOM→3,
            //           transit→4, out for delivery→5, delivered→6
            // ──────────────────────────────────────────────────────────────────
            if ($status === 1) {

                $awb = trim($order->awb_no ?? '');
                if (empty($awb)) {
                    \Log::info('trackShipment: no AWB for placed order', ['order_id' => $orderId]);
                    return null;
                }

                $response = Http::timeout(20)->get(
                    rtrim($this->baseUrl, '/') . '/?waybill=' . urlencode($awb)
                );

                if (!$response->successful()) {
                    \Log::error('trackShipment HTTP error', ['order_id' => $orderId, 'awb' => $awb, 'status' => $response->status()]);
                    return null;
                }

                $data = $response->json();

                if (!isset($data['ShipmentData'][0]['Shipment'])) {
                    \Log::error('trackShipment: shipment structure missing', ['order_id' => $orderId, 'awb' => $awb]);
                    return $data;
                }

                $shipment   = $data['ShipmentData'][0]['Shipment'];
                $delhivery  = app(DelhiveryService::class);

                $cancelReason = $delhivery->resolveCancellationForActiveOrder(
                    $shipment,
                    $awb,
                    (string) ($order->order_no ?? ''),
                    (int) $order->order_activity
                );

                if ($cancelReason !== null) {
                    app(ShipmentStatusSyncService::class)->markCancelledFromDelhivery(
                        $order,
                        $data,
                        $cancelReason
                    );
                    return $data;
                }

                $statusCode = strtoupper($shipment['Status']['StatusCode'] ?? '');
                $mainStatus = strtolower($shipment['Status']['Status']     ?? '');

                $latestStep = null;
                if ($statusCode === 'X-UCI')                               $latestStep = 1;
                elseif (in_array($statusCode, ['FMPUR-101', 'DTUP-203'])) $latestStep = 2;
                elseif ($statusCode === 'X-PPOM')                          $latestStep = 3;
                elseif (str_contains($mainStatus, 'transit'))              $latestStep = 4;
                elseif (str_contains($mainStatus, 'out for delivery'))     $latestStep = 5;
                elseif ($mainStatus === 'dispatched' || str_contains($mainStatus, 'dispatched')) $latestStep = 5;
                elseif ($mainStatus === 'delivered')                       $latestStep = 6;

                \Log::info('trackShipment: placed order step', ['order_id' => $orderId, 'awb' => $awb, 'step' => $latestStep]);

                if ($latestStep !== null && (int) $order->order_activity < $latestStep) {
                    $updateData = [
                        'order_activity'   => $latestStep,
                        'one_delevery_res' => json_encode($data),
                    ];
                    if ($latestStep >= 6) {
                        $updateData['complete_status'] = 1;
                    }
                    tbl_order::where('order_id', $orderId)->update($updateData);
                    $this->_recordActivity($orderId, 1, $latestStep);
                    \Log::info('trackShipment: placed order updated', ['order_id' => $orderId, 'step' => $latestStep]);
                }

                return $data;

            // ──────────────────────────────────────────────────────────────────
            // STATUS 2 — Order Cancelled
            // Fetch Razorpay payment to check refund_status
            // Step map: partial/null→2 (Refund Processing), full→3 (Refund Completed)
            // COD orders are skipped (no Razorpay payment)
            // ──────────────────────────────────────────────────────────────────
            } elseif ($status === 2) {

                $isCod = in_array(
                    strtolower(trim($order->payment_mode ?? '')),
                    ['cod', 'cash on delivery', 'cash on delevery'],
                    true
                );
                if ($isCod) {
                    \Log::info('trackShipment: COD cancelled order, skipping Razorpay', ['order_id' => $orderId]);
                    return null;
                }

                $paymentId = trim($order->razorpay_payment_id ?? '');
                if (empty($paymentId)) {
                    \Log::info('trackShipment: no Razorpay payment ID for cancelled order', ['order_id' => $orderId]);
                    return null;
                }

                $rzpKey    = env('RAZORPAY_KEY',    'rzp_live_SHtyD4S2cSRnDE');
                $rzpSecret = env('RAZORPAY_SECRET', 'AF3yDHOboDsb2j85PbsMRkEX');

                $response = Http::withBasicAuth($rzpKey, $rzpSecret)
                    ->timeout(30)
                    ->get("https://api.razorpay.com/v1/payments/{$paymentId}");

                if (!$response->successful()) {
                    \Log::error('trackShipment: Razorpay fetch failed', [
                        'order_id'    => $orderId,
                        'payment_id'  => $paymentId,
                        'http_status' => $response->status(),
                    ]);
                    return null;
                }

                $payment      = $response->json();
                $refundStatus = strtolower($payment['refund_status'] ?? '');
                $amount       = (int) ($payment['amount']          ?? 0);
                $amtRefunded  = (int) ($payment['amount_refunded'] ?? 0);

                $fullyRefunded = ($refundStatus === 'full') || ($amount > 0 && $amtRefunded >= $amount);
                $step = $fullyRefunded ? 3 : 2;

                \Log::info('trackShipment: cancelled order Razorpay', [
                    'order_id'      => $orderId,
                    'refund_status' => $refundStatus,
                    'step'          => $step,
                ]);

                if ((int) $order->order_activity < $step) {
                    tbl_order::where('order_id', $orderId)->update([
                        'order_activity'       => $step,
                        'refund_status'        => $fullyRefunded ? 2 : 1,
                        'refund_response_data' => json_encode($payment),
                    ]);
                    $this->_recordActivity($orderId, 2, $step);
                    \Log::info('trackShipment: cancelled order updated', ['order_id' => $orderId, 'step' => $step]);
                }

                return $payment;

            // ──────────────────────────────────────────────────────────────────
            // STATUS 3 — Order Replacement
            // Two-leg Delhivery tracking:
            //   Leg A (reverse) pickup_awb_no     → PU=14, DL=15
            //   Leg B (forward) replacement_forward_awb → transit=18, OFD=19, delivered=20
            // ──────────────────────────────────────────────────────────────────
            } elseif ($status === 3) {

                $token      = env('DELHIVERY_API_TOKEN');
                $curActivity = (int) $order->order_activity;

                // Leg A: Reverse pickup — old product picked up from customer
                $reverseAwb = trim($order->pickup_awb_no ?? '');
                if (!empty($reverseAwb) && $curActivity < 15) {
                    $response = Http::timeout(20)
                        ->withHeaders(['Authorization' => 'Token ' . $token])
                        ->get(rtrim($this->baseUrl, '/') . '/?waybill=' . urlencode($reverseAwb));

                    if ($response->successful()) {
                        $data       = $response->json();
                        $shipment   = $data['ShipmentData'][0]['Shipment'] ?? null;
                        $statusType = strtoupper(trim($shipment['Status']['StatusType'] ?? ''));

                        $reverseMap = ['PU' => 14, 'DL' => 15];
                        $step       = $reverseMap[$statusType] ?? null;

                        \Log::info('trackShipment: replacement reverse leg', [
                            'order_id'   => $orderId,
                            'awb'        => $reverseAwb,
                            'statusType' => $statusType,
                            'step'       => $step,
                        ]);

                        if ($step !== null && $curActivity < $step) {
                            tbl_order::where('order_id', $orderId)->update([
                                'order_activity'            => $step,
                                'reverse_delivery_response' => json_encode($data),
                            ]);
                            $this->_recordActivity($orderId, 3, $step);
                            $curActivity = $step;
                            \Log::info('trackShipment: replacement reverse updated', ['order_id' => $orderId, 'step' => $step]);
                        }
                    }
                }

                // Leg B: Forward shipment — new product sent to customer
                $forwardAwb = trim($order->replacement_forward_awb ?? '');
                if (!empty($forwardAwb) && $curActivity < 20) {
                    $response = Http::timeout(20)->get(
                        rtrim($this->baseUrl, '/') . '/?waybill=' . urlencode($forwardAwb)
                    );

                    if ($response->successful()) {
                        $data       = $response->json();
                        $shipment   = $data['ShipmentData'][0]['Shipment'] ?? null;
                        $mainStatus = strtolower($shipment['Status']['Status'] ?? '');

                        $step = null;
                        if (str_contains($mainStatus, 'transit'))              $step = 18;
                        elseif (str_contains($mainStatus, 'out for delivery')) $step = 19;
                        elseif ($mainStatus === 'delivered')                   $step = 20;

                        \Log::info('trackShipment: replacement forward leg', [
                            'order_id' => $orderId,
                            'awb'      => $forwardAwb,
                            'step'     => $step,
                        ]);

                        if ($step !== null && $curActivity < $step) {
                            $updateData = [
                                'order_activity'   => $step,
                                'one_delevery_res' => json_encode($data),
                            ];
                            if ($step >= 20) {
                                $updateData['complete_status'] = 1;
                            }
                            tbl_order::where('order_id', $orderId)->update($updateData);
                            $this->_recordActivity($orderId, 3, $step);
                            \Log::info('trackShipment: replacement forward updated', ['order_id' => $orderId, 'step' => $step]);
                        }

                        return $data;
                    }
                }

                return null;

            // ──────────────────────────────────────────────────────────────────
            // STATUS 4 — Order Return
            // Fetch reverse tracking from Delhivery using pickup_awb_no
            // Step map: PU→23 (Picked Up from customer), DL→24 (Received at WH)
            // ──────────────────────────────────────────────────────────────────
            } elseif ($status === 4) {

                $awb   = trim($order->pickup_awb_no ?? '');
                $token = env('DELHIVERY_API_TOKEN');

                if (empty($awb)) {
                    \Log::info('trackShipment: no pickup AWB for return order', ['order_id' => $orderId]);
                    return null;
                }

                $response = Http::timeout(20)
                    ->withHeaders(['Authorization' => 'Token ' . $token])
                    ->get(rtrim($this->baseUrl, '/') . '/?waybill=' . urlencode($awb));

                if (!$response->successful()) {
                    \Log::error('trackShipment: return tracking HTTP error', [
                        'order_id' => $orderId,
                        'awb'      => $awb,
                        'status'   => $response->status(),
                    ]);
                    return null;
                }

                $data       = $response->json();
                $shipment   = $data['ShipmentData'][0]['Shipment'] ?? null;
                $statusType = strtoupper(trim($shipment['Status']['StatusType'] ?? ''));

                $activityMap = ['PU' => 23, 'DL' => 24];
                $step        = $activityMap[$statusType] ?? null;

                \Log::info('trackShipment: return order status', [
                    'order_id'   => $orderId,
                    'awb'        => $awb,
                    'statusType' => $statusType,
                    'step'       => $step,
                ]);

                if ($step !== null && (int) $order->order_activity < $step) {
                    tbl_order::where('order_id', $orderId)->update([
                        'order_activity'            => $step,
                        'reverse_delivery_response' => json_encode($data),
                    ]);
                    $this->_recordActivity($orderId, 4, $step);
                    \Log::info('trackShipment: return order updated', ['order_id' => $orderId, 'step' => $step]);
                }

                return $data;

            }

            \Log::info('trackShipment: unhandled order_status', ['order_id' => $orderId, 'order_status' => $status]);
            return null;

        } catch (\Exception $e) {
            \Log::error('trackShipment EXCEPTION', [
                'order_id' => $order->order_id ?? null,
                'message'  => $e->getMessage(),
            ]);
            return null;
        }
    }

    /**
     * Insert a row into tbl_order_activity only if not already recorded
     * for this order_id + order_type + order_status combination.
     */
    private function _recordActivity(int $orderId, int $orderType, int $step): void
    {
        $exists = \App\Models\tbl_order_activity::where('order_id', $orderId)
            ->where('order_type', $orderType)
            ->where('order_status', $step)
            ->exists();

        if (!$exists) {
            \App\Models\tbl_order_activity::insert([
                'order_id'     => $orderId,
                'order_type'   => $orderType,
                'order_status' => $step,
                'datetime'     => \Carbon\Carbon::now(),
            ]);
        }
    }

    /**
     * Track a REVERSE (return) shipment from Delhivery using the pickup AWB.
     * Maps Delhivery StatusType to order_activity values:
     *   OFP → Out for Pickup    (no DB change)
     *   IT  → In Transit        (no DB change)
     *   PU  → Picked Up         → order_activity = 23
     *   DL  → Delivered to WH   → order_activity = 24
     *
     * @param  string  $awb       Reverse pickup AWB (tbl_order.pickup_awb_no)
     * @param  int     $order_id  The return order's order_id
     * @return array|null         Raw Delhivery JSON or null on failure
     */
    public function trackReturnShipment(string $awb, int $order_id)
    {
        try {
            $awb   = trim($awb);
            $token = env('DELHIVERY_API_TOKEN');

            \Log::info('trackReturnShipment START', ['awb' => $awb, 'order_id' => $order_id]);

            // Call Delhivery tracking API with Authorization header
            $response = \Illuminate\Support\Facades\Http::timeout(20)
                ->withHeaders(['Authorization' => 'Token ' . $token])
                ->get('https://track.delhivery.com/api/v1/packages/json/?waybill=' . urlencode($awb));

            \Log::info('trackReturnShipment HTTP response', [
                'awb'        => $awb,
                'order_id'   => $order_id,
                'http_status'=> $response->status(),
            ]);

            if (!$response->successful()) {
                \Log::error('trackReturnShipment HTTP error', [
                    'awb'    => $awb,
                    'status' => $response->status(),
                    'body'   => $response->body(),
                ]);
                return null;
            }

            $data = $response->json();

            if (empty($data['ShipmentData'][0]['Shipment'])) {
                \Log::error('trackReturnShipment: shipment structure missing', [
                    'awb'  => $awb,
                    'data' => $data,
                ]);
                return $data;
            }

            $shipment   = $data['ShipmentData'][0]['Shipment'];
            $statusType = strtoupper(trim($shipment['Status']['StatusType'] ?? ''));

            \Log::info('trackReturnShipment StatusType detected', [
                'awb'        => $awb,
                'order_id'   => $order_id,
                'statusType' => $statusType,
            ]);

            // Map Delhivery StatusType → order_activity
            // OFP / IT → no change (awaiting or in transit)
            // PU       → 23 (Picked Up from customer)
            // DL       → 24 (Delivered / Received at Warehouse)
            $activityMap = [
                'PU' => 23,
                'DL' => 24,
            ];

            if (!array_key_exists($statusType, $activityMap)) {
                \Log::info('trackReturnShipment: no activity update for status', [
                    'awb'        => $awb,
                    'statusType' => $statusType,
                ]);
                return $data;
            }

            $newActivity = $activityMap[$statusType];

            // Fetch current order to avoid going backwards
            $order = tbl_order::where('order_id', $order_id)->first();
            if (!$order) {
                \Log::error('trackReturnShipment: order not found', ['order_id' => $order_id]);
                return $data;
            }

            if ((int) $order->order_activity >= $newActivity) {
                \Log::info('trackReturnShipment: activity already at or beyond target, skipping', [
                    'order_id' => $order_id,
                    'current'  => $order->order_activity,
                    'target'   => $newActivity,
                ]);
                return $data;
            }

            // Update tbl_order
            tbl_order::where('order_id', $order_id)->update([
                'order_activity'            => $newActivity,
                'reverse_delivery_response' => json_encode($data),
            ]);

            // Insert tbl_order_activity (skip if already recorded for this step)
            $alreadyExists = tbl_order_activity::where('order_id', $order_id)
                ->where('order_status', $newActivity)
                ->exists();

            if (!$alreadyExists) {
                tbl_order_activity::insert([
                    'order_id'     => $order_id,
                    'order_type'   => 4,
                    'order_status' => $newActivity,
                    'datetime'     => \Carbon\Carbon::now(),
                ]);
            }

            \Log::info('trackReturnShipment: DB updated', [
                'awb'          => $awb,
                'order_id'     => $order_id,
                'new_activity' => $newActivity,
            ]);

            return $data;

        } catch (\Exception $e) {
            \Log::error('trackReturnShipment EXCEPTION', [
                'awb'      => $awb,
                'order_id' => $order_id,
                'message'  => $e->getMessage(),
            ]);
            return null;
        }
    }
}
