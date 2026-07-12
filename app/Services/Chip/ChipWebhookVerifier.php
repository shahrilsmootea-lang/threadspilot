<?php

namespace App\Services\Chip;

class ChipWebhookVerifier
{
    /**
     * Sahkan X-Signature: RSA-SHA256 atas bait mentah body request, terhadap
     * public key webhook yang didaftarkan di portal CHIP (bukan diambil live).
     */
    public function verify(string $rawBody, ?string $signatureBase64): bool
    {
        $publicKey = config('services.chip.webhook_public_key');

        if (! $signatureBase64 || ! $publicKey) {
            return false;
        }

        $signature = base64_decode($signatureBase64, strict: true);

        if ($signature === false) {
            return false;
        }

        return openssl_verify($rawBody, $signature, $publicKey, OPENSSL_ALGO_SHA256) === 1;
    }
}
