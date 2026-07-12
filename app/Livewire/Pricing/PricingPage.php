<?php

namespace App\Livewire\Pricing;

use App\Models\Plan;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class PricingPage extends Component
{
    protected function descriptions(): array
    {
        return [
            'starter' => 'Untuk yang baru mula jual online',
            'pro' => 'Untuk seller aktif & affiliate marketer',
            'business' => 'Untuk agency & tim seller besar',
        ];
    }

    protected function featuresFor(Plan $plan): array
    {
        $features = [
            $plan->posts_per_month ? "{$plan->posts_per_month} post/bulan" : 'Post tanpa had',
            "{$plan->threads_accounts_limit} akaun Threads",
            $plan->niches_limit ? "{$plan->niches_limit} niche" : 'Semua niche',
        ];

        if ($plan->features['analytics'] ?? false) {
            $features[] = 'Analytics penuh';
        }

        if ($plan->features['priority_ai'] ?? false) {
            $features[] = 'Priority AI processing';
        } else {
            $features[] = 'AI copywriting asas';
        }

        if ($plan->features['referral'] ?? false) {
            $features[] = 'Program referral';
        }

        return $features;
    }

    public function render()
    {
        $currentPlanId = auth()->user()?->subscription?->isActive() ? auth()->user()->subscription->plan_id : null;

        $plans = Plan::where('active', true)->orderBy('sort_order')->get()->map(fn (Plan $plan) => [
            'id' => $plan->id,
            'slug' => $plan->slug,
            'name' => $plan->name,
            'desc' => $this->descriptions()[$plan->slug] ?? '',
            'price' => 'RM'.number_format($plan->price_cents / 100, 0),
            'popular' => $plan->is_popular,
            'features' => $this->featuresFor($plan),
            'isCurrent' => $plan->id === $currentPlanId,
        ]);

        return view('livewire.pricing.pricing-page', [
            'plans' => $plans,
        ]);
    }
}
