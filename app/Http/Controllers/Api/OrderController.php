<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\tbl_user;
use App\Models\tbl_product;
use App\Models\tbl_product_img;
use App\Models\tbl_product_sell;
use App\Models\tbl_cart;
use App\Models\tbl_wishlist;
use App\Models\tbl_product_review;
use App\Models\tbl_order;
use App\Models\tbl_order_details;
use App\Models\tbl_coupon_code_history;
use App\Models\tbl_coupon_code;
use Illuminate\Support\Facades\Http;
use App\Models\tbl_shipping_billing_address;
use Razorpay\Api\Api;



use Illuminate\Support\Facades\Validator;



use Carbon\Carbon;

use Exception;
use DateTime;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\File;
use App\Services\EShipzService;

class OrderController extends Controller
{

    function login_action(Request $request)
    {

        $email_contact = $request->input('email_contact');
        $password = $request->input('password');

        $checkUser = tbl_user::where('email', $email_contact)->orWhere('contact_no', $email_contact)->first();
        if ($checkUser) {
            if ($checkUser->active_sts == 1) {
                if ($checkUser && Hash::check($password, $checkUser->password) && $checkUser->role_nm == "User") {
                    $request->session()->put('website_user_id', $checkUser->user_id);
                    $request->session()->put('website_name', $checkUser->name);
                    $request->session()->put('website_email', $checkUser->email);
                    $request->session()->put('website_last_login', $checkUser->last_login);
                    $request->session()->put('website_role_nm', $checkUser->role_nm);
                    $request->session()->put('website_role_id', $checkUser->role_id);
                    $request->session()->put('website_active_sts', $checkUser->active_sts);

                    $profileData = tbl_user::where('user_id', $checkUser->user_id)->first();
                    $Currentlogin = $this->generateRandomString(30);

                    tbl_user::where('user_id', $checkUser->user_id)->update(['current_login' => $Currentlogin]);

                    $request->session()->put('website_current_login', $Currentlogin);


                    $WebsiteTempUserId = $request->session()->get('website_unknown_user');

                    $checkCart = tbl_cart::where('usertemp_id', $WebsiteTempUserId)->get();

                    if (!empty($checkCart)) {
                        $user_id = $request->session()->get('website_user_id');


                        tbl_cart::where('usertemp_id', $WebsiteTempUserId)->update([
                            "user_id" => $user_id
                        ]);
                    }

                    return response()->json([
                        'status' => 1,
                        'message' => 'Login SuccessFully',
                        'data' => $checkUser
                    ]);
                } else {
                    return response()->json([
                        'status' => 0,
                        'message' => 'Invalid Username And Password!!',
                    ]);
                }
            } else {
                return response()->json([
                    'status' => 0,
                    'message' => 'Your Account has been disabled!!!',
                ]);
            }
        } else {
            return response()->json([
                'status' => 0,
                'message' => 'Invalid Username And Password!!',
            ]);
        }
    }
    public function register_action(Request $request)
    {
        $fullname = $request->input('fullname');
        $emailaddress = $request->input('emailaddress');
        $contactNo = $request->input('contactNo');
        $state = $request->input('state');
        $city = $request->input('city');
        $area = $request->input('area');
        $pincode = $request->input('pincode');
        $password = $request->input('password');


        $CheckUser = tbl_user::where('email', $emailaddress)->orWhere('contact_no', $contactNo)->first();

        if (empty($CheckUser)) {
            $otp = rand(1111, 9999);

            $Currentlogin = $this->generateRandomString(30);

            $CustomerId = $this->generateCustomerId("USR");

            $CreateUser = tbl_user::insertGetId([
                "register_date" => date('Y-m-d'),
                "user_common_id" => $CustomerId,
                "name" => $fullname,
                "email" => $emailaddress,
                "contact_no" => $contactNo,
                "state" => $state,
                "city" => $city,
                "area" => $area,
                "pincode" => $pincode,
                "password" => hash::make($password),
                "role_nm" => "User",
                "role_id" => 0,
                "otp" => $otp,
                "current_login" => $Currentlogin,
                "active_sts" => 1,
                "delete_sts" => 0
            ]);


            if ($CreateUser) {
                $data = DB::table('tbl_user')->where('user_id', $CreateUser)->first();

                return response()->json([
                    'status' => 1,
                    'message' => 'Register SuccessFully',
                    'data' => $data,
                ]);
            } else {
                return response()->json([
                    'status' => 0,
                    'message' => 'Something Went Wrong!',
                ]);
            }
        } else {
            return response()->json([
                'status' => 0,
                'message' => 'This email address or contact number is already registered.',
            ]);
        }
    }

    public function otp_verify_action(Request $request)
    {
        $otp = $request->input('otp');
        $user_id = $request->input('user_id');

        $CheckUser = tbl_user::where('user_id', $user_id)->first();


        if ($CheckUser) {
            if ($CheckUser->otp == $otp) {

                $Currentlogin = $this->generateRandomString(30);
                tbl_user::where('user_id', $user_id)->update([
                    "current_login" =>  $Currentlogin
                ]);

                return response()->json([
                    'status' => 1,
                    'message' => 'OTP Verified Successfully!',
                ]);
            } else {
                return response()->json([
                    'status' => 0,
                    'message' => 'Wrong OTP Entered!',
                ]);
            }
        } else {
            return response()->json([
                'status' => 0,
                'message' => 'User Not Found!',
            ]);
        }
    }


