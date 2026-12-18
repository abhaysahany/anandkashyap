<?php

use App\Http\Controllers\PublicSite\ContactController;
use App\Http\Controllers\PublicSite\SiteController;
use Illuminate\Support\Facades\Route;

Route::name('public.')->group(function () {
    Route::get('/', [SiteController::class, 'home'])->name('home');
    Route::get('/about-us', [SiteController::class, 'about'])->name('about');
    Route::get('/our-team', [SiteController::class, 'team'])->name('team');
    Route::get('/our-expertise', [SiteController::class, 'expertise'])->name('expertise');
    Route::get('/gallery', [SiteController::class, 'gallery'])->name('gallery');
    Route::get('/careers', [SiteController::class, 'careers'])->name('careers');
    Route::get('/privacy-policy', [SiteController::class, 'privacy'])->name('privacy');
    Route::get('/terms-and-conditions', [SiteController::class, 'terms'])->name('terms');

    Route::get('/contact-us', [ContactController::class, 'show'])->name('contact');
    Route::post('/contact-us', [ContactController::class, 'store'])
        ->middleware('throttle:10,1')
        ->name('contact.store');
});

require __DIR__.'/admin.php';
require __DIR__.'/client.php';
