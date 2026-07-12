<?php

namespace App\Console\Commands;

use App\Jobs\PullThreadsInsightsJob;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('analytics:pull-insights')]
#[Description('Dispatch a job to pull Threads insights for all connected accounts')]
class PullThreadsInsights extends Command
{
    public function handle(): int
    {
        PullThreadsInsightsJob::dispatch();

        $this->info('Job tarik insights Threads dihantar.');

        return self::SUCCESS;
    }
}
