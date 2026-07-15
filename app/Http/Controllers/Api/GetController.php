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

class GetController extends Controller
{
    public function getBanners()
    {
        $banners = DB::table("tbl_banner")
            ->select("banner_id", "img_nm", "created_at", "updated_at")
            ->get();

        return response()->json(
            [
                "status" => true,
                "message" => "Banners fetched successfully",
                "data" => $banners,
            ],
            200
        );
    }

    // public function getHomeScreenData(Request $request)
    // {
    //     $userId = $request->user_id; // ✅ Get passed user_id (nullable)

    //     // Helper function to fetch products by product_live_area
    //     $fetchProducts = function ($area, $userId) {
    //         return DB::table("tbl_product as p")
    //             ->select(
    //                 "p.product_id",
    //                 "p.product_nm",
    //                 "p.product_thumbnail_img",
    //                 "p.discount",
    //                 // ✅ Latest product_sell_id
    //                 DB::raw("COALESCE((
    //                 SELECT ps.product_sell_id
    //                 FROM tbl_product_sell ps
    //                 WHERE ps.product_id = p.product_id AND ps.status = 1
    //                 ORDER BY ps.product_id DESC, ps.updated_at DESC, ps.created_at DESC
    //                 LIMIT 1
    //             ), 0) as product_sell_id"),
    //                 // ✅ Latest sell_price
    //                 DB::raw("COALESCE((
    //                 SELECT ps.sell_price 
    //                 FROM tbl_product_sell ps 
    //                 WHERE ps.product_id = p.product_id AND ps.status = 1 
    //                 ORDER BY ps.product_id DESC, ps.updated_at DESC, ps.created_at DESC 
    //                 LIMIT 1
    //             ), 0) as sell_price"),
    //                 // ✅ Latest offer_price
    //                 DB::raw("COALESCE((
    //                 SELECT ps.offer_price 
    //                 FROM tbl_product_sell ps 
    //                 WHERE ps.product_id = p.product_id AND ps.status = 1 
    //                 ORDER BY ps.product_id DESC, ps.updated_at DESC, ps.created_at DESC 
    //                 LIMIT 1
    //             ), 0) as offer_price"),
    //                 // ✅ Average rating
    //                 DB::raw("COALESCE((
    //                 SELECT AVG(r.star) 
    //                 FROM tbl_product_review r 
    //                 WHERE r.product_id = p.product_id
    //             ), 0) as avg_rating"),
    //                 // ✅ isCart flag
    //                 DB::raw(
    //                     "CASE 
    //                 WHEN EXISTS (
    //                     SELECT 1 FROM tbl_cart c 
    //                     WHERE c.product_id = p.product_id 
    //                     AND c.user_id = " .
    //                         ($userId ? intval($userId) : 0) .
    //                         "
    //                 ) THEN 1 ELSE 0 END as isCart"
    //                 )
    //             )
    //             ->where("p.status", 1)
    //             ->where(function ($query) use ($area) {
    //                 $query
    //                     ->where("p.product_live_area", $area)
    //                     ->orWhereRaw("FIND_IN_SET(?, p.product_live_area)", [
    //                         $area,
    //                     ]);
    //             })
    //             ->limit(4) // ✅ Only 4 products
    //             ->get();
    //     };

    //     $popularProducts = $fetchProducts(1, $userId);
    //     $whyChildrenChooseUs = $fetchProducts(2, $userId);
    //     $girlsCollection = $fetchProducts(3, $userId);
    //     $boysCollection = $fetchProducts(4, $userId);

    //     return response()->json(
    //         [
    //             "status" => true,
    //             "message" => "Home screen data fetched successfully",
    //             "data" => [
    //                 "popular_products" => $popularProducts,
    //                 "why_children_choose_us" => $whyChildrenChooseUs,
    //                 "girls_collection" => $girlsCollection,
    //                 "boys_collection" => $boysCollection,
    //             ],
    //         ],
    //         200
    //     );
    // }
    
