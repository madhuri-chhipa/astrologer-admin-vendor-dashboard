<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\AstrologerController;
use App\Http\Controllers\Api\UserController;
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
