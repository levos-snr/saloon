<?php
// FILE PATH: config/services.php

return [

    'postmark' => ['key' => env('POSTMARK_API_KEY')],
    'resend'   => ['key' => env('RESEND_API_KEY')],

    'ses' => [
        'key'    => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel'              => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Gemini AI  (Google AI Studio)
    |--------------------------------------------------------------------------
    |
    | FREE TIER PLAN (what you're using):
    |   ✓ gemini-2.5-flash       — text, multimodal analysis — FREE
    |   ✗ gemini-2.5-flash-image — image editing             — PAID ONLY (limit: 0 free)
    |   ✗ gemini-3.1-flash-image — image generation          — PAID ONLY (limit: 0 free)
    |
    | This app uses:
    |   gemini-2.5-flash    → detailed style recommendations (FREE ✓)
    |   Pollinations.AI     → style inspiration images       (FREE ✓, no key needed)
    |
    | Get a free Gemini API key: https://aistudio.google.com/apikey
    | To enable Gemini image editing: https://ai.google.dev/pricing (requires billing)
    |
    | Pollinations.AI docs: https://pollinations.ai
    | No API key or account required. Flux model used for photorealistic results.
    */
    'gemini' => [
        'api_key'        => env('GEMINI_API_KEY'),
        'model'          => env('GEMINI_MODEL', 'gemini-2.5-flash'),
        'timeout'        => (int)  env('GEMINI_TIMEOUT', 60),
        'retries'        => (int)  env('GEMINI_RETRIES', 2),
        'retry_delay_ms' => (int)  env('GEMINI_RETRY_DELAY_MS', 500),
        'enabled'        => (bool) env('AR_FEATURE_ENABLED', true),
    ],

];
