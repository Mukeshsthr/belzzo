<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use App\Models\tbl_order;
use App\Models\tbl_order_details;
use App\Models\tbl_order_step;
use App\Models\tbl_order_activity;
use App\Models\tbl_product;
use App\Models\tbl_product_sell;
use App\Models\tbl_return_images;
use App\Models\tbl_user;
use App\Models\tbl_shipping_billing_address;
use App\Models\tbl_accessory;
use App\Models\RefundDetail;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use App\Services\DelhiveryService;
use App\Services\InventoryService;
use Razorpay\Api\Api;

class DashboardController extends Controller
{
    private $resource_upload_path = "./resources/assets/upload/"; /* main media src path */
    private $file_remove_path = "./../resources/assets/upload/";
    public function dashboard(Request $request)
    {
        $userId = $request->session()->get('website_user_id');

        $TotalOrder = DB::table('tbl_order')
            ->where('user_id', $userId)
            ->count();
        $TotalPendingOrder = DB::table('tbl_order')
            ->where('user_id', $userId)
            ->where('complete_status', 0)
            ->count();

        $TotalWishList = DB::table('tbl_wishlist')
            ->where('user_id', $userId)
            ->count();

        $Orders = DB::table('tbl_order as a')
            ->where('a.user_id', $userId)
            ->where('a.complete_status', 0)
            ->select('a.*')
            ->orderBy('order_no', 'desc')
            ->paginate(5);
        return view('dashboard.dashboard', compact('TotalOrder', 'TotalPendingOrder', 'TotalWishList', 'Orders'));
    }

    public function address(Request $request)
    {
        $userId = $request->session()->get('website_user_id');

        $AddressData = tbl_shipping_billing_address::where('user_id', $userId)->get();

        return view('dashboard.address', compact('AddressData'));
    }

    public function add_billing_address(Request $request)
    {
        $flag = "Add";
        $userId = $request->session()->get('website_user_id');
        return view('dashboard.add-billing-address', compact('userId', 'flag'));
    }

    public function edit_billing_address(Request $request, $id)
    {
        $id = base64_decode($id);
        $flag = "Edit";
        $userId = $request->session()->get('website_user_id');

        $Data = tbl_shipping_billing_address::where('address_id', $id)->first();

        return view('dashboard.add-billing-address', compact('userId', 'flag', 'Data'));
    }

    public function add_shipping_address(Request $request)
    {
        $flag = "Add";
        $userId = $request->session()->get('website_user_id');
        return view('dashboard.add-shipping-address', compact('userId', 'flag'));
    }

    public function edit_shipping_address(Request $request, $id)
    {
        $id = base64_decode($id);

        $flag = "Edit";
        $userId = $request->session()->get('website_user_id');
        $Data = tbl_shipping_billing_address::where('address_id', $id)->first();
        return view('dashboard.add-shipping-address', compact('userId', 'flag', 'Data'));
    }

    public function capture_image(Request $request, $order_id)
    {
        $order_id = base64_decode($order_id);
        return view('dashboard.capture-img', compact('order_id'));
    }


