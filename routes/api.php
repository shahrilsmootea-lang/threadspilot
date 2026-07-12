<?php

use App\Http\Controllers\Webhooks\ChipWebhookController;
use Illuminate\Support\Facades\Route;

// Route API (middleware 'api': stateless, tiada CSRF) — sesuai untuk webhook luaran.
Route::post('/webhooks/chip', ChipWebhookController::class)->name('webhooks.chip');
