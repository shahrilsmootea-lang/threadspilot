<?php

use App\Http\Controllers\Api\V1\AuthTokenController;
use App\Http\Controllers\Api\V1\MeController;
use App\Http\Controllers\Api\V1\PostsController;
use App\Http\Controllers\Webhooks\ChipWebhookController;
use Illuminate\Support\Facades\Route;

// Route API (middleware 'api': stateless, tiada CSRF) — sesuai untuk webhook luaran.
Route::post('/webhooks/chip', ChipWebhookController::class)->name('webhooks.chip');

// Cara B: API untuk Chrome extension (Sanctum token, bukan cookie session).
Route::prefix('v1')->name('api.v1.')->group(function () {
    Route::post('auth/token', [AuthTokenController::class, 'store'])
        ->middleware('throttle:10,1')
        ->name('auth.token');

    Route::middleware(['auth:sanctum', 'throttle:60,1'])->group(function () {
        Route::post('auth/logout', [AuthTokenController::class, 'destroy'])->name('auth.logout');

        Route::get('me', [MeController::class, 'show'])
            ->middleware('abilities:me:read')
            ->name('me');

        Route::middleware('abilities:posts:read')->group(function () {
            Route::get('posts/due', [PostsController::class, 'due'])->name('posts.due');
            Route::get('posts/upcoming', [PostsController::class, 'upcoming'])->name('posts.upcoming');
            Route::get('posts/{post}/media', [PostsController::class, 'media'])->name('posts.media');
        });

        Route::middleware('abilities:posts:write')->group(function () {
            Route::post('posts/{post}/claim', [PostsController::class, 'claim'])->name('posts.claim');
            Route::post('posts/{post}/mark-posted', [PostsController::class, 'markPosted'])->name('posts.mark-posted');
            Route::post('posts/{post}/mark-failed', [PostsController::class, 'markFailed'])->name('posts.mark-failed');
        });
    });
});
