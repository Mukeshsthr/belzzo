<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\tbl_user;
use App\Models\tbl_product;
use App\Models\tbl_product_sell;
use App\Models\tbl_color;
use App\Models\tbl_size;
use App\Models\tbl_cart;
use App\Models\tbl_wishlist;
use App\Models\tbl_product_review;
use App\Models\tbl_coupon_code;
use App\Models\tbl_shipping_billing_address;
use App\Models\tbl_order;
use App\Models\tbl_order_details;
use App\Models\tbl_page_seo;
use App\Models\tbl_banner;
use App\Models\tbl_about_us;
use App\Models\tbl_category;
use App\Models\tbl_testimonial;
use App\Models\tbl_hero_banner;
use App\Models\tbl_features;
use App\Models\tbl_shop_videos;
use App\Models\tbl_blog;
use App\Models\tbl_impact;


use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class WebsiteController extends Controller
{

    public function CheckShoesExits(Request $request) {}

    public function index(Request $request)
    {
        $unknown_user = $request->session()->get('website_unknown_user');
        if ($unknown_user == null) {
            $this->VerifyUnknownUser($request);
        }

        $PageSeo = tbl_page_seo::where('page_nm', 'Home-Page')->first();

        $BannerData = tbl_banner::get();

        $CategoryData = tbl_category::orderBy('seq_no', 'ASC')->get();

        $subQuery = DB::table('tbl_product_sell')
            ->select(DB::raw('MIN(product_sell_id) as latest_id'))
            ->where('status', 1)
            ->whereColumn('remain_qty', '>', 'reserve_qty')
            ->groupBy('product_id');

        // Main query with product details — all live products with available stock
        $ProductData = DB::table('tbl_product_sell as a')
            ->joinSub($subQuery, 'latest', function ($join) {
                $join->on('a.product_sell_id', '=', 'latest.latest_id');
            })
            ->join('tbl_product as b', 'a.product_id', '=', 'b.product_id')
            ->leftJoin('tbl_category as c', 'b.category_id', '=', 'c.category_id')
            ->select(
                'a.product_sell_id',
                'a.product_id',
                'b.category_id',
                'c.category_nm',
                'b.product_nm',
                'b.product_thumbnail_img',
                'a.sell_price',
                'a.offer_price',
                'b.slug',
                'b.discount',
                'b.product_live_area'
            )
            ->where('a.status', 1)
            ->where('b.status', 1)
            ->whereColumn('a.remain_qty', '>', 'a.reserve_qty')
            ->whereNull('b.deleted_at')
            ->orderBy('b.created_at', 'DESC')
            ->get();


        $ProductFilterData = DB::table('tbl_product_sell as a')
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
                'a.offer_price',
                'b.slug',
                'b.discount',
                'b.product_live_area'
            )
            ->where('a.status', 1)
            ->whereColumn('a.remain_qty', '>', 'a.reserve_qty')
            ->get();

        $testimonialData = tbl_testimonial::get();
        
        // Fetch Hero Banner data
        $heroBanner = tbl_hero_banner::first();
        
        // Fetch active Features ordered by display_order
        $features = tbl_features::where('status', 1)
            ->orderBy('display_order', 'ASC')
            ->get();
        
        // Fetch Newest Drops products (product_live_area = 5) - Show 4 products
        $newestDropsProducts = DB::table('tbl_product_sell as a')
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
                'a.offer_price',
                'b.slug',
                'b.discount',
                'b.product_live_area'
            )
            ->where('a.status', 1)
            ->whereColumn('a.remain_qty', '>', 'a.reserve_qty')
            ->where(function ($query) {
                $query->where('b.product_live_area', '5')
                      ->orWhere('b.product_live_area', 'LIKE', '5,%')
                      ->orWhere('b.product_live_area', 'LIKE', '%,5,%')
                      ->orWhere('b.product_live_area', 'LIKE', '%,5');
            })
            ->orderBy('a.created_at', 'DESC')
            ->limit(4)
            ->get();
        
        // Fetch Signature Additions products (product_live_area = 6) - Show 3 products
        $signatureAdditionsProducts = DB::table('tbl_product_sell as a')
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
                'a.offer_price',
                'b.slug',
                'b.discount',
                'b.product_live_area'
            )
            ->where('a.status', 1)
            ->whereColumn('a.remain_qty', '>', 'a.reserve_qty')
            ->where(function ($query) {
                $query->where('b.product_live_area', '6')
                      ->orWhere('b.product_live_area', 'LIKE', '6,%')
                      ->orWhere('b.product_live_area', 'LIKE', '%,6,%')
                      ->orWhere('b.product_live_area', 'LIKE', '%,6');
            })
            ->orderBy('a.created_at', 'DESC')
            ->limit(3)
            ->get();
        
        // Fetch active shop videos ordered by display_order
        $shopVideos = tbl_shop_videos::where('status', 1)
            ->orderBy('display_order', 'ASC')
            ->get();
        
        return view('index', Compact('PageSeo', 'BannerData', 'CategoryData', 'ProductData', 'ProductFilterData','testimonialData', 'heroBanner', 'features', 'newestDropsProducts', 'signatureAdditionsProducts', 'shopVideos'));
    }

    public function login(Request $request)
    {
        $PageSeo = tbl_page_seo::where('page_nm', 'Login-Page')->first();
        return view('login', compact('PageSeo'));
    }

    public function registration(Request $request)
    {
        $PageSeo = tbl_page_seo::where('page_nm', 'Register-Page')->first();
        return view('registration', compact('PageSeo'));
    }

    public function about_us(Request $request)
    {
        $unknown_user = $request->session()->get('website_unknown_user');
        if ($unknown_user == null) {
            $this->VerifyUnknownUser($request);
        }

        $PageSeo = tbl_page_seo::where('page_nm', 'About-Page')->first();
        $AboutUs = tbl_about_us::first();

        return view('about-us', compact('PageSeo', 'AboutUs'));
    }

    public function blog(Request $request)
    {
        $unknown_user = $request->session()->get('website_unknown_user');
        if ($unknown_user == null) {
            $this->VerifyUnknownUser($request);
        }
        $PageSeo = tbl_page_seo::where('page_nm', 'Blog-Page')->first();
        $blogs = tbl_blog::where('status', 1)->orderBy('created_at', 'DESC')->paginate(6);
        $recentBlogs = tbl_blog::where('status', 1)->orderBy('created_at', 'DESC')->take(5)->get();
        return view('blog', compact('PageSeo', 'blogs', 'recentBlogs'));
    }

    public function blog_view(Request $request, $id)
    {
        $unknown_user = $request->session()->get('website_unknown_user');
        if ($unknown_user == null) {
            $this->VerifyUnknownUser($request);
        }
        $PageSeo = tbl_page_seo::where('page_nm', 'Blog-Page')->first();
        $blog = tbl_blog::where('id', $id)->where('status', 1)->firstOrFail();
        $recentBlogs = tbl_blog::where('status', 1)->where('id', '!=', $id)->orderBy('created_at', 'DESC')->take(3)->get();
        $relatedBlogs = tbl_blog::where('status', 1)->where('id', '!=', $id)->orderBy('created_at', 'DESC')->take(2)->get();
        return view('blog-view', compact('PageSeo', 'blog', 'recentBlogs', 'relatedBlogs'));
    }

    public function impact(Request $request)
    {
        $unknown_user = $request->session()->get('website_unknown_user');
        if ($unknown_user == null) {
            $this->VerifyUnknownUser($request);
        }
        $PageSeo = tbl_page_seo::where('page_nm', 'Impact-Page')->first();
        $impacts = tbl_impact::where('status', 1)->orderBy('created_at', 'DESC')->paginate(6);
        $recentImpacts = tbl_impact::where('status', 1)->orderBy('created_at', 'DESC')->take(5)->get();
        return view('impact', compact('PageSeo', 'impacts', 'recentImpacts'));
    }

    public function impact_view(Request $request, $id)
    {
        $unknown_user = $request->session()->get('website_unknown_user');
        if ($unknown_user == null) {
            $this->VerifyUnknownUser($request);
        }
        $PageSeo = tbl_page_seo::where('page_nm', 'Impact-Page')->first();
        $impact = tbl_impact::where('id', $id)->where('status', 1)->firstOrFail();
        $recentImpacts = tbl_impact::where('status', 1)->where('id', '!=', $id)->orderBy('created_at', 'DESC')->take(3)->get();
        $relatedImpacts = tbl_impact::where('status', 1)->where('id', '!=', $id)->orderBy('created_at', 'DESC')->take(2)->get();
        return view('impact-view', compact('PageSeo', 'impact', 'recentImpacts', 'relatedImpacts'));
    }

    public function contact_us(Request $request)
    {
        $unknown_user = $request->session()->get('website_unknown_user');
        if ($unknown_user == null) {
            $this->VerifyUnknownUser($request);
        }

        $PageSeo = tbl_page_seo::where('page_nm', 'Contact-Page')->first();
        return view('contact', compact('PageSeo'));
    }

    public function shop(Request $request)
    {
        $unknown_user = $request->session()->get('website_unknown_user');
        if ($unknown_user == null) {
            $this->VerifyUnknownUser($request);
        }

        // Redirect legacy ?gender= URLs to ?group= so both use the same category-based filter
        $legacyGender = $request->input('gender');
        if (!empty($legacyGender) && empty($request->input('group'))) {
            $params = $request->except('gender');
            $params['group'] = $legacyGender;
            return redirect(url('shop') . '?' . http_build_query($params));
        }

        // Filters
        $search = $request->input('search');
        $color = $request->input('color');
        $size = $request->input('size');
        $subCategory = $request->input('sub_category');
        $tags = $request->input('tags');
        $gender = null; // gender filter now handled via group (category-based)
        $priceMin = $request->input('price_min');
        $priceMax = $request->input('price_max');

        $limit = $request->input('limit', 16);
        $page = $request->input('page', 1);
        $offset = ($page - 1) * $limit;

        // If a header 'group' is provided (boys/girls/unisex/accessories),
        // compute category IDs using the same logic as the header mega menu
        // so the shop page will display the same grouped items.
        $categoryIds = [];
        $group = $request->input('group');
        if (!empty($group)) {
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
            }
        }

        // Subquery: Get the latest product_sell_id per product_id where remain_qty > reserve_qty
        $subQuery = DB::table('tbl_product_sell')
            ->select(DB::raw('MIN(product_sell_id) as latest_id'))
            ->where('status', 1)
            ->whereColumn('remain_qty', '>', 'reserve_qty')
            ->orderBy('product_sell_id', 'asc')
            ->groupBy('product_id');

        // Main query: Join with product table
        $query = DB::table('tbl_product_sell as a')
            ->joinSub($subQuery, 'latest', function ($join) {
                $join->on('a.product_sell_id', '=', 'latest.latest_id');
            })
            ->join('tbl_product as b', 'a.product_id', '=', 'b.product_id')
            ->leftJoin('tbl_sub_category as sc', 'b.sub_category_id', '=', 'sc.sub_category_id')
            ->select(
                'a.product_sell_id',
                'a.product_id',
                'b.product_nm',
                'b.product_thumbnail_img',
                'a.sell_price',
                'b.slug',
                'b.sub_category_id',
                'sc.sub_category_nm',
                DB::raw("(SELECT pi.image_nm FROM tbl_product_img pi WHERE pi.product_id = a.product_id AND pi.status = 1 AND pi.deleted_at IS NULL ORDER BY pi.img_id ASC LIMIT 1 OFFSET 1) as secondary_image")
            )
            ->where('a.status', 1)
            ->where('b.status', 1)
            ->whereNull('b.deleted_at')
            ->whereColumn('a.remain_qty', '>', 'a.reserve_qty');

        // If header group categories were computed, restrict to those categories
        if (!empty($categoryIds)) {
            $query->whereIn('b.category_id', $categoryIds);
        }

        // Optional Filters
        if (!empty($search)) {
            $query->where('b.product_nm', 'like', '%' . $search . '%');
        }

        if (!empty($color)) {
            $query->where('a.color_id', function ($q) use ($color) {
                $q->select('color_id')->from('tbl_color')->where('color_cd', $color)->limit(1);
            });
        }

        if (!empty($size)) {
            $query->where('a.size_id', $size);
        }

        if (!empty($subCategory)) {
            $query->where('b.sub_category_id', $subCategory);
        }

        if (!empty($tags) && is_array($tags)) {
            foreach ($tags as $tag) {
                $query->where('b.product_tag', 'like', '%' . $tag . '%');
            }
        }

        // Price filter — only apply when actually submitted (not default 0–10000)
        $hasPriceMin = is_numeric($priceMin) && (float)$priceMin > 0;
        $hasPriceMax = is_numeric($priceMax) && (float)$priceMax > 0;

        if ($hasPriceMin && $hasPriceMax) {
            $query->whereBetween('a.sell_price', [(float)$priceMin, (float)$priceMax]);
        } elseif ($hasPriceMin) {
            $query->where('a.sell_price', '>=', (float)$priceMin);
        } elseif ($hasPriceMax) {
            $query->where('a.sell_price', '<=', (float)$priceMax);
        }

        $total = $query->count();
        $products = $query->offset($offset)->limit($limit)->get();


        // Filter dropdown data
        $ColorShoes = DB::select("SELECT a.color_id, b.color_cd, b.color_nm FROM tbl_product_sell a INNER JOIN tbl_color b ON a.color_id = b.color_id WHERE a.status = 1 GROUP BY a.color_id, b.color_cd, b.color_nm");
        $SizeShoes = DB::select("SELECT a.size_id, b.size FROM tbl_product_sell a INNER JOIN tbl_size b ON a.size_id = b.size_id WHERE a.status = 1 GROUP BY a.size_id, b.size");
        $SubCategoryShoes = DB::table('tbl_product as p')
            ->join('tbl_sub_category as sc', 'p.sub_category_id', '=', 'sc.sub_category_id')
            ->where('p.status', 1)
            ->whereNull('p.deleted_at')
            ->select('sc.sub_category_id', 'sc.sub_category_nm', DB::raw('COUNT(p.product_id) as product_count'))
            ->groupBy('sc.sub_category_id', 'sc.sub_category_nm')
            ->orderBy('sc.sub_category_nm')
            ->get();
        $categoryList = DB::select("SELECT b.category_nm, COUNT(*) AS ProductAvl FROM tbl_product a INNER JOIN tbl_category b ON a.category_id = b.category_id WHERE a.status='1' GROUP BY b.category_nm");
        $tagList = DB::select("SELECT product_tag FROM tbl_product WHERE status = 1");

        $PageSeo = tbl_page_seo::where('page_nm', 'Shop-Page')->first();

        // Pass active group if provided (e.g., ?group=boys)
        $active_group = $request->input('group', null);

        return view('shop', compact(
            'ColorShoes',
            'SizeShoes',
            'SubCategoryShoes',
            'categoryList',
            'tagList',
            'products',
            'limit',
            'page',
            'total',
            'PageSeo',
            'active_group'
        ));
    }

    public function wishlist(Request $request)
    {
        $unknown_user = $request->session()->get('website_unknown_user');
        if ($unknown_user == null) {
            $this->VerifyUnknownUser($request);
        }

        $WebsiteTempUserId = $request->session()->get('website_unknown_user');
        $WebsiteUserId = $request->session()->get('website_user_id');

        // Fetch wishlist items and include accessory fields so accessory wishlist
        // entries render correctly on the wishlist page.
        $WishlistData = tbl_wishlist::select(
            'tbl_wishlist.wishlist_id',
            'tbl_wishlist.product_id',
            'tbl_wishlist.accessory_id',
            DB::raw('MAX(tbl_wishlist.usertemp_id) as usertemp_id'),
            DB::raw('MAX(tbl_wishlist.user_id) as user_id'),
            'tbl_product.product_nm as product_nm',
            'tbl_product.product_thumbnail_img as product_thumbnail_img',
            'tbl_product.status as product_status',
            'tbl_product.slug as product_slug',
            DB::raw('MIN(tbl_product_sell.sell_price) as prod_sell_price'),
            DB::raw('MIN(tbl_product_sell.offer_price) as prod_offer_price'),
            DB::raw('MIN(tbl_product_sell.product_sell_id) as product_sell_id'),
            'tbl_accessory.accessory_nm as accessory_nm',
            'tbl_accessory.accessory_img as accessory_img',
            'tbl_accessory.status as accessory_status',
            'tbl_accessory.slug as accessory_slug',
            'tbl_accessory.price as accessory_price',
            'tbl_accessory.offer_price as accessory_offer_price'
        )
            ->leftJoin('tbl_product', 'tbl_product.product_id', '=', 'tbl_wishlist.product_id')
            ->leftJoin('tbl_product_sell', function ($join) {
                $join->on('tbl_product_sell.product_id', '=', 'tbl_wishlist.product_id')
                    ->where('tbl_product_sell.status', 1);
            })
            ->leftJoin('tbl_accessory', 'tbl_accessory.accessory_id', '=', 'tbl_wishlist.accessory_id')
            ->where(function ($query) use ($WebsiteTempUserId, $WebsiteUserId) {
                $query->where('tbl_wishlist.usertemp_id', $WebsiteTempUserId)
                    ->orWhere('tbl_wishlist.user_id', $WebsiteUserId);
            })
            ->groupBy(
                'tbl_wishlist.wishlist_id',
                'tbl_wishlist.product_id',
                'tbl_wishlist.accessory_id',
                'tbl_product.slug',
                'tbl_product.product_nm',
                'tbl_product.product_thumbnail_img',
                'tbl_product.status',
                'tbl_accessory.accessory_nm',
                'tbl_accessory.accessory_img',
                'tbl_accessory.status',
                'tbl_accessory.slug',
                'tbl_accessory.price',
                'tbl_accessory.offer_price'
            )
            ->get()->unique(function ($item) {
                return ($item->product_id ?? '') . '_' . ($item->product_sell_id ?? '') . '_' . ($item->accessory_id ?? '');
            })
            ->values();

        // Normalize fields so view can treat product and accessory entries the same
        $WishlistData = $WishlistData->map(function ($item) {
            if (!empty($item->accessory_id)) {
                $item->is_accessory = 1;
                $item->display_nm = $item->accessory_nm;
                $item->display_thumbnail_img = $item->accessory_img;
                $item->display_slug = $item->accessory_slug;
                $item->status = $item->accessory_status;
                $item->sell_price = $item->accessory_price;
                $item->offer_price = $item->accessory_offer_price;
            } else {
                $item->is_accessory = 0;
                $item->display_nm = $item->product_nm;
                $item->display_thumbnail_img = $item->product_thumbnail_img;
                $item->display_slug = $item->product_slug;
                $item->status = $item->product_status;
                $item->sell_price = $item->prod_sell_price;
                $item->offer_price = $item->prod_offer_price;
            }
            return $item;
        })->values();

        $PageSeo = tbl_page_seo::where('page_nm', 'WishList-Page')->first();

        return view('wishlist', compact('WishlistData', 'PageSeo'));
    }

    public function cart(Request $request)
    {
        $unknown_user = $request->session()->get('website_unknown_user');
        if ($unknown_user == null) {
            $this->VerifyUnknownUser($request);
        }

        $WebsiteTempUserId = $request->session()->get('website_unknown_user');
        $WebsiteUserId = $request->session()->get('website_user_id');
        $CartData = DB::table('tbl_cart')
            ->leftJoin('tbl_product', 'tbl_cart.product_id', '=', 'tbl_product.product_id')
            ->leftJoin('tbl_product_sell', 'tbl_cart.product_sell_id', '=', 'tbl_product_sell.product_sell_id')
            ->leftJoin('tbl_product_img', function ($join) {
                $join->on('tbl_product_img.product_id', '=', 'tbl_product.product_id')
                    ->on('tbl_product_img.color_id', '=', 'tbl_product_sell.color_id')
                    ->where('tbl_product_img.status', '=', 1)->whereNull('tbl_product_img.deleted_at');
            })
            ->leftJoin('tbl_color', 'tbl_product_sell.color_id', '=', 'tbl_color.color_id')
            ->leftJoin('tbl_size', 'tbl_product_sell.size_id', '=', 'tbl_size.size_id')
            ->select(
                'tbl_cart.cart_id',
                'tbl_cart.usertemp_id',
                'tbl_cart.user_id',
                'tbl_cart.product_id',
                'tbl_cart.product_sell_id',
                'tbl_cart.qty',
                'tbl_product.product_nm',
                'tbl_product.slug',
                'tbl_product_sell.offer_price',
                'tbl_product_sell.sell_price',
                'tbl_product_sell.product_id as sell_product_id',
                'tbl_product_sell.color_id',
                'tbl_product_sell.size_id',
                'tbl_product_sell.total_qty',
                'tbl_product_sell.reserve_qty',
                'tbl_product_sell.sell_qty',
                'tbl_product_img.image_nm',
                'tbl_color.color_nm',
                'tbl_size.size'
            )
            // <td class="product-item-name"><a href="{{ url('product-details/' . $val->slug) }}">{{ $row->product_nm }}</a> <br><small
            //                                             class="mb-1">Size - {{ $row->size }}</small><br><small>Color -
            //                                             {{ $row->color_nm }}</small></td>
            ->where(function ($query) use ($WebsiteUserId, $WebsiteTempUserId) {
                $query->where('tbl_cart.user_id', $WebsiteUserId)
                    ->orWhere('tbl_cart.usertemp_id', $WebsiteTempUserId);
            })
            ->groupBy(
                'tbl_cart.cart_id',
                'tbl_cart.usertemp_id',
                'tbl_cart.user_id',
                'tbl_cart.product_id',
                'tbl_product.slug',
                'tbl_cart.product_sell_id',
                'tbl_cart.qty',
                'tbl_product.product_nm',
                'tbl_product_sell.offer_price',
                'tbl_product_sell.sell_price',
                'tbl_product_sell.product_id',
                'tbl_product_sell.color_id',
                'tbl_product_sell.size_id',
                'tbl_product_sell.total_qty',
                'tbl_product_sell.reserve_qty',
                'tbl_product_sell.sell_qty',
                'tbl_product_img.image_nm',
                'tbl_color.color_nm',
                'tbl_size.size'
            )
            ->get()->unique(function ($item) {
                return $item->product_id . '_' . $item->product_sell_id;
            })
            ->values(); // reset index

        $totalAmt = 0;

        foreach ($CartData as $row) {
            $totalAmt += $row->qty * $row->sell_price;
        }
        $today = date('Y-m-d');
        $CouponCodeData = tbl_coupon_code::whereDate('valid_from', '<=', $today)
            ->whereDate('valid_till', '>=', $today)
            ->get();

        $user_id = $request->session()->get('website_user_id');

        $PageSeo = tbl_page_seo::where('page_nm', 'Cart-Page')->first();
        return view('cart', compact('CartData', 'totalAmt', 'user_id', 'CouponCodeData', 'WebsiteUserId', 'PageSeo'));
    }

    public function checkout(Request $request, $coupon_code, $user_id)
    {
        //$coupon_code = base64_decode($coupon_code);
        //$user_id = base64_decode($user_id);

        $coupon_code =  base64_decode($coupon_code . str_repeat('=', (4 - strlen($coupon_code) % 4) % 4));
        $user_id =  base64_decode($user_id . str_repeat('=', (4 - strlen($user_id) % 4) % 4));
		
        $unknown_user = $request->session()->get('website_unknown_user');
        if ($unknown_user == null) {
            $this->VerifyUnknownUser($request);
        }

        $WebsiteTempUserId = $request->session()->get('website_unknown_user');
        $WebsiteUserId = $request->session()->get('website_user_id');

        if ($WebsiteUserId) {
            $CartData = DB::table('tbl_cart')
                ->leftJoin('tbl_product', 'tbl_cart.product_id', '=', 'tbl_product.product_id')
                ->leftJoin('tbl_product_sell', 'tbl_cart.product_sell_id', '=', 'tbl_product_sell.product_sell_id')
                ->leftJoin('tbl_product_img', function ($join) {
                    $join->on('tbl_product_img.product_id', '=', 'tbl_product.product_id')
                        ->on('tbl_product_img.color_id', '=', 'tbl_product_sell.color_id')
                        ->where('tbl_product_img.status', '=', 1)->whereNull('tbl_product_img.deleted_at');
                })
                ->leftJoin('tbl_color', 'tbl_product_sell.color_id', '=', 'tbl_color.color_id')
                ->leftJoin('tbl_size', 'tbl_product_sell.size_id', '=', 'tbl_size.size_id')
                ->leftJoin('tbl_accessory', 'tbl_cart.accessory_id', '=', 'tbl_accessory.accessory_id')
                ->select(
                    'tbl_cart.cart_id',
                    'tbl_cart.usertemp_id',
                    'tbl_cart.user_id',
                    'tbl_cart.product_id',
                    'tbl_cart.product_sell_id',
                    'tbl_cart.accessory_id',
                    'tbl_cart.qty',
                    'tbl_product.product_nm',
                    'tbl_product_sell.offer_price',
                    'tbl_product_sell.sell_price',
                    'tbl_product_sell.product_id as sell_product_id',
                    'tbl_product_sell.color_id',
                    'tbl_product_sell.size_id',
                    'tbl_product_sell.total_qty',
                    'tbl_product_sell.reserve_qty',
                    'tbl_product_sell.sell_qty',
                    'tbl_product_img.image_nm',
                    'tbl_color.color_nm',
                    'tbl_size.size',
                    // accessory columns
                    'tbl_accessory.accessory_nm',
                    'tbl_accessory.accessory_img',
                    'tbl_accessory.price as acc_price',
                    'tbl_accessory.offer_price as acc_offer_price'
                )
                ->where(function ($query) use ($WebsiteUserId, $WebsiteTempUserId) {
                    $query->where('tbl_cart.user_id', $WebsiteUserId)
                        ->orWhere('tbl_cart.usertemp_id', $WebsiteTempUserId);
                })
                ->groupBy(
                    'tbl_cart.cart_id',
                    'tbl_cart.usertemp_id',
                    'tbl_cart.user_id',
                    'tbl_cart.product_id',
                    'tbl_cart.product_sell_id',
                    'tbl_cart.accessory_id',
                    'tbl_cart.qty',
                    'tbl_product.product_nm',
                    'tbl_product_sell.offer_price',
                    'tbl_product_sell.sell_price',
                    'tbl_product_sell.product_id',
                    'tbl_product_sell.color_id',
                    'tbl_product_sell.size_id',
                    'tbl_product_sell.total_qty',
                    'tbl_product_sell.reserve_qty',
                    'tbl_product_sell.sell_qty',
                    'tbl_product_img.image_nm',
                    'tbl_color.color_nm',
                    'tbl_size.size',
                    'tbl_accessory.accessory_nm',
                    'tbl_accessory.accessory_img',
                    'tbl_accessory.price',
                    'tbl_accessory.offer_price'
                )
                ->whereNull('tbl_product_img.deleted_at')
                ->get()->unique(function ($item) {
                    return $item->product_id . '_' . $item->product_sell_id . '_' . $item->accessory_id;
                })
                ->values(); // reset index

            $totalAmt = 0;

            foreach ($CartData as $row) {
                if (!empty($row->accessory_id)) {
                    // Accessory: use offer_price if set and lower, else regular price
                    $effectivePrice = ($row->acc_offer_price > 0 && $row->acc_offer_price < $row->acc_price)
                        ? $row->acc_offer_price
                        : $row->acc_price;
                    $totalAmt += $row->qty * $effectivePrice;
                } else {
                    $totalAmt += $row->qty * $row->sell_price;
                }
            }


            $PayTotalAmt = 0;
            $discountAmt = 0;

            // If no coupon id in URL, check session (persisted when user applied from mini-cart)
            if ($coupon_code == 0 && $request->session()->has('applied_coupon')) {
                $sessionCoupon = $request->session()->get('applied_coupon');
                if (!empty($sessionCoupon['coupon_code_id'])) {
                    $coupon_code = $sessionCoupon['coupon_code_id'];
                }
            }

            if ($coupon_code != 0) {
                $CheckCoupon =  tbl_coupon_code::where('code_id', $coupon_code)->first();

                $isFreeShipping = false;

                $discountTypeNormalized = strtolower(trim($CheckCoupon->discount_type));
                if ($discountTypeNormalized === 'percentage') {
                    $discountAmt = ($totalAmt * $CheckCoupon->discount) / 100;
                } elseif ($discountTypeNormalized === 'flat') {
                    $discountAmt = $CheckCoupon->discount;
                } elseif ($discountTypeNormalized === 'free shipping' || $discountTypeNormalized === 'free_shipping') {
                    // Free shipping coupon — no subtotal discount, shipping will be waived
                    $discountAmt = 0;
                    $isFreeShipping = true;
                } else {
                    // Unknown discount type — treat as no discount instead of failing
                    $discountAmt = 0;
                }

                $PayTotalAmt = $totalAmt - $discountAmt;

                // If coupon was provided via URL, persist it in session so the checkout UI
                // (and subsequent Place-Order) can read `is_free_shipping` and coupon details.
                $request->session()->put('applied_coupon', [
                    'coupon_code'       => strtoupper($CheckCoupon->coupon_code ?? ''),
                    'coupon_code_id'    => $CheckCoupon->code_id ?? 0,
                    'discount_type'     => $CheckCoupon->discount_type ?? '',
                    'discount_amount'   => round($discountAmt, 2),
                    'is_free_shipping'  => $isFreeShipping,
                    'payable_amount'    => round($PayTotalAmt, 2),
                    'user_id'           => $WebsiteUserId ?? 0,
                    'applied_at'        => now()->toDateTimeString(),
                ]);
            } else {
                $PayTotalAmt = $totalAmt;
            }

            $ShippingAddressData = tbl_shipping_billing_address::where('user_id', $WebsiteUserId)->where('address_type', 'SA')->get();
            $BillingAddressData = tbl_shipping_billing_address::where('user_id', $WebsiteUserId)->where('address_type', 'BA')->get();

            $PageSeo = tbl_page_seo::where('page_nm', 'Check-Out-Page')->first();
            $applied_coupon = $request->session()->get('applied_coupon', null);
            $applied_coupon_code = $applied_coupon['coupon_code'] ?? null;
            return view('checkout', compact('CartData', 'totalAmt', 'discountAmt', 'PayTotalAmt', 'coupon_code', 'ShippingAddressData', 'BillingAddressData', 'PageSeo', 'applied_coupon_code'));
        } else {
            $PageSeo = tbl_page_seo::where('page_nm', 'Login-Page')->first();
            return view('login', compact('PageSeo'));
        }
    }

    public function forget_password(Request $request)
    {
        $unknown_user = $request->session()->get('website_unknown_user');
        if ($unknown_user == null) {
            $this->VerifyUnknownUser($request);
        }
        return view('forget-password');
    }


    public function otp_verify(Request $request, $user_id, $current_login)
    {
        $unknown_user = $request->session()->get('website_unknown_user');
        if ($unknown_user == null) {
            $this->VerifyUnknownUser($request);
        }

        $user_id = base64_decode($user_id);
        $current_login = base64_decode($current_login);

        $users = tbl_user::where('user_id', $user_id)->first();

        if ($users->current_login == $current_login) {
            $otp = $users->otp;
            return view('otp-verify', compact('otp', 'user_id'));
        } else {
            return view('not-found');
        }
    }

    public function not_found(Request $request)
    {
        $unknown_user = $request->session()->get('website_unknown_user');
        if ($unknown_user == null) {
            $this->VerifyUnknownUser($request);
        }
        return view('not-found');
    }

    public function product_details(Request $request, $product_nm)
    {
        $unknown_user = $request->session()->get('website_unknown_user');
        $WebsiteUserId = $request->session()->get('website_user_id');
        if ($unknown_user == null) {
            $this->VerifyUnknownUser($request);
        }

        $ProductData = DB::table('tbl_product as p')
            ->join('tbl_category as c', 'p.category_id', '=', 'c.category_id')
            ->where('p.slug', $product_nm)
            ->select(
                'p.*',
                'c.category_nm',
            )->first();


        $ProductId = $ProductData->product_id;

                // Check if product is already in user's wishlist
                $isInWishlist = false;
                $WebsiteTempUserId = $request->session()->get('website_unknown_user');
                if ($WebsiteUserId || $WebsiteTempUserId) {
                    $wishlistItem = DB::table('tbl_wishlist')
                        ->where('product_id', $ProductId)
                        ->where(function($q) use ($WebsiteUserId, $WebsiteTempUserId) {
                            $q->where('user_id', $WebsiteUserId)
                              ->orWhere('usertemp_id', $WebsiteTempUserId);
                        })
                        ->first();
                    $isInWishlist = $wishlistItem ? true : false;
                }

        $ProductInfo = DB::table('tbl_product_sell as a')
            ->leftJoin('tbl_color as b', 'a.color_id', '=', 'b.color_id')
            ->leftJoin('tbl_size as c', 'a.size_id', '=', 'c.size_id')
            ->leftJoin('tbl_product_img as i', function ($join) {
                $join->on('a.product_id', '=', 'i.product_id')
                    ->on('a.color_id', '=', 'i.color_id')
                    ->where('i.status', 1)->whereNull('i.deleted_at');
            })
            ->where('a.status', 1)
            ->where('a.product_id', $ProductId)
            ->whereNull('i.deleted_at')
            ->whereColumn('a.remain_qty', '>', 'a.reserve_qty')
            ->select(
                'a.*',
                'b.color_cd',
                'b.color_nm',
                'c.size',
                'i.image_nm',
                'i.img_id'
            )
            ->orderBy('a.color_id')
            ->orderBy('a.size_id')
            ->orderBy('i.img_id')
            ->get();

        $ProductReviewData = tbl_product_review::with('images')
            ->where('product_id', $ProductId)
            ->where('status', 1) // Only approved reviews
            ->orderBy('created_at', 'DESC')
            ->get();

        $reviewCount = tbl_product_review::where('product_id', $ProductId)
            ->where('status', 1)
            ->count('review_id');

        // Calculate average rating
        $avgRating = tbl_product_review::where('product_id', $ProductId)
            ->where('status', 1)
            ->avg('star');
        $avgRating = $avgRating ? round($avgRating, 1) : 0;

        // Get rating distribution
        $ratingDistribution = [];
        for ($i = 5; $i >= 1; $i--) {
            $count = tbl_product_review::where('product_id', $ProductId)
                ->where('status', 1)
                ->where('star', $i)
                ->count();
            $ratingDistribution[$i] = $count;
        }


        $FindOrder = tbl_order::where('user_id', $WebsiteUserId)
            ->where('order_status', 1)       // Only completed orders
            ->where('order_activity', 6)     // Delivery completed
            ->get();

        $canGiveReview = 0;
        $ReviewpendingOrderId = null;

        foreach ($FindOrder as $order) {
            // Get order_detail_id values like "1,2,3"
            $orderDetailIds = explode(',', $order->order_dt_id);

            foreach ($orderDetailIds as $orderDetailId) {
                $orderDetails = tbl_order_details::where('order_detail_id', $orderDetailId)->get();

                foreach ($orderDetails as $detail) {
                    if ((int)$detail->product_id === (int)$ProductId) {
                        // Check if review already exists
                        $existingReview = tbl_product_review::where('order_id', $order->order_id)
                            ->where('product_id', $detail->product_id)
                            ->first();

                        if (!$existingReview) {
                            $canGiveReview = 1;
                            $ReviewpendingOrderId = $order->order_id;
                            break 2; // Exit both loops
                        }
                    }
                }
            }
        }


        if ($ProductData->status == 1) {
            $ProductAccordionItems = DB::table('tbl_product_accordion')
                ->where('product_id', $ProductId)
                ->orderBy('sort_order')
                ->get(['title', 'description']);

            return view('product-details', compact('ProductData', 'ProductInfo', 'ProductReviewData', 'reviewCount', 'avgRating', 'ratingDistribution', 'canGiveReview', 'ReviewpendingOrderId', 'ProductAccordionItems', 'isInWishlist'));
        } else {
            return view('not-found');
        }
    }


    public function VerifyUnknownUser(Request $request)
    {
        $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $charactersLength = strlen($characters);
        $randomString = '';
        for ($i = 0; $i < 30; $i++) {
            $randomString .= $characters[random_int(0, $charactersLength - 1)];
        }

        $request->session()->put('website_unknown_user', $randomString);
    }

    public function order_success(Request $request, $token)
    {
        if ($request->session()->get('success_token') == $token) {
            $orderId  = $request->session()->get('success_order_id');
            $orderIds = $request->session()->get('success_order_ids') ?? ($orderId ? [$orderId] : []);

            if (empty($orderIds)) {
                return view('not-found');
            }

            // Fetch all sub-orders for this checkout session
            $orders = DB::table('tbl_order')->whereIn('order_id', $orderIds)->get();

            if ($orders->isEmpty()) {
                return view('not-found');
            }

            // Use the first order for address / meta info display
            $order = $orders->first();

            // Collect every order_detail_id across all sub-orders
            $allOrderDetailIds = [];
            foreach ($orders as $o) {
                if (!empty($o->order_dt_id)) {
                    foreach (explode(',', $o->order_dt_id) as $dtId) {
                        $dtId = trim($dtId);
                        if ($dtId !== '') {
                            $allOrderDetailIds[] = $dtId;
                        }
                    }
                }
            }

            // Fetch order items with product details (including accessories)
            $orderItems = DB::table('tbl_order_details as od')
                ->leftJoin('tbl_product as p', 'od.product_id', '=', 'p.product_id')
                ->leftJoin('tbl_product_sell as ps', 'od.product_sell_id', '=', 'ps.product_sell_id')
                ->leftJoin('tbl_accessory as acc', 'od.accessory_id', '=', 'acc.accessory_id')
                ->leftJoin('tbl_color as c', 'ps.color_id', '=', 'c.color_id')
                ->leftJoin('tbl_size as s', 'ps.size_id', '=', 's.size_id')
                ->leftJoin('tbl_product_img as pi', function ($join) {
                    $join->on('pi.product_id', '=', 'p.product_id')
                         ->on('pi.color_id', '=', 'ps.color_id')
                         ->where('pi.status', '=', 1)->whereNull('pi.deleted_at');
                })
                ->whereIn('od.order_detail_id', $allOrderDetailIds)
                ->select(
                    'od.order_detail_id',
                    'od.product_id',
                    'od.product_sell_id',
                    'od.accessory_id',
                    'od.qty',
                    'od.product_price',
                    'p.product_nm',
                    'p.slug',
                    'ps.offer_price',
                    'ps.sell_price',
                    'c.color_nm',
                    's.size',
                    'acc.accessory_nm',
                    'acc.accessory_img',
                    'acc.price as acc_price',
                    'acc.offer_price as acc_offer_price',
                    DB::raw('MIN(pi.image_nm) as image_nm')
                )
                ->where(function ($q) {
                    $q->whereNull('pi.deleted_at')->orWhereNull('pi.image_nm');
                })
                ->groupBy(
                    'od.order_detail_id',
                    'od.product_id',
                    'od.product_sell_id',
                    'od.accessory_id',
                    'od.product_price',
                    'od.qty',
                    'p.product_nm',
                    'p.slug',
                    'ps.offer_price',
                    'ps.sell_price',
                    'c.color_nm',
                    's.size',
                    'acc.accessory_nm',
                    'acc.accessory_img',
                    'acc.price',
                    'acc.offer_price'
                )
                ->get();

            // ── Aggregate totals across all sub-orders ──────────────────────────
            // total_amount = sell_price * qty (already has coupon discount subtracted)
            // discount_amount = proportional coupon discount per order
            $totalAmountSum   = (float) $orders->sum('total_amount');
            $couponDiscount   = (float) $orders->sum('discount_amount');
            $taxableAmount    = (float) $orders->sum('taxable_amount');
            $gstAmount        = (float) $orders->sum('gst_amount');
            $cgstAmount       = (float) $orders->sum('cgst_amount');
            $sgstAmount       = (float) $orders->sum('sgst_amount');
            $igstAmount       = (float) $orders->sum('igst_amount');
            $shipping         = (float) $orders->sum('delivery_charges');
            $codCharges       = (float) $orders->sum('cod_charges');
            $total            = (float) $orders->sum('final_amount');
            $cgstPct          = number_format((float) ($order->cgst_percentage ?? 0), 1);
            $sgstPct          = number_format((float) ($order->sgst_percentage ?? 0), 1);
            $igstPct          = number_format((float) ($order->igst_percentage ?? ($order->gst_percentage ?? 0)), 1);
            $showIgst         = $igstAmount > 0;

            // ── Original subtotal (before coupon) ─────────────────────────────
            // total_amount already has coupon subtracted, so add it back
            $originalSubtotal = $totalAmountSum + $couponDiscount;

            // ── Product discount (offer_price vs sell_price) per order item ───
            $productDiscount = 0.0;
            foreach ($orderItems as $item) {
                if (!empty($item->accessory_id)) {
                    $accPrice     = (float) ($item->acc_price ?? 0);
                    $accOffer     = (float) ($item->acc_offer_price ?? 0);
                    $origPrice    = max($accPrice, $accOffer);
                    $curPrice     = ($accOffer > 0 && $accOffer < $accPrice) ? $accOffer : $accPrice;
                } else {
                    $origPrice    = max((float) ($item->offer_price ?? 0), (float) ($item->sell_price ?? 0));
                    $curPrice     = (float) ($item->sell_price ?? 0);
                }
                $productDiscount += ($origPrice - $curPrice) * (int) $item->qty;
            }
            $productDiscount = round($productDiscount, 2);

            // Subtotal for display = original price - product discount (before coupon)
            $subtotal = $originalSubtotal;

            // Discount to display = coupon discount
            $discount = $couponDiscount;

            // Estimated delivery (7-10 days from order date)
            $orderDate = \Carbon\Carbon::parse($order->order_date);
            $estimatedStart = $orderDate->copy()->addDays(7)->format('M d');
            $estimatedEnd = $orderDate->copy()->addDays(10)->format('M d');
			
			// Partial COD payment information
            $partialCodAmount = (float) $orders->sum('partial_cod_amount');
            $remainingCodAmount = (float) $orders->sum('remaining_cod_amount');
            $isPartialCod = ($order->payment_status == 2 && $partialCodAmount > 0);

            return view('order-success', compact(
                'order',
                'orderItems',
                'originalSubtotal',
                'productDiscount',
                'subtotal',
                'discount',
                'taxableAmount',
                'gstAmount',
                'cgstAmount',
                'sgstAmount',
                'igstAmount',
                'cgstPct',
                'sgstPct',
                'igstPct',
                'showIgst',
                'total',
                'shipping',
                'codCharges',
                'estimatedStart',
                'estimatedEnd',
				'partialCodAmount',
                'remainingCodAmount',
                'isPartialCod'
            ));
        } else {
            return view('not-found');
        }
    }

    /**
     * AJAX: Return search suggestions for header input
     * GET /search-suggestions?q=term
     */
    public function searchSuggestions(Request $request)
    {
        $q = $request->input('q', '');
        $q = trim($q);

        if ($q === '') {
            return response()->json(['data' => []]);
        }

        // Search products by name or tag, limit 8
        $results = DB::table('tbl_product as p')
            ->leftJoin('tbl_product_sell as ps', function($join) {
                $join->on('p.product_id', '=', 'ps.product_id')
                    ->where('ps.status', 1);
            })
            ->select(
                'p.product_id',
                'p.product_nm',
                'p.product_thumbnail_img',
                'p.slug',
                DB::raw('MIN(ps.sell_price) as sell_price')
            )
            ->where('p.status', 1)
            ->whereNull('p.deleted_at')
            ->where(function($where) use ($q) {
                $where->where('p.product_nm', 'like', '%' . $q . '%')
                      ->orWhere('p.product_tag', 'like', '%' . $q . '%');
            })
            ->groupBy('p.product_id', 'p.product_nm', 'p.product_thumbnail_img', 'p.slug')
            ->limit(8)
            ->get();

        return response()->json(['data' => $results]);
    }

    public function logout(request $request)
    {
        $request->session()->forget('website_user_id');
        $request->session()->forget('website_name');
        $request->session()->forget('website_email');
        $request->session()->forget('website_last_login');
        $request->session()->forget('website_role_nm');
        $request->session()->forget('website_role_id');
        $request->session()->forget('website_active_sts');
        $request->session()->forget('website_current_login');


        // $request->session()->flush();
        return redirect('/');
    }
}
