<?php

use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AstrologerController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CouponController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\BookingController;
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
    Route::get('/users', [UserController::class, 'index'])->name('users');
    Route::get('/users/data', [UserController::class, 'getUsersData'])->name('users.data');

    Route::get('/users', fn() => view('users.list'))->name('users.index');
    Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::get('/users/{id}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{id}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
    Route::get('/astrologers', fn() => view('astrologers.list'))->name('astrologers.index');
    Route::get('/astrologers/create', [AstrologerController::class, 'create'])->name('astrologers.create');
    Route::post('/astrologers', [AstrologerController::class, 'store'])->name('astrologers.store');
    Route::get('/astrologers/{id}/edit', [AstrologerController::class, 'edit'])->name('astrologers.edit');
    Route::put('/astrologers/{id}', [AstrologerController::class, 'update'])->name('astrologers.update');

    Route::prefix('categories')->group(function () {
        Route::get('/', [CategoryController::class, 'index'])->name('categories.index');
        Route::get('/create', [CategoryController::class, 'create'])->name('categories.create');
        Route::post('/store', [CategoryController::class, 'store'])->name('categories.store');
        Route::get('/edit/{id}', [CategoryController::class, 'edit'])->name('categories.edit');
        Route::put('/update/{id}', [CategoryController::class, 'update'])->name('categories.update');
        Route::delete('/delete/{id}', [CategoryController::class, 'destroy'])->name('categories.destroy');
    });
    // Product Routes
    Route::prefix('products')->group(function () {
        Route::get('/', [ProductController::class, 'index'])->name('products.index');
        Route::get('/create', [ProductController::class, 'create'])->name('products.create');
        Route::post('/store', [ProductController::class, 'store'])->name('products.store');
        Route::post('/media/upload', [ProductController::class, 'upload'])
            ->name('products.media.upload');
        Route::get('/edit/{id}', [ProductController::class, 'edit'])->name('products.edit');
        Route::put('/update/{id}', [ProductController::class, 'update'])->name('products.update');
        Route::delete('/delete/{id}', [ProductController::class, 'destroy'])->name('products.destroy');
    });
    // Orders Routes
    Route::prefix('orders')->group(function () {
        Route::get('/', [OrderController::class, 'index'])->name('orders.index');
        Route::get('/create', [OrderController::class, 'create'])->name('orders.create');
        Route::post('/store', [OrderController::class, 'store'])->name('orders.store');
        Route::get('/edit/{id}', [OrderController::class, 'edit'])->name('orders.edit');
        Route::put('/update/{id}', [OrderController::class, 'update'])->name('orders.update');
        Route::delete('/delete/{id}', [OrderController::class, 'destroy'])->name('orders.destroy');
    });
    Route::prefix('payment_gateways')->group(function () {
        Route::get('/', [PaymentGatewayController::class, 'index'])->name('payment_gateways.index');
        Route::get('/create', [PaymentGatewayController::class, 'create'])->name('payment_gateways.create');
        Route::post('/store', [PaymentGatewayController::class, 'store'])->name('payment_gateways.store');
        Route::get('/edit/{id}', [PaymentGatewayController::class, 'edit'])->name('payment_gateways.edit');
        Route::put('/update/{id}', [PaymentGatewayController::class, 'update'])->name('payment_gateways.update');
        Route::delete('/delete/{id}', [PaymentGatewayController::class, 'destroy'])->name('payment_gateways.destroy');
        Route::post('/{id}/toggle-status', [PaymentGatewayController::class, 'toggleStatus'])->name('payment_gateways.toggleStatus');
    });
    // Coupons Routes
    Route::prefix('coupons')->group(function () {
        Route::get('/', [CouponController::class, 'index'])->name('coupons.index');
        Route::get('/create', [CouponController::class, 'create'])->name('coupons.create');
        Route::post('/store', [CouponController::class, 'store'])->name('coupons.store');
        Route::get('/edit/{id}', [CouponController::class, 'edit'])->name('coupons.edit');
        Route::put('/update/{id}', [CouponController::class, 'update'])->name('coupons.update');
        Route::delete('/delete/{id}', [CouponController::class, 'destroy'])->name('coupons.destroy');
        Route::post('/validate', [CouponController::class, 'validateCoupon'])->name('coupons.validate');
    });
    Route::prefix('bookings')->group(function () {
        Route::get('/', [BookingController::class, 'index'])->name('bookings.index');
        Route::get('/create', [BookingController::class, 'create'])->name('bookings.create');
        Route::post('/store', [BookingController::class, 'store'])->name('bookings.store');
        Route::get('/edit/{id}', [BookingController::class, 'edit'])->name('bookings.edit');
        Route::put('/update/{id}', [BookingController::class, 'update'])->name('bookings.update');
        Route::delete('/delete/{id}', [BookingController::class, 'destroy'])->name('bookings.destroy');
        Route::get('/available-slots', [BookingController::class, 'getAvailableSlots']);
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
