<?php

use App\Http\Controllers\Billing\CheckoutController;
use App\Http\Controllers\ShortLinkRedirectController;
use App\Livewire\Calendar\CalendarBoard;
use App\Livewire\Dashboard\Home;
use App\Livewire\Generator\CopywritingGenerator;
use App\Livewire\Pricing\PricingPage;
use App\Livewire\Settings\SettingsPage;
use Illuminate\Support\Facades\Route;

// Tiada landing page marketing dalam skop PRD — hala terus ke skrin Daftar/Log Masuk sebenar.
Route::redirect('/', '/register');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', Home::class)->name('dashboard');
    Route::get('buat-post', CopywritingGenerator::class)->name('buat-post');
    Route::get('kalendar', CalendarBoard::class)->name('kalendar');
    Route::get('tetapan', SettingsPage::class)->name('tetapan');
    Route::get('harga', PricingPage::class)->name('harga');

    Route::prefix('billing')->name('billing.')->group(function () {
        Route::post('checkout/{plan}', [CheckoutController::class, 'store'])->name('checkout');
        Route::get('success', [CheckoutController::class, 'success'])->name('success');
        Route::get('failure', [CheckoutController::class, 'failure'])->name('failure');
        Route::get('fake-checkout/{plan}', [CheckoutController::class, 'fakeCheckout'])->name('fake-checkout');
        Route::post('fake-checkout/{plan}/confirm', [CheckoutController::class, 'fakeCheckoutConfirm'])->name('fake-checkout.confirm');
    });
});

Route::get('/l/{code}', ShortLinkRedirectController::class)->name('short-link.redirect');

Route::view('/privasi', 'legal.privacy-policy')->name('privacy');
Route::view('/terma', 'legal.terms')->name('terms');

require __DIR__.'/auth.php';
