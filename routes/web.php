<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use IvanBaric\PublicSite\Http\Controllers\AdminDashboardController;
use IvanBaric\PublicSite\Http\Controllers\CookieConsentController;

Route::middleware('web')->group(function (): void {
    if ((bool) config('public-site.cookie_consent.enabled', true)) {
        Route::post(
            trim((string) config('public-site.cookie_consent.uri', 'cookie-preferences'), '/'),
            CookieConsentController::class,
        )->name('cookie-consent.store');
    }

    if ((bool) config('public-site.admin.enabled', true)) {
        Route::middleware((array) config('public-site.admin.middleware', ['web', 'auth']))
            ->prefix(trim((string) config('public-site.admin.prefix', 'app'), '/'))
            ->name('public-site.admin.')
            ->group(function (): void {
                Route::get('/', AdminDashboardController::class)->name('dashboard');
            });
    }

    if (! (bool) config('public-site.legal.enabled', true)) {
        return;
    }

    $prefix = trim((string) config('public-site.legal.prefix', 'legal'), '/');

    Route::prefix($prefix)->name('legal.')->group(function (): void {
        Route::view('/privacy', 'public-site::legal.privacy')->name('privacy');
        Route::view('/cookies', 'public-site::legal.cookies')->name('cookies');
        Route::view('/terms', 'public-site::legal.terms')->name('terms');
        Route::view('/provider', 'public-site::legal.provider')->name('provider');
    });
});
