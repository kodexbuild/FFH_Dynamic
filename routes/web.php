<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\User\DashboardController;
use App\Http\Controllers\User\PaymentController;
use App\Http\Controllers\User\SettingController;


Route::get('/', function () {
    return view('welcome');
});

require __DIR__ . '/auth.php';

require __DIR__ . '/user.php';

require __DIR__ . '/admin.php';
