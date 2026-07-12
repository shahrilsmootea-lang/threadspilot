<?php

namespace App\Services\Chip;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;

/**
 * Wrapper HTTP nipis untuk CHIP Collect API (chip-in.asia). Tidak boleh diuji
 * end-to-end tanpa secret key sebenar — guna CHIP_FAKE_MODE=true untuk dev tempatan.
 */
class ChipClient
{
    protected function client(): PendingRequest
    {
        return Http::baseUrl('https://gate.chip-in.asia/api/v1/')
            ->withToken(config('services.chip.secret_key'))
            ->acceptJson();
    }

    public function createPurchase(array $payload): array
    {
        return $this->client()->post('purchases/', $payload)->throw()->json();
    }

    public function getPurchase(string $purchaseId): array
    {
        return $this->client()->get("purchases/{$purchaseId}/")->throw()->json();
    }

    public function chargeRecurring(string $purchaseId, string $recurringToken): array
    {
        return $this->client()->post("purchases/{$purchaseId}/charge/", [
            'recurring_token' => $recurringToken,
        ])->throw()->json();
    }

    public function cancelPurchase(string $purchaseId): array
    {
        return $this->client()->post("purchases/{$purchaseId}/cancel/")->throw()->json();
    }
}