    public function getHomeScreenData(Request $request)
{
    $userId = $request->user_id; // ✅ Get passed user_id (nullable)

    // Helper function to fetch products by product_live_area
    $fetchProducts = function ($area, $userId) {
        return DB::table("tbl_product as p")
            ->select(
                "p.product_id",
                "p.product_nm",
                "p.product_thumbnail_img",
                "p.discount",
                // ✅ Latest product_sell_id
                DB::raw("COALESCE((
                    SELECT ps.product_sell_id
                    FROM tbl_product_sell ps
                    WHERE ps.product_id = p.product_id AND ps.status = 1
                    ORDER BY ps.product_id DESC, ps.updated_at DESC, ps.created_at DESC
                    LIMIT 1
                ), 0) as product_sell_id"),
                // ✅ Latest sell_price
                DB::raw("COALESCE((
                    SELECT ps.sell_price 
                    FROM tbl_product_sell ps 
                    WHERE ps.product_id = p.product_id AND ps.status = 1 
                    ORDER BY ps.product_id DESC, ps.updated_at DESC, ps.created_at DESC 
                    LIMIT 1
                ), 0) as sell_price"),
                // ✅ Latest offer_price
                DB::raw("COALESCE((
                    SELECT ps.offer_price 
                    FROM tbl_product_sell ps 
                    WHERE ps.product_id = p.product_id AND ps.status = 1 
                    ORDER BY ps.product_id DESC, ps.updated_at DESC, ps.created_at DESC 
                    LIMIT 1
                ), 0) as offer_price"),
                // ✅ Average rating
                DB::raw("COALESCE((
                    SELECT AVG(r.star) 
                    FROM tbl_product_review r 
                    WHERE r.product_id = p.product_id
                ), 0) as avg_rating"),
                // ✅ isCart flag
                DB::raw(
                    "CASE 
                        WHEN EXISTS (
                            SELECT 1 FROM tbl_cart c 
                            WHERE c.product_id = p.product_id 
                            AND c.user_id = " . ($userId ? intval($userId) : 0) . "
                        ) THEN 1 ELSE 0 END as isCart"
                ),
                // ✅ isInWishlist flag
                DB::raw(
                    "CASE 
                        WHEN EXISTS (
                            SELECT 1 FROM tbl_wishlist w 
                            WHERE w.product_id = p.product_id 
                            AND w.user_id = " . ($userId ? intval($userId) : 0) . "
                        ) THEN 1 ELSE 0 END as isInWishlist"
                )
            )
            ->where("p.status", 1)
            ->where(function ($query) use ($area) {
                $query
                    ->where("p.product_live_area", $area)
                    ->orWhereRaw("FIND_IN_SET(?, p.product_live_area)", [$area]);
            })
            ->limit(4) // ✅ Only 4 products
            ->get();
    };

    $popularProducts       = $fetchProducts(1, $userId);
    $whyChildrenChooseUs   = $fetchProducts(2, $userId);
    $girlsCollection       = $fetchProducts(3, $userId);
    $boysCollection        = $fetchProducts(4, $userId);

    return response()->json(
        [
            "status"  => true,
            "message" => "Home screen data fetched successfully",
            "data"    => [
                "popular_products"       => $popularProducts,
                "why_children_choose_us" => $whyChildrenChooseUs,
                "girls_collection"       => $girlsCollection,
                "boys_collection"        => $boysCollection,
            ],
        ],
        200
    );
}

    // public function searchFilter(Request $request)
    // {
    //     $request->validate([
    //         "flag" => "nullable|in:search,filter",
    //         "user_id" => "nullable|exists:tbl_user,user_id",
    //     ]);

    //     $query = DB::table("tbl_product as p")
    //         ->join(
    //             "tbl_product_sell as ps",
    //             "p.product_id",
    //             "=",
    //             "ps.product_id"
    //         )
    //         ->where("p.status", 1)
    //         ->where("ps.status", 1)
    //         ->select(
    //             "p.product_id",
    //             "p.product_nm",
    //             "p.product_description",
    //             "p.product_tag",
    //             "p.product_thumbnail_img",
    //             "p.category_id",
    //             "p.sub_category_id",
    //             "p.discount",
    //             "ps.product_sell_id",
    //             "ps.sell_price",
    //             "ps.offer_price",
    //             "ps.color_id",
    //             "ps.size_id"
    //         );

    //     // 🔍 SEARCH MODE
    //     if ($request->flag === "search") {
    //         if ($request->filled("keyword")) {
    //             $keyword = "%" . trim($request->keyword) . "%";
    //             $query->where(function ($q) use ($keyword) {
    //                 $q->where("p.product_nm", "LIKE", $keyword)
    //                     ->orWhere("p.product_description", "LIKE", $keyword)
    //                     ->orWhere("p.product_tag", "LIKE", $keyword);
    //             });
    //         }
    //     }

    //     // 🔎 FILTER MODE
    //     if ($request->flag === "filter") {
    //         if ($request->filled("category_id")) {
    //             $query->where("p.category_id", $request->category_id);
    //         }

    //         if ($request->filled("sub_category_id")) {
    //             $query->where("p.sub_category_id", $request->sub_category_id);
    //         }

    //         if ($request->filled("discount")) {
    //             $query->where("p.discount", ">=", $request->discount);
    //         }

    //         if (
    //             $request->filled("price_min") &&
    //             $request->filled("price_max")
    //         ) {
    //             $query->whereBetween("ps.sell_price", [
    //                 $request->price_min,
    //                 $request->price_max,
    //             ]);
    //         }

    //         if ($request->filled("color_id")) {
    //             $query->where("ps.color_id", $request->color_id);
    //         }

    //         if ($request->filled("size_id")) {
    //             $query->where("ps.size_id", $request->size_id);
    //         }

    //         if ($request->filled("rating")) {
    //             $query->whereIn("p.product_id", function ($sub) use ($request) {
    //                 $sub->select("product_id")
    //                     ->from("tbl_product_review")
    //                     ->groupBy("product_id")
    //                     ->having(DB::raw("AVG(star)"), ">=", $request->rating);
    //             });
    //         }
    //     }

    //     // 🔹 PAGINATION (10 per page)
    //     $products = $query->paginate(10);

    //     // Add `is_cart` flag
    //     $data = collect($products->items())->map(function ($item) use (
    //         $request
    //     ) {
    //         if ($request->filled("user_id")) {
    //             $exists = DB::table("tbl_cart")
    //                 ->where("user_id", $request->user_id)
    //                 ->where("product_id", $item->product_id)
    //                 ->where("product_sell_id", $item->product_sell_id)
    //                 ->exists();
    //             $item->isCart = $exists ? 1 : 0;
    //         } else {
    //             $item->isCart = 0;
    //         }
    //         return $item;
    //     });

    //     return response()->json([
    //         "status" => true,
    //         "message" => "Products fetched successfully",
    //         "data" => $data,
    //         "pagination" => [
    //             "total" => $products->total(),
    //             "per_page" => $products->perPage(),
    //             "current_page" => $products->currentPage(),
    //             "last_page" => $products->lastPage(),
    //             "next_page_url" => $products->nextPageUrl(),
    //             "prev_page_url" => $products->previousPageUrl(),
    //         ],
    //     ]);
    // }
    
//     public function searchFilter(Request $request)
// {
//     $request->validate([
//         "flag"    => "nullable|in:search,filter",
//         "user_id" => "nullable|exists:tbl_user,user_id",
//     ]);

//     $query = DB::table("tbl_product as p")
//         ->join("tbl_product_sell as ps", "p.product_id", "=", "ps.product_id")
//         ->where("p.status", 1)
//         ->where("ps.status", 1)
//         ->select(
//             "p.product_id",
//             "p.product_nm",
//             "p.product_description",
//             "p.product_tag",
//             "p.product_thumbnail_img",
//             "p.category_id",
//             "p.sub_category_id",
//             "p.discount",
//             "ps.product_sell_id",
//             "ps.sell_price",
//             "ps.offer_price",
//             "ps.color_id",
//             "ps.size_id"
//         );

//     // 🔍 SEARCH MODE
//     if ($request->flag === "search") {
//         if ($request->filled("keyword")) {
//             $keyword = "%" . trim($request->keyword) . "%";
//             $query->where(function ($q) use ($keyword) {
//                 $q->where("p.product_nm", "LIKE", $keyword)
//                     ->orWhere("p.product_description", "LIKE", $keyword)
//                     ->orWhere("p.product_tag", "LIKE", $keyword);
//             });
//         }
//     }

//     // 🔎 FILTER MODE
//     if ($request->flag === "filter") {
//         if ($request->filled("category_id")) {
//             $query->where("p.category_id", $request->category_id);
//         }

//         if ($request->filled("sub_category_id")) {
//             $query->where("p.sub_category_id", $request->sub_category_id);
//         }

//         if ($request->filled("discount")) {
//             $query->where("p.discount", ">=", $request->discount);
//         }

//         if ($request->filled("price_min") && $request->filled("price_max")) {
//             $query->whereBetween("ps.sell_price", [
//                 $request->price_min,
//                 $request->price_max,
//             ]);
//         }

//         if ($request->filled("color_id")) {
//             $query->where("ps.color_id", $request->color_id);
//         }

//         if ($request->filled("size_id")) {
//             $query->where("ps.size_id", $request->size_id);
//         }

