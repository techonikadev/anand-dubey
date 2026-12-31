<?php

use App\Http\Controllers\Admin\LogoutController;
use App\Http\Controllers\SeoController;
use Illuminate\Support\Facades\Route;

Route::livewire('/', 'pages::home')->name('home');
Route::livewire('/about', 'pages::about')->name('about');
Route::livewire('/press', 'pages::press')->name('press');
Route::livewire('/gallery', 'pages::gallery')->name('gallery');
Route::livewire('/certificates', 'pages::certificates')->name('certificates');
Route::livewire('/contact', 'pages::contact')->name('contact');

Route::get('/robots.txt', [SeoController::class, 'robots'])->name('robots');
Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('sitemap');
Route::get('/llms.txt', [SeoController::class, 'llms'])->name('llms');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::livewire('/login', 'pages::admin.login')->name('login');
    });

    Route::middleware('auth')->group(function () {
        Route::livewire('/', 'pages::admin.dashboard')->name('dashboard');
        Route::livewire('/enquiries', 'pages::admin.enquiries')->name('enquiries');
        Route::livewire('/media', 'pages::admin.media')->name('media');
        Route::livewire('/gallery', 'pages::admin.gallery')->name('gallery');
        Route::livewire('/settings', 'pages::admin.settings')->name('settings');
        Route::post('/logout', LogoutController::class)->name('logout');
    });
});