    public function manage_product_action(Request $request)
    {
        $flag = $request->input('flag');

        // if ($flag == "Fetch-All-Product-list") {
        //     $limit = $request->input('limit', 9); // items per page
        //     $page = $request->input('page', 1);   // current page
        //     $offset = ($page - 1) * $limit;

        //     $subQuery = DB::table('tbl_product_sell')
        //         ->select(DB::raw('MAX(product_sell_id) as latest_id'))
        //         ->where('status', 1)
        //         ->groupBy('product_id');

        //     $query = DB::table('tbl_product_sell as a')
        //         ->joinSub($subQuery, 'latest', function ($join) {
        //             $join->on('a.product_sell_id', '=', 'latest.latest_id');
        //         })
        //         ->join('tbl_product as b', 'a.product_id', '=', 'b.product_id')
        //         ->select('a.product_sell_id', 'a.product_id', 'b.product_nm', 'b.product_thumbnail_img', 'a.sell_price', 'b.slug');

        //     Get total count before pagination
        //     $total = $query->count();

        //     // Apply pagination
        //     $products = $query->offset($offset)->limit($limit)->get();


        //     if ($products) {
        //         return response()->json([
        //             'status' => 1,
        //             'message' => 'Product Get Successfully!',
        //             'data' => $products,
        //             'total' => $total,
        //             'page' => $page,
        //             'limit' => $limit
        //         ]);
        //     } else {
        //         return response()->json([
        //             'status' => 0,
        //             'message' => 'Something Went wrong!',
        //         ]);
        //     }
        // } else 
        if ($request->flag == "Fetch-Filter-Product-list") {
            $limit = $request->limit ?? 6;
            $page = $request->page ?? 1;
            $offset = ($page - 1) * $limit;

            $query = DB::table('tbl_product_sell as a')
                ->join('tbl_product as b', 'a.product_id', '=', 'b.product_id')
                ->leftJoin('tbl_product_img as c', function ($join) {
                    $join->on('a.color_id', '=', 'c.color_id')
                        ->on('a.product_id', '=', 'c.product_id');
                })
                ->leftJoin('tbl_color as d', 'a.color_id', '=', 'd.color_id')
                ->select(
                    DB::raw('MIN(a.product_sell_id) as product_sell_id'),
                    'a.product_id',
                    DB::raw('MAX(a.color_id) as color_id'),
                    DB::raw('MAX(a.size_id) as size_id'),
                    DB::raw('MIN(a.sell_price) as sell_price'),
                    'b.product_nm',
                    'b.slug',
                    'b.product_thumbnail_img',
                    DB::raw('MIN(c.image_nm) as product_image'),
                    DB::raw('MAX(d.color_cd) as color_cd'),
                    DB::raw('MAX(d.color_nm) as color_nm')
                )
                ->where('a.status', 1)
                ->whereColumn('a.remain_qty', '>', 'a.reserve_qty')
                ->orderBy('a.product_sell_id', 'asc')
                ->groupBy('a.product_id');

            // Search
            if (!empty($request->search)) {
                $query->where('b.product_nm', 'like', '%' . $request->search . '%');
            }

            // Filter by selected color code
            if (!empty($request->color)) {
                $query->whereIn('a.color_id', function ($q) use ($request) {
                    $q->select('color_id')->from('tbl_color')->where('color_cd', $request->color);
                });
            }

            // Size
            if (!empty($request->size)) {
                $query->where('a.size_id', $request->size);
            }

            // Category (name-based to ID)
            if (!empty($request->categories)) {
                $query->whereIn('b.category_id', function ($q) use ($request) {
                    $q->select('category_id')->from('tbl_category')->whereIn('category_nm', $request->categories);
                });
            }

            // Price Range
            if (!is_null($request->price_min) && !is_null($request->price_max)) {
                $query->whereBetween('a.sell_price', [$request->price_min, $request->price_max]);
            }

            // Tags (any match)
            if (!empty($request->tags) && is_array($request->tags)) {
                $query->where(function ($q) use ($request) {
                    foreach ($request->tags as $tag) {
                        $q->orWhere('b.product_tag', 'like', '%' . $tag . '%');
                    }
                });
            }

            // Group by product
            $query->groupBy(
                'a.product_id',
                'b.product_nm',
                'b.slug',
                'b.product_thumbnail_img'
            );

            // Clone query before limit/offset for count
            $countQuery = clone $query;
            $total = $countQuery->get()->count();

            // Paginate
            $data = $query->offset($offset)->limit($limit)->get();

            return response()->json([
                'status' => count($data) ? '1' : '0',
                'message' => count($data) ? 'Product List Fetched Successfully!' : 'No Product Found.',
                'data' => $data,
                'total' => $total,
                'limit' => $limit,
                'page' => $page
            ]);
        } else if ($flag == "Select-Product-Color") {
            $color_id = $request->input("color_id");
            $product_id = $request->input("product_id");

            $Images = tbl_product_img::where('product_id', $product_id)
                ->where('color_id', $color_id)
                ->get();

            $productCartData = tbl_product_sell::where('product_id', $product_id)
                ->where('color_id', $color_id)
                ->whereColumn('remain_qty', '>', 'reserve_qty')
                ->where('status', 1)
                ->first();

            $ShoesSize = DB::table('tbl_product_sell as ps')
                ->join('tbl_size as s', 'ps.size_id', '=', 's.size_id')
                ->where('ps.status', 1)
                ->where('ps.color_id', $color_id)
                ->where('ps.product_id', $product_id)
                ->select('ps.size_id', 's.size', DB::raw('MIN(ps.product_sell_id) as product_sell_id'), 'ps.total_qty', 'ps.reserve_qty', 'ps.sell_qty')
                ->groupBy('ps.size_id', 's.size', 'ps.total_qty', 'ps.reserve_qty', 'ps.sell_qty')
                ->get()->unique(function ($item) {
                    return $item->size_id;
                })
                ->values();

            $RatingCalculate = DB::select("SELECT product_id, AVG(star) AS avg_rating, COUNT(*) AS total_reviews FROM tbl_product_review WHERE product_id='$product_id' GROUP BY product_id");

            // Initialize response variables
            $maxQty = 0;
            $sellPrice = 0;
            $product_sell_id = 0;

            if ($productCartData) {
                $total_qty = $productCartData->total_qty;
                $reserve_qty = $productCartData->reserve_qty;
                $sell_qty = $productCartData->sell_qty;

                $maxQty = $total_qty - $reserve_qty - $sell_qty;
                $sellPrice = $productCartData->sell_price;
                $product_sell_id = $productCartData->product_sell_id;
                $product_sell_offer_price = $productCartData->offer_price;
            }

            if (!$Images->isEmpty()) {
                return response()->json([
                    'status' => 1,
                    'message' => 'Image Get Successfully!',
                    'data' => $Images,
                    'maxqty' => $maxQty,
                    'ShoesSize' => $ShoesSize,
                    'sell_price' => $sellPrice,
                    'product_sell_id' => $product_sell_id,
                    'offer_price' => $product_sell_offer_price,
                    'rating' => $RatingCalculate
                ]);
            } else {
                return response()->json([
                    'status' => 0,
                    'message' => 'Something Went Wrong!',
                ]);
            }
        } else if ($flag == "Find-Shoes-Size") {
            $size_id    = $request->input("size_id");
            $color_id   = $request->input("color_id");
            $product_id = $request->input("product_id");

            // Fetch matching product sell data
            $productCartData = tbl_product_sell::where([
                ['product_id', '=', $product_id],
                ['color_id', '=', $color_id],
                ['size_id', '=', $size_id],
                ['status', '=', 1],
            ])->first();

            // Response based on data availability
            if ($productCartData) {
                return response()->json([
                    'status'  => 1,
                    'message' => 'Size fetched successfully!',
                    'data'    => $productCartData,
                ]);
            } else {
                return response()->json([
                    'status'  => 0,
                    'message' => 'No matching product found!',
                ]);
            }
        }
    }


    public function add_to_cart_action(Request $request)
    {
        $flag = $request->input('flag');

        if ($flag == "Add-To-Cart") {
            $product_id = $request->input('product_id');
            $product_sell_id = $request->input('product_sell_id');
            $size_id = $request->input('size_id');
            $color_id = $request->input('color_id');
            $qty_price = $request->input('qty_price');
            $total_qty_price = $request->input('total_qty_price');
            $cart_qty = $request->input('cart_qty');

            $WebsiteUserId = $request->session()->get('website_user_id');
            $WebsiteTempUserId = $request->session()->get('website_unknown_user');


            $cartQuery = tbl_cart::where('product_id', $product_id)
                ->where('product_sell_id', $product_sell_id)
                ->where(function ($query) use ($WebsiteUserId, $WebsiteTempUserId) {
                    $query->where('user_id', $WebsiteUserId)
                        ->orWhere('usertemp_id', $WebsiteTempUserId);
                });

            $existingCart = $cartQuery->first();

            if ($existingCart) {
                // Update the quantity
                $existingCart->qty = $cart_qty;
                $InsertData = $existingCart->save();
            } else {
                // Insert new cart entry
                $InsertData = tbl_cart::insert([
                    "usertemp_id" => $WebsiteTempUserId,
                    "user_id" => $WebsiteUserId,
                    "product_id" => $product_id,
                    "product_sell_id" => $product_sell_id,
                    "qty" => $cart_qty,
                    "created_at" => now(),
                    "updated_at" => now()
                ]);
            }


            if ($InsertData) {
                return response()->json([
                    'status' => 1,
                    'message' => 'Added SuccessFully',
                ]);
            } else {
                return response()->json([
                    'status' => 0,
                    'message' => 'Something Went Wrong!',
                ]);
            }
        } else if ($flag == "Add-More-Qty") {
            $qty = $request->input('qty');
            $cart_id = $request->input('cart_id');


            $CheckUpdateCart = tbl_cart::where('cart_id', $cart_id)->update([
                "qty" => $qty
            ]);


            if ($CheckUpdateCart) {
                return response()->json([
                    'status' => 1,
                    'message' => 'Cart Update SuccessFully',
                ]);
            } else {
                return response()->json([
                    'status' => 0,
                    'message' => 'Something Went Wrong!',
                ]);
            }
        } else if ($flag == "Remove-Cart-Product") {
            $cart_id = $request->input('cart_id');


            $DeleteCartProduct = tbl_cart::where('cart_id', $cart_id)->delete();


            if ($DeleteCartProduct) {
                return response()->json([
                    'status' => 1,
                    'message' => 'Product Delete SuccessFully',
                ]);
            } else {
                return response()->json([
                    'status' => 0,
                    'message' => 'Something Went Wrong!',
                ]);
            }
        }
    }


