<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'google' => [
        'client_id' => env('GOOGLE_CLIENT_ID'),
        'client_secret' => env('GOOGLE_CLIENT_SECRET'),
        'redirect' => env('GOOGLE_REDIRECT_URI'),
    ],

    'openai' => [
        'api_key' => env('OPENAI_API_KEY'),
        'model' => env('OPENAI_MODEL', 'gpt-4o-mini'),
        'fake' => env('AI_FAKE_MODE', true),
    ],

    'threads' => [
        'client_id' => env('THREADS_CLIENT_ID'),
        'client_secret' => env('THREADS_CLIENT_SECRET'),
        'redirect' => env('THREADS_REDIRECT_URI'),
        'fake' => env('THREADS_FAKE_MODE', true),
        // 'extension' (Cara B, default — posting via Chrome extension) atau 'api' (Cara A, Meta App diluluskan).
        'mode' => env('THREADS_MODE', 'extension'),
        // Berapa lama post kekal 'menghantar' (di-claim extension) sebelum reset balik ke 'dijadual'.
        'claim_timeout_minutes' => env('THREADS_CLAIM_TIMEOUT_MINUTES', 5),
    ],

    'chip' => [
        // Tukar CHIP_ENV=test|live dalam .env untuk suis antara secret key test/live —
        // TAK PERNAH guna live key untuk ujian tempatan.
        'env' => env('CHIP_ENV', 'test'),
        'secret_key' => env('CHIP_ENV', 'test') === 'live'
            ? env('CHIP_SECRET_KEY_LIVE')
            : env('CHIP_SECRET_KEY_TEST'),
        'brand_id' => env('CHIP_BRAND_ID'),
        'webhook_public_key' => env('CHIP_WEBHOOK_PUBLIC_KEY'),
        'fake' => env('CHIP_FAKE_MODE', true),
    ],

    'short_links' => [
        'base_url' => env('SHORT_LINK_BASE_URL'),
    ],

];
