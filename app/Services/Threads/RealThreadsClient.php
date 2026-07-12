<?php

namespace App\Services\Threads;

use App\Contracts\ThreadsClientInterface;
use App\Models\ThreadsAccount;
use Illuminate\Support\Facades\Http;
use RuntimeException;

/**
 * Implementasi sebenar Threads Graph API (Meta). Tidak boleh diuji end-to-end tanpa
 * Meta App yang diluluskan (threads_content_publish scope) — guna FakeThreadsClient tempatan.
 */
class RealThreadsClient implements ThreadsClientInterface
{
    protected string $baseUrl = 'https://graph.threads.net/v1.0';

    public function getAuthorizeUrl(string $state): string
    {
        return 'https://threads.net/oauth/authorize?'.http_build_query([
            'client_id' => config('services.threads.client_id'),
            'redirect_uri' => config('services.threads.redirect'),
            'scope' => 'threads_basic,threads_content_publish,threads_manage_insights',
            'response_type' => 'code',
            'state' => $state,
        ]);
    }

    public function exchangeCode(string $code): array
    {
        $response = Http::asForm()->post('https://graph.threads.net/oauth/access_token', [
            'client_id' => config('services.threads.client_id'),
            'client_secret' => config('services.threads.client_secret'),
            'grant_type' => 'authorization_code',
            'redirect_uri' => config('services.threads.redirect'),
            'code' => $code,
        ])->throw()->json();

        $longLived = $this->refreshLongLivedToken($response['access_token']);

        $profile = Http::get("{$this->baseUrl}/me", [
            'fields' => 'id,username',
            'access_token' => $longLived['access_token'],
        ])->throw()->json();

        return [
            'access_token' => $longLived['access_token'],
            'user_id' => $profile['id'],
            'username' => $profile['username'],
            'expires_in' => $longLived['expires_in'],
        ];
    }

    public function refreshLongLivedToken(string $token): array
    {
        $response = Http::get('https://graph.threads.net/access_token', [
            'grant_type' => 'th_exchange_token',
            'client_secret' => config('services.threads.client_secret'),
            'access_token' => $token,
        ])->throw()->json();

        return [
            'access_token' => $response['access_token'],
            'expires_in' => $response['expires_in'],
        ];
    }

    public function createMediaContainer(ThreadsAccount $account, string $text, ?string $imageUrl = null): string
    {
        $payload = [
            'media_type' => $imageUrl ? 'IMAGE' : 'TEXT',
            'text' => $text,
            'access_token' => $account->access_token,
        ];

        if ($imageUrl) {
            $payload['image_url'] = $imageUrl;
        }

        $response = Http::post("{$this->baseUrl}/{$account->threads_user_id}/threads", $payload)
            ->throw()
            ->json();

        if (! isset($response['id'])) {
            throw new RuntimeException('Threads: gagal cipta media container — tiada container ID dalam response.');
        }

        return $response['id'];
    }

    public function publishContainer(ThreadsAccount $account, string $containerId): string
    {
        $response = Http::post("{$this->baseUrl}/{$account->threads_user_id}/threads_publish", [
            'creation_id' => $containerId,
            'access_token' => $account->access_token,
        ])->throw()->json();

        if (! isset($response['id'])) {
            throw new RuntimeException('Threads: gagal terbitkan post — tiada post ID dalam response.');
        }

        return $response['id'];
    }

    public function getInsights(ThreadsAccount $account): array
    {
        $response = Http::get("{$this->baseUrl}/{$account->threads_user_id}/threads_insights", [
            'metric' => 'likes,replies,followers_count',
            'access_token' => $account->access_token,
        ])->throw()->json();

        $metrics = collect($response['data'] ?? [])->keyBy('name');

        return [
            'likes' => (int) ($metrics['likes']['values'][0]['value'] ?? 0),
            'replies' => (int) ($metrics['replies']['values'][0]['value'] ?? 0),
            'followers_count' => (int) ($metrics['followers_count']['values'][0]['value'] ?? 0),
        ];
    }
}
