<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['slug', 'name_ms', 'name_en', 'icon_key', 'sort_order'])]
class Niche extends Model
{
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'user_niches');
    }

    public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
    }

    public function captionTemplates(): HasMany
    {
        return $this->hasMany(CaptionTemplate::class);
    }
}
