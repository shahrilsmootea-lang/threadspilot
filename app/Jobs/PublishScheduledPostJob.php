<?php

namespace App\Jobs;

use App\Contracts\ThreadsClientInterface;
use App\Models\Post;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use RuntimeException;
use Throwable;

class PublishScheduledPostJob implements ShouldQueue, ShouldBeUnique
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    public array $backoff = [30, 120, 300];

    public function __construct(public int $postId) {}

    public function uniqueId(): string
    {
        return (string) $this->postId;
    }

    public function handle(ThreadsClientInterface $threads): void
    {
        $post = Post::find($this->postId);

        // Post dah dipadam/ditukar status (cth. draf semula) sejak job ni dijadual — abaikan sahaja.
        if (! $post || $post->status !== 'dijadual') {
            return;
        }

        $account = $post->threadsAccount ?? $post->user->threadsAccounts()->where('status', 'connected')->first();

        if (! $account) {
            throw new RuntimeException("Post #{$post->id}: tiada akaun Threads disambungkan untuk auto-post.");
        }

        $imageUrl = null;
        $firstMedia = $post->media()->first();
        if ($firstMedia) {
            $imageUrl = \Illuminate\Support\Facades\Storage::disk($firstMedia->disk)->url($firstMedia->path);
        }

        $captionWithHashtags = trim($post->caption."\n\n".implode(' ', $post->hashtags ?? []));

        $containerId = $threads->createMediaContainer($account, $captionWithHashtags, $imageUrl);
        $threadsPostId = $threads->publishContainer($account, $containerId);

        $post->update([
            'status' => 'diterbitkan',
            'published_at' => now(),
            'threads_post_id' => $threadsPostId,
            'failure_reason' => null,
        ]);
    }

    public function failed(Throwable $exception): void
    {
        $post = Post::find($this->postId);

        $post?->update([
            'status' => 'gagal',
            'failure_reason' => $exception->getMessage(),
            'retry_count' => $this->attempts(),
        ]);
    }
}