    public function add_to_wishlist_action(Request $request)
    {
        $flag = $request->input('flag');

        if ($flag == "Add-To-Wishlist") {
            $product_id = $request->input('product_id');

            $WebsiteUserId = $request->session()->get('website_user_id');
            $WebsiteTempUserId = $request->session()->get('website_unknown_user');

            $CheckWishListExists = tbl_wishlist::where(function ($query) use ($WebsiteUserId, $WebsiteTempUserId) {
                $query->where('usertemp_id', $WebsiteTempUserId)
                    ->orWhere('user_id', $WebsiteUserId);
            })
                ->where('product_id', $product_id)
                ->first();

            if (!$CheckWishListExists) {
                // Insert into wishlist
                $createWishlist = tbl_wishlist::insert([
                    "usertemp_id" => $WebsiteTempUserId,
                    "user_id"     => $WebsiteUserId,
                    "product_id"  => $product_id,
                ]);

                if ($createWishlist) {
                    return response()->json([
                        'status' => 1,
                        'message' => 'Added to wishlist successfully',
                    ]);
                } else {
                    return response()->json([
                        'status' => 0,
                        'message' => 'Something went wrong!',
                    ]);
                }
            } else {
                return response()->json([
                    'status' => 2,
                    'message' => 'Already in wishlist',
                ]);
            }
        } else if ($flag == "Remove-Wishlist") {
            $wishlist_id = $request->input('wishlist_id');

            $ReoveWishlist = tbl_wishlist::where('wishlist_id', $wishlist_id)->delete();

            if ($ReoveWishlist) {
                return response()->json([
                    'status' => 1,
                    'message' => 'Remove Wishlist SuccessFully',
                ]);
            } else {
                return response()->json([
                    'status' => 0,
                    'message' => 'Something Went Wrong!',
                ]);
            }
        }
    }


    public function product_rating_action(Request $request)
    {
        $flag = $request->input('flag');

        if ($flag == "A") {
            $product_id = $request->input('product_id');
            $name = $request->input('name');
            $email = $request->input('email');
            $desc = $request->input('desc');
            $star = $request->input('star');
            $order_id = $request->input('order_id');


            $InserData = tbl_product_review::insert([
                "product_id" => $product_id,
                "order_id" => $order_id,
                "name" => $name,
                "email" => $email,
                "star" => $star,
                "description" => $desc,
            ]);


            if ($InserData) {
                return response()->json([
                    'status' => 1,
                    'message' => 'Review Submit SuccessFully',
                ]);
            } else {
                return response()->json([
                    'status' => 0,
                    'message' => 'Something Went Wrong!',
                ]);
            }
        }
    }


    //Rzorpay

    public function createRazorpayOrder(Request $request)
    {
        $api = new Api("rzp_live_SHtyD4S2cSRnDE", "AF3yDHOboDsb2j85PbsMRkEX");

        // $total_pay_amt = $request->input('total_pay_amt');

        // Convert amount safely
        $total_pay_amt = (float) $request->input('total_pay_amt');

        // Razorpay expects amount in paise (integer)
        $amountInPaise = (int) round($total_pay_amt * 100);

        // Amount in paise  
        $razorpayOrder = $api->order->create([
            'receipt' => 'RCPT-' . rand(1000, 9999),
            'amount' => $amountInPaise,
            'currency' => 'INR'
        ]);

        return response()->json([
            'status' => 1,
            'order_id' => $razorpayOrder['id'],
            'key' => "rzp_live_SHtyD4S2cSRnDE",
            'amount' => $razorpayOrder['amount'],
        ]);
    }

    //     public function order_action(Request $request)
    //     {

    //         // dd($request->all());
    //         $flag = $request->input('flag');

    //         if ($flag == "Place-Order") {
    //             // dd($request->all());

    //         $razorpayPaymentId = $request->input('razorpay_payment_id');
    //         $razorpayOrderId = $request->input('razorpay_order_id');
    //         $razorpaySignature = $request->input('razorpay_signature');

    //            $api = new Api("rzp_test_RaTIiU6w52N935", "0QhtBkA2WHkjP1O1kaWN7kq4");

    //             $api->utility->verifyPaymentSignature([
    //                 'razorpay_order_id' => $razorpayOrderId,
    //                 'razorpay_payment_id' => $razorpayPaymentId,
    //                 'razorpay_signature' => $razorpaySignature
    //             ]);

    //           $paymentRazor = $api->payment->fetch($razorpayPaymentId);

    //              $payment_status = 0;
    //              $order_status =5;
    //                   if ($paymentRazor->status == 'captured') {
    //                     $payment_status = 1;
    //                     $order_status =1;
    //                   }else{
    //                         return response()->json([
    //                         'status' => 0,
    //                         'message' => 'Payment Failed,Kindly refresh the page and try again',
    //                         ]);
    //                   }


    //             $orderReqData= $request->input('orderData');
    //             $first_name = $orderReqData['first_name'];
    //             $last_name =$orderReqData['last_name'];
    //             $company_name = $orderReqData['company_name'];
    //             $country_name = $orderReqData['country_name'];
    //             $house_number = $orderReqData['house_number'];
    //             $apartment_name = $orderReqData['apartment_name'];
    //             $town_city_name = $orderReqData['town_city_name'];
    //             $state_name = $orderReqData['state_name'];
    //             $zip_code = $orderReqData['zip_code'];
    //             $phone_no = $orderReqData['phone_no'];
    //             $email_address = $orderReqData['email_address'];
    //             $order_notes = $orderReqData['order_notes'];
    //             $cart_ids = $orderReqData['cart_ids'];
    //             $sub_total = $orderReqData['sub_total'];
    //             $total_pay_amt = $orderReqData['total_pay_amt'];
    //             $discount_amt = $orderReqData['discount_amt'];
    //             $coupon_code_id = $orderReqData['coupon_code_id'];

    //             $shipping_address_id = $request->input('shipping_address_id');
    //             $billing_address_id = $request->input('billing_address_id');
    //             // $first_name = $request->input('first_name');
    //             // $last_name = $request->input('last_name');
    //             // $company_name = $request->input('company_name');
    //             // $country_name = $request->input('country_name');
    //             // $house_number = $request->input('house_number');
    //             // $apartment_name = $request->input('apartment_name');
    //             // $town_city_name = $request->input('town_city_name');
    //             // $state_name = $request->input('state_name');
    //             // $zip_code = $request->input('zip_code');
    //             // $phone_no = $request->input('phone_no');
    //             // $email_address = $request->input('email_address');
    //             // $order_notes = $request->input('order_notes');
    //             // $cart_ids = $request->input('cart_ids');
    //             // $sub_total = $request->input('sub_total');
    //             // $total_pay_amt = $request->input('total_pay_amt');
    //             // $discount_amt = $request->input('discount_amt');
    //             // $coupon_code_id = $request->input('coupon_code_id');

    //             // $shipping_address_id = $request->input('shipping_address_id');
    //             // $billing_address_id = $request->input('billing_address_id');

    //             // $WebsiteTempUserId = $request->session()->get('website_unknown_user');
    //             $WebsiteUserId = $request->input('website_user_id');

    //             if (!empty($cart_ids)) {
    //                 $cart_ids = explode(",", $cart_ids);
    //             } else {
    //                 return response()->json([
    //                     'status' => 0,
    //                     'message' => 'Cart is empty!',
    //                 ]);
    //             }

    //             $orderDetailIds = [];

