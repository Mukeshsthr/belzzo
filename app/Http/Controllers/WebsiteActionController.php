<?php

namespace App\Http\Controllers;

use App\Models\tbl_accessory;
use App\Models\tbl_cart;
use App\Models\tbl_coupon_code;
use App\Models\tbl_coupon_code_history;
use App\Models\tbl_order;
use App\Models\tbl_order_details;
use App\Models\tbl_product;
use App\Models\tbl_product_img;
use App\Models\tbl_product_review;
use App\Models\tbl_product_sell;
use App\Models\tbl_review_images;
use App\Models\tbl_shipping_billing_address;
use App\Models\tbl_user;
use App\Models\tbl_wishlist;
use App\Services\DelhiveryService;
use App\Services\AmountToWordsService;
use App\Services\GstCalculationService;
use App\Services\InvoiceService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Razorpay\Api\Api;
use DateTime;
use Exception;
use App\Services\ShipmentService;
use App\Services\WhatsAppService;
use App\Services\EShipzService;

class WebsiteActionController extends Controller
{
    function login_action(Request $request)
    {
        $email_contact = $request->input('email_contact');
        $password = $request->input('password');

        $checkUser = tbl_user::where('email', $email_contact)->orWhere('contact_no', $email_contact)->first();
        if ($checkUser) {
            if ($checkUser->active_sts == 1) {
                if ($checkUser && Hash::check($password, $checkUser->password) && $checkUser->role_nm == 'User') {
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
                            'user_id' => $user_id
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

            $CustomerId = $this->generateCustomerId('USR');

            $CreateUser = tbl_user::insertGetId([
                'register_date' => date('Y-m-d'),
                'user_common_id' => $CustomerId,
                'name' => $fullname,
                'email' => $emailaddress,
                'contact_no' => $contactNo,
                'state' => $state,
                'city' => $city,
                'area' => $area,
                'pincode' => $pincode,
                'password' => hash::make($password),
                'role_nm' => 'User',
                'role_id' => 0,
                'otp' => $otp,
                'current_login' => $Currentlogin,
                'active_sts' => 1,
                'delete_sts' => 0
            ]);

            if ($CreateUser) {
                
                $message = urlencode("Hi $fullname, your Belzzo verification code is $otp Team Belzzo Powered by AURIXS GLOBAL LLP.");

                $smsUrl = "https://smsfortius.work/V2/apikey.php?apikey=PC27C6D6NuA1tR8a"
                    . "&senderid=Belzzo"
                    . "&templateid=1707177927260885543"
                    . "&number=" . $contactNo
                    . "&message=" . $message;
            
                file_get_contents($smsUrl);
                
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
                    'current_login' => $Currentlogin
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

    public function resendOtp(Request $request)
    {
        $user_id = $request->input('user_id');

        $user = tbl_user::where('user_id', $user_id)->first();

        if (!$user) {
            return response()->json([
                'status' => 0,
                'message' => 'User not authenticated'
            ]);
        }

        // Generate new OTP
        $otp = rand(1111, 9999);

        // Update OTP in tbl_user
        DB::table('tbl_user')
            ->where('user_id', $user->user_id)
            ->update([
                'otp' => $otp
            ]);

        return response()->json([
            'status' => 1,
            'otp' => $otp,
            'message' => 'OTP resent successfully'
        ]);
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
        if ($request->flag == 'Fetch-Filter-Product-list') {
            $limit = $request->limit ?? 16;
            $page = $request->page ?? 1;
            $offset = ($page - 1) * $limit;

            // Debug: Log incoming request parameters
            Log::info('Shop Filter Request', [
                'price_min' => $request->price_min,
                'price_max' => $request->price_max,
                'price_min_type' => gettype($request->price_min),
                'price_max_type' => gettype($request->price_max),
                'color' => $request->color,
                'size' => $request->size,
                'sub_category' => $request->sub_category,
                'search' => $request->search
            ]);

            $query = DB::table('tbl_product_sell as a')
                ->join('tbl_product as b', 'a.product_id', '=', 'b.product_id')
                ->leftJoin('tbl_product_img as c', function ($join) {
                    $join
                        ->on('a.color_id', '=', 'c.color_id')
                        ->on('a.product_id', '=', 'c.product_id');
                })
                ->leftJoin('tbl_color as d', 'a.color_id', '=', 'd.color_id')
                ->leftJoin('tbl_sub_category as sc', 'b.sub_category_id', '=', 'sc.sub_category_id')
                ->select(
                    DB::raw('MIN(a.product_sell_id) as product_sell_id'),
                    'a.product_id',
                    DB::raw('MAX(a.color_id) as color_id'),
                    DB::raw('MAX(a.size_id) as size_id'),
                    DB::raw('MIN(a.sell_price) as sell_price'),
                    DB::raw('MAX(a.created_at) as latest_created'),
                    'b.product_nm',
                    'b.slug',
                    'b.product_thumbnail_img',
                    DB::raw('MAX(b.sub_category_id) as sub_category_id'),
                    DB::raw('MAX(sc.sub_category_nm) as sub_category_nm'),
                    DB::raw('MIN(c.image_nm) as product_image'),
                    DB::raw('(SELECT pi.image_nm FROM tbl_product_img pi WHERE pi.product_id = a.product_id AND pi.status = 1 ORDER BY pi.img_id ASC LIMIT 1 OFFSET 1) as secondary_image'),
                    DB::raw('MAX(d.color_cd) as color_cd'),
                    DB::raw('MAX(d.color_nm) as color_nm'),
                    DB::raw('SUM(COALESCE(a.total_qty,0) - COALESCE(a.reserve_qty,0) - COALESCE(a.sell_qty,0)) as available_stock')
                )
                ->where('a.status', 1)
                ->whereColumn('a.remain_qty', '>', 'a.reserve_qty')
                // Ensure the parent product is active and not soft-deleted
                ->where('b.status', 1)
                ->whereNull('b.deleted_at');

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

            // Sub category
            if (!empty($request->sub_category)) {
                $query->where('b.sub_category_id', $request->sub_category);
            }

            // Gender filter (boys, girls, unisex)
            // Map gender to numeric ID: boys=1, girls=2, unisex=3
            if (!empty($request->gender)) {
                $genderMap = [
                    'boys' => '1',
                    'girls' => '2',
                    'unisex' => '3'
                ];

                $genderId = $genderMap[strtolower($request->gender)] ?? null;

                if ($genderId) {
                    // Check if product_live_area contains the gender ID
                    $query->where(function ($q) use ($genderId) {
                        $q
                            ->where('b.product_live_area', 'LIKE', $genderId . ',%')
                            ->orWhere('b.product_live_area', 'LIKE', '%,' . $genderId . ',%')
                            ->orWhere('b.product_live_area', 'LIKE', '%,' . $genderId)
                            ->orWhere('b.product_live_area', '=', $genderId);
                    });
                    Log::info('AJAX Gender Filter Applied', ['gender' => $request->gender, 'genderId' => $genderId]);
                }
            }

            // Category (name-based to ID)
            if (!empty($request->categories)) {
                $query->whereIn('b.category_id', function ($q) use ($request) {
                    $q->select('category_id')->from('tbl_category')->whereIn('category_nm', $request->categories);
                });
            }

            // Group filter using header logic (boys/girls/unisex/accessories)
            if (!empty($request->group)) {
                $group = $request->group;
                $headerCategories = DB::table('tbl_category')->orderBy('seq_no', 'ASC')->get();

                $megaGroups = [];
                $megaGroups['boys'] = $headerCategories->filter(function ($category) {
                    return str_contains(strtolower($category->category_nm), 'boy');
                })->values();
                $megaGroups['girls'] = $headerCategories->filter(function ($category) {
                    return str_contains(strtolower($category->category_nm), 'girl');
                })->values();
                $megaGroups['unisex'] = $headerCategories->filter(function ($category) {
                    return str_contains(strtolower($category->category_nm), 'unisex');
                })->values();
                $megaGroups['accessories'] = $headerCategories->filter(function ($category) {
                    $name = strtolower($category->category_nm);
                    return str_contains($name, 'access') || str_contains($name, 'sock') || str_contains($name, 'care');
                })->values();

                if ($megaGroups['boys']->isEmpty()) {
                    $megaGroups['boys'] = $headerCategories->take(4)->values();
                }
                if ($megaGroups['girls']->isEmpty()) {
                    $megaGroups['girls'] = $headerCategories->skip(1)->take(4)->values();
                }
                if ($megaGroups['unisex']->isEmpty()) {
                    $megaGroups['unisex'] = $headerCategories->skip(2)->take(4)->values();
                }
                if ($megaGroups['accessories']->isEmpty()) {
                    $megaGroups['accessories'] = $headerCategories->take(4)->values();
                }

                if (isset($megaGroups[$group])) {
                    $categoryIds = $megaGroups[$group]->pluck('category_id')->filter()->values()->all();

                    if (!empty($categoryIds)) {
                        $query->whereIn('b.category_id', $categoryIds);
                    }
                }
            }

            // Price Range Filtering
            // Use is_numeric() so empty strings / null from JS don't become 0
            $priceMin = $request->price_min;
            $priceMax = $request->price_max;

            $hasPriceMin = is_numeric($priceMin) && (float) $priceMin > 0;
            $hasPriceMax = is_numeric($priceMax) && (float) $priceMax > 0;

            // Filter on HAVING (MIN sell_price per product group) so the displayed price matches the filter
            if ($hasPriceMin && $hasPriceMax) {
                $query->havingRaw('MIN(a.sell_price) BETWEEN ? AND ?', [(float) $priceMin, (float) $priceMax]);
            } elseif ($hasPriceMin) {
                $query->havingRaw('MIN(a.sell_price) >= ?', [(float) $priceMin]);
            } elseif ($hasPriceMax) {
                $query->havingRaw('MIN(a.sell_price) <= ?', [(float) $priceMax]);
            }

            // Tags (any match)
            if (!empty($request->tags) && is_array($request->tags)) {
                $query->where(function ($q) use ($request) {
                    foreach ($request->tags as $tag) {
                        $q->orWhere('b.product_tag', 'like', '%' . $tag . '%');
                    }
                });
            }

            // Group by product — all non-aggregated SELECT columns must be listed here
            $query->groupBy(
                'a.product_id',
                'b.product_nm',
                'b.slug',
                'b.product_thumbnail_img'
            );

            // Sorting (must use aggregate aliases, not raw table columns)
            if (!empty($request->sort_by)) {
                if ($request->sort_by == 'low_high') {
                    $query->orderBy('sell_price', 'asc');
                } elseif ($request->sort_by == 'high_low') {
                    $query->orderBy('sell_price', 'desc');
                } elseif ($request->sort_by == 'latest') {
                    $query->orderBy('latest_created', 'desc');
                }
            }

            // Total count via wrapping query (avoids fetching all rows)
            $total = DB::table(DB::raw("({$query->toSql()}) as sub"))
                ->mergeBindings($query)
                ->count();

            // Debug: Log the SQL query
            Log::info('Filter Query SQL', [
                'sql' => $query->toSql(),
                'bindings' => $query->getBindings(),
                'total_results' => $total
            ]);

            // Paginate
            $data = $query->offset($offset)->limit($limit)->get();

            Log::info('Filter Results', [
                'count' => count($data),
                'page' => $page,
                'limit' => $limit,
                'total' => $total
            ]);

            return response()->json([
                'status' => count($data) ? '1' : '0',
                'message' => count($data) ? 'Product List Fetched Successfully!' : 'No Product Found.',
                'data' => $data,
                'total' => $total,
                'limit' => $limit,
                'page' => $page
            ]);
        } else if ($flag == 'Select-Product-Color') {
            $color_id = $request->input('color_id');
            $product_id = $request->input('product_id');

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
                ->get()
                ->unique(function ($item) {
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
        } else if ($flag == 'Find-Shoes-Size') {
            $size_id = $request->input('size_id');
            $color_id = $request->input('color_id');
            $product_id = $request->input('product_id');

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
                    'status' => 1,
                    'message' => 'Size fetched successfully!',
                    'data' => $productCartData,
                ]);
            } else {
                return response()->json([
                    'status' => 0,
                    'message' => 'No matching product found!',
                ]);
            }
        }
    }

    public function add_to_cart_action(Request $request)
    {
        $flag = $request->input('flag');

        if ($flag == 'Add-To-Cart') {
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
                    $query
                        ->where('user_id', $WebsiteUserId)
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
                    'usertemp_id' => $WebsiteTempUserId,
                    'user_id' => $WebsiteUserId,
                    'product_id' => $product_id,
                    'product_sell_id' => $product_sell_id,
                    'qty' => $cart_qty,
                    'created_at' => now(),
                    'updated_at' => now()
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
        } else if ($flag == 'Add-More-Qty') {
            $qty = $request->input('qty');
            $cart_id = $request->input('cart_id');

            $CheckUpdateCart = tbl_cart::where('cart_id', $cart_id)->update([
                'qty' => $qty
            ]);

            // Build updated totals to return for UI
            $WebsiteUserId = $request->session()->get('website_user_id');
            $WebsiteTempUserId = $request->session()->get('website_unknown_user');

            $MiniCartItems = tbl_cart::leftJoin('tbl_product_sell', 'tbl_cart.product_sell_id', '=', 'tbl_product_sell.product_sell_id')
                ->leftJoin('tbl_accessory', 'tbl_cart.accessory_id', '=', 'tbl_accessory.accessory_id')
                ->select(
                    'tbl_cart.cart_id',
                    'tbl_cart.qty',
                    'tbl_cart.accessory_id',
                    'tbl_product_sell.sell_price',
                    'tbl_accessory.price as acc_price',
                    'tbl_accessory.offer_price as acc_offer_price'
                )
                ->where(function ($query) use ($WebsiteUserId, $WebsiteTempUserId) {
                    $query
                        ->where('tbl_cart.user_id', $WebsiteUserId)
                        ->orWhere('tbl_cart.usertemp_id', $WebsiteTempUserId);
                })
                ->get();

            $miniSubtotal = 0;
            $cartItemTotal = null;
            foreach ($MiniCartItems as $item) {
                if (!empty($item->accessory_id)) {
                    $effectivePrice = ($item->acc_offer_price > 0 && $item->acc_offer_price < $item->acc_price)
                        ? $item->acc_offer_price
                        : $item->acc_price;
                } else {
                    $effectivePrice = $item->sell_price;
                }
                $line = $item->qty * $effectivePrice;
                $miniSubtotal += $line;
                if ($item->cart_id == $cart_id) {
                    $cartItemTotal = $line;
                }
            }

            // If a coupon is applied in session, recalc discount/payable
            $discount_amount = 0;
            $payable_amount = $miniSubtotal;
            if ($request->session()->has('applied_coupon')) {
                $applied = $request->session()->get('applied_coupon');
                $codeId = $applied['coupon_code_id'] ?? null;
                if ($codeId) {
                    $CheckCoupon = tbl_coupon_code::where('code_id', $codeId)->first();
                    if ($CheckCoupon) {
                        $discountTypeNormalized2 = strtolower(trim($CheckCoupon->discount_type));
                        if ($discountTypeNormalized2 === 'percentage') {
                            $discount_amount = ($miniSubtotal * $CheckCoupon->discount) / 100;
                        } elseif ($discountTypeNormalized2 === 'flat') {
                            $discount_amount = $CheckCoupon->discount;
                        }
                        $payable_amount = max(0, $miniSubtotal - $discount_amount);
                    }
                }
            }

            if ($CheckUpdateCart) {
                return response()->json([
                    'status' => 1,
                    'message' => 'Cart Update SuccessFully',
                    'cart_item_total' => $cartItemTotal,
                    'mini_subtotal' => round($miniSubtotal, 2),
                    'discount_amount' => round($discount_amount, 2),
                    'payable_amount' => round($payable_amount, 2),
                ]);
            } else {
                return response()->json([
                    'status' => 0,
                    'message' => 'Something Went Wrong!',
                ]);
            }
        } else if ($flag == 'Remove-Cart-Product') {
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
        } else if ($flag == 'Add-Accessory-To-Cart') {
            $accessory_id = $request->input('accessory_id');
            $cart_qty = $request->input('cart_qty') ?? 1;

            $WebsiteUserId = $request->session()->get('website_user_id');
            $WebsiteTempUserId = $request->session()->get('website_unknown_user');

            // Check if accessory already in cart (product_id = NULL, accessory_id stored in product_sell_id for distinction)
            $existingCart = tbl_cart::where('accessory_id', $accessory_id)
                ->where(function ($query) use ($WebsiteUserId, $WebsiteTempUserId) {
                    $query
                        ->where('user_id', $WebsiteUserId)
                        ->orWhere('usertemp_id', $WebsiteTempUserId);
                })
                ->first();

            if ($existingCart) {
                $existingCart->qty = $existingCart->qty + $cart_qty;
                $existingCart->save();
                return response()->json([
                    'status' => 1,
                    'message' => 'Cart Updated Successfully',
                ]);
            } else {
                tbl_cart::insert([
                    'usertemp_id' => $WebsiteTempUserId,
                    'user_id' => $WebsiteUserId,
                    'product_id' => null,
                    'product_sell_id' => null,
                    'accessory_id' => $accessory_id,
                    'qty' => $cart_qty,
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
                return response()->json([
                    'status' => 1,
                    'message' => 'Accessory Added to Cart Successfully',
                ]);
            }
        }
    }

    public function add_to_wishlist_action(Request $request)
    {
        $flag = $request->input('flag');

        if ($flag == 'Add-To-Wishlist') {
            $product_id = $request->input('product_id');

            $WebsiteUserId = $request->session()->get('website_user_id');
            $WebsiteTempUserId = $request->session()->get('website_unknown_user');

            $CheckWishListExists = tbl_wishlist::where(function ($query) use ($WebsiteUserId, $WebsiteTempUserId) {
                $query
                    ->where('usertemp_id', $WebsiteTempUserId)
                    ->orWhere('user_id', $WebsiteUserId);
            })
                ->where('product_id', $product_id)
                ->first();

            if (!$CheckWishListExists) {
                // Insert into wishlist
                $createWishlist = tbl_wishlist::insert([
                    'usertemp_id' => $WebsiteTempUserId,
                    'user_id' => $WebsiteUserId,
                    'product_id' => $product_id,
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
        } else if ($flag == 'Remove-Wishlist') {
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
        } else if ($flag == 'Add-Accessory-To-Wishlist') {
            $accessory_id = $request->input('accessory_id');

            $WebsiteUserId = $request->session()->get('website_user_id');
            $WebsiteTempUserId = $request->session()->get('website_unknown_user');

            $CheckExists = tbl_wishlist::where(function ($query) use ($WebsiteUserId, $WebsiteTempUserId) {
                $query
                    ->where('usertemp_id', $WebsiteTempUserId)
                    ->orWhere('user_id', $WebsiteUserId);
            })->where('accessory_id', $accessory_id)->first();

            if (!$CheckExists) {
                $createWishlist = tbl_wishlist::insert([
                    'usertemp_id' => $WebsiteTempUserId,
                    'user_id' => $WebsiteUserId,
                    'product_id' => null,
                    'accessory_id' => $accessory_id,
                ]);

                if ($createWishlist) {
                    return response()->json([
                        'status' => 1,
                        'message' => 'Accessory added to wishlist',
                    ]);
                }
            } else {
                return response()->json([
                    'status' => 2,
                    'message' => 'Already in wishlist',
                ]);
            }
        } else if ($flag == 'Toggle-Wishlist') {
            $product_id = $request->input('product_id');
            $WebsiteUserId = $request->session()->get('website_user_id');
            $WebsiteTempUserId = $request->session()->get('website_unknown_user');

            $existing = tbl_wishlist::where('product_id', $product_id)
                ->where(function ($query) use ($WebsiteUserId, $WebsiteTempUserId) {
                    $query->where('usertemp_id', $WebsiteTempUserId)
                        ->orWhere('user_id', $WebsiteUserId);
                })
                ->first();

            if ($existing) {
                $existing->delete();
                return response()->json([
                    'status' => 2,
                    'message' => 'Removed from wishlist',
                ]);
            } else {
                tbl_wishlist::insert([
                    'usertemp_id' => $WebsiteTempUserId,
                    'user_id' => $WebsiteUserId,
                    'product_id' => $product_id,
                ]);
                return response()->json([
                    'status' => 1,
                    'message' => 'Added to wishlist',
                ]);
            }
        }
    }

    public function product_rating_action(Request $request)
    {
        $flag = $request->input('flag');

        if ($flag == 'A') {
            // ── 1. Auth guard ─────────────────────────────────────────────────
            $user_id = $request->session()->get('website_user_id');
            if (!$user_id) {
                return response()->json(['status' => 0, 'message' => 'Please log in to submit a review.']);
            }

            // ── 2. Input validation ───────────────────────────────────────────
            $product_id = (int) $request->input('product_id');
            $order_id = (int) $request->input('order_id');
            $star = (int) $request->input('star');
            $desc = trim($request->input('desc', ''));
            $name = trim($request->input('name', ''));
            $email = trim($request->input('email', ''));
            $images = $request->input('images', []);

            if ($product_id <= 0 || $order_id <= 0) {
                return response()->json(['status' => 0, 'message' => 'Invalid product or order.']);
            }
            if ($star < 1 || $star > 5) {
                return response()->json(['status' => 0, 'message' => 'Rating must be between 1 and 5.']);
            }
            if (strlen($desc) < 5) {
                return response()->json(['status' => 0, 'message' => 'Please write a review of at least 5 characters.']);
            }
            if (strlen($desc) > 2000) {
                return response()->json(['status' => 0, 'message' => 'Review text cannot exceed 2000 characters.']);
            }

            // ── 3. Verify order ownership & delivery status ───────────────────
            $order = tbl_order::where('order_id', $order_id)
                ->where('user_id', $user_id)
                ->where('order_status', 1)
                ->where('order_activity', 6)
                ->first();

            if (!$order) {
                return response()->json(['status' => 0, 'message' => 'Invalid order. Only delivered orders can be reviewed.']);
            }

            // ── 4. Verify the product was in that order ───────────────────────
            $orderDetailIds = explode(',', $order->order_dt_id ?? '');
            $productInOrder = false;
            foreach ($orderDetailIds as $dtId) {
                $detail = tbl_order_details::where('order_detail_id', trim($dtId))
                    ->where('product_id', $product_id)
                    ->first();
                if ($detail) {
                    $productInOrder = true;
                    break;
                }
            }
            if (!$productInOrder) {
                return response()->json(['status' => 0, 'message' => 'This product was not part of the specified order.']);
            }

            // ── 5. Prevent duplicate review ───────────────────────────────────
            $existing = tbl_product_review::where('order_id', $order_id)
                ->where('product_id', $product_id)
                ->first();
            if ($existing) {
                return response()->json(['status' => 0, 'message' => 'You have already submitted a review for this product.']);
            }

            // ── 6. Fill name/email from session if not provided ───────────────
            if (empty($name))
                $name = $request->session()->get('website_name', 'Customer');
            if (empty($email))
                $email = $request->session()->get('website_email', '');

            // Create review images directory if not exists
            $imagePath = resource_path('assets/upload/review_images/');
            if (!file_exists($imagePath)) {
                mkdir($imagePath, 0777, true);
            }

            // Insert review
            $reviewId = tbl_product_review::insertGetId([
                'product_id' => $product_id,
                'order_id' => $order_id,
                'user_id' => $user_id,
                'name' => $name,
                'email' => $email,
                'star' => $star,
                'description' => $desc,
                'status' => 0,  // Pending admin approval
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            if ($reviewId) {
                $displayOrder = 1;

                // Method 1: Handle file uploads (multipart/form-data)
                if ($request->hasFile('review_images')) {
                    $uploadedFiles = $request->file('review_images');

                    // Ensure it's an array
                    if (!is_array($uploadedFiles)) {
                        $uploadedFiles = [$uploadedFiles];
                    }

                    foreach ($uploadedFiles as $file) {
                        if (!$file->isValid())
                            continue;

                        try {
                            // Validate file type
                            $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
                            if (!in_array($file->getMimeType(), $allowedTypes)) {
                                continue;
                            }

                            // Validate file size (max 2MB)
                            if ($file->getSize() > 2 * 1024 * 1024) {
                                continue;
                            }

                            // Generate unique filename
                            $extension = $file->getClientOriginalExtension();
                            $imageName = 'review_' . $reviewId . '_' . $displayOrder . '_' . time() . '.' . $extension;

                            // Get image dimensions
                            list($originalWidth, $originalHeight) = getimagesize($file->getRealPath());

                            // Create image resource based on type
                            $sourceImage = null;
                            switch ($file->getMimeType()) {
                                case 'image/jpeg':
                                case 'image/jpg':
                                    $sourceImage = imagecreatefromjpeg($file->getRealPath());
                                    break;
                                case 'image/png':
                                    $sourceImage = imagecreatefrompng($file->getRealPath());
                                    break;
                                case 'image/gif':
                                    $sourceImage = imagecreatefromgif($file->getRealPath());
                                    break;
                                case 'image/webp':
                                    $sourceImage = imagecreatefromwebp($file->getRealPath());
                                    break;
                            }

                            if ($sourceImage === false) {
                                continue;
                            }

                            // Set target dimensions (800x800 max, maintaining aspect ratio)
                            $maxWidth = 800;
                            $maxHeight = 800;

                            // Calculate new dimensions
                            $ratio = min($maxWidth / $originalWidth, $maxHeight / $originalHeight);
                            $newWidth = (int) ($originalWidth * $ratio);
                            $newHeight = (int) ($originalHeight * $ratio);

                            // Create resized image
                            $resizedImage = imagecreatetruecolor($newWidth, $newHeight);

                            // Preserve transparency for PNG/GIF
                            imagealphablending($resizedImage, false);
                            imagesavealpha($resizedImage, true);

                            // Resize
                            imagecopyresampled(
                                $resizedImage,
                                $sourceImage,
                                0, 0, 0, 0,
                                $newWidth,
                                $newHeight,
                                $originalWidth,
                                $originalHeight
                            );

                            // Save as JPEG with 85% quality
                            imagejpeg($resizedImage, $imagePath . $imageName, 85);

                            // Free memory
                            imagedestroy($sourceImage);
                            imagedestroy($resizedImage);

                            // Save to database
                            tbl_review_images::insert([
                                'review_id' => $reviewId,
                                'image_path' => $imageName,
                                'display_order' => $displayOrder,
                                'created_at' => now(),
                                'updated_at' => now(),
                            ]);

                            $displayOrder++;
                        } catch (\Exception $e) {
                            \Log::error('Review image upload error: ' . $e->getMessage());
                            continue;
                        }
                    }
                }

                // Method 2: Handle base64 encoded images (for backward compatibility)
                if (!empty($images) && is_array($images)) {
                    foreach ($images as $imageData) {
                        if (empty($imageData))
                            continue;

                        try {
                            // Check if it's base64 encoded
                            if (strpos($imageData, 'data:image') === 0) {
                                // Extract base64 data
                                $imageData = preg_replace('/^data:image\/\w+;base64,/', '', $imageData);
                            }

                            // Decode base64 image
                            $decoded = base64_decode($imageData);
                            if ($decoded === false)
                                continue;

                            $imageName = 'review_' . $reviewId . '_' . $displayOrder . '_' . time() . '.jpg';

                            // Create image from string
                            $sourceImage = imagecreatefromstring($decoded);

                            if ($sourceImage === false) {
                                continue;
                            }

                            // Get original dimensions
                            $originalWidth = imagesx($sourceImage);
                            $originalHeight = imagesy($sourceImage);

                            // Set target dimensions (800x800 max, maintaining aspect ratio)
                            $maxWidth = 800;
                            $maxHeight = 800;

                            // Calculate new dimensions
                            $ratio = min($maxWidth / $originalWidth, $maxHeight / $originalHeight);
                            $newWidth = (int) ($originalWidth * $ratio);
                            $newHeight = (int) ($originalHeight * $ratio);

                            // Create resized image
                            $resizedImage = imagecreatetruecolor($newWidth, $newHeight);

                            // Preserve transparency for PNG
                            imagealphablending($resizedImage, false);
                            imagesavealpha($resizedImage, true);

                            // Resize
                            imagecopyresampled(
                                $resizedImage,
                                $sourceImage,
                                0, 0, 0, 0,
                                $newWidth,
                                $newHeight,
                                $originalWidth,
                                $originalHeight
                            );

                            // Save as JPEG with 85% quality
                            imagejpeg($resizedImage, $imagePath . $imageName, 85);

                            // Free memory
                            imagedestroy($sourceImage);
                            imagedestroy($resizedImage);

                            // Save to database
                            tbl_review_images::insert([
                                'review_id' => $reviewId,
                                'image_path' => $imageName,
                                'display_order' => $displayOrder,
                                'created_at' => now(),
                                'updated_at' => now(),
                            ]);

                            $displayOrder++;
                        } catch (\Exception $e) {
                            \Log::error('Review image upload error: ' . $e->getMessage());
                            continue;
                        }
                    }
                }

                return response()->json([
                    'status' => 1,
                    'message' => 'Review submitted successfully! It will be visible after admin approval.',
                ]);
            } else {
                return response()->json([
                    'status' => 0,
                    'message' => 'Something went wrong!',
                ]);
            }
        }
    }

    // Rzorpay

    public function createRazorpayOrder(Request $request)
    {
		
		$razorpayKey = env('RAZORPAY_KEY', 'rzp_live_T35MotuxrM5NLa');
        $razorpaySecret = env('RAZORPAY_SECRET', '7Gvlyy4JqJcIXfE5B7tPzrdT');
        
        $api = new Api($razorpayKey, $razorpaySecret);

        $total_pay_amt = $request->input('total_pay_amt');

        // Amount in paise
        $razorpayOrder = $api->order->create([
            'receipt' => 'RCPT-' . rand(1000, 9999),
            'amount' => $total_pay_amt * 100,
            'currency' => 'INR'
        ]);

        return response()->json([
            'status' => 1,
            'order_id' => $razorpayOrder['id'],
            'key' => $razorpayKey,
            'amount' => $razorpayOrder['amount'],
        ]);
    }

    public function order_action(Request $request)
    {
        // dd($request->all());
        $flag = $request->input('flag');

        if ($flag == "Place-Order") {
            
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
                $razorpayKey = env('RAZORPAY_KEY', 'rzp_live_T35MotuxrM5NLa');
                $razorpaySecret = env('RAZORPAY_SECRET', '7Gvlyy4JqJcIXfE5B7tPzrdT');
                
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
                        'message' => 'Payment Failed,Kindly refresh the page and try again',
                    ]);
                }
            } else {
                $payment_status = 0;
                $order_status = 1;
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
            $coupon_code_id = $orderReqData['coupon_code_id'];
            $customerGstNumber = strtoupper(trim($orderReqData['gst_number'] ?? ''));
            $codChargesTotal = ($payment_type === 'COD') ? 99.0 : 0.0;
            
            // COD charges calculation
            // For Partial COD: No COD charges (customer already paid partial amount online)
            // For Full COD: Apply ₹99 COD charges
            $codChargesTotal = 0.0;
            if ($payment_type === 'COD') {
                if ($isPartialCodPayment) {
                    // Partial COD - no additional COD charges
                    $codChargesTotal = 0.0;
                } else {
                    // Traditional COD - apply charges
                    $codChargesTotal = 99.0;
                }
            }

            $shipping_address_id = $orderReqData['shipping_address_id'] ?? $request->input('shipping_address_id');
            $billing_address_id = $orderReqData['billing_address_id'] ?? $request->input('billing_address_id');


            // $first_name = $request->input('first_name');
            // $last_name = $request->input('last_name');
            // $company_name = $request->input('company_name');
            // $country_name = $request->input('country_name');
            // $house_number = $request->input('house_number');
            // $apartment_name = $request->input('apartment_name');
            // $town_city_name = $request->input('town_city_name');
            // $state_name = $request->input('state_name');
            // $zip_code = $request->input('zip_code');
            // $phone_no = $request->input('phone_no');
            // $email_address = $request->input('email_address');
            // $order_notes = $request->input('order_notes');
            // $cart_ids = $request->input('cart_ids');
            // $sub_total = $request->input('sub_total');
            // $total_pay_amt = $request->input('total_pay_amt');
            // $discount_amt = $request->input('discount_amt');
            // $coupon_code_id = $request->input('coupon_code_id');

            // $shipping_address_id = $request->input('shipping_address_id');
            // $billing_address_id = $request->input('billing_address_id');

            $WebsiteTempUserId = $request->session()->get('website_unknown_user');
            $WebsiteUserId = $request->session()->get('website_user_id');

            if (!empty($cart_ids)) {
                $cart_ids = explode(",", $cart_ids);
            } else {
                return response()->json([
                    'status' => 0,
                    'message' => 'Cart is empty!',
                ]);
            }

            $orderDetailIds = [];

            // ── Setup ────────────────────────────────────────────────────────────
            $insertedOrders   = [];
            $delhiveryService = new DelhiveryService();

            // ── Pre-filter: collect only valid (product) cart items ──────────────
            $validCartItems = [];
            foreach ($cart_ids as $_cid) {
                $cd = tbl_cart::find(trim($_cid));
                if (!$cd) continue;

                if (!empty($cd->product_sell_id)) {
                    // Regular product
                    $pi = tbl_product_sell::where('product_sell_id', $cd->product_sell_id)->first();
                    if (!$pi) continue;
                    $validCartItems[] = ['type' => 'product', 'cart' => $cd, 'product' => $pi];
                } elseif (!empty($cd->accessory_id)) {
                    // Accessory
                    $acc = tbl_accessory::find($cd->accessory_id);
                    if (!$acc) continue;
                    $validCartItems[] = ['type' => 'accessory', 'cart' => $cd, 'accessory' => $acc];
                }
            }

            if (empty($validCartItems)) {
                return response()->json(['status' => 0, 'message' => 'No valid products found in cart!']);
            }

            // ── Delivery rate per item ────────────────────────────────────────────
            // Standard delivery is free (0), Express delivery costs 80 per quantity unit
            // Frontend calculates: totalQty × 80, so backend must match
            $appliedCoupon = $request->session()->get('applied_coupon');
            $isFreeShipping = !empty($appliedCoupon) && !empty($appliedCoupon['is_free_shipping']);
            $totalDeliveryCharge = 0.0;

            // Compute total quantity for proportional delivery split
            $totalQtyForDelivery = 0;
            foreach ($validCartItems as $vi) {
                $totalQtyForDelivery += (int) $vi['cart']->qty;
            }
            if ($delivery_method === 'express' && !$isFreeShipping) {
                $totalDeliveryCharge = $totalQtyForDelivery * 80;
            }

            // ── Total sub-amount for proportional discount split ─────────────────
            // Recalculate server-side — never trust frontend sub_total/discount_amt
            $totalSubAmount      = 0.0;
            foreach ($validCartItems as $vi) {
                if ($vi['type'] === 'product') {
                    $totalSubAmount += (float) $vi['product']->sell_price * $vi['cart']->qty;
                } else {
                    $accItem = $vi['accessory'];
                    $accEffectivePrice = ($accItem->offer_price > 0 && $accItem->offer_price < $accItem->price)
                        ? (float) $accItem->offer_price
                        : (float) $accItem->price;
                    $totalSubAmount += $accEffectivePrice * $vi['cart']->qty;
                }
            }

            // Server-side discount validation — recompute from coupon if available
            // Fallback chain: frontend coupon_code_id → session applied_coupon → no discount
            $discountAmountTotal = 0.0;
            $sub_total = round($totalSubAmount, 2);

            // Resolve coupon_code_id from frontend or session
            $resolvedCouponId = !empty($coupon_code_id) && $coupon_code_id !== '0'
                ? $coupon_code_id
                : null;

            // Fallback: check session if frontend didn't provide a valid coupon id
            if (!$resolvedCouponId && !empty($appliedCoupon['coupon_code_id'])) {
                $resolvedCouponId = $appliedCoupon['coupon_code_id'];
                $coupon_code_id   = $resolvedCouponId;
            }

            if ($resolvedCouponId) {
                $CheckCoupon = tbl_coupon_code::where('code_id', $resolvedCouponId)->first();
                if ($CheckCoupon) {
                    $discountTypeNormalized = strtolower(trim($CheckCoupon->discount_type));
                    if ($discountTypeNormalized === 'percentage') {
                        $discountAmountTotal = round(($totalSubAmount * $CheckCoupon->discount) / 100, 2);
                    } elseif ($discountTypeNormalized === 'flat') {
                        $discountAmountTotal = min((float) $CheckCoupon->discount, $totalSubAmount);
                    } elseif ($discountTypeNormalized === 'free shipping' || $discountTypeNormalized === 'free_shipping') {
                        $discountAmountTotal = 0.0;
                    }
                }
            }

            // Fallback: if server-side calculation gave 0 but session has a discount, use it
            if ($discountAmountTotal == 0.0 && !empty($appliedCoupon['discount_amount']) && $resolvedCouponId) {
                $discountAmountTotal = (float) $appliedCoupon['discount_amount'];
            }

            $total_pay_amt = round(max(0, $sub_total - $discountAmountTotal), 2);

            // ── Phase 1: Create all DB records, collect Delhivery shipment queue ─
            // We create every order first, then make ONE batched Delhivery API call.
            // This ensures all orders exist in DB even if Delhivery partially fails,
            // and lets us match AWBs back to orders using the order reference (refnum).
            $shipmentQueue = [];  // [order_id, order_no, order_detail_id, shipment_payload]

            $razorpayResponseJson = $paymentRazor ? json_encode($paymentRazor->toArray(), JSON_PRETTY_PRINT) : '';
            $gstService = new GstCalculationService();
            $invoiceService = new InvoiceService();
            $codApplied = false;
            
            // Calculate partial COD amounts if applicable
            $partialCodAmount = 0.0;
            $remainingCodAmount = 0.0;
            
            if ($isPartialCodPayment && $paymentRazor) {
                // Partial COD: Extract the partial amount paid via Razorpay
                $partialCodAmount = $paymentRazor->amount / 100; // Convert paise to rupees
                // Remaining COD amount will be calculated per order item
            }

            // ── COD charge split equally across all order rows ─────────────────
            $totalOrders = count($validCartItems);
            $codChargePerOrder = ($codChargesTotal > 0 && $totalOrders > 0)
                ? round($codChargesTotal / $totalOrders, 2)
                : 0.0;

            foreach ($validCartItems as $item) {
                $CartData   = $item['cart'];
                $cart_Qty   = $CartData->qty;
                // Proportional delivery per product: totalDelivery × (item_qty / total_qty)
                $perProductDelivery = ($totalQtyForDelivery > 0)
                    ? round($totalDeliveryCharge * ($cart_Qty / $totalQtyForDelivery), 2)
                    : 0.0;

                if ($item['type'] === 'product') {
                    $ProductInfo      = $item['product'];
                    $product_id       = $CartData->product_id;
                    $product_sell_id  = $CartData->product_sell_id;
                    $productLineAmount = (float) $ProductInfo->sell_price * $cart_Qty;
                    $itemWeight       = (float) $ProductInfo->weight;
                    $itemPrice        = (float) $ProductInfo->sell_price;
                    $productName      = DB::table('tbl_product')->where('product_id', $product_id)->value('product_nm') ?? 'Product';

                    // Update stock (relative updates are safe for multiple items)
                    tbl_product_sell::where('product_sell_id', $product_sell_id)
                        ->where('product_id', $product_id)
                        ->update([
                            'remain_qty' => DB::raw("remain_qty - {$cart_Qty}"),
                            'sell_qty'   => DB::raw("sell_qty + {$cart_Qty}"),
                        ]);
                    tbl_product::where('product_id', $product_id)->update([
                        'sell_qty'      => DB::raw("sell_qty + {$cart_Qty}"),
                        'remaining_qty' => DB::raw("remaining_qty - {$cart_Qty}"),
                    ]);

                    $orderDetails = tbl_order_details::create([
                        'product_id'      => $product_id,
                        'product_sell_id' => $product_sell_id,
                        'qty'             => $cart_Qty,
                        'product_price'   => $itemPrice,
                        'delivery_charge' => $perProductDelivery,
                    ]);

                } else {
                    // Accessory
                    $acc              = $item['accessory'];
                    $product_id       = null;
                    $product_sell_id  = null;
                    $accEffectivePrice = ($acc->offer_price > 0 && $acc->offer_price < $acc->price)
                        ? (float) $acc->offer_price
                        : (float) $acc->price;
                    $productLineAmount = $accEffectivePrice * $cart_Qty;
                    $itemWeight       = (float) ($acc->weight ?? 300); // grams
                    $itemPrice        = $accEffectivePrice;
                    $productName      = $acc->accessory_nm ?? 'Accessory';

                    $orderDetails = tbl_order_details::create([
                        'accessory_id'    => $CartData->accessory_id,
                        'qty'             => $cart_Qty,
                        'product_price'   => $itemPrice,
                        'delivery_charge' => $perProductDelivery,
                    ]);
                }

                // Proportional discount for this line
                $perProductDiscount = ($totalSubAmount > 0)
                    ? round(($productLineAmount / $totalSubAmount) * $discountAmountTotal, 2)
                    : 0.0;
                $lineOrderAmount = max(0, round($productLineAmount - $perProductDiscount, 2));

                // Server-side GST (never trust frontend) — prices are GST-inclusive
                $lineGst = $gstService->calculate($lineOrderAmount, $state_name, $perProductDelivery);

                $perProductFinal = $lineGst['final_amount_with_gst'];

                $codChargeForOrder = $codChargePerOrder;
                if ($codChargeForOrder > 0) {
                    $perProductFinal = round($perProductFinal + $codChargeForOrder, 2);
                }
                
                // Calculate partial COD amounts for this order item
                $itemPartialCodAmount = 0.0;
                $itemRemainingCodAmount = 0.0;
                
                if ($isPartialCodPayment && $partialCodAmount > 0) {
                    // Split partial payment proportionally across order items
                    $itemPartialCodAmount = ($totalOrders > 0) 
                        ? round($partialCodAmount / $totalOrders, 2) 
                        : 0.0;
                    $itemRemainingCodAmount = max(0, round($perProductFinal - $itemPartialCodAmount, 2));
                }

                // ── Create order row ────────────────────────────────────────────
                $subOrderNo = $this->generateOrderID('ORD');

                $subOrder = tbl_order::create(array_merge([
                    'order_no'           => $subOrderNo,
                    'invoice_no'         => $invoiceService->generateInvoiceNumber(),
                    'invoice_date'       => date('Y-m-d'),
                    'order_date'         => date('Y-m-d'),
                    'order_dt_id'        => (string) $orderDetails->order_detail_id,
                    'user_id'            => $WebsiteUserId,
                    'total_amount'       => $productLineAmount,
                    'discount_amount'    => $perProductDiscount,
                    'final_amount'       => $perProductFinal,
                    'payment_mode'       => $payment_type,
                    'payment_status'     => $payment_status,
                    'order_status'       => $order_status,
                    'order_activity'     => 2,
                    'complete_status'    => 0,
                    'coupon_code_id'     => $coupon_code_id,
                    'billing_id'         => $billing_address_id,
                    'shipping_first_nm'  => $first_name,
                    'shipping_last_nm'   => $last_name,
                    'shipping_address_1' => $house_number,
                    'shipping_address_2' => $apartment_name,
                    'shipping_city'      => $town_city_name,
                    'shipping_state'     => $state_name,
                    'shipping_country'   => $country_name,
                    'shipping_pincode'   => $zip_code,
                    'shipping_phone'     => $phone_no,
                    'shipping_email'     => $email_address,
                    'customer_gst_number' => $customerGstNumber,
                    'order_notes'        => $order_notes,
                    'razorpay_payment_id' => $razorpayPaymentId,
                    'razorpay_signature'  => $razorpaySignature,
                    'response_data'       => $razorpayResponseJson,
                    'delivery_charges'    => $perProductDelivery,
                    'cod_charges'         => $codChargeForOrder,
                    'shipping_type'       => $delivery_method,
                    'amount_in_words'     => AmountToWordsService::convert($perProductFinal),
                    'partial_cod_amount'  => $itemPartialCodAmount,
                    'remaining_cod_amount' => $itemRemainingCodAmount,
                ], $gstService->toOrderColumns($lineGst)));

                // ── Build Delhivery shipment entry for this item ────────────────
                // Product weight is stored in kg (e.g. 0.970 = 970 g)
                $weightKg = round($itemWeight * $cart_Qty, 3);
                if ($weightKg <= 0) {
                    $weightKg = 0.3;
                }
                
                // Determine COD amount for shipment API
                // For Partial COD: Use remaining_cod_amount (amount to collect at delivery)
                // For Traditional COD: Use full final_amount
                // For Pre-paid: Use 0
                $shipmentCodAmount = 0.0;
                if ($payment_type === 'COD') {
                    if ($isPartialCodPayment && $itemRemainingCodAmount > 0) {
                        // Partial COD - courier should collect remaining amount only
                        $shipmentCodAmount = (float) $itemRemainingCodAmount;
                    } else {
                        // Traditional COD - courier collects full amount
                        $shipmentCodAmount = (float) $perProductFinal;
                    }
                }

                $shipmentQueue[] = [
                    'order_id'        => $subOrder->order_id,
                    'order_no'        => $subOrderNo,
                    'order_detail_id' => $orderDetails->order_detail_id,
                    'shipment'        => [
                        'name'            => trim($first_name . ' ' . $last_name),
                        'add'             => trim($house_number . ', ' . $apartment_name . ', ' . $town_city_name . ', ' . $state_name . ', ' . $country_name),
                        'pin'             => (string) $zip_code,
                        'city'            => $town_city_name,
                        'state'           => $state_name,
                        'country'         => $country_name,
                        'phone'           => (string) $phone_no,
                        'order'           => (string) $subOrderNo,
                        'payment_mode'    => ($payment_type === 'COD') ? 'COD' : 'Pre-paid',
                        'products_desc'   => $productName,
                        'cod_amount'      => $shipmentCodAmount,
                        'total_amount'    => (float) $perProductFinal,
                        'quantity'        => (string) $cart_Qty,
                        'weight'          => $weightKg,
                        'shipment_length' => '10',
                        'shipment_width'  => '10',
                        'shipment_height' => '10',
                        'shipping_mode'   => ($delivery_method === 'express') ? 'Express' : 'Surface',
                        'address_type'    => 'home',
                        'seller_name'     => env('ONEDELIVERY_SELLER_NAME', 'BELZZO LLP'),
                        'seller_add'      => env('ONEDELIVERY_SELLER_ADDRESS', 'Ahmedabad, Gujarat, India'),
                        'seller_inv'      => (string) $subOrderNo,
                    ],
                ];

                $insertedOrders[] = $subOrder;
            }

            // ── Phase 2: ONE batched Delhivery API call for ALL items ────────────
            // Set DELHIVERY_CREATE_SHIPMENT=false in .env to skip during testing.
            $createDelhiveryShipment = filter_var(env('DELHIVERY_CREATE_SHIPMENT', true), FILTER_VALIDATE_BOOLEAN);

            if ($createDelhiveryShipment && !empty($shipmentQueue)) {
                $delhiveryPayload = [
                    'shipments'       => array_column($shipmentQueue, 'shipment'),
                    'pickup_location' => ['name' => env('ONEDELIVERY_PICKUP_LOCATION', 'BELZZO LLP')],
                ];

                \Log::info('Delhivery Batch Shipment Request', [
                    'item_count' => count($shipmentQueue),
                    'order_nos'  => array_column($shipmentQueue, 'order_no'),
                    'payload'    => $delhiveryPayload,
                ]);

				$delhiveryResponse = $delhiveryService->createForwardShipment($delhiveryPayload);

                \Log::info('Delhivery Batch Response', ['response' => $delhiveryResponse]);

                // ── Build refnum → package map ──────────────────────────────────
                // Delhivery returns packages[] where 'refnum' = the 'order' reference we sent.
                $awbMap = [];
                if (!empty($delhiveryResponse['packages'])) {
                    foreach ($delhiveryResponse['packages'] as $pkg) {
                        $refnum     = trim($pkg['refnum'] ?? '');
                        $waybill    = trim($pkg['waybill'] ?? '');
                        $pkgStatus  = strtolower(trim($pkg['status'] ?? ''));
                        $pkgRemarks = is_array($pkg['remarks'] ?? null)
                            ? implode(' ', $pkg['remarks'])
                            : (string) ($pkg['remarks'] ?? '');
                        $isDuplicate = str_contains(strtolower($pkgRemarks), 'duplicate');

                        // Accept if success OR if already created (duplicate = real AWB exists)
                        $isAccepted = $waybill !== '' && (
                            ($pkgStatus !== 'fail' && $pkgStatus !== 'failed' && $pkgStatus !== 'error')
                            || $isDuplicate
                        );

                        if ($refnum !== '') {
                            $awbMap[$refnum] = [
                                'waybill'     => $waybill,
                                'accepted'    => $isAccepted,
                                'status'      => $pkgStatus,
                                'is_duplicate' => $isDuplicate,
                                'remarks'     => $pkgRemarks,
                            ];
                        }
                    }
                }

                // ── Phase 3: Update each order with its matched AWB ─────────────
                foreach ($shipmentQueue as $qItem) {
                    $orderNo  = $qItem['order_no'];
                    $orderId  = $qItem['order_id'];
                    $detailId = $qItem['order_detail_id'];
                    $pkgInfo  = $awbMap[$orderNo] ?? null;
                    $awb      = ($pkgInfo && $pkgInfo['accepted'] && $pkgInfo['waybill'] !== '')
                        ? $pkgInfo['waybill']
                        : null;

                    if ($awb) {
                        \Log::info('Delhivery AWB captured', [
                            'order_id'     => $orderId,
                            'order_no'     => $orderNo,
                            'awb'          => $awb,
                            'is_duplicate' => $pkgInfo['is_duplicate'],
                        ]);

                        tbl_order::where('order_id', $orderId)->update([
                            'awb_no'           => $awb,
                            'order_activity'   => 2,
                            'one_delevery_res' => json_encode([
                                'created_at' => now()->toDateTimeString(),
                                'source'     => 'delhivery_create_forward',
                                'awb'        => $awb,
                                'pkg_info'   => $pkgInfo,
                                'response'   => $delhiveryResponse,
                            ], JSON_PRETTY_PRINT),
                        ]);

                        tbl_order_details::where('order_detail_id', $detailId)
                            ->update(['awb_no' => $awb]);

                    } else {
                        \Log::error('Delhivery AWB not captured', [
                            'order_id' => $orderId,
                            'order_no' => $orderNo,
                            'pkg_info' => $pkgInfo,
                            'response' => $delhiveryResponse,
                        ]);

                        tbl_order::where('order_id', $orderId)->update([
                            'one_delevery_res' => json_encode([
                                'created_at' => now()->toDateTimeString(),
                                'source'     => 'delhivery_create_forward',
                                'pkg_info'   => $pkgInfo,
                                'response'   => $delhiveryResponse,
                            ], JSON_PRETTY_PRINT),
                        ]);
                    }
                }
            } elseif (!$createDelhiveryShipment) {
                \Log::info('Delhivery shipment creation skipped (DELHIVERY_CREATE_SHIPMENT=false)');
            }

            $firstOrder  = $insertedOrders[0];
            $allOrderIds = collect($insertedOrders)->pluck('order_id')->toArray();

            // ── Coupon code history (once, against first order) ─────────────────
            if ($coupon_code_id) {
                tbl_coupon_code_history::create([
                    "coupon_code_id" => $coupon_code_id,
                    "order_id"       => $firstOrder->order_id,
                    "apply_date"     => date('Y-m-d H:i:s'),
                    "user_id"        => $WebsiteUserId,
                    "status"         => 1,
                ]);
            }

            // ── Clear cart + set success session ────────────────────────────────
            tbl_cart::where('user_id', $WebsiteUserId)->delete();
            $successToken = $this->generateRandomString(30);
            $request->session()->put('success_token',     $successToken);
            $request->session()->put('success_order_id',  $firstOrder->order_id);
            $request->session()->put('success_order_ids', $allOrderIds);

            if ($request->session()->has('applied_coupon')) {
                $request->session()->forget('applied_coupon');
            }

            // ── Send order confirmation email to customer ────────────────────────
            try {
                $ordersCollection = collect($insertedOrders);

                // Fetch order items for the confirmation email
                $allDetailIds = [];
                foreach ($insertedOrders as $o) {
                    if (!empty($o->order_dt_id)) {
                        foreach (explode(',', $o->order_dt_id) as $dtId) {
                            $dtId = trim($dtId);
                            if ($dtId !== '') {
                                $allDetailIds[] = $dtId;
                            }
                        }
                    }
                }

                $emailOrderItems = DB::table('tbl_order_details as od')
                    ->leftJoin('tbl_product as p', 'od.product_id', '=', 'p.product_id')
                    ->leftJoin('tbl_product_sell as ps', 'od.product_sell_id', '=', 'ps.product_sell_id')
                    ->leftJoin('tbl_accessory as acc', 'od.accessory_id', '=', 'acc.accessory_id')
                    ->leftJoin('tbl_color as c', 'ps.color_id', '=', 'c.color_id')
                    ->leftJoin('tbl_size as s', 'ps.size_id', '=', 's.size_id')
                    ->whereIn('od.order_detail_id', $allDetailIds)
                    ->select(
                        'od.order_detail_id',
                        'od.product_id',
                        'od.qty',
                        'od.product_price',
                        'p.product_nm',
                        'c.color_nm',
                        's.size',
                        'acc.accessory_nm'
                    )
                    ->get();

                $emailSubtotal  = $ordersCollection->sum('total_amount');
                $emailDiscount  = $ordersCollection->sum('discount_amount');
                $emailShipping  = $ordersCollection->sum('delivery_charges');
                $emailTotal     = $ordersCollection->sum('final_amount');

                $settingData = \App\Models\tbl_setting::where('id', 1)->first();

                // Determine recipient: use the email from checkout form    
                $recipientEmail = $email_address;
                $recipientName  = trim($first_name . ' ' . $last_name);

                Mail::to($recipientEmail)->queue(
                    new \App\Mail\OrderConfirmationMail(
                        $ordersCollection,
                        $emailOrderItems,
                        $recipientName,
                        $recipientEmail,
                        $emailSubtotal,
                        $emailDiscount,
                        $emailShipping,
                        $emailTotal,
                        $settingData
                    )
                );
            } catch (\Exception $e) {
                \Log::error('Order confirmation email failed: ' . $e->getMessage(), [
                    'order_id' => $firstOrder->order_id ?? null,
                ]);
            }

            // ── Send WhatsApp order notification to billing mobile ───────────────
            $whatsappResult = null;
            try {
                $whatsappService = new WhatsAppService();
                $orderNo = collect($insertedOrders)->pluck('order_no')->filter()->implode(', ');

                $whatsappResult = $whatsappService->sendOrderDetailTemplate(
                    (string) $phone_no,
                    $orderNo,
                    (string) ($firstOrder->order_id ?? $successToken)
                );
            } catch (\Exception $e) {
                \Log::error('WhatsApp order notification failed: ' . $e->getMessage(), [
                    'order_id' => $firstOrder->order_id ?? null,
                    'phone_no' => $phone_no,
                ]);
                $whatsappResult = [
                    'success' => false,
                    'message' => $e->getMessage(),
                ];
            }

             // ── Save address as default (SA) if requested ───────────────────────
            $saveAddress = $orderReqData['save_address'] ?? '0';
            if ($saveAddress === '1' && $WebsiteUserId) {
                // Replace any existing default shipping address for this user
                tbl_shipping_billing_address::where('user_id', $WebsiteUserId)
                    ->where('address_type', 'SA')
                    ->delete();

                tbl_shipping_billing_address::create([
                    'user_id'          => $WebsiteUserId,
                    'address_type'     => 'SA',
                    'first_name'       => $first_name,
                    'last_name'        => $last_name,
                    'company_name'     => $company_name,
                    'country'          => $country_name,
                    'street_address_1' => $house_number,
                    'street_address_2' => $apartment_name,
                    'city'             => $town_city_name,
                    'state'            => $state_name,
                    'pincode'          => $zip_code,
                    'phone_no'         => $phone_no,
                    'email_address'    => $email_address,
                    'gst_number'       => $customerGstNumber,
                ]);
            }

            if ($customerGstNumber && $WebsiteUserId) {
                if (!empty($billing_address_id)) {
                    tbl_shipping_billing_address::where('address_id', $billing_address_id)
                        ->where('user_id', $WebsiteUserId)
                        ->update(['gst_number' => $customerGstNumber]);
                }
                if (!empty($shipping_address_id)) {
                    tbl_shipping_billing_address::where('address_id', $shipping_address_id)
                        ->where('user_id', $WebsiteUserId)
                        ->update(['gst_number' => $customerGstNumber]);
                }
            }

            // ── Push order to eShipz (non-blocking) ──────────────────────────────
            try {
                $eshipzService = new EShipzService();
                if ($eshipzService->isEnabled()) {
                    $eshipzResult = $eshipzService->pushOrder($allOrderIds);
                    
                    if ($eshipzResult['success']) {
                        \Log::info('eShipz order push successful', [
                            'order_ids' => $allOrderIds,
                            'result' => $eshipzResult,
                        ]);
                    } else {
                        \Log::warning('eShipz order push failed', [
                            'order_ids' => $allOrderIds,
                            'result' => $eshipzResult,
                        ]);
                    }
                } else {
                    \Log::info('eShipz integration is disabled');
                }
            } catch (\Exception $e) {
                // Don't let eShipz errors break the order flow
                \Log::error('eShipz order push exception', [
                    'order_ids' => $allOrderIds,
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString(),
                ]);
            }

            $orderResponse = [
                'status'   => 1,
                'message'  => 'Order Placed Successfully!',
                'token'    => $successToken,
                'order_id' => $firstOrder->order_id,
            ];

            if (config('app.debug') && $whatsappResult !== null) {
                $orderResponse['whatsapp'] = $whatsappResult;
            }

            return response()->json($orderResponse);

        } else if ($flag == 'Fetch-Shipping-Address') {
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
        $count = $count + 1;  // default 1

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
        // $waybillString = $data['waybills'] ?? '';

        // Convert to array
        $waybillArray = explode(',', $data);

        file_put_contents(
            storage_path('logs/custom-log.log'),
            '==========================================' . PHP_EOL,
            FILE_APPEND
        );
        file_put_contents(
            storage_path('logs/custom-log.log'),
            print_r($data, true) . 'Way bill responnse' . PHP_EOL,
            FILE_APPEND
        );
        file_put_contents(
            storage_path('logs/custom-log.log'),
            '==========================================' . PHP_EOL,
            FILE_APPEND
        );
        file_put_contents(
            storage_path('logs/custom-log.log'),
            print_r($waybillArray, true) . 'Way bill data' . PHP_EOL,
            FILE_APPEND
        );

        return $waybillArray;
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
        return '';
    }

    public function coupon_code_action(Request $request)
    {
        $coupon_code = $request->input('coupon_code');
        $sub_total = $request->input('sub_total');
        $user_id = $request->input('user_id');

        $CheckCoupon = tbl_coupon_code::where('coupon_code', $coupon_code)->where('active_status', 1)->first();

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
                'message' => "This coupon is not valid on today's date.",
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
            case 2:  // New Users Only
                if ($orderCount > 0) {
                    return response()->json([
                        'status' => 0,
                        'message' => 'This coupon is only valid for new users.',
                    ]);
                }
                break;

            case 3:  // Second-Time Buyers
                if ($orderCount !== 1) {
                    return response()->json([
                        'status' => 0,
                        'message' => 'This coupon is only for second-time buyers.',
                    ]);
                }
                break;

            case 4:  // First 5 Orders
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

        // Check if already applied in this session
        $existingCoupon = $request->session()->get('applied_coupon');
        if ($existingCoupon && isset($existingCoupon['coupon_code']) && strtoupper($existingCoupon['coupon_code']) === strtoupper($coupon_code)) {
            return response()->json([
                'status' => 0,
                'message' => 'Coupon already applied.',
            ]);
        }

        // Discount Calculation
        $discountAmt  = 0;
        $isFreeShipping = false;

        // if ($CheckCoupon->discount_type === 'Percentage') {
        //     $discountAmt = ($sub_total * $CheckCoupon->discount) / 100;
        // } elseif ($CheckCoupon->discount_type === 'Flat') {
        //     $discountAmt = $CheckCoupon->discount;
        // } elseif ($CheckCoupon->discount_type === 'Free Shipping') {
        //     // No subtotal discount — shipping becomes ₹0 on the frontend
        //     $discountAmt    = 0;
        //     $isFreeShipping = true;
        // } 
        $discountType = strtolower(trim($CheckCoupon->discount_type));

        if ($discountType == 'percentage') {
        
            $discountAmt = ($sub_total * $CheckCoupon->discount) / 100;
        
        } elseif ($discountType == 'flat' || $discountType == 'fixed') {
        
            $discountAmt = $CheckCoupon->discount;
        
        } elseif ($discountType == 'free shipping' || $discountType == 'free_shipping') {
        
            $discountAmt = 0;
            $isFreeShipping = true;
        } else {
            return response()->json([
                'status' => 0,
                'message' => 'Invalid coupon code.',
            ]);
        }

        $PayTotalAmt = $sub_total - $discountAmt;

        // Persist applied coupon in session so it survives page reloads until order is placed
        $request->session()->put('applied_coupon', [
            'coupon_code'       => strtoupper($coupon_code),
            'coupon_code_id'    => $CheckCoupon->code_id,
            'discount_type'     => $CheckCoupon->discount_type,
            'discount_amount'   => round($discountAmt, 2),
            'is_free_shipping'  => $isFreeShipping,
            'payable_amount'    => round($PayTotalAmt, 2),
            'user_id'           => $user_id,
            'applied_at'        => now()->toDateTimeString(),
        ]);

        $message = $isFreeShipping
            ? 'Free delivery coupon applied successfully.'
            : 'Coupon applied successfully.';

        return response()->json([
            'status'            => 1,
            'message'           => $message,
            'discount_type'     => $CheckCoupon->discount_type,
            'discount_amount'   => round($discountAmt, 2),
            'is_free_shipping'  => $isFreeShipping,
            'payable_amount'    => round($PayTotalAmt, 2),
            'coupon_code_id'    => $CheckCoupon->code_id,
            'user_id'           => $user_id,
        ]);
    }

    public function remove_coupon_action(Request $request)
    {
        if ($request->session()->has('applied_coupon')) {
            $request->session()->forget('applied_coupon');
        }

        return response()->json([
            'status' => 1,
            'message' => 'Coupon removed from session'
        ]);
    }

    public function get_applied_coupon(Request $request)
    {
        $applied = $request->session()->get('applied_coupon', null);
        if ($applied) {
            return response()->json([
                'status' => 1,
                'data' => $applied
            ]);
        }

        return response()->json([
            'status' => 0,
            'message' => 'No applied coupon'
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
            $number = (int) $matches[1] + 1;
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
        $lastProduct = tbl_user::orderBy('user_id', 'desc')->where('role_nm', 'User')->first();

        $number = 1;

        if ($lastProduct && preg_match('/' . $prefix . '(\d+)/', $lastProduct->user_common_id, $matches)) {
            $number = (int) $matches[1] + 1;
        }

        return $prefix . str_pad($number, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Check Pincode Serviceability
     */
    public function checkPincode(Request $request)
    {
        $pincode = $request->input('pincode');

        // Validate pincode
        if (empty($pincode) || !preg_match('/^[1-9][0-9]{5}$/', $pincode)) {
            return response()->json([
                'success' => false,
                'message' => 'Please enter a valid 6-digit pincode'
            ]);
        }

        try {
            $delhiveryService = new \App\Services\DelhiveryService();
            $result = $delhiveryService->checkPincodeServiceability($pincode);

            if ($result['success'] && $result['serviceable']) {
                $message = 'Delivery available to ' . $result['city'] . ', ' . $result['state'];

                if ($result['cod_available']) {
                    $message .= ' (COD Available)';
                }

                return response()->json([
                    'success' => true,
                    'serviceable' => true,
                    'message' => $message,
                    'data' => $result
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'serviceable' => false,
                    'message' => $result['message'] ?? 'Delivery not available for this pincode'
                ]);
            }
        } catch (\Exception $e) {
            \Log::error('Pincode Check Error', ['pincode' => $pincode, 'error' => $e->getMessage()]);

            return response()->json([
                'success' => false,
                'message' => 'Unable to check pincode. Please try again.'
            ]);
        }
    }

    /**
     * Check Pincode Serviceability (separate from shipping calculation)
     */
    public function checkPincodeServiceability(Request $request)
    {
        $pincode = $request->input('pincode');

        // Validate pincode
        if (empty($pincode) || !preg_match('/^[1-9][0-9]{5}$/', $pincode)) {
            return response()->json([
                'success' => false,
                'serviceable' => false,
                'message' => 'Please enter a valid 6-digit pincode'
            ]);
        }

        try {
            $delhiveryService = new \App\Services\DelhiveryService();

            // Check if pincode is serviceable
            $pincodeCheck = $delhiveryService->checkPincodeServiceability($pincode);

            \Log::info('Pincode Serviceability Check (Separate)', [
                'pincode' => $pincode,
                'result' => $pincodeCheck
            ]);

            // If pincode check explicitly returns serviceable: false, return not serviceable
            if ($pincodeCheck['success'] && isset($pincodeCheck['serviceable']) && $pincodeCheck['serviceable'] === false) {
                return response()->json([
                    'success'     => true,
                    'serviceable' => false,
                    'embargo'     => $pincodeCheck['embargo'] ?? false,
                    'message'     => $pincodeCheck['message'] ?? 'Delivery not available for this pincode',
                    'pincode'     => $pincode,
                    'city'        => $pincodeCheck['city'] ?? '',
                    'state'       => $pincodeCheck['state'] ?? ''
                ]);
            }

            // Pincode is serviceable or API couldn't determine (allow order)
            return response()->json([
                'success'       => true,
                'serviceable'   => true,
                'embargo'       => false,
                'message'       => 'Pincode is serviceable',
                'pincode'       => $pincode,
                'city'          => $pincodeCheck['city'] ?? '',
                'state'         => $pincodeCheck['state'] ?? '',
                'cod_available' => $pincodeCheck['cod_available'] ?? false
            ]);
        } catch (\Exception $e) {
            \Log::error('Pincode Serviceability Check Error', [
                'pincode' => $pincode,
                'error' => $e->getMessage()
            ]);

            // On error, return serviceable: true (allow order to proceed)
            return response()->json([
                'success' => false,
                'serviceable' => true,
                'message' => 'Unable to verify pincode, but order can proceed'
            ]);
        }
    }

    /**
     * Calculate GST breakup for checkout (AJAX).
     */
    public function calculateGst(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'order_amount' => 'required|numeric|min:0',
            'customer_state' => 'required|string|max:100',
            'shipping_charges' => 'nullable|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 0,
                'message' => $validator->errors()->first(),
            ], 422);
        }

        $gstService = new GstCalculationService();
        $gst = $gstService->calculate(
            (float) $request->input('order_amount'),
            (string) $request->input('customer_state'),
            (float) $request->input('shipping_charges', 0)
        );

        return response()->json([
            'status' => 1,
            'message' => 'GST calculated successfully',
            'data' => $gst,
        ]);
    }

    /**
     * Calculate Shipping Charges
     */
    public function calculateShipping(Request $request)
    {
        $pincode = $request->input('pincode');
        $deliveryMode = $request->input('delivery_mode', 'S');  // S=Surface/Standard, E=Express
        $paymentType = $request->input('payment_type', 'Pre-paid');  // Pre-paid or COD

        // Validate pincode
        if (empty($pincode) || !preg_match('/^[1-9][0-9]{5}$/', $pincode)) {
            return response()->json([
                'success' => false,
                'serviceable' => false,
                'message' => 'Please enter a valid 6-digit pincode'
            ]);
        }

        try {
            $delhiveryService = new \App\Services\DelhiveryService();

            // FIRST: Check if pincode is serviceable
            $pincodeCheck = $delhiveryService->checkPincodeServiceability($pincode);

            \Log::info('Pincode Serviceability Check', [
                'pincode' => $pincode,
                'result' => $pincodeCheck
            ]);

            // If pincode check explicitly returns serviceable: false, return error
            // But if the API call fails (success: false), we'll continue and try to calculate shipping anyway
            if ($pincodeCheck['success'] && isset($pincodeCheck['serviceable']) && $pincodeCheck['serviceable'] === false) {
                return response()->json([
                    'success' => false,
                    'serviceable' => false,
                    'message' => 'Delivery not available for this pincode',
                    'pincode' => $pincode
                ]);
            }

            // If API call failed but didn't explicitly say not serviceable, continue with shipping calculation
            // The shipping calculation API will be the final authority

            // Get cart data to calculate total weight
            $WebsiteUserId = $request->session()->get('website_user_id');
            $WebsiteTempUserId = $request->session()->get('website_unknown_user');

            $cartItems = tbl_cart::leftJoin('tbl_product_sell', 'tbl_cart.product_sell_id', '=', 'tbl_product_sell.product_sell_id')
                ->select('tbl_cart.qty', 'tbl_product_sell.weight')
                ->where(function ($query) use ($WebsiteUserId, $WebsiteTempUserId) {
                    $query
                        ->where('tbl_cart.user_id', $WebsiteUserId)
                        ->orWhere('tbl_cart.usertemp_id', $WebsiteTempUserId);
                })
                ->get();

            // Calculate total weight in grams (product weight stored in kg)
            $totalWeightKg = 0;
            foreach ($cartItems as $item) {
                $itemWeightKg = (float) ($item->weight ?? 0.5);  // Default 0.5 kg if not set
                $totalWeightKg += ($itemWeightKg * $item->qty);
            }

            $totalWeight = (int) round($totalWeightKg * 1000);

            // Minimum weight 100g
            if ($totalWeight < 100) {
                $totalWeight = 100;
            }

            // Get warehouse/origin pincode from settings or use default
            $originPincode = env('WAREHOUSE_PINCODE', '400001');

            // Calculate charges for BOTH Standard and Express delivery
            $standardParams = [
                'mode' => 'S',  // Standard/Surface
                'service_type' => 'Delivery',
                'destination_pincode' => $pincode,
                'origin_pincode' => $originPincode,
                'weight' => $totalWeight,
                'payment_type' => $paymentType,
            ];

            $expressParams = [
                'mode' => 'E',  // Express
                'service_type' => 'Delivery',
                'destination_pincode' => $pincode,
                'origin_pincode' => $originPincode,
                'weight' => $totalWeight,
                'payment_type' => $paymentType,
            ];

            // Get charges for both modes
            $standardResult = $delhiveryService->calculateShippingCharges($standardParams);
            $expressResult = $delhiveryService->calculateShippingCharges($expressParams);

            // Determine which charge to use based on selected delivery mode
            $selectedResult = ($deliveryMode === 'E') ? $expressResult : $standardResult;

            if ($selectedResult['success']) {
                return response()->json([
                    'success' => true,
                    'serviceable' => true,
                    'shipping_charge' => $selectedResult['total_amount'],
                    'standard_charge' => $standardResult['success'] ? $standardResult['total_amount'] : 0,
                    'express_charge' => $expressResult['success'] ? $expressResult['total_amount'] : 80,
                    'freight_charge' => $selectedResult['freight_charge'],
                    'cod_charges' => $selectedResult['cod_charges'] ?? 0,
                    'gst' => $selectedResult['gst'] ?? 0,
                    'currency' => 'INR',
                    'message' => 'Shipping charges calculated successfully',
                    'pincode_info' => [
                        'city' => $pincodeCheck['city'] ?? '',
                        'state' => $pincodeCheck['state'] ?? '',
                        'cod_available' => $pincodeCheck['cod_available'] ?? false,
                    ]
                ]);
            } else {
                // Return default shipping charges on API failure
                return response()->json([
                    'success' => true,
                    'serviceable' => true,
                    'shipping_charge' => ($deliveryMode === 'E') ? 80 : 0,
                    'standard_charge' => 0,
                    'express_charge' => 80,
                    'freight_charge' => ($deliveryMode === 'E') ? 80 : 0,
                    'cod_charges' => 0,
                    'gst' => 0,
                    'currency' => 'INR',
                    'message' => 'Using default shipping charges'
                ]);
            }
        } catch (\Exception $e) {
            \Log::error('Shipping Calculation Error', [
                'pincode' => $pincode,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            // Return default shipping charges on error
            return response()->json([
                'success' => true,
                'serviceable' => true,
                'shipping_charge' => ($deliveryMode === 'E') ? 80 : 0,
                'standard_charge' => 0,
                'express_charge' => 80,
                'freight_charge' => ($deliveryMode === 'E') ? 80 : 0,
                'cod_charges' => 0,
                'gst' => 0,
                'currency' => 'INR',
                'message' => 'Using default shipping charges'
            ]);
        }
    }

    /**
     * Load More Reviews
     */
    public function loadMoreReviews(Request $request)
    {
        $productId = $request->input('product_id');
        $offset = $request->input('offset', 8);

        $reviews = tbl_product_review::with('images')
            ->where('product_id', $productId)
            ->where('status', 1)
            ->orderBy('created_at', 'DESC')
            ->skip($offset)
            ->take(4)
            ->get();

        $html = '';
        foreach ($reviews as $review) {
            $imageHtml = '';
            if ($review->images->count() > 0) {
                $imageHtml = '<div class="rv-img-grid">';
                foreach ($review->images->take(4) as $image) {
                    $imageHtml .= '<div class="rv-img-item">
                        <img src="' . config('app.url') . 'resources/assets/upload/review_images/' . $image->image_path . '" 
                             alt="Review photo"
                             onerror="this.style.display=\'none\'">
                    </div>';
                }
                if ($review->images->count() > 4) {
                    $imageHtml .= '<div class="rv-img-more">+' . ($review->images->count() - 4) . '</div>';
                }
                $imageHtml .= '</div>';
            }

            $starsHtml = '';
            for ($i = 1; $i <= 5; $i++) {
                $starsHtml .= '<i class="fa fa-star' . ($i <= $review->star ? '' : ' empty') . '"></i>';
            }

            $html .= '<div class="pd-review-box review-item" data-review-id="' . $review->review_id . '" onclick="openReviewDetail(' . $review->review_id . ')" style="cursor: pointer;">
                ' . $imageHtml . '
                <div class="rv-body">
                    <div class="rv-stars">' . $starsHtml . '</div>
                    <p class="rv-text">' . \Str::limit($review->description, 120) . '</p>
                    <div class="rv-author-row">
                        <div class="rv-avatar">' . strtoupper(substr($review->name, 0, 1)) . '</div>
                        <div>
                            <div class="rv-author-name">' . $review->name . '</div>
                            <div class="rv-verified"><i class="fa fa-check-circle"></i> Verified</div>
                        </div>
                    </div>
                </div>
            </div>';
        }

        $totalReviews = tbl_product_review::where('product_id', $productId)
            ->where('status', 1)
            ->count();

        $hasMore = ($offset + 4) < $totalReviews;

        return response()->json([
            'status' => 1,
            'html' => $html,
            'hasMore' => $hasMore
        ]);
    }

    /**
     * Get Review Detail
     */
    public function getReviewDetail($reviewId)
    {
        $review = tbl_product_review::with(['images', 'product'])->find($reviewId);

        if (!$review || $review->status != 1) {
            return response()->json([
                'status' => 0,
                'message' => 'Review not found'
            ]);
        }

        $starsHtml = '';
        for ($i = 1; $i <= 5; $i++) {
            $starsHtml .= '<i class="fa fa-star' . ($i <= $review->star ? '' : '-o') . '"></i>';
        }

        // Build HTML with new design
        $html = '<div class="rd-content">';

        // Image Section (if images exist)
        if ($review->images->count() > 0) {
            $firstImage = $review->images->first()->image_path;
            $html .= '<div class="rd-image-section">';
            $html .= '<img src="' . config('app.url') . 'resources/assets/upload/review_images/' . $firstImage . '" 
                          alt="Review Image" 
                          class="rd-main-image" 
                          id="rdMainImage">';

            // Thumbnails
            if ($review->images->count() > 1) {
                $html .= '<div class="rd-thumbnails">';
                foreach ($review->images as $index => $image) {
                    $activeClass = $index === 0 ? 'active' : '';
                    $html .= '<img src="' . config('app.url') . 'resources/assets/upload/review_images/' . $image->image_path . '" 
                                  alt="Thumbnail" 
                                  class="rd-thumbnail ' . $activeClass . '" 
                                  onclick="changeMainImage(this)">';
                }
                $html .= '</div>';
            }
            $html .= '</div>';
        }

        // Details Section
        $html .= '<div class="rd-details-section">';

        // Stars
        $html .= '<div class="rd-stars">' . $starsHtml . '</div>';

        // Title
        $html .= '<h3 class="rd-title">' . htmlspecialchars($review->product->product_nm) . '</h3>';

        // Description
        $html .= '<p class="rd-description">' . nl2br(htmlspecialchars($review->description)) . '</p>';

        // Author Info
        $html .= '<div class="rd-author">';
        $html .= '<div class="rd-author-avatar">' . strtoupper(substr($review->name, 0, 1)) . '</div>';
        $html .= '<div class="rd-author-info">';
        $html .= '<div class="rd-author-name">' . htmlspecialchars($review->name) . '</div>';
        $html .= '<div class="rd-author-verified"><i class="fa fa-check-circle"></i> Verified Purchase</div>';
        $html .= '</div>';
        $html .= '<div class="rd-date">' . date('d M Y', strtotime($review->created_at)) . '</div>';
        $html .= '</div>';

        $html .= '</div>';  // End details section
        $html .= '</div>';  // End content

        return response()->json([
            'status' => 1,
            'html' => $html
        ]);
    }
    
    
     public function forgot_password_send_otp(Request $request)
    {
        $mobile = trim($request->input('mobile'));

        if (empty($mobile) || !preg_match('/^[6-9][0-9]{9}$/', $mobile)) {
            return response()->json(['status' => 0, 'message' => 'Please enter a valid 10-digit mobile number.']);
        }

        $user = tbl_user::where('contact_no', $mobile)->first();

        if (!$user) {
            return response()->json(['status' => 0, 'message' => 'No account found with this mobile number.']);
        }

        $otp = (string) rand(100000, 999999);

        tbl_user::where('user_id', $user->user_id)->update(['otp' => $otp]);

        // Store user_id in session for subsequent steps
        $request->session()->put('fp_user_id', $user->user_id);
        $request->session()->put('fp_otp_verified', false);

        // Send OTP via SMS
        try {
            $fullname = $user->name;
            $contactNo = $user->contact_no;
            $message = urlencode("Hi $fullname, your Belzzo verification code is $otp Team Belzzo Powered by AURIXS GLOBAL LLP.");

                $smsUrl = "https://smsfortius.work/V2/apikey.php?apikey=PC27C6D6NuA1tR8a"
                    . "&senderid=Belzzo"
                    . "&templateid=1707177927260885543"
                    . "&number=" . $contactNo
                    . "&message=" . $message;

                    
            @file_get_contents($smsUrl);
        } catch (\Exception $e) {
            Log::error('Forgot password OTP SMS failed: ' . $e->getMessage());
            return response()->json(['status' => 0, 'message' => 'Failed to send OTP. Please try again.']);
        }

        return response()->json(['status' => 1, 'message' => 'OTP sent to your mobile number.']);
    }

    public function forgot_password_verify_otp(Request $request)
    {
        $otp    = trim($request->input('otp'));
        $userId = $request->session()->get('fp_user_id');

        if (!$userId) {
            return response()->json(['status' => 0, 'message' => 'Session expired. Please start again.']);
        }

        if (empty($otp) || strlen($otp) !== 6) {
            return response()->json(['status' => 0, 'message' => 'Please enter a valid 6-digit OTP.']);
        }

        $user = tbl_user::where('user_id', $userId)->first();

        if (!$user) {
            return response()->json(['status' => 0, 'message' => 'User not found.']);
        }

        if ($user->otp != $otp) {
            return response()->json(['status' => 0, 'message' => 'Invalid OTP. Please try again.']);
        }

        $request->session()->put('fp_otp_verified', true);

        return response()->json(['status' => 1, 'message' => 'OTP verified successfully.']);
    }

    public function forgot_password_reset(Request $request)
    {
        $userId      = $request->session()->get('fp_user_id');
        $otpVerified = $request->session()->get('fp_otp_verified', false);

        if (!$userId || !$otpVerified) {
            return response()->json(['status' => 0, 'message' => 'Unauthorized request. Please start again.']);
        }

        $password        = $request->input('password');
        $confirmPassword = $request->input('confirm_password');

        if (empty($password) || strlen($password) < 6) {
            return response()->json(['status' => 0, 'message' => 'Password must be at least 6 characters.']);
        }

        if ($password !== $confirmPassword) {
            return response()->json(['status' => 0, 'message' => 'Passwords do not match.']);
        }

        tbl_user::where('user_id', $userId)->update([
            'password' => Hash::make($password),
            'otp'      => null,
        ]);

        // Clear forgot-password session keys
        $request->session()->forget(['fp_user_id', 'fp_otp_verified']);

        return response()->json(['status' => 1, 'message' => 'Password reset successfully.']);
    }
}
