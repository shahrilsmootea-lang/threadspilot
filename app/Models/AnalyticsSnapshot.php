<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['threads_account_id', 'post_id', 'date', 'likes', 'replies', 'reposts', 'followers_count', 'raw_payload'])]
class AnalyticsSnapshot extends Model
{
    protected function casts(): array
    {
        return [
            'date' => 'date',
            'raw_payload' => 'array',
        ];
    }

    public function threadsAccount(): BelongsTo
    {
        return $this->belongsTo(ThreadsAccount::class);
    }

    public function post(): BelongsTo
    {
        return $this->belongsTo(Post::class);
    }
}
