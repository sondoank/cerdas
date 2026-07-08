<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Platform Profile System
    |--------------------------------------------------------------------------
    |
    | Enable/disable the new Platform Profile System for extension-based platforms.
    | When disabled, only existing API-based platforms will work.
    |
    */
    'platform_profiles' => env('ENABLE_PLATFORM_PROFILES', true),
    
    /*
    |--------------------------------------------------------------------------
    | Extension-Based Platforms
    |--------------------------------------------------------------------------
    |
    | List of platforms that use browser extension for auto-filling.
    | These platforms will use ContentAdapterService for AI content generation.
    |
    */
    'extension_platforms' => [
        'olx',
        'kaskus',
        'jualo',
        'tokopedia',
        'shopee',
        'bukalapak',
        'linkedin',
        'facebook',
        'instagram',
        'twitter',
    ],
    
    /*
    |--------------------------------------------------------------------------
    | API-Based Platforms
    |--------------------------------------------------------------------------
    |
    | List of platforms that use direct API integration.
    | These platforms will continue using their existing services.
    |
    */
    'api_platforms' => [
        'medium',
        'blogger',
        'wordpress',
        'tumblr',
        'ghost',
        'substack',
    ],
    
    /*
    |--------------------------------------------------------------------------
    | Flipbook Platforms
    |--------------------------------------------------------------------------
    |
    | Interactive flipbook/document platforms.
    |
    */
    'flipbook_platforms' => [
        'heyzine',
        'fliphtml5',
        'issuu',
        'publuu',
        'flippingbook',
        'flipsnack',
        'joomag',
        'publitas',
    ],
];
