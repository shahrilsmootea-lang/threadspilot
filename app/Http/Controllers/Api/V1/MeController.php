<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MeController extends Controller
{
    public function show(Request $request): JsonResponse
    {
        $user = $request->user();
        $subscription = $user->subscription;

        return response()->json([
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'plan' => $subscription?->isActive() ? $subscription->plan->name : null,
            'threads_accounts' => $user->threadsAccounts()->where('status', 'connected')->get()
                ->map(fn ($acc) => [
                    'id' => $acc->id,
                    'username' => $acc->username,
                    'connected_at' => $acc->connected_at,
                ]),
        ]);
    }
}
