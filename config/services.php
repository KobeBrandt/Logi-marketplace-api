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

    'logi_marketplace' => [
        'base_url' => env('LOGI_MARKETPLACE_BASE_URL', 'https://marketplace.logi.com'),
        // Leave empty to auto-detect; the ID changes on every marketplace deploy.
        'build_id' => env('LOGI_MARKETPLACE_BUILD_ID'),
        'cache_ttl' => (int) env('LOGI_MARKETPLACE_CACHE_TTL', 1800),
        // How long old data may still be served while the marketplace is failing.
        'stale_ttl' => (int) env('LOGI_MARKETPLACE_STALE_TTL', 86400),
    ],

    'api' => [
        // Requests each IP address can make per minute.
        'requests_per_minute' => (int) env('API_REQUESTS_PER_MINUTE', 120),
    ],

    'discord_bot' => [
        // The bot's application ID from the Discord Developer Portal. /discord-bot/invite needs it.
        'client_id' => env('DISCORD_BOT_CLIENT_ID'),
        // View Channel, Send Messages and Embed Links: what /channel-updates needs to post.
        'permissions' => env('DISCORD_BOT_PERMISSIONS', '19456'),
    ],

];
