<?php

namespace App\Services;

use App\Models\tbl_order;
use App\Models\tbl_order_activity;
use Carbon\Carbon;
use Illuminate\Support\Collection;

/**
 * Builds order progress timelines for admin + customer views.
 * Syncs live status from Delhivery One Delivery before display.
 */
class OrderTimelineService
{
    private const FORWARD_LABELS = [
        'Order Placed',
        'Ready for Shipment',
        'Picked Up',
        'In Transit',
        'Out for Delivery',
        'Delivered',
    ];

    public function syncAndRefresh(tbl_order $order): tbl_order
    {
        $hasTrackable = trim((string) ($order->awb_no ?? '')) !== ''
            || trim((string) ($order->pickup_awb_no ?? '')) !== ''
            || trim((string) ($order->replacement_forward_awb ?? '')) !== '';

        if ($hasTrackable) {
            app(ShipmentStatusSyncService::class)->syncOrder($order);
        }

        return tbl_order::where('order_id', $order->order_id)->first() ?? $order;
    }

    /**
     * @param  object|array|null  $refundInfo  Razorpay refund/payment object for prepaid cancellations
     */
    public function build(tbl_order $order, $refundInfo = null, ?object $orderRefundInfo = null): array
    {
        $orderType = (int) $order->order_status;
        $delhivery = app(DelhiveryService::class);

        $orderActivities = $this->loadActivities((int) $order->order_id, $this->activityOrderType($orderType));

        $awb     = trim((string) ($order->awb_no ?? ''));
        $shipment = null;
        if ($awb !== '') {
            $shipment = $delhivery->trackShipmentForOrder($awb, (string) ($order->order_no ?? ''));
        }

        $cancelScan = $this->extractCancelScan($shipment, $order, $delhivery);

        if ($orderType === 2) {
            $cancelActivities = $this->loadActivities((int) $order->order_id, 2);
            if ($refundInfo === null && $orderRefundInfo !== null) {
                $refundInfo = $orderRefundInfo;
            }
            $built = $this->buildCancellationTimeline($order, $cancelActivities, $cancelScan, $refundInfo);

            return array_merge($built, [
                'awb'              => $awb ?: null,
                'status'           => $built['timelineSteps'][$built['currentStepIndex'] - 1] ?? 'Cancelled',
                'orderActivities'  => $cancelActivities,
                'cancelScan'       => $cancelScan,
                'refundInfo'       => $built['refundInfo'] ?? $refundInfo,
                'latestScan'       => null,
                'PromisedDeliveryDate' => '',
            ]);
        }

        if ($orderType === 3) {
            $orderActivities = $this->enrichReplacementActivities($order, $orderActivities, $delhivery);

            return [
                'timelineSteps'        => [],
                'currentStepIndex'     => 0,
                'statusTime'           => [],
                'locations'            => [],
                'status'               => $this->replacementStatusLabel((int) $order->order_activity),
                'awb'                  => $awb ?: null,
                'orderActivities'      => $orderActivities,
                'cancelScan'           => null,
                'refundInfo'           => $refundInfo,
                'latestScan'           => null,
                'PromisedDeliveryDate' => '',
            ];
        }

        if ($orderType === 4) {
            $orderActivities = $this->enrichReturnActivities($order, $orderActivities, $delhivery);

            return [
                'timelineSteps'        => [],
                'currentStepIndex'     => 0,
                'statusTime'           => [],
                'locations'            => [],
                'status'               => $this->returnStatusLabel((int) $order->order_activity),
                'awb'                  => $awb ?: null,
                'orderActivities'      => $orderActivities,
                'cancelScan'           => null,
                'refundInfo'           => $refundInfo,
                'latestScan'           => null,
                'PromisedDeliveryDate' => '',
            ];
        }

        $forward = $this->buildForwardTimeline($order, $shipment, $orderActivities, $delhivery);

        return array_merge($forward, [
            'awb'        => $awb ?: null,
            'cancelScan' => $cancelScan,
            'refundInfo' => $refundInfo,
            'orderActivities' => $orderActivities,
            'deliveryInsights' => $forward['deliveryInsights'] ?? [],
        ]);
    }

    public function activityOrderType(int $orderStatus): int
    {
        return match ($orderStatus) {
            2       => 2,
            3       => 3,
            4       => 4,
            default => 1,
        };
    }

    public function loadActivities(int $orderId, int $orderType): Collection
    {
        return tbl_order_activity::where('order_id', $orderId)
            ->where('order_type', $orderType)
            ->get()
            ->keyBy('order_status');
    }

