<?php

namespace App\Services;

use App\Models\tbl_accessory;
use App\Models\tbl_order;
use App\Models\tbl_order_activity;
use App\Models\tbl_order_details;
use App\Models\tbl_product;
use App\Models\tbl_product_sell;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class InventoryService
{
    /**
     * Parse comma/space separated order detail ids from tbl_order.order_dt_id
     */
    public function parseOrderDetailIds(?string $orderDtId): array
    {
        if (empty($orderDtId)) {
            return [];
        }

        return array_values(array_filter(array_map(
            'trim',
            preg_split('/[\s,]+/', (string) $orderDtId)
        )));
    }

    /**
     * Restore stock for every line item on an order (cancel / return completed).
     */
    public function restoreFromOrder(tbl_order $order): void
    {
        foreach ($this->parseOrderDetailIds($order->order_dt_id) as $detailId) {
            if (!ctype_digit((string) $detailId)) {
                continue;
            }

            $detail = tbl_order_details::where('order_detail_id', (int) $detailId)->first();
            if ($detail) {
                $this->restoreOrderDetail($detail);
            }
        }
    }

    /**
     * Add qty back to remain_qty and reduce sell_qty (reverse of checkout deduction).
     */
    public function restoreOrderDetail(tbl_order_details $detail): void
    {
        $qty = max(0, (int) $detail->qty);
        if ($qty <= 0) {
            return;
        }

        try {
            if (!empty($detail->accessory_id)) {
                tbl_accessory::where('accessory_id', $detail->accessory_id)->update([
                    'sell_qty' => DB::raw('GREATEST(COALESCE(sell_qty, 0) - ' . $qty . ', 0)'),
                ]);

                return;
            }

            if (empty($detail->product_sell_id) || empty($detail->product_id)) {
                return;
            }

            tbl_product_sell::where('product_sell_id', $detail->product_sell_id)
                ->where('product_id', $detail->product_id)
                ->update([
                    'remain_qty' => DB::raw('COALESCE(remain_qty, 0) + ' . $qty),
                    'sell_qty'   => DB::raw('GREATEST(COALESCE(sell_qty, 0) - ' . $qty . ', 0)'),
                ]);

            tbl_product::where('product_id', $detail->product_id)->update([
                'remaining_qty' => DB::raw('COALESCE(remaining_qty, 0) + ' . $qty),
                'sell_qty'      => DB::raw('GREATEST(COALESCE(sell_qty, 0) - ' . $qty . ', 0)'),
            ]);
        } catch (\Throwable $e) {
            Log::error('Inventory restore failed', [
                'order_detail_id' => $detail->order_detail_id,
                'message' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Restore only once when admin marks cancel/return completion steps (10 or 25).
     */
    public function restoreFromOrderOnStatusStep(int $orderId, int $orderType, $status): void
    {
        if (!in_array((int) $status, [10, 25], true)) {
            return;
        }

        if (!in_array($orderType, [2, 4], true)) {
            return;
        }

        $restoreStepCount = tbl_order_activity::where('order_id', $orderId)
            ->where('order_type', $orderType)
            ->whereIn('order_status', [10, 25])
            ->count();

        if ($restoreStepCount !== 1) {
            return;
        }

        $order = tbl_order::where('order_id', $orderId)->first();
        if ($order) {
            $this->restoreFromOrder($order);
        }
    }
}
