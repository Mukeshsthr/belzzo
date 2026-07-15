<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\GetController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\OrderController;
/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::post('/register', [AuthController::class, 'register']);
Route::post('/verify-otp', [AuthController::class, 'verifyOtp']);
Route::post('/resend-otp', [AuthController::class, 'resendOtp']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/forgot-password', [AuthController::class, 'forgotPassword']);
Route::post('/change-password', [AuthController::class, 'changePassword']);
Route::post('/edit-profile', [AuthController::class, 'editprofile']);

Route::post('/get-user-details', [AuthController::class, 'getUserDetails']);

Route::get('/banners', [GetController::class, 'getBanners']);
Route::post('/home-data', [GetController::class, 'getHomeScreenData']);
Route::post('/search-filter', [GetController::class, "searchFilter"]);
Route::post('/filter-data', [GetController::class, "getFilterData"]);
Route::get('user/addresses', [GetController::class, 'getUserAddresses']);
Route::post('/user/address/add', [GetController::class, 'addUserAddress']);
Route::post('/user/address/update', [GetController::class, 'updateUserAddress']);
Route::post('/user/address/delete', [GetController::class, 'deleteUserAddress']);

Route::post('/add-cart', [ProductController::class, 'addToCart']);
Route::post("/cart/list", [ProductController::class, "getCartData"]);
Route::post("/cart/update", [ProductController::class, "updateCart"]);
Route::post("/cart/remove", [ProductController::class, "removeFromCart"]);
Route::post("/apply-coupon", [ProductController::class, "applyCoupon"]);
Route::post('/orders/history', [ProductController::class, 'getOrderHistory']);
Route::post('/getOrderDetails', [ProductController::class, 'getOrderDetails']);
Route::post('/whishlist', [ProductController::class, 'toggleWishlist']);
Route::get('/wishlist-products', [ProductController::class, 'getWishlist']);
Route::post('product/details', [ProductController::class, 'getProductDetails']);

Route::post('/products', [GetController::class, 'getProducts']);
Route::post("/sub-categories", [GetController::class, "getSubCategories"]);


Route::post("/place-order", [OrderController::class, "order_action"]);
Route::post("/create-razorpay-order", [OrderController::class, "createRazorpayOrder"]);

Route::post('/cancel-order', [OrderController::class, 'cancelOrder']);

Route::post('/get-shipping-charge-pincode',[OrderController::class,'getDelhiveryShippingCharge']);
Route::get('/check-availablity',[OrderController::class,'checkDelhiveryPincode']);
Route::post('/order-tracking',[OrderController::class,'trackShipping']);