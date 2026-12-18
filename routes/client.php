<?php

use App\Http\Controllers\Client\AuthController;
use App\Http\Controllers\Client\CaseSummaryController;
use App\Http\Controllers\Client\DashboardController;
use App\Http\Controllers\Client\PaymentController;
use App\Http\Controllers\Client\ProfileController;
use Illuminate\Support\Facades\Route;

Route::prefix('client')->name('client.')->group(function () {
    Route::get('/', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:login')
        ->name('login.submit');
    Route::get('/forgot-password', [AuthController::class, 'showForgotPasswordForm'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendNewPassword'])
        ->middleware('throttle:5,1')
        ->name('password.reset');

    Route::middleware(['auth:client', 'client.active'])->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('/case-summary', [CaseSummaryController::class, 'index'])->name('cases.index');
        Route::get('/case-summary/{case}', [CaseSummaryController::class, 'show'])->name('cases.show');

        Route::get('/payment-summary', [PaymentController::class, 'summary'])->name('payments.summary');
        Route::get('/make-payment', [PaymentController::class, 'makePayment'])->name('payments.make');
        Route::post('/make-payment', [PaymentController::class, 'submitPayment'])->name('payments.submit');

        Route::get('/change-password', [ProfileController::class, 'editPassword'])->name('password.edit');
        Route::post('/change-password', [ProfileController::class, 'updatePassword'])->name('password.update');
    });
});
