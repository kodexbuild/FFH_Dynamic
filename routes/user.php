<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\User\DashboardController;
use App\Http\Controllers\User\EpinController;
use App\Http\Controllers\User\ProfileController;
use App\Http\Controllers\User\PaymentController;
use App\Http\Controllers\User\TransactionController;

// Add other user controllers as needed

// User routes - requires authentication
Route::middleware('auth')->prefix('user')->name('user.')->group(function () {
    // Dashboard
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');


    // Profile Management
    Route::controller(ProfileController::class)->group(function () {
        Route::get('profile', 'show')->name('profile');
        Route::put('profile', 'update')->name('profile.update');
        Route::post('profile/photo', 'updatePhoto')->name('profile.photo');
        Route::put('profile/password', 'updatePassword')->name('profile.password');
    });



    // Pin Management
    Route::controller(EpinController::class)->prefix('pins')->name('pins.')->group(function () {
        Route::get('/', [EpinController::class, 'index'])->name('index');
        Route::post('/purchase', [EpinController::class, 'purchase'])->name('purchase');
        Route::get('/result/{batchRef}', [EpinController::class, 'showResult'])->name('result');
        Route::get('/history', [EpinController::class, 'pinsHistory'])->name('history');
        Route::get('/transactions', [EpinController::class, 'transactionHistory'])->name('transactions');
   

        // Print Preview (FOR TESTING - Opens in browser with print dialog)
        Route::get('/print-preview/{batchRef}/{paperSize?}/{cardsPerPage?}', 'printPreview')->name('print.preview');

        // Download PDF (FOR PRODUCTION - Downloads PDF file)
        Route::get('/download/{batchRef}/{paperSize?}/{cardsPerPage?}', 'downloadPdf')->name('download');

        // Thermal Printer
        Route::get('/print-thermal/{batchRef}', 'printThermal')->name('print.thermal');
    });


  
    // Transaction routes
    Route::controller(TransactionController::class)->prefix('transactions')->name('transactions.')->group(function () {
        Route::get('/', 'transactions')->name('index');
    });


    // Payments
    Route::controller(PaymentController::class)->prefix('payments')->name('payments.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/', 'store')->name('store');
        Route::get('{payment}', 'show')->name('show');
    });
});