    //             $OrderId = $this->generateOrderID('ORD');


    //             $totalCartQty = 0;
    //             $remainingQty = 0;
    //             $orderDetailIds = [];
    //             $lastProductId = null;

    //             foreach ($cart_ids as $id) {
    //                 $CartData = tbl_cart::find($id);
    //                 if (!$CartData) {
    //                     continue;
    //                 }

    //                 $ProductInfo = tbl_product_sell::where('product_sell_id', $CartData->product_sell_id)->first();

    //                 if ($ProductInfo) {
    //                     $product_id = $CartData->product_id;
    //                     $product_sell_id = $CartData->product_sell_id;
    //                     $cart_Qty = $CartData->qty;

    //                     // $lastProductId = $product_id;
    //                     $LiveTotalQty = $ProductInfo->total_qty;
    //                     $remain_qty = $ProductInfo->remain_qty;

    //                     $remainingQty = $remain_qty - $cart_Qty;

    //                     // $remainingQty = $cart_Qty

    //                     $Cartproduct_id = $CartData->product_id;
    //                     // $totalCartQty = $cart_Qty;

    //                     tbl_product_sell::where('product_sell_id', $product_sell_id)
    //                         ->where('product_id', $product_id)
    //                         ->update([
    //                             // "total_qty" => $remainingQty,
    //                             "remain_qty" => $remainingQty,
    //                             "sell_qty" => DB::raw("sell_qty + $cart_Qty")
    //                         ]);
    //                 } else {
    //                     continue;
    //                 }

    //                 $orderDetails = tbl_order_details::create([
    //                     "product_id" => $CartData->product_id,
    //                     "product_sell_id" => $CartData->product_sell_id,
    //                     "qty" => $CartData->qty,
    //                     "product_price" => $ProductInfo->sell_price,
    //                 ]);

    //                 $orderDetailIds[] = $orderDetails->order_detail_id;


    //                 // Update tbl_product only once using last product_id
    //                 tbl_product::where('product_id', $product_id)->update([
    //                     'sell_qty' => DB::raw("sell_qty + $cart_Qty"),
    //                     'remaining_qty' => DB::raw("remaining_qty - $cart_Qty"),
    //                 ]);
    //             }



    //             if (empty($orderDetailIds)) {
    //                 return response()->json([
    //                     'status' => 0,
    //                     'message' => 'No valid products found in cart!',
    //                 ]);
    //             }

    //             $joinedIds = implode(',', $orderDetailIds);


    //             $insert = tbl_order::create([
    //                 "order_no" => $OrderId,
    //                 "order_date" => date('Y-m-d'),
    //                 "order_dt_id" => $joinedIds,
    //                 "user_id" => $WebsiteUserId,
    //                 "total_amount" => $sub_total,
    //                 "discount_amount" => $discount_amt,
    //                 "final_amount" => $total_pay_amt,
    //                 "payment_mode" => "Cash",
    //                 "payment_status" =>  $payment_status,
    //                 "order_status" => $order_status,
    //                 "order_activity" => 1,
    //                 "complete_status" => 0,
    //                 "coupon_code_id" => $coupon_code_id,
    //                 "billing_id" => $billing_address_id,
    //                 "shipping_first_nm" => $first_name,
    //                 "shipping_last_nm" => $last_name,
    //                 "shipping_address_1" => $house_number,
    //                 "shipping_address_2" => $apartment_name,
    //                 "shipping_city" => $town_city_name,
    //                 "shipping_state" => $state_name,
    //                 "shipping_country" => $country_name,
    //                 "shipping_pincode" => $zip_code,
    //                 "shipping_phone" => $phone_no,
    //                 "shipping_email" => $email_address,
    //                 "order_notes" => $order_notes,
    //                 // "razorpay_order_id"=>"",
    //                 // "razorpay_payment_id"=>"",
    //                 // "razorpay_signature"=>"",
    //                  'razorpay_payment_id' => $razorpayPaymentId,
    //                 'razorpay_signature' => $razorpaySignature,
    //                 'response_data' => json_encode($paymentRazor->toArray(), JSON_PRETTY_PRINT)
    //             ]);



    //             if(!empty($coupon_code_id)){

    //                 tbl_coupon_code_history::create([
    //                 "coupon_code_id" => $coupon_code_id,
    //                 "order_id" => $insert->order_id,
    //                 "apply_date" => date('Y-m-d H:i:s'),
    //                 "user_id" => $WebsiteUserId,
    //                 "status" => 1,
    //             ]);
    //         }  

    //             if ($insert &&  $payment_status=1) {
    //                 tbl_cart::where('user_id', $WebsiteUserId)->delete();
    //                 $successTolen = $this->generateRandomString(30);
    //                 // $request->session()->put('success_token', $successTolen);


    //                 $PurchaseProductData = DB::table('tbl_order_details as a')
    //                     ->select(
    //                         'a.*',
    //                         'b.product_nm',
    //                         'e.color_nm',
    //                         'f.size'
    //                     )
    //                     ->join('tbl_product as b', 'a.product_id', '=', 'b.product_id')
    //                     ->join('tbl_order as c', DB::raw('FIND_IN_SET(a.order_detail_id, c.order_dt_id)'), '>', DB::raw('0'))
    //                     ->join('tbl_product_sell as d', 'a.product_sell_id', '=', 'd.product_sell_id')
    //                     ->join('tbl_color as e', 'd.color_id', '=', 'e.color_id')
    //                     ->join('tbl_size as f', 'd.size_id', '=', 'f.size_id')
    //                     ->where('c.order_id', $insert->order_id)
    //                     ->orderBy('b.product_nm', 'asc')
    //                     ->get();

    //                 $coupon_code_info  = tbl_coupon_code::where('code_id', $coupon_code_id)->first();

    //                 if($shiprocket==1){
    // $payload = [
    //                     "order_id" => $OrderId,
    //                     "order_date" => now()->format('Y-m-d H:i:s'),
    //                     "pickup_location" => "work",
    //                     "billing_customer_name" => $first_name,
    //                     "billing_last_name" =>  $last_name ?? '',
    //                     "billing_address" => trim(($house_number ?? '') . ' ' . ($apartment_name ?? '') . ' ' . ($street_address ?? '')),
    //                     "billing_city" => $town_city_name,
    //                     "billing_pincode" => (int)$zip_code,
    //                     "billing_state" =>  $state_name,
    //                     "billing_country" => "India",
    //                     "billing_email" => $email_address,
    //                     "billing_phone" => $phone_no,
    //                     "shipping_is_billing" => true,
    //                     "order_items" => $PurchaseProductData->map(function ($item) {
    //                         return [
    //                             "name" => $item->product_nm .
    //                                 (!empty($item->color_nm) ? ' (' . $item->color_nm : '') .
    //                                 (!empty($item->size) ? ', ' . $item->size . ')' : ')'),
    //                             "sku" => $item->product->sku ?? 'SKU' . $item->product_id,
    //                             "units" => (int) $item->qty,
    //                             "selling_price" => (float) $item->product_price, // single product price (not qty * price)
    //                         ];
    //                     })->toArray(),
    //                     "payment_method" => "Prepaid",
    //                     "sub_total" => (float) $sub_total,
    //                     "shipping_charges" => 0,
    //                     "total_discount" => (float) ($discount_amt ?? 0),
    //                     "total" => (float) ($total_pay_amt ?? 0),
    //                     "order_notes" => $order_notes ?? '',
    //                     // "sub_total" => 599,
    //                     "length" => 10,
    //                     "breadth" => 10,
    //                     "height" => 5,
    //                     "weight" => 0.5
    //                 ];


    //                 $shipToken = $this->getShiprocketToken();

    //                 // $response = $shiprocket->createOrder($payload);

    //                 $response = Http::withToken($shipToken)
    //                     ->post('https://apiv2.shiprocket.in/v1/external/orders/create/adhoc', $payload);

