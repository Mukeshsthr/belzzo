<?php

namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use DateTime;
use DateInterval;
use Illuminate\Support\Facades\Http;
use Carbon\Carbon;

class ProductController extends Controller
{
    public function addToCart(Request $request)
    {
        $request->validate([
            "product_id" => "required|exists:tbl_product,product_id",
            "product_sell_id" =>
                "required|exists:tbl_product_sell,product_sell_id",
            "qty" => "required|integer|min:1",
            "user_id" => "nullable|exists:tbl_user,user_id",
        ]);

        if (empty($request->user_id)) {
            return response()->json(
                [
                    "status" => false,
                    "message" => "user_id is required",
                ],
                400
            );
        }

        // Build query condition
        $cartQuery = DB::table("tbl_cart")
            ->where("product_id", $request->product_id)
            ->where("product_sell_id", $request->product_sell_id);

        if (!empty($request->user_id)) {
            $cartQuery->where("user_id", $request->user_id);
        } else {
            $cartQuery->where("usertemp_id", $request->usertemp_id);
        }

        $existingCart = $cartQuery->first();

        if ($existingCart) {
            // ❌ Already in cart
            return response()->json(
                [
                    "status" => false,
                    "message" => "Product already in cart",
                ],
                200
            );
        }

        // ✅ Insert new cart row
        DB::table("tbl_cart")->insert([
            "user_id" => $request->user_id,
            "product_id" => $request->product_id,
            "product_sell_id" => $request->product_sell_id,
            "qty" => $request->qty,
            "created_at" => now(),
            "updated_at" => now(),
        ]);

        return response()->json(
            [
                "status" => true,
                "message" => "Product added to cart successfully",
            ],
            201
        );
    }

    public function getCartData(Request $request)
    {
        $request->validate([
            "user_id" => "required|exists:tbl_user,user_id",
        ]);

        // Fetch cart with product & related details
        $cartItems = DB::table("tbl_cart as c")
            ->join("tbl_product as p", "c.product_id", "=", "p.product_id")
            ->join(
                "tbl_category as cat",
                "p.category_id",
                "=",
                "cat.category_id"
            )
            ->join(
                "tbl_sub_category as sub",
                "p.sub_category_id",
                "=",
                "sub.sub_category_id"
            )
            ->join("tbl_product_sell as ps", function ($join) {
                $join
                    ->on("c.product_sell_id", "=", "ps.product_sell_id")
                    ->where("ps.status", 1);
            })
            ->leftJoin("tbl_color as clr", "ps.color_id", "=", "clr.color_id")
            ->leftJoin("tbl_size as sz", "ps.size_id", "=", "sz.size_id")
            ->select(
                "c.cart_id",
                "c.user_id",
                "c.usertemp_id",
                "c.product_id",
                "c.product_sell_id",
                "c.qty",

                "p.product_nm",
                "p.product_description",
                "p.product_thumbnail_img",
                "p.discount",

                "cat.category_id",
                "cat.category_nm",
                "sub.sub_category_id",
                "sub.sub_category_nm",

                "ps.sell_price",
                "ps.offer_price",
                "ps.color_id",
                "ps.size_id",

                "clr.color_nm",
                "clr.color_cd",
                "sz.size"
            )
            ->where("c.user_id", $request->user_id)
            ->get();

        if ($cartItems->isEmpty()) {
            return response()->json(
                [
                    "status" => true,
                    "message" => "Cart is empty",
                    "data" => [],
                ],
                200
            );
        }

        return response()->json(
            [
                "status" => true,
                "message" => "Cart data fetched successfully",
                "data" => $cartItems,
            ],
            200
        );
    }

    public function updateCart(Request $request)
    {
        $request->validate([
            "cart_id" => "required|exists:tbl_cart,cart_id",
            "qty" => "required|integer|min:1",
        ]);

        DB::table("tbl_cart")
            ->where("cart_id", $request->cart_id)
            ->update([
                "qty" => $request->qty,
                "updated_at" => now(),
            ]);

        return response()->json(
            [
                "status" => true,
                "message" => "Cart updated successfully",
            ],
            200
        );
    }

    public function removeFromCart(Request $request)
    {
        $request->validate([
            "cart_id" => "required|exists:tbl_cart,cart_id",
        ]);

        DB::table("tbl_cart")
            ->where("cart_id", $request->cart_id)
            ->delete();

        return response()->json(
            [
                "status" => true,
                "message" => "Product removed from cart successfully",
            ],
            200
        );
    }

    public function applyCoupon(Request $request)
    {
        $request->validate([
            "user_id" => "required|exists:tbl_user,user_id",
            "coupon_code" => "required",
            "order_amount" => "required",
        ]);

        $today = now()->toDateString();

        // Fetch coupon
        $coupon = DB::table("tbl_coupon_code")
            ->where("coupon_code", $request->coupon_code)
            ->first();

        if (!$coupon) {
            return response()->json(
                [
                    "status" => false,
                    "message" => "Invalid coupon code",
                ],
                404
            );
        }

        // ✅ Active check
        if ($coupon->active_status != 1) {
            return response()->json(
                [
                    "status" => false,
                    "message" => "This coupon is not active",
                ],
                400
            );
        }

        // ✅ Date validation
        if (!empty($coupon->valid_from) && $today < $coupon->valid_from) {
            return response()->json(
                [
                    "status" => false,
                    "message" => "This coupon is not valid yet",
                ],
                400
            );
        }
        if (!empty($coupon->valid_till) && $today > $coupon->valid_till) {
            return response()->json(
                [
                    "status" => false,
                    "message" => "This coupon has expired",
                ],
                400
            );
        }

        // ✅ Min purchase check
        if ($request->order_amount < $coupon->min_purchase_amount) {
            return response()->json(
                [
                    "status" => false,
                    "message" =>
                        "Minimum purchase amount should be ₹" .
                        $coupon->min_purchase_amount,
                ],
                400
            );
        }

        // ✅ Overall usage check
        $totalUsage = DB::table("tbl_coupon_code_history")
            ->where("coupon_code_id", $coupon->code_id)
            ->count();

        if (
            $coupon->total_usage_limit > 0 &&
            $totalUsage >= $coupon->total_usage_limit
        ) {
            return response()->json(
                [
                    "status" => false,
                    "message" =>
                        "This coupon has reached its maximum usage limit",
                ],
                400
            );
        }

        // ✅ Per-user usage check
        $userUsage = DB::table("tbl_coupon_code_history")
            ->where("coupon_code_id", $coupon->code_id)
            ->where("user_id", $request->user_id)
            ->count();

        if (
            $coupon->use_time_limit > 0 &&
            $userUsage >= $coupon->use_time_limit
        ) {
            return response()->json(
                [
                    "status" => false,
                    "message" =>
                        "You have already used this coupon maximum allowed times",
                ],
                400
            );
        }

        // ✅ Applicable_for check (basic)
        if ($coupon->applicable_for == 2 && $userUsage > 0) {
            return response()->json(
                [
                    "status" => false,
                    "message" => "This coupon is only valid for new users",
                ],
                400
            );
        }

        // ✅ Calculate discount
        $discountAmount = 0;
        $finalAmount = $request->order_amount;

        if (strtolower($coupon->discount_type) === "flat" || strtolower($coupon->discount_type) === "fixed") {
            $discountAmount = (float) $coupon->discount;
        } elseif (strtolower($coupon->discount_type) === "percentage") {
            $discountAmount =
                ($request->order_amount * $coupon->discount) / 100;
        }

        if ($discountAmount > $request->order_amount) {
            $discountAmount = $request->order_amount;
        }

        $finalAmount -= $discountAmount;

        return response()->json(
            [
                "status" => true,
                "message" => "Coupon applied successfully",
                "data" => [
                    "code_id" => $coupon->code_id,
                    "coupon_code" => $coupon->coupon_code,
                    "discount_type" => $coupon->discount_type,
                    "discount_value" => $coupon->discount,
                    "discount_amount" => round($discountAmount, 2),
                    "final_amount" => round($finalAmount, 2),
                    "coupon_desc" => $coupon->coupon_desc,
                ],
            ],
            200
        );
    }

