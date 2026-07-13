<?php

return [
    'source_type' => env('FACEBOOK_SOURCE_TYPE', 'page'),
    'source_id' => env('FACEBOOK_SOURCE_ID', env('FACEBOOK_PAGE_ID', '100352439267767')),
    'profile_id' => env('FACEBOOK_PROFILE_ID', env('FACEBOOK_PAGE_ID', '100352439267767')),
    'page_id' => env('FACEBOOK_PAGE_ID', '100352439267767'),
    'version' => env('FACEBOOK_GRAPH_VERSION', 'v25.0'),
    'encrypted_access_token' => env('FACEBOOK_ACCESS_TOKEN_ENCRYPTED'),
    'cache_minutes' => (int) env('FACEBOOK_CACHE_MINUTES', 10),
];
