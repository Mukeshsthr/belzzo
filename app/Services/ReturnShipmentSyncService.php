<?php

namespace App\Services;

use App\Models\tbl_order;
use Illuminate\Support\Facades\Log;

class ReturnShipmentSyncService
{
    /** order_status = 4 is a customer return; 3 is replacement (handled on replacement page). */
    public const RETURN_ORDER_STATUS = 4;

    public const REPLACEMENT_ORDER_STATUS = 3;

    /**
     * Sync return / RTO tracking for forward AWBs and return reverse pickups only.
     */
    public function syncAllOrders(?int $limit = null): array
    {
        $this->cleanupReplacementReturnFlags();

        $summary = [
            'processed' => 0,
            'updated'   => 0,
            'returns'   => 0,
            'rto'       => 0,
            'failed'    => 0,
            'skipped'   => 0,
        ];

        $forwardQuery = tbl_order::whereNotNull('awb_no')
            ->where('awb_no', '<>', '')
            ->orderBy('order_id', 'desc');

        // Only sync reverse pickup for actual return orders (not replacements)
        $reverseQuery = tbl_order::where('order_status', self::RETURN_ORDER_STATUS)
            ->whereNotNull('pickup_awb_no')
            ->where('pickup_awb_no', '<>', '')
            ->orderBy('order_id', 'desc');

        if ($limit !== null && $limit > 0) {
            $forwardQuery->limit($limit);
            $reverseQuery->limit($limit);
        }

        foreach ($forwardQuery->get() as $order) {
            $this->accumulateSummary($summary, $this->syncForwardOrder($order));
        }

        foreach ($reverseQuery->get() as $order) {
            $this->accumulateSummary($summary, $this->syncReversePickupOrder($order));
        }

        return $summary;
    }

    /**
     * Remove return-tab flags incorrectly set on replacement orders.
     */
    public function cleanupReplacementReturnFlags(): int
    {
        $cleared = 0;

        $cleared += tbl_order::where('order_status', self::REPLACEMENT_ORDER_STATUS)
            ->where('is_return', 1)
            ->update(['is_return' => 0]);

        $cleared += tbl_order::where('order_status', self::REPLACEMENT_ORDER_STATUS)
            ->where('return_type', 'Customer Return')
            ->update(['return_type' => null]);

        if ($cleared > 0) {
            Log::info('[ReturnSync] cleared return flags from replacement orders', ['count' => $cleared]);
        }

        return $cleared;
    }

    public function syncForwardOrder(tbl_order $order): array
    {
        return $this->syncOrder($order);
    }

    public function syncOrder(tbl_order $order): array
    {
        $awb = trim((string) ($order->awb_no ?? ''));
        if ($awb === '') {
            return ['status' => 'skipped', 'reason' => 'no_awb'];
        }

        $delhivery = app(DelhiveryService::class);
        $shipment  = $delhivery->trackShipmentForOrder($awb, (string) ($order->order_no ?? ''));

        if (empty($shipment)) {
            Log::warning('[ReturnSync] no forward tracking data', [
                'order_id' => $order->order_id,
                'awb'      => $awb,
            ]);

            return ['status' => 'failed', 'reason' => 'no_tracking'];
        }

        return $this->applyTrackingFromShipment($order, $shipment, false);
    }

    /**
     * Sync Delhivery reverse pickup — only for order_status = 4 (customer return).
     */
    public function syncReversePickupOrder(tbl_order $order): array
    {
        if ((int) $order->order_status !== self::RETURN_ORDER_STATUS) {
            return ['status' => 'skipped', 'reason' => 'not_return_order'];
        }

        $pickupAwb = trim((string) ($order->pickup_awb_no ?? ''));
        if ($pickupAwb === '') {
            return ['status' => 'skipped', 'reason' => 'no_pickup_awb'];
        }

        $delhivery = app(DelhiveryService::class);
        $shipment  = $delhivery->trackShipment($pickupAwb);

        if (empty($shipment)) {
            Log::warning('[ReturnSync] no reverse pickup tracking data', [
                'order_id'   => $order->order_id,
                'pickup_awb' => $pickupAwb,
            ]);

            return ['status' => 'failed', 'reason' => 'no_tracking'];
        }

        return $this->applyTrackingFromShipment($order, $shipment, true);
    }