    private function buildForwardTimeline(
        tbl_order $order,
        ?array $shipment,
        Collection $orderActivities,
        DelhiveryService $delhivery
    ): array {
        $timelineSteps      = self::FORWARD_LABELS;
        $currentStepIndex   = 0;
        $status             = 'Tracking not available';
        $statusTime         = [];
        $locations          = [];
        $PromisedDeliveryDate = '';
        $latestScan         = null;
        $deliveryInsights   = [];

        if ($shipment) {
            $tracking = $delhivery->resolveForwardTracking($shipment);

            $status             = $tracking['status'] ?: $status;
            $currentStepIndex   = (int) $tracking['stepIndex'];
            $statusTime         = $tracking['statusTime'];
            $locations          = $tracking['locations'];

            $deliveryInsights = $delhivery->buildDeliveryInsights($shipment, $order);
            $PromisedDeliveryDate = $deliveryInsights['display_date_raw'] ?? '';

            $statusTime = $this->normalizeForwardStepTimes($statusTime, $order, $orderActivities);

            if ((int) $order->order_activity === 7) {
                $status = 'Lost in transit';
                $currentStepIndex = 4;
            } else {
                $dbStepIndex = max(0, (int) $order->order_activity - 1);
                if ((int) $order->order_activity >= 6) {
                    $currentStepIndex = 6;
                } elseif ($dbStepIndex > $currentStepIndex) {
                    $currentStepIndex = $dbStepIndex;
                }
            }

            foreach ($orderActivities as $act) {
                $idx = (int) $act->order_status - 1;
                if ($idx >= 0 && $idx <= 5 && empty($statusTime[$idx]) && !empty($act->datetime)) {
                    $statusTime[$idx] = $act->datetime;
                }
            }

            $latestScan = $this->resolveLatestScan($shipment, $statusTime, $locations);
        }

        if ((int) $order->complete_status === 1 && (int) $order->order_activity !== 7 && $currentStepIndex < 6) {
            $currentStepIndex = 6;
            $statusTime[0] ??= $order->order_date ?? null;
            $statusTime[5] ??= $order->updated_at ?? $order->order_date ?? null;
        }

        return compact(
            'timelineSteps',
            'currentStepIndex',
            'statusTime',
            'locations',
            'status',
            'PromisedDeliveryDate',
            'latestScan',
            'deliveryInsights'
        );
    }

    /**
     * Keep forward step timestamps in chronological order; anchor step 1 to order date.
     */
    private function normalizeForwardStepTimes(array $statusTime, tbl_order $order, Collection $orderActivities): array
    {
        if (!empty($order->order_date)) {
            $statusTime[0] = $order->order_date;
        } elseif (!empty($orderActivities[1]?->datetime)) {
            $statusTime[0] = $orderActivities[1]->datetime;
        }

        for ($i = 0; $i < 5; $i++) {
            if (empty($statusTime[$i]) || empty($statusTime[$i + 1])) {
                continue;
            }
            try {
                $cur = \Carbon\Carbon::parse($statusTime[$i]);
                $nxt = \Carbon\Carbon::parse($statusTime[$i + 1]);
                if ($cur->gt($nxt)) {
                    unset($statusTime[$i]);
                }
            } catch (\Exception $e) {
                // keep as-is
            }
        }

        return $statusTime;
    }

