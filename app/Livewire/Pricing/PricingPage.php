<?php

namespace App\Livewire\Pricing;

use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class PricingPage extends Component
{
    // TODO(Phase 9): ganti dengan data jadual `plans` sebenar + wire CTA ke CHIP checkout.
    protected function plans(): array
    {
        return [
            [
                'slug' => 'starter',
                'name' => 'Starter',
                'desc' => 'Untuk yang baru mula jual online',
                'price' => 'RM19',
                'popular' => false,
                'features' => ['30 post/bulan', '1 akaun Threads', '3 niche', 'AI copywriting asas'],
            ],
            [
                'slug' => 'pro',
                'name' => 'Pro',
                'desc' => 'Untuk seller aktif & affiliate marketer',
                'price' => 'RM39',
                'popular' => true,
                'features' => ['150 post/bulan', '3 akaun Threads', 'Semua niche', 'Analytics penuh', 'AI hook generator'],
            ],
            [
                'slug' => 'business',
                'name' => 'Business',
                'desc' => 'Untuk agency & tim seller besar',
                'price' => 'RM49',
                'popular' => false,
                'features' => ['Post tanpa had', '5 akaun Threads', 'Priority AI processing', 'Program referral', 'Support keutamaan'],
            ],
        ];
    }

    public function render()
    {
        return view('livewire.pricing.pricing-page', [
            'plans' => $this->plans(),
        ]);
    }
}
