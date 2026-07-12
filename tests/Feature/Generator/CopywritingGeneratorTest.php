<?php

use App\Livewire\Generator\CopywritingGenerator;
use App\Models\Niche;
use App\Models\Plan;
use App\Models\Post;
use App\Models\Subscription;
use App\Models\User;
use Database\Seeders\NicheSeeder;
use Database\Seeders\PlanSeeder;
use Livewire\Livewire;

beforeEach(function () {
    $this->seed(NicheSeeder::class);
    $this->seed(PlanSeeder::class);
});

function subscribeToActivePlan(User $user, string $slug = 'pro'): Subscription
{
    $plan = Plan::where('slug', $slug)->firstOrFail();

    return Subscription::create([
        'user_id' => $user->id,
        'plan_id' => $plan->id,
        'status' => 'active',
        'current_period_start' => now(),
        'current_period_end' => now()->addMonth(),
    ]);
}

test('fake mode generates a caption with hooks and hashtags', function () {
    config(['services.openai.fake' => true]);

    $user = User::factory()->create();
    $this->actingAs($user);

    Livewire::test(CopywritingGenerator::class)
        ->call('generate')
        ->assertSet('generatedHooks', fn ($hooks) => count($hooks) > 0)
        ->assertSet('generatedHashtags', fn ($tags) => count($tags) > 0);
});

test('scheduling a post persists it with status dijadual', function () {
    $user = User::factory()->create();
    subscribeToActivePlan($user);
    $this->actingAs($user);
    $niche = Niche::first();

    Livewire::test(CopywritingGenerator::class)
        ->set('nicheId', $niche->id)
        ->call('generate')
        ->call('schedulePost');

    $post = Post::where('user_id', $user->id)->first();

    expect($post)->not->toBeNull();
    expect($post->status)->toBe('dijadual');
    expect($post->scheduled_at)->not->toBeNull();
    expect($post->niche_id)->toBe($niche->id);
});

test('scheduling without an active subscription is blocked by quota policy', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    Livewire::test(CopywritingGenerator::class)
        ->call('generate')
        ->call('schedulePost')
        ->assertHasErrors(['quota']);

    expect(Post::where('user_id', $user->id)->where('status', 'dijadual')->count())->toBe(0);
});

test('scheduling beyond the monthly quota is blocked', function () {
    $user = User::factory()->create();
    subscribeToActivePlan($user, 'starter'); // 30 post/bulan
    $this->actingAs($user);

    Post::factory()->count(30)->for($user)->create(['status' => 'dijadual']);

    Livewire::test(CopywritingGenerator::class)
        ->call('generate')
        ->call('schedulePost')
        ->assertHasErrors(['quota']);

    expect(Post::where('user_id', $user->id)->where('status', 'dijadual')->count())->toBe(30);
});

test('saving a draft persists it with status draf', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    Livewire::test(CopywritingGenerator::class)
        ->call('generate')
        ->call('saveDraft');

    $post = Post::where('user_id', $user->id)->first();

    expect($post->status)->toBe('draf');
    expect($post->scheduled_at)->toBeNull();
});

test('cannot save without generating a caption first', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    Livewire::test(CopywritingGenerator::class)
        ->call('saveDraft')
        ->assertHasErrors(['generate']);

    expect(Post::where('user_id', $user->id)->count())->toBe(0);
});
