<?php

namespace App\Services;

use App\Support\AdminOrderUrl;
use Illuminate\Support\Facades\DB;

class ReturnOrderService
{
    public function fetchOrders(
        int $start,
        int $length,
        string $searchValue = '',
        ?string $returnType = null,
        ?string $returnStatus = null,
        ?string $dateFrom = null,
        ?string $dateTo = null
    ): array {
        $query = $this->baseQuery();

        $recordsTotal = (clone $query)->count();

        $this->applyFilters($query, $returnType, $returnStatus, $dateFrom, $dateTo);
        $this->applySearch($query, $searchValue);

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

    private function baseQuery()
    {
        return DB::table('tbl_order')
            ->leftJoin('tbl_user', 'tbl_user.user_id', '=', 'tbl_order.user_id')
            ->where(function ($q) {
                // RTO from forward shipments
                $q->where('tbl_order.is_rto', 1)
                    // Customer returns only (order_status=4), exclude replacements (order_status=3)
                    ->orWhere(function ($q2) {
                        $q2->where('tbl_order.is_return', 1)
                            ->where('tbl_order.order_status', 4);
                    });
            })
            ->select(
                'tbl_order.order_id',
                'tbl_order.order_no',
                'tbl_order.order_status',
                'tbl_order.order_date',
                'tbl_order.final_amount',
                'tbl_order.awb_no',
                'tbl_order.pickup_awb_no',
                'tbl_order.shipping_phone',
                'tbl_order.return_type',
                'tbl_order.return_status',
                'tbl_order.return_reason',
                'tbl_order.rto_reason',
                'tbl_order.last_tracking_status',
                'tbl_order.last_tracking_time',
                'tbl_order.is_return',
                'tbl_order.is_rto',
                DB::raw("COALESCE(tbl_user.name, CONCAT_WS(' ', tbl_order.shipping_first_nm, tbl_order.shipping_last_nm)) as customer_name"),
                DB::raw("COALESCE(tbl_order.shipping_phone, tbl_user.contact_no, '-') as mobile_number")
            );
    }

    private function applyFilters($query, ?string $returnType, ?string $returnStatus, ?string $dateFrom, ?string $dateTo): void
    {
        if ($returnType === 'Customer Return') {
            $query->where('tbl_order.is_return', 1)
                ->where('tbl_order.order_status', 4);
        } elseif ($returnType === 'RTO') {
            $query->where('tbl_order.is_rto', 1);
        }

        if ($returnStatus !== null && $returnStatus !== '' && $returnStatus !== 'All') {
            $query->where('tbl_order.return_status', $returnStatus);
        }

        if ($dateFrom) {
            $query->whereDate('tbl_order.order_date', '>=', $dateFrom);
        }
        if ($dateTo) {
            $query->whereDate('tbl_order.order_date', '<=', $dateTo);
        }
    }

    private function applySearch($query, string $searchValue): void
    {
        if ($searchValue === '') {
            return;
        }

        $query->where(function ($q) use ($searchValue) {
            $q->where('tbl_order.order_no', 'like', "%{$searchValue}%")
                ->orWhere('tbl_order.awb_no', 'like', "%{$searchValue}%")
                ->orWhere('tbl_order.pickup_awb_no', 'like', "%{$searchValue}%")
                ->orWhere('tbl_order.shipping_phone', 'like', "%{$searchValue}%")
                ->orWhere('tbl_user.name', 'like', "%{$searchValue}%")
                ->orWhere('tbl_user.contact_no', 'like', "%{$searchValue}%")
                ->orWhere(DB::raw("CONCAT_WS(' ', tbl_order.shipping_first_nm, tbl_order.shipping_last_nm)"), 'like', "%{$searchValue}%");
        });
    }

    private function formatRows($orders): array
    {
        $orderIds = collect($orders)->pluck('order_id')->filter()->all();
        $productsByOrder = $this->loadProductNames($orderIds);

        return collect($orders)->map(function ($order) use ($productsByOrder) {
            $awb = trim((string) ($order->awb_no ?? ''));
            $pickupAwb = trim((string) ($order->pickup_awb_no ?? ''));
            $displayAwb = ((int) ($order->is_return ?? 0) === 1 && $pickupAwb !== '') ? $pickupAwb : $awb;
            $returnType = (string) ($order->return_type ?? '');
            $isRto = (int) ($order->is_rto ?? 0) === 1;

            $typeBadge = $isRto || $returnType === 'RTO'
                ? '<span class="badge bg-danger">RTO</span>'
                : '<span class="badge bg-success">Customer Return</span>';

            return [
                'order_id'              => $order->order_no,
                'customer'              => $order->customer_name ?? '-',
                'mobile_number'         => $order->mobile_number ?? '-',
                'awb_no'                => $displayAwb !== '' ? $displayAwb : '-',
                'courier_name'          => 'Delhivery',
                'product_name'          => $productsByOrder[$order->order_id] ?? '-',
                'order_amount'          => '₹ ' . number_format((float) $order->final_amount, 2),
                'return_type'           => $typeBadge,
                'return_type_raw'       => $returnType,
                'return_status'         => $order->return_status ?? '-',
                'actions'               => '<a href="' . AdminOrderUrl::viewOrder((int) $order->order_id, (int) $order->order_status) . '" class="btn btn-sm btn-primary"><i class="fas fa-eye"></i> View</a>',
            ];
        })->values()->all();
    }

    private function loadProductNames(array $orderIds): array
    {
        if (empty($orderIds)) {
            return [];
        }

        $rows = DB::table('tbl_order_details as od')
            ->join('tbl_product as p', 'p.product_id', '=', 'od.product_id')
            ->join('tbl_order as o', DB::raw('FIND_IN_SET(od.order_detail_id, o.order_dt_id)'), '>', DB::raw('0'))
            ->whereIn('o.order_id', $orderIds)
            ->select('o.order_id', 'p.product_nm')
            ->orderBy('p.product_nm')
            ->get();

        $map = [];
        foreach ($rows as $row) {
            $map[$row->order_id] = isset($map[$row->order_id])
                ? $map[$row->order_id] . ', ' . $row->product_nm
                : $row->product_nm;
        }

        return $map;
    }
}
