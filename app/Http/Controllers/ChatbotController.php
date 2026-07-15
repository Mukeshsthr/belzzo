<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ChatbotController extends Controller
{
    public function getOrderStatus(Request $request)
    {
        $orderId = $request->input('order_id');

        if (empty($orderId)) {
            return response()->json([
                'success' => false,
                'message' => 'Please provide a valid Order ID.'
            ]);
        }

        $order = DB::table('tbl_order')
            ->where('order_no', $orderId)
            ->orWhere('order_id', $orderId)
            ->first();

        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => 'Order not found. Please check your Order ID and try again.'
            ]);
        }

        $statusMap = [
            1 => 'Order Placed',
            2 => 'Cancelled',
            3 => 'Returned',
            4 => 'Replaced',
        ];

        $activityMap = [
            1 => 'Pending',
            2 => 'Ready for Shipment',
            3 => 'Picked Up',
            4 => 'In Transit',
            5 => 'Out for Delivery',
            6 => 'Delivered',
        ];

        $statusText   = $statusMap[$order->order_status] ?? 'Unknown';
        $activityText = $activityMap[$order->order_activity] ?? '';
        $paymentStatus = $order->payment_status == 1 ? 'Paid' : 'Pending';

        $statusColor = match($order->order_status) {
            1 => '#ff9800',
            2 => '#dc3545',
            3 => '#6c757d',
            4 => '#17a2b8',
            default => '#333',
        };

        $activityColor = match($order->order_activity) {
            1 => '#ffc107',
            2 => '#17a2b8',
            3 => '#6f42c1',
            4 => '#007bff',
            5 => '#28a745',
            6 => '#28a745',
            default => '#333',
        };

        return response()->json([
            'success' => true,
            'data' => [
                'order_no'      => $order->order_no,
                'status'        => $statusText,
                'status_color'  => $statusColor,
                'activity'      => $activityText,
                'activity_color'=> $activityColor,
                'payment'       => $paymentStatus,
                'amount'        => number_format($order->final_amount, 2),
            ],
            'message' => "Order #{$order->order_no}\nStatus: {$statusText}" . ($activityText ? "\nActivity: {$activityText}" : '') . "\nPayment: {$paymentStatus}\nAmount: ₹" . number_format($order->final_amount, 2),
        ]);
    }

    public function getOffers()
    {
        $coupons = DB::table('tbl_coupon_code')
            ->where('active_status', 1)
            ->where('valid_from', '<=', now())
            ->where('valid_till', '>=', now())
            ->select('coupon_code', 'discount_type', 'discount', 'min_purchase_amount', 'coupon_desc')
            ->limit(5)
            ->get();

        return response()->json([
            'success' => true,
            'offers' => $coupons
        ]);
    }
}
