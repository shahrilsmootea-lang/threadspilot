<?php

namespace App\Services;

use App\Models\LinkClick;
use App\Models\Post;
use App\Models\ShortLink;
use App\Models\User;
use Illuminate\Support\Str;

class ShortLinkService
{
    public function shorten(string $destinationUrl, User $user, ?Post $post = null): ShortLink
    {
        return ShortLink::create([
            'code' => $this->generateUniqueCode(),
            'user_id' => $user->id,
            'post_id' => $post?->id,
            'destination_url' => $destinationUrl,
        ]);
    }

    public function recordClick(ShortLink $shortLink, string $ip, ?string $userAgent, ?string $referer): void
    {
        LinkClick::create([
            'short_link_id' => $shortLink->id,
            // Jangan simpan IP mentah — hash bergaram untuk minimum data (PDPA).
            'ip_hash' => hash('sha256', $ip.config('app.key')),
            'user_agent' => $userAgent,
            'referer' => $referer,
            'clicked_at' => now(),
        ]);

        $shortLink->increment('clicks_count');
    }

    protected function generateUniqueCode(): string
    {
        do {
            $code = Str::lower(Str::random(6));
        } while (ShortLink::where('code', $code)->exists());

        return $code;
    }
}