//         if ($request->filled("rating")) {
//             $query->whereIn("p.product_id", function ($sub) use ($request) {
//                 $sub->select("product_id")
//                     ->from("tbl_product_review")
//                     ->groupBy("product_id")
//                     ->having(DB::raw("AVG(star)"), ">=", $request->rating);
//             });
//         }
//     }

//     // 🔹 PAGINATION (10 per page)
//     $products = $query->paginate(10);

//     // Add `isCart` and `isInWishlist` flags
//     $data = collect($products->items())->map(function ($item) use ($request) {
//         if ($request->filled("user_id")) {
//             // ✅ Cart flag
//             $existsCart = DB::table("tbl_cart")
//                 ->where("user_id", $request->user_id)
//                 ->where("product_id", $item->product_id)
//                 ->where("product_sell_id", $item->product_sell_id)
//                 ->exists();
//             $item->isCart = $existsCart ? 1 : 0;

//             // ✅ Wishlist flag
//             $existsWishlist = DB::table("tbl_wishlist")
//                 ->where("user_id", $request->user_id)
//                 ->where("product_id", $item->product_id)
//                 ->exists();
//             $item->isInWishlist = $existsWishlist ? 1 : 0;
//         } else {
//             $item->isCart = 0;
//             $item->isInWishlist = 0;
//         }

//         return $item;
//     });

//     return response()->json([
//         "status"     => true,
//         "message"    => "Products fetched successfully",
//         "data"       => $data,
//         "pagination" => [
//             "total"        => $products->total(),
//             "per_page"     => $products->perPage(),
//             "current_page" => $products->currentPage(),
//             "last_page"    => $products->lastPage(),
//             "next_page_url"=> $products->nextPageUrl(),
//             "prev_page_url"=> $products->previousPageUrl(),
//         ],
//     ]);
// }

// public function searchFilter(Request $request)
// {
//     $request->validate([
//         "flag"    => "nullable|in:search,filter",
//         "user_id" => "nullable|exists:tbl_user,user_id",
//     ]);

//     $query = DB::table("tbl_product as p")
//         ->where("p.status", 1)
//         ->select(
//             "p.product_id",
//             "p.product_nm",
//             "p.product_description",
//             "p.product_tag",
//             "p.product_thumbnail_img",
//             "p.category_id",
//             "p.sub_category_id",
//             "p.discount",
//             // ✅ Get last product_sell_id with status = 1
//             DB::raw("(
//                 SELECT ps.product_sell_id 
//                 FROM tbl_product_sell ps 
//                 WHERE ps.product_id = p.product_id 
//                   AND ps.status = 1
//                 ORDER BY ps.updated_at DESC, ps.created_at DESC, ps.product_sell_id DESC
//                 LIMIT 1
//             ) as product_sell_id"),
//             DB::raw("(
//                 SELECT ps.sell_price 
//                 FROM tbl_product_sell ps 
//                 WHERE ps.product_id = p.product_id 
//                   AND ps.status = 1
//                 ORDER BY ps.updated_at DESC, ps.created_at DESC, ps.product_sell_id DESC
//                 LIMIT 1
//             ) as sell_price"),
//             DB::raw("(
//                 SELECT ps.offer_price 
//                 FROM tbl_product_sell ps 
//                 WHERE ps.product_id = p.product_id 
//                   AND ps.status = 1
//                 ORDER BY ps.updated_at DESC, ps.created_at DESC, ps.product_sell_id DESC
//                 LIMIT 1
//             ) as offer_price"),
//             DB::raw("(
//                 SELECT ps.color_id 
//                 FROM tbl_product_sell ps 
//                 WHERE ps.product_id = p.product_id 
//                   AND ps.status = 1
//                 ORDER BY ps.updated_at DESC, ps.created_at DESC, ps.product_sell_id DESC
//                 LIMIT 1
//             ) as color_id"),
//             DB::raw("(
//                 SELECT ps.size_id 
//                 FROM tbl_product_sell ps 
//                 WHERE ps.product_id = p.product_id 
//                   AND ps.status = 1
//                 ORDER BY ps.updated_at DESC, ps.created_at DESC, ps.product_sell_id DESC
//                 LIMIT 1
//             ) as size_id")
//         );

//     // 🔍 SEARCH MODE
//     if ($request->flag === "search" && $request->filled("keyword")) {
//         $keyword = "%" . trim($request->keyword) . "%";
//         $query->where(function ($q) use ($keyword) {
//             $q->where("p.product_nm", "LIKE", $keyword)
//                 ->orWhere("p.product_description", "LIKE", $keyword)
//                 ->orWhere("p.product_tag", "LIKE", $keyword);
//         });
//     }

//     // 🔎 FILTER MODE
//     if ($request->flag === "filter") {
//         if ($request->filled("category_id")) {
//             $query->where("p.category_id", $request->category_id);
//         }
//         if ($request->filled("sub_category_id")) {
//             $query->where("p.sub_category_id", $request->sub_category_id);
//         }
//         if ($request->filled("discount")) {
//             $query->where("p.discount", ">=", $request->discount);
//         }
//         if ($request->filled("price_min") && $request->filled("price_max")) {
//             $query->whereRaw("(
//                 SELECT ps.sell_price 
//                 FROM tbl_product_sell ps 
//                 WHERE ps.product_id = p.product_id 
//                   AND ps.status = 1
//                 ORDER BY ps.updated_at DESC, ps.created_at DESC, ps.product_sell_id DESC
//                 LIMIT 1
//             ) BETWEEN ? AND ?", [$request->price_min, $request->price_max]);
//         }
//         if ($request->filled("color_id")) {
//             $query->whereRaw("EXISTS (
//                 SELECT 1 FROM tbl_product_sell ps
//                 WHERE ps.product_id = p.product_id 
//                   AND ps.status = 1
//                   AND ps.color_id = ?
//             )", [$request->color_id]);
//         }
//         if ($request->filled("size_id")) {
//             $query->whereRaw("EXISTS (
//                 SELECT 1 FROM tbl_product_sell ps
//                 WHERE ps.product_id = p.product_id 
//                   AND ps.status = 1
//                   AND ps.size_id = ?
//             )", [$request->size_id]);
//         }
//         if ($request->filled("rating")) {
//             $query->whereIn("p.product_id", function ($sub) use ($request) {
//                 $sub->select("product_id")
//                     ->from("tbl_product_review")
//                     ->groupBy("product_id")
//                     ->having(DB::raw("AVG(star)"), ">=", $request->rating);
//             });
//         }
//     }

//     // 🔹 PAGINATION (10 per page)
//     $products = $query->paginate(10);

