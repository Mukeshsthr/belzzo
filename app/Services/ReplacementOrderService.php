<?php

namespace App\Services;

use App\Models\tbl_order;
use App\Models\tbl_order_details;
use App\Models\tbl_order_activity;
use App\Models\tbl_product_sell;
use App\Models\tbl_shipping_billing_address;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class ReplacementOrderService
{
    /**
     * Create a new replacement order linked to the original order.
     *
     * @param  tbl_order $originalOrder   The original order being replaced
     * @param  int       $newProductSellId The new variant sell ID chosen by customer
     * @return array                       ['status' => 'created'|'failed', 'order' => tbl_order|null, 'error' => string]
     */
    public function createReplacementOrder(tbl_order $originalOrder, int $newProductSellId): array
    {
        try {
            DB::beginTransaction();

            // Fetch new variant
            $newVariant = DB::table('tbl_product_sell as ps')
                ->join('tbl_color as c', 'ps.color_id', '=', 'c.color_id')
                ->join('tbl_size as s', 'ps.size_id', '=', 's.size_id')
                ->join('tbl_product as p', 'ps.product_id', '=', 'p.product_id')
                ->select('ps.*', 'c.color_nm', 's.size', 'p.product_nm')
                ->where('ps.product_sell_id', $newProductSellId)
                ->first();

            if (!$newVariant) {
                DB::rollBack();
                return ['status' => 'failed', 'error' => 'New variant not found.'];
            }

            // Check stock availability
            if ($newVariant->remain_qty < 1) {
                DB::rollBack();
                return ['status' => 'failed', 'error' => 'Selected variant is out of stock.'];
            }

            // Generate new order number
            $newOrderNo = $this->generateReplacementOrderNo($originalOrder->order_no);

            // Copy original order details to new order
            $newOrder = tbl_order::create([
                'order_no'            => $newOrderNo,
                'user_id'             => $originalOrder->user_id,
                'coupon_code_id'      => null,
                'total_amount'        => $newVariant->sell_price ?? $newVariant->offer_price,
                'discount_amount'     => 0,
                'final_amount'        => $newVariant->offer_price ?? $newVariant->sell_price,
                'payment_mode'        => 'Replacement',
                'payment_status'      => 1,
                'order_status'        => 1,
                'order_activity'      => 1,
                'complete_status'     => 0,
                'order_date'          => Carbon::now()->format('Y-m-d'),
                'billing_id'          => $originalOrder->billing_id,
                'shipping_first_nm'   => $originalOrder->shipping_first_nm,
                'shipping_last_nm'    => $originalOrder->shipping_last_nm,
                'shipping_address_1'  => $originalOrder->shipping_address_1,
                'shipping_address_2'  => $originalOrder->shipping_address_2,
                'shipping_city'       => $originalOrder->shipping_city,
                'shipping_state'      => $originalOrder->shipping_state,
                'shipping_country'    => $originalOrder->shipping_country,
                'shipping_pincode'    => $originalOrder->shipping_pincode,
                'shipping_phone'      => $originalOrder->shipping_phone,
                'shipping_email'      => $originalOrder->shipping_email,
                'order_notes'         => 'Replacement for order #' . $originalOrder->order_no,
            ]);

            // Create new order detail
            $originalDetailId = explode(',', $originalOrder->order_dt_id)[0];
            $originalDetail   = tbl_order_details::where('order_detail_id', trim($originalDetailId))->first();
            $qty = $originalDetail ? $originalDetail->qty : 1;

            $newOrderDetail = tbl_order_details::create([
                'order_id'       => $newOrder->order_id,
                'product_id'     => $newVariant->product_id,
                'product_sell_id' => $newProductSellId,
                'qty'            => $qty,
                'price'          => $newVariant->offer_price ?? $newVariant->sell_price,
                'total_price'    => ($newVariant->offer_price ?? $newVariant->sell_price) * $qty,
            ]);

            // Update new order with its order_dt_id
            $newOrder->update(['order_dt_id' => (string) $newOrderDetail->order_detail_id]);

            // Increment sell_qty for new variant
            tbl_product_sell::where('product_sell_id', $newProductSellId)->increment('sell_qty', $qty);
            tbl_product_sell::where('product_sell_id', $newProductSellId)->decrement('remain_qty', $qty);

            // Link original order to new replacement order
            $originalOrder->update(['replacement_new_order_id' => $newOrder->order_id]);

            // Log activity for new order
            tbl_order_activity::create([
                'order_id'     => $newOrder->order_id,
                'order_status' => 1,
                'updated_at'   => Carbon::now(),
            ]);

            DB::commit();

            Log::info('Replacement Order Created', [
                'original_order_id'    => $originalOrder->order_id,
                'new_order_id'         => $newOrder->order_id,
                'new_order_no'         => $newOrderNo,
                'new_product_sell_id'  => $newProductSellId,
            ]);

            return ['status' => 'created', 'order' => $newOrder];
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Replacement Order Creation Failed', ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
            return ['status' => 'failed', 'error' => $e->getMessage()];
        }
    }

    /**
     * Generate a replacement order number based on original order number.
     */
    private function generateReplacementOrderNo(string $originalOrderNo): string
    {
        $base  = 'REP-' . $originalOrderNo . '-';
        $count = tbl_order::where('order_no', 'like', $base . '%')->count();
        return $base . ($count + 1);
    }
}