    public function applyTrackingFromShipment(tbl_order $order, array $shipment, bool $isReversePickup = false): array
    {
        if ($isReversePickup && (int) $order->order_status !== self::RETURN_ORDER_STATUS) {
            return ['status' => 'skipped', 'reason' => 'replacement_not_return'];
        }

        $delhivery = app(DelhiveryService::class);
        $returnData = $isReversePickup
            ? $delhivery->resolveReversePickupTracking($shipment)
            : $delhivery->resolveReturnTracking($shipment);

        $trackingPayload = ['ShipmentData' => [['Shipment' => $shipment]]];

        $updateData = [
            'shipment_status'      => $returnData['shipment_status'],
            'shipment_status_code' => $returnData['shipment_status_code'],
            'shipment_remark'      => $returnData['shipment_remark'],
            'last_tracking_status' => $returnData['last_tracking_status'],
            'last_tracking_time'   => $returnData['last_tracking_time'],
        ];

        if ($isReversePickup) {
            $updateData['reverse_delivery_response'] = $trackingPayload;
        } else {
            $updateData['one_delevery_res'] = $trackingPayload;
        }

        $countsAsCustomerReturn = false;

        if ($returnData['is_return'] || $returnData['is_rto']) {
            if ($returnData['is_return'] && (!$isReversePickup || (int) $order->order_status === self::RETURN_ORDER_STATUS)) {
                $updateData['is_return']   = 1;
                $updateData['return_type'] = 'Customer Return';
                $countsAsCustomerReturn = (int) $order->order_status === self::RETURN_ORDER_STATUS;
            }
            if ($returnData['is_rto']) {
                $updateData['is_rto']      = 1;
                $updateData['return_type'] = 'RTO';
            }

            if ($returnData['return_status']) {
                $updateData['return_status'] = $returnData['return_status'];
            }
            if ($returnData['return_reason']) {
                $updateData['return_reason'] = $returnData['return_reason'];
            }
            if ($returnData['rto_reason']) {
                $updateData['rto_reason'] = $returnData['rto_reason'];
            }
            if ($returnData['return_requested_at'] && empty($order->return_requested_at)) {
                $updateData['return_requested_at'] = $returnData['return_requested_at'];
            }
            if ($returnData['return_completed_at']) {
                $updateData['return_completed_at'] = $returnData['return_completed_at'];
            }
            if ($returnData['rto_date']) {
                $updateData['rto_date'] = $returnData['rto_date'];
            }
        }

        $changed = $this->hasMeaningfulChanges($order, $updateData);

        tbl_order::where('order_id', $order->order_id)->update($updateData);

        Log::info('[ReturnSync] tracking applied', [
            'order_id'       => $order->order_id,
            'order_status'   => $order->order_status,
            'awb'            => $isReversePickup ? $order->pickup_awb_no : $order->awb_no,
            'reverse_pickup' => $isReversePickup,
            'return_type'    => $returnData['return_type'],
            'return_status'  => $returnData['return_status'],
            'is_return'      => $countsAsCustomerReturn,
            'is_rto'         => $returnData['is_rto'],
            'changed'        => $changed,
        ]);

        return [
            'status'      => $changed ? 'updated' : 'unchanged',
            'order_id'    => $order->order_id,
            'is_return'   => $countsAsCustomerReturn,
            'is_rto'      => $returnData['is_rto'],
            'return_type' => $returnData['return_type'],
        ];
    }

    private function accumulateSummary(array &$summary, array $result): void
    {
        $key = $result['status'] ?? 'failed';
        if (!isset($summary[$key])) {
            $summary[$key] = 0;
        }
        $summary[$key]++;
        $summary['processed']++;

        if (!empty($result['is_return'])) {
            $summary['returns']++;
        }
        if (!empty($result['is_rto'])) {
            $summary['rto']++;
        }
    }

    private function hasMeaningfulChanges(tbl_order $order, array $updateData): bool
    {
        $watch = [
            'shipment_status', 'shipment_status_code', 'return_status',
            'return_type', 'is_return', 'is_rto', 'last_tracking_status',
        ];

        foreach ($watch as $field) {
            if (!array_key_exists($field, $updateData)) {
                continue;
            }
            $old = $order->{$field};
            $new = $updateData[$field];
            if ((string) $old !== (string) $new) {
                return true;
            }
        }

        return false;
    }
}