//     // Add `isCart` and `isInWishlist`
//     $data = collect($products->items())->map(function ($item) use ($request) {
//         if ($request->filled("user_id")) {
//             // ✅ Cart flag
//             $existsCart = DB::table("tbl_cart")
//                 ->where("user_id", $request->user_id)
//                 ->where("product_id", $item->product_id)
//                 ->where("product_sell_id", $item->product_sell_id)
//                 ->exists();
//             $item->isCart = $existsCart ? 1 : 0;

//             // ✅ Wishlist flag
//             $existsWishlist = DB::table("tbl_wishlist")
//                 ->where("user_id", $request->user_id)
//                 ->where("product_id", $item->product_id)
//                 ->exists();
//             $item->isInWishlist = $existsWishlist ? 1 : 0;
//         } else {
//             $item->isCart = 0;
//             $item->isInWishlist = 0;
//         }
//         return $item;
//     });

//     return response()->json([
//         "status"     => true,
//         "message"    => "Products fetched successfully",
//         "data"       => $data,
//         "pagination" => [
//             "total"        => $products->total(),
//             "per_page"     => $products->perPage(),
//             "current_page" => $products->currentPage(),
//             "last_page"    => $products->lastPage(),
//             "next_page_url"=> $products->nextPageUrl(),
//             "prev_page_url"=> $products->previousPageUrl(),
//         ],
//     ]);
// }

public function searchFilter(Request $request)
{
    $request->validate([
        "flag"    => "nullable|in:search,filter",
        "user_id" => "nullable|exists:tbl_user,user_id",
    ]);

    $query = DB::table("tbl_product as p")
        ->where("p.status", 1)
        ->select(
            "p.product_id",
            "p.product_nm",
            "p.product_description",
            "p.product_tag",
            "p.product_thumbnail_img",
            "p.category_id",
            "p.sub_category_id",
            "p.discount",
            // ✅ Latest product_sell_id
            DB::raw("(
                SELECT ps.product_sell_id 
                FROM tbl_product_sell ps 
                WHERE ps.product_id = p.product_id 
                  AND ps.status = 1
                ORDER BY ps.updated_at DESC, ps.created_at DESC, ps.product_sell_id DESC
                LIMIT 1
            ) as product_sell_id"),
            DB::raw("(
                SELECT ps.sell_price 
                FROM tbl_product_sell ps 
                WHERE ps.product_id = p.product_id 
                  AND ps.status = 1
                ORDER BY ps.updated_at DESC, ps.created_at DESC, ps.product_sell_id DESC
                LIMIT 1
            ) as sell_price"),
            DB::raw("(
                SELECT ps.offer_price 
                FROM tbl_product_sell ps 
                WHERE ps.product_id = p.product_id 
                  AND ps.status = 1
                ORDER BY ps.updated_at DESC, ps.created_at DESC, ps.product_sell_id DESC
                LIMIT 1
            ) as offer_price"),
            DB::raw("(
                SELECT ps.color_id 
                FROM tbl_product_sell ps 
                WHERE ps.product_id = p.product_id 
                  AND ps.status = 1
                ORDER BY ps.updated_at DESC, ps.created_at DESC, ps.product_sell_id DESC
                LIMIT 1
            ) as color_id"),
            DB::raw("(
                SELECT ps.size_id 
                FROM tbl_product_sell ps 
                WHERE ps.product_id = p.product_id 
                  AND ps.status = 1
                ORDER BY ps.updated_at DESC, ps.created_at DESC, ps.product_sell_id DESC
                LIMIT 1
            ) as size_id"),
            // ✅ Average rating & total reviews
            DB::raw("(
                SELECT COALESCE(AVG(r.star), 0)
                FROM tbl_product_review r
                WHERE r.product_id = p.product_id
            ) as avg_rating"),
            DB::raw("(
                SELECT COUNT(*)
                FROM tbl_product_review r
                WHERE r.product_id = p.product_id
            ) as total_reviews")
        );

    // 🔍 SEARCH MODE
    if ($request->flag === "search" && $request->filled("keyword")) {
        $keyword = "%" . trim($request->keyword) . "%";
        $query->where(function ($q) use ($keyword) {
            $q->where("p.product_nm", "LIKE", $keyword)
                ->orWhere("p.product_description", "LIKE", $keyword)
                ->orWhere("p.product_tag", "LIKE", $keyword);
        });
    }

    // 🔎 FILTER MODE
    if ($request->flag === "filter") {
        if ($request->filled("category_id")) {
            $query->where("p.category_id", $request->category_id);
        }
        if ($request->filled("sub_category_id")) {
            $query->where("p.sub_category_id", $request->sub_category_id);
        }
        if ($request->filled("discount")) {
            $query->where("p.discount", ">=", $request->discount);
        }
        if ($request->filled("price_min") && $request->filled("price_max")) {
            $query->whereRaw("(
                SELECT ps.sell_price 
                FROM tbl_product_sell ps 
                WHERE ps.product_id = p.product_id 
                  AND ps.status = 1
                ORDER BY ps.updated_at DESC, ps.created_at DESC, ps.product_sell_id DESC
                LIMIT 1
            ) BETWEEN ? AND ?", [$request->price_min, $request->price_max]);
        }
        if ($request->filled("color_id")) {
            $query->whereRaw("EXISTS (
                SELECT 1 FROM tbl_product_sell ps
                WHERE ps.product_id = p.product_id 
                  AND ps.status = 1
                  AND ps.color_id = ?
            )", [$request->color_id]);
        }
        if ($request->filled("size_id")) {
            $query->whereRaw("EXISTS (
                SELECT 1 FROM tbl_product_sell ps
                WHERE ps.product_id = p.product_id 
                  AND ps.status = 1
                  AND ps.size_id = ?
            )", [$request->size_id]);
        }
        if ($request->filled("rating")) {
            $query->whereIn("p.product_id", function ($sub) use ($request) {
                $sub->select("product_id")
                    ->from("tbl_product_review")
                    ->groupBy("product_id")
                    ->having(DB::raw("AVG(star)"), ">=", $request->rating);
            });
        }
    }

    // 🔹 PAGINATION (10 per page)
    $products = $query->paginate(10);

    // Add `isCart` and `isInWishlist`
    $data = collect($products->items())->map(function ($item) use ($request) {
        if ($request->filled("user_id")) {
            // ✅ Cart flag
            $existsCart = DB::table("tbl_cart")
                ->where("user_id", $request->user_id)
                ->where("product_id", $item->product_id)
                ->where("product_sell_id", $item->product_sell_id)
                ->exists();
            $item->isCart = $existsCart ? 1 : 0;

            // ✅ Wishlist flag
            $existsWishlist = DB::table("tbl_wishlist")
                ->where("user_id", $request->user_id)
                ->where("product_id", $item->product_id)
                ->exists();
            $item->isInWishlist = $existsWishlist ? 1 : 0;
        } else {
            $item->isCart = 0;
            $item->isInWishlist = 0;
        }

        // Round avg_rating to 1 decimal
        $item->avg_rating = round($item->avg_rating, 1);

        return $item;
    });

    return response()->json([
        "status"     => true,
        "message"    => "Products fetched successfully",
        "data"       => $data,
        "pagination" => [
            "total"        => $products->total(),
            "per_page"     => $products->perPage(),
            "current_page" => $products->currentPage(),
            "last_page"    => $products->lastPage(),
            "next_page_url"=> $products->nextPageUrl(),
            "prev_page_url"=> $products->previousPageUrl(),
        ],
    ]);
}

