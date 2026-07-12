<?php

namespace Database\Seeders;

use App\Models\Plan;
use Illuminate\Database\Seeder;

class PlanSeeder extends Seeder
{
    public function run(): void
    {
        $plans = [
            [
                'slug' => 'starter',
                'name' => 'Starter',
                'price_cents' => 1900,
                'posts_per_month' => 30,
                'threads_accounts_limit' => 1,
                'niches_limit' => 3,
                'features' => ['analytics' => false, 'all_tones' => false, 'priority_ai' => false, 'referral' => false],
                'is_popular' => false,
                'sort_order' => 1,
            ],
            [
                'slug' => 'pro',
                'name' => 'Pro',
                'price_cents' => 3900,
                'posts_per_month' => 150,
                'threads_accounts_limit' => 3,
                'niches_limit' => null,
                'features' => ['analytics' => true, 'all_tones' => true, 'priority_ai' => false, 'referral' => false],
                'is_popular' => true,
                'sort_order' => 2,
            ],
            [
                'slug' => 'business',
                'name' => 'Business',
                'price_cents' => 4900,
                'posts_per_month' => null,
                'threads_accounts_limit' => 5,
                'niches_limit' => null,
                'features' => ['analytics' => true, 'all_tones' => true, 'priority_ai' => true, 'referral' => true],
                'is_popular' => false,
                'sort_order' => 3,
            ],
        ];

        foreach ($plans as $plan) {
            Plan::updateOrCreate(['slug' => $plan['slug']], $plan);
        }
    }
}
