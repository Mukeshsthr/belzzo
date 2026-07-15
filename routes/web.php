

<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WebsiteController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminActionController;
use App\Http\Controllers\WebsiteActionController;
use App\Http\Controllers\AccessoriesController;
use App\Http\Controllers\ContactController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/cache-clear', function () {
  $exitCode = Artisan::call('cache:clear');
  $exitCode2 = Artisan::call('route:clear');
  $exitCode3 = Artisan::call('view:clear');
  $exitCode4 = Artisan::call('config:cache');
  $exitCode5 = Artisan::call('config:clear');
  return 'All cache cleared';
});



Route::get('/privacy-policy', function () {

  return view('privacy');
})->name('privacy');


Route::get('/cancellation-policy', function () {

  return view('cancellation');
})->name('cancellation');

Route::view('/shipping-policy', 'shipping')->name('shipping');


Route::get('/term-and-conditions', function () {

  return view('term');
})->name('term');

Route::post('/chatbot/order-status', [\App\Http\Controllers\ChatbotController::class, 'getOrderStatus']);
Route::get('/chatbot/offers', [\App\Http\Controllers\ChatbotController::class, 'getOffers']);

Route::get('/login', [WebsiteController::class, 'login'])->name('login');
Route::get('/registration', [WebsiteController::class, 'registration']);

// Serve feature images from resources folder
Route::get('/resources/assets/upload/features/{filename}', [AdminController::class, 'serveFeatureImage'])->name('features.image.public');

// Serve video thumbnail images from resources folder
Route::get('/resources/assets/upload/video_thumbnail/{filename}', [AdminController::class, 'serveVideoThumbnail'])->name('video.thumbnail.public');

// Serve video files from resources folder
Route::get('/resources/assets/upload/videos/{filename}', [AdminController::class, 'serveVideo'])->name('video.file.public');

// Serve review images from resources folder
Route::get('/resources/assets/upload/review_images/{filename}', [AdminController::class, 'serveReviewImage'])->name('review.image.public');

// Serve blog images from resources folder
Route::get('/resources/assets/upload/blog_img/{filename}', [AdminController::class, 'serveBlogImage'])->name('blog.image.public');

// Serve impact images from resources folder
Route::get('/resources/assets/upload/impact_img/{filename}', [AdminController::class, 'serveImpactImage'])->name('impact.image.public');

Route::get('/', [WebsiteController::class, 'index'])->name('home');
Route::get('/home', [WebsiteController::class, 'index']);

Route::get('/about-us', [WebsiteController::class, 'about_us']);
Route::get('/blog', [WebsiteController::class, 'blog']);
Route::get('/impact', [WebsiteController::class, 'impact'])->name('impact.list');
Route::get('/product-details/{product_nm}', [WebsiteController::class, 'product_details']);


Route::get('/blog-view/{id}', [WebsiteController::class, 'blog_view'])->name('blog.view');
Route::get('/impact-view/{id}', [WebsiteController::class, 'impact_view'])->name('impact.view');
Route::get('/contact-us', [WebsiteController::class, 'contact_us'])->name('contact_us');
Route::post('/contact-inquiry', [ContactController::class, 'submit'])->name('contact.submit');


Route::get('/shop', [WebsiteController::class, 'shop']);
Route::get('/wishlist', [WebsiteController::class, 'wishlist']);

// Accessories page
Route::get('/accessories', [AccessoriesController::class, 'index'])->name('accessories');
Route::get('/accessories/{slug}', [AccessoriesController::class, 'show'])->name('accessories.show');

Route::get('/cart', [WebsiteController::class, 'cart']);
Route::get('/checkout/{coupon_code}/{user_id}', [WebsiteController::class, 'checkout']);

Route::get('/forget-password', [WebsiteController::class, 'forget_password']);

Route::get('/otp-verify/{id}/{current_register}', [WebsiteController::class, 'otp_verify']);

Route::get('/product-detail', [WebsiteController::class, 'product_details']);
Route::get('/search-suggestions', [WebsiteController::class, 'searchSuggestions']);
Route::get('/not-found', [WebsiteController::class, 'not_found']);
Route::get('/order-success/{token}', [WebsiteController::class, 'order_success']);


Route::get('/logout', [WebsiteController::class, 'logout']);

Route::post('/resend-otp', [WebsiteActionController::class, 'resendOtp'])->name('resend.otp');