public function getSubCategories(Request $request)
{
    // $request->validate([
    //     "category_id" => "nullable|exists:tbl_category,category_id"
    // ]);

    $query = DB::table("tbl_sub_category")
        ->select(
            "sub_category_id",
            "category_id",
            "sub_category_nm",
            "seq_no",
            "created_at",
            "updated_at"
        )
        ->whereNull("deleted_at");

    // ✅ If category_id is passed → filter by category
    // if ($request->filled("category_id")) {
    //     $query->where("category_id", $request->category_id);
    // }

    $subCategories = $query
        ->orderBy("seq_no", "asc")
        ->get();

    return response()->json([
        "status"  => true,
        "message" => "Sub categories fetched successfully",
        "data"    => $subCategories
    ]);
}

    public function getFilterData()
    {
        // ✅ Min & Max Price
        $priceRange = DB::table("tbl_product_sell")
            ->where("status", 1)
            ->selectRaw(
                "MIN(sell_price) as min_price, MAX(sell_price) as max_price"
            )
            ->first();

        // ✅ Colors
        $colors = DB::table("tbl_product_sell as ps")
            ->join("tbl_color as c", "ps.color_id", "=", "c.color_id")
            ->where("ps.status", 1)
            ->select("c.color_id", "c.color_nm", "c.color_cd")
            ->distinct()
            ->get();

        // ✅ Sizes
        $sizes = DB::table("tbl_product_sell as ps")
            ->join("tbl_size as s", "ps.size_id", "=", "s.size_id")
            ->where("ps.status", 1)
            ->select("s.size_id", "s.size")
            ->distinct()
            ->get();

        // ✅ Categories
        $categories = DB::table("tbl_product as p")
            ->join("tbl_category as c", "p.category_id", "=", "c.category_id")
            ->where("p.status", 1)
            ->select("c.category_id", "c.category_nm")
            ->distinct()
            ->get();

        // ✅ Unique Tags (split by comma if multiple tags stored)
        $tagsData = DB::table("tbl_product")
            ->where("status", 1)
            ->pluck("product_tag");

        $tags = [];
        foreach ($tagsData as $tagString) {
            if (!empty($tagString)) {
                $arr = array_map("trim", explode(",", $tagString));
                $tags = array_merge($tags, $arr);
            }
        }
        $tags = array_values(array_unique($tags)); // remove duplicates

        return response()->json([
            "status" => true,
            "message" => "Filter data fetched successfully",
            "data" => [
                "min_price" => $priceRange->min_price ?? 0,
                "max_price" => $priceRange->max_price ?? 0,
                "colors" => $colors,
                "sizes" => $sizes,
                "categories" => $categories,
                "tags" => $tags,
            ],
        ]);
    }
    
    public function getUserAddresses(Request $request)
{
    $request->validate([
        'user_id' => 'required|exists:tbl_user,user_id',
    ]);

    $userId = $request->user_id;

    // Fetch all addresses for this user where deleted_at is NULL
    $addresses = DB::table('tbl_shipping_billing_address')
        ->where('user_id', $userId)
        ->whereNull('deleted_at')
        ->select(
            'address_id',
            'address_type',
            'first_name',
            'last_name',
            'company_name',
            'phone_no',
            'country',
            'street_address_1',
            'street_address_2',
            'city',
            'state',
            'pincode',
            'email_address',
            'created_at',
            'updated_at'
        )
        ->get();

    return response()->json([
        'status' => true,
        'message' => 'User addresses fetched successfully',
        'data' => $addresses,
    ], 200);
}

public function addUserAddress(Request $request)
{
    $request->validate([
        'user_id'         => 'required',
        'address_type'    => 'required',
        'first_name'      => 'required',
        'last_name'       => 'nullable',
        'company_name'    => 'nullable',
        'phone_no'        => 'required',
        'country'         => 'required',
        'street_address_1'=> 'required',
        'street_address_2'=> 'nullable',
        'city'            => 'required',
        'state'           => 'required',
        'pincode'         => 'required',
        'email_address'   => 'required',
    ]);

    $addressId = DB::table('tbl_shipping_billing_address')->insertGetId([
        'user_id'          => $request->user_id,
        'address_type'     => $request->address_type,
        'first_name'       => $request->first_name,
        'last_name'        => $request->last_name,
        'company_name'     => $request->company_name,
        'phone_no'         => $request->phone_no,
        'country'          => $request->country,
        'street_address_1' => $request->street_address_1,
        'street_address_2' => $request->street_address_2,
        'city'             => $request->city,
        'state'            => $request->state,
        'pincode'          => $request->pincode,
        'email_address'    => $request->email_address,
        'created_at'       => now(),
        'updated_at'       => now(),
    ]);

    return response()->json([
        'status'  => true,
        'message' => 'Address added successfully',
        'address_id' => $addressId
    ], 201);
}

public function updateUserAddress(Request $request)
{
    // $request->validate([
    //     'address_id'      => 'required',
    //     'user_id'         => 'required',
    //     'address_type'    => 'required',
    //     'first_name'      => 'required',
    //     'last_name'       => 'nullable',
    //     'company_name'    => 'nullable',
    //     'phone_no'        => 'required',
    //     'country'         => 'required',
    //     'street_address_1'=> 'required',
    //     'street_address_2'=> 'nullable',
    //     'city'            => 'required',
    //     'state'           => 'required',
    //     'pincode'         => 'required',
    //     'email_address'   => 'required',
    // ]);

    $updated = DB::table('tbl_shipping_billing_address')
        ->where('address_id', $request->address_id)
        ->where('user_id', $request->user_id) // Ensure user owns this address
        ->whereNull('deleted_at')
        ->update([
            'address_type'     => $request->address_type,
            'first_name'       => $request->first_name,
            'last_name'        => $request->last_name,
            'company_name'     => $request->company_name,
            'phone_no'         => $request->phone_no,
            'country'          => $request->country,
            'street_address_1' => $request->street_address_1,
            'street_address_2' => $request->street_address_2,
            'city'             => $request->city,
            'state'            => $request->state,
            'pincode'          => $request->pincode,
            'email_address'    => $request->email_address,
            'updated_at'       => now(),
        ]);
        
    // dd($updated);

    if ($updated) {
        return response()->json([
            'status'  => true,
            'message' => 'Address updated successfully'
        ], 200);
    }
}

