<?php

namespace App\Contracts;

use App\Models\ThreadsAccount;

interface ThreadsClientInterface
{
    public function getAuthorizeUrl(string $state): string;

    /**
     * @return array{access_token: string, user_id: string, username: string, expires_in: int}
     */
    public function exchangeCode(string $code): array;

    /**
     * @return array{access_token: string, expires_in: int}
     */
    public function refreshLongLivedToken(string $token): array;

    /**
     * Langkah 1/2: cipta media container, pulangkan container ID.
     */
    public function createMediaContainer(ThreadsAccount $account, string $text, ?string $imageUrl = null): string;

    /**
     * Langkah 2/2: terbitkan container, pulangkan Threads post ID.
     */
    public function publishContainer(ThreadsAccount $account, string $containerId): string;

    /**
     * @return array{likes: int, replies: int, followers_count: int}
     */
    public function getInsights(ThreadsAccount $account): array;
}
