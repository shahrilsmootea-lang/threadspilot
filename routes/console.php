<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

if (config('services.threads.mode') === 'api') {
    // Cara A: server hantar post terus via Meta API.
    Schedule::command('posts:publish-due')->everyMinute()->withoutOverlapping();
    Schedule::command('analytics:pull-insights')->daily();
} else {
    // Cara B: Chrome extension yang hantar post — server cuma bersihkan claim tersekat.
    Schedule::command('posts:reset-stuck-claims')->everyFiveMinutes();
}

// Caj bulanan langganan aktif guna recurring_token CHIP tersimpan. Selamat jalan setiap hari
// dalam mod fake juga — query whereNotNull('chip_recurring_token') secara semula jadi kosong
// sebab checkout tiruan tak simpan token.
Schedule::command('subscriptions:charge-recurring')->daily()->withoutOverlapping();
