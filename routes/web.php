<?php

use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AstrologerController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CouponController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ProductController;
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
    Route::get('/users', [UserController::class, 'index'])->name('users');
    Route::get('/users/data', [UserController::class, 'getUsersData'])->name('users.data');

    Route::get('/users', fn() => view('users.list'))->name('users.index');
    Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::get('/users/{id}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{id}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
    Route::get('/astrologers', fn() => view('astrologers.list'))->name('astrologers.list');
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
});
Route::get('/wallet', fn() => view('wallet'))->name('wallet')->middleware('auth');
Route::get('/RTL', fn() => view('RTL'))->name('RTL')->middleware('auth');
Route::get('/profile', fn() => view('account-pages.profile'))->name('profile')->middleware('auth');

// Auth Routes
Route::get('/signin', fn() => view('auth.signin'))->name('signin')->middleware('guest');
Route::post('/signin', [AdminAuthController::class, 'login'])->name('signin.post');
Route::get('/verify-otp', fn() => view('auth.verify-otp'))->name('verify-otp-view')->middleware('guest');
Route::post('/verify-otp', [AdminAuthController::class, 'verifyOtp'])->name('verify-otp')->middleware('guest');
Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout')->middleware('auth');

// Signup disabled since only 1 admin
// Route::get('/signup', fn() => view('account-pages.signup'))->name('signup')->middleware('guest');
