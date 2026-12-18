<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CaseController;
use App\Http\Controllers\Admin\ClientController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\MasterDataController;
use App\Http\Controllers\Admin\MessageController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Admin\TaskController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AuthController::class, 'showLoginForm'])->name('login');
    Route::get('/captcha', [AuthController::class, 'captcha'])->name('captcha');
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:login')
        ->name('login.submit');
    Route::get('/forgot-password', [AuthController::class, 'showForgotPasswordForm'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendNewPassword'])
        ->middleware('throttle:5,1')
        ->name('password.reset');

    Route::middleware(['auth:admin', 'admin.active'])->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // Master Data
        Route::prefix('masters')->name('masters.')->group(function () {
            Route::get('/case-types', [MasterDataController::class, 'caseTypes'])->name('case-types.index');
            Route::post('/case-types', [MasterDataController::class, 'storeCaseType'])->name('case-types.store');
            Route::delete('/case-types/{caseType}', [MasterDataController::class, 'destroyCaseType'])->name('case-types.destroy');

            Route::get('/case-stages', [MasterDataController::class, 'caseStages'])->name('case-stages.index');
            Route::post('/case-stages', [MasterDataController::class, 'storeCaseStage'])->name('case-stages.store');
            Route::delete('/case-stages/{caseStage}', [MasterDataController::class, 'destroyCaseStage'])->name('case-stages.destroy');

            Route::get('/courts', [MasterDataController::class, 'courts'])->name('courts.index');
            Route::post('/courts', [MasterDataController::class, 'storeCourt'])->name('courts.store');
            Route::delete('/courts/{court}', [MasterDataController::class, 'destroyCourt'])->name('courts.destroy');

            Route::get('/task-types', [MasterDataController::class, 'taskTypes'])->name('task-types.index');
            Route::post('/task-types', [MasterDataController::class, 'storeTaskType'])->name('task-types.store');
            Route::delete('/task-types/{taskType}', [MasterDataController::class, 'destroyTaskType'])->name('task-types.destroy');

            Route::get('/police-stations', [MasterDataController::class, 'policeStations'])->name('police-stations.index');
            Route::post('/police-stations', [MasterDataController::class, 'storePoliceStation'])->name('police-stations.store');
            Route::delete('/police-stations/{policeStation}', [MasterDataController::class, 'destroyPoliceStation'])->name('police-stations.destroy');
        });

        // Clients & Cases
        Route::get('/clients/check-mobile', [ClientController::class, 'checkMobile'])->name('clients.check-mobile');
        Route::post('/clients/{client}/login-as', [ClientController::class, 'loginAs'])->name('clients.login-as');
        Route::resource('clients', ClientController::class)->except(['show']);
        Route::resource('cases', CaseController::class);

        // Tasks
        Route::get('/tasks/lookup', [TaskController::class, 'lookupByFileNo'])->name('tasks.lookup');
        Route::resource('tasks', TaskController::class)->only(['index', 'create', 'store', 'edit', 'update']);

        // Payments
        Route::prefix('payments')->name('payments.')->group(function () {
            Route::get('/client-cases', [PaymentController::class, 'clientCases'])->name('client-cases');
            Route::get('/add-fee', [PaymentController::class, 'createFee'])->name('create-fee');
            Route::post('/add-fee', [PaymentController::class, 'storeFee'])->name('store-fee');
            Route::get('/receive', [PaymentController::class, 'receiveForm'])->name('receive');
            Route::post('/receive', [PaymentController::class, 'storePayment'])->name('store-payment');
            Route::get('/pending', [PaymentController::class, 'pending'])->name('pending');
            Route::get('/received', [PaymentController::class, 'received'])->name('received');
            Route::delete('/{payment}', [PaymentController::class, 'destroy'])->name('destroy');
        });

        // Gallery & Web Messages
        Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery.index');
        Route::post('/gallery', [GalleryController::class, 'store'])->name('gallery.store');
        Route::patch('/gallery/{gallery}/toggle', [GalleryController::class, 'toggleStatus'])->name('gallery.toggle');
        Route::delete('/gallery/{gallery}', [GalleryController::class, 'destroy'])->name('gallery.destroy');

        Route::resource('messages', MessageController::class)->only(['index', 'show', 'destroy']);
    });
});
