<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\tbl_product_review;
use App\Models\tbl_review_images;
use App\Models\tbl_product;
use App\Models\tbl_user;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class ProductReviewController extends Controller
{
    /**
     * Display the product reviews management page
     */
    public function index()
    {
        // Get counts for tabs
        $counts = [
            'all' => tbl_product_review::count(),
            'pending' => tbl_product_review::where('status', 0)->count(),
            'approved' => tbl_product_review::where('status', 1)->count(),
            'rejected' => tbl_product_review::where('status', 2)->count(),
        ];

        // Get all active products for the add review form
        $products = tbl_product::where('status', 1)
            ->orderBy('product_nm', 'ASC')
            ->get(['product_id', 'product_nm', 'product_cd']);

        return view('admin.product-reviews', compact('counts', 'products'));
    }

    /**
     * Store a new product review from admin
     */
    public function store(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'product_id' => 'required|exists:tbl_product,product_id',
                'name' => 'required|string|max:255',
                'email' => 'required|email|max:255',
                'star' => 'required|integer|min:1|max:5',
                'status' => 'required|in:0,1,2',
                'description' => 'required|string|max:2000',
                'images' => 'nullable|array|max:5',
                'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:2048',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => $validator->errors()->first()
                ], 422);
            }

            $review = tbl_product_review::create([
                'product_id' => $request->product_id,
                'order_id' => 0,
                'user_id' => 0,
                'name' => $request->name,
                'email' => $request->email,
                'star' => $request->star,
                'status' => $request->status,
                'description' => $request->description,
            ]);

            // Handle image uploads
            if ($request->hasFile('images')) {
                $uploadPath = resource_path('assets/upload/review_images');
                if (!is_dir($uploadPath)) {
                    mkdir($uploadPath, 0755, true);
                }

                foreach ($request->file('images') as $index => $image) {
                    $filename = 'review_' . $review->review_id . '_' . time() . '_' . ($index + 1) . '.' . $image->getClientOriginalExtension();
                    $image->move($uploadPath, $filename);

                    tbl_review_images::create([
                        'review_id' => $review->review_id,
                        'image_path' => $filename,
                        'display_order' => $index + 1,
                    ]);
                }
            }

            return response()->json([
                'success' => true,
                'message' => 'Review added successfully!',
                'data' => $review,
            ]);

        } catch (\Exception $e) {
            Log::error('Store Review Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to add review: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get reviews list with filters (AJAX)
     */
    public function getReviews(Request $request)
    {
        try {
            // Log the request for debugging
            Log::info('getReviews called', [
                'status' => $request->get('status', ''),
                'search' => $request->get('search', ''),
                'page' => $request->get('page', 1),
                'per_page' => $request->get('per_page', 25),
            ]);

            $status = $request->get('status', '');
            $search = $request->get('search', '');
            $perPage = $request->get('per_page', 25);
            $page = $request->get('page', 1);

            // Build query
            $query = tbl_product_review::with(['product', 'user', 'images'])
                ->select('tbl_product_review.*');

            // Filter by status
            if ($status !== '') {
                $query->where('tbl_product_review.status', $status);
            }

            // Search filter
            if (!empty($search)) {
                $query->where(function($q) use ($search) {
                    $q->where('tbl_product_review.name', 'like', "%{$search}%")
                      ->orWhere('tbl_product_review.email', 'like', "%{$search}%")
                      ->orWhere('tbl_product_review.description', 'like', "%{$search}%")
                      ->orWhereHas('product', function($pq) use ($search) {
                          $pq->where('product_nm', 'like', "%{$search}%");
                      });
                });
            }

            // Get counts for tabs
            $counts = [
                'all' => tbl_product_review::count(),
                'pending' => tbl_product_review::where('status', 0)->count(),
                'approved' => tbl_product_review::where('status', 1)->count(),
                'rejected' => tbl_product_review::where('status', 2)->count(),
            ];

            Log::info('Counts:', $counts);

            // Paginate
            $reviews = $query->orderBy('tbl_product_review.created_at', 'DESC')
                            ->paginate($perPage);

            Log::info('Reviews fetched', ['count' => $reviews->count(), 'total' => $reviews->total()]);

            // Format data
            $data = [];
            foreach ($reviews as $index => $review) {
                $data[] = [
                    'review_id' => $review->review_id,
                    'product_id' => $review->product_id,
                    'product_name' => $review->product ? $review->product->product_nm : 'N/A',
                    'product_image' => $review->product && $review->product->product_thumbnail_img 
                        ? config('app.url') . 'resources/assets/upload/product_thumbnail_img/' . $review->product->product_thumbnail_img 
                        : null,
                    'customer_name' => $review->name,
                    'customer_email' => $review->email,
                    'rating' => (int) $review->star,
                    'review_text' => $review->description,
                    'review_image' => $review->images->count() > 0 
                        ? config('app.url') . 'resources/assets/upload/review_images/' . $review->images->first()->image_path 
                        : null,
                    'images_count' => $review->images->count(),
                    'all_images' => $review->images->map(function($img) {
                        return config('app.url') . 'resources/assets/upload/review_images/' . $img->image_path;
                    }),
                    'status' => (int) $review->status,
                    'status_text' => $this->getStatusText($review->status),
                    'status_badge' => $this->getStatusBadge($review->status),
                    'date' => $review->created_at->format('d M Y'),
                    'date_time' => $review->created_at->format('d M Y, h:i A'),
                ];
            }

            $response = [
                'success' => true,
                'data' => $data,
                'pagination' => [
                    'total' => $reviews->total(),
                    'per_page' => $reviews->perPage(),
                    'current_page' => $reviews->currentPage(),
                    'last_page' => $reviews->lastPage(),
                    'from' => $reviews->firstItem(),
                    'to' => $reviews->lastItem(),
                ],
                'counts' => $counts,
            ];

            Log::info('Returning response', ['data_count' => count($data)]);

            return response()->json($response);

        } catch (\Exception $e) {
            Log::error('Get Reviews Error: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch reviews: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get single review detail (AJAX)
     */
    public function getReviewDetail($id)
    {
        try {
            // First, try to get the review without relationships
            $review = tbl_product_review::with(['product', 'user', 'images'])
                ->findOrFail($id);

            // Get product price from tbl_product_sell
            $productPrice = null;
            if ($review->product) {
                $priceData = DB::table('tbl_product_sell')
                    ->where('product_id', $review->product_id)
                    ->where('status', 1)
                    ->orderBy('sell_price', 'ASC')
                    ->first();
                
                if ($priceData) {
                    $productPrice = [
                        'sell_price' => $priceData->sell_price,
                        'mrp' => $priceData->offer_price ?? $priceData->sell_price,
                        'discount' => $priceData->offer_price > 0 ? round((($priceData->offer_price - $priceData->sell_price) / $priceData->offer_price) * 100) : 0
                    ];
                }
            }

            // Get category and subcategory separately to avoid relationship issues
            $categoryName = 'N/A';
            $subcategoryName = 'N/A';
            
            if ($review->product) {
                if ($review->product->category_id) {
                    $category = DB::table('tbl_category')
                        ->where('category_id', $review->product->category_id)
                        ->first();
                    if ($category) {
                        $categoryName = $category->category_nm;
                    }
                }
                
                if ($review->product->sub_category_id) {
                    $subcategory = DB::table('tbl_sub_category')
                        ->where('sub_category_id', $review->product->sub_category_id)
                        ->first();
                    if ($subcategory) {
                        $subcategoryName = $subcategory->sub_category_nm;
                    }
                }
            }

            $data = [
                'review_id' => $review->review_id,
                'product' => [
                    'id' => $review->product_id,
                    'name' => $review->product ? $review->product->product_nm : 'N/A',
                    'code' => $review->product ? $review->product->product_cd : 'N/A',
                    'image' => $review->product && $review->product->product_thumbnail_img 
                        ? config('app.url') . 'resources/assets/upload/product_thumbnail_img/' . $review->product->product_thumbnail_img 
                        : null,
                    'category' => $categoryName,
                    'subcategory' => $subcategoryName,
                    'price' => $productPrice,
                    'description' => $review->product ? strip_tags($review->product->product_description) : '',
                ],
                'customer' => [
                    'name' => $review->name,
                    'email' => $review->email,
                    'initial' => strtoupper(substr($review->name, 0, 1)),
                ],
                'rating' => (int) $review->star,
                'review_text' => $review->description,
                'images' => $review->images->map(function($img) {
                    return config('app.url') . 'resources/assets/upload/review_images/' . $img->image_path;
                }),
                'status' => (int) $review->status,
                'status_text' => $this->getStatusText($review->status),
                'date' => $review->created_at->format('d M Y, h:i A'),
            ];

            return response()->json([
                'success' => true,
                'data' => $data,
            ]);

        } catch (\Exception $e) {
            Log::error('Get Review Detail Error: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());
            return response()->json([
                'success' => false,
                'message' => 'Review not found: ' . $e->getMessage()
            ], 404);
        }
    }

    /**
     * Update review status (AJAX)
     */
    public function updateStatus(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'review_id' => 'required|exists:tbl_product_review,review_id',
                'status' => 'required|in:0,1,2',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => $validator->errors()->first()
                ], 422);
            }

            $review = tbl_product_review::findOrFail($request->review_id);
            $review->status = $request->status;
            $review->save();

            $statusText = $this->getStatusText($request->status);

            return response()->json([
                'success' => true,
                'message' => "Review {$statusText} successfully!",
            ]);

        } catch (\Exception $e) {
            Log::error('Update Status Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to update status'
            ], 500);
        }
    }

    /**
     * Delete review (AJAX)
     */
    public function delete($id)
    {
        try {
            $review = tbl_product_review::with('images')->findOrFail($id);

            // Delete review images from storage
            foreach ($review->images as $image) {
                $imagePath = resource_path('assets/upload/review_images/' . $image->image_path);
                if (file_exists($imagePath)) {
                    unlink($imagePath);
                }
            }

            // Delete review (cascade will delete images from DB)
            $review->delete();

            return response()->json([
                'success' => true,
                'message' => 'Review deleted successfully!',
            ]);

        } catch (\Exception $e) {
            Log::error('Delete Review Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete review'
            ], 500);
        }
    }

    /**
     * Bulk approve reviews (AJAX)
     */
    public function bulkApprove(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'review_ids' => 'required|array',
                'review_ids.*' => 'exists:tbl_product_review,review_id',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => $validator->errors()->first()
                ], 422);
            }

            tbl_product_review::whereIn('review_id', $request->review_ids)
                ->update(['status' => 1]);

            return response()->json([
                'success' => true,
                'message' => count($request->review_ids) . ' reviews approved successfully!',
            ]);

        } catch (\Exception $e) {
            Log::error('Bulk Approve Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to approve reviews'
            ], 500);
        }
    }

    /**
     * Bulk reject reviews (AJAX)
     */
    public function bulkReject(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'review_ids' => 'required|array',
                'review_ids.*' => 'exists:tbl_product_review,review_id',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => $validator->errors()->first()
                ], 422);
            }

            tbl_product_review::whereIn('review_id', $request->review_ids)
                ->update(['status' => 2]);

            return response()->json([
                'success' => true,
                'message' => count($request->review_ids) . ' reviews rejected successfully!',
            ]);

        } catch (\Exception $e) {
            Log::error('Bulk Reject Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to reject reviews'
            ], 500);
        }
    }

    /**
     * Get status text
     */
    private function getStatusText($status)
    {
        switch ($status) {
            case 0:
                return 'Pending';
            case 1:
                return 'Approved';
            case 2:
                return 'Rejected';
            default:
                return 'Unknown';
        }
    }

    /**
     * Get status badge HTML
     */
    private function getStatusBadge($status)
    {
        switch ($status) {
            case 0:
                return '<span class="badge bg-warning">Pending</span>';
            case 1:
                return '<span class="badge bg-success">Approved</span>';
            case 2:
                return '<span class="badge bg-danger">Rejected</span>';
            default:
                return '<span class="badge bg-secondary">Unknown</span>';
        }
    }
}
