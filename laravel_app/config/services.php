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

    'facebook' => [
        'page_id' => env('FACEBOOK_PAGE_ID'),
        'profile_id' => env('FACEBOOK_PROFILE_ID'),
        'source_type' => env('FACEBOOK_SOURCE_TYPE', 'page'),
        'source_id' => env('FACEBOOK_SOURCE_ID'),
        'graph_version' => env('FACEBOOK_GRAPH_VERSION', 'v25.0'),
        'access_token_encrypted' => env('FACEBOOK_ACCESS_TOKEN_ENCRYPTED'),
        'cache_minutes' => (int) env('FACEBOOK_CACHE_MINUTES', 10),
    ],

];