public function deleteUserAddress(Request $request)
{
    $request->validate([
        'address_id' => 'required',
        'user_id'    => 'required',
    ]);

    $address = DB::table('tbl_shipping_billing_address')
        ->where('address_id', $request->address_id)
        ->where('user_id', $request->user_id)
        ->whereNull('deleted_at')
        ->first();

    if (!$address) {
        return response()->json([
            'status'  => false,
            'message' => 'Address not found or already deleted',
        ], 404);
    }

    // ✅ Soft delete (set deleted_at)
    DB::table('tbl_shipping_billing_address')
        ->where('address_id', $request->address_id)
        ->update([
            'deleted_at' => now(),
            'updated_at' => now(),
        ]);

    return response()->json([
        'status'  => true,
        'message' => 'Address deleted successfully',
    ], 200);
}

// public function getProducts(Request $request)
// {
//     $request->validate([
//         "flag"        => "nullable|in:search,filter,category,home",
//         "user_id"     => "nullable|exists:tbl_user,user_id",
//         "value"       => "nullable", // for category or home area
//         "keyword"     => "nullable",
//         "category_id" => "nullable",
//         "sub_category_id" => "nullable",
//         "discount"    => "nullable",
//         "price_min"   => "nullable",
//         "price_max"   => "nullable",
//         "color_id"    => "nullable",
//         "size_id"     => "nullable",
//         "rating"      => "nullable",
//     ]);

//     $userId = $request->user_id;

//     // ✅ Helper for fetching products by product_live_area
//     $fetchProducts = function ($area, $userId) {
//         return DB::table("tbl_product as p")
//             ->select(
//                 "p.product_id",
//                 "p.product_nm",
//                 "p.product_description",
//                 "p.product_tag",
//                 "p.product_thumbnail_img",
//                 "p.discount",
//                 DB::raw("(
//                     SELECT ps.product_sell_id FROM tbl_product_sell ps 
//                     WHERE ps.product_id = p.product_id AND ps.status = 1
//                     ORDER BY ps.updated_at DESC, ps.created_at DESC, ps.product_sell_id DESC
//                     LIMIT 1
//                 ) as product_sell_id"),
//                 DB::raw("(
//                     SELECT ps.sell_price FROM tbl_product_sell ps 
//                     WHERE ps.product_id = p.product_id AND ps.status = 1
//                     ORDER BY ps.updated_at DESC, ps.created_at DESC, ps.product_sell_id DESC
//                     LIMIT 1
//                 ) as sell_price"),
//                 DB::raw("(
//                     SELECT ps.offer_price FROM tbl_product_sell ps 
//                     WHERE ps.product_id = p.product_id AND ps.status = 1
//                     ORDER BY ps.updated_at DESC, ps.created_at DESC, ps.product_sell_id DESC
//                     LIMIT 1
//                 ) as offer_price"),
//                 DB::raw("(
//                     SELECT COALESCE(AVG(r.star),0) 
//                     FROM tbl_product_review r WHERE r.product_id = p.product_id
//                 ) as avg_rating"),
//                 DB::raw("CASE 
//                     WHEN EXISTS (
//                         SELECT 1 FROM tbl_cart c 
//                         WHERE c.product_id=p.product_id 
//                         AND c.user_id=" . ($userId ? intval($userId) : 0) . "
//                     ) THEN 1 ELSE 0 END as isCart"),
//                 DB::raw("CASE 
//                     WHEN EXISTS (
//                         SELECT 1 FROM tbl_wishlist w 
//                         WHERE w.product_id=p.product_id 
//                         AND w.user_id=" . ($userId ? intval($userId) : 0) . "
//                     ) THEN 1 ELSE 0 END as isInWishlist")
//             )
//             ->where("p.status", 1)
//             ->where(function ($q) use ($area) {
//                 $q->where("p.product_live_area", $area)
//                   ->orWhereRaw("FIND_IN_SET(?, p.product_live_area)", [$area]);
//             })
//             ->get()
//             ->map(function ($item) {
//                 $item->avg_rating = round($item->avg_rating, 1);
//                 return $item;
//             });
//     };

//     // 📌 HOME FLAG (only area-wise, not all sections together)
//     if ($request->flag === "home" && $request->filled("value")) {
//         $areaMap = [
//             1 => "popular_products",
//             2 => "why_children_choose_us",
//             3 => "girls_collection",
//             4 => "boys_collection",
//         ];

//         $area = intval($request->value);
//         if (!array_key_exists($area, $areaMap)) {
//             return response()->json([
//                 "status"  => false,
//                 "message" => "Invalid home area value",
//             ], 400);
//         }

//         $products = $fetchProducts($area, $userId);

//         return response()->json([
//             "status"  => true,
//             "message" => ucfirst(str_replace("_", " ", $areaMap[$area])) . " fetched successfully",
//             "data"    => [$areaMap[$area] => $products]
//         ]);
//     }

//     // 🔹 Base query for all products / search / filter / category
//     $query = DB::table("tbl_product as p")
//         ->where("p.status", 1)
//         ->select(
//             "p.product_id",
//             "p.product_nm",
//             "p.product_description",
//             "p.product_tag",
//             "p.product_thumbnail_img",
//             "p.category_id",
//             "p.sub_category_id",
//             "p.discount",
//             DB::raw("(
//                 SELECT ps.product_sell_id FROM tbl_product_sell ps 
//                 WHERE ps.product_id = p.product_id AND ps.status = 1
//                 ORDER BY ps.updated_at DESC, ps.created_at DESC, ps.product_sell_id DESC
//                 LIMIT 1
//             ) as product_sell_id"),
//             DB::raw("(
//                 SELECT ps.sell_price FROM tbl_product_sell ps 
//                 WHERE ps.product_id = p.product_id AND ps.status = 1
//                 ORDER BY ps.updated_at DESC, ps.created_at DESC, ps.product_sell_id DESC
//                 LIMIT 1
//             ) as sell_price"),
//             DB::raw("(
//                 SELECT ps.offer_price FROM tbl_product_sell ps 
//                 WHERE ps.product_id = p.product_id AND ps.status = 1
//                 ORDER BY ps.updated_at DESC, ps.created_at DESC, ps.product_sell_id DESC
//                 LIMIT 1
//             ) as offer_price"),
//             DB::raw("(
//                 SELECT COALESCE(AVG(r.star), 0)
//                 FROM tbl_product_review r WHERE r.product_id = p.product_id
//             ) as avg_rating"),
//             DB::raw("(
//                 SELECT COUNT(*) FROM tbl_product_review r 
//                 WHERE r.product_id = p.product_id
//             ) as total_reviews"),
//             DB::raw("CASE 
//                 WHEN EXISTS (
//                     SELECT 1 FROM tbl_cart c 
//                     WHERE c.product_id = p.product_id 
//                     AND c.user_id = " . ($userId ? intval($userId) : 0) . "
//                 ) THEN 1 ELSE 0 END as isCart"),
//             DB::raw("CASE 
//                 WHEN EXISTS (
//                     SELECT 1 FROM tbl_wishlist w 
//                     WHERE w.product_id = p.product_id 
//                     AND w.user_id = " . ($userId ? intval($userId) : 0) . "
//                 ) THEN 1 ELSE 0 END as isInWishlist")
//         );