    //                 if ($response->successful()) {
    //                     // success response
    //                     $data = $response->json();
    //                     \Log::error('SUccessFully Order: ' . $response->body());
    //                 } else {
    //                     // log or handle error
    //                     \Log::error('Shiprocket order failed: ' . $response->body());
    //                 }

    //                 }


    //                 return response()->json([
    //                     'status' => 1,
    //                     'message' => 'Order Placed Successfully!',
    //                     'token' => $successTolen
    //                 ]);
    //             } else {
    //                 return response()->json([
    //                     'status' => 0,
    //                     'message' => 'Something went wrong!',
    //                 ]);
    //             }
    //         } else if ($flag == "Fetch-Shipping-Address") {
    //             $address_id = $request->input('address_id');


    //             $GetAddress = tbl_shipping_billing_address::where('address_id', $address_id)->first();

    //             if ($GetAddress) {
    //                 return response()->json([
    //                     'status' => 1,
    //                     'message' => 'Address Get Successfully!',
    //                     'data' => $GetAddress
    //                 ]);
    //             } else {
    //                 return response()->json([
    //                     'status' => 0,
    //                     'message' => 'Something went wrong!',
    //                 ]);
    //             }
    //         }
    //     }


    public function order_action(Request $request)
    {

        // dd($request->all());
        $flag = $request->input('flag');

        if ($flag == "Place-Order") {
            // dd($request->all());
            // dd($request->all());
            $orderReqData = $request->input('orderData');


            $payment_type = $orderReqData['payment_type'];
            $delivery_method = $orderReqData['delivery_method'];
            $delivery_charges = $orderReqData['delivery_charges'];


            $razorpayPaymentId = $request->input('razorpay_payment_id');
            $razorpayOrderId = $request->input('razorpay_order_id');
            $razorpaySignature = $request->input('razorpay_signature');

            $payment_status = 0;
            $order_status = 5;

            $paymentRazor = "";
            $isPartialCodPayment = false;
            
            // Check if this is a Partial COD payment
            if ($payment_type == "COD" && !empty($razorpayPaymentId)) {
                $isPartialCodPayment = true;
            }
            
            if ($payment_type != "COD" || $isPartialCodPayment) {
                // Verify Razorpay payment for both Pre-paid and Partial COD
                $razorpayKey = env('RAZORPAY_KEY', 'rzp_live_SHtyD4S2cSRnDE');
                $razorpaySecret = env('RAZORPAY_SECRET', 'AF3yDHOboDsb2j85PbsMRkEX');
                
                $api = new Api($razorpayKey, $razorpaySecret);

                $api->utility->verifyPaymentSignature([
                    'razorpay_order_id' => $razorpayOrderId,
                    'razorpay_payment_id' => $razorpayPaymentId,
                    'razorpay_signature' => $razorpaySignature
                ]);

                $paymentRazor = $api->payment->fetch($razorpayPaymentId);


                if ($paymentRazor->status == 'captured') {
                    if ($isPartialCodPayment) {
                        // Partial COD: Payment verified, but order remains COD
                        $payment_status = 2; // 2 = Partial payment received
                        $order_status = 1;   // Order confirmed
                    } else {
                        // Full Pre-paid payment
                        $payment_status = 1;
                        $order_status = 1;
                    }
                } else {
                    return response()->json([
                        'status' => 0,
                        'message' => 'Payment Failed, kindly refresh the page and try again',
                    ]);
                }
            }


            $first_name = $orderReqData['first_name'];
            $last_name = $orderReqData['last_name'];
            $company_name = $orderReqData['company_name'];
            $country_name = $orderReqData['country_name'];
            $house_number = $orderReqData['house_number'];
            $apartment_name = $orderReqData['apartment_name'];
            $town_city_name = $orderReqData['town_city_name'];
            $state_name = $orderReqData['state_name'];
            $zip_code = $orderReqData['zip_code'];
            $phone_no = $orderReqData['phone_no'];
            $email_address = $orderReqData['email_address'];
            $order_notes = $orderReqData['order_notes'];
            $cart_ids = $orderReqData['cart_ids'];
            $sub_total = $orderReqData['sub_total'];
            $total_pay_amt = $orderReqData['total_pay_amt'];
            $discount_amt = $orderReqData['discount_amt'];
            $coupon_code_id = $orderReqData['coupon_code_id'];

            $shipping_address_id = $request->input('shipping_address_id');
            $billing_address_id = $request->input('billing_address_id');



            // $WebsiteTempUserId = $request->session()->get('website_unknown_user');
            $WebsiteUserId = $request->input('website_user_id');


            if (!empty($cart_ids)) {
                $cart_ids = explode(",", $cart_ids);
            } else {
                return response()->json([
                    'status' => 0,
                    'message' => 'Cart is empty!',
                ]);
            }

            $orderDetailIds = [];

            $OrderId = $this->generateOrderID('ORD');


            $totalCartQty = 0;
            $remainingQty = 0;
            $orderDetailIds = [];
            $lastProductId = null;

            foreach ($cart_ids as $id) {
                $CartData = tbl_cart::find($id);
                if (!$CartData) {
                    continue;
                }

                $ProductInfo = tbl_product_sell::where('product_sell_id', $CartData->product_sell_id)->first();

                if ($ProductInfo) {
                    $product_id = $CartData->product_id;
                    $product_sell_id = $CartData->product_sell_id;
                    $cart_Qty = $CartData->qty;

                    // $lastProductId = $product_id;
                    $LiveTotalQty = $ProductInfo->total_qty;
                    $remain_qty = $ProductInfo->remain_qty;

                    $remainingQty = $remain_qty - $cart_Qty;

                    // $remainingQty = $cart_Qty

                    $Cartproduct_id = $CartData->product_id;
                    // $totalCartQty = $cart_Qty;

                    tbl_product_sell::where('product_sell_id', $product_sell_id)
                        ->where('product_id', $product_id)
                        ->update([
                            // "total_qty" => $remainingQty,
                            "remain_qty" => $remainingQty,
                            "sell_qty" => DB::raw("sell_qty + $cart_Qty")
                        ]);
                } else {
                    continue;
                }

                $orderDetails = tbl_order_details::create([
                    "product_id" => $CartData->product_id,
                    "product_sell_id" => $CartData->product_sell_id,
                    "qty" => $CartData->qty,
                    "product_price" => $ProductInfo->sell_price,
                ]);

                $orderDetailIds[] = $orderDetails->order_detail_id;


                // Update tbl_product only once using last product_id
                tbl_product::where('product_id', $product_id)->update([
                    'sell_qty' => DB::raw("sell_qty + $cart_Qty"),
                    'remaining_qty' => DB::raw("remaining_qty - $cart_Qty"),
                ]);
            }



            if (empty($orderDetailIds)) {
                return response()->json([
                    'status' => 0,
                    'message' => 'No valid products found in cart!',
                ]);
            }

            $joinedIds = implode(',', $orderDetailIds);


            // Calculate partial COD amount if applicable
            $partialCodAmount = 0;
            $remainingCodAmount = 0;
            
            if ($isPartialCodPayment && $paymentRazor) {
                // Partial COD: Extract the partial amount paid via Razorpay
                $partialCodAmount = $paymentRazor->amount / 100; // Convert paise to rupees
                $remainingCodAmount = $total_pay_amt - $partialCodAmount;
            }
            
            $insert = tbl_order::create([
                "order_no" => $OrderId,
                "order_date" => date('Y-m-d'),
                "order_dt_id" => $joinedIds,
                "user_id" => $WebsiteUserId,
                "total_amount" => $sub_total,
                "discount_amount" => $discount_amt,
                "final_amount" => $total_pay_amt,
                "payment_mode" => $payment_type,
                "payment_status" =>  $payment_status,
                "order_status" => $order_status,
                "order_activity" => 2,
                "complete_status" => 0,
                "coupon_code_id" => $coupon_code_id,
                "billing_id" => $billing_address_id,
                "shipping_first_nm" => $first_name,
                "shipping_last_nm" => $last_name,
                "shipping_address_1" => $house_number,
                "shipping_address_2" => $apartment_name,
                "shipping_city" => $town_city_name,
                "shipping_state" => $state_name,
                "shipping_country" => $country_name,
                "shipping_pincode" => $zip_code,
                "shipping_phone" => $phone_no,
                "shipping_email" => $email_address,
                "order_notes" => $order_notes,
                // "razorpay_order_id"=>"",
                // "razorpay_payment_id"=>"",
                // "razorpay_signature"=>"",
                'razorpay_payment_id' => $razorpayPaymentId,
                'razorpay_signature' => $razorpaySignature,
                'razorpay_order_id' => $razorpayOrderId,
                'response_data' => $paymentRazor ? json_encode($paymentRazor->toArray(), JSON_PRETTY_PRINT) : '',
                'delivery_charges' => $delivery_charges,
                'shipping_type' => $delivery_method,
                'partial_cod_amount' => $partialCodAmount,
                'remaining_cod_amount' => $remainingCodAmount,

            ]);


            if ($coupon_code_id) {
                tbl_coupon_code_history::create([
                    "coupon_code_id" => $coupon_code_id,
                    "order_id" => $insert->order_id,
                    "apply_date" => date('Y-m-d H:i:s'),
                    "user_id" => $WebsiteUserId,
                    "status" => 1,
                ]);
            }


            if ($insert &&  $payment_status = 1) {
                tbl_cart::where('user_id', $WebsiteUserId)->delete();
                $successTolen = $this->generateRandomString(30);
                // $request->session()->put('success_token', $successTolen);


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
                    ->where('c.order_id', $insert->order_id)
                    ->orderBy('b.product_nm', 'asc')
                    ->get();

                $coupon_code_info  = tbl_coupon_code::where('code_id', $coupon_code_id)->first();

                $shiprocket = 0;
                if ($shiprocket == 1) {



                    //   ============SHIP ROKET INTEGRATION START===========
                    $payload = [
                        "order_id" => $OrderId,
                        "order_date" => now()->format('Y-m-d H:i:s'),
                        "pickup_location" => "work",
                        "billing_customer_name" => $first_name,
                        "billing_last_name" =>  $last_name ?? '',
                        "billing_address" => trim(($house_number ?? '') . ' ' . ($apartment_name ?? '') . ' ' . ($street_address ?? '')),
                        "billing_city" => $town_city_name,
                        "billing_pincode" => (int)$zip_code,
                        "billing_state" =>  $state_name,
                        "billing_country" => "India",
                        "billing_email" => $email_address,
                        "billing_phone" => $phone_no,
                        "shipping_is_billing" => true,
                        "order_items" => $PurchaseProductData->map(function ($item) {
                            return [
                                "name" => $item->product_nm .
                                    (!empty($item->color_nm) ? ' (' . $item->color_nm : '') .
                                    (!empty($item->size) ? ', ' . $item->size . ')' : ')'),
                                "sku" => $item->product->sku ?? 'SKU' . $item->product_id,
                                "units" => (int) $item->qty,
                                "selling_price" => (float) $item->product_price, // single product price (not qty * price)
                            ];
                        })->toArray(),
                        "payment_method" => "Prepaid",
                        "sub_total" => (float) $sub_total,
                        "shipping_charges" => 0,
                        "total_discount" => (float) ($discount_amt ?? 0),
                        "total" => (float) ($total_pay_amt ?? 0),
                        "order_notes" => $order_notes ?? '',
                        // "sub_total" => 599,
                        "length" => 10,
                        "breadth" => 10,
                        "height" => 5,
                        "weight" => 0.5
                    ];


                    $shipToken = $this->getShiprocketToken();

                    // $response = $shiprocket->createOrder($payload);

                    $response = Http::withToken($shipToken)
                        ->post('https://apiv2.shiprocket.in/v1/external/orders/create/adhoc', $payload);

                    if ($response->successful()) {
                        // success response
                        $data = $response->json();
                        \Log::error('SUccessFully Order: ' . $response->body());
                    } else {
                        // log or handle error
                        \Log::error('Shiprocket order failed: ' . $response->body());
                    }

                    //   ============SHIP ROKET INTEGRATION END===========
                }

                $onedelhivery = 1;

                if ($onedelhivery == 1) {

                    $onedelhiveryurl = "https://track.delhivery.com/api/cmu/create.json";

                    $productNames = $PurchaseProductData->map(function ($item) {
                        return $item->product_nm;
                    })->implode(', ');
                    //  $productNames = $productNames;


                    $shipments = [];

                    // $masterId = "MPS" . uniqid(); // unique master id
                    
                    $totalItems = count($PurchaseProductData);

                    if ($totalItems > 1) {

                        $waybillsArray = $this->getDelhiveryWaybill($totalItems);
                        $masterId = "MPS" . uniqid(); // unique master id
                        foreach ($PurchaseProductData as $key => $item) {

                            $shipments[] = [
                                "order" => (string) $OrderId,
                                "weight" => "0.5",
                                "mps_amount" => "0",
                                "mps_children" => (string) $totalItems,
                                "pin" => (string) $zip_code,
                                "products_desc" => $item->product_nm,
                                "add" => trim($house_number . ', ' . $apartment_name . ', ' . $town_city_name),
                                "shipment_type" => "MPS",
                                "state" => $state_name,
                                "master_id" => $masterId,
                                "city" => $town_city_name,
                                "waybill" => $waybillsArray[$key], // let delhivery auto-generate
                                "phone" => (string) $phone_no,
                                "payment_mode" => ($payment_type === 'COD') ? 'COD' : 'Prepaid',
                                "name" => trim($first_name . ' ' . $last_name),
                                "total_amount" => (string) $total_pay_amt,
                                "country" => "India"
                            ];
                        }
                    } else {
                        $shipments = [
                            [
                                "name"           => trim($first_name . ' ' . $last_name),
                                "add"            => trim($house_number . ', ' . $apartment_name . ', ' . $town_city_name . ', ' . $state_name . ', ' . $country_name),
                                "pin"            => (string) $zip_code,
                                "city"           => $town_city_name,
                                "state"          => $state_name,
                                "country"        => $country_name,
                                "phone"          => (string) $phone_no,
                                "order"          => (string) $OrderId,

                                "payment_mode"   => ($payment_type === 'COD') ? 'COD' : 'Pre-paid',

                                "products_desc"  => $productNames, // comma separated
                                "cod_amount"     => $payment_type === 'COD' ? (float) $total_pay_amt + $delivery_charges : 0,
                                "total_amount"   => (float) $total_pay_amt,

                                "quantity"       => (string) 1,
                                "weight"         => "0.5",

                                "shipment_width"  => "10",
                                "shipment_height" => "10",

                                "shipping_mode"  => ($delivery_method === 'standard') ? 'Surface' : 'Express',
                                "address_type"   => "home",

                                "seller_name"    => "BELZZO LLP",
                                "seller_add"     => "Ahmedabad, Gujarat, India",
                                "seller_inv"     => (string) $OrderId
                            ]
                        ];
                    }



                    $payload = [
                        "shipments" => $shipments,

                        "pickup_location" => [
                            "name" => "BELZZO LLP"
                        ]
                    ];


                    $response = Http::asForm()
                        ->withHeaders([
                            'Authorization' => 'Token cedd76b0ea654133c5aad191111453e01afcef29',
                            // 'Accept' => 'application/json',
                        ])
                        ->post('https://track.delhivery.com/api/cmu/create.json', [
                            'format' => 'json',
                            'data' => json_encode($payload)
                        ]);

                    file_put_contents(
                        storage_path('logs/custom-log.log'),
                        print_r($payload, true) . "===============================================" . PHP_EOL,
                        FILE_APPEND
                    );

                    file_put_contents(
                        storage_path('logs/custom-log.log'),
                        "===============================================" . PHP_EOL,
                        FILE_APPEND
                    );


                    file_put_contents(
                        storage_path('logs/custom-log.log'),
                        print_r($response->json(), true) . "Your log text here" . PHP_EOL,
                        FILE_APPEND
                    );

                    return response()->json([
                        'status' => 1,
                        'message' => 'Order Placed Successfully!',
                        'token' => $successTolen,
                        'response' => $response->json(),
                        'success' => $response->successful(),

                    ]);
                    // return response()->json([
                    //     'status' => $response->successful(),
                    //     'response' => $response->json()
                    // ]);

                }

                // ── Push order to eShipz (non-blocking) ──────────────────────────────
                try {
                    $eshipzService = new EShipzService();
                    if ($eshipzService->isEnabled()) {
                        $eshipzResult = $eshipzService->pushOrder($insert->order_id);
                        
                        if ($eshipzResult['success']) {
                            \Log::info('eShipz order push successful (API)', [
                                'order_id' => $insert->order_id,
                                'result' => $eshipzResult,
                            ]);
                        } else {
                            \Log::warning('eShipz order push failed (API)', [
                                'order_id' => $insert->order_id,
                                'result' => $eshipzResult,
                            ]);
                        }
                    }
                } catch (\Exception $e) {
                    // Don't let eShipz errors break the order flow
                    \Log::error('eShipz order push exception (API)', [
                        'order_id' => $insert->order_id,
                        'error' => $e->getMessage(),
                    ]);
                }

                return response()->json([
                    'status' => 1,
                    'message' => 'Order Placed Successfully!',
                    'token' => $successTolen
                ]);
            } else {
                return response()->json([
                    'status' => 0,
                    'message' => 'Something went wrong!',
                ]);
            }
        } else if ($flag == "Fetch-Shipping-Address") {
            $address_id = $request->input('address_id');


            $GetAddress = tbl_shipping_billing_address::where('address_id', $address_id)->first();

            if ($GetAddress) {
                return response()->json([
                    'status' => 1,
                    'message' => 'Address Get Successfully!',
                    'data' => $GetAddress
                ]);
            } else {
                return response()->json([
                    'status' => 0,
                    'message' => 'Something went wrong!',
                ]);
            }
        }
    }