    // // ✅ Get Order History with Product Details
    // public function getOrderHistory(Request $request)
    // {
    //     if (!$request->user_id) {
    //         return response()->json(
    //             [
    //                 "status" => false,
    //                 "message" => "User ID is required",
    //             ],
    //             400
    //         );
    //     }

    //     $orders = DB::table("tbl_order")
    //         ->where("user_id", $request->user_id)
    //         ->orderBy("order_id", "DESC")
    //         ->get();

    //     if ($orders->isEmpty()) {
    //         return response()->json(
    //             [
    //                 "status" => false,
    //                 "message" => "No orders found for this user",
    //                 "data" => [],
    //             ],
    //             404
    //         );
    //     }

    //     // ✅ Status Map
    //     $statusMap = [
    //         1 => "Order Placed",
    //         2 => "Order Cancelled",
    //         3 => "Order Replacement",
    //         4 => "Order Returned",
    //     ];

    //     $orders = $orders->map(function ($order) use ($statusMap) {
    //         $order->status_message =
    //             $statusMap[$order->order_status] ?? "Unknown Status";

    //         // 🔹 Handle comma-separated order_detail_ids
    //         $orderDetailIds = explode(",", $order->order_dt_id);

    //         // Fetch order details
    //         $orderDetails = DB::table("tbl_order_details")
    //             ->whereIn("order_detail_id", $orderDetailIds)
    //             ->get();

    //         $products = [];

    //         foreach ($orderDetails as $detail) {
    //             $product = DB::table("tbl_product")
    //                 ->where("product_id", $detail->product_id)
    //                 ->first();

    //             $sell = DB::table("tbl_product_sell")
    //                 ->where("product_sell_id", $detail->product_sell_id)
    //                 ->first();

    //             $products[] = [
    //                 "order_detail_id" => $detail->order_detail_id,
    //                 "product_id" => $detail->product_id,
    //                 "product_name" => $product->product_nm ?? null,
    //                 "product_description" => $product->product_description,
    //                 "product_image" => $product->product_thumbnail_img ?? null,
    //                 "product_sell_id" => $detail->product_sell_id,
    //                 "sell_price" => $sell->sell_price ?? null,
    //                 "mrp_price" => $sell->mrp_price ?? null,
    //                 "quantity" => $detail->qty ?? null,
    //             ];
    //         }

    //         $order->products = $products;

    //         return $order;
    //     });

    //     return response()->json(
    //         [
    //             "status" => true,
    //             "message" => "Order history fetched successfully",
    //             "data" => $orders,
    //         ],
    //         200
    //     );
    // }

