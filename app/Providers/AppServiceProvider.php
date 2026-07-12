<?php

namespace App\Providers;

use App\Contracts\CopywritingServiceInterface;
use App\Contracts\ThreadsClientInterface;
use App\Services\AI\FakeCopywritingService;
use App\Services\AI\OpenAiCopywritingService;
use App\Services\Threads\FakeThreadsClient;
use App\Services\Threads\RealThreadsClient;
use Illuminate\Support\ServiceProvider;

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

        $this->app->bind(ThreadsClientInterface::class, function () {
            return config('services.threads.fake')
                ? new FakeThreadsClient
                : new RealThreadsClient;
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        \Illuminate\Support\Carbon::setLocale(config('app.locale'));
    }
}
