<?php

use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\ThreadsConnectController;
use App\Livewire\Auth\ConfirmPassword;
use App\Livewire\Auth\ForgotPassword;
use App\Livewire\Auth\ResetPassword;
use App\Livewire\Onboarding\AuthWizard;
use Illuminate\Support\Facades\Route;

// AuthWizard menguruskan sendiri status guest/belum-disahkan/sudah-disahkan
// dalam mount(), jadi tiada middleware guest/auth diperlukan di sini.
Route::get('register', AuthWizard::class)->name('register');
Route::get('login', AuthWizard::class)->name('login');

// EnsureEmailIsVerified middleware akan redirect user yang belum sah OTP ke sini —
// AuthWizard::mount() akan terus papar langkah OTP untuk mereka.
Route::get('verify-email', AuthWizard::class)
    ->middleware('auth')
    ->name('verification.notice');

Route::get('auth/google/redirect', [GoogleController::class, 'redirect'])->name('auth.google.redirect');
Route::get('auth/google/callback', [GoogleController::class, 'callback'])->name('auth.google.callback');

Route::middleware('auth')->group(function () {
    Route::get('connect-threads/redirect', [ThreadsConnectController::class, 'redirect'])->name('auth.threads.redirect');
    Route::get('connect-threads/callback', [ThreadsConnectController::class, 'callback'])->name('auth.threads.callback');
    Route::get('connect-threads/fake-consent', [ThreadsConnectController::class, 'fakeConsent'])->name('connect-threads.fake-consent');
});

Route::middleware('guest')->group(function () {
    Route::get('forgot-password', ForgotPassword::class)
        ->name('password.request');

    Route::get('reset-password/{token}', ResetPassword::class)
        ->name('password.reset');
});

Route::middleware('auth')->group(function () {
    Route::get('confirm-password', ConfirmPassword::class)
        ->name('password.confirm');
});
