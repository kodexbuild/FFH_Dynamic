<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;

// Guest only routes (redirect if authenticated)
Route::middleware('guest')->group(function () {
    // Registration
    Route::get('register', [RegisterController::class, 'showRegisterForm'])->name('register.form');
    Route::post('register', [RegisterController::class, 'register'])->name('register');

    // Login
    Route::get('login', [AuthController::class, 'showLoginForm'])->name('login.form');
    Route::post('login', [AuthController::class, 'login'])->name('login');



    // Password Reset
    // Route::get('password/forgot', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
    // Route::post('password/email', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');

    // Route::get('password/reset/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
    // Route::post('password/reset', [ResetPasswordController::class, 'reset'])->name('password.update');

    Route::controller(ForgotPasswordController::class)->group(function () {
        Route::get('forgot-password', 'showEmailForm')->name('request.password');
        Route::post('/forgot-password', 'submitEmail')->name('email.submit');
        Route::get('confirm-code/{token}', 'showConfirmCodeForm')->name('confirm.code');
        Route::post('/verify-password-otp/{token}', 'verifyPasswordOtp')->name('user.verify-password-otp');
        Route::post('/resend-password-otp/{token}', 'resendOtp')->name('user.resend-password-otp');
        Route::get('reset-password/{token}', 'showResetPasswordForm')->name('password.reset.form');
        Route::post('/reset-password/{token}', 'submitResetPassword')->name('reset.password.submit');
    });
    
});

// Logout (authenticated users only)
Route::post('logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');
