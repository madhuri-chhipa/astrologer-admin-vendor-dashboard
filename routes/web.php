<?php

use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AstrologerController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CouponController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\BookingController;
use App\Http\Controllers\Admin\WishlistController;
use App\Http\Controllers\Admin\CartItemController;
use App\Http\Controllers\Admin\PaymentGatewayController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ChangePasswordController;
use Illuminate\Support\Facades\Route;

// Redirect root to signin or dashboard depending on auth
Route::get('/', function () {
    return auth()->check() ? redirect('/dashboard') : redirect('/signin');
});

// Dashboard (protected)
Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard')->middleware('auth');

// Other protected pages
Route::middleware(['auth'])->group(function () {
    Route::get('/change-password', [ChangePasswordController::class, 'index'])->name('change-password');
    Route::post('/change-password', [ChangePasswordController::class, 'update'])->name('change-password.update');
    Route::prefix('users')->name('users.')->group(function () {
        Route::get('/list', [UserController::class, 'index'])->name('list');
        Route::get('/data', [UserController::class, 'getUsersData'])->name('data');
        Route::get('/create', [UserController::class, 'create'])->name('create');
        Route::post('/store', [UserController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [UserController::class, 'edit'])->name('edit');
        Route::put('/update/{id}', [UserController::class, 'update'])->name('update');
        Route::post('/{id}/status', [UserController::class, 'toggleStatus'])
        ->name('toggle-status');
        Route::delete('/{id}', [UserController::class, 'destroy'])
        ->name('destroy');
    });
    
    Route::prefix('astrologers')->name('astrologers.')->group(function () {
        Route::get('/list', [AstrologerController::class, 'index'])->name('list');
        Route::get('/data', [AstrologerController::class, 'getAstrologersData'])->name('data');
        Route::get('/create', [AstrologerController::class, 'create'])->name('create');
        Route::post('/store', [AstrologerController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [AstrologerController::class, 'edit'])->name('edit');
        Route::put('/update/{id}', [AstrologerController::class, 'update'])->name('update');
        Route::post('/{id}/status', [AstrologerController::class, 'toggleStatus'])
        ->name('toggle-status');
        Route::delete('/{id}', [AstrologerController::class, 'destroy'])
        ->name('destroy');
    });

    Route::prefix('categories')->name('categories.')->group(function () {
        Route::get('/list', [CategoryController::class, 'index'])->name('list');
        Route::get('/data', [CategoryController::class, 'getCategoriesData'])->name('data');
        Route::get('/create', [CategoryController::class, 'create'])->name('create');
        Route::post('/store', [CategoryController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [CategoryController::class, 'edit'])->name('edit');
        Route::put('/update/{id}', [CategoryController::class, 'update'])->name('update');
        Route::delete('/delete/{id}', [CategoryController::class, 'destroy'])->name('destroy');
        Route::post('/{id}/status', [CategoryController::class, 'toggleStatus'])
        ->name('toggle-status');
        Route::delete('/{id}', [CategoryController::class, 'destroy'])
        ->name('destroy');
    });

    // Product Routes
    Route::prefix('products')->name('products.')->group(function () {
        Route::get('/list', [ProductController::class, 'index'])->name('list');
        Route::get('/data', [ProductController::class, 'getProductsData'])->name('data');
        Route::get('/create', [ProductController::class, 'create'])->name('create');
        Route::post('/store', [ProductController::class, 'store'])->name('store');
        Route::post('/media/upload', [ProductController::class, 'upload'])
            ->name('media.upload');
        Route::get('/edit/{id}', [ProductController::class, 'edit'])->name('edit');
        Route::put('/update/{id}', [ProductController::class, 'update'])->name('update');
        Route::post('/{id}/status', [ProductController::class, 'toggleStatus'])
        ->name('toggle-status');
        Route::delete('/{id}', [ProductController::class, 'destroy'])->name('destroy');
    });
    // Orders Routes
    Route::prefix('orders')->name('orders.')->group(function () {
        Route::get('/', [OrderController::class, 'index'])->name('list');
        Route::get('/data', [OrderController::class, 'getOrdersData'])->name('data');
        Route::get('/show', [OrderController::class, 'show'])->name('show');
        Route::get('/create', [OrderController::class, 'create'])->name('create');
        Route::post('/store', [OrderController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [OrderController::class, 'edit'])->name('edit');
        Route::put('/update/{id}', [OrderController::class, 'update'])->name('update');
        Route::delete('/{id}', [OrderController::class, 'destroy'])->name('destroy');
    });
    Route::prefix('payment_gateways')->name('payment_gateways.')->group(function () {
        Route::get('/', [PaymentGatewayController::class, 'index'])->name('list');
        Route::get('/create', [PaymentGatewayController::class, 'create'])->name('create');
        Route::post('/store', [PaymentGatewayController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [PaymentGatewayController::class, 'edit'])->name('edit');
        Route::put('/update/{id}', [PaymentGatewayController::class, 'update'])->name('update');
        Route::delete('/{id}', [PaymentGatewayController::class, 'destroy'])->name('destroy');
        Route::post('/{id}/toggle-status', [PaymentGatewayController::class, 'toggleStatus'])->name('toggleStatus');
    });
    // Coupons Routes
    Route::prefix('coupons')->name('coupons.')->group(function () {
        Route::get('/', [CouponController::class, 'index'])->name('list');
        Route::get('/data', [CouponController::class, 'getCouponsData'])->name('data');
        Route::get('/create', [CouponController::class, 'create'])->name('create');
        Route::post('/store', [CouponController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [CouponController::class, 'edit'])->name('edit');
        Route::put('/update/{id}', [CouponController::class, 'update'])->name('update');
        Route::delete('/{id}', [CouponController::class, 'destroy'])->name('destroy');
        Route::post('/validate', [CouponController::class, 'validateCoupon'])->name('validate');
    });
    Route::prefix('bookings')->name('bookings.')->group(function () {
        Route::get('/', [BookingController::class, 'index'])->name('list');
        Route::get('/data', [BookingController::class, 'getBookingsData'])->name('data');
        Route::get('/show', [BookingController::class, 'show'])->name('show');
        Route::get('/create', [BookingController::class, 'create'])->name('create');
        Route::post('/store', [BookingController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [BookingController::class, 'edit'])->name('edit');
        Route::put('/update/{id}', [BookingController::class, 'update'])->name('update');
        Route::delete('/{id}', [BookingController::class, 'destroy'])->name('destroy');
        Route::get('/available-slots', [BookingController::class, 'getAvailableSlots']);
    });
    Route::prefix('wishlists')->name('wishlists.')->group(function () {
        Route::get('/', [WishlistController::class, 'index'])->name('list');
        Route::get('/data', [WishlistController::class, 'getWishlistsData'])->name('data');
        Route::get('/show', [WishlistController::class, 'show'])->name('show');
    });
    Route::prefix('cartitems')->name('cartitems.')->group(function () {
        Route::get('/', [CartItemController::class, 'index'])->name('list');
        Route::get('/data', [CartItemController::class, 'getCartItemsData'])->name('data');
        Route::get('/show', [CartItemController::class, 'show'])->name('show');
    });
});

// Auth Routes
Route::get('/signin', fn() => view('auth.signin'))->name('signin')->middleware('guest');
Route::post('/signin', [AdminAuthController::class, 'login'])->name('signin.post');
Route::get('/verify-otp', fn() => view('auth.verify-otp'))->name('verify-otp-view')->middleware('guest');
Route::post('/verify-otp', [AdminAuthController::class, 'verifyOtp'])->name('verify-otp')->middleware('guest');
// ---- Forgot Password Flow ----
Route::middleware('guest')->group(function () {
    // Step 1: Show forgot password form
    Route::get('/forgot-password', [ForgotPasswordController::class, 'showForgotForm'])
        ->name('password.request');

    // Step 2: Send OTP to email
    Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetOtp'])
        ->name('password.email');

    // Step 3: Show OTP verification form
    Route::get('/verify-reset-otp', [ForgotPasswordController::class, 'showVerifyOtpForm'])
        ->name('password.verifyOtp');

    // Step 4: Verify OTP
    Route::post('/verify-reset-otp', [ForgotPasswordController::class, 'verifyOtp'])
        ->name('password.verifyOtp.post');

    // Step 5: Show reset password form
    Route::get('/reset-password', [ForgotPasswordController::class, 'showResetForm'])
        ->name('password.resetForm');

    // Step 6: Update password
    Route::post('/reset-password', [ForgotPasswordController::class, 'resetPassword'])
        ->name('password.update');
});
Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout')->middleware('auth');