    public function getOrderHistory(Request $request)
{
    if (!$request->user_id) {
        return response()->json([
            "status" => false,
            "message" => "User ID is required",
        ], 400);
    }

    $orders = DB::table("tbl_order")
        ->where("user_id", $request->user_id)
        ->orderBy("order_id", "DESC")
        ->get();

    if ($orders->isEmpty()) {
        return response()->json([
            "status" => false,
            "message" => "No orders found for this user",
            "data" => [],
        ], 404);
    }

    // ✅ Status Map
    $statusMap = [
        1 => "Order Placed",
        2 => "Order Cancelled",
        3 => "Order Replacement",
        4 => "Order Returned",
    ];

    $orders = $orders->map(function ($order) use ($statusMap) {
        $order->status_message = $statusMap[$order->order_status] ?? "Unknown Status";

        // 🔹 Handle comma-separated order_detail_ids
        $orderDetailIds = explode(",", $order->order_dt_id);

        // ✅ Fetch order details
        $orderDetails = DB::table("tbl_order_details")
            ->whereIn("order_detail_id", $orderDetailIds)
            ->get();

        $products = [];

        foreach ($orderDetails as $detail) {
            $product = DB::table("tbl_product")
                ->where("product_id", $detail->product_id)
                ->first();

            $sell = DB::table("tbl_product_sell")
                ->where("product_sell_id", $detail->product_sell_id)
                ->first();

            $products[] = [
                "order_detail_id" => $detail->order_detail_id,
                "product_id" => $detail->product_id,
                "product_name" => $product->product_nm ?? null,
                "product_description" => $product->product_description ?? null,
                "product_image" => $product->product_thumbnail_img ?? null,
                "product_sell_id" => $detail->product_sell_id,
                "sell_price" => $sell->sell_price ?? null,
                "mrp_price" => $sell->mrp_price ?? null,
                "quantity" => $detail->qty ?? null,
            ];
        }

        $order->products = $products;

        // ✅ Fetch steps for this order type
        $steps = DB::table("tbl_order_step")
            ->where("order_type", $order->order_status)
            ->orderBy("step_id", "ASC")
            ->get();

        // ✅ Fetch all completed steps for this order
        $completedSteps = DB::table("tbl_order_activity")
            ->where("order_id", $order->order_id)
            ->pluck("order_status")
            ->toArray();

        // ✅ Determine which steps are completed
        $steps = $steps->map(function ($step) use ($completedSteps) {
            $step->isCompleted = in_array($step->step_id, $completedSteps);
            return $step;
        });

        // ✅ Determine current step (latest completed one)
        $currentStep = null;
        if (!empty($completedSteps)) {
            $latestStepId = max($completedSteps);
            $currentStep = DB::table("tbl_order_step")
                ->where("step_id", $latestStepId)
                ->first();
        }

        // ✅ Attach to order
        $order->steps = $steps;
        $order->current_status = $currentStep ? $currentStep->step_name : "Pending";

        return $order;
    });

    return response()->json([
        "status" => true,
        "message" => "Order history fetched successfully",
        "data" => $orders,
    ], 200);
}

//     public function getOrderDetails(Request $request)
// {
//     // ✅ Validate required fields
//     if (!$request->order_id) {
//         return response()->json([
//             "status" => false,
//             "message" => "Order ID is required",
//         ], 400);
//     }

//     // ✅ Fetch order by ID
//     $order = DB::table("tbl_order")
//         ->where("order_id", $request->order_id)
//         ->first();

//     if (!$order) {
//         return response()->json([
//             "status" => false,
//             "message" => "Order not found",
//             "data" => [],
//         ], 404);
//     }

//     // ✅ Status Map
//     $statusMap = [
//         1 => "Order Placed",
//         2 => "Order Cancelled",
//         3 => "Order Replacement",
//         4 => "Order Returned",
//     ];

//     // ✅ Add status message
//     $order->status_message = $statusMap[$order->order_status] ?? "Unknown Status";

//     // 🔹 Handle comma-separated order_detail_ids
//     $orderDetailIds = explode(",", $order->order_dt_id);

//     // ✅ Fetch order details
//     $orderDetails = DB::table("tbl_order_details")
//         ->whereIn("order_detail_id", $orderDetailIds)
//         ->get();

//     $products = [];

//     foreach ($orderDetails as $detail) {
//         $product = DB::table("tbl_product")
//             ->where("product_id", $detail->product_id)
//             ->first();

//         $sell = DB::table("tbl_product_sell")
//             ->where("product_sell_id", $detail->product_sell_id)
//             ->first();

//         $products[] = [
//             "order_detail_id" => $detail->order_detail_id,
//             "product_id" => $detail->product_id,
//             "product_name" => $product->product_nm ?? null,
//             "product_description" => $product->product_description ?? null,
//             "product_image" => $product->product_thumbnail_img ?? null,
//             "product_sell_id" => $detail->product_sell_id,
//             "sell_price" => $sell->sell_price ?? null,
//             "mrp_price" => $sell->mrp_price ?? null,
//             "quantity" => $detail->qty ?? null,
//         ];
//     }

//     // ✅ Attach products to order
//     $order->products = $products;

//     return response()->json([
//         "status" => true,
//         "message" => "Order details fetched successfully",
//         "data" => $order,
//     ], 200);
// }

// public function getOrderDetails(Request $request)
// {
//     // ✅ Validate required fields
//     if (!$request->order_id) {
//         return response()->json([
//             "status" => false,
//             "message" => "Order ID is required",
//         ], 400);
//     }

//     // ✅ Fetch order by ID
//     $order = DB::table("tbl_order")
//         ->where("order_id", $request->order_id)
//         ->first();

//     if (!$order) {
//         return response()->json([
//             "status" => false,
//             "message" => "Order not found",
//             "data" => [],
//         ], 404);
//     }

//     // ✅ Status Map
//     $statusMap = [
//         1 => "Order Placed",
//         2 => "Order Cancelled",
//         3 => "Order Replacement",
//         4 => "Order Returned",
//     ];

//     // ✅ Add status message
//     $order->status_message = $statusMap[$order->order_status] ?? "Unknown Status";

//     // 🔹 Handle comma-separated order_detail_ids
//     $orderDetailIds = explode(",", $order->order_dt_id);

//     // ✅ Fetch order details
//     $orderDetails = DB::table("tbl_order_details")
//         ->whereIn("order_detail_id", $orderDetailIds)
//         ->get();

//     $products = [];

//     foreach ($orderDetails as $detail) {
//         $product = DB::table("tbl_product")
//             ->where("product_id", $detail->product_id)
//             ->first();

//         $sell = DB::table("tbl_product_sell")
//             ->where("product_sell_id", $detail->product_sell_id)
//             ->first();

//         $products[] = [
//             "order_detail_id" => $detail->order_detail_id,
//             "product_id" => $detail->product_id,
//             "product_name" => $product->product_nm ?? null,
//             "product_description" => $product->product_description ?? null,
//             "product_image" => $product->product_thumbnail_img ?? null,
//             "product_sell_id" => $detail->product_sell_id,
//             "sell_price" => $sell->sell_price ?? null,
//             "mrp_price" => $sell->mrp_price ?? null,
//             "quantity" => $detail->qty ?? null,
//         ];
//     }

//     // ✅ Attach products to order
//     $order->products = $products;

//     // ✅ Fetch steps for this order type
//     $steps = DB::table("tbl_order_step")
//         ->where("order_type", $order->order_status)
//         ->orderBy("step_id", "ASC")
//         ->get();

//     // ✅ Fetch all completed steps for this order
//     $completedSteps = DB::table("tbl_order_activity")
//         ->where("order_id", $order->order_id)
//         ->pluck("order_status") // these are step_ids completed
//         ->toArray();

//     // ✅ Add isCompleted flag
//     $steps = $steps->map(function ($step) use ($completedSteps) {
//         $step->isCompleted = in_array($step->step_id, $completedSteps);
//         return $step;
//     });

//     // ✅ Attach steps to order
//     $order->steps = $steps;

//     // ✅ Final response
//     return response()->json([
//         "status" => true,
//         "message" => "Order details fetched successfully",
//         "data" => $order,
//     ], 200);
// }

// public function getOrderDetails(Request $request)
// {
//     // ✅ Validate required fields
//     if (!$request->order_id) {
//         return response()->json([
//             "status" => false,
//             "message" => "Order ID is required",
//         ], 400);
//     }

//     // ✅ Fetch order by ID
//     $order = DB::table("tbl_order")
//         ->where("order_id", $request->order_id)
//         ->first();

//     if (!$order) {
//         return response()->json([
//             "status" => false,
//             "message" => "Order not found",
//             "data" => [],
//         ], 404);
//     }

//     // ✅ Status Map
//     $statusMap = [
//         1 => "Order Placed",
//         2 => "Order Cancelled",
//         3 => "Order Replacement",
//         4 => "Order Returned",
//     ];

//     // ✅ Add status message
//     $order->status_message = $statusMap[$order->order_status] ?? "Unknown Status";

//     // 🔹 Handle comma-separated order_detail_ids
//     $orderDetailIds = explode(",", $order->order_dt_id);

//     // ✅ Fetch order details
//     $orderDetails = DB::table("tbl_order_details")
//         ->whereIn("order_detail_id", $orderDetailIds)
//         ->get();

//     $products = [];

//     foreach ($orderDetails as $detail) {
//         $product = DB::table("tbl_product")
//             ->where("product_id", $detail->product_id)
//             ->first();

//         $sell = DB::table("tbl_product_sell")
//             ->where("product_sell_id", $detail->product_sell_id)
//             ->first();

//         $products[] = [
//             "order_detail_id" => $detail->order_detail_id,
//             "product_id" => $detail->product_id,
//             "product_name" => $product->product_nm ?? null,
//             "product_description" => $product->product_description ?? null,
//             "product_image" => $product->product_thumbnail_img ?? null,
//             "product_sell_id" => $detail->product_sell_id,
//             "sell_price" => $sell->sell_price ?? null,
//             "mrp_price" => $sell->mrp_price ?? null,
//             "quantity" => $detail->qty ?? null,
//         ];
//     }

//     // ✅ Attach products to order
//     $order->products = $products;

//     // ✅ Fetch steps for this order type
//     $steps = DB::table("tbl_order_step")
//         ->where("order_type", $order->order_status)
//         ->orderBy("step_id", "ASC")
//         ->get();

//     // ✅ Fetch all completed steps for this order
//     $completedSteps = DB::table("tbl_order_activity")
//         ->where("order_id", $order->order_id)
//         ->pluck("order_status") // these are step_ids completed
//         ->toArray();

//     // ✅ Add isCompleted flag
//     $steps = $steps->map(function ($step) use ($completedSteps) {
//         $step->isCompleted = in_array($step->step_id, $completedSteps);
//         return $step;
//     });

//     // ✅ Attach steps to order
//     $order->steps = $steps;

//     // ✅ Fetch applied coupon details (if any)
//     $couponData = null;
//     if (!empty($order->coupon_code_id) && $order->coupon_code_id != 0) {
//         $couponData = DB::table("tbl_coupon_code")
//             ->where("code_id", $order->coupon_code_id)
//             ->first();
//     }

//     // ✅ Attach coupon data if available
//     $order->coupon = $couponData;

//     // ✅ Final response
//     return response()->json([
//         "status" => true,
//         "message" => "Order details fetched successfully",
//         "data" => $order,
//     ], 200);
// }

public function getOrderDetails(Request $request)
{
    // ✅ Validate required fields
    if (!$request->order_id) {
        return response()->json([
            "status" => false,
            "message" => "Order ID is required",
        ], 400);
    }

    // ✅ Fetch order by ID
    $order = DB::table("tbl_order")
        ->where("order_id", $request->order_id)
        ->first();

    if (!$order) {
        return response()->json([
            "status" => false,
            "message" => "Order not found",
            "data" => [],
        ], 404);
    }

    // ✅ Status Map
    $statusMap = [
        1 => "Order Placed",
        2 => "Order Cancelled",
        3 => "Order Replacement",
        4 => "Order Returned",
    ];

    // ✅ Add status message
    $order->status_message = $statusMap[$order->order_status] ?? "Unknown Status";

    // 🔹 Handle comma-separated order_detail_ids
    $orderDetailIds = explode(",", $order->order_dt_id);

    // ✅ Fetch order details
    $orderDetails = DB::table("tbl_order_details")
        ->whereIn("order_detail_id", $orderDetailIds)
        ->get();

    $products = [];

    foreach ($orderDetails as $detail) {
        $product = DB::table("tbl_product")
            ->where("product_id", $detail->product_id)
            ->first();

        $sell = DB::table("tbl_product_sell")
            ->where("product_sell_id", $detail->product_sell_id)
            ->first();

        $products[] = [
            "order_detail_id" => $detail->order_detail_id,
            "product_id" => $detail->product_id,
            "product_name" => $product->product_nm ?? null,
            "product_description" => $product->product_description ?? null,
            "product_image" => $product->product_thumbnail_img ?? null,
            "product_sell_id" => $detail->product_sell_id,
            "sell_price" => $sell->sell_price ?? null,
            "mrp_price" => $sell->mrp_price ?? null,
            "quantity" => $detail->qty ?? null,
        ];
    }

    // ✅ Attach products to order
    $order->products = $products;

    // ✅ Fetch steps for this order type
    $steps = DB::table("tbl_order_step")
        ->where("order_type", $order->order_status)
        ->orderBy("step_id", "ASC")
        ->get();

    // ✅ Fetch all completed steps (and datetime)
    $completedActivities = DB::table("tbl_order_activity")
        ->where("order_id", $order->order_id)
        ->select("order_status as step_id", "datetime")
        ->get()
        ->keyBy("step_id"); // for easy lookup by step_id

    // ✅ Add isCompleted and completed_at flag
    $steps = $steps->map(function ($step) use ($completedActivities) {
        if (isset($completedActivities[$step->step_id])) {
            $step->isCompleted = true;
            $step->completed_at = $completedActivities[$step->step_id]->datetime;
        } else {
            $step->isCompleted = false;
            $step->completed_at = null;
        }
        return $step;
    });

    // ✅ Attach steps to order
    $order->steps = $steps;

    // ✅ Fetch applied coupon details (if any)
    $couponData = null;
    if (!empty($order->coupon_code_id) && $order->coupon_code_id != 0) {
        $couponData = DB::table("tbl_coupon_code")
            ->where("code_id", $order->coupon_code_id)
            ->first();
    }

    $order->coupon = $couponData;

    // ✅ Final response
    return response()->json([
        "status" => true,
        "message" => "Order details fetched successfully",
        "data" => $order,
    ], 200);
}
    
//     public function getWishlist(Request $request)
// {
//     $request->validate([
//         "user_id" => "required|exists:tbl_user,user_id",
//     ]);

//     $userId = $request->user_id;

//     // Get wishlist product IDs for this user
//     $wishlistProductIds = DB::table("tbl_wishlist")
//         ->where("user_id", $userId)
//         ->pluck("product_id")
//         ->toArray();

//     if (empty($wishlistProductIds)) {
//         return response()->json([
//             "status" => true,
//             "message" => "No products in wishlist",
//             "data" => [],
//         ], 200);
//     }

//     // Fetch product data (only status=1) and latest product_sell
//     $products = DB::table("tbl_product as p")
//         ->join("tbl_product_sell as ps", "p.product_id", "=", "ps.product_id")
//         ->where("p.status", 1)
//         ->whereIn("p.product_id", $wishlistProductIds)
//         ->where("ps.status", 1)
//         ->select(
//             "p.product_id",
//             "p.product_nm",
//             "p.product_thumbnail_img",
//             "p.discount",
//             DB::raw("(SELECT ps1.sell_price FROM tbl_product_sell ps1 WHERE ps1.product_id = p.product_id AND ps1.status=1 ORDER BY ps1.updated_at DESC, ps1.created_at DESC LIMIT 1) as sell_price"),
//             DB::raw("(SELECT ps1.offer_price FROM tbl_product_sell ps1 WHERE ps1.product_id = p.product_id AND ps1.status=1 ORDER BY ps1.updated_at DESC, ps1.created_at DESC LIMIT 1) as offer_price"),
//             DB::raw("CASE WHEN EXISTS (SELECT 1 FROM tbl_cart c WHERE c.user_id = $userId AND c.product_id = p.product_id) THEN 1 ELSE 0 END as isCart"),
//             DB::raw("1 as isInWishlist") // Since this is wishlist, flag = 1
//         )
//         ->groupBy("p.product_id")
//         ->get();

//     return response()->json([
//         "status" => true,
//         "message" => "Wishlist products fetched successfully",
//         "data" => $products,
//     ], 200);
// }

//     public function getWishlist(Request $request)
// {
//     $request->validate([
//         "user_id" => "required|exists:tbl_user,user_id",
//     ]);

//     $userId = $request->user_id;

//     // Get wishlist product IDs for this user
//     $wishlistProductIds = DB::table("tbl_wishlist")
//         ->where("user_id", $userId)
//         ->pluck("product_id")
//         ->toArray();

//     if (empty($wishlistProductIds)) {
//         return response()->json([
//             "status" => true,
//             "message" => "No products in wishlist",
//             "data" => [],
//         ], 200);
//     }

//     // Fetch product data (only status=1) and latest product_sell
//     $products = DB::table("tbl_product as p")
//         ->where("p.status", 1)
//         ->whereIn("p.product_id", $wishlistProductIds)
//         ->select(
//             "p.product_id",
//             "p.product_nm",
//             "p.product_description",
//             "p.product_thumbnail_img",
//             "p.discount",
//             DB::raw("(SELECT ps1.sell_price FROM tbl_product_sell ps1 WHERE ps1.product_id = p.product_id AND ps1.status=1 ORDER BY ps1.updated_at DESC, ps1.created_at DESC LIMIT 1) as sell_price"),
//             DB::raw("(SELECT ps1.offer_price FROM tbl_product_sell ps1 WHERE ps1.product_id = p.product_id AND ps1.status=1 ORDER BY ps1.updated_at DESC, ps1.created_at DESC LIMIT 1) as offer_price"),
//             DB::raw("CASE WHEN EXISTS (SELECT 1 FROM tbl_cart c WHERE c.user_id = $userId AND c.product_id = p.product_id) THEN 1 ELSE 0 END as isCart"),
//             DB::raw("1 as isInWishlist") // Since this is wishlist, flag = 1
//         )
//         ->get();

//     return response()->json([
//         "status" => true,
//         "message" => "Wishlist products fetched successfully",
//         "data" => $products,
//     ], 200);
// }

public function getWishlist(Request $request)
{
    $request->validate([
        "user_id" => "required|exists:tbl_user,user_id",
    ]);

    $userId = $request->user_id;

    // Get wishlist product IDs for this user
    $wishlistProductIds = DB::table("tbl_wishlist")
        ->where("user_id", $userId)
        ->pluck("product_id")
        ->toArray();

    if (empty($wishlistProductIds)) {
        return response()->json([
            "status" => true,
            "message" => "No products in wishlist",
            "data" => [],
        ], 200);
    }

    // Fetch product data
    $products = DB::table("tbl_product as p")
        ->whereIn("p.product_id", $wishlistProductIds)
        ->select(
            "p.product_id",
            "p.product_nm",
            "p.product_description",
            "p.product_thumbnail_img",
            "p.discount",
            // Latest sell_price from active product_sell (status=1), default 0 if none
            DB::raw("(SELECT COALESCE(ps1.sell_price,0) FROM tbl_product_sell ps1 WHERE ps1.product_id = p.product_id AND ps1.status=1 ORDER BY ps1.updated_at DESC, ps1.created_at DESC LIMIT 1) as sell_price"),
            // Latest offer_price from active product_sell (status=1), default 0 if none
            DB::raw("(SELECT COALESCE(ps1.offer_price,0) FROM tbl_product_sell ps1 WHERE ps1.product_id = p.product_id AND ps1.status=1 ORDER BY ps1.updated_at DESC, ps1.created_at DESC LIMIT 1) as offer_price"),
            // Cart flag
            DB::raw("CASE WHEN EXISTS (SELECT 1 FROM tbl_cart c WHERE c.user_id = $userId AND c.product_id = p.product_id) THEN 1 ELSE 0 END as isCart"),
            // Wishlist flag
            DB::raw("1 as isInWishlist"),
            // Out of stock flag
            DB::raw("CASE WHEN EXISTS (SELECT 1 FROM tbl_product_sell ps2 WHERE ps2.product_id = p.product_id AND ps2.status=1) THEN 0 ELSE 1 END as isOutOfStock")
        )
        ->get();

    return response()->json([
        "status" => true,
        "message" => "Wishlist products fetched successfully",
        "data" => $products,
    ], 200);
}

    
    public function toggleWishlist(Request $request)
{
    $request->validate([
        "user_id" => "required|exists:tbl_user,user_id",
        "product_id" => "required|exists:tbl_product,product_id",
    ]);

    $wishlist = DB::table("tbl_wishlist")
        ->where("user_id", $request->user_id)
        ->where("product_id", $request->product_id)
        ->first();

    if ($wishlist) {
        // ✅ Remove from wishlist
        DB::table("tbl_wishlist")
            ->where("wishlist_id", $wishlist->wishlist_id)
            ->delete();

        return response()->json([
            "status" => true,
            "message" => "Removed from wishlist",
            "isInWishlist" => 0,
        ]);
    } else {
        // ✅ Add to wishlist
        $id = DB::table("tbl_wishlist")->insertGetId([
            "user_id" => $request->user_id,
            "product_id" => $request->product_id,
            "created_at" => now(),
            "updated_at" => now(),
        ]);

        return response()->json([
            "status" => true,
            "message" => "Added to wishlist",
            "wishlist_id" => $id,
            "isInWishlist" => 1,
        ]);
    }
}

// public function getProductDetails(Request $request)
// {
//     $request->validate([
//         'product_id' => 'required',
//     ]);

//     $productId = $request->product_id;

//     // ✅ Step 1: Get main product details
//     $product = DB::table('tbl_product')
//         ->where('product_id', $productId)
//         ->where('status', 1)
//         ->select(
//             'product_id',
//             'product_nm',
//             'product_description',
//             'product_thumbnail_img',
//             'discount',
//             'status',
//             'created_at',
//             'updated_at'
//         )
//         ->first();

//     if (!$product) {
//         return response()->json([
//             'status' => false,
//             'message' => 'Product not found or inactive',
//             'data' => null
//         ], 404);
//     }

//     // ✅ Step 2: Get available colors & sizes from tbl_product_sell
//     $productSellData = DB::table('tbl_product_sell')
//         ->where('product_id', $productId)
//         ->where('status', 1)
//         ->select('color_id', 'size_id', 'sell_price', 'offer_price')
//         ->get();

//     // Unique Color IDs
//     $colorIds = $productSellData->pluck('color_id')->unique()->toArray();
//     $sizeIds  = $productSellData->pluck('size_id')->unique()->toArray();

//     // ✅ Step 3: Get color details
//     $colors = DB::table('tbl_color')
//         ->whereIn('color_id', $colorIds)
//         ->select('color_id', 'color_nm', 'color_cd')
//         ->get();

//     // ✅ Step 4: Get size details
//     $sizes = DB::table('tbl_size')
//         ->whereIn('size_id', $sizeIds)
//         ->select('size_id', 'size')
//         ->get();

//     // ✅ Step 5: Get product images by color
//     $images = DB::table('tbl_product_img')
//         ->where('product_id', $productId)
//         ->whereIn('color_id', $colorIds)
//         ->select('color_id', 'image_nm')
//         ->get()
//         ->groupBy('color_id');

//     // // ✅ Step 6: Get product reviews
//     // $reviews = DB::table('tbl_product_review as r')
//     //     ->join('tbl_user as u', 'r.user_id', '=', 'u.user_id')
//     //     ->where('r.product_id', $productId)
//     //     ->select(
//     //         'r.review_id',
//     //         'r.star',
//     //         'r.description',
//     //         'r.created_at',
//     //         'u.user_id',
//     //         'u.name as user_name'
//     //     )
//     //     ->orderBy('r.created_at', 'desc')
//     //     ->get();
    
//     // ✅ Step 6: Get product reviews without joining user table
// $reviews = DB::table('tbl_product_review')
//     ->where('product_id', $productId)
//     ->select(
//         'review_id',
//         'star',
//         'description',
//         'name', // directly from tbl_product_review table
//         'created_at'
//     )
//     ->orderBy('created_at', 'desc')
//     ->get();

//     // ✅ Response Data
//     $response = [
//         'product' => $product,
//         'available_colors' => $colors,
//         'available_sizes' => $sizes,
//         'product_sell_data' => $productSellData,
//         'images' => $images,
//         'reviews' => $reviews,
//     ];

//     return response()->json([
//         'status' => true,
//         'message' => 'Product details fetched successfully',
//         'data' => $response,
//     ], 200);
// }

// public function getProductDetails(Request $request)
// {
//     $request->validate([
//         'product_id' => 'required',
//     ]);

//     $productId = $request->product_id;

//     // ✅ Step 1: Get main product details
//     $product = DB::table('tbl_product')
//         ->where('product_id', $productId)
//         ->where('status', 1)
//         ->select(
//             'product_id',
//             'product_nm',
//             'product_description',
//             'product_thumbnail_img',
//             'discount',
//             'status',
//             'created_at',
//             'updated_at'
//         )
//         ->first();

//     if (!$product) {
//         return response()->json([
//             'status' => false,
//             'message' => 'Product not found or inactive',
//             'data' => null
//         ], 404);
//     }

//     // ✅ Step 2: Get available product sell data
//     $productSellData = DB::table('tbl_product_sell')
//         ->where('product_id', $productId)
//         ->where('status', 1)
//         ->select('color_id', 'size_id', 'sell_price', 'offer_price')
//         ->get();

//     // ✅ Step 2.1: Get latest sell_price & offer_price
//     $latestSellData = DB::table('tbl_product_sell')
//         ->where('product_id', $productId)
//         ->where('status', 1)
//         ->orderByDesc('updated_at')
//         ->orderByDesc('created_at')
//         ->select('sell_price', 'offer_price')
//         ->first();

//     // Unique Color IDs
//     $colorIds = $productSellData->pluck('color_id')->unique()->toArray();
//     $sizeIds  = $productSellData->pluck('size_id')->unique()->toArray();

//     // ✅ Step 3: Get color details
//     $colors = DB::table('tbl_color')
//         ->whereIn('color_id', $colorIds)
//         // ->where('status', 1)
//         ->select('color_id', 'color_nm', 'color_cd')
//         ->get();

//     // ✅ Step 4: Get size details
//     $sizes = DB::table('tbl_size')
//         ->whereIn('size_id', $sizeIds)
//         // ->where('status', 1)
//         ->select('size_id', 'size')
//         ->get();

//     // ✅ Step 5: Get product images by color
//     $images = DB::table('tbl_product_img')
//         ->where('product_id', $productId)
//         ->whereIn('color_id', $colorIds)
//         ->select('color_id', 'image_nm')
//         ->get()
//         ->groupBy('color_id');

//     // ✅ Step 6: Get product reviews (without user join)
//     $reviews = DB::table('tbl_product_review')
//         ->where('product_id', $productId)
//         ->select(
//             'review_id',
//             'star',
//             'description',
//             'name', // directly stored in tbl_product_review
//             'created_at'
//         )
//         ->orderBy('created_at', 'desc')
//         ->get();

//     // ✅ Merge sell_price & offer_price into product object
//     if ($latestSellData) {
//         $product->sell_price = $latestSellData->sell_price;
//         $product->offer_price = $latestSellData->offer_price;
//     } else {
//         $product->sell_price = null;
//         $product->offer_price = null;
//     }

//     // ✅ Response Data
//     $response = [
//         'product' => $product,
//         'available_colors' => $colors,
//         'available_sizes' => $sizes,
//         'product_sell_data' => $productSellData,
//         'images' => $images,
//         'reviews' => $reviews,
//     ];

//     return response()->json([
//         'status' => true,
//         'message' => 'Product details fetched successfully',
//         'data' => $response,
//     ], 200);
// }

// public function getProductDetails(Request $request)
// {
//     $request->validate([
//         'product_id' => 'required',
//         'user_id' => 'nullable|exists:tbl_user,user_id', // optional
//     ]);

//     $productId = $request->product_id;
//     $userId = $request->user_id ?? null;

//     // ✅ Step 1: Get main product details
//     $product = DB::table('tbl_product')
//         ->where('product_id', $productId)
//         ->where('status', 1)
//         ->select(
//             'product_id',
//             'product_nm',
//             'product_description',
//             'product_thumbnail_img',
//             'discount',
//             'status',
//             'created_at',
//             'updated_at'
//         )
//         ->first();

//     if (!$product) {
//         return response()->json([
//             'status' => false,
//             'message' => 'Product not found or inactive',
//             'data' => null
//         ], 404);
//     }

//     // ✅ Step 2: Get available product sell data
//     $productSellData = DB::table('tbl_product_sell')
//         ->where('product_id', $productId)
//         ->where('status', 1)
//         ->select('color_id', 'size_id', 'sell_price', 'offer_price')
//         ->get();

//     // ✅ Step 2.1: Get latest sell_price & offer_price
//     $latestSellData = DB::table('tbl_product_sell')
//         ->where('product_id', $productId)
//         ->where('status', 1)
//         ->orderByDesc('updated_at')
//         ->orderByDesc('created_at')
//         ->select('sell_price', 'offer_price')
//         ->first();

//     // Unique Color IDs and Size IDs
//     $colorIds = $productSellData->pluck('color_id')->unique()->toArray();
//     $sizeIds  = $productSellData->pluck('size_id')->unique()->toArray();

//     // ✅ Step 3: Get color details
//     $colors = DB::table('tbl_color')
//         ->whereIn('color_id', $colorIds)
//         // ->where('status', 1)
//         ->select('color_id', 'color_nm', 'color_cd')
//         ->get();

//     // ✅ Step 4: Get size details
//     $sizes = DB::table('tbl_size')
//         ->whereIn('size_id', $sizeIds)
//         // ->where('status', 1)
//         ->select('size_id', 'size')
//         ->get();

//     // ✅ Step 5: Get product images by color
//     $images = DB::table('tbl_product_img')
//         ->where('product_id', $productId)
//         ->whereIn('color_id', $colorIds)
//         ->select('color_id', 'image_nm')
//         ->get()
//         ->groupBy('color_id');

//     // ✅ Step 6: Get product reviews
//     $reviews = DB::table('tbl_product_review')
//         ->where('product_id', $productId)
//         ->select('review_id', 'star', 'description', 'name', 'created_at')
//         ->orderBy('created_at', 'desc')
//         ->get();

//     // ✅ Merge sell_price & offer_price into product object
//     $product->sell_price = $latestSellData->sell_price ?? null;
//     $product->offer_price = $latestSellData->offer_price ?? null;

//     // ✅ Step 7: Add isFavorite and isInCart flags
//     if ($userId) {
//         $product->isFavorite = DB::table('tbl_wishlist')
//             ->where('user_id', $userId)
//             ->where('product_id', $productId)
//             ->exists() ? 1 : 0;

//         $product->isInCart = DB::table('tbl_cart')
//             ->where('user_id', $userId)
//             ->where('product_id', $productId)
//             ->exists() ? 1 : 0;
//     } else {
//         $product->isFavorite = 0;
//         $product->isInCart = 0;
//     }

//     // ✅ Response Data
//     $response = [
//         'product' => $product,
//         'available_colors' => $colors,
//         'available_sizes' => $sizes,
//         'product_sell_data' => $productSellData,
//         'images' => $images,
//         'reviews' => $reviews,
//     ];

//     return response()->json([
//         'status' => true,
//         'message' => 'Product details fetched successfully',
//         'data' => $response,
//     ], 200);
// }

// public function getProductDetails(Request $request)
// {
//     $request->validate([
//         'product_id' => 'required',
//         'user_id' => 'nullable|exists:tbl_user,user_id', // optional
//     ]);

//     $productId = $request->product_id;
//     $userId = $request->user_id ?? null;

//     // ✅ Step 1: Get main product details
//     $product = DB::table('tbl_product')
//         ->where('product_id', $productId)
//         ->where('status', 1)
//         ->select(
//             'product_id',
//             'product_nm',
//             'product_description',
//             'product_thumbnail_img',
//             'discount',
//             'status',
//             'created_at',
//             'updated_at'
//         )
//         ->first();

//     if (!$product) {
//         return response()->json([
//             'status' => false,
//             'message' => 'Product not found or inactive',
//             'data' => null
//         ], 404);
//     }

//     // ✅ Step 2: Get available product sell data
//     $productSellData = DB::table('tbl_product_sell')
//         ->where('product_id', $productId)
//         ->where('status', 1)
//         ->select('color_id', 'size_id', 'sell_price', 'offer_price')
//         ->get();

//     // ✅ Step 2.1: Get latest sell_price & offer_price
//     $latestSellData = DB::table('tbl_product_sell')
//         ->where('product_id', $productId)
//         ->where('status', 1)
//         ->orderByDesc('updated_at')
//         ->orderByDesc('created_at')
//         ->select('sell_price', 'offer_price')
//         ->first();

//     // Unique Color IDs and Size IDs
//     $colorIds = $productSellData->pluck('color_id')->unique()->toArray();
//     $sizeIds  = $productSellData->pluck('size_id')->unique()->toArray();

//     // ✅ Step 3: Get color details
//     $colors = DB::table('tbl_color')
//         ->whereIn('color_id', $colorIds)
//         // ->where('status', 1)
//         ->select('color_id', 'color_nm', 'color_cd')
//         ->get();

//     // ✅ Step 4: Get size details
//     $sizes = DB::table('tbl_size')
//         ->whereIn('size_id', $sizeIds)
//         // ->where('status', 1)
//         ->select('size_id', 'size')
//         ->get();

//     // ✅ Step 5: Get product images by color
//     $images = DB::table('tbl_product_img')
//         ->where('product_id', $productId)
//         ->whereIn('color_id', $colorIds)
//         ->select('color_id', 'image_nm')
//         ->get()
//         ->groupBy('color_id');

//     // ✅ Step 6: Get product reviews
//     $reviews = DB::table('tbl_product_review')
//         ->where('product_id', $productId)
//         ->select('review_id', 'star', 'description', 'name', 'created_at')
//         ->orderBy('created_at', 'desc')
//         ->get();

//     // ✅ Merge sell_price & offer_price into product object
//     $product->sell_price = $latestSellData->sell_price ?? null;
//     $product->offer_price = $latestSellData->offer_price ?? null;

//     // // ✅ Step 7: Add isFavorite, isInCart and cartCount flags
//     // if ($userId) {
//     //     $product->isFavorite = DB::table('tbl_wishlist')
//     //         ->where('user_id', $userId)
//     //         ->where('product_id', $productId)
//     //         ->exists() ? 1 : 0;

//     //     $product->isInCart = DB::table('tbl_cart')
//     //         ->where('user_id', $userId)
//     //         ->where('product_id', $productId)
//     //         ->exists() ? 1 : 0;

//     //     // ✅ Cart count for this product
//     //     $product->cartCount = DB::table('tbl_cart')
//     //         ->where('user_id', $userId)
//     //         ->where('product_id', $productId)
//     //         ->sum('quantity'); // assuming 'quantity' column exists in tbl_cart
//     // } else {
//     //     $product->isFavorite = 0;
//     //     $product->isInCart = 0;
//     //     $product->cartCount = 0;
//     // }
    
//     // ✅ Step 7: Add isFavorite, isInCart and cartCount flags
// if ($userId) {
//     $product->isFavorite = DB::table('tbl_wishlist')
//         ->where('user_id', $userId)
//         ->where('product_id', $productId)
//         ->exists() ? 1 : 0;

//     $product->isInCart = DB::table('tbl_cart')
//         ->where('user_id', $userId)
//         ->where('product_id', $productId)
//         ->exists() ? 1 : 0;

//     // ✅ Cart count for this product using qty
//     $product->cartCount = DB::table('tbl_cart')
//         ->where('user_id', $userId)
//         ->where('product_id', $productId)
//         ->sum('qty'); // use 'qty' column for quantity
// } else {
//     $product->isFavorite = 0;
//     $product->isInCart = 0;
//     $product->cartCount = 0;
// }

//     // ✅ Response Data
//     $response = [
//         'product' => $product,
//         'available_colors' => $colors,
//         'available_sizes' => $sizes,
//         'product_sell_data' => $productSellData,
//         'images' => $images,
//         'reviews' => $reviews,
//     ];

//     return response()->json([
//         'status' => true,
//         'message' => 'Product details fetched successfully',
//         'data' => $response,
//     ], 200);
// }

// public function getProductDetails(Request $request)
// {
//     $request->validate([
//         'product_id' => 'required',
//         'user_id' => 'nullable|exists:tbl_user,user_id', // optional
//     ]);

//     $productId = $request->product_id;
//     $userId = $request->user_id ?? null;

//     // ✅ Step 1: Get main product details
//     $product = DB::table('tbl_product')
//         ->where('product_id', $productId)
//         ->where('status', 1)
//         ->select(
//             'product_id',
//             'product_nm',
//             'product_description',
//             'product_thumbnail_img',
//             'discount',
//             'status',
//             'created_at',
//             'updated_at'
//         )
//         ->first();

//     if (!$product) {
//         return response()->json([
//             'status' => false,
//             'message' => 'Product not found or inactive',
//             'data' => null
//         ], 404);
//     }

//     // ✅ Step 2: Get all product_sell rows for this product
//     $productSellData = DB::table('tbl_product_sell')
//         ->where('product_id', $productId)
//         ->where('status', 1)
//         ->select('product_sell_id', 'color_id', 'size_id', 'sell_price', 'offer_price')
//         ->get();

//     // ✅ Step 2.1: Get latest product_sell row for main sell_price & offer_price
//     $latestSellData = DB::table('tbl_product_sell')
//         ->where('product_id', $productId)
//         ->where('status', 1)
//         ->orderByDesc('updated_at')
//         ->orderByDesc('created_at')
//         ->select('product_sell_id', 'sell_price', 'offer_price')
//         ->first();

//     // Unique color_ids and size_ids
//     $colorIds = $productSellData->pluck('color_id')->unique()->toArray();
//     $sizeIds  = $productSellData->pluck('size_id')->unique()->toArray();

//     // ✅ Step 3: Get color details
//     $colors = DB::table('tbl_color')
//         ->whereIn('color_id', $colorIds)
//         ->select('color_id', 'color_nm', 'color_cd')
//         ->get();

//     // ✅ Step 4: Get size details
//     $sizes = DB::table('tbl_size')
//         ->whereIn('size_id', $sizeIds)
//         ->select('size_id', 'size')
//         ->get();

//     // ✅ Step 5: Get product images grouped by color
//     $images = DB::table('tbl_product_img')
//         ->where('product_id', $productId)
//         ->whereIn('color_id', $colorIds)
//         ->select('color_id', 'image_nm')
//         ->get()
//         ->groupBy('color_id');

//     // ✅ Step 6: Get product reviews
//     $reviews = DB::table('tbl_product_review')
//         ->where('product_id', $productId)
//         ->select('review_id', 'star', 'description', 'name', 'created_at')
//         ->orderBy('created_at', 'desc')
//         ->get();

//     // ✅ Step 7: Merge latest sell_price, offer_price, and product_sell_id into product object
//     $product->product_sell_id = $latestSellData->product_sell_id ?? null;
//     $product->sell_price = $latestSellData->sell_price ?? null;
//     $product->offer_price = $latestSellData->offer_price ?? null;

//     // ✅ Step 8: Add isFavorite, isInCart, and cartCount flags
//     if ($userId) {
//         $product->isFavorite = DB::table('tbl_wishlist')
//             ->where('user_id', $userId)
//             ->where('product_id', $productId)
//             ->exists() ? 1 : 0;

//         $product->isInCart = DB::table('tbl_cart')
//             ->where('user_id', $userId)
//             ->where('product_id', $productId)
//             ->exists() ? 1 : 0;

//         $product->cartCount = DB::table('tbl_cart')
//             ->where('user_id', $userId)
//             ->where('product_id', $productId)
//             ->sum('qty'); // qty column from tbl_cart
//     } else {
//         $product->isFavorite = 0;
//         $product->isInCart = 0;
//         $product->cartCount = 0;
//     }

//     // ✅ Step 9: Prepare response
//     $response = [
//         'product' => $product,
//         'available_colors' => $colors,
//         'available_sizes' => $sizes,
//         'product_sell_data' => $productSellData,
//         'images' => $images,
//         'reviews' => $reviews,
//     ];

//     return response()->json([
//         'status' => true,
//         'message' => 'Product details fetched successfully',
//         'data' => $response,
//     ], 200);
// }

// public function getProductDetails(Request $request)
// {
//     $request->validate([
//         'product_id' => 'required',
//         'user_id' => 'nullable|exists:tbl_user,user_id', // optional
//     ]);

//     $productId = $request->product_id;
//     $userId = $request->user_id ?? null;

//     // ✅ Step 1: Get main product details
//     $product = DB::table('tbl_product')
//         ->where('product_id', $productId)
//         ->where('status', 1)
//         ->select(
//             'product_id',
//             'product_nm',
//             'product_description',
//             'product_thumbnail_img',
//             'discount',
//             'status',
//             'created_at',
//             'updated_at'
//         )
//         ->first();

//     if (!$product) {
//         return response()->json([
//             'status' => false,
//             'message' => 'Product not found or inactive',
//             'data' => null
//         ], 404);
//     }

//     // ✅ Step 2: Get all product_sell rows for this product
//     $productSellData = DB::table('tbl_product_sell')
//         ->where('product_id', $productId)
//         ->where('status', 1)
//         ->select('product_sell_id', 'color_id', 'size_id', 'sell_price', 'offer_price')
//         ->get();

//     // ✅ Step 2.1: Get latest product_sell row for main sell_price & offer_price
//     $latestSellData = DB::table('tbl_product_sell')
//         ->where('product_id', $productId)
//         ->where('status', 1)
//         ->orderByDesc('updated_at')
//         ->orderByDesc('created_at')
//         ->select('product_sell_id', 'sell_price', 'offer_price')
//         ->first();

//     // Unique color_ids and size_ids
//     $colorIds = $productSellData->pluck('color_id')->unique()->toArray();
//     $sizeIds  = $productSellData->pluck('size_id')->unique()->toArray();

//     // ✅ Step 3: Get color details
//     $colors = DB::table('tbl_color')
//         ->whereIn('color_id', $colorIds)
//         ->select('color_id', 'color_nm', 'color_cd')
//         ->get();

//     // ✅ Step 4: Get size details
//     $sizes = DB::table('tbl_size')
//         ->whereIn('size_id', $sizeIds)
//         ->select('size_id', 'size')
//         ->get();

//     // ✅ Step 5: Get product images grouped by color
//     $images = DB::table('tbl_product_img')
//         ->where('product_id', $productId)
//         ->whereIn('color_id', $colorIds)
//         ->select('color_id', 'image_nm')
//         ->get()
//         ->groupBy('color_id');

//     // ✅ Step 6: Get product reviews
//     $reviews = DB::table('tbl_product_review')
//         ->where('product_id', $productId)
//         ->select('review_id', 'star', 'description', 'name', 'created_at')
//         ->orderBy('created_at', 'desc')
//         ->get();

//     // ✅ Step 7: Merge latest sell_price, offer_price, and product_sell_id into product object
//     $product->product_sell_id = $latestSellData->product_sell_id ?? null;
//     $product->sell_price = $latestSellData->sell_price ?? null;
//     $product->offer_price = $latestSellData->offer_price ?? null;

//     // ✅ Step 8: Add isFavorite, isInCart, cartCount, and cartId
//     if ($userId) {
//         $product->isFavorite = DB::table('tbl_wishlist')
//             ->where('user_id', $userId)
//             ->where('product_id', $productId)
//             ->exists() ? 1 : 0;

//         $cartRow = DB::table('tbl_cart')
//             ->where('user_id', $userId)
//             ->where('product_id', $productId)
//             ->select('cart_id', 'qty')
//             ->first();

//         $product->isInCart = $cartRow ? 1 : 0;
//         $product->cartCount = $cartRow->qty ?? 0;
//         $product->cart_id = $cartRow->cart_id ?? null;
//     } else {
//         $product->isFavorite = 0;
//         $product->isInCart = 0;
//         $product->cartCount = 0;
//         $product->cart_id = null;
//     }

//     // ✅ Step 9: Prepare response
//     $response = [
//         'product' => $product,
//         'available_colors' => $colors,
//         'available_sizes' => $sizes,
//         'product_sell_data' => $productSellData,
//         'images' => $images,
//         'reviews' => $reviews,
//     ];

//     return response()->json([
//         'status' => true,
//         'message' => 'Product details fetched successfully',
//         'data' => $response,
//     ], 200);
// }

public function getProductDetails(Request $request)
{
    $request->validate([
        'product_id' => 'required',
        'user_id' => 'nullable|exists:tbl_user,user_id', // optional
    ]);

    $productId = $request->product_id;
    $userId = $request->user_id ?? null;

    // ✅ Step 1: Get main product details
    $product = DB::table('tbl_product')
        ->where('product_id', $productId)
        ->where('status', 1)
        ->select(
            'product_id',
            'product_nm',
            'product_description',
            'product_thumbnail_img',
            'discount',
            'status',
            'created_at',
            'updated_at'
        )
        ->first();

    if (!$product) {
        return response()->json([
            'status' => false,
            'message' => 'Product not found or inactive',
            'data' => null
        ], 404);
    }

    // ✅ Step 2: Get all product_sell rows for this product
    $productSellData = DB::table('tbl_product_sell')
        ->where('product_id', $productId)
        ->where('status', 1)
        ->select('product_sell_id', 'color_id', 'size_id', 'sell_price', 'offer_price')
        ->get();

    // ✅ Step 2.1: Get latest product_sell row for main sell_price & offer_price
    $latestSellData = DB::table('tbl_product_sell')
        ->where('product_id', $productId)
        ->where('status', 1)
        ->orderByDesc('updated_at')
        ->orderByDesc('created_at')
        ->select('product_sell_id', 'sell_price', 'offer_price')
        ->first();

    // Unique color_ids and size_ids
    $colorIds = $productSellData->pluck('color_id')->unique()->toArray();
    $sizeIds  = $productSellData->pluck('size_id')->unique()->toArray();

    // ✅ Step 3: Get color details
    $colors = DB::table('tbl_color')
        ->whereIn('color_id', $colorIds)
        ->select('color_id', 'color_nm', 'color_cd')
        ->get();

    // ✅ Step 4: Get size details
    $sizes = DB::table('tbl_size')
        ->whereIn('size_id', $sizeIds)
        ->select('size_id', 'size')
        ->get();

    // ✅ Step 5: Get product images grouped by color
    $images = DB::table('tbl_product_img')
        ->where('product_id', $productId)
        ->whereIn('color_id', $colorIds)
        ->select('color_id', 'image_nm')
        ->get()
        ->groupBy('color_id');

    // ✅ Step 6: Get product reviews
    $reviews = DB::table('tbl_product_review')
        ->where('product_id', $productId)
        ->select('review_id', 'star', 'description', 'name', 'created_at')
        ->orderBy('created_at', 'desc')
        ->get();

    // ✅ Step 6.1: Calculate average star rating
    $reviewStats = DB::table('tbl_product_review')
        ->where('product_id', $productId)
        ->selectRaw('COALESCE(AVG(star), 0) as avg_rating, COUNT(*) as total_reviews')
        ->first();

    // ✅ Step 7: Merge latest sell_price, offer_price, and product_sell_id into product object
    $product->product_sell_id = $latestSellData->product_sell_id ?? null;
    $product->sell_price = $latestSellData->sell_price ?? null;
    $product->offer_price = $latestSellData->offer_price ?? null;

    // ✅ Step 8: Add isFavorite, isInCart, cartCount, and cartId
    if ($userId) {
        $product->isFavorite = DB::table('tbl_wishlist')
            ->where('user_id', $userId)
            ->where('product_id', $productId)
            ->exists() ? 1 : 0;

        $cartRow = DB::table('tbl_cart')
            ->where('user_id', $userId)
            ->where('product_id', $productId)
            ->select('cart_id', 'qty')
            ->first();

        $product->isInCart = $cartRow ? 1 : 0;
        $product->cartCount = $cartRow->qty ?? 0;
        $product->cart_id = $cartRow->cart_id ?? null;
    } else {
        $product->isFavorite = 0;
        $product->isInCart = 0;
        $product->cartCount = 0;
        $product->cart_id = null;
    }

    // ✅ Step 9: Prepare response
    $response = [
        'product' => $product,
        'available_colors' => $colors,
        'available_sizes' => $sizes,
        'product_sell_data' => $productSellData,
        'images' => $images,
        'reviews' => $reviews,
        'review_summary' => [
            'avg_rating' => round($reviewStats->avg_rating, 1), // e.g. 4.3
            'total_reviews' => $reviewStats->total_reviews
        ]
    ];

    return response()->json([
        'status' => true,
        'message' => 'Product details fetched successfully',
        'data' => $response,
    ], 200);
}

}
