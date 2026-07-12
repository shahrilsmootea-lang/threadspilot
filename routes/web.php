<?php

use App\Http\Controllers\ShortLinkRedirectController;
use App\Livewire\Calendar\CalendarBoard;
use App\Livewire\Dashboard\Home;
use App\Livewire\Generator\CopywritingGenerator;
use App\Livewire\Pricing\PricingPage;
use App\Livewire\Settings\SettingsPage;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', Home::class)->name('dashboard');
    Route::get('buat-post', CopywritingGenerator::class)->name('buat-post');
    Route::get('kalendar', CalendarBoard::class)->name('kalendar');
    Route::get('tetapan', SettingsPage::class)->name('tetapan');
    Route::get('harga', PricingPage::class)->name('harga');
});

Route::get('/l/{code}', ShortLinkRedirectController::class)->name('short-link.redirect');

require __DIR__.'/auth.php';
