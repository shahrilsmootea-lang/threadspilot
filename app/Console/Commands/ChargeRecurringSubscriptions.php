<?php

namespace App\Console\Commands;

use App\Jobs\ChargeRecurringSubscriptionJob;
use App\Models\Subscription;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('subscriptions:charge-recurring')]
#[Description('Dispatch recurring CHIP charge jobs for active subscriptions whose period has ended')]
class ChargeRecurringSubscriptions extends Command
{
    public function handle(): int
    {
        $due = Subscription::where('status', 'active')
            ->where('cancel_at_period_end', false)
            ->where('current_period_end', '<=', now())
            ->whereNotNull('chip_recurring_token')
            ->get();

        foreach ($due as $subscription) {
            ChargeRecurringSubscriptionJob::dispatch($subscription->id);
        }

        $this->info("Dihantar {$due->count()} job caj recurring.");

        return self::SUCCESS;
    }
}
