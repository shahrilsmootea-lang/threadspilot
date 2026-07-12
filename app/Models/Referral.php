<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['referrer_user_id', 'referred_user_id', 'referral_code_used', 'status', 'credited_at'])]
class Referral extends Model
{
    protected function casts(): array
    {
        return [
            'credited_at' => 'datetime',
        ];
    }

    public function referrer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'referrer_user_id');
    }

    public function referred(): BelongsTo
    {
        return $this->belongsTo(User::class, 'referred_user_id');
    }

    public function credits(): HasMany
    {
        return $this->hasMany(ReferralCredit::class);
    }
}
