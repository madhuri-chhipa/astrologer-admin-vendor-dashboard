<?php

use App\Http\Controllers\Api\CouponController;
use App\Http\Controllers\Api\BookingController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\AstrologerController;
use App\Http\Controllers\Api\CartController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\ChatController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\PaymentGatewayController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\WishlistController;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->group(function () {   // OTP step
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/verify-otp', [AuthController::class, 'verifyOtp']); // Issue JWT
    Route::post('/signup', [AuthController::class, 'signup']);
    Route::post('/verify-signup-otp', [AuthController::class, 'verifySignupOtp']);
    Route::post('/resend-otp', [AuthController::class, 'resendOtp']);
    Route::middleware('auth:api')->post('/logout', [AuthController::class, 'logout']);
    Route::post('/get-data', [AuthController::class, 'getData']);
});

Route::post('/astrologers/update', [AstrologerController::class, 'update']);
Route::post('/astrologers/change-password', [AstrologerController::class, 'changePassword']);
Route::post('/user/update', [UserController::class, 'updateProfile']);
Route::post('/user/change-password', [UserController::class, 'changePassword']);
// Accept GET or POST
Route::match(['get', 'post'], 'products', [ProductController::class, 'index']);
Route::post('/product/single', [ProductController::class, 'getSingleProduct']);
Route::get('/categories', [CategoryController::class, 'index']);
Route::get('/categories/{category}/subcategories', [CategoryController::class, 'subcategories']);

Route::prefix('cart')->group(function () {
    Route::get('/', [CartController::class, 'index']); // get cart - user or guest (needs X-Session-ID)
    Route::post('/add', [CartController::class, 'add']);
    Route::put('/update/{id}', [CartController::class, 'update']);
    Route::delete('/remove/{id}', [CartController::class, 'destroy']);
    Route::post('/clear', [CartController::class, 'clear']);
    // merge endpoint requires auth
    Route::middleware('auth:api')->post('/merge', [CartController::class, 'merge']);
});
Route::middleware('auth:api')->post('/checkout', [OrderController::class, 'store']);
Route::middleware('auth:api')->group(function () {
    Route::get('/wishlist', [WishlistController::class, 'index']);
    Route::post('/wishlist/add', [WishlistController::class, 'add']);
    Route::post('/wishlist/remove', [WishlistController::class, 'remove']);
});
Route::middleware('auth:api')->get('/payment-gateways', [PaymentGatewayController::class, 'index']);
Route::get('/bookings/available-slots', [BookingController::class, 'getAvailableSlots']);
Route::post('/bookings', [BookingController::class, 'store']);
Route::get('/users', [UserController::class, 'index']); // returns users list
Route::get('/astrologers', [AstrologerController::class, 'index']); // returns astrologers list
Route::middleware('auth:api')->post('/apply-coupon', [CouponController::class, 'validateCoupon']);
Route::get('/chat/messages', [ChatController::class, 'fetchMessages']);
Route::post('/chat/send', [ChatController::class, 'sendMessage']);
Route::get('/chat/conversations', [ChatController::class, 'conversations']);
Route::get('/chat/unseen-count', [ChatController::class, 'unseenCount']);
Route::post('/chat/mark-seen', [ChatController::class, 'markSeen']);