// Website Route Action
Route::post('/login-action', [WebsiteActionController::class, 'login_action']);
Route::post('/register-action', [WebsiteActionController::class, 'register_action']);
Route::post('/forgot-password-send-otp', [WebsiteActionController::class, 'forgot_password_send_otp'])->name('forgot.password.send.otp');
Route::post('/forgot-password-verify-otp', [WebsiteActionController::class, 'forgot_password_verify_otp'])->name('forgot.password.verify.otp');
Route::post('/forgot-password-reset', [WebsiteActionController::class, 'forgot_password_reset'])->name('forgot.password.reset');
Route::post('/otp-verify-action', [WebsiteActionController::class, 'otp_verify_action']);
Route::post('/add-to-cart-action', [WebsiteActionController::class, 'add_to_cart_action']);
Route::post('/add-to-wishlist-action', [WebsiteActionController::class, 'add_to_wishlist_action']);
Route::post('/product-rating-action', [WebsiteActionController::class, 'product_rating_action']);
Route::post('/order-action', [WebsiteActionController::class, 'order_action']);
Route::post('/manage-product-action', [WebsiteActionController::class, 'manage_product_action']);
Route::post('/order-cancel-action', [DashboardController::class, 'order_cancel_action']);
Route::post('/return-replace-action', [DashboardController::class, 'return_replace_action']);

Route::post('/profile-action', [DashboardController::class, 'profile_action']);
Route::post('/billing-shipping-action', [DashboardController::class, 'billing_shipping_action']);
Route::post('/coupon-code-action', [WebsiteActionController::class, 'coupon_code_action']);
Route::post('/remove-coupon-action', [WebsiteActionController::class, 'remove_coupon_action']);
Route::post('/get-applied-coupon', [WebsiteActionController::class, 'get_applied_coupon']);

Route::post('/load-more-products', [WebsiteActionController::class, 'loadMoreProductData']);

Route::post('/create-razorpay-order', [WebsiteActionController::class, 'createRazorpayOrder']);

// Pincode Check Route
Route::post('/check-pincode', [WebsiteActionController::class, 'checkPincode']);

// Calculate Shipping Charges Route
Route::post('/calculate-shipping', [WebsiteActionController::class, 'calculateShipping']);

// Calculate GST breakup for checkout
Route::post('/calculate-gst', [WebsiteActionController::class, 'calculateGst']);

// Check Pincode Serviceability Route (separate from shipping calculation)
Route::post('/check-pincode-serviceability', [WebsiteActionController::class, 'checkPincodeServiceability']);

// Load More Reviews Route
Route::post('/load-more-reviews', [WebsiteActionController::class, 'loadMoreReviews']);

// Review Detail Route
Route::get('/review-detail/{id}', [WebsiteActionController::class, 'getReviewDetail']);




Route::middleware(['websitechecksession'])->group(function () {
    Route::get('/my-order/invoice/{id}', [\App\Http\Controllers\InvoiceController::class, 'customerPreview']);
    Route::get('/my-order/invoice-download/{id}', [\App\Http\Controllers\InvoiceController::class, 'customerDownload']);
});

Route::group(["prefix" => "dashboard"], function () {
  Route::middleware(['websitechecksession'])->group(function () {
    Route::get('/home', [DashboardController::class, 'dashboard']);
    Route::get('/address', [DashboardController::class, 'address']);

    Route::get('/add-billing-address', [DashboardController::class, 'add_billing_address']);
    Route::get('/add-shipping-address', [DashboardController::class, 'add_shipping_address']);


    Route::get('/edit-billing-address/{id}', [DashboardController::class, 'edit_billing_address']);
    Route::get('/edit-shipping-address/{id}', [DashboardController::class, 'edit_shipping_address']);

    Route::get('/cancellation-request/{order_id}', [DashboardController::class, 'cancellation_requests']);
    Route::get('/order-details/{order_typ}/{order_id}', [DashboardController::class, 'order_details']);

    Route::get('/orders', [DashboardController::class, 'orders']);
    Route::get('/profile', [DashboardController::class, 'profile']);
    Route::get('/return-request-detail/{order_typ}/{order_id}', [DashboardController::class, 'return_request_detail']);
    Route::get('/return-request', [DashboardController::class, 'return_request']);

    Route::get('/capture-image/{order_id}', [DashboardController::class, 'capture_image']);
  });
});



