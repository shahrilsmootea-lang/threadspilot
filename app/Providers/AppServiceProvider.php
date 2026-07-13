<?php

namespace App\Providers;

use App\Contracts\CopywritingServiceInterface;
use App\Contracts\ThreadsClientInterface;
use App\Services\AI\FakeCopywritingService;
use App\Services\AI\OpenAiCopywritingService;
use App\Services\Threads\ExtensionRelayThreadsClient;
use App\Services\Threads\FakeThreadsClient;
use App\Services\Threads\RealThreadsClient;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(CopywritingServiceInterface::class, function () {
            return config('services.openai.fake')
                ? new FakeCopywritingService
                : new OpenAiCopywritingService;
        });

        // OAuth connect (sambung akaun) sama untuk Cara A & Cara B — cuma cara publish berbeza.
        $this->app->bind('threads.oauth', function () {
            return config('services.threads.fake')
                ? new FakeThreadsClient
                : new RealThreadsClient;
        });

        $this->app->bind(ThreadsClientInterface::class, function () {
            if (config('services.threads.mode') === 'extension') {
                return new ExtensionRelayThreadsClient($this->app->make('threads.oauth'));
            }

            return $this->app->make('threads.oauth');
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        \Illuminate\Support\Carbon::setLocale(config('app.locale'));

        // Uncompromised check dilangkau semasa ujian (tiada akses rangkaian & memperlahankan test suite).
        Password::defaults(fn () => app()->environment('testing')
            ? Password::min(8)
            : Password::min(10)->mixedCase()->numbers()->uncompromised()
        );
    }
}
