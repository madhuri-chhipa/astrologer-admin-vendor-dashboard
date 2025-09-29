<?php

use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\UserController;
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
    Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
});
Route::get('/astrologers', fn() => view('astrologerslist'))->name('astrologers')->middleware('auth');
Route::get('/wallet', fn() => view('wallet'))->name('wallet')->middleware('auth');
Route::get('/RTL', fn() => view('RTL'))->name('RTL')->middleware('auth');
Route::get('/profile', fn() => view('account-pages.profile'))->name('profile')->middleware('auth');

// Auth Routes
Route::get('/signin', fn() => view('auth.signin'))->name('signin')->middleware('guest');
Route::post('/signin', [AdminAuthController::class, 'login'])->name('signin.post');
Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout')->middleware('auth');

// Signup disabled since only 1 admin
// Route::get('/signup', fn() => view('account-pages.signup'))->name('signup')->middleware('guest');
