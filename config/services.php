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
    'mpesa' => [
    'env' => env('MPESA_ENV', 'sandbox'),
    // STK push is only offered to donors when production credentials exist,
    // unless MPESA_STK_ENABLED overrides it (true/false). Sandbox shortcode
    // 174379 moves no money, so it must never be shown as a live prompt.
    'stk_enabled' => env('MPESA_STK_ENABLED'),
    'consumer_key' => env('MPESA_CONSUMER_KEY'),
    'consumer_secret' => env('MPESA_CONSUMER_SECRET'),
    'shortcode' => env('MPESA_SHORTCODE'),
    'passkey' => env('MPESA_PASSKEY'),
    'callback_url' => env('MPESA_CALLBACK_URL'),
    // The callback endpoint is public. A shared secret (?token=...) and/or a
    // list of allowed caller IPs is required before a callback is trusted.
    'callback_secret' => env('MPESA_CALLBACK_SECRET'),
    'callback_ips' => array_values(array_filter(explode(',', (string) env('MPESA_CALLBACK_IPS', '')))),
    'base_url' => env('MPESA_ENV') === 'production'
        ? 'https://api.safaricom.co.ke'
        : 'https://sandbox.safaricom.co.ke',
],
    'paystack' => [
        // Master switch for the Card tab: pausing the account does not mean
        // removing its keys.
        'enabled' => (bool) env('PAYSTACK_ENABLED', true),
        'public_key' => env('PAYSTACK_PUBLIC_KEY'),
        'secret_key' => env('PAYSTACK_SECRET_KEY'),
        'callback_url' => env('PAYSTACK_CALLBACK_URL'),
    ],
    'paypal' => [
        // The site has an account switch of its own: even with credentials in
        // place, setting PAYPAL_ENABLED=false hides the PayPal tab and refuses
        // its endpoints (an account can be there and still not be able to take
        // payments).
        'enabled' => (bool) env('PAYPAL_ENABLED', true),
        // sandbox or live. The live client ID/secret pair only works against
        // api-m.paypal.com. Never expose the secret to the browser.
        'mode' => env('PAYPAL_MODE', 'sandbox'),
        'client_id' => env('PAYPAL_CLIENT_ID'),
        'client_secret' => env('PAYPAL_CLIENT_SECRET'),
        // Created under the REST app's webhooks. Without it, callbacks are refused.
        'webhook_id' => env('PAYPAL_WEBHOOK_ID'),
        // PayPal does not support KES, so orders are charged in USD.
        'currency' => env('PAYPAL_CURRENCY', 'USD'),
        // Only what the donor sees next to the amount input.
        'symbol' => env('PAYPAL_SYMBOL', '$'),
    ],
    'health' => [
        // Shared secret the uptime monitor sends in X-Health-Token when it
        // posts its report to /health-report.
        'token' => env('HEALTH_TOKEN'),
    ],
    'sms' => [
        // Donation acknowledgements go out only when this is switched on and
        // the Africa's Talking credentials are present.
        'enabled' => (bool) env('SMS_ENABLED', false),
        'username' => env('SMS_USERNAME'),
        'api_key' => env('SMS_API_KEY'),
        'sender_id' => env('SMS_SENDER_ID'),
        'endpoint' => env('SMS_ENDPOINT', 'https://api.africastalking.com/version1/messaging'),
    ],
];
