<?php

namespace App\Services;

use App\Models\Order;
use App\Models\tbl_order;
use App\Models\tbl_order_activity;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

class ShipmentStatusSyncService
{
    /**
     * Sync all active forward orders from Delhivery / OneDelivery.
     */
    public function syncActiveOrders(?int $limit = null): array
    {
        $summary = [
            'processed'  => 0,
            'updated'    => 0,
            'cancelled'  => 0,
            'unchanged'  => 0,
            'failed'     => 0,
            'skipped'    => 0,
            'lost'       => 0,
        ];

        $query = tbl_order::where('order_status', 1)
            ->whereNotNull('awb_no')
            ->where('awb_no', '<>', '')
            ->where(function ($q) {
                // Include in-flight shipments and wrongly marked delivered rows so Lost can be detected.
                $q->where('complete_status', 0)
                    ->orWhere('order_activity', '<', 6);
            })
            ->orderBy('order_id', 'desc');

        if ($limit !== null && $limit > 0) {
            $query->limit($limit);
        }

        foreach ($query->get() as $order) {
            $result = $this->syncForwardOrder($order);
            $key = $result['status'] ?? 'failed';
            if (!isset($summary[$key])) {
                $summary[$key] = 0;
            }
            $summary[$key]++;
            $summary['processed']++;
        }

        return $summary;
    }

    /**
     * Re-check shipped orders that may be Lost in Delhivery but not yet flagged locally.
     */
    public function syncLostCandidates(?int $limit = null): array
    {
        $summary = [
            'processed' => 0,
            'updated'   => 0,
            'lost'      => 0,
            'unchanged' => 0,
            'failed'    => 0,
            'skipped'   => 0,
        ];

        $query = tbl_order::where('order_status', 1)
            ->whereNotNull('awb_no')
            ->where('awb_no', '<>', '')
            ->where(function ($q) {
                $q->where('order_activity', 7)
                    ->orWhereIn('order_activity', [3, 4, 5])
                    ->orWhere(function ($inner) {
                        $inner->where('complete_status', 1)
                            ->where('order_activity', '<', 6);
                    });

                if (Schema::hasColumn('tbl_order', 'last_tracking_status')) {
                    $q->orWhereRaw("LOWER(COALESCE(last_tracking_status, '')) LIKE '%lost%'");
                }
                if (Schema::hasColumn('tbl_order', 'shipment_status')) {
                    $q->orWhereRaw("LOWER(COALESCE(shipment_status, '')) LIKE '%lost%'");
                }
            })
            ->orderBy('order_id', 'desc');

        if ($limit !== null && $limit > 0) {
            $query->limit($limit);
        }

        foreach ($query->get() as $order) {
            $result = $this->syncForwardOrder($order, true);
            $key = $result['status'] ?? 'failed';
            if (!isset($summary[$key])) {
                $summary[$key] = 0;
            }
            $summary[$key]++;
            $summary['processed']++;
        }

        return $summary;
    }

