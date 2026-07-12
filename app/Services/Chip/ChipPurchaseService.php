<?php

namespace App\Services\Chip;

use App\Models\Plan;
use App\Models\User;
use Illuminate\Support\Str;

class ChipPurchaseService
{
    public function __construct(protected ChipClient $client) {}

    /**
     * @return array{purchase_id: string, checkout_url: string}
     */
    public function createSubscriptionPurchase(User $user, Plan $plan): array
    {
        if (config('services.chip.fake')) {
            return $this->fakePurchase($user, $plan);
        }

        $response = $this->client->createPurchase([
            'brand_id' => config('services.chip.brand_id'),
            'client' => [
                'email' => $user->email,
                'full_name' => $user->name,
            ],
            'purchase' => [
                'currency' => 'MYR',
                'products' => [
                    ['name' => "ThreadPilot {$plan->name}", 'price' => $plan->price_cents],
                ],
            ],
            // reference dihurai balik dalam ProcessChipWebhookJob untuk padankan purchase -> plan -> user.
            'reference' => "plan:{$plan->id}:user:{$user->id}",
            'success_redirect' => route('billing.success'),
            'failure_redirect' => route('billing.failure'),
            'success_callback' => route('webhooks.chip'),
        ]);

        return [
            'purchase_id' => $response['id'],
            'checkout_url' => $response['checkout_url'],
        ];
    }

    protected function fakePurchase(User $user, Plan $plan): array
    {
        return [
            'purchase_id' => 'fake_purchase_'.Str::random(16),
            'checkout_url' => route('billing.fake-checkout', ['plan' => $plan->id]),
        ];
    }
}
