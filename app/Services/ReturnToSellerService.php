<?php

namespace App\Services;

use App\Models\tbl_order;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ReturnToSellerService
{
    /**
     * Active OneDelivery forward orders that are not delivered yet.
     */
    public function baseQuery()
    {
        return DB::table('tbl_order')
            ->leftJoin('tbl_user', 'tbl_user.user_id', '=', 'tbl_order.user_id')
            ->where('tbl_order.order_status', 1)
            ->where('tbl_order.complete_status', 0)
            ->where('tbl_order.order_activity', '<', 6)
            ->whereNotNull('tbl_order.awb_no')
            ->where('tbl_order.awb_no', '<>', '');
    }

    public function fetchOrders(int $start, int $length, string $searchValue = ''): array
    {
        $query = $this->baseQuery()->select(
            'tbl_order.order_id',
            'tbl_order.order_no',
            'tbl_order.order_date',
            'tbl_order.total_amount',
            'tbl_order.discount_amount',
            'tbl_order.final_amount',
            'tbl_order.payment_mode',
            'tbl_order.order_status',
            'tbl_order.order_activity',
            'tbl_order.awb_no',
            DB::raw("COALESCE(tbl_user.name, '-') as customer_name")
        );

        $recordsTotal = (clone $query)->count();

        if ($searchValue !== '') {
            $query->where(function ($q) use ($searchValue) {
                $q->where('tbl_order.order_no', 'like', "%{$searchValue}%")
                    ->orWhere('tbl_user.name', 'like', "%{$searchValue}%")
                    ->orWhere('tbl_order.awb_no', 'like', "%{$searchValue}%")
                    ->orWhere('tbl_order.payment_mode', 'like', "%{$searchValue}%");
            });
        }

        $recordsFiltered = (clone $query)->count();

        $orders = $query
            ->orderBy('tbl_order.order_id', 'desc')
            ->skip($start)
            ->take($length)
            ->get();

        return [
            'recordsTotal'    => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data'            => $this->formatRows($orders),
        ];
    }

    public function formatRows($orders): array
    {
        $statusMap = [
            1 => 'Order Placed',
            2 => 'Ready for Shipment',
            3 => 'Picked Up',
            4 => 'In Transit',
            5 => 'Out for Delivery',
            6 => 'Delivered',
        ];

        return collect($orders)->map(function ($order) use ($statusMap) {
            $awb = trim((string) ($order->awb_no ?? ''));

            return [
                'order_id'          => $order->order_no,
                'customer'          => $order->customer_name ?? '-',
                'order_date'        => $order->order_date
                    ? \Carbon\Carbon::parse($order->order_date)->format('d M Y')
                    : '-',
                'awb_no'            => $awb !== '' ? $awb : '-',
                'total_amount'      => '₹ ' . number_format((float) $order->total_amount, 2),
                'discount_amount'   => '₹ ' . number_format((float) ($order->discount_amount ?? 0), 2),
                'final_amount'      => '₹ ' . number_format((float) $order->final_amount, 2),
                'payment_mode'      => strtoupper(trim((string) ($order->payment_mode ?? ''))) === 'COD'
                    ? 'Cash On Delivery'
                    : (string) ($order->payment_mode ?? '-'),
                'order_status_text' => $statusMap[(int) $order->order_activity] ?? 'Order Placed',
                'order_activity'    => (int) $order->order_activity,
                'order_status'      => (int) $order->order_status,
                'actions'           => '<a href="' . config('app.url') . 'admin/view-order/'
                    . rtrim(base64_encode((string) $order->order_status), '=') . '/'
                    . rtrim(base64_encode((string) $order->order_id), '=')
                    . '" class="btn btn-sm btn-primary"><i class="fas fa-eye"></i> View</a>',
            ];
        })->values()->all();
    }

    /**
     * Sync tracking from OneDelivery/Delhivery for non-delivered AWB orders.
     */
    public function syncFromOneDelivery(int $limit = 50): array
    {
        $orders = tbl_order::where('order_status', 1)
            ->where('complete_status', 0)
            ->where('order_activity', '<', 6)
            ->whereNotNull('awb_no')
            ->where('awb_no', '<>', '')
            ->orderBy('order_id', 'desc')
            ->limit(max(1, $limit))
            ->get();

        $syncService = app(ShipmentStatusSyncService::class);
        $updated = 0;
        $errors  = 0;

        foreach ($orders as $order) {
            try {
                $result = $syncService->syncForwardOrder($order);
                if (in_array($result['status'] ?? '', ['updated', 'cancelled'], true)) {
                    $updated++;
                }
            } catch (\Throwable $e) {
                $errors++;
                Log::error('ReturnToSeller sync failed', [
                    'order_id' => $order->order_id,
                    'error'    => $e->getMessage(),
                ]);
            }
        }

        return [
            'fetched' => $orders->count(),
            'updated' => $updated,
            'errors'  => $errors,
        ];
    }
}
