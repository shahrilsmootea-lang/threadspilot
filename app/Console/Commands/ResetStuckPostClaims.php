<?php

namespace App\Console\Commands;

use App\Models\Post;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('posts:reset-stuck-claims')]
#[Description('Reset posts stuck in "menghantar" (claimed by extension but never confirmed) back to "dijadual"')]
class ResetStuckPostClaims extends Command
{
    public function handle(): int
    {
        $timeoutMinutes = (int) config('services.threads.claim_timeout_minutes', 5);

        $reset = Post::where('status', 'menghantar')
            ->where('claimed_at', '<=', now()->subMinutes($timeoutMinutes))
            ->update(['status' => 'dijadual', 'claimed_at' => null]);

        $this->info("Reset {$reset} post yang tersekat di status 'menghantar'.");

        return self::SUCCESS;
    }
}
