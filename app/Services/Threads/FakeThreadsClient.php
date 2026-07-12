<?php

namespace App\Services\Threads;

use App\Contracts\ThreadsClientInterface;
use App\Models\ThreadsAccount;
use Illuminate\Support\Str;

/**
 * Guna semasa THREADS_FAKE_MODE=true — simulasi penuh OAuth + publish tanpa panggil Meta API sebenar,
 * supaya seluruh alur (connect -> jadual -> auto-post) boleh diuji tempatan tanpa app Meta yang diluluskan.
 */
class FakeThreadsClient implements ThreadsClientInterface
{
    public function getAuthorizeUrl(string $state): string
    {
        return route('connect-threads.fake-consent', ['state' => $state]);
    }

    public function exchangeCode(string $code): array
    {
        return [
            'access_token' => 'fake_token_'.Str::random(32),
            'user_id' => 'fake_'.Str::random(10),
            'username' => 'demo.'.Str::lower(Str::random(6)),
            'expires_in' => 60 * 60 * 24 * 60,
        ];
    }

    public function refreshLongLivedToken(string $token): array
    {
        return [
            'access_token' => 'fake_token_'.Str::random(32),
            'expires_in' => 60 * 60 * 24 * 60,
        ];
    }

    public function createMediaContainer(ThreadsAccount $account, string $text, ?string $imageUrl = null): string
    {
        return 'fake_container_'.Str::random(16);
    }

    public function publishContainer(ThreadsAccount $account, string $containerId): string
    {
        return 'fake_post_'.Str::random(16);
    }

    public function getInsights(ThreadsAccount $account): array
    {
        return [
            'likes' => random_int(50, 400),
            'replies' => random_int(5, 60),
            'followers_count' => random_int(500, 5000),
        ];
    }
}
