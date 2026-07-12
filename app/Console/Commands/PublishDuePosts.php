<?php

namespace App\Console\Commands;

use App\Jobs\PublishScheduledPostJob;
use App\Models\Post;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('posts:publish-due')]
#[Description('Dispatch queue jobs for scheduled posts whose time has arrived')]
class PublishDuePosts extends Command
{
    public function handle(): int
    {
        $due = Post::where('status', 'dijadual')
            ->where('scheduled_at', '<=', now())
            ->get();

        foreach ($due as $post) {
            PublishScheduledPostJob::dispatch($post->id);
        }

        $this->info("Dihantar {$due->count()} post untuk diterbitkan.");

        return self::SUCCESS;
    }
}
