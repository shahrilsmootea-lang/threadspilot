<?php

use App\Jobs\ChargeRecurringSubscriptionJob;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Queue;

function makeActiveSubscriptionDueForRecurringCharge(array $overrides = []): Subscription
{
    $user = User::factory()->create();
    $plan = Plan::firstOrCreate(['slug' => 'pro-recurring-test'], [
        'name' => 'Pro', 'price_cents' => 3900,
        'posts_per_month' => 150, 'threads_accounts_limit' => 3, 'niches_limit' => null,
        'features' => [], 'is_popular' => true, 'sort_order' => 1,
    ]);

    return Subscription::create(array_merge([
        'user_id' => $user->id,
        'plan_id' => $plan->id,
        'chip_purchase_id' => 'purchase_recurring_'.$user->id,
        'chip_recurring_token' => 'tok_test_123',
        'status' => 'active',
        'current_period_start' => now()->subMonth(),
        'current_period_end' => now()->subDay(),
        'cancel_at_period_end' => false,
    ], $overrides));
}

test('command dispatches a charge job for each active subscription past its period end', function () {
    Queue::fake();
    config(['services.chip.fake' => false]);

    $due = makeActiveSubscriptionDueForRecurringCharge();
    $notDueYet = makeActiveSubscriptionDueForRecurringCharge(['current_period_end' => now()->addWeek()]);
    $cancelling = makeActiveSubscriptionDueForRecurringCharge(['cancel_at_period_end' => true]);
    $noToken = makeActiveSubscriptionDueForRecurringCharge(['chip_recurring_token' => null]);

    $this->artisan('subscriptions:charge-recurring')->assertSuccessful();

    Queue::assertPushed(ChargeRecurringSubscriptionJob::class, 1);
    Queue::assertPushed(fn (ChargeRecurringSubscriptionJob $job) => $job->subscriptionId === $due->id);
});

test('a successful recurring charge extends the period and records a payment', function () {
    config(['services.chip.fake' => false]);

    Http::fake([
        'gate.chip-in.asia/*' => Http::response(['id' => 'charge_1', 'status' => 'paid', 'payment_method' => 'visa'], 200),
    ]);

    $subscription = makeActiveSubscriptionDueForRecurringCharge();
    $oldPeriodEnd = $subscription->current_period_end;

    (new ChargeRecurringSubscriptionJob($subscription->id))->handle(app(App\Services\Chip\ChipClient::class));

    $subscription->refresh();
    expect($subscription->status)->toBe('active');
    expect($subscription->current_period_end->gt($oldPeriodEnd))->toBeTrue();
    expect($subscription->payments()->where('status', 'paid')->count())->toBe(1);
});

test('a declined recurring charge marks the subscription past_due without creating a payment', function () {
    config(['services.chip.fake' => false]);

    Http::fake([
        'gate.chip-in.asia/*' => Http::response(['id' => 'charge_2', 'status' => 'failed'], 200),
    ]);

    $subscription = makeActiveSubscriptionDueForRecurringCharge();

    (new ChargeRecurringSubscriptionJob($subscription->id))->handle(app(App\Services\Chip\ChipClient::class));

    $subscription->refresh();
    expect($subscription->status)->toBe('past_due');
    expect($subscription->payments()->count())->toBe(0);
});

test('a subscription without a recurring token throws instead of silently skipping', function () {
    config(['services.chip.fake' => false]);

    $subscription = makeActiveSubscriptionDueForRecurringCharge(['chip_recurring_token' => null]);

    expect(fn () => (new ChargeRecurringSubscriptionJob($subscription->id))->handle(app(App\Services\Chip\ChipClient::class)))
        ->toThrow(RuntimeException::class);
});
