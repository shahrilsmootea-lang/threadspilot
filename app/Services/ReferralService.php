<?php

namespace App\Services;

use App\Models\Referral;
use App\Models\ReferralCredit;
use App\Models\Subscription;

class ReferralService
{
    public const CREDIT_AMOUNT_CENTS = 1000; // RM10

    /**
     * Kreditkan RM10 kepada perujuk bila rakan yang dirujuk aktifkan langganan
     * BERBAYAR PERTAMA mereka (bukan setiap renewal).
     */
    public function creditForActivation(Subscription $subscription): void
    {
        $user = $subscription->user;

        if (! $user->referred_by_user_id) {
            return;
        }

        $isFirstPayment = $user->payments()->where('status', 'paid')->count() <= 1;

        if (! $isFirstPayment) {
            return;
        }

        $referral = Referral::firstOrCreate(
            ['referred_user_id' => $user->id],
            [
                'referrer_user_id' => $user->referred_by_user_id,
                'referral_code_used' => $user->referredBy?->referral_code ?? '',
                'status' => 'pending',
            ]
        );

        if ($referral->status === 'credited') {
            return;
        }

        $referrer = $user->referredBy;

        if (! $referrer) {
            return;
        }

        $balanceBefore = $referrer->referralCredits()->sum('amount_cents');

        ReferralCredit::create([
            'user_id' => $referrer->id,
            'referral_id' => $referral->id,
            'amount_cents' => self::CREDIT_AMOUNT_CENTS,
            'reason' => "Rakan ({$user->name}) melanggan plan pertama melalui kod rujukan anda",
            'balance_after_cents' => $balanceBefore + self::CREDIT_AMOUNT_CENTS,
        ]);

        $referral->update(['status' => 'credited', 'credited_at' => now()]);
    }
}
