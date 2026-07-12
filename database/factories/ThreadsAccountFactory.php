<?php

namespace Database\Factories;

use App\Models\ThreadsAccount;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<ThreadsAccount>
 */
class ThreadsAccountFactory extends Factory
{
    public function definition(): array
    {
        return [
            'threads_user_id' => 'fake_'.Str::random(10),
            'username' => '@'.fake()->userName(),
            'access_token' => 'fake_token_'.Str::random(32),
            'token_expires_at' => now()->addDays(60),
            'status' => 'connected',
            'avatar_color' => '#185FA5',
            'connected_at' => now(),
        ];
    }
}
