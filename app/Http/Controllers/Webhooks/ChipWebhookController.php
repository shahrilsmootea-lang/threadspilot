<?php

namespace App\Http\Controllers\Webhooks;

use App\Http\Controllers\Controller;
use App\Jobs\ProcessChipWebhookJob;
use App\Models\WebhookLog;
use App\Services\Chip\ChipWebhookVerifier;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ChipWebhookController extends Controller
{
    public function __invoke(Request $request, ChipWebhookVerifier $verifier): JsonResponse
    {
        $signature = $request->header('X-Signature');
        $valid = $verifier->verify($request->getContent(), $signature);

        $payload = $request->json()->all();
        $externalId = $payload['id'] ?? $request->header('X-Event-Id', (string) \Illuminate\Support\Str::uuid());
        $eventType = $payload['event_type'] ?? ($payload['status'] ?? 'unknown');

        // Idempotent: CHIP boleh retry webhook sehingga 8x — elak proses dua kali via unique constraint.
        $existing = WebhookLog::where('provider', 'chip')
            ->where('external_id', $externalId)
            ->where('event_type', $eventType)
            ->first();

        if ($existing) {
            return response()->json(['status' => 'duplicate']);
        }

        $log = WebhookLog::create([
            'provider' => 'chip',
            'event_type' => $eventType,
            'external_id' => $externalId,
            'payload' => $payload,
            'signature_valid' => $valid,
        ]);

        if (! $valid) {
            return response()->json(['error' => 'invalid signature'], 400);
        }

        ProcessChipWebhookJob::dispatch($log->id);

        return response()->json(['status' => 'accepted']);
    }
}
