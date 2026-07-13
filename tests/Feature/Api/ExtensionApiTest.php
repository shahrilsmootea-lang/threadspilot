<?php

use App\Models\Post;
use App\Models\ThreadsAccount;
use App\Models\User;
use Laravel\Sanctum\Sanctum;

beforeEach(function () {
    config(['services.threads.mode' => 'extension']);
});

test('login issues a scoped sanctum token for a verified user', function () {
    $user = User::factory()->create(['password' => bcrypt('correct-password')]);

    $response = $this->postJson('/api/v1/auth/token', [
        'email' => $user->email,
        'password' => 'correct-password',
        'device_name' => 'test-extension',
    ]);

    $response->assertOk()->assertJsonStructure(['token', 'user' => ['id', 'name', 'email']]);

    $token = $user->tokens()->first();
    expect($token->abilities)->toBe(['posts:read', 'posts:write', 'me:read']);
});

test('login rejects an unverified user', function () {
    $user = User::factory()->unverified()->create(['password' => bcrypt('correct-password')]);

    $this->postJson('/api/v1/auth/token', [
        'email' => $user->email,
        'password' => 'correct-password',
    ])->assertUnprocessable();

    expect($user->tokens()->count())->toBe(0);
});

test('login rejects wrong password', function () {
    $user = User::factory()->create(['password' => bcrypt('correct-password')]);

    $this->postJson('/api/v1/auth/token', [
        'email' => $user->email,
        'password' => 'wrong-password',
    ])->assertUnprocessable();
});

test('me endpoint returns user and connected threads accounts', function () {
    $user = User::factory()->create();
    ThreadsAccount::factory()->for($user)->create(['username' => '@aisyah.sells']);

    Sanctum::actingAs($user, ['me:read']);

    $response = $this->getJson('/api/v1/me');

    $response->assertOk()
        ->assertJsonPath('email', $user->email)
        ->assertJsonPath('threads_accounts.0.username', '@aisyah.sells');
});

test('me endpoint requires me:read ability', function () {
    $user = User::factory()->create();
    Sanctum::actingAs($user, ['posts:read']); // tiada me:read

    $this->getJson('/api/v1/me')->assertForbidden();
});

test('posts due only returns due posts for the currently logged-in threads account', function () {
    $user = User::factory()->create();
    $accountA = ThreadsAccount::factory()->for($user)->create(['username' => '@akaun.a']);
    $accountB = ThreadsAccount::factory()->for($user)->create(['username' => '@akaun.b']);

    $duePostA = Post::factory()->for($user)->create([
        'status' => 'dijadual', 'scheduled_at' => now()->subMinute(), 'threads_account_id' => $accountA->id,
    ]);
    Post::factory()->for($user)->create([
        'status' => 'dijadual', 'scheduled_at' => now()->subMinute(), 'threads_account_id' => $accountB->id,
    ]);
    Post::factory()->for($user)->create([
        'status' => 'dijadual', 'scheduled_at' => now()->addDay(), 'threads_account_id' => $accountA->id,
    ]);

    Sanctum::actingAs($user, ['posts:read']);

    $response = $this->getJson('/api/v1/posts/due?threads_username=@akaun.a');

    $response->assertOk();
    $ids = collect($response->json('posts'))->pluck('id')->all();
    expect($ids)->toBe([$duePostA->id]);
});

test('posts upcoming lists scheduled and sending posts regardless of account, ordered by time', function () {
    $user = User::factory()->create();
    $account = ThreadsAccount::factory()->for($user)->create();

    $later = Post::factory()->for($user)->create(['status' => 'dijadual', 'scheduled_at' => now()->addDays(2), 'threads_account_id' => $account->id]);
    $sending = Post::factory()->for($user)->create(['status' => 'menghantar', 'scheduled_at' => now()->addMinute(), 'claimed_at' => now()]);
    $draft = Post::factory()->for($user)->create(['status' => 'draf', 'scheduled_at' => null]);

    Sanctum::actingAs($user, ['posts:read']);

    $response = $this->getJson('/api/v1/posts/upcoming');

    $response->assertOk();
    $ids = collect($response->json('posts'))->pluck('id')->all();
    expect($ids)->toBe([$sending->id, $later->id]);
    expect($ids)->not->toContain($draft->id);
});

