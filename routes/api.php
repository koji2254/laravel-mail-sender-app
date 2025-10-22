<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;

Route::middleware('auth:sanctum')->get('/user', function ($request) {
    return $request->user();
});

// Send email via API
Route::post('/send-email-api', [DashboardController::class, 'sendEmailApi'])->name('send.emailApi');

// Auth API endpoints
Route::post('/register', [AuthController::class, 'registerApi'])->name('api.register');
Route::post('/login', [AuthController::class, 'loginApi'])->name('api.login');
Route::post('/forgot-password', [AuthController::class, 'forgotPasswordApi'])->name('api.forgotPassword');
Route::post('/reset-password', [AuthController::class, 'resetPasswordApi'])->name('api.resetPassword');