    /**
     * Cancellation timeline — COD (2 steps) vs Prepaid (4 steps).
     */
    public function buildCancellationTimeline(
        tbl_order $order,
        Collection $cancelActivities,
        ?array $cancelScan = null,
        $refundInfo = null
    ): array {
        $payment = strtolower(trim((string) ($order->payment_mode ?? '')));
        $isCod   = in_array($payment, ['cod', 'cash on delivery', 'cash on delevery'], true);

        $timelineSteps = $isCod
            ? ['Cancellation Requested', 'Order Cancelled']
            : ['Cancellation Requested', 'Refund Processing', 'Refund Completed', 'Order Cancelled'];

        $statusTime = [];
        $locations  = [];
        $stepCount  = count($timelineSteps);
        $activity   = max(1, (int) $order->order_activity);

        $currentStepIndex = $activity >= $stepCount ? $stepCount : max(0, $activity - 1);

        if (!empty($cancelScan['ScanDateTime'])) {
            $statusTime[0] = $cancelScan['ScanDateTime'];
        }
        if (!empty($cancelScan['ScannedLocation'])) {
            $locations[0] = $cancelScan['ScannedLocation'];
        }

        foreach ($cancelActivities as $step => $act) {
            $idx = (int) $step - 1;
            if ($idx >= 0 && $idx < $stepCount && !empty($act->datetime)) {
                $statusTime[$idx] = $act->datetime;
            }
        }

        if (empty($statusTime[0])) {
            $statusTime[0] = $order->cancel_date ?? $order->order_date ?? null;
        }

        $finalIdx = $stepCount - 1;
        if (empty($statusTime[$finalIdx]) && $activity >= $stepCount) {
            $statusTime[$finalIdx] = $order->cancel_date ?? null;
        }

        if (!$isCod && $refundInfo) {
            $r = is_array($refundInfo) ? (object) $refundInfo : $refundInfo;
            if (!empty($r->created_at) && empty($statusTime[1])) {
                $statusTime[1] = is_numeric($r->created_at)
                    ? date('c', (int) $r->created_at)
                    : $r->created_at;
            }

            $rstat = strtolower((string) ($r->status ?? $r->refund_status ?? ''));
            $completedStatuses = ['processed', 'success', 'completed', 'refunded', 'full', 'succeeded'];
            if (in_array($rstat, $completedStatuses, true)) {
                $statusTime[2] ??= $statusTime[1] ?? null;
                if ($activity >= 3) {
                    $currentStepIndex = max($currentStepIndex, 2);
                }
                if ($activity >= 4) {
                    $currentStepIndex = $stepCount;
                }
            } elseif (in_array($rstat, ['pending', 'processing'], true) && $activity >= 2) {
                $currentStepIndex = max($currentStepIndex, 1);
            }
        }

        if ($isCod && $activity >= 2) {
            $currentStepIndex = $stepCount;
        }

        return [
            'timelineSteps'    => $timelineSteps,
            'currentStepIndex' => $currentStepIndex,
            'statusTime'       => $statusTime,
            'locations'        => $locations,
            'refundInfo'       => $refundInfo,
        ];
    }

    private function enrichReplacementActivities(
        tbl_order $order,
        Collection $activities,
        DelhiveryService $delhivery
    ): Collection {
        $reverseAwb = trim((string) ($order->pickup_awb_no ?? ''));
        if ($reverseAwb !== '') {
            $shipment = $delhivery->trackShipment($reverseAwb);
            if (!empty($shipment)) {
                $activities = $this->mergeScanTimes($activities, 3, [
                    14 => $delhivery->extractStatusScanTime($shipment, 'PU'),
                    15 => $delhivery->extractStatusScanTime($shipment, 'DL'),
                ]);
            }
        }

        $forwardAwb = trim((string) ($order->replacement_forward_awb ?? ''));
        if ($forwardAwb !== '') {
            $shipment = $delhivery->trackShipmentForOrder($forwardAwb, (string) ($order->order_no ?? ''));
            if (!empty($shipment)) {
                $tracking = $delhivery->resolveForwardTracking($shipment);
                $stepId   = (int) ($tracking['stepId'] ?? 0);
                $forwardTimes = $tracking['statusTime'] ?? [];

                $dispatchTime = null;
                $deliveredTime = null;
                foreach ($forwardTimes as $idx => $time) {
                    if ($idx >= 2 && $dispatchTime === null) {
                        $dispatchTime = $time;
                    }
                    if ($idx >= 5) {
                        $deliveredTime = $time;
                    }
                }
                if ($stepId >= 3 && $dispatchTime === null) {
                    $dispatchTime = $delhivery->extractStatusScanTime($shipment, null, 'in transit')
                        ?? $delhivery->extractStatusScanTime($shipment, 'UD');
                }
                if ($stepId >= 6) {
                    $deliveredTime ??= $delhivery->extractStatusScanTime($shipment, 'DL', 'delivered');
                }

                $activities = $this->mergeScanTimes($activities, 3, array_filter([
                    17 => $dispatchTime,
                    18 => $deliveredTime,
                ]));
            }
        }

        return $activities;
    }

    private function enrichReturnActivities(
        tbl_order $order,
        Collection $activities,
        DelhiveryService $delhivery
    ): Collection {
        $pickupAwb = trim((string) ($order->pickup_awb_no ?? ''));
        if ($pickupAwb === '') {
            return $activities;
        }

        $shipment = $delhivery->trackShipment($pickupAwb);
        if (empty($shipment)) {
            return $activities;
        }

        return $this->mergeScanTimes($activities, 4, array_filter([
            22 => $delhivery->extractStatusScanTime($shipment, 'OFP') ?? $delhivery->extractStatusScanTime($shipment, null, 'pickup scheduled'),
            23 => $delhivery->extractStatusScanTime($shipment, 'PU'),
            24 => $delhivery->extractStatusScanTime($shipment, 'DL'),
        ]));
    }

