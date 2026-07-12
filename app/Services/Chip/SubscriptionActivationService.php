<?php

namespace App\Services\Chip;

use App\Models\Payment;
use App\Models\Subscription;
use App\Services\ReferralService;

/**
 * Logik kongsi untuk aktifkan langganan lepas pembayaran berjaya — dipanggil
 * oleh ProcessChipWebhookJob (mod sebenar) dan BillingController (mod fake).
 */
class SubscriptionActivationService
{
    public function __construct(protected ReferralService $referrals) {}

    public function activate(Subscription $subscription, array $paymentPayload = []): void
    {
        $subscription->update([
            'status' => 'active',
            'current_period_start' => now(),
            'current_period_end' => now()->addMonth(),
            'chip_recurring_token' => $paymentPayload['recurring_token'] ?? $subscription->chip_recurring_token,
        ]);

        Payment::create([
            'subscription_id' => $subscription->id,
            'user_id' => $subscription->user_id,
            'chip_purchase_id' => $paymentPayload['id'] ?? $subscription->chip_purchase_id.'_'.now()->timestamp,
            'amount_cents' => $subscription->plan->price_cents,
            'currency' => 'MYR',
            'status' => 'paid',
            'payment_method' => $paymentPayload['payment_method'] ?? 'fpx',
            'paid_at' => now(),
            'raw_payload' => $paymentPayload,
        ]);

        $this->referrals->creditForActivation($subscription->fresh());
    }
}