//     // 🔍 SEARCH MODE
//     if ($request->flag === "search" && $request->filled("keyword")) {
//         $keyword = "%" . trim($request->keyword) . "%";
//         $query->where(function ($q) use ($keyword) {
//             $q->where("p.product_nm", "LIKE", $keyword)
//                 ->orWhere("p.product_description", "LIKE", $keyword)
//                 ->orWhere("p.product_tag", "LIKE", $keyword);
//         });
//     }

//     // 🔎 FILTER MODE
//     if ($request->flag === "filter") {
//         if ($request->filled("category_id")) {
//             $query->where("p.category_id", $request->category_id);
//         }
//         if ($request->filled("sub_category_id")) {
//             $query->where("p.sub_category_id", $request->sub_category_id);
//         }
//         if ($request->filled("discount")) {
//             $query->where("p.discount", ">=", $request->discount);
//         }
//         if ($request->filled("price_min") && $request->filled("price_max")) {
//             $query->whereRaw("(
//                 SELECT ps.sell_price FROM tbl_product_sell ps 
//                 WHERE ps.product_id = p.product_id AND ps.status = 1
//                 ORDER BY ps.updated_at DESC, ps.created_at DESC, ps.product_sell_id DESC
//                 LIMIT 1
//             ) BETWEEN ? AND ?", [$request->price_min, $request->price_max]);
//         }
//         if ($request->filled("color_id")) {
//             $query->whereRaw("EXISTS (
//                 SELECT 1 FROM tbl_product_sell ps
//                 WHERE ps.product_id = p.product_id 
//                   AND ps.status = 1
//                   AND ps.color_id = ?
//             )", [$request->color_id]);
//         }
//         if ($request->filled("size_id")) {
//             $query->whereRaw("EXISTS (
//                 SELECT 1 FROM tbl_product_sell ps
//                 WHERE ps.product_id = p.product_id 
//                   AND ps.status = 1
//                   AND ps.size_id = ?
//             )", [$request->size_id]);
//         }
//         if ($request->filled("rating")) {
//             $query->whereIn("p.product_id", function ($sub) use ($request) {
//                 $sub->select("product_id")
//                     ->from("tbl_product_review")
//                     ->groupBy("product_id")
//                     ->having(DB::raw("AVG(star)"), ">=", $request->rating);
//             });
//         }
//     }

//     // 📌 CATEGORY MODE (1=boys,2=girls,3=unisex)
//     if ($request->flag === "category" && $request->filled("value")) {
//         $query->where("p.category_id", intval($request->value));
//     }

//     // ✅ Default → return paginated products
//     $products = $query->paginate(10);
//     $products->getCollection()->transform(function ($item) {
//         $item->avg_rating = round($item->avg_rating, 1);
//         return $item;
//     });

//     return response()->json([
//         "status"     => true,
//         "message"    => "Products fetched successfully",
//         "data"       => $products->items(),
//         "pagination" => [
//             "total"        => $products->total(),
//             "per_page"     => $products->perPage(),
//             "current_page" => $products->currentPage(),
//             "last_page"    => $products->lastPage(),
//             "next_page_url"=> $products->nextPageUrl(),
//             "prev_page_url"=> $products->previousPageUrl(),
//         ],
//     ]);
// }