      public function getDelhiveryWaybill($count)
    {
        $count = $count+1; // default 1

        $response = Http::withHeaders([
            'Accept' => 'application/json',
        ])->get('https://track.delhivery.com/waybill/api/bulk/json/', [
            'token' => 'cedd76b0ea654133c5aad191111453e01afcef29',
            'count' => $count
        ]);

        if (!$response->successful()) {
            return response()->json([
                'status' => false,
                'error' => $response->body()
            ]);
        }

        $data = $response->json();

        // Delhivery gives comma-separated string
        $waybillString = $data['waybills'] ?? '';

        // Convert to array
        $waybillArray =  explode(',', $data);

        file_put_contents(
            storage_path('logs/custom-log.log'),
           "==========================================" . PHP_EOL,
            FILE_APPEND
        );
         file_put_contents(
            storage_path('logs/custom-log.log'),
            print_r( $data,true) . "Way bill responnse" . PHP_EOL,
            FILE_APPEND
        );
         file_put_contents(
            storage_path('logs/custom-log.log'),
           "==========================================" . PHP_EOL,
            FILE_APPEND
        );
         file_put_contents(
            storage_path('logs/custom-log.log'),
            print_r($waybillArray,true) . "Way bill data" . PHP_EOL,
            FILE_APPEND
        );

        return $waybillArray;
    }


public function trackShipping(Request $request)
{
    $request->validate([
        'waybill' => 'required'
    ]);

    $response = Http::withToken('cedd76b0ea654133c5aad191111453e01afcef29')
        ->get('https://track.delhivery.com/api/v1/packages/json/', [
            'waybill' => $request->waybill
        ]);

    if (!$response->successful()) {
        return response()->json([
            'status' => false,
            'message' => 'Failed to fetch tracking info',
            'error' => $response->body()
        ], 400);
    }

    return response()->json([
        'status' => true,
        'data' => $response->json()
    ]);
}