    public function cancellation_requests(Request $request, $order_id)
    {
				$order_id = base64_decode($order_id . str_repeat('=', (4 - strlen($order_id) % 4) % 4));


        $OrderData = tbl_order::where('order_id', $order_id)->first();
        $refundInfo = null;
        $canCancelOrder = true;
        $cancelBlockMessage = null;

        if ($OrderData && !empty($OrderData->awb_no) && (int) $OrderData->order_status === 1) {
            $delhiveryService = new DelhiveryService();
            $shipment = $delhiveryService->trackShipmentForOrder(
                (string) $OrderData->awb_no,
                (string) ($OrderData->order_no ?? '')
            );
            $cancelCheck = $delhiveryService->canCancelShipment($shipment);

            if (!($cancelCheck['allowed'] ?? true) && empty($cancelCheck['already_cancelled'])) {
                $canCancelOrder = false;
                $cancelBlockMessage = $cancelCheck['message'] ?? 'Cancellation is not available for this order.';
            }

            if (!empty($shipment)) {
                $delhiveryService->syncForwardActivityFromShipment(
                    (int) $OrderData->order_id,
                    (int) $OrderData->order_activity,
                    $shipment
                );
                $OrderData = tbl_order::where('order_id', $order_id)->first();
            }
        }
        $ProductDetailsIds = explode(',', $OrderData->order_dt_id);

        $OrderproductData = [];
        foreach ($ProductDetailsIds as $ids) {
            $Data = DB::select("SELECT a.*, 
                COALESCE(b.product_nm, acc.accessory_nm) as product_nm,
                COALESCE(b.product_thumbnail_img, acc.accessory_img) as product_thumbnail_img,
                b.product_cd, COALESCE(b.slug, '') as slug,
                d.color_nm, e.size,
                a.accessory_id, acc.accessory_nm, acc.accessory_img
            FROM tbl_order_details a
            LEFT JOIN tbl_product b ON a.product_id = b.product_id
            LEFT JOIN tbl_product_sell c ON a.product_sell_id = c.product_sell_id
            LEFT JOIN tbl_accessory acc ON a.accessory_id = acc.accessory_id
            LEFT JOIN tbl_color d ON c.color_id = d.color_id
            LEFT JOIN tbl_size e ON c.size_id = e.size_id
            WHERE a.order_detail_id = ?", [$ids]);

            foreach ($Data as $item) {
                $OrderproductData[] = $item; // flatten
            }

            // If controller doesn't have refundInfo but session has a fallback (set by cancellation), use it
            if (empty($refundInfo) && session()->has('refund_fallback')) {
                $fb = session('refund_fallback');
                if (!empty($fb)) {
                    $refundInfo = is_array($fb) ? (object) $fb : $fb;
                    $refundStatus = $refundInfo->status ?? $refundInfo->refund_status ?? $refundStatus;
                }
            }
        }
        return view('dashboard.cancellation-requests', compact('OrderData', 'OrderproductData', 'canCancelOrder', 'cancelBlockMessage'));
    }   



    public function order_details(Request $request, $order_typ, $order_id)
    {
 
		
		$order_type = base64_decode($order_typ . str_repeat('=', (4 - strlen($order_typ) % 4) % 4));
		$order_id = base64_decode($order_id . str_repeat('=', (4 - strlen($order_id) % 4) % 4));

        /* ---------------- ORDER DATA ---------------- */

        $OrderData = tbl_order::where('order_id', $order_id)->first();

        if (!$OrderData) {
            abort(404, 'Order not found');
        }

        $ProductDetailsIds = explode(',', $OrderData->order_dt_id);

        $OrderproductData = [];

        foreach ($ProductDetailsIds as $ids) {
            $Data = DB::select("
            SELECT a.*,
                COALESCE(b.product_nm, acc.accessory_nm) as product_nm,
                COALESCE(b.product_thumbnail_img, acc.accessory_img) as product_thumbnail_img,
                b.product_cd, COALESCE(b.slug, '') as slug,
                d.color_nm, e.size,
                a.accessory_id, acc.accessory_nm, acc.accessory_img
            FROM tbl_order_details a
            LEFT JOIN tbl_product b ON a.product_id = b.product_id
            LEFT JOIN tbl_product_sell c ON a.product_sell_id = c.product_sell_id
            LEFT JOIN tbl_accessory acc ON a.accessory_id = acc.accessory_id
            LEFT JOIN tbl_color d ON c.color_id = d.color_id
            LEFT JOIN tbl_size e ON c.size_id = e.size_id
            WHERE a.order_detail_id = ?
        ", [$ids]);

            foreach ($Data as $item) {
                $OrderproductData[] = $item;
            }
        }

        $OrderStep = tbl_order_step::where('order_type', $order_type)->get();
        $UpdateActivity = tbl_order_activity::where('order_id', $order_id)
            ->where('order_type', $order_type)
            ->get();

        /* ---------------- DELHIVERY TRACKING ---------------- */

        $awb = $OrderData->awb_no ?? null;

        /* ---------------- TIMELINE STEPS ---------------- */

        $timelineSteps = [
            'Order Placed',
            'Ready for Shipment',
            'Picked Up',
            'In Transit',
            'Out for Delivery',
            'Delivered',
        ];

        $currentStepIndex = 0;
        $status = 'Tracking not available';

        $statusTime = [];   // stepIndex => datetime
        $locations = [];   // stepIndex => location
        $PromisedDeliveryDate = '';

        /* ---------------- DELHIVERY TRACKING ---------------- */

        /* ---------------- DELHIVERY TRACKING ---------------- */

        if ($awb) {
            $delhiveryService = new DelhiveryService();
            $shipment = $delhiveryService->trackShipment($awb);

            if ($shipment) {
                $tracking = $delhiveryService->resolveForwardTracking($shipment);

                $status = $tracking['status'];
                $currentStepIndex = $tracking['stepIndex'];
                $statusTime = $tracking['statusTime'];
                $locations = $tracking['locations'];
                $PromisedDeliveryDate = $shipment['PromisedDeliveryDate'] ?? '';

                if ((int) $OrderData->order_status === 1) {
                    $dbStepIndex = max(0, (int) $OrderData->order_activity - 1);
                    if ((int) $OrderData->order_activity >= 6) {
                        $currentStepIndex = 6;
                    } elseif ($dbStepIndex > $currentStepIndex) {
                        $currentStepIndex = $dbStepIndex;
                    }
                }

                if (!empty($UpdateActivity)) {
                    foreach ($UpdateActivity as $act) {
                        $idx = (int) $act->order_status - 1;
                        if ($idx >= 0 && $idx <= 5 && empty($statusTime[$idx]) && !empty($act->datetime)) {
                            $statusTime[$idx] = $act->datetime;
                        }
                    }
                }

                if (!empty($shipment['Scans'])) {
                    $markedDelivered = false;
                    foreach ($shipment['Scans'] as $scan) {
                        $detail = $scan['ScanDetail'] ?? [];
                        if (strtolower($detail['Scan'] ?? '') === 'delivered' && !$markedDelivered) {
                            tbl_order::where('order_id', $order_id)->update(['complete_status' => 1]);
                            $OrderData->complete_status = 1;
                            $markedDelivered = true;
                            $currentStepIndex = 6;
                        }
                    }
                }

                // If the DB order status is 'cancelled' (2), try to extract the cancel scan
                if ($OrderData->order_status == 2 && !empty($shipment['Scans'])) {
                    $cancelScan = null;
                    foreach ($shipment['Scans'] as $scan) {
                        $detail = $scan['ScanDetail'] ?? [];
                        $scanCode = strtoupper($detail['StatusCode'] ?? '');

                        if ($scanCode === 'DTUP-210' || stripos($detail['Instructions'] ?? '', 'cancel') !== false || stripos($detail['Scan'] ?? '', 'cancel') !== false) {
                            $cancelScan = $detail;
                            break;
                        }
                    }

                    if ($cancelScan) {
                        $timelineSteps = ['Order Cancelled'];
                        $statusTime = [];
                        $locations = [];
                        $statusTime[0] = $cancelScan['ScanDateTime'] ?? null;
                        $locations[0] = $cancelScan['ScannedLocation'] ?? null;
                        $currentStepIndex = 1;
                    }
                }
            }
        }

        // Fallback: If order is delivered but no Delhivery data, mark all steps as completed
        if ($OrderData->complete_status == 1 && $currentStepIndex < 6) {
            $currentStepIndex = 6;
            // If no timestamps from Delhivery, use order dates as fallback
            if (empty($statusTime[0])) {
                $statusTime[0] = $OrderData->order_date ?? null;
            }
            if (empty($statusTime[5])) {
                $statusTime[5] = $OrderData->updated_at ?? $OrderData->order_date ?? null;
            }
        }

        /* ---------------- RAZORPAY REFUND STATUS ---------------- */
        $refundStatus = null;
        $refundInfo = null; // full refund object if available
        $razorpayError = null;
        if ($OrderData->payment_mode !== 'COD' && !empty($OrderData->razorpay_payment_id)) {
            try {
                // Using hardcoded keys from WebsiteActionController for consistency if env() is empty
                $key = "rzp_live_SHtyD4S2cSRnDE";
                $secret = "AF3yDHOboDsb2j85PbsMRkEX";

                $api = new Api($key, $secret);
                $payment = $api->payment->fetch($OrderData->razorpay_payment_id);

                // Fetch refunds for the payment via SDK
                $refunds = $payment->refunds();


                if ($refunds && $refunds->count() > 0) {
                    // Get the latest refund status and object
                    $refundInfo = $refunds->items[0];
                    $refundStatus = $refundInfo->status ?? null;
                } else {
                    // Fallback A: check the payment object returned by SDK
                    $paymentArr = method_exists($payment, 'toArray') ? $payment->toArray() : (array) $payment;
                    if (!empty($paymentArr['amount_refunded']) && $paymentArr['amount_refunded'] > 0) {
                        // Use the payment object as refundInfo so the view can display refund timestamps and UPI details
                        $refundInfo = (object) $paymentArr;
                        $refundStatus = $refundInfo->refund_status ?? ($refundInfo->status ?? 'refunded');
                    } else {
                        // Fallback B: call payments API directly (raw JSON) to ensure we pick up payment-level refund indicators
                        try {
                            $paymentJson = Http::withBasicAuth($key, $secret)
                                ->get("https://api.razorpay.com/v1/payments/{$OrderData->razorpay_payment_id}")
                                ->json();

                            if (!empty($paymentJson) && (isset($paymentJson['amount_refunded']) && $paymentJson['amount_refunded'] > 0 || (isset($paymentJson['status']) && strtolower($paymentJson['status']) === 'refunded') || (isset($paymentJson['refund_status']) && $paymentJson['refund_status']))) {
                                $refundInfo = (object) $paymentJson;
                                $refundStatus = $refundInfo->refund_status ?? ($refundInfo->status ?? 'refunded');
                                // store fallback refund info from raw payment JSON (in case SDK fails later or for immediate view usage)
                                session()->flash('refund_fallback', $paymentJson);
                            }
                        } catch (\Exception $e) {
                            \Log::info('Razorpay payment HTTP fallback failed: ' . $e->getMessage());
                        }
                    }
                }
            } catch (\Exception $e) {
                // SDK fetch failed (often 'id provided does not exist') — try HTTP fallback
                \Log::error("Razorpay Refund Fetch Error (SDK): " . $e->getMessage());
                try {
                    $paymentJson = Http::withBasicAuth($key, $secret)
                        ->get("https://api.razorpay.com/v1/payments/{$OrderData->razorpay_payment_id}")
                        ->json();

                    if (!empty($paymentJson) && (isset($paymentJson['amount_refunded']) && $paymentJson['amount_refunded'] > 0 || (isset($paymentJson['status']) && strtolower($paymentJson['status']) === 'refunded') || (isset($paymentJson['refund_status']) && $paymentJson['refund_status']))) {
                        $refundInfo = (object) $paymentJson;
                        $refundStatus = $refundInfo->refund_status ?? ($refundInfo->status ?? 'refunded');
                    } else {
                        $razorpayError = 'Razorpay fetch returned no refund data';
                        \Log::info('Razorpay payment HTTP fetch returned no refund data', ['resp' => $paymentJson]);
                    }
                } catch (\Exception $e2) {
                    \Log::error('Razorpay Refund Fetch Error (HTTP fallback): ' . $e2->getMessage());
                    $razorpayError = $e->getMessage();
                    // if SDK and HTTP fallback both failed, but cancellation returned refund data earlier, ensure it's available
                    if (session()->has('refund_fallback')) {
                        $refundFallback = session('refund_fallback');
                        if ($refundFallback && empty($refundInfo)) {
                            $refundInfo = is_array($refundFallback) ? (object) $refundFallback : $refundFallback;
                            $refundStatus = $refundInfo->status ?? $refundInfo->refund_status ?? $refundStatus;
                        }
                    }
                }
            }
        }


        // If order is cancelled, enrich timeline with cancel/refund steps when possible
        if ($OrderData->order_status == 2) {
            // attempt to locate a cancellation scan
            $cancelScan = null;
            if (!empty($shipment['Scans'])) {
                foreach ($shipment['Scans'] as $scan) {
                    $detail = $scan['ScanDetail'] ?? [];
                    $scanCode = strtoupper($detail['StatusCode'] ?? '');
                    if ($scanCode === 'DTUP-210' || stripos($detail['Instructions'] ?? '', 'cancel') !== false) {
                        $cancelScan = $detail;
                        break;
                    }
                }
            }

            if ($OrderData->payment_mode !== 'COD') {
                // Prepaid: 4-step flow
                $timelineSteps = [
                    'Cancellation Requested',
                    'Refund Processing',
                    'Refund Completed',
                    'Order Cancelled',
                ];

                // populate cancellation timestamp
                if ($cancelScan) {
                    $statusTime[0] = $cancelScan['ScanDateTime'] ?? null;
                    $locations[0] = $cancelScan['ScannedLocation'] ?? null;
                }

                // populate refund timestamps if refund info exists
                if ($refundInfo) {
                    // Razorpay refund objects often include 'created_at' (unix ts)
                    if (!empty($refundInfo->created_at)) {
                        // convert unix timestamp to iso if numeric
                        $rt = is_numeric($refundInfo->created_at) ? date('c', $refundInfo->created_at) : $refundInfo->created_at;
                        $statusTime[1] = $rt; // refund processing
                        $rstat = strtolower($refundInfo->status ?? $refundInfo->refund_status ?? '');
                        $completedStatuses = ['processed', 'success', 'completed', 'refunded', 'full', 'succeeded'];
                        if (in_array($rstat, $completedStatuses, true)) {
                            $statusTime[2] = $rt; // refund completed (approx)
                        }
                    }
                    // if status indicates completed, mark all steps done
                    $rstat = strtolower($refundInfo->status ?? $refundInfo->refund_status ?? '');
                    $completedStatuses = ['processed', 'success', 'completed', 'refunded', 'full', 'succeeded'];
                    if (in_array($rstat, $completedStatuses, true)) {
                        $currentStepIndex = 4; // all steps completed
                    } else {
                        $currentStepIndex = 2; // refund processing
                    }
                } else {
                    // No refund yet — show only cancellation requested
                    $currentStepIndex = 1;
                }
            } else {
                // COD: simple 2-step flow
                $timelineSteps = [
                    'Cancellation Requested',
                    'Order Cancelled',
                ];

                if ($cancelScan) {
                    $statusTime[0] = $cancelScan['ScanDateTime'] ?? null;
                    $locations[0] = $cancelScan['ScannedLocation'] ?? null;
                }
                $currentStepIndex = 2; // both steps considered completed after delhivery cancel
            }
        }


        // Load order-activity records for return/replacement step tracker
        $orderActivities = tbl_order_activity::where('order_id', $OrderData->order_id)->get()->keyBy('order_status');

        // Load replacement new order if applicable
        $replacementNewOrder = null;
        $replacementNewOrderActivities = null;
        if (!empty($OrderData->replacement_new_order_id)) {
            $replacementNewOrder = tbl_order::where('order_id', $OrderData->replacement_new_order_id)->first();
            if ($replacementNewOrder) {
                $replacementNewOrderActivities = tbl_order_activity::where('order_id', $replacementNewOrder->order_id)
                    ->get()->keyBy('order_status');
            }
        }

        // Check if user has already replaced (for hiding button)
        $alreadyReplaced = !empty($OrderData->replacement_new_order_id);

        // Razorpay refund info for return orders
        $orderRefundInfo = null;
        if (!empty($OrderData->refund_response_data)) {
            try {
                $decoded = is_string($OrderData->refund_response_data)
                    ? json_decode($OrderData->refund_response_data, true)
                    : (array)$OrderData->refund_response_data;
                $orderRefundInfo = is_array($decoded) ? (object)$decoded : $decoded;
            } catch (\Exception $e) {
                $orderRefundInfo = null;
            }
        }

        $invoiceData = app(\App\Services\InvoiceService::class)->build((int) $order_id, false);

        $siteSettings = \App\Models\tbl_setting::where('id', 1)->first();
        $returnPolicyDays = (int) ($siteSettings->return_policy_days ?? 7);
        if ($returnPolicyDays < 1) {
            $returnPolicyDays = 7;
        }

        $deliveryDateRaw = $statusTime[5] ?? null;
        if (empty($deliveryDateRaw) && isset($orderActivities[5])) {
            $deliveryDateRaw = $orderActivities[5]->datetime ?? null;
        }
        if (empty($deliveryDateRaw) && (int) $OrderData->complete_status === 1) {
            $deliveryDateRaw = $OrderData->updated_at ?? $OrderData->order_date ?? null;
        }

        $canReturn = false;
        $returnDeadline = null;
        $isDelivered = ((int) $OrderData->complete_status === 1)
            || ((int) $OrderData->order_status === 1 && (int) $OrderData->order_activity === 5);

        if ($isDelivered && empty($OrderData->return_id) && !$alreadyReplaced && $deliveryDateRaw) {
            try {
                $deliveredAt = \Carbon\Carbon::parse($deliveryDateRaw);
                $returnDeadline = $deliveredAt->copy()->addDays($returnPolicyDays);
                $canReturn = now()->lte($returnDeadline);
            } catch (\Exception $e) {
                $canReturn = false;
            }
        }

        return view(
            'dashboard.order-details',
            compact(
                'OrderData',
                'invoiceData',
                'OrderproductData',
                'OrderStep',
                'UpdateActivity',
                'timelineSteps',
                'currentStepIndex',
                'statusTime',
                'awb',
                'status',
                'locations',
                'PromisedDeliveryDate',
                'refundStatus',
                'refundInfo',
                'razorpayError',
                'orderActivities',
                'replacementNewOrder',
                'replacementNewOrderActivities',
                'orderRefundInfo',
                'alreadyReplaced',
                'returnPolicyDays',
                'canReturn',
                'returnDeadline',
                'isDelivered'
            )
        );
    }




    public function orders(Request $request)
    {
        $userId = $request->session()->get('website_user_id');


        $Orders = DB::table('tbl_order as a')
            ->where('a.user_id', $userId)
            ->select('a.*')
            ->orderBy('order_no', 'desc')
            ->paginate(5);


        return view('dashboard.orders', compact('Orders'));
    }


    public function profile(Request $request)
    {
        $userId = $request->session()->get('website_user_id');

        $UserData = tbl_user::where('user_id', $userId)->first();
        return view('dashboard.profile', compact('UserData', 'userId'));
    }

    public function return_request_detail(Request $request, $order_typ, $order_id)
    {
        $order_typ = base64_decode($order_typ);
        $order_id = base64_decode($order_id);


        $OrderData = tbl_order::where('order_id', $order_id)->first();

        $ProductDetailsIds = explode(',', $OrderData->order_dt_id);

        $OrderproductData = [];
        foreach ($ProductDetailsIds as $ids) {
            $Data = DB::select("SELECT a.*, b.product_nm,b.product_thumbnail_img,b.product_cd,b.slug, d.color_nm, e.size
        FROM tbl_order_details a
        INNER JOIN tbl_product b ON a.product_id = b.product_id
        INNER JOIN tbl_product_sell c ON a.product_sell_id = c.product_sell_id
        INNER JOIN tbl_color d ON c.color_id = d.color_id
        INNER JOIN tbl_size e ON c.size_id = e.size_id
        WHERE a.order_detail_id = ?", [$ids]);

            foreach ($Data as $item) {
                $OrderproductData[] = $item; // flatten
            }
        }

        $refundDetail = RefundDetail::where('order_id', $order_id)
            ->where('user_id', $OrderData->user_id)
            ->latest('id')
            ->first();

        // Load replacement new order for steps tracker
        $replacementNewOrder = null;
        if ((int)($OrderData->order_status ?? 0) === 3 && !empty($OrderData->replacement_new_order_id)) {
            $replacementNewOrder = tbl_order::where('order_id', $OrderData->replacement_new_order_id)->first();
        }

        return view('dashboard.return-request-detail', compact('OrderData', 'OrderproductData', 'order_id', 'order_typ', 'refundDetail', 'replacementNewOrder'));
    }

    public function return_request(Request $request)
    {
        $userId = $request->session()->get('website_user_id');


        $Orders = DB::table('tbl_order as a')
            ->join('tbl_order_step as b', 'a.order_activity', '=', 'b.step_id')
            ->where('a.user_id', $userId)
            ->where('a.order_status', [4, 3])
            ->select('a.*', 'b.step_name')
            ->paginate(5);


        return view('dashboard.return-request', compact('Orders'));
    }


    public function order_cancel_action(Request $request)
    {
        $cancel_reason = $request->input('cancel_reason');
        $order_id = $request->input('order_id');

        if (!$cancel_reason || !$order_id) {
            return response()->json([
                'status' => 0,
                'message' => 'Order ID and Cancel Reason are required.',
            ]);
        }

        $order = tbl_order::where('order_id', $order_id)->first();

        if (!$order) {
            return response()->json([
                'status' => 0,
                'message' => 'Order not found.',
            ]);
        }

        if (empty($order->awb_no)) {
            return response()->json([
                'status' => 0,
                'message' => 'Shipment not created or already cancelled.',
            ]);
        }

        if ((int) $order->order_status === 2) {
            return response()->json([
                'status' => 0,
                'message' => 'Order already cancelled.',
            ]);
        }

        if ((int) $order->order_activity >= 6 || (int) $order->complete_status === 1) {
            return response()->json([
                'status' => 0,
                'message' => 'Delivered orders cannot be cancelled. Please request a return instead.',
            ]);
        }

        $delhiveryService = new DelhiveryService();
        $cancelResult = $delhiveryService->requestOrderCancellation(
            (string) $order->awb_no,
            (string) ($order->order_no ?? '')
        );

        if (!empty($cancelResult['shipment'])) {
            $delhiveryService->syncForwardActivityFromShipment(
                (int) $order->order_id,
                (int) $order->order_activity,
                $cancelResult['shipment']
            );
        }

        if (empty($cancelResult['success'])) {
            return response()->json([
                'status' => 0,
                'message' => $cancelResult['message'] ?? 'Cancellation not allowed by Delhivery',
            ]);
        }

        $responseRaw = $cancelResult['response'] ?? null;

        $cancelId = $this->generateCancelId("CANCEL");
        $cancel_date = date('Y-m-d');
        $cancelActivity = $order->cancelledActivityAfterCancel();

        // Prepare optional refund result to return to caller
        // NOTE: For website-initiated cancellations we do NOT auto-issue refunds here.
        // Refunds should be issued manually via the Admin panel to avoid immediate automatic refunds.
        $refundResult = null;

        $updatePayload = [
            "cancel_id" => $cancelId,
            "cancel_date" => $cancel_date,
            "order_status" => 2,
            "order_activity" => $cancelActivity,
            "cancel_reason" => $cancel_reason,
            "complete_status" => 0,
        ];

        if ($responseRaw !== null) {
            $updatePayload['one_delevery_res'] = $responseRaw;
        }

        $CancelOrder = tbl_order::where('order_id', $order_id)->update($updatePayload);

        if ($CancelOrder) {
            app(InventoryService::class)->restoreFromOrder($order);

            // If refund info/result was returned from Razorpay flow, store it in session as a short-lived fallback
            if (!empty($refundResult)) {
                // prefer an explicit refund object if present
                if (!empty($refundResult['refund'])) {
                    session()->flash('refund_fallback', $refundResult['refund']);
                    // persist refund to DB
                    try {
                        $store = is_array($refundResult['refund']) ? json_encode($refundResult['refund']) : $refundResult['refund'];
                        $rs = 0;
                        if (!empty($refundResult['status'])) {
                            if ($refundResult['status'] === 'already_refunded') $rs = 2;
                            elseif ($refundResult['status'] === 'initiated') $rs = 1;
                            else $rs = 0;
                        }
                        tbl_order::where('order_id', $order_id)->update(['refund_response_data' => $store, 'refund_status' => $rs]);
                    } catch (\Exception $e) {
                        \Log::error('Persist refund fallback error: ' . $e->getMessage());
                    }
                } elseif (!empty($refundResult['response']) && is_array($refundResult['response']) && !empty($refundResult['response']['items'])) {
                    // response may contain refunds list
                    session()->flash('refund_fallback', $refundResult['response']['items'][0]);
                    // persist first refund item
                    try {
                        $first = $refundResult['response']['items'][0];
                        $store = is_array($first) ? json_encode($first) : $first;
                        // determine status from item
                        $rstat = strtolower($first['status'] ?? $first['refund_status'] ?? '');
                        $completed = ['processed','success','completed','refunded','full','succeeded'];
                        $rs = in_array($rstat, $completed, true) ? 2 : 1;
                        tbl_order::where('order_id', $order_id)->update(['refund_response_data' => $store, 'refund_status' => $rs]);
                    } catch (\Exception $e) {
                        \Log::error('Persist refund list error: ' . $e->getMessage());
                    }
                } else {
                    // store the response itself so the view can inspect
                    session()->flash('refund_fallback', $refundResult['response'] ?? $refundResult);
                    // persist general response
                    try {
                        $store = is_array($refundResult['response'] ?? $refundResult) ? json_encode($refundResult['response'] ?? $refundResult) : ($refundResult['response'] ?? $refundResult);
                        $rs = 0;
                        if (!empty($refundResult['status'])) {
                            if ($refundResult['status'] === 'already_refunded') $rs = 2;
                            elseif ($refundResult['status'] === 'initiated') $rs = 1;
                        }
                        tbl_order::where('order_id', $order_id)->update(['refund_response_data' => $store, 'refund_status' => $rs]);
                    } catch (\Exception $e) {
                        \Log::error('Persist refund generic error: ' . $e->getMessage());
                    }
                }
            }
            return response()->json([
                'status' => 1,
                'message' => 'Order cancelled successfully!',
                'data' => $refundResult,
            ]);
        } else {
            // store refund result even on DB update failure so frontend can see API details
            if (!empty($refundResult)) {
                session()->flash('refund_fallback', $refundResult['response'] ?? $refundResult);
            }
            return response()->json([
                'status' => 0,
                'message' => 'Something went wrong!',
                'data' => $refundResult,
            ]);
        }
    }


    public function return_replace_action(Request $request)
    {
        $flag = $request->input('flag');

        $path = $this->resource_upload_path . "return_img/";
        $file_remove = $this->file_remove_path . "return_img/";

        if ($flag == "Save-Refund-Details") {
            // If caller provided a return_type, ensure refund details are only saved when Return & Refund is selected (value 4)
            if ($request->has('return_type')) {
                $rt = (int) $request->input('return_type');
                if ($rt !== 4) {
                    return response()->json(['status' => 0, 'message' => 'Refund details can only be saved when Return & Refund is selected.']);
                }
            }
            $order_id = (int) $request->input('order_id');
            $order = tbl_order::where('order_id', $order_id)->first();

            if (!$order) {
                return response()->json(['status' => 0, 'message' => 'Order not found.']);
            }

            $isCod = in_array(strtolower(trim((string) $order->payment_mode)), ['cod', 'cash on delivery', 'cash on delevery'], true);
            if (!$isCod) {
                return response()->json(['status' => 0, 'message' => 'Refund details are required only for COD orders.']);
            }

            $refund_type = strtolower((string) $request->input('refund_type'));
            $rules = [
                'order_id' => 'required|integer',
                'refund_type' => 'required|in:bank,upi',
            ];

            if ($refund_type === 'bank') {
                $rules['account_holder_name'] = 'required|string|max:100';
                $rules['bank_name'] = 'required|string|max:120';
                $rules['account_number'] = 'required|string|max:30';
                $rules['ifsc_code'] = 'required|string|max:20';
            } elseif ($refund_type === 'upi') {
                $rules['upi_id'] = 'required|string|max:100';
            }

            $validator = Validator::make($request->all(), $rules);
            if ($validator->fails()) {
                return response()->json([
                    'status' => 0,
                    'message' => $validator->errors()->first(),
                ]);
            }

            $refundDetail = RefundDetail::updateOrCreate(
                ['order_id' => $order_id, 'user_id' => $order->user_id],
                [
                    'refund_type' => $refund_type,
                    'account_holder_name' => $refund_type === 'bank' ? $request->input('account_holder_name') : null,
                    'bank_name' => $refund_type === 'bank' ? $request->input('bank_name') : null,
                    'account_number' => $refund_type === 'bank' ? $request->input('account_number') : null,
                    'ifsc_code' => $refund_type === 'bank' ? strtoupper((string) $request->input('ifsc_code')) : null,
                    'upi_id' => $refund_type === 'upi' ? $request->input('upi_id') : null,
                ]
            );

            return response()->json([
                'status' => 1,
                'message' => 'Refund details saved successfully.',
                'data' => $refundDetail,
            ]);
        }

        if ($flag == "Delete-Refund-Details") {
            $order_id = (int) $request->input('order_id');
            $order = tbl_order::where('order_id', $order_id)->first();

            if (!$order) {
                return response()->json(['status' => 0, 'message' => 'Order not found.']);
            }

            RefundDetail::where('order_id', $order_id)
                ->where('user_id', $order->user_id)
                ->delete();

            return response()->json([
                'status' => 1,
                'message' => 'Refund details deleted successfully.',
            ]);
        }

        if ($flag == "Return-Replace-Submit") {
            $return_type = $request->input('return_type');
            $order_id = $request->input('order_id');
            $replacement_reason = $request->input('replacement_reason');
            $return_reason = $request->input('return_reason');
            $img_row_id = $request->input('img_row_id');
            $order_activity = null;
            $return_id = null;
            $return_date = null;
            $replace_date = null;

            if (!empty($img_row_id)) {

                if (!empty($img_row_id)) {
                    tbl_return_images::whereIn('id', $img_row_id)->update([
                        'status' => 1
                    ]);
                }
            }

            if ($return_type == 4) { //Return
                $order_activity = '19';
                $msg = "Refund request submitted successfully!";
                $return_id = $this->generateReturnId("RETURN");
                $return_date = date('Y-m-d');

                $orderRow = tbl_order::where('order_id', $order_id)->first();
                $isCod = $orderRow && in_array(strtolower(trim((string) $orderRow->payment_mode)), ['cod', 'cash on delivery', 'cash on delevery'], true);
                if ($isCod) {
                    $hasRefundDetail = RefundDetail::where('order_id', $order_id)->where('user_id', $orderRow->user_id)->exists();
                    if (!$hasRefundDetail) {
                        return response()->json([
                            'status' => 0,
                            'message' => 'Please add refund bank/UPI details before submitting COD return request.',
                        ]);
                    }
                }
            } else {
                $order_activity = '11';
                $msg = "Replacement request submitted successfully!";
                $replace_date = date('Y-m-d');
            }

            /* ---------------- CREATE REVERSE PICKUP DELHIVERY ---------------- */
            $orderAuth = tbl_order::where('order_id', $order_id)->first();
            if ($orderAuth) {
                $delhiveryService = new DelhiveryService();

                // Construct payload for reverse pickup
                // We treat the Customer's address as the "pickup_location"

                $customerAddress = trim($orderAuth->shipping_address_1 . ' ' . $orderAuth->shipping_address_2 . ' ' . $orderAuth->shipping_city);

                $payload = [
                    "pickup_location" => [
                        "name" => $orderAuth->shipping_first_nm . ' ' . $orderAuth->shipping_last_nm,
                        "add" => $customerAddress,
                        "city" => $orderAuth->shipping_city,
                        "pin" => $orderAuth->shipping_pincode,
                        "country" => "India",
                        "phone" => $orderAuth->shipping_phone
                    ],
                    "shipments" => [
                        [
                            "name" => "BELZZO LLP",
                            "add" => "Ahmedabad, Gujarat, India", // Use actual warehouse address if known
                            "pin" => "380001", // Placeholder or use ENV
                            "city" => "Ahmedabad",
                            "state" => "Gujarat",
                            "country" => "India",
                            "phone" => "9876543210", // Placeholder
                            "order" => $orderAuth->order_no . ($return_type == 4 ? '-R' : '-Rep'),
                            "payment_mode" => "Prepaid",
                            "products_desc" => ($return_type == 4 ? 'Return' : 'Replacement') . " Request",
                            "quantity" => "1", // Simplified
                            "weight" => "0.5", // Simplified
                            // Important: In CMU API, designating direction often requires specific flags or swapping pickup/shipments.
                            // By defining pickup_location as Customer, we essentially create a reverse pickup.
                        ]
                    ]
                ];

                // Call Service
                $resp = $delhiveryService->createReversePickup($payload);

                // Log response but don't block flow for now as we don't have strict requirements to fail
                \Log::info('Delhivery Reverse Resp', ['resp' => $resp]);
            }
            /* ---------------- END DELHIVERY ---------------- */

            $ReturnReplace = tbl_order::where('order_id', $order_id)->update([
                "return_id" => $return_id,
                "return_date" => $return_date,
                "order_status" => $return_type,
                "order_activity" => $order_activity,
                "replacement_reason" => $replacement_reason,
                "complete_status" => 0,
                "return_reason" => $return_reason,
                "replace_date" => $replace_date,
            ]);


            if ($ReturnReplace) {
                return response()->json([
                    'status' => 1,
                    'message' => $msg,
                ]);
            } else {
                return response()->json([
                    'status' => 0,
                    'message' => 'Something Went Wrong!',
                ]);
            }
        } else if ($flag == "Return-Replace-Images-Upload") {

            $img = $request->input('image');
            $order_id = $request->input('order_id');

            $new_img_name = "";
            if ($img != "") {
                $decoded = base64_decode($img);
                $new_name = rand(10, 1000) . "_" . date('YmdHis') . '.png';
                $upload_img = file_put_contents($path . $new_name, $decoded);

                $new_img_name = $new_name;
            }


            $Upload = tbl_return_images::create([
                "order_id" => $order_id,
                "image" => $new_img_name,
                "status" => 0
            ]);



            if ($Upload) {
                return response()->json([
                    'status' => 1,
                    'message' => "Image Upload Successfully!",
                    'data' => $Upload
                ]);
            } else {
                return response()->json([
                    'status' => 0,
                    'message' => 'Something Went Wrong!',
                ]);
            }
        } else if ($flag == "Get-Uploaded-Images") {
            $order_id = $request->input('order_id');

            $GetImages = tbl_return_images::where('order_id', $order_id)->where('status', 0)->get();

            if ($GetImages) {
                return response()->json([
                    'status' => 1,
                    'message' => "Image Get Successfully!",
                    'data' => $GetImages
                ]);
            } else {
                return response()->json([
                    'status' => 0,
                    'message' => 'Something Went Wrong!',
                ]);
            }
        } else if ($flag == "Delete-Return-Replace-Images") {
            $id = $request->input('id');
            $image = $request->input('image');
            $order_id = $request->input('order_id');

            $GetData = tbl_return_images::where('id', $id)->first();
            if ($GetData) {
                $img = $GetData->image;
                if ($img) {
                    \File::delete(public_path($file_remove . $img));
                }
            }

            $DeleteData = tbl_return_images::where('id', $id)->where('order_id', $order_id)->delete();

            if ($DeleteData) {
                return response()->json([
                    'status' => 1,
                    'message' => 'Image Delete Successfully!',
                ]);
            } else {
                return response()->json([
                    'status' => 0,
                    'message' => 'Something Went Wrong!',
                ]);
            }
        }
    }


    public function profile_action(Request $request)
    {
        $full_name = $request->input('full_name');
        $email_address = $request->input('email_address');
        $phone_no = $request->input('phone_no');
        $state_name = $request->input('state_name');
        $city_name = $request->input('city_name');
        $pincode = $request->input('pincode');
        $new_password = $request->input('new_password');
        $confirm_new_password = $request->input('confirm_new_password');
        $user_id = $request->input('user_id');


        $updateData = [
            "name" => $full_name,
            "email" => $email_address,
            "contact_no" => $phone_no,
            "state" => $state_name,
            "city" => $city_name,
            "pincode" => $pincode,
        ];

        // Update password only if provided and confirmed
        $new_password = $request->input('new_password');
        $confirm_password = $request->input('confirm_new_password');

        if ($new_password !== null) {
            if ($new_password === $confirm_password) {
                $updateData['password'] = Hash::make($new_password);
            } else {
                return response()->json([
                    'status' => 0,
                    'message' => 'Password does not match.',
                ]);
            }
        }

        $UpdateProfile = tbl_user::where('user_id', $user_id)->update($updateData);

        if ($UpdateProfile) {
            return response()->json([
                'status' => 1,
                'message' => 'Profile Update Successfully!',
            ]);
        } else {
            return response()->json([
                'status' => 0,
                'message' => 'Something Went Wrong!',
            ]);
        }
    }


    public function billing_shipping_action(Request $request)
    {
        $flag = $request->input('flag');

        if ($flag == "A") {
            $first_name = $request->input('first_name');
            $last_name = $request->input('last_name');
            $phone_no = $request->input('phone_no');
            $email_address = $request->input('email_address');
            $contact_no = $request->input('contact_no');
            $company_name = $request->input('company_name');
            $country_name = $request->input('country_name');
            $state_name = $request->input('state_name');
            $city_name = $request->input('city_name');
            $street_address_1 = $request->input('street_address_1');
            $street_address_2 = $request->input('street_address_2');
            $pincode = $request->input('pincode');
            $user_id = $request->input('user_id');
            $address_type = $request->input('address_type');


            $AddData = tbl_shipping_billing_address::create([
                "user_id" => $user_id,
                "first_name" => $first_name,
                "last_name" => $last_name,
                "company_name" => $company_name,
                "phone_no" => $phone_no,
                "country" => $country_name,
                "street_address_1" => $street_address_1,
                "street_address_2" => $street_address_2,
                "city" => $city_name,
                "state" => $state_name,
                "pincode" => $pincode,
                "email_address" => $email_address,
                "address_type" => $address_type
            ]);

            $msgtyp = "";

            if ($address_type == "SA") {
                $msgtyp = "Shipping ";
            } else {
                $msgtyp = "Billing ";
            }

            if ($AddData) {
                return response()->json([
                    'status' => 1,
                    'message' => $msgtyp . 'Address Added Successfully!',
                ]);
            } else {
                return response()->json([
                    'status' => 0,
                    'message' => 'Something Went Wrong!',
                ]);
            }
        } else if ($flag == "U") {
            $first_name = $request->input('first_name');
            $last_name = $request->input('last_name');
            $phone_no = $request->input('phone_no');
            $email_address = $request->input('email_address');
            $contact_no = $request->input('contact_no');
            $company_name = $request->input('company_name');
            $country_name = $request->input('country_name');
            $state_name = $request->input('state_name');
            $city_name = $request->input('city_name');
            $street_address_1 = $request->input('street_address_1');
            $street_address_2 = $request->input('street_address_2');
            $pincode = $request->input('pincode');
            $user_id = $request->input('user_id');
            $address_type = $request->input('address_type');

            $row_id = $request->input('row_id');

            $AddData = tbl_shipping_billing_address::where('address_id', $row_id)->update([
                "user_id" => $user_id,
                "first_name" => $first_name,
                "last_name" => $last_name,
                "company_name" => $company_name,
                "phone_no" => $phone_no,
                "country" => $country_name,
                "street_address_1" => $street_address_1,
                "street_address_2" => $street_address_2,
                "city" => $city_name,
                "state" => $state_name,
                "pincode" => $pincode,
                "email_address" => $email_address,
                "address_type" => $address_type
            ]);

            $msgtyp = "";

            if ($address_type == "SA") {
                $msgtyp = "Shipping ";
            } else {
                $msgtyp = "Billing ";
            }

            if ($AddData) {
                return response()->json([
                    'status' => 1,
                    'message' => $msgtyp . 'Address Update Successfully!',
                ]);
            } else {
                return response()->json([
                    'status' => 0,
                    'message' => 'Something Went Wrong!',
                ]);
            }
        } else if ($flag == "D") {
            $row_id = $request->input('row_id');

            $Delete = tbl_shipping_billing_address::where('address_id', $row_id)->delete();

            if ($Delete) {
                return response()->json([
                    'status' => 1,
                    'message' => 'Address Delete Successfully!',
                ]);
            } else {
                return response()->json([
                    'status' => 0,
                    'message' => 'Something Went Wrong!',
                ]);
            }
        }
    }

    public function generateReturnId($prefix)
    {
        $lastProduct = tbl_order::orderBy('order_id', 'desc')->where('return_id', '!=', null)->first();

        $number = 1;

        if ($lastProduct && preg_match('/' . $prefix . '(\d+)/', $lastProduct->return_id, $matches)) {
            $number = (int) $matches[1] + 1;
        }

        return $prefix . str_pad($number, 4, '0', STR_PAD_LEFT);
    }


    public function generateCancelId($prefix)
    {
        // 🔹 Get last cancel_id
        $lastOrder = tbl_order::whereNotNull('cancel_id')
            ->orderBy('order_id', 'desc')
            ->first();

        $number = 1;

        if ($lastOrder && $lastOrder->cancel_id) {

            // Remove prefix and get number
            $lastNumber = (int) str_replace($prefix, '', $lastOrder->cancel_id);

            // ++ count
            $number = $lastNumber + 1;
        }

        return $prefix . str_pad($number, 4, '0', STR_PAD_LEFT);
    }
}