    /**
     * Overlay Delhivery scan timestamps onto activity collection (display-only merge).
     */
    private function mergeScanTimes(Collection $activities, int $orderType, array $stepTimes): Collection
    {
        foreach ($stepTimes as $stepId => $scanTime) {
            if (empty($scanTime)) {
                continue;
            }
            $existing = $activities->get($stepId);
            if ($existing && !empty($existing->datetime)) {
                continue;
            }
            $parsed = $this->normalizeDateTime($scanTime);
            if ($existing) {
                $existing->datetime = $parsed;
                $activities->put($stepId, $existing);
            } else {
                $activities->put($stepId, (object) [
                    'order_id'     => null,
                    'order_type'   => $orderType,
                    'order_status' => $stepId,
                    'datetime'     => $parsed,
                ]);
            }
        }

        return $activities;
    }

    public function extractCancelScan(?array $shipment, tbl_order $order, DelhiveryService $delhivery): ?array
    {
        if ((int) $order->order_status !== 2) {
            return null;
        }

        if (!empty($shipment['Scans'])) {
            foreach ($shipment['Scans'] as $scan) {
                $detail = $scan['ScanDetail'] ?? [];
                $scanCode = strtoupper($detail['StatusCode'] ?? '');
                if ($scanCode === 'DTUP-210'
                    || stripos($detail['Instructions'] ?? '', 'cancel') !== false
                    || stripos($detail['Scan'] ?? '', 'cancel') !== false) {
                    return $detail;
                }
            }
        }

        $stored = $delhivery->extractStoredCancelApiResponse($order->one_delevery_res ?? null);
        if (!empty($stored)) {
            return [
                'ScanDateTime'    => $order->cancel_date ?? now()->toDateTimeString(),
                'ScannedLocation' => null,
                'Scan'            => 'Cancelled',
            ];
        }

        return null;
    }

    private function resolveLatestScan(array $shipment, array $statusTime, array $locations): ?array
    {
        $latestScan = null;

        if (!empty($shipment['Scans'])) {
            foreach ($shipment['Scans'] as $scan) {
                $detail = $scan['ScanDetail'] ?? [];
                $scanTime = $detail['ScanDateTime'] ?? null;
                if (!$scanTime) {
                    continue;
                }
                $ts = is_numeric($scanTime) ? (int) $scanTime : strtotime($scanTime);
                if ($ts && (!isset($latestScan['ts']) || $ts > $latestScan['ts'])) {
                    $latestScan = [
                        'ts'       => $ts,
                        'datetime' => $scanTime,
                        'location' => $detail['ScannedLocation'] ?? null,
                        'status'   => $detail['Scan'] ?? null,
                    ];
                }
            }
        }

        if (!empty($latestScan) && is_numeric($latestScan['datetime'])) {
            $latestScan['datetime'] = date('c', (int) $latestScan['datetime']);
        }

        if (empty($latestScan) && !empty($statusTime)) {
            krsort($statusTime);
            foreach ($statusTime as $idx => $s) {
                if (!empty($s)) {
                    return [
                        'datetime' => $s,
                        'location' => $locations[$idx] ?? null,
                    ];
                }
            }
        }

        return $latestScan;
    }

    private function replacementStatusLabel(int $activity): string
    {
        return match (true) {
            $activity >= 18 => 'Replacement Delivered',
            $activity >= 17 => 'Replacement Dispatched',
            $activity >= 15 => 'Old Item Received',
            $activity >= 14 => 'Old Item Picked Up',
            $activity >= 13 => 'Return Pickup Scheduled',
            $activity >= 12 => 'Replacement Approved',
            default         => 'Replacement Requested',
        };
    }

    private function returnStatusLabel(int $activity): string
    {
        return match (true) {
            $activity >= 25 => 'Refund Completed',
            $activity >= 24 => 'Refund Initiated',
            $activity >= 23 => 'Picked Up from Customer',
            $activity >= 22 => 'Pickup Scheduled',
            $activity >= 21 => 'Return Approved',
            default         => 'Return Requested',
        };
    }

    private function normalizeDateTime(mixed $value): string
    {
        try {
            if (is_numeric($value)) {
                return Carbon::createFromTimestamp((int) $value)->toDateTimeString();
            }

            return Carbon::parse((string) $value)->toDateTimeString();
        } catch (\Exception $e) {
            return (string) $value;
        }
    }
}
