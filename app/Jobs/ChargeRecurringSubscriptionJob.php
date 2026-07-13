<?php

namespace App\Jobs;

use App\Models\Payment;
use App\Models\Subscription;
use App\Services\Chip\ChipClient;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use RuntimeException;
use Throwable;

/**
 * Caj sebenar recurring_token CHIP tersimpan lepas period langganan tamat. Tak lalui
 * ChipWebhookController — panggilan charge/ ni sinkronus (CHIP pulangkan status terus dalam
 * response), jadi kita kemaskini Subscription/Payment terus di sini, bukan tunggu webhook.
 * (Elak juga isu webhook_logs unique constraint kalau CHIP guna purchase id yang sama setiap
 * bulan untuk recurring charge — external_id + event_type boleh berlanggar antara bulan.)
 */
class ChargeRecurringSubscriptionJob implements ShouldQueue, ShouldBeUnique
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    public array $backoff = [300, 1800, 3600];

    public function __construct(public int $subscriptionId) {}

    public function uniqueId(): string
    {
        // Unik ikut hari supaya retry job yang sama tak duplicate, tapi bulan depan boleh jalan semula.
        return $this->subscriptionId.':'.now()->format('Y-m-d');
    }

    public function handle(ChipClient $client): void
    {
        $subscription = Subscription::with('plan')->find($this->subscriptionId);

        if (! $subscription || $subscription->status !== 'active' || $subscription->cancel_at_period_end) {
            return;
        }

        if (! $subscription->chip_purchase_id || ! $subscription->chip_recurring_token) {
            throw new RuntimeException("Subscription #{$subscription->id}: tiada recurring_token tersimpan — tak boleh auto-caj.");
        }

        $response = $client->chargeRecurring($subscription->chip_purchase_id, $subscription->chip_recurring_token);
        $status = $response['status'] ?? null;

        if (! in_array($status, ['paid', 'completed', 'success'], true)) {
            Log::warning('[CHIP] Caj recurring ditolak', ['subscription_id' => $subscription->id, 'response' => $response]);
            $subscription->update(['status' => 'past_due']);

            return;
        }

        Payment::create([
            'subscription_id' => $subscription->id,
            'user_id' => $subscription->user_id,
            'chip_purchase_id' => ($response['id'] ?? $subscription->chip_purchase_id).'_'.now()->timestamp,
            'amount_cents' => $subscription->plan->price_cents,
            'currency' => 'MYR',
            'status' => 'paid',
            'payment_method' => $response['payment_method'] ?? 'recurring',
            'paid_at' => now(),
            'raw_payload' => $response,
        ]);

        $subscription->update([
            'status' => 'active',
            'current_period_start' => now(),
            'current_period_end' => now()->addMonth(),
            // Sesetengah gateway keluarkan token baru setiap caj — simpan yang terkini kalau ada.
            'chip_recurring_token' => $response['recurring_token'] ?? $subscription->chip_recurring_token,
        ]);
    }

    public function failed(Throwable $exception): void
    {
        $subscription = Subscription::find($this->subscriptionId);

        Log::error('[CHIP] Job caj recurring gagal selepas semua percubaan', [
            'subscription_id' => $this->subscriptionId,
            'error' => $exception->getMessage(),
        ]);

        $subscription?->update(['status' => 'past_due']);
    }
}