test('claim transitions a post to menghantar and sets claimed_at', function () {
    $user = User::factory()->create();
    $account = ThreadsAccount::factory()->for($user)->create();
    $post = Post::factory()->for($user)->create(['status' => 'dijadual', 'threads_account_id' => $account->id]);

    Sanctum::actingAs($user, ['posts:write']);

    $this->postJson("/api/v1/posts/{$post->id}/claim")->assertOk();

    $post->refresh();
    expect($post->status)->toBe('menghantar');
    expect($post->claimed_at)->not->toBeNull();
});

test('claim fails with 409 if the post is not in dijadual status', function () {
    $user = User::factory()->create();
    $post = Post::factory()->for($user)->create(['status' => 'menghantar', 'claimed_at' => now()]);

    Sanctum::actingAs($user, ['posts:write']);

    $this->postJson("/api/v1/posts/{$post->id}/claim")->assertStatus(409);
});

test('claim on another users post returns 403', function () {
    $owner = User::factory()->create();
    $attacker = User::factory()->create();
    $post = Post::factory()->for($owner)->create(['status' => 'dijadual']);

    Sanctum::actingAs($attacker, ['posts:write']);

    $this->postJson("/api/v1/posts/{$post->id}/claim")->assertForbidden();

    expect($post->fresh()->status)->toBe('dijadual');
});

test('mark-posted publishes the post', function () {
    $user = User::factory()->create();
    $post = Post::factory()->for($user)->create(['status' => 'menghantar', 'claimed_at' => now()]);

    Sanctum::actingAs($user, ['posts:write']);

    $this->postJson("/api/v1/posts/{$post->id}/mark-posted", ['threads_post_id' => 'ext_12345'])
        ->assertOk();

    $post->refresh();
    expect($post->status)->toBe('diterbitkan');
    expect($post->threads_post_id)->toBe('ext_12345');
    expect($post->published_at)->not->toBeNull();
});

test('mark-failed resets to dijadual for retry until max retries then gagal', function () {
    $user = User::factory()->create();
    $post = Post::factory()->for($user)->create(['status' => 'menghantar', 'claimed_at' => now(), 'retry_count' => 0]);

    Sanctum::actingAs($user, ['posts:write']);

    $this->postJson("/api/v1/posts/{$post->id}/mark-failed", ['reason' => 'composer tak jumpa'])->assertOk();
    expect($post->fresh()->status)->toBe('dijadual');
    expect($post->fresh()->retry_count)->toBe(1);

    $post->update(['status' => 'menghantar', 'retry_count' => 2]);
    $this->postJson("/api/v1/posts/{$post->id}/mark-failed", ['reason' => 'gagal lagi'])->assertOk();

    expect($post->fresh()->status)->toBe('gagal');
    expect($post->fresh()->retry_count)->toBe(3);
});

test('media endpoint is ownership scoped', function () {
    $owner = User::factory()->create();
    $attacker = User::factory()->create();
    $post = Post::factory()->for($owner)->create();

    Sanctum::actingAs($attacker, ['posts:read']);

    $this->getJson("/api/v1/posts/{$post->id}/media")->assertForbidden();
});

test('posts:reset-stuck-claims resets timed-out claims back to dijadual', function () {
    config(['services.threads.claim_timeout_minutes' => 5]);

    $user = User::factory()->create();
    $stuck = Post::factory()->for($user)->create(['status' => 'menghantar', 'claimed_at' => now()->subMinutes(10)]);
    $fresh = Post::factory()->for($user)->create(['status' => 'menghantar', 'claimed_at' => now()->subMinute()]);

    $this->artisan('posts:reset-stuck-claims')->assertSuccessful();

    expect($stuck->fresh()->status)->toBe('dijadual');
    expect($stuck->fresh()->claimed_at)->toBeNull();
    expect($fresh->fresh()->status)->toBe('menghantar');
});