    public function getShiprocketToken()
    {

        $response = Http::withHeaders([
            'Content-Type' => 'application/json',
        ])->post('https://apiv2.shiprocket.in/v1/external/auth/login', [
            'email' => 'jigarjansari.ivinfotech@gmail.com',
            'password' => 'ORMVpdrUX&5TWGf#',
        ]);

        // Check if success
        if ($response->successful()) {
            $data = $response->json();

            return $data['token'] ?? '';
        }
        return "";
    }


    //     public function getDelhiveryShippingCharge()
    // {

    //     $pincode = $request->pincode;
    //     $method= $request->payment_type;

    //     $response = Http::withHeaders([
    //         'Authorization' => 'Token cedd76b0ea654133c5aad191111453e01afcef29',
    //         'Content-Type'  => 'application/json',
    //     ])->get('https://track.delhivery.com/api/kinko/v1/invoice/charges/.json', [
    //         'md'    => 'E',          // E = Express | S = Surface
    //         'ss'    => 'Delivered',
    //         'd_pin' => $pincode,       // Destination Pincode
    //         'o_pin' => 384002,       // Origin Pincode
    //         'cgm'   => 500,          // Weight in grams
    //         'pt'    => $method,   // Pre-paid or COD
    //     ]);

    //     if ($response->failed()) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => $response->body()
    //         ], 400);
    //     }

    //     return response()->json([
    //         'success' => true,
    //         'data'    => $response->json()
    //     ]);
    // }

    public function checkDelhiveryPincode(Request $request)
    {
        $pincode = $request->pincode; // dynamic bhi kar sakte ho

        $response = Http::withHeaders([
            'Authorization' => 'Token cedd76b0ea654133c5aad191111453e01afcef29',
        ])->get(
            'https://track.delhivery.com/c/api/pin-codes/json/',
            [
                'filter_codes' => $pincode
            ]
        );

        if ($response->failed()) {
            return response()->json([
                'success' => false,
                'message' => $response->body()
            ], 400);
        }

        return response()->json([
            'success' => true,
            'data' => $response->json()
        ]);
    }