    /**
     * Fetch Delhivery tracking and update local order status / activity.
     */
    public function syncForwardOrder(tbl_order $order, bool $allowDeliveredRecheck = false): array
    {
        if ((int) $order->order_status !== 1) {
            return ['status' => 'skipped', 'reason' => 'not_active'];
        }

        if ((int) $order->order_activity === 7) {
            return ['status' => 'skipped', 'reason' => 'lost_order'];
        }

        $awb = trim((string) ($order->awb_no ?? ''));
        if ($awb === '') {
            return ['status' => 'skipped', 'reason' => 'no_awb'];
        }

        $isDeliveredFinal = (int) $order->complete_status === 1 && (int) $order->order_activity >= 6;
        if ($isDeliveredFinal && !$allowDeliveredRecheck) {
            return ['status' => 'skipped', 'reason' => 'already_delivered'];
        }

        $delhivery = app(DelhiveryService::class);
        $shipment  = $delhivery->trackShipmentForOrder($awb, (string) ($order->order_no ?? ''));

        if (empty($shipment)) {
            Log::warning('[ShipmentSync] no tracking data', [
                'order_id' => $order->order_id,
                'order_no' => $order->order_no ?? null,
                'awb'      => $awb,
            ]);
            return ['status' => 'failed', 'reason' => 'no_tracking'];
        }

        $statusCode = strtoupper(trim($shipment['Status']['StatusCode'] ?? ''));
        $mainStatus = strtolower(trim($shipment['Status']['Status'] ?? ''));
        $instruction = trim($shipment['Status']['Instructions'] ?? '');

        Log::info('[ShipmentSync] Delhivery tracking fetched', [
            'order_id'     => $order->order_id,
            'order_no'     => $order->order_no ?? null,
            'awb'          => $awb,
            'status_code'  => $statusCode,
            'main_status'  => $mainStatus,
            'instructions' => $instruction,
            'scan_count'   => count($shipment['Scans'] ?? []),
        ]);

        app(ReturnShipmentSyncService::class)->applyTrackingFromShipment($order, $shipment);

        $trackingPayload = ['ShipmentData' => [['Shipment' => $shipment]]];

        $trackingCancel = $delhivery->getCancellationReason($shipment);
        $cancelReason = $delhivery->resolveCancellationForActiveOrder(
            $shipment,
            $awb,
            (string) ($order->order_no ?? ''),
            (int) $order->order_activity
        );

        if ($cancelReason !== null && $trackingCancel === null) {
            Log::info('[ShipmentSync] portal cancellation detected via Delhivery probe', [
                'order_id' => $order->order_id,
                'order_no' => $order->order_no ?? null,
                'awb'      => $awb,
                'reason'   => $cancelReason,
                'activity' => (int) $order->order_activity,
            ]);
            $shipment = $delhivery->trackShipmentForOrder($awb, (string) ($order->order_no ?? ''));
            if (!empty($shipment)) {
                $trackingPayload = ['ShipmentData' => [['Shipment' => $shipment]]];
            }
        }

        if ($cancelReason !== null) {
            $cancelled = $this->markCancelledFromDelhivery($order, $trackingPayload, $cancelReason);
            return [
                'status'   => $cancelled ? 'cancelled' : 'unchanged',
                'order_id' => $order->order_id,
                'awb'      => $awb,
                'reason'   => $cancelReason,
            ];
        }

        $tracking = $delhivery->resolveForwardTracking($shipment);
        $stepId   = (int) ($tracking['stepId'] ?? 1);
        $current  = (int) $order->order_activity;
        $isLost   = !empty($tracking['isLost']) || $stepId === 7;

        $updateData = ['one_delevery_res' => $trackingPayload];
        $changed    = false;

        $mainStatus = ucfirst(trim($shipment['Status']['Status'] ?? ''));
        $instruction = trim($shipment['Status']['Instructions'] ?? '');

        if ($isLost && (int) $order->order_activity !== 7) {
            $updateData['order_activity']    = 7;
            $updateData['complete_status']   = 0;
            if (Schema::hasColumn('tbl_order', 'last_tracking_status')) {
                $updateData['last_tracking_status'] = 'Lost';
            }
            if (Schema::hasColumn('tbl_order', 'shipment_status')) {
                $updateData['shipment_status'] = $mainStatus !== '' ? $mainStatus : 'Lost';
            }
            if (Schema::hasColumn('tbl_order', 'shipment_remark')) {
                $updateData['shipment_remark'] = $instruction !== '' ? $instruction : 'Shipment lost';
            }
            if (Schema::hasColumn('tbl_order', 'last_tracking_time') && !empty($tracking['statusTime'])) {
                $times = $tracking['statusTime'];
                krsort($times);
                $latest = reset($times);
                if ($latest) {
                    $updateData['last_tracking_time'] = $latest;
                }
            }
            $changed = true;
            $this->recordLostActivity((int) $order->order_id);
        } elseif ($stepId > $current && $stepId <= 6) {
            $updateData['order_activity'] = $stepId;
            $changed = true;

            if ($stepId >= 6) {
                $updateData['complete_status'] = 1;
            }

            $this->recordForwardActivities((int) $order->order_id, $current, $stepId);
        } else {
            // Always refresh stored Delhivery payload even when step unchanged
            tbl_order::where('order_id', $order->order_id)->update(['one_delevery_res' => $trackingPayload]);
        }

        if ($changed) {
            tbl_order::where('order_id', $order->order_id)->update($updateData);
            Log::info('[ShipmentSync] order activity updated', [
                'order_id'  => $order->order_id,
                'awb'       => $awb,
                'from_step' => $current,
                'to_step'   => $stepId,
            ]);

            return [
                'status'   => $isLost ? 'lost' : 'updated',
                'order_id' => $order->order_id,
                'step'     => $isLost ? 7 : $stepId,
            ];
        }

        return [
            'status'   => 'unchanged',
            'order_id' => $order->order_id,
            'step'     => $current,
        ];
    }

    /**
     * Build query scope for Lost Order tab (activity 7 + tracking columns).
     */
    public static function lostOrderScope($query)
    {
        return $query->where(function ($q) {
            $q->where('order_activity', 7);

            if (Schema::hasColumn('tbl_order', 'last_tracking_status')) {
                $q->orWhereRaw("LOWER(COALESCE(last_tracking_status, '')) LIKE '%lost%'");
            }
            if (Schema::hasColumn('tbl_order', 'shipment_status')) {
                $q->orWhereRaw("LOWER(COALESCE(shipment_status, '')) LIKE '%lost%'");
            }
        });
    }

