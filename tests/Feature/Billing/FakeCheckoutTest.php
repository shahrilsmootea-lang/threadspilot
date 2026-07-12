<?php

use App\Models\Plan;
use App\Models\Subscription;
use App\Models\User;
use Database\Seeders\PlanSeeder;

beforeEach(function () {
    config(['services.chip.fake' => true]);
    $this->seed(PlanSeeder::class);
});

test('checkout creates a pending subscription and redirects to the fake checkout page', function () {
    $user = User::factory()->create();
    $plan = Plan::where('slug', 'pro')->firstOrFail();

    $this->actingAs($user)
        ->post(route('billing.checkout', $plan))
        ->assertRedirect(route('billing.fake-checkout', $plan));

    $subscription = Subscription::where('user_id', $user->id)->first();
    expect($subscription->status)->toBe('pending');
    expect($subscription->plan_id)->toBe($plan->id);
});

test('confirming the fake checkout activates the subscription', function () {
    $user = User::factory()->create();
    $plan = Plan::where('slug', 'pro')->firstOrFail();

    $this->actingAs($user)->post(route('billing.checkout', $plan));

    $this->actingAs($user)
        ->post(route('billing.fake-checkout.confirm', $plan))
        ->assertRedirect(route('tetapan'));

    $subscription = Subscription::where('user_id', $user->id)->first();
    expect($subscription->status)->toBe('active');
    expect($user->payments()->count())->toBe(1);
});

test('fake checkout routes are unavailable when CHIP_FAKE_MODE is off', function () {
    config(['services.chip.fake' => false]);

    $user = User::factory()->create();
    $plan = Plan::where('slug', 'pro')->firstOrFail();

    $this->actingAs($user)
        ->get(route('billing.fake-checkout', $plan))
        ->assertNotFound();
});