public function getProducts(Request $request)
{
    $request->validate([
        "flag"            => "nullable|in:search,filter,category,home,sub_category",
        "user_id"         => "nullable|exists:tbl_user,user_id",
        "value"           => "nullable", // for category, home area, or sub_category
        "keyword"         => "nullable",
        "category_id"     => "nullable",
        "sub_category_id" => "nullable",
        "discount"        => "nullable",
        "price_min"       => "nullable",
        "price_max"       => "nullable",
        "color_id"        => "nullable",
        "size_id"         => "nullable",
        "rating"          => "nullable|numeric",
    ]);

    $userId = $request->user_id;

    // ------------------------
    // Helper for fetching products by product_live_area (used only for home area)
    $fetchProducts = function ($area, $userId) {
        return DB::table("tbl_product as p")
            ->select(
                "p.product_id",
                "p.product_nm",
                "p.product_description",
                "p.product_tag",
                "p.product_thumbnail_img",
                "p.discount",
                DB::raw("(
                    SELECT ps.product_sell_id FROM tbl_product_sell ps 
                    WHERE ps.product_id = p.product_id AND ps.status = 1
                    ORDER BY ps.updated_at DESC, ps.created_at DESC, ps.product_sell_id DESC
                    LIMIT 1
                ) as product_sell_id"),
                DB::raw("(
                    SELECT ps.sell_price FROM tbl_product_sell ps 
                    WHERE ps.product_id = p.product_id AND ps.status = 1
                    ORDER BY ps.updated_at DESC, ps.created_at DESC, ps.product_sell_id DESC
                    LIMIT 1
                ) as sell_price"),
                DB::raw("(
                    SELECT ps.offer_price FROM tbl_product_sell ps 
                    WHERE ps.product_id = p.product_id AND ps.status = 1
                    ORDER BY ps.updated_at DESC, ps.created_at DESC, ps.product_sell_id DESC
                    LIMIT 1
                ) as offer_price"),
                DB::raw("(
                    SELECT COALESCE(AVG(r.star),0) 
                    FROM tbl_product_review r WHERE r.product_id = p.product_id
                ) as avg_rating"),
                DB::raw("CASE 
                    WHEN EXISTS (
                        SELECT 1 FROM tbl_cart c 
                        WHERE c.product_id=p.product_id 
                        AND c.user_id=" . ($userId ? intval($userId) : 0) . "
                    ) THEN 1 ELSE 0 END as isCart"),
                DB::raw("CASE 
                    WHEN EXISTS (
                        SELECT 1 FROM tbl_wishlist w 
                        WHERE w.product_id=p.product_id 
                        AND w.user_id=" . ($userId ? intval($userId) : 0) . "
                    ) THEN 1 ELSE 0 END as isInWishlist")
            )
            ->where("p.status", 1)
            ->where(function ($q) use ($area) {
                $q->where("p.product_live_area", $area)
                  ->orWhereRaw("FIND_IN_SET(?, p.product_live_area)", [$area]);
            })
            ->get()
            ->map(function ($item) {
                $item->avg_rating = round($item->avg_rating, 1);
                return $item;
            });
    };

    // ------------------------
    // Home area logic (only for value)
    if ($request->flag === "home" && $request->filled("value")) {
        $areaMap = [
            1 => "popular_products",
            2 => "why_children_choose_us",
            3 => "girls_collection",
            4 => "boys_collection",
        ];

        $area = intval($request->value);
        if (!array_key_exists($area, $areaMap)) {
            return response()->json([
                "status"  => false,
                "message" => "Invalid home area value",
            ], 400);
        }

        $products = $fetchProducts($area, $userId);

        return response()->json([
            "status"  => true,
            "message" => ucfirst(str_replace("_", " ", $areaMap[$area])) . " fetched successfully",
            "data"    => [$areaMap[$area] => $products]
        ]);
    }

    // ------------------------
    // Base query for all products / search / filter / category / sub_category
    $query = DB::table("tbl_product as p")
        ->where("p.status", 1)
        ->select(
            "p.product_id",
            "p.product_nm",
            "p.product_description",
            "p.product_tag",
            "p.product_thumbnail_img",
            "p.category_id",
            "p.sub_category_id",
            "p.discount",
            DB::raw("(
                SELECT ps.product_sell_id FROM tbl_product_sell ps 
                WHERE ps.product_id = p.product_id AND ps.status = 1
                ORDER BY ps.updated_at DESC, ps.created_at DESC, ps.product_sell_id DESC
                LIMIT 1
            ) as product_sell_id"),
            DB::raw("(
                SELECT ps.sell_price FROM tbl_product_sell ps 
                WHERE ps.product_id = p.product_id AND ps.status = 1
                ORDER BY ps.updated_at DESC, ps.created_at DESC, ps.product_sell_id DESC
                LIMIT 1
            ) as sell_price"),
            DB::raw("(
                SELECT ps.offer_price FROM tbl_product_sell ps 
                WHERE ps.product_id = p.product_id AND ps.status = 1
                ORDER BY ps.updated_at DESC, ps.created_at DESC, ps.product_sell_id DESC
                LIMIT 1
            ) as offer_price"),
            DB::raw("(
                SELECT COALESCE(AVG(r.star), 0)
                FROM tbl_product_review r WHERE r.product_id = p.product_id
            ) as avg_rating"),
            DB::raw("(
                SELECT COUNT(*) FROM tbl_product_review r 
                WHERE r.product_id = p.product_id
            ) as total_reviews"),
            DB::raw("CASE 
                WHEN EXISTS (
                    SELECT 1 FROM tbl_cart c 
                    WHERE c.product_id = p.product_id 
                    AND c.user_id = " . ($userId ? intval($userId) : 0) . "
                ) THEN 1 ELSE 0 END as isCart"),
            DB::raw("CASE 
                WHEN EXISTS (
                    SELECT 1 FROM tbl_wishlist w 
                    WHERE w.product_id = p.product_id 
                    AND w.user_id = " . ($userId ? intval($userId) : 0) . "
                ) THEN 1 ELSE 0 END as isInWishlist")
        );

    // ------------------------
    // SEARCH
    if ($request->flag === "search" && $request->filled("keyword")) {
        $keyword = "%" . trim($request->keyword) . "%";
        $query->where(function ($q) use ($keyword) {
            $q->where("p.product_nm", "LIKE", $keyword)
              ->orWhere("p.product_description", "LIKE", $keyword)
              ->orWhere("p.product_tag", "LIKE", $keyword);
        });
    }

    // ------------------------
    // FILTER
    if ($request->flag === "filter") {
        if ($request->filled("category_id")) {
            $query->where("p.category_id", $request->category_id);
        }
        if ($request->filled("sub_category_id")) {
            $query->where("p.sub_category_id", $request->sub_category_id);
        }
        if ($request->filled("discount")) {
            $query->where("p.discount", ">=", $request->discount);
        }
        if ($request->filled("price_min") && $request->filled("price_max")) {
            $query->whereRaw("(
                SELECT ps.sell_price FROM tbl_product_sell ps 
                WHERE ps.product_id = p.product_id AND ps.status = 1
                ORDER BY ps.updated_at DESC, ps.created_at DESC, ps.product_sell_id DESC
                LIMIT 1
            ) BETWEEN ? AND ?", [$request->price_min, $request->price_max]);
        }
        if ($request->filled("color_id")) {
            $query->whereRaw("EXISTS (
                SELECT 1 FROM tbl_product_sell ps
                WHERE ps.product_id = p.product_id 
                  AND ps.status = 1
                  AND ps.color_id = ?
            )", [$request->color_id]);
        }
        if ($request->filled("size_id")) {
            $query->whereRaw("EXISTS (
                SELECT 1 FROM tbl_product_sell ps
                WHERE ps.product_id = p.product_id 
                  AND ps.status = 1
                  AND ps.size_id = ?
            )", [$request->size_id]);
        }
    }

    // ------------------------
    // CATEGORY
    if ($request->flag === "category" && $request->filled("value")) {
        $query->where("p.category_id", intval($request->value));
    }

    // ------------------------
    // SUBCATEGORY
    if ($request->flag === "sub_category" && $request->filled("value")) {
        $query->where("p.sub_category_id", intval($request->value));
    }

    // ------------------------
    // RATING FILTER (applies to all flags except home value)
    if ($request->filled("rating")) {
        $rating = floatval($request->rating);
        $query->whereIn("p.product_id", function ($sub) use ($rating) {
            $sub->select("product_id")
                ->from("tbl_product_review")
                ->groupBy("product_id")
                ->havingRaw("AVG(star) >= ?", [$rating]);
        });
    }

    // ------------------------
    // Pagination
    $products = $query->paginate(10);
    $products->getCollection()->transform(function ($item) {
        $item->avg_rating = round($item->avg_rating, 1);
        return $item;
    });

    return response()->json([
        "status"     => true,
        "message"    => "Products fetched successfully",
        "data"       => $products->items(),
        "pagination" => [
            "total"         => $products->total(),
            "per_page"      => $products->perPage(),
            "current_page"  => $products->currentPage(),
            "last_page"     => $products->lastPage(),
            "next_page_url" => $products->nextPageUrl(),
            "prev_page_url" => $products->previousPageUrl(),
        ],
    ]);
}

}