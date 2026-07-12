<?php

namespace Database\Factories;

use App\Models\Post;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Post>
 */
class PostFactory extends Factory
{
    public function definition(): array
    {
        return [
            'caption' => fake()->realText(200),
            'hashtags' => ['#jualanonline', '#peniagamalaysia'],
            'language' => 'rojak',
            'tone' => 'santai',
            'length' => 'sederhana',
            'status' => 'draf',
            'scheduled_at' => null,
        ];
    }
}
