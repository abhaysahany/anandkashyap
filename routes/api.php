<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\CaseController;
use App\Http\Controllers\Api\V1\PublicController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->name('api.v1.')->group(function () {
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:login')
        ->name('login');

    Route::get('/gallery', [PublicController::class, 'gallery'])->name('gallery');
    Route::post('/contact', [PublicController::class, 'sendMessage'])
        ->middleware('throttle:10,1')
        ->name('contact');

    Route::middleware(['auth:sanctum'])->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/client', [CaseController::class, 'profile'])->name('client');
        Route::get('/cases', [CaseController::class, 'cases'])->name('cases');
        Route::get('/case-dates', [CaseController::class, 'dates'])->name('case-dates');
        Route::get('/case-progress/{caseNo}', [CaseController::class, 'progress'])->name('case-progress');
    });
});
