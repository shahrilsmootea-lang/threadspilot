<?php

namespace App\Policies;

use App\Models\Post;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class PostPolicy
{
    /**
     * Kuatkuasa kuota bulanan plan sebelum benarkan generate/jadual post baru.
     * Draf tidak dikira dalam kuota — hanya post yang dijadual/diterbitkan.
     */
    public function create(User $user): Response
    {
        $subscription = $user->subscription;

        if (! $subscription || ! $subscription->isActive()) {
            return Response::deny('Sila langgan plan dahulu untuk mula jana & jadual post.');
        }

        $plan = $subscription->plan;

        if ($plan->posts_per_month === null) {
            return Response::allow();
        }

        $usedThisMonth = $user->posts()
            ->whereIn('status', ['dijadual', 'diterbitkan'])
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        if ($usedThisMonth >= $plan->posts_per_month) {
            return Response::deny("Kuota bulanan anda ({$plan->posts_per_month} post) dah habis. Upgrade plan untuk teruskan.");
        }

        return Response::allow();
    }

    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Post $post): bool
    {
        return $user->id === $post->user_id;
    }

    public function update(User $user, Post $post): bool
    {
        return $user->id === $post->user_id;
    }

    public function delete(User $user, Post $post): bool
    {
        return $user->id === $post->user_id;
    }
}
