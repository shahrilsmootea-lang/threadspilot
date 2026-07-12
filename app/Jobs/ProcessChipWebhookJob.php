<?php

namespace App\Jobs;

use App\Models\Subscription;
use App\Models\WebhookLog;
use App\Services\Chip\SubscriptionActivationService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ProcessChipWebhookJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(public int $webhookLogId) {}

    public function handle(SubscriptionActivationService $activation): void
    {
        $log = WebhookLog::find($this->webhookLogId);

        if (! $log || $log->processed_at || ! $log->signature_valid) {
            return;
        }

        $payload = $log->payload;
        $purchaseId = $payload['id'] ?? null;
        $status = $payload['status'] ?? null;

        $subscription = $purchaseId
            ? Subscription::where('chip_purchase_id', $purchaseId)->first()
            : null;

        if ($subscription && in_array($status, ['paid', 'completed', 'success'], true)) {
            $activation->activate($subscription, $payload);
        } elseif ($subscription && in_array($status, ['failed', 'cancelled', 'expired'], true)) {
            $subscription->update(['status' => 'expired']);
        }

        $log->update(['processed_at' => now()]);
    }
}
