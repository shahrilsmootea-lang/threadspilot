<?php

namespace App\Jobs;

use App\Contracts\ThreadsClientInterface;
use App\Models\AnalyticsSnapshot;
use App\Models\ThreadsAccount;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class PullThreadsInsightsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function handle(ThreadsClientInterface $threads): void
    {
        ThreadsAccount::where('status', 'connected')->each(function (ThreadsAccount $account) use ($threads) {
            $insights = $threads->getInsights($account);

            AnalyticsSnapshot::updateOrCreate(
                [
                    'threads_account_id' => $account->id,
                    'post_id' => null,
                    'date' => now()->toDateString(),
                ],
                [
                    'likes' => $insights['likes'],
                    'replies' => $insights['replies'],
                    'followers_count' => $insights['followers_count'],
                    'raw_payload' => $insights,
                ]
            );
        });
    }
}
