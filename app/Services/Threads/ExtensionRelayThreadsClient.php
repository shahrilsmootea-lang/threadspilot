<?php

namespace App\Services\Threads;

use App\Contracts\ThreadsClientInterface;
use App\Models\ThreadsAccount;
use RuntimeException;

/**
 * Cara B: server TIDAK menghubungi Threads terus. Chrome extension yang buat
 * publish sebenar (automasi composer threads.net), lapor balik melalui
 * /api/v1/posts/{id}/mark-posted|mark-failed. Kaedah publish di sini sengaja
 * throw supaya PublishScheduledPostJob (laluan Cara A) tidak silap guna client
 * ini bila THREADS_MODE=extension — laluan itu sepatutnya digated di
 * routes/console.php, ini ialah lapisan pertahanan kedua.
 *
 * getAuthorizeUrl/exchangeCode/refreshLongLivedToken kekal berfungsi (guna
 * FakeThreadsClient/RealThreadsClient di sebalik AppServiceProvider) kerana
 * proses "sambung akaun Threads" sama untuk kedua-dua cara — cuma cara
 * *menghantar post* yang berbeza.
 */
class ExtensionRelayThreadsClient implements ThreadsClientInterface
{
    public function __construct(protected ThreadsClientInterface $oauthDelegate) {}

    public function getAuthorizeUrl(string $state): string
    {
        return $this->oauthDelegate->getAuthorizeUrl($state);
    }

    public function exchangeCode(string $code): array
    {
        return $this->oauthDelegate->exchangeCode($code);
    }

    public function refreshLongLivedToken(string $token): array
    {
        return $this->oauthDelegate->refreshLongLivedToken($token);
    }

    public function createMediaContainer(ThreadsAccount $account, string $text, ?string $imageUrl = null): string
    {
        throw new RuntimeException(
            'ExtensionRelayThreadsClient: publishing tidak disokong secara langsung dalam THREADS_MODE=extension. '.
            'Post dihantar oleh Chrome extension melalui /api/v1/posts/due, bukan server.'
        );
    }

    public function publishContainer(ThreadsAccount $account, string $containerId): string
    {
        throw new RuntimeException(
            'ExtensionRelayThreadsClient: publishing tidak disokong secara langsung dalam THREADS_MODE=extension.'
        );
    }

    public function getInsights(ThreadsAccount $account): array
    {
        // Threads Insights API rasmi juga tidak tersedia dalam Cara B (perlukan Meta App diluluskan).
        throw new RuntimeException(
            'ExtensionRelayThreadsClient: insights tidak tersedia — PullThreadsInsightsJob digated di THREADS_MODE=extension.'
        );
    }
}