    public function getDelhiveryShippingCharge(Request $request)
    {
        $pincode = $request->pincode;
        $paymentType = $request->payment_type; // COD / Pre-paid

        $commonParams = [
            'ss'    => 'Delivered',
            'd_pin' => $pincode,
            'o_pin' => 382481,   // origin pin
            'cgm'   => 500,      // weight in grams
            'pt'    => $paymentType
        ];

        // 🔹 Surface (Standard)
        $surface = Http::withHeaders([
            'Authorization' => 'Token cedd76b0ea654133c5aad191111453e01afcef29',
            'Content-Type'  => 'application/json',
        ])->get('https://track.delhivery.com/api/kinko/v1/invoice/charges/.json', array_merge($commonParams, [
            'md' => 'S'
        ]));

        // 🔹 Express
        $express = Http::withHeaders([
            'Authorization' => 'Token cedd76b0ea654133c5aad191111453e01afcef29',
            'Content-Type'  => 'application/json',
        ])->get('https://track.delhivery.com/api/kinko/v1/invoice/charges/.json', array_merge($commonParams, [
            'md' => 'E'
        ]));

        if ($surface->failed() || $express->failed()) {
            return response()->json([
                'success' => false,
                'message' => 'Unable to fetch shipping charges'
            ], 400);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'standard' => [
                    'mode'         => 'Surface',
                    'total_amount' => $surface->json()[0]['total_amount'] ?? 0,
                    'gross_amount' => $surface->json()[0]['gross_amount'] ?? 0,
                    'cod_charge'   => $surface->json()[0]['charge_COD'] ?? 0,
                    'charged_wt'   => $surface->json()[0]['charged_weight'] ?? 0,
                    'raw'          => $surface->json()
                ],
                'express' => [
                    'mode'         => 'Express',
                    'total_amount' => $express->json()[0]['total_amount'] ?? 0,
                    'gross_amount' => $express->json()[0]['gross_amount'] ?? 0,
                    'cod_charge'   => $express->json()[0]['charge_COD'] ?? 0,
                    'charged_wt'   => $express->json()[0]['charged_weight'] ?? 0,
                    'raw'          => $express->json()
                ]
            ]
        ]);
    }

    public function coupon_code_action(Request $request)
    {
        $coupon_code = $request->input('coupon_code');
        $sub_total = $request->input('sub_total');
        $user_id = $request->input('user_id');

        $CheckCoupon = tbl_coupon_code::where('coupon_code', $coupon_code)->first();

        if (!$CheckCoupon) {
            return response()->json([
                'status' => 0,
                'message' => 'Invalid Coupon Code!',
            ]);
        }

        // Check date validity
        $today = now()->format('Y-m-d');
        if ($CheckCoupon->valid_from > $today || $CheckCoupon->valid_till < $today) {
            return response()->json([
                'status' => 0,
                'message' => 'This coupon is not valid on today\'s date.',
            ]);
        }

        // Minimum purchase check
        if ($sub_total < $CheckCoupon->min_purchase_amount) {
            return response()->json([
                'status' => 0,
                'message' => 'Minimum purchase amount should be ₹' . $CheckCoupon->min_purchase_amount,
            ]);
        }

        // Validate based on applicable_for
        $orderCount = DB::table('tbl_order')
            ->where('user_id', $user_id)
            ->where('complete_status', 1)
            ->count();

        switch ($CheckCoupon->applicable_for) {
            case 2: // New Users Only
                if ($orderCount > 0) {
                    return response()->json([
                        'status' => 0,
                        'message' => 'This coupon is only valid for new users.',
                    ]);
                }
                break;

            case 3: // Second-Time Buyers
                if ($orderCount !== 1) {
                    return response()->json([
                        'status' => 0,
                        'message' => 'This coupon is only for second-time buyers.',
                    ]);
                }
                break;

            case 4: // First 5 Orders
                if ($orderCount >= 5) {
                    return response()->json([
                        'status' => 0,
                        'message' => 'This coupon is only valid for first 5 orders.',
                    ]);
                }
                break;
        }

        // Check use_time_limit
        $userCouponUsage = DB::table('tbl_coupon_code_history')
            ->where('coupon_code_id', $CheckCoupon->code_id)
            ->where('user_id', $user_id)
            ->count();

        if ($userCouponUsage >= $CheckCoupon->use_time_limit) {
            return response()->json([
                'status' => 0,
                'message' => 'You have already used this coupon the maximum allowed times.',
            ]);
        }

        // Discount Calculation
        $discountAmt = 0;
        $discountTypeNormalized = strtolower(trim($CheckCoupon->discount_type));
        if ($discountTypeNormalized === 'percentage') {
            $discountAmt = ($sub_total * $CheckCoupon->discount) / 100;
        } elseif ($discountTypeNormalized === 'flat') {
            $discountAmt = $CheckCoupon->discount;
        } elseif ($discountTypeNormalized === 'free shipping' || $discountTypeNormalized === 'free_shipping') {
            $discountAmt = 0;
        } else {
            return response()->json([
                'status' => 0,
                'message' => 'Invalid discount type.',
            ]);
        }

        $PayTotalAmt = $sub_total - $discountAmt;

        return response()->json([
            'status' => 1,
            'message' => 'Coupon applied successfully',
            'discount_amount' => round($discountAmt, 2),
            'payable_amount' => round($PayTotalAmt, 2),
            'coupon_code_id' => $CheckCoupon->code_id,
            'user_id' => $user_id
        ]);
    }


    public function loadMoreProductData(Request $request)
    {
        $limit = 8;
        $offset = $request->input('offset', 0);

        // Subquery: Get the latest product_sell_id per product_id where remain_qty > reserve_qty
        $subQuery = DB::table('tbl_product_sell')
            ->select(DB::raw('MIN(product_sell_id) as latest_id'))
            ->where('status', 1)
            ->whereColumn('remain_qty', '>', 'reserve_qty')
            ->orderBy('product_sell_id', 'asc')
            ->groupBy('product_id');

        // Main query
        $query = DB::table('tbl_product_sell as a')
            ->joinSub($subQuery, 'latest', function ($join) {
                $join->on('a.product_sell_id', '=', 'latest.latest_id');
            })
            ->join('tbl_product as b', 'a.product_id', '=', 'b.product_id')
            ->select(
                'a.product_sell_id',
                'a.product_id',
                'b.category_id',
                'b.product_nm',
                'b.product_thumbnail_img',
                'a.sell_price',
                'b.slug',
                'b.discount',
                'b.product_live_area'
            )
            ->where('a.status', 1)
            ->whereColumn('a.remain_qty', '>', 'a.reserve_qty')
            ->offset($offset)
            ->limit($limit);

        $ProductData = $query->get();

        // Blade view (HTML block) to return for appending
        $html = view('components.product_card', compact('ProductData'))->render();

        return response()->json([
            'status' => 1,
            'html' => $html,
            'hasMore' => $ProductData->count() === $limit,
        ]);
    }

    public function generateOrderID($prefix)
    {
        $lastProduct = tbl_order::orderBy('order_id', 'desc')->first();

        $number = 1;

        if ($lastProduct && preg_match('/' . $prefix . '(\d+)/', $lastProduct->order_no, $matches)) {
            $number = (int)$matches[1] + 1;
        }

        return $prefix . str_pad($number, 4, '0', STR_PAD_LEFT);
    }




    public function generateRandomString($length = 30)
    {
        $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $charactersLength = strlen($characters);
        $randomString = '';
        for ($i = 0; $i < $length; $i++) {
            $randomString .= $characters[random_int(0, $charactersLength - 1)];
        }
        return $randomString;
    }



    public function generateCustomerId($prefix)
    {
        $lastProduct = tbl_user::orderBy('user_id', 'desc')->where('role_nm',  'User')->first();

        $number = 1;

        if ($lastProduct && preg_match('/' . $prefix . '(\d+)/', $lastProduct->user_common_id, $matches)) {
            $number = (int)$matches[1] + 1;
        }

        return $prefix . str_pad($number, 4, '0', STR_PAD_LEFT);
    }

    public function cancelOrder(Request $request)
    {
        $request->validate([
            'order_id' => 'required',
            'cancel_reason' => 'required',
        ]);

        // Fetch order
        $order = DB::table('tbl_order')->where('order_id', $request->order_id)->first();

        if (!$order) {
            return response()->json([
                'status' => false,
                'message' => 'Order not found',
            ], 404);
        }

        // Update order fields
        DB::table('tbl_order')
            ->where('order_id', $request->order_id)
            ->update([
                'order_status' => 2,
                'cancel_date' => now(),
                'cancel_reason' => $request->cancel_reason,
            ]);

        // Get first step for the order type
        $firstStep = DB::table('tbl_order_step')
            ->where('order_type', $order->order_status)
            ->orderBy('seq_no', 'asc') // assuming step_order defines sequence
            ->first();

        // Insert order activity
        // if ($firstStep) {
        //     DB::table('tbl_order_activity')->insert([
        //         'order_id' => $order->order_id,
        //         'step_id' => $firstStep->step_id,
        //         'status' => 2, // cancelled
        //         'created_at' => now(),
        //         'updated_at' => now(),
        //     ]);
        // }

        return response()->json([
            'status' => true,
            'message' => 'Order cancelled successfully',
        ]);
    }
}