Route::group(["prefix" => "admin"], function () {

  Route::get('/login', [AdminController::class, 'login']);

  Route::middleware(['checksession', 'checkuserrole'])->group(function () {
    Route::get('/home', [AdminController::class, 'dashboard'])->name('admin.home');
    Route::get('/about', [AdminController::class, 'about'])->name('admin.about');

    Route::post('/return-orders-action', [AdminActionController::class, 'return_orders_action']);
    Route::post('/orders-by-tracking-action', [AdminActionController::class, 'orders_by_tracking_action']);

    // Admin AJAX: orders filtered by tracking status (GET aliases — may fail on some IIS setups)
    Route::get('/orders/by-tracking', [AdminController::class, 'ordersByTracking']);
    Route::get('/orders/returns', [AdminController::class, 'returnOrders']);
    Route::get('/return-orders', [AdminController::class, 'returnOrders'])->name('admin.return-orders');
    Route::get('/orders-by-tracking', [AdminController::class, 'ordersByTracking'])->name('admin.orders-by-tracking');
    Route::post('/sync-delivery-status', [AdminController::class, 'syncDeliveryStatus']);
    Route::post('/sync-return-status', [AdminController::class, 'syncReturnStatus']);
    Route::get('/return-to-seller/orders', [AdminController::class, 'returnToSellerOrders'])->name('return-to-seller.orders');
    Route::post('/return-to-seller/sync', [AdminController::class, 'syncReturnToSeller'])->name('return-to-seller.sync');

    Route::get('/add-purchase-return', [AdminController::class, 'add_purchase_return'])->name('admin.add-purchase-return');
    Route::get('/add-staff', [AdminController::class, 'add_staff'])->name('admin.add-staff');
    Route::get('/edit-staff/{id}', [AdminController::class, 'edit_staff'])->name('admin.edit-staff');


    Route::get('/add-stock/{id}', [AdminController::class, 'add_stock'])->name('admin.add-stock');
    Route::get('/banner', [AdminController::class, 'banner'])->name('admin.banner');
    Route::get('/blog', [AdminController::class, 'blog'])->name('admin.blog');
    Route::get('/impact', [AdminController::class, 'impact'])->name('admin.impact');
    Route::get('/cancellation-requests', [AdminController::class, 'cancellation_requests'])->name('admin.cancellation-requests');
    Route::get('/category', [AdminController::class, 'category'])->name('admin.category');
    Route::get('/color', [AdminController::class, 'color'])->name('admin.color');
    Route::get('/coupon-code', [AdminController::class, 'coupon_code'])->name('admin.coupon-code');
    Route::get('/customer-profile-billing-address/{user_id}', [AdminController::class, 'customer_profile_billing_address'])->name('admin.customer-profile-billing-address');
    Route::get('/customer-profile-security', [AdminController::class, 'customer_profile_security'])->name('admin.customer-profile-security');
    Route::get('/customer-profile/{user_id}', [AdminController::class, 'customer_profile'])->name('admin.customer-profile');
    Route::get('/customer-orders/{user_id}', [AdminController::class, 'customer_orders'])->name('admin.customer-orders');

    Route::get('/manage-customer', [AdminController::class, 'manage_customer'])->name('admin.manage-customer');
    Route::get('/manage-order', [AdminController::class, 'manage_order'])->name('admin.manage-order');
    Route::get('/return-to-seller', [AdminController::class, 'return_to_seller'])->name('admin.return-to-seller');
    Route::get('/market-place-sell-product-list', [AdminController::class, 'market_place_sell_product_list'])->name('admin.market-place-sell-product-list');
    Route::get('/market-place', [AdminController::class, 'market_place'])->name('admin.market-place');
    Route::get('/notification', [AdminController::class, 'notification'])->name('admin.notification');
    Route::get('/payment-history', [AdminController::class, 'payment_history'])->name('admin.payment-history');
    Route::get('/permission', [AdminController::class, 'permission'])->name('admin.permission');
    Route::get('/product-more-info/{product_id}', [AdminController::class, 'product_more_info'])->name('admin.product-more-info');
    Route::get('/published-stock/{product_id}', [AdminController::class, 'published_stock'])->name('admin.published-stock');
    Route::get('/purchase-return', [AdminController::class, 'purchase_return'])->name('admin.purchase-return');
    Route::get('/role', [AdminController::class, 'role'])->name('admin.role');
    Route::get('/add-role', [AdminController::class, 'add_role'])->name('admin.add-role');
    Route::get('/edit-role/{id}', [AdminController::class, 'edit_role'])->name('admin.edit-role');
    Route::get('/sales-replacement', [AdminController::class, 'sales_replacement'])->name('admin.sales-replacement');
    Route::get('/sales-return', [AdminController::class, 'sales_return'])->name('admin.sales-return');
    Route::get('/sell-product-market-place/{product_id}', [AdminController::class, 'sell_product_market_place'])->name('admin.sell-product-market-place');
    Route::get('/seo-page', [AdminController::class, 'seo_page'])->name('admin.seo-page');
    Route::get('/cart-products', [AdminController::class, 'cart_products'])->name('admin.cart-products');
    Route::get('/size', [AdminController::class, 'size'])->name('admin.size');
    Route::get('/staff-list', [AdminController::class, 'staff_list'])->name('admin.staff-list');
    Route::get('/stock-history-details/{invoice_no}', [AdminController::class, 'stock_history_details'])->name('admin.stock-history-details');
    Route::get('/stock-history/{product_id}', [AdminController::class, 'stock_history'])->name('admin.stock-history');
    Route::get('/stock-purchases', [AdminController::class, 'stock_purchases'])->name('admin.stock-purchases');
    Route::get('/stock', [AdminController::class, 'stock'])->name('admin.stock');
    Route::get('/sub-category', [AdminController::class, 'sub_category'])->name('admin.sub-category');
    Route::get('/testimonial', [AdminController::class, 'testimonial'])->name('admin.testimonial');
    Route::get('/shop-videos', [AdminController::class, 'shopVideos'])->name('admin.shop-videos');
    
    // Product Reviews Routes - New Dedicated Controller
    Route::get('/product-reviews', [\App\Http\Controllers\ProductReviewController::class, 'index'])->name('admin.product-reviews');
    Route::get('/reviews/list', [\App\Http\Controllers\ProductReviewController::class, 'getReviews'])->name('admin.reviews.list');
    Route::get('/reviews/detail/{id}', [\App\Http\Controllers\ProductReviewController::class, 'getReviewDetail'])->name('admin.reviews.detail');
    Route::post('/reviews/store', [\App\Http\Controllers\ProductReviewController::class, 'store'])->name('admin.reviews.store');
    Route::post('/reviews/status-update', [\App\Http\Controllers\ProductReviewController::class, 'updateStatus'])->name('admin.reviews.status-update');
    Route::delete('/reviews/{id}', [\App\Http\Controllers\ProductReviewController::class, 'delete'])->name('admin.reviews.delete');
    Route::post('/reviews/bulk-approve', [\App\Http\Controllers\ProductReviewController::class, 'bulkApprove'])->name('admin.reviews.bulk-approve');
    Route::post('/reviews/bulk-reject', [\App\Http\Controllers\ProductReviewController::class, 'bulkReject'])->name('admin.reviews.bulk-reject');
    
    Route::get('/product-reviews-data', [AdminController::class, 'getProductReviewsData'])->name('admin.product-reviews-data');
    Route::get('/product-review-detail/{id}', [AdminController::class, 'getProductReviewDetail'])->name('admin.product-review-detail');
    Route::get('/users', [AdminController::class, 'users'])->name('admin.users');
    Route::get('/vender', [AdminController::class, 'vender'])->name('admin.vender');
    Route::get('/view-cancel', [AdminController::class, 'view_cancel'])->name('admin.view-cancel');
    Route::get('/view-order/{type}/{id}', [AdminController::class, 'view_order'])->name('admin.view-order');
    Route::get('/order/invoice/{id}', [\App\Http\Controllers\InvoiceController::class, 'adminPreview']);
    Route::get('/order/invoice-download/{id}', [\App\Http\Controllers\InvoiceController::class, 'adminDownload']);
    Route::get('/view-replacement', [AdminController::class, 'view_replacement'])->name('admin.view-replacement');
    Route::get('/view-return', [AdminController::class, 'view_return'])->name('admin.view-return');
    Route::get('/website-setting', [AdminController::class, 'webiste_setting'])->name('admin.website-setting');
    Route::get('/content-management', [AdminController::class, 'contentManagement'])->name('admin.content-management');
    Route::get('/hero-banner', [AdminController::class, 'hero_banner'])->name('admin.hero-banner');
    Route::get('/features/image/{filename}', [AdminController::class, 'serveFeatureImage'])->name('features.image');
    Route::get('/logout', [AdminController::class, 'logout']);
    Route::post('/role-permission-action', [AdminActionController::class, 'role_permission_action']);
    Route::post('/category-action', [AdminActionController::class, 'category_action']);
    Route::post('/sub-category-action', [AdminActionController::class, 'sub_category_action']);
    Route::post('/size-action', [AdminActionController::class, 'size_action']);
    Route::post('/color-action', [AdminActionController::class, 'color_action']);
    Route::post('/market-place-action', [AdminActionController::class, 'market_place_action']);

    Route::post('/coupon-code-action', [AdminActionController::class, 'coupon_code_action']);

    Route::post('/vender-action', [AdminActionController::class, 'vender_action']);
    Route::post('/add-stock-action', [AdminActionController::class, 'add_stock_action']);

    Route::post('/order-action', [AdminActionController::class, 'order_action']);
    Route::post('/cancel-order-action', [AdminActionController::class, 'cancel_action']);


    Route::post('/product-add-action', [AdminActionController::class, 'product_add_action']);
    Route::post('/manage-stock-action', [AdminActionController::class, 'manage_stock_action']);
    Route::post('/cancellation-requests-action', [AdminActionController::class, 'cancellation_requests_action']);
    Route::post('/return-to-seller-action', [AdminActionController::class, 'return_to_seller_action']);
    Route::post('/admin-get-payment-info', [AdminActionController::class, 'get_payment_info']);
    Route::post('/admin-issue-refund', [AdminActionController::class, 'issue_refund_action_admin']);
    Route::post('/payment-history-action', [AdminActionController::class, 'payment_history_action']);

    Route::post('/order-return-request-action', [AdminActionController::class, 'order_return_request_action']);
    Route::post('/order-replacment-request-action', [AdminActionController::class, 'order_replacment_request_action']);

    Route::get('/order-payment-history', [AdminActionController::class, 'paymentHistory'])
      ->name('order.payment.history');

    Route::post('/stock-history-action', [AdminActionController::class, 'stock_history_action']);

    Route::post('/customer-profile-action', [AdminActionController::class, 'customer_profile_action']);

    Route::post('/cart-action', [AdminActionController::class, 'cart_action']);

    Route::post('/staff-action', [AdminActionController::class, 'staff_action']);

    Route::post('/market-place-order-action', [AdminActionController::class, 'market_place_order_action']);

    Route::post('/page-seo-action', [AdminActionController::class, 'page_seo_action']);
    Route::post('/about-action', [AdminActionController::class, 'about_action'])->name('admin.about-action');
    Route::post('/banner-action', [AdminActionController::class, 'banner_action']);
    Route::post('/setting-action', [AdminActionController::class, 'setting_action']);
    Route::post('/testimonial-action', [AdminActionController::class, 'testimonial_action']);
    Route::post('/shop-videos-action', [AdminActionController::class, 'shop_videos_action']);
    Route::post('/product-review-action', [AdminActionController::class, 'product_review_action']);
    Route::post('/purchase-return-action', [AdminActionController::class, 'purchase_return_action']);

    Route::post('/low-stock-alert-action', [AdminActionController::class, 'low_stock_alert_action']);

    Route::post('/blog-action', [AdminActionController::class, 'blog_action']);
    Route::post('/impact-action', [AdminActionController::class, 'impact_action']);
    Route::post('/content-management-update', [AdminActionController::class, 'updateContentManagement'])->name('admin.content-management.update');
    Route::post('/hero-banner-action', [AdminActionController::class, 'hero_banner_action'])->name('admin.hero-banner.action');
    Route::get('/accessories', [AdminController::class, 'accessories'])->name('admin.accessories');
    Route::post('/accessory-action', [AdminActionController::class, 'accessory_action']);

    // Sync return shipment status from Delhivery on demand (admin view-order page)
    Route::get('/sync-return-status/{order_id}', [AdminActionController::class, 'syncReturnStatus']);
    
  });

  Route::get('/not-authorized', [AdminController::class, 'not_authorized']);

  // Action Routes
  Route::post('login-action', [AdminActionController::class, 'login']);
});

// Delhivery webhook for return/reverse-pickup status updates (no CSRF, no auth middleware)
Route::post('/webhook/delhivery-return', [AdminActionController::class, 'delhiveryReturnWebhook']);

// Fallback route for unmatched URLs -> show custom 404 page
Route::fallback(function () {
  return response()->view('not-found', [], 404);
});
