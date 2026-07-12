<?php

use App\Models\Plan;
use App\Models\Subscription;
use App\Models\User;
use App\Models\WebhookLog;
use Illuminate\Support\Facades\Queue;

function generateChipTestKeypair(): array
{
    // Sesetengah persekitaran Windows PHP tidak jumpa openssl.cnf secara automatik
    // (isu dev tempatan sahaja — production Linux tak perlukan ini).
    $config = [];
    foreach (['C:/PHP84/extras/ssl/openssl.cnf', 'C:/xampp/php/extras/ssl/openssl.cnf'] as $path) {
        if (file_exists($path)) {
            $config['config'] = $path;
            break;
        }
    }

    $res = openssl_pkey_new(['private_key_bits' => 2048, 'private_key_type' => OPENSSL_KEYTYPE_RSA] + $config);
    openssl_pkey_export($res, $privateKey, null, $config);
    $publicKey = openssl_pkey_get_details($res)['key'];

    return [$privateKey, $publicKey];
}

function signChipPayload(string $body, string $privateKey): string
{
    openssl_sign($body, $signature, $privateKey, OPENSSL_ALGO_SHA256);

    return base64_encode($signature);
}

beforeEach(function () {
    [$this->privateKey, $this->publicKey] = generateChipTestKeypair();
    config(['services.chip.webhook_public_key' => $this->publicKey]);
});

test('webhook with a valid signature is accepted and dispatches processing', function () {
    Queue::fake();

    $body = json_encode(['id' => 'purchase_123', 'status' => 'paid']);
    $signature = signChipPayload($body, $this->privateKey);

    $response = $this->call('POST', '/api/webhooks/chip', [], [], [], [
        'CONTENT_TYPE' => 'application/json',
        'HTTP_X-Signature' => $signature,
    ], $body);

    $response->assertOk();
    $response->assertJson(['status' => 'accepted']);

    $log = WebhookLog::first();
    expect($log->signature_valid)->toBeTrue();

    Queue::assertPushed(App\Jobs\ProcessChipWebhookJob::class);
});

test('webhook with an invalid signature is rejected and does not dispatch processing', function () {
    Queue::fake();

    $body = json_encode(['id' => 'purchase_999', 'status' => 'paid']);

    $response = $this->call('POST', '/api/webhooks/chip', [], [], [], [
        'CONTENT_TYPE' => 'application/json',
        'HTTP_X-Signature' => base64_encode('garbage-signature'),
    ], $body);

    $response->assertStatus(400);

    $log = WebhookLog::first();
    expect($log->signature_valid)->toBeFalse();

    Queue::assertNotPushed(App\Jobs\ProcessChipWebhookJob::class);
});

test('duplicate webhook deliveries are idempotent', function () {
    Queue::fake();

    $body = json_encode(['id' => 'purchase_dup', 'status' => 'paid']);
    $signature = signChipPayload($body, $this->privateKey);

    $this->call('POST', '/api/webhooks/chip', [], [], [], ['CONTENT_TYPE' => 'application/json', 'HTTP_X-Signature' => $signature], $body);
    $response = $this->call('POST', '/api/webhooks/chip', [], [], [], ['CONTENT_TYPE' => 'application/json', 'HTTP_X-Signature' => $signature], $body);

    $response->assertJson(['status' => 'duplicate']);
    expect(WebhookLog::count())->toBe(1);
});

test('processing a paid webhook activates the pending subscription', function () {
    $user = User::factory()->create();
    $plan = Plan::create([
        'slug' => 'pro-test', 'name' => 'Pro', 'price_cents' => 3900,
        'posts_per_month' => 150, 'threads_accounts_limit' => 3, 'niches_limit' => null,
        'features' => [], 'is_popular' => true, 'sort_order' => 1,
    ]);

    $subscription = Subscription::create([
        'user_id' => $user->id,
        'plan_id' => $plan->id,
        'chip_purchase_id' => 'purchase_activate_me',
        'status' => 'pending',
    ]);

    $log = WebhookLog::create([
        'provider' => 'chip',
        'event_type' => 'paid',
        'external_id' => 'purchase_activate_me',
        'payload' => ['id' => 'purchase_activate_me', 'status' => 'paid'],
        'signature_valid' => true,
    ]);

    (new App\Jobs\ProcessChipWebhookJob($log->id))->handle(app(App\Services\Chip\SubscriptionActivationService::class));

    $subscription->refresh();
    expect($subscription->status)->toBe('active');
    expect($subscription->current_period_end)->not->toBeNull();
    expect($user->payments()->count())->toBe(1);
});
