<?php

namespace App\Providers;

use App\Contracts\CopywritingServiceInterface;
use App\Services\AI\FakeCopywritingService;
use App\Services\AI\OpenAiCopywritingService;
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
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
