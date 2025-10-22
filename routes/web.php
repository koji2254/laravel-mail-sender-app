<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;

Route::get('/welcome', fn() => view('welcome'));

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// Email form submission
Route::post('send-email', [DashboardController::class, 'sendEmail'])->name('send.email');

// Auth pages (views)
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login.form');
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register.form');
Route::get('/forgot-password', [AuthController::class, 'showForgotPasswordForm'])->name('forgot.password.form');
Route::get('/reset-password', [AuthController::class, 'showResetPasswordForm'])->name('reset.password.form');

// Auth form submissions
Route::post('register', [AuthController::class, 'register'])->name('register');
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


// / Forgot password (show form)
Route::get('/forgot-password', [AuthController::class, 'showForgotPasswordForm'])->name('password.request');

// Forgot password (submit form - send reset link)
Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email');

// Reset password (show form)
Route::get('/reset-password/{token}', [AuthController::class, 'showResetPasswordForm'])->name('password.reset');

// Reset password (submit new password)
Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');
