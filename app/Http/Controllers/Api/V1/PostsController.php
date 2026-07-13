<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\ThreadsAccount;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PostsController extends Controller
{
    /**
     * Senarai post yang sampai masa untuk akaun Threads yang SEDANG login di browser
     * (extension hantar threads_username supaya kita tahu akaun mana yang aktif).
     */
    public function due(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'threads_username' => ['required', 'string'],
        ]);

        $account = ThreadsAccount::where('user_id', $request->user()->id)
            ->where('username', $validated['threads_username'])
            ->where('status', 'connected')
            ->first();

        if (! $account) {
            return response()->json(['posts' => []]);
        }

        $posts = Post::where('user_id', $request->user()->id)
            ->where('threads_account_id', $account->id)
            ->where('status', 'dijadual')
            ->where('scheduled_at', '<=', now())
            ->orderBy('scheduled_at')
            ->limit(20)
            ->get();

        return response()->json([
            'posts' => $posts->map(fn (Post $post) => $this->serialize($post)),
        ]);
    }

    /**
     * Senarai post akan datang (bukan hanya yang dah sampai masa) — untuk paparan
     * "Post Akan Datang" dalam popup extension. Tidak difilter ikut akaun Threads
     * (popup tunjuk semua supaya user nampak apa yang dijadualkan keseluruhan).
     */
    public function upcoming(Request $request): JsonResponse
    {
        $posts = Post::where('user_id', $request->user()->id)
            ->whereIn('status', ['dijadual', 'menghantar'])
            ->orderBy('scheduled_at')
            ->limit(10)
            ->get();

        return response()->json([
            'posts' => $posts->map(fn (Post $post) => $this->serialize($post) + ['status' => $post->status]),
        ]);
    }

    public function claim(Request $request, Post $post): JsonResponse
    {
        $this->authorizeOwnership($request, $post);

        if ($post->status !== 'dijadual') {
            return response()->json(['error' => 'Post ini sudah di-claim atau bukan dalam status dijadual.'], 409);
        }

        $post->update(['status' => 'menghantar', 'claimed_at' => now()]);

        return response()->json($this->serialize($post->fresh()));
    }

    public function markPosted(Request $request, Post $post): JsonResponse
    {
        $this->authorizeOwnership($request, $post);

        $validated = $request->validate([
            'threads_post_id' => ['nullable', 'string', 'max:255'],
        ]);

        $post->update([
            'status' => 'diterbitkan',
            'published_at' => now(),
            'threads_post_id' => $validated['threads_post_id'] ?? null,
            'failure_reason' => null,
        ]);

        return response()->json(['status' => 'ok']);
    }

    public function markFailed(Request $request, Post $post): JsonResponse
    {
        $this->authorizeOwnership($request, $post);

        $validated = $request->validate([
            'reason' => ['required', 'string', 'max:1000'],
        ]);

        $retryCount = $post->retry_count + 1;
        $maxRetries = 3;

        $post->update([
            // Lepas cuba beberapa kali, berhenti auto-retry — user perlu tindakan manual.
            'status' => $retryCount >= $maxRetries ? 'gagal' : 'dijadual',
            'claimed_at' => null,
            'retry_count' => $retryCount,
            'failure_reason' => $validated['reason'],
        ]);

        return response()->json(['status' => 'ok', 'retry_count' => $retryCount]);
    }

    public function media(Request $request, Post $post): JsonResponse
    {
        $this->authorizeOwnership($request, $post);

        return response()->json([
            'media' => $post->media->map(fn ($m) => [
                'url' => Storage::disk($m->disk)->url($m->path),
                'mime' => $m->mime,
            ]),
        ]);
    }

    protected function authorizeOwnership(Request $request, Post $post): void
    {
        abort_unless($post->user_id === $request->user()->id, 403, 'Post ini bukan milik anda.');
    }

    protected function serialize(Post $post): array
    {
        return [
            'id' => $post->id,
            'caption' => $post->caption,
            'hashtags' => $post->hashtags ?? [],
            'link' => $post->shortLink?->url(),
            'scheduled_at' => $post->scheduled_at,
            'media_count' => $post->media()->count(),
        ];
    }
}
