<?php

use App\Jobs\PublishScheduledPostJob;
use App\Models\Post;
use App\Models\ThreadsAccount;
use App\Models\User;

beforeEach(function () {
    config(['services.threads.fake' => true]);
    // Ini menguji laluan Cara A (server publish terus) — bukan default THREADS_MODE=extension.
    config(['services.threads.mode' => 'api']);
});

test('publishing a due post with a connected account marks it diterbitkan', function () {
    $user = User::factory()->create();
    $account = ThreadsAccount::factory()->for($user)->create();

    $post = Post::factory()->for($user)->create([
        'status' => 'dijadual',
        'scheduled_at' => now()->subMinute(),
        'threads_account_id' => $account->id,
    ]);

    (new PublishScheduledPostJob($post->id))->handle(app(App\Contracts\ThreadsClientInterface::class));

    $post->refresh();

    expect($post->status)->toBe('diterbitkan');
    expect($post->threads_post_id)->not->toBeNull();
    expect($post->published_at)->not->toBeNull();
});

test('publishing without any connected threads account fails the post', function () {
    $user = User::factory()->create();

    $post = Post::factory()->for($user)->create([
        'status' => 'dijadual',
        'scheduled_at' => now()->subMinute(),
    ]);

    $job = new PublishScheduledPostJob($post->id);

    try {
        $job->handle(app(App\Contracts\ThreadsClientInterface::class));
    } catch (\Throwable $e) {
        $job->failed($e);
    }

    $post->refresh();

    expect($post->status)->toBe('gagal');
    expect($post->failure_reason)->not->toBeNull();
});

test('posts:publish-due command dispatches jobs only for due scheduled posts', function () {
    $user = User::factory()->create();

    Post::factory()->for($user)->create(['status' => 'dijadual', 'scheduled_at' => now()->subMinute()]);
    Post::factory()->for($user)->create(['status' => 'dijadual', 'scheduled_at' => now()->addDay()]);
    Post::factory()->for($user)->create(['status' => 'draf', 'scheduled_at' => now()->subMinute()]);

    Illuminate\Support\Facades\Queue::fake();

    $this->artisan('posts:publish-due')->assertSuccessful();

    Illuminate\Support\Facades\Queue::assertPushed(PublishScheduledPostJob::class, 1);
});

test('calendar movePost updates scheduled_at for the owning user only', function () {
    $owner = User::factory()->create();
    $stranger = User::factory()->create();

    $post = Post::factory()->for($owner)->create([
        'status' => 'dijadual',
        'scheduled_at' => '2026-07-15 08:00:00',
    ]);

    $this->actingAs($stranger);
    Livewire\Livewire::test(App\Livewire\Calendar\CalendarBoard::class)
        ->call('movePost', $post->id, '2026-07-20');

    expect($post->fresh()->scheduled_at->toDateString())->toBe('2026-07-15');

    $this->actingAs($owner);
    Livewire\Livewire::test(App\Livewire\Calendar\CalendarBoard::class)
        ->call('movePost', $post->id, '2026-07-20');

    expect($post->fresh()->scheduled_at->toDateString())->toBe('2026-07-20');
});