    /**
     * Mark order cancelled when Delhivery / OneDelivery shows cancellation.
     */
    public function markCancelledFromDelhivery(tbl_order $order, $trackingPayload = null, string $reason = 'Cancelled on Delhivery'): bool
    {
        $cancelledOrderId = null;

        try {
            $cancelled = (bool) DB::transaction(function () use ($order, $trackingPayload, $reason, &$cancelledOrderId) {
                $locked = tbl_order::where('order_id', $order->order_id)->lockForUpdate()->first();

                if (!$locked || (int) $locked->order_status !== 1) {
                    return false;
                }

                if ((int) $locked->complete_status === 1 || (int) $locked->order_activity >= 6) {
                    return false;
                }

                $cancelActivity = $this->resolveCancellationActivity($locked);

                $updateData = [
                    'cancel_id'       => $this->generateCancelId(),
                    'cancel_date'     => now(),
                    'order_status'    => 2,
                    'order_activity'  => $cancelActivity,
                    'complete_status' => 0,
                    'cancel_reason'   => $reason,
                ];

                if ($trackingPayload !== null) {
                    $updateData['one_delevery_res'] = $trackingPayload;
                }

                $locked->update($updateData);
                $this->recordCancellationActivities((int) $locked->order_id, $cancelActivity);

                app(InventoryService::class)->restoreFromOrder($locked->fresh());

                $cancelledOrderId = (int) $locked->order_id;

                Log::info('[ShipmentSync] order cancelled from Delhivery', [
                    'order_id'       => $locked->order_id,
                    'order_no'       => $locked->order_no ?? null,
                    'awb'            => $locked->awb_no,
                    'order_status'   => 2,
                    'order_activity' => $cancelActivity,
                    'reason'         => $reason,
                ]);

                return true;
            });

            if ($cancelled && $cancelledOrderId) {
                $fresh = Order::find($cancelledOrderId);
                if ($fresh && !$this->isCodOrder($fresh)) {
                    app(OrderActivityService::class)->syncStatus2($fresh);
                }
            }

            return $cancelled;
        } catch (\Exception $e) {
            Log::error('[ShipmentSync] cancel from Delhivery failed', [
                'order_id' => $order->order_id,
                'error'    => $e->getMessage(),
            ]);

            return false;
        }
    }

    /**
     * Cancellation activity step for tbl_order.order_activity (order_status = 2).
     * COD → step 2 (Order Cancelled), prepaid → step 1 (Cancellation Requested).
     */
    private function resolveCancellationActivity(tbl_order $order): int
    {
        if ($this->isCodOrder($order)) {
            return 2;
        }

        return 1;
    }

    private function isCodOrder($order): bool
    {
        $payment = strtolower(trim((string) ($order->payment_mode ?? '')));

        return in_array($payment, ['cod', 'cash on delivery', 'cash on delevery'], true);
    }

    private function recordCancellationActivities(int $orderId, int $targetStep): void
    {
        for ($step = 1; $step <= $targetStep; $step++) {
            $exists = tbl_order_activity::where('order_id', $orderId)
                ->where('order_type', 2)
                ->where('order_status', $step)
                ->exists();

            if (!$exists) {
                tbl_order_activity::insert([
                    'order_id'     => $orderId,
                    'order_type'   => 2,
                    'order_status' => $step,
                    'datetime'     => now(),
                ]);
            }
        }
    }

    private function recordForwardActivities(int $orderId, int $fromStep, int $toStep): void
    {
        for ($step = $fromStep + 1; $step <= $toStep; $step++) {
            $exists = tbl_order_activity::where('order_id', $orderId)
                ->where('order_type', 1)
                ->where('order_status', $step)
                ->exists();

            if (!$exists) {
                tbl_order_activity::insert([
                    'order_id'     => $orderId,
                    'order_type'   => 1,
                    'order_status' => $step,
                    'datetime'     => now(),
                ]);
            }
        }
    }

    private function recordLostActivity(int $orderId): void
    {
        $exists = tbl_order_activity::where('order_id', $orderId)
            ->where('order_type', 1)
            ->where('order_status', 7)
            ->exists();

        if (!$exists) {
            tbl_order_activity::insert([
                'order_id'     => $orderId,
                'order_type'   => 1,
                'order_status' => 7,
                'datetime'     => now(),
            ]);
        }
    }

    private function generateCancelId(): string
    {
        $prefix    = 'CANCEL';
        $lastOrder = tbl_order::whereNotNull('cancel_id')
            ->orderBy('order_id', 'desc')
            ->first();

        $number = 1;
        if ($lastOrder && $lastOrder->cancel_id) {
            $number = (int) str_replace($prefix, '', $lastOrder->cancel_id) + 1;
        }

        return $prefix . str_pad((string) $number, 4, '0', STR_PAD_LEFT);
    }
}
