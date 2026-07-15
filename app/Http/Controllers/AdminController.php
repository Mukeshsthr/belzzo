<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\tbl_role_permission;
use App\Models\tbl_user;
use App\Models\tbl_category;
use App\Models\tbl_sub_category;
use App\Models\tbl_vender;
use App\Models\tbl_color;
use App\Models\tbl_size;
use App\Models\tbl_product;
use App\Models\tbl_stock;
use App\Models\tbl_product_img;
use App\Models\tbl_order;
use App\Models\tbl_order_activity;
use App\Models\tbl_order_step;
use App\Models\tbl_return_images;
use App\Models\tbl_shipping_billing_address;
use App\Models\tbl_coupon_code;
use App\Models\tbl_market_place;
use App\Models\tbl_market_place_order;
use App\Models\tbl_banner;
use App\Models\tbl_setting;
use App\Models\tbl_testimonial;
use App\Models\tbl_blog;
use App\Models\tbl_impact;
use App\Models\tbl_hero_banner;
use App\Models\tbl_features;
use App\Models\tbl_product_review;
use App\Models\tbl_review_images;
use App\Models\tbl_shop_videos;
use App\Models\tbl_about_us;
use App\Models\RefundDetail;
use Illuminate\Support\Facades\Http;
use App\Services\DelhiveryService;
use App\Services\OneDeliveryService;
use Razorpay\Api\Api;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AdminController extends Controller
{
    public function demo(Request $request) {}

    public function login()
    {
        return view('admin.login');
    }
    public function dashboard()
    {
        $OrderCount = $this->fetchDashboardOrderCounts();

		$CartCount = DB::table('tbl_cart')->whereNotNull('user_id')->count();
		
        $TotalProductCount = DB::table('tbl_product')
            ->selectRaw('COUNT(product_id) as TotalProduct')
            ->value('TotalProduct');

        $TotalVenderCount = DB::table('tbl_vender')
            ->selectRaw('COUNT(vender_id) as TotalVender')
            ->value('TotalVender');

        $TotalInvoice = DB::table('tbl_stock')
            ->selectRaw('COUNT(DISTINCT invoice_no) AS TotalInvoice')
            ->value('TotalInvoice');

        return view('admin.index', compact('OrderCount', 'CartCount', 'TotalProductCount', 'TotalVenderCount', 'TotalInvoice'));
    }

    public function about()
    {
        $AboutUs = tbl_about_us::first();
        return view('admin.about', compact('AboutUs'));
    }

    public function add_purchase_return()
    {
        return view('admin.add-purchase-return');
    }

    public function add_staff()
    {
        $flag = "Add-Staff";

        $staff_id = $this->generateStaffID('BLZ-STF');

        $role_permission = tbl_role_permission::get();
        return view('admin.add-staff', compact('role_permission', 'flag', 'staff_id'));
    }


    public function edit_staff($user_id)
    {
        $flag = "Edit-Staff";
        $role_permission = tbl_role_permission::get();

        $userData = tbl_user::where('user_id', $user_id)->first();
        return view('admin.add-staff', compact('role_permission', 'flag', 'user_id', 'userData'));
    }

    public function add_stock(Request $request, $id)
    {
        $VenderData = tbl_vender::get();
        $ColorData = tbl_color::get();
        $SizeData = tbl_size::get();

        $ProductData = tbl_product::where('product_id', $id)->first();

        return view('admin.add-stock', compact('VenderData', 'ColorData', 'SizeData', 'ProductData'));
    }

    public function banner()
    {
        $BannerData = tbl_banner::get();
        return view('admin.banner', compact('BannerData'));
    }

    public function blog(Request $request)
    {
        $blog = tbl_blog::get();
        return view('admin.blog', compact('blog'));
    }

    public function impact(Request $request)
    {
        $impact = tbl_impact::get();
        return view('admin.impact', compact('impact'));
    }

    public function cancellation_requests()
    {
        return view('admin.cancellation-requests');
    }

    public function category()
    {
        $categoryData = tbl_category::get();
        return view('admin.category', compact('categoryData'));
    }
    public function color()
    {
        return view('admin.color');
    }

    public function coupon_code()
    {
        return view('admin.coupon-code');
    }

    public function customer_profile_billing_address(Request $request, $user_id)
    {
        $user_id = (int) \App\Support\AdminOrderUrl::decodeSegment($user_id);
        $UserData = tbl_user::where('user_id', $user_id)->first();


        $OrderDataCount = DB::table('tbl_order')
            ->selectRaw('
            COUNT(order_id) as TotalOrder,
        SUM(final_amount) as TotalSpend,
        COUNT(order_id) as TotalOrder,
        COUNT(CASE WHEN complete_status = 1 THEN 1 END) as CompleteOrder,
        COUNT(CASE WHEN complete_status = 0 THEN 1 END) as ProccessingOrder
    ')->where('user_id', $user_id)->first();

        $BillingAddressData = tbl_shipping_billing_address::where('user_id', $user_id)->where('address_type', 'BA')->get();
        $ShippingAddressData = tbl_shipping_billing_address::where('user_id', $user_id)->where('address_type', 'SA')->get();
        return view('admin.customer-profile-billing-address', compact('UserData', 'OrderDataCount', 'BillingAddressData', 'ShippingAddressData'));
    }

    public function customer_profile_security()
    {
        return view('admin.customer-profile-security');
    }


    public function customer_profile(Request $request, $user_id)
    {
        $user_id = (int) \App\Support\AdminOrderUrl::decodeSegment($user_id);
        $UserData = tbl_user::where('user_id', $user_id)->first();

        $OrderDataCount = DB::table('tbl_order')
            ->selectRaw('
            COUNT(order_id) as TotalOrder, SUM(final_amount) as TotalSpend, COUNT(order_id) as TotalOrder,
        COUNT(CASE WHEN complete_status = 1 THEN 1 END) as CompleteOrder,
        COUNT(CASE WHEN complete_status = 0 THEN 1 END) as ProccessingOrder')
            ->where('user_id', $user_id)
            ->first();


        $ProccessingOrderData = DB::table('tbl_order as a')
            ->join('tbl_order_step as b', 'a.order_activity', '=', 'b.step_id')
            ->select('a.*', 'b.step_name')
            ->where('a.user_id', $user_id)
            ->where('a.complete_status', 0)
            ->where('a.order_status', 1)
            ->get();

        return view('admin.customer-profile', compact('UserData', 'OrderDataCount', 'ProccessingOrderData'));
    }


    public function customer_orders(Request $request, $user_id)
    {
        $user_id = (int) \App\Support\AdminOrderUrl::decodeSegment($user_id);
        $UserData = tbl_user::where('user_id', $user_id)->first();

        $OrderDataCount = DB::table('tbl_order')
            ->selectRaw('COUNT(order_id) as TotalOrder,
        SUM(final_amount) as TotalSpend,
        COUNT(order_id) as TotalOrder,
        COUNT(CASE WHEN complete_status = 1 THEN 1 END) as CompleteOrder,
        COUNT(CASE WHEN complete_status = 0 THEN 1 END) as ProccessingOrder
    ')
            ->where('user_id', $user_id)
            ->first();
        $ProccessingOrderData = DB::table('tbl_order as a')
            ->join('tbl_order_step as b', 'a.order_activity', '=', 'b.step_id')
            ->select('a.*', 'b.step_name')
            ->where('a.user_id', $user_id)
            ->get();

        return view('admin.customer-orders', compact('UserData', 'OrderDataCount', 'ProccessingOrderData'));
    }

    public function manage_customer(Request $request)
    {
        return view('admin.manage-customer');
    }

    public function manage_order(Request $request)
    {
        $OrderList = [];

        return view('admin.manage-order', compact($OrderList));
    }

    /**
     * Return to Seller page (orders that are not delivered yet).
     */
    public function return_to_seller(Request $request)
    {
        return view('admin.return-to-seller');
    }

    /**
     * Fetch non-delivered forward orders for Return to Seller page (DataTables AJAX).
     * Shows all active orders (order_status=1, complete_status=0) with OneDelivery tracking info.
     */
    public function returnToSellerOrders(Request $request)
    {
        $draw        = intval($request->input('draw', 1));
        $start       = intval($request->input('start', 0));
        $length      = intval($request->input('length', 10));
        $searchArr   = $request->input('search', []);
        $searchValue = trim(is_array($searchArr) ? ($searchArr['value'] ?? '') : '');

        $result = app(\App\Services\ReturnToSellerService::class)->fetchOrders($start, $length, $searchValue);

        return response()->json([
            'draw'            => $draw,
            'recordsTotal'    => $result['recordsTotal'],
            'recordsFiltered' => $result['recordsFiltered'],
            'data'            => $result['data'],
        ]);
    }

    /**
     * Sync non-delivered orders from OneDelivery/Delhivery and return summary.
     */
    public function syncReturnToSeller(Request $request)
    {
        $limit   = max(1, (int) $request->input('limit', 50));
        $summary = app(\App\Services\ReturnToSellerService::class)->syncFromOneDelivery($limit);

        return response()->json([
            'status'  => 1,
            'message' => 'Return to Seller list synced successfully.',
            'summary' => $summary,
        ]);
    }

    /**
     * Sync active order statuses from Delhivery / OneDelivery (AJAX).
     */
    public function syncDeliveryStatus(Request $request)
    {
        $limit = (int) $request->input('limit', 0);
        $service = app(\App\Services\ShipmentStatusSyncService::class);

        $lostSummary = $service->syncLostCandidates($limit > 0 ? $limit : null);
        $summary = $service->syncActiveOrders($limit > 0 ? $limit : null);

        $returnSummary = app(\App\Services\ReturnShipmentSyncService::class)
            ->syncAllOrders($limit > 0 ? $limit : null);

        return response()->json([
            'status'  => 1,
            'message' => 'Delivery status synced successfully.',
            'summary' => $summary,
            'lost_summary' => $lostSummary,
            'return_summary' => $returnSummary,
            'counts'  => $this->dashboardOrderCountsArray(),
        ]);
    }

    /**
     * Dashboard stat cards — New Order uses Ready for Shipment (activity 2 + AWB).
     */
    private function fetchDashboardOrderCounts(): object
    {
        return DB::table('tbl_order')
            ->selectRaw("COUNT(CASE WHEN order_status = 1 AND order_activity = 2 AND complete_status = 0
                AND awb_no IS NOT NULL AND awb_no <> '' THEN 1 END) AS ReadyToDispatch,
        COUNT(CASE WHEN order_status = 1 AND (order_activity >= 6 OR complete_status = 1) THEN 1 END) AS DeliveredOrder,
        COUNT(CASE WHEN order_status = 2 THEN 1 END) AS CancelOrder,
        COUNT(CASE WHEN order_status = 4 AND order_activity = 25 THEN 1 END) AS RefundOrder,
        COUNT(CASE WHEN is_return = 1 AND order_status = 4 THEN 1 END) AS CustomerReturnOrder,
        COUNT(CASE WHEN is_rto = 1 THEN 1 END) AS RtoOrder")
            ->first();
    }

    private function dashboardOrderCountsArray(): array
    {
        $counts = $this->fetchDashboardOrderCounts();

        return [
            'new_orders'         => (int) ($counts->ReadyToDispatch ?? 0),
            'delivered_orders'   => (int) ($counts->DeliveredOrder ?? 0),
            'cancel_orders'      => (int) ($counts->CancelOrder ?? 0),
            'refund_orders'      => (int) ($counts->RefundOrder ?? 0),
            'customer_returns'   => (int) DB::table('tbl_order')->where('is_return', 1)->where('order_status', 4)->count(),
            'rto_orders'         => (int) DB::table('tbl_order')->where('is_rto', 1)->count(),
        ];
    }

    /**
     * Lightweight sync for Return tab (RTO / customer returns only).
     */
    public function syncReturnStatus(Request $request)
    {
        $limit = (int) $request->input('limit', 0);
        $returnSummary = app(\App\Services\ReturnShipmentSyncService::class)
            ->syncAllOrders($limit > 0 ? $limit : null);

        return response()->json([
            'status'  => 1,
            'message' => 'Return status synced successfully.',
            'summary' => $returnSummary,
            'counts'  => $this->dashboardOrderCountsArray(),
        ]);
    }

    /**
     * AJAX endpoint: return / RTO orders for Manage Order Return tab (server-side DataTables).
     */
    public function returnOrders(Request $request)
    {
        $draw        = intval($request->input('draw', 1));
        $start       = intval($request->input('start', 0));
        $length      = intval($request->input('length', 10));
        $searchArr   = $request->input('search', []);
        $searchValue = trim(is_array($searchArr) ? ($searchArr['value'] ?? '') : '');

        $result = app(\App\Services\ReturnOrderService::class)->fetchOrders(
            $start,
            $length,
            $searchValue,
            $request->input('return_type'),
            $request->input('return_status'),
            $request->input('date_from'),
            $request->input('date_to')
        );

        return response()->json([
            'draw'            => $draw,
            'recordsTotal'    => $result['recordsTotal'],
            'recordsFiltered' => $result['recordsFiltered'],
            'data'            => $result['data'],
        ]);
    }

    /**
     * AJAX endpoint: return orders filtered by tracking status based on order_activity field.
     * Expects `status` query param matching one of: 'Order Placed','Ready for Shipment','Picked Up','In Transit','Out for Delivery','Delivered'
     */
    public function ordersByTracking(Request $request)
    {
        $status = trim($request->input('status', 'Ready for Shipment'));

        // Step Mapping: status name => order_activity value
        $statusToActivity = [
            'Ready for Shipment'   => 2,
            'Picked Up'            => 3,
            'In Transit'           => 4,
            'Out for Delivery'     => 5,
            'Delivered'            => 6,
            'Lost Order'           => 7,
        ];

        $activityValue = $statusToActivity[$status] ?? 2;

        $query = tbl_order::where('order_status', 1)->orderBy('order_id', 'desc');

        if ($status === 'Delivered') {
            $query->where(function ($q) {
                $q->where('order_activity', 6)
                    ->orWhere(function ($q2) {
                        $q2->where('complete_status', 1)
                            ->where('order_activity', '!=', 7);
                    });
            })->whereNotNull('awb_no')->where('awb_no', '<>', '');
        } elseif ($activityValue === 7) {
            \App\Services\ShipmentStatusSyncService::lostOrderScope($query);
        } elseif ($activityValue === 2) {
            // Ready for Shipment: show orders with or without AWB (includes orders waiting for AWB generation)
            $query->where('order_activity', $activityValue);
        } else {
            $query->where('order_activity', $activityValue)
                ->whereNotNull('awb_no')
                ->where('awb_no', '<>', '');
        }

        $recordsFiltered = (clone $query)->count();
        $recordsTotal    = $recordsFiltered;

        // Client-side DataTable — return full result set (no server pagination slice).
        $orders = $query->get();

        $statusMap = [
            2 => 'Ready for Shipment',
            3 => 'Picked Up',
            4 => 'In Transit',
            5 => 'Out for Delivery',
            6 => 'Delivered',
            7 => 'Lost Order',
        ];

        $data = $orders->map(function ($order) use ($statusMap) {
            $user = tbl_user::where('user_id', $order->user_id)->first();
            $customerName = $user->name ?? '-';
            if ($customerName === '') {
                $customerName = '-';
            }

            $statusText = $statusMap[(int) $order->order_activity] ?? 'Unknown';

            return [
                'order_id'          => $order->order_no,
                'customer'          => $customerName,
                'order_date'        => \Carbon\Carbon::parse($order->order_date)->format('d M Y'),
                'total_amount'      => '₹ ' . number_format($order->total_amount, 2),
                'discount_amount'   => '₹ ' . number_format($order->discount_amount ?? 0, 2),
                'final_amount'      => '₹ ' . number_format($order->final_amount, 2),
                'payment_mode'      => $order->payment_mode === 'COD' ? 'Cash On Delivery' : $order->payment_mode,
                'order_status_text' => $statusText,
                'order_activity'    => $order->order_activity,
                'order_status'      => $order->order_status,
                'actions'           => '<a href="' . \App\Support\AdminOrderUrl::viewOrder((int) $order->order_id, (int) $order->order_status) . '" class="btn btn-sm btn-primary"><i class="fas fa-eye"></i> View</a>',
            ];
        })->values()->all();

        return response()->json([
            'draw'            => intval($request->input('draw', 0)),
            'recordsTotal'    => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data'            => $data,
        ]);
    }




    public function market_place_sell_product_list(Request $request)
    {
        $marketPlace = tbl_market_place::get();

        $MarketPlaceCustomerList = tbl_market_place_order::select('customer_nm')->get();
        return view('admin.market-place-sell-product-list', compact('marketPlace', 'MarketPlaceCustomerList'));
    }

    public function market_place()
    {
        return view('admin.market-place');
    }

    public function notification()
    {
        return view('admin.notification');
    }

    public function payment_history()
    {
        return view('admin.payment-history');
    }

    public function permission()
    {
        return view('admin.permission');
    }

    public function product_more_info(Request $request, $id)
    {
        $ProductInfo = DB::select("SELECT b.prodct_id,a.color_id,c.color_nm FROM `tbl_stock_variant` a INNER JOIN tbl_stock b ON a.stock_id = b.stock_id INNER JOIN tbl_color c ON a.color_id = c.color_id WHERE b.prodct_id='$id' GROUP BY a.color_id, b.prodct_id, c.color_nm");

        $product_img = tbl_product_img::where('status', 1)->where('product_id', $id)->get();

        $ProductData = DB::select("SELECT a.*,b.category_nm,c.sub_category_nm FROM `tbl_product` a INNER JOIN tbl_category b ON a.category_id = b.category_id INNER JOIN tbl_sub_category c ON a.sub_category_id = c.sub_category_id WHERE a.product_id='$id'");
        return view('admin.product-more-info', compact('id', 'ProductInfo', 'product_img', 'ProductData'));
    }

    public function published_stock(Request $request, $id)
    {
        $productData = DB::table('tbl_product as a')
            ->join('tbl_category as b', 'a.category_id', '=', 'b.category_id')
            ->join('tbl_sub_category as c', 'a.sub_category_id', '=', 'c.sub_category_id')
            ->select('a.*', 'b.category_nm', 'c.sub_category_nm')
            ->where('a.product_id', $id)
            ->first();

        $data = DB::table('tbl_product_sell as a')
            ->join('tbl_color as b', 'a.color_id', '=', 'b.color_id')
            ->join('tbl_size as c', 'a.size_id', '=', 'c.size_id')
            ->select(
                'a.product_sell_id',
                'b.color_id',
                'b.color_nm',
                'c.size',
                'a.total_qty',
                'a.remain_qty',
                'a.weight',
                'a.purchase_price',
                'a.reserve_qty',
                'a.sell_price',
                'a.offer_price',
                'a.status'
            )->where('a.product_id', $id)
            ->get();

        // Group by color
        $grouped = [];

        $ProductImageUploadPopup = 0;
        $productId = $productData->product_id;

        foreach ($data as $item) {
            $color = $item->color_nm;
            $color_id = $item->color_id;

            if (!isset($grouped[$color])) {
                $grouped[$color] = [
                    'color' => $color,
                    'color_id' => $color_id,
                    'product_data' => []
                ];
            }

            $grouped[$color]['product_data'][] = [
                'product_sell_id' => $item->product_sell_id,
                'size' => $item->size,
                'total_qty' => $item->total_qty,
                'remain_qty' => $item->remain_qty,
                'weight' => $item->weight,
                'purchase_price' => $item->purchase_price,
                'reserve_qty' => $item->reserve_qty,
                'sell_price' => $item->sell_price,
                'offer_price' => $item->offer_price,
                'status' => $item->status
            ];


            if (!isset($grouped[$color]['image_checked'])) {
                $checkImage = tbl_product_img::where('product_id', $productId)
                    ->where('color_id', $color_id)
                    ->first();

                if (empty($checkImage)) {
                    $ProductImageUploadPopup = 1;
                }

                $grouped[$color]['image_checked'] = true; // Mark as checked to prevent repeat
            }
        }
        // Convert to indexed array
        $ProductMoreInfo = array_values($grouped);
        return view('admin.published-stock', compact('ProductMoreInfo', 'productData', 'id', 'ProductImageUploadPopup'));
    }

    public function purchase_return()
    {
        $VenderList = tbl_vender::get();
        return view('admin.purchase-return', compact('VenderList'));
    }

    public function role()
    {
        return view('admin.role');
    }

    public function add_role()
    {
        $flag = "Add-Role";
        return view('admin.add-role', compact('flag'));
    }

    public function edit_role(request $request, $id)
    {
        $id = base64_decode($id);

        $flag = "Edit-Role";
        return view('admin.add-role', compact('flag', 'id'));
    }


    public function sales_replacement(Request $request)
    {
        $UserList = tbl_user::where('role_nm', 'User')->where('active_sts', 1)->get();

        $StepData = tbl_order_step::where('order_type', 3)->get();

        return view('admin.sales-replacement', compact('UserList', 'StepData'));
    }

    public function sales_return(Request $request)
    {
        $UserList = tbl_user::where('role_nm', 'User')->where('active_sts', 1)->get();

        $StepData = tbl_order_step::where('order_type', 4)->get();
        return view('admin.sales-return', compact('UserList', 'StepData'));
    }

    public function sell_product_market_place(Request $request, $product_id)
    {
        $ProductData = tbl_product::where('product_id', $product_id)->first();
        $MarketPlace = tbl_market_place::get();

        $productData = DB::table('tbl_product as a')
            ->join('tbl_category as b', 'a.category_id', '=', 'b.category_id')
            ->join('tbl_sub_category as c', 'a.sub_category_id', '=', 'c.sub_category_id')
            ->select('a.*', 'b.category_nm', 'c.sub_category_nm')
            ->where('a.product_id', $product_id)
            ->first();

        $data = DB::table('tbl_product_sell as a')
            ->join('tbl_color as b', 'a.color_id', '=', 'b.color_id')
            ->join('tbl_size as c', 'a.size_id', '=', 'c.size_id')
            ->select(
                'a.product_sell_id',
                'b.color_id',
                'b.color_nm',
                'c.size',
                'a.total_qty',
                'a.purchase_price',
                'a.reserve_qty',
                'a.sell_price',
                'a.offer_price',
                'a.status',
                'a.remain_qty'
            )
            ->where('a.product_id', $product_id)
            ->get();

        // Group by color
        $grouped = [];

        $ProductImageUploadPopup = 0;
        $productId = $productData->product_id;

        foreach ($data as $item) {
            $color = $item->color_nm;
            $color_id = $item->color_id;

            if (!isset($grouped[$color])) {
                $grouped[$color] = [
                    'color' => $color,
                    'color_id' => $color_id,
                    'product_data' => []
                ];
            }

            $grouped[$color]['product_data'][] = [
                'product_sell_id' => $item->product_sell_id,
                'size' => $item->size,
                'total_qty' => $item->total_qty,
                'purchase_price' => $item->purchase_price,
                'reserve_qty' => $item->reserve_qty,
                'sell_price' => $item->sell_price,
                'offer_price' => $item->offer_price,
                'status' => $item->status,
                'remain_qty' => $item->remain_qty
            ];


            if (!isset($grouped[$color]['image_checked'])) {
                $checkImage = tbl_product_img::where('product_id', $productId)
                    ->where('color_id', $color_id)
                    ->first();

                if (empty($checkImage)) {
                    $ProductImageUploadPopup = 1;
                }

                $grouped[$color]['image_checked'] = true; // Mark as checked to prevent repeat
            }
        }
        // Convert to indexed array
        $ProductMoreInfo = array_values($grouped);
        return view('admin.sell-product-market-place', compact('ProductData', 'MarketPlace', 'ProductMoreInfo'));
    }

    public function seo_page()
    {
        return view('admin.seo-page');
    }

    public function size()
    {
        return view('admin.size');
    }

    public function staff_list()
    {

        return view('admin.staff-list');
    }
    public function stock_history_details(Request $request, $invoice_no)
    {
        $invoice_no = base64_decode($invoice_no);
        return view('admin.stock-history-details', compact('invoice_no'));
    }

    public function stock_history(Request $request, $id)
    {
        return view('admin.stock-history');
    }

    public function stock_purchases()
    {
        $product_code = $this->generateProductID('PROD');

        $CategoryData = tbl_category::get();
        $SubCategoryData = tbl_sub_category::get();

        return view('admin.stock-purchases', compact('CategoryData', 'SubCategoryData', 'product_code'));
    }

    public function stock()
    {

        $ProductData = tbl_product::get();
        return view('admin.stock', compact('ProductData'));
    }

    public function sub_category()
    {
        $CategoryData = tbl_category::get();
        return view('admin.sub-category', compact('CategoryData'));
    }
    public function testimonial()
    {
        $TestimonialData = tbl_testimonial::get();
        return view('admin.testimonial', compact('TestimonialData'));
    }

    public function users()
    {
        return view('admin.users');
    }

    public function vender()
    {
        return view('admin.vender');
    }
    public function view_cancel()
    {
        return view('admin.view-cancel');
    }

    public function view_order(Request $request, $order_status, $order_id)
    {
        $decoded = \App\Support\AdminOrderUrl::decodeViewOrderParams($order_status, $order_id);
        $OrderId = $decoded['order_id'];
        $OrderStatusId = $decoded['order_status'];

        if ($OrderId <= 0) {
            abort(404, 'Order not found');
        }

        $page_id = "";

        $OrderData = tbl_order::where('order_id', $OrderId)
            ->where('order_status', $OrderStatusId)
            ->first();

        // RTO / return rows may use a stale status in the link — resolve by order_id.
        if (!$OrderData) {
            $OrderData = tbl_order::where('order_id', $OrderId)->first();
            if (!$OrderData) {
                abort(404, 'Order not found');
            }
            $OrderStatusId = (int) $OrderData->order_status;
        }

        if ($OrderStatusId == 1) {
            $page_id = "Manage-Order";
        } else if ($OrderStatusId == 2) {
            $page_id = "Cancellation-Request";
        } else if ($OrderStatusId == 3) {
            $page_id = "Return";
        } else if ($OrderStatusId == 4) {
            $page_id = "Return";
        }

        $activityOrderType = match ((int) $OrderStatusId) {
            2       => 2,
            3       => 3,
            4       => 4,
            default => 1,
        };

        // Sync live Delhivery status (handles external cancellation e.g. DTUP-210 / Seller cancelled)
        if (!empty($OrderData->awb_no)) {
            if ((int) $OrderData->order_status === 1 && (int) $OrderData->complete_status !== 1) {
                app(\App\Services\ShipmentStatusSyncService::class)->syncForwardOrder($OrderData);
            } else {
                app(\App\Services\ReturnShipmentSyncService::class)->syncOrder($OrderData);
            }
            $refreshed = tbl_order::where('order_id', $OrderId)->first();
            if ($refreshed && (int) $refreshed->order_status === 2 && (int) $OrderStatusId !== 2) {
                return redirect()->to(
                    \App\Support\AdminOrderUrl::viewOrder((int) $OrderId, 2)
                );
            }
            if ($refreshed) {
                $OrderData = $refreshed;
                $OrderStatusId = (int) $OrderData->order_status;
                if ($OrderStatusId === 2) {
                    $page_id = 'Cancellation-Request';
                }
            }
        }

        $BillingId = $OrderData->billing_id;

        $order_activity = $OrderData->order_activity;
        $coupon_code_id = $OrderData->coupon_code_id;
        $UserId = $OrderData->user_id;

        $StepName = tbl_order_step::where('step_id', $order_activity)
            ->where('order_type', $activityOrderType)
            ->first();

        // Load order-activity records scoped to this order type (avoid forward/cancel collisions).
        $orderActivities = tbl_order_activity::where('order_id', $OrderId)
            ->where('order_type', $activityOrderType)
            ->get()
            ->keyBy('order_status');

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


        $PurchaseProductData = DB::table('tbl_order_details as a')
            ->select(
                'a.*',
                'b.product_nm',
                'e.color_nm',
                'f.size'
            )
            ->join('tbl_product as b', 'a.product_id', '=', 'b.product_id')
            ->join('tbl_order as c', DB::raw('FIND_IN_SET(a.order_detail_id, c.order_dt_id)'), '>', DB::raw('0'))
            ->join('tbl_product_sell as d', 'a.product_sell_id', '=', 'd.product_sell_id')
            ->join('tbl_color as e', 'd.color_id', '=', 'e.color_id')
            ->join('tbl_size as f', 'd.size_id', '=', 'f.size_id')
            ->where('c.order_id', $OrderId)
            ->orderBy('b.product_nm', 'asc')
            ->get();

        // Compatibility aliases used by the front-end (dashboard view uses these names)
        $OrderproductData = $PurchaseProductData;

        // Razorpay / refund debug placeholder (dashboard view checks this)
        $razorpayError = null;


        $retuenImages = tbl_return_images::where('order_id', $OrderId)->where('status', 1)->get();

        $UserData = tbl_user::where('user_id', $UserId)->first();
        $refundDetail = RefundDetail::where('order_id', $OrderId)->where('user_id', $UserId)->latest('id')->first();

        $coupon_code_info  = tbl_coupon_code::where('code_id', $coupon_code_id)->first();

        $billingAddress = [];
        if ($BillingId != 0) {
            $billingAddress = tbl_shipping_billing_address::where('address_id', $BillingId)->first();
        }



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
        $locations  = [];   // stepIndex => location
        $PromisedDeliveryDate  = '';

        // Ensure these variables exist for the view (cancellation timeline)
        $cancelScan = null;
        $refundInfo = null;
        $refundStatus = null;
        // latestScan will hold the most recent scan's datetime/location for quick display
        $latestScan = null;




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

                // Prefer DB order_activity when it is ahead (sync may have updated before page load)
                if ((int) $OrderData->order_status === 1) {
                    if ((int) $OrderData->order_activity === 7) {
                        $currentStepIndex = 0;
                    } else {
                        $dbStepIndex = max(0, (int) $OrderData->order_activity - 1);
                        if ((int) $OrderData->order_activity >= 6) {
                            $currentStepIndex = 6;
                        } elseif ($dbStepIndex > $currentStepIndex) {
                            $currentStepIndex = $dbStepIndex;
                        }
                    }
                }

                // Fill missing timestamps from tbl_order_activity (forward steps only)
                if ((int) $OrderData->order_status === 1 && !empty($orderActivities)) {
                    foreach ($orderActivities as $act) {
                        if ((int) ($act->order_type ?? 1) !== 1) {
                            continue;
                        }
                        $idx = (int) $act->order_status - 1;
                        if ($idx >= 0 && $idx <= 5 && empty($statusTime[$idx]) && !empty($act->datetime)) {
                            $statusTime[$idx] = $act->datetime;
                        }
                    }
                }

                // ---------------- SCANS → latest scan + delivered flag ----------------
                if (!empty($shipment['Scans'])) {
                    $latestScan = null;
                    $markedDelivered = false;
                    foreach ($shipment['Scans'] as $scan) {
                        $detail = $scan['ScanDetail'] ?? [];
                        $scanTime = $detail['ScanDateTime'] ?? null;
                        if ($scanTime) {
                            $ts = is_numeric($scanTime) ? (int) $scanTime : strtotime($scanTime);
                            if ($ts && (!isset($latestScan['ts']) || $ts > $latestScan['ts'])) {
                                $latestScan = [
                                    'ts' => $ts,
                                    'datetime' => $scanTime,
                                    'location' => $detail['ScannedLocation'] ?? null,
                                    'status' => $detail['Scan'] ?? null,
                                ];
                            }
                        }

                        if (
                            strtolower($detail['Scan'] ?? '') === 'delivered'
                            && !$markedDelivered
                            && (int) $OrderData->order_activity !== 7
                        ) {
                            tbl_order::where('order_id', $OrderId)->update(['complete_status' => 1]);
                            $OrderData->complete_status = 1;
                            $markedDelivered = true;
                            $currentStepIndex = 6;
                        }
                    }
                    if (!empty($latestScan) && is_numeric($latestScan['datetime'])) {
                        $latestScan['datetime'] = date('c', (int) $latestScan['datetime']);
                    }
                    if (empty($latestScan) && !empty($statusTime)) {
                        krsort($statusTime);
                        foreach ($statusTime as $idx => $s) {
                            if (!empty($s)) {
                                $latestScan = [
                                    'datetime' => $s,
                                    'location' => $locations[$idx] ?? null,
                                ];
                                break;
                            }
                        }
                    }
                    // If the DB order status is 'cancelled' (2), try to extract the cancel scan
                    $cancelScan = null;
                    if ($OrderData->order_status == 2 && !empty($shipment['Scans'])) {
                        foreach ($shipment['Scans'] as $scan) {
                            $detail = $scan['ScanDetail'] ?? [];
                            $scanCode = strtoupper($detail['StatusCode'] ?? '');
                            if ($scanCode === 'DTUP-210' || stripos($detail['Instructions'] ?? '', 'cancel') !== false || stripos($detail['Scan'] ?? '', 'cancel') !== false) {
                                $cancelScan = $detail;
                                break;
                            }
                        }

                        if ($cancelScan) {
                            // cancelScan used by buildCancellationTimeline() below
                        }
                    }
                }
            }
        }

        if ((int) $OrderData->order_status === 2) {
            $cancelActivities = tbl_order_activity::where('order_id', $OrderId)
                ->where('order_type', 2)
                ->orderBy('order_status')
                ->get()
                ->keyBy('order_status');

            $built = $this->buildCancellationTimeline(
                $OrderData,
                $cancelActivities,
                $cancelScan,
                $orderRefundInfo
            );

            $timelineSteps    = $built['timelineSteps'];
            $currentStepIndex = $built['currentStepIndex'];
            $statusTime       = $built['statusTime'];
            $locations        = $built['locations'];
            if (!empty($built['refundInfo'])) {
                $refundInfo = $built['refundInfo'];
            }
        }

        // Fallback: If order is delivered but no Delhivery data, mark all steps as completed
        if (
            (int) $OrderData->order_status === 1
            && (int) $OrderData->order_activity !== 7
            && $OrderData->complete_status == 1
            && $currentStepIndex < 6
        ) {
            $currentStepIndex = 6;
            // If no timestamps from Delhivery, use order dates as fallback
            if (empty($statusTime[0])) {
                $statusTime[0] = $OrderData->order_date ?? null;
            }
            if (empty($statusTime[5])) {
                $statusTime[5] = $OrderData->updated_at ?? $OrderData->order_date ?? null;
            }
        }


        // DEBUG: log timeline internals to help diagnose premature timestamps
        try {
            Log::info('view-order timeline debug', [
                'order_id' => $OrderId,
                'awb' => $awb,
                'status' => $status,
                'currentStepIndex' => $currentStepIndex,
                'statusTime' => $statusTime,
                'locations' => $locations,
                'latestScan' => $latestScan,
            ]);
        } catch (\Exception $e) {
            // ignore logging errors
        }

        $InvoiceSettingData = \App\Models\tbl_setting::where('id', 1)->first();
        $invoiceData = app(\App\Services\InvoiceService::class)->build((int) $OrderId, false);

        return view('admin.view-order', compact(
            'OrderData',
            'invoiceData',
            'OrderStatusId',
            'PurchaseProductData',
            'OrderproductData',
            'UserData',
            'page_id',
            'retuenImages',
            'coupon_code_info',
            'billingAddress',
            'timelineSteps',
            'currentStepIndex',
            'statusTime',
            'awb',
            'status',
            'locations',
            'PromisedDeliveryDate',
            'cancelScan',
            'refundInfo',
            'refundStatus',
            'razorpayError',
            'latestScan',
            'orderActivities',
            'replacementNewOrder',
            'replacementNewOrderActivities',
            'orderRefundInfo',
            'refundDetail',
            'InvoiceSettingData'
        ));
    }


    public function view_replacement()
    {
        return view('admin.view-replacement');
    }

    public function view_return()
    {
        return view('admin.view-return');
    }

    public function webiste_setting()
    {
        $settingData = tbl_setting::where('id', 1)->first();
        return view('admin.webiste-setting', compact('settingData'));
    }
    public function not_authorized()
    {
        return view('admin.not-authorized');
    }
    // app/Models/User.php or app/Helpers/Helper.php
    public function generateStaffID($prefix)
    {
        $lastUser = tbl_user::where('role_nm', 'Admin') // Optional: only staff-type users
            ->orderBy('user_id', 'desc')
            ->first();

        $number = 1;

        if ($lastUser && preg_match('/BLZ-STF(\d+)/', $lastUser->user_common_id, $matches)) {
            $number = (int)$matches[1] + 1;
        }

        return $prefix . str_pad($number, 4, '0', STR_PAD_LEFT); // STF0001, STF0002, etc.
    }



    public function generateProductID($prefix)
    {
        $lastProduct = tbl_product::orderBy('product_id', 'desc')->first();

        $number = 1;

        if ($lastProduct && preg_match('/PROD(\d+)/', $lastProduct->product_cd, $matches)) {
            $number = (int)$matches[1] + 1;
        }

        return $prefix . str_pad($number, 4, '0', STR_PAD_LEFT); // STF0001, STF0002, etc.
    }

    public function logout(request $request)
    {
        $request->session()->forget('admin_user_id');
        $request->session()->forget('admin_name');
        $request->session()->forget('admin_email');
        $request->session()->forget('admin_last_login');
        $request->session()->forget('admin_role_nm');
        $request->session()->forget('admin_role_id');
        $request->session()->forget('admin_active_sts');
        $request->session()->forget('admin_current_login');


        // $request->session()->flush();
        return redirect('/admin/login');
    }

    public function contentManagement()
    {
        // Fetch Hero Banner data (single row)
        $heroBanner = tbl_hero_banner::first();

        // Fetch all Features ordered by display_order
        $features = tbl_features::orderBy('display_order', 'ASC')->get();

        return view('admin.content-management', compact('heroBanner', 'features'));
    }

    public function hero_banner()
    {
        $heroBanner = tbl_hero_banner::first();
        return view('admin.hero.index', compact('heroBanner'));
    }

    /**
     * Shop Videos Management
     */
    public function shopVideos()
    {
        $ShopVideosData = tbl_shop_videos::orderBy('display_order', 'ASC')->get();
        $videoCount = tbl_shop_videos::count();
        return view('admin.shop-videos', compact('ShopVideosData', 'videoCount'));
    }

    /**
     * Serve feature images from resources folder
     */
    public function serveFeatureImage($filename)
    {
        $path = resource_path('assets/upload/features/' . $filename);
        
        if (!file_exists($path)) {
            abort(404);
        }
        
        $file = file_get_contents($path);
        $type = mime_content_type($path);
        
        return response($file, 200)->header('Content-Type', $type);
    }

    /**
     * Serve video thumbnail images from resources folder
     */
    public function serveVideoThumbnail($filename)
    {
        $path = resource_path('assets/upload/video_thumbnail/' . $filename);
        
        if (!file_exists($path)) {
            abort(404);
        }
        
        $file = file_get_contents($path);
        $type = mime_content_type($path);
        
        return response($file, 200)->header('Content-Type', $type);
    }

    /**
     * Serve video files from resources folder
     */
    public function serveVideo($filename)
    {
        $path = resource_path('assets/upload/videos/' . $filename);
        
        if (!file_exists($path)) {
            abort(404);
        }
        
        $file = file_get_contents($path);
        $type = mime_content_type($path);
        
        return response($file, 200)
            ->header('Content-Type', $type)
            ->header('Accept-Ranges', 'bytes');
    }

    /**
     * Product Reviews Management
     */
    public function productReviews()
    {
        return view('admin.product-reviews');
    }

    /**
     * Get product reviews data for DataTables
     */
    public function getProductReviewsData(Request $request)
    {
        try {
            $draw = $request->get('draw', 1);
            $start = $request->get('start', 0);
            $length = $request->get('length', 10);
            $search = $request->get('search', []);
            $searchValue = isset($search['value']) ? $search['value'] : '';
            $statusFilter = $request->get('status', '');

            $query = tbl_product_review::with(['product', 'user', 'images']);

            // Filter by status
            if ($statusFilter !== '') {
                $query->where('status', $statusFilter);
            }

            // Search
            if (!empty($searchValue)) {
                $query->where(function($q) use ($searchValue) {
                    $q->where('name', 'like', "%{$searchValue}%")
                      ->orWhere('email', 'like', "%{$searchValue}%")
                      ->orWhere('description', 'like', "%{$searchValue}%")
                      ->orWhereHas('product', function($pq) use ($searchValue) {
                          $pq->where('product_nm', 'like', "%{$searchValue}%");
                      });
                });
            }

            $totalRecords = tbl_product_review::count();
            $filteredRecords = $query->count();

            $reviews = $query->orderBy('review_id', 'DESC')
                            ->skip($start)
                            ->take($length)
                            ->get();

            $data = [];
            foreach ($reviews as $index => $review) {
                // Product info with image
                $productHtml = '<div class="d-flex align-items-center">';
                if ($review->product && $review->product->product_thumbnail_img) {
                    $productHtml .= '<img src="' . config('app.url') . 'resources/assets/upload/product_thumbnail_img/' . $review->product->product_thumbnail_img . '" 
                                         alt="Product" class="review-image me-2">';
                }
                $productHtml .= '<div><strong>' . ($review->product ? $review->product->product_nm : 'N/A') . '</strong><br>';
                $productHtml .= '<small class="text-muted">ID: ' . $review->product_id . '</small></div></div>';

                // Customer info
                $customerHtml = '<div><strong>' . htmlspecialchars($review->name) . '</strong><br>';
                $customerHtml .= '<small class="text-muted">' . htmlspecialchars($review->email) . '</small></div>';

                // Rating stars
                $ratingHtml = '<div class="star-rating">';
                for ($i = 1; $i <= 5; $i++) {
                    if ($i <= $review->star) {
                        $ratingHtml .= '<i class="bx bxs-star"></i>';
                    } else {
                        $ratingHtml .= '<i class="bx bx-star"></i>';
                    }
                }
                $ratingHtml .= ' <span class="text-muted">(' . $review->star . ')</span></div>';

                // Review text (truncated)
                $reviewText = strlen($review->description) > 100 
                    ? substr(htmlspecialchars($review->description), 0, 100) . '...' 
                    : htmlspecialchars($review->description);

                // Images count
                $imageCount = $review->images->count();
                $imagesHtml = $imageCount > 0 
                    ? '<span class="badge bg-info">' . $imageCount . ' Image(s)</span>' 
                    : '<span class="text-muted">No images</span>';

                // Status badge
                $statusBadge = '';
                switch ($review->status) {
                    case 0:
                        $statusBadge = '<span class="badge badge-pending">Pending</span>';
                        break;
                    case 1:
                        $statusBadge = '<span class="badge badge-approved">Approved</span>';
                        break;
                    case 2:
                        $statusBadge = '<span class="badge badge-rejected">Rejected</span>';
                        break;
                }

                // Action buttons - Only View button
                $actionHtml = '<button type="button" class="btn btn-sm btn-primary" onclick="viewReviewDetail(' . $review->review_id . ')" title="View Review">
                                <i class="bx bx-show"></i> View
                              </button>';

                $data[] = [
                    'DT_RowIndex' => $start + $index + 1,
                    'product' => $productHtml,
                    'customer' => $customerHtml,
                    'rating' => $ratingHtml,
                    'review' => $reviewText,
                    'images' => $imagesHtml,
                    'date' => date('d M Y', strtotime($review->created_at)),
                    'status_badge' => $statusBadge,
                    'action' => $actionHtml
                ];
            }

            return response()->json([
                'draw' => intval($draw),
                'recordsTotal' => $totalRecords,
                'recordsFiltered' => $filteredRecords,
                'data' => $data
            ]);
        } catch (\Exception $e) {
            Log::error('Product Reviews DataTable Error: ' . $e->getMessage());
            return response()->json([
                'draw' => 0,
                'recordsTotal' => 0,
                'recordsFiltered' => 0,
                'data' => [],
                'error' => $e->getMessage()
            ], 200);
        }
    }

    /**
     * Get product review detail
     */
    public function getProductReviewDetail($reviewId)
    {
        $review = tbl_product_review::with(['product', 'user', 'images'])->find($reviewId);
        
        if (!$review) {
            return response()->json([
                'status' => 0,
                'message' => 'Review not found'
            ]);
        }

        // Customer Avatar
        $customerInitial = strtoupper(substr($review->name, 0, 1));
        
        // Star Rating HTML
        $starsHtml = '';
        for ($i = 1; $i <= 5; $i++) {
            if ($i <= $review->star) {
                $starsHtml .= '<i class="bx bxs-star" style="color: #ffc107; font-size: 28px;"></i>';
            } else {
                $starsHtml .= '<i class="bx bx-star" style="color: #ddd; font-size: 28px;"></i>';
            }
        }
        
        // Product Image
        $productImage = '';
        if ($review->product && $review->product->product_thumbnail_img) {
            $productImage = '<img src="' . config('app.url') . 'resources/assets/upload/product_thumbnail_img/' . $review->product->product_thumbnail_img . '" 
                                 alt="Product" style="max-width: 100px; border-radius: 8px;">';
        }
        
        // Review Images
        $imagesHtml = '';
        if ($review->images->count() > 0) {
            $imagesHtml = '<div class="row g-2 mt-3">';
            foreach ($review->images as $image) {
                $imagesHtml .= '<div class="col-md-3">
                                <img src="' . config('app.url') . 'resources/assets/upload/review_images/' . $image->image_path . '" 
                                     alt="Review Image" 
                                     class="img-fluid rounded shadow-sm" 
                                     style="cursor: pointer; max-height: 150px; object-fit: cover;"
                                     onclick="window.open(this.src, \'_blank\')">
                              </div>';
            }
            $imagesHtml .= '</div>';
        }

        $html = '
        <div class="review-detail-container">
            <!-- Product Info -->
            <div class="card mb-3" style="background: #f8f9fa;">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        ' . $productImage . '
                        <div class="ms-3">
                            <h6 class="mb-1">Product</h6>
                            <h5 class="mb-0">' . ($review->product ? $review->product->product_nm : 'N/A') . '</h5>
                            <small class="text-muted">Product ID: ' . $review->product_id . '</small>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Customer Info -->
            <div class="card mb-3">
                <div class="card-body">
                    <h6 class="mb-3">Customer Information</h6>
                    <div class="d-flex align-items-center">
                        <div class="customer-avatar">
                            ' . $customerInitial . '
                        </div>
                        <div class="ms-3">
                            <h5 class="mb-1">' . htmlspecialchars($review->name) . '</h5>
                            <p class="mb-0 text-muted"><i class="bx bx-envelope me-1"></i>' . htmlspecialchars($review->email) . '</p>
                            <small class="text-muted"><i class="bx bx-calendar me-1"></i>' . date('d M Y, h:i A', strtotime($review->created_at)) . '</small>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Rating -->
            <div class="card mb-3">
                <div class="card-body">
                    <h6 class="mb-3">Rating</h6>
                    <div class="d-flex align-items-center">
                        <div class="star-display">
                            ' . $starsHtml . '
                        </div>
                        <span class="ms-3 h4 mb-0">' . $review->star . ' out of 5</span>
                    </div>
                </div>
            </div>
            
            <!-- Review Text -->
            <div class="card mb-3">
                <div class="card-body">
                    <h6 class="mb-3">Review</h6>
                    <p style="font-size: 15px; line-height: 1.8; color: #333; white-space: pre-wrap;">' . htmlspecialchars($review->description) . '</p>
                </div>
            </div>
            
            <!-- Review Images -->
            ' . ($review->images->count() > 0 ? '
            <div class="card">
                <div class="card-body">
                    <h6 class="mb-3">Review Images (' . $review->images->count() . ')</h6>
                    ' . $imagesHtml . '
                    <small class="text-muted d-block mt-2"><i class="bx bx-info-circle me-1"></i>Click on images to view in full size</small>
                </div>
            </div>
            ' : '') . '
        </div>';

        return response()->json([
            'status' => 1,
            'html' => $html,
            'review_status' => $review->status
        ]);
    }

    /**
     * Serve review images from resources folder
     */
    public function serveReviewImage($filename)
    {
        // Security: strip any path components, allow only safe filenames
        $filename = basename($filename);
        if (!preg_match('/^[a-zA-Z0-9_\-\.]+$/', $filename)) {
            abort(404);
        }

        $path = resource_path('assets/upload/review_images/' . $filename);

        if (!file_exists($path)) {
            abort(404);
        }

        $type = mime_content_type($path);
        // Only serve image files
        if (!str_starts_with($type, 'image/')) {
            abort(403);
        }

        $file = file_get_contents($path);
        return response($file, 200)->header('Content-Type', $type);
    }

    /**
     * Serve blog images from resources folder
     */
    public function serveBlogImage($filename)
    {
        $filename = basename($filename);
        if (!preg_match('/^[a-zA-Z0-9_\-\.]+$/', $filename)) {
            abort(404);
        }

        $path = resource_path('assets/upload/blog_img/' . $filename);

        if (!file_exists($path)) {
            abort(404);
        }

        $type = mime_content_type($path);
        if (!str_starts_with($type, 'image/')) {
            abort(403);
        }

        $file = file_get_contents($path);
        return response($file, 200)->header('Content-Type', $type);
    }

    /**
     * Serve impact images from resources folder
     */
    public function serveImpactImage($filename)
    {
        $filename = basename($filename);
        if (!preg_match('/^[a-zA-Z0-9_\-\.]+$/', $filename)) {
            abort(404);
        }

        $path = resource_path('assets/upload/impact_img/' . $filename);

        if (!file_exists($path)) {
            abort(404);
        }

        $type = mime_content_type($path);
        if (!str_starts_with($type, 'image/')) {
            abort(403);
        }

        $file = file_get_contents($path);
        return response($file, 200)->header('Content-Type', $type);
    }

    public function accessories()
    {
        $subCategories = tbl_sub_category::orderBy('seq_no')->get();
        return view('admin.accessories', compact('subCategories'));
    }

    /**
     * Build cancellation progress bar from DB state (works even without Delhivery cancel scan).
     */
    private function buildCancellationTimeline(
        $order,
        $cancelActivities,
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
        if (empty($statusTime[$finalIdx])) {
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
                if (empty($statusTime[2])) {
                    $statusTime[2] = $statusTime[1] ?? null;
                }
                if ($activity < 4) {
                    $currentStepIndex = max($currentStepIndex, 2);
                }
            } elseif (in_array($rstat, ['pending', 'processing'], true) && $activity < 2) {
                $currentStepIndex = max($currentStepIndex, 1);
            }
        }

        return [
            'timelineSteps'    => $timelineSteps,
            'currentStepIndex' => $currentStepIndex,
            'statusTime'       => $statusTime,
            'locations'        => $locations,
            'refundInfo'       => $refundInfo,
        ];
    }

    public function cart_products()
    {
        return view('admin.cart-products');
    }
}

