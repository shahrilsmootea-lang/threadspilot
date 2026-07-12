<?php

use App\Models\Plan;
use App\Models\Subscription;
use App\Models\User;
use App\Services\Chip\SubscriptionActivationService;
use Database\Seeders\PlanSeeder;

beforeEach(function () {
    $this->seed(PlanSeeder::class);
});

test('referrer is credited RM10 when the referred user activates their first paid subscription', function () {
    $referrer = User::factory()->create();
    $referred = User::factory()->create(['referred_by_user_id' => $referrer->id]);
    $plan = Plan::where('slug', 'pro')->firstOrFail();

    $subscription = Subscription::create([
        'user_id' => $referred->id,
        'plan_id' => $plan->id,
        'chip_purchase_id' => 'purchase_ref_test',
        'status' => 'pending',
    ]);

    app(SubscriptionActivationService::class)->activate($subscription, ['id' => 'purchase_ref_test']);

    expect($referrer->referralCredits()->sum('amount_cents'))->toBe(1000);
    expect($referrer->referralsMade()->where('status', 'credited')->count())->toBe(1);
});

test('referrer is not credited twice for renewal payments', function () {
    $referrer = User::factory()->create();
    $referred = User::factory()->create(['referred_by_user_id' => $referrer->id]);
    $plan = Plan::where('slug', 'pro')->firstOrFail();

    // Pembayaran pertama (aktifkan)
    $sub1 = Subscription::create(['user_id' => $referred->id, 'plan_id' => $plan->id, 'chip_purchase_id' => 'purchase_1', 'status' => 'pending']);
    app(SubscriptionActivationService::class)->activate($sub1, ['id' => 'purchase_1']);

    // Renewal bulan berikutnya (subscription row sama, payment baru)
    app(SubscriptionActivationService::class)->activate($sub1->fresh(), ['id' => 'purchase_1_renewal']);

    expect($referrer->referralCredits()->count())->toBe(1);
    expect($referrer->referralCredits()->sum('amount_cents'))->toBe(1000);
});

test('user with no referrer does not trigger any credit', function () {
    $user = User::factory()->create(['referred_by_user_id' => null]);
    $plan = Plan::where('slug', 'starter')->firstOrFail();

    $subscription = Subscription::create(['user_id' => $user->id, 'plan_id' => $plan->id, 'chip_purchase_id' => 'purchase_no_ref', 'status' => 'pending']);
    app(SubscriptionActivationService::class)->activate($subscription, ['id' => 'purchase_no_ref']);

    expect(App\Models\ReferralCredit::count())->toBe(0);
});
