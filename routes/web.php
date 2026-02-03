<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MetaAuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\PostHistoryController;
use App\Http\Controllers\FacebookAuthController;
use App\Http\Controllers\InstagramAuthController;
use App\Http\Controllers\TikTokAuthController;
use App\Http\Controllers\IntegrationController;

/*
|--------------------------------------------------------------------------
| Landing
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Route::view('/privacy-policy', 'public.privacy');
Route::view('/terms-of-service', 'public.terms');
Route::view('/about', 'public.about');
Route::view('/contact', 'public.contact');

/*
|--------------------------------------------------------------------------
| Área autenticada base
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | Publicaciones (solo admin y creator)
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:admin,creator')->group(function () {

        Route::post('/posts/publish', [PostController::class, 'publish'])
            ->name('posts.publish');

        Route::get('/posts', [PostHistoryController::class, 'index'])
            ->name('posts.history');
    });

    /*
    |--------------------------------------------------------------------------
    | Perfil usuario
    |--------------------------------------------------------------------------
    */

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    /*
    |--------------------------------------------------------------------------
    | Conexión Meta (solo admin)
    |--------------------------------------------------------------------------
    */


    Route::middleware(['auth'])->group(function () {

        // ======================
        // OAuth Facebook
        // ======================

        Route::get('/auth/facebook/redirect', [FacebookAuthController::class, 'redirect'])
            ->name('facebook.redirect');

        Route::get('/auth/facebook/callback', [FacebookAuthController::class, 'callback'])
            ->name('facebook.callback');

        // ======================
        // OAuth Instagram
        // ======================

        Route::get('/auth/instagram/redirect', [InstagramAuthController::class, 'redirect'])
            ->name('instagram.redirect');

        Route::get('/auth/instagram/callback', [InstagramAuthController::class, 'callback'])
            ->name('instagram.callback');

        // ======================
        // OAuth TikTok
        // ======================

        Route::get('/auth/tiktok/redirect', [TikTokAuthController::class, 'redirect'])
            ->name('tiktok.redirect');

        Route::get('/auth/tiktok/callback', [TikTokAuthController::class, 'callback'])
            ->name('tiktok.callback');

    });



    Route::middleware('auth')->group(function () {
        Route::post('/integrations/test/{app}', [IntegrationController::class, 'testApp'])
            ->name('integrations.test');

        Route::get('/integrations', [IntegrationController::class, 'index'])
            ->name('integrations.index');

        Route::post('/integrations/apps', [IntegrationController::class, 'storeApp'])
            ->name('integrations.apps.store');

        Route::delete('/integrations/apps/{app}', [IntegrationController::class, 'destroyApp'])
            ->name('integrations.apps.destroy');

        Route::delete('/integrations/accounts/{account}', [IntegrationController::class, 'disconnectAccount'])
            ->name('integrations.accounts.disconnect');
    });

});


require __DIR__.'/auth.php';
