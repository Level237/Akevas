<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Domaines des 4 portails Akevas
    |--------------------------------------------------------------------------
    */
    'domains' => [
        'client' => env('AKEVAS_DOMAIN_CLIENT', 'akevas.test'),
        'admin' => env('AKEVAS_DOMAIN_ADMIN', 'ops.akevas.test'),
        'seller' => env('AKEVAS_DOMAIN_SELLER', 'seller.akevas.test'),
        'delivery' => env('AKEVAS_DOMAIN_DELIVERY', 'delivery.akevas.test'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Configuration du Backend API (akevas-api)
    |--------------------------------------------------------------------------
    */
    'api' => [
        'base_url' => rtrim((string) env('AKEVAS_API_URL', 'http://127.0.0.1:8001/api'), '/'),
        'storage_url' => rtrim((string) env('AKEVAS_API_STORAGE_URL', 'http://127.0.0.1:8001/storage'), '/'),
        'timeout' => (int) env('AKEVAS_API_TIMEOUT', 15),
        'connect_timeout' => (int) env('AKEVAS_API_CONNECT_TIMEOUT', 5),
        'verify_ssl' => filter_var(env('AKEVAS_API_VERIFY_SSL', true), FILTER_VALIDATE_BOOLEAN),
    ],

    /*
    |--------------------------------------------------------------------------
    | Cache BFF (en secondes)
    |--------------------------------------------------------------------------
    */
    'cache' => [
        'catalog_ttl' => (int) env('AKEVAS_CACHE_CATALOG_TTL', 300),
        'geo_ttl' => (int) env('AKEVAS_CACHE_GEO_TTL', 3600),
    ],

    /*
    |--------------------------------------------------------------------------
    | Deep Linking Application Mobile (Android App Links & iOS Universal Links)
    |--------------------------------------------------------------------------
    */
    'mobile' => [
        'scheme' => env('AKEVAS_MOBILE_SCHEME', 'akevas'),
        'android_package' => env('AKEVAS_MOBILE_ANDROID_PACKAGE', 'com.level.akevas'),
        'android_sha256_fingerprints' => array_values(array_filter(array_map(
            static fn (string $fp): string => trim($fp),
            explode(',', (string) env('AKEVAS_MOBILE_ANDROID_SHA256', '')),
        ))),
        'ios_team_id' => trim((string) env('AKEVAS_MOBILE_IOS_TEAM_ID', '')),
        'ios_bundle_id' => trim((string) env('AKEVAS_MOBILE_IOS_BUNDLE_ID', 'com.level.akevas')),
        'play_store_url' => env('AKEVAS_MOBILE_PLAY_STORE_URL', 'https://play.google.com/store/apps/details?id=com.level.akevas'),
        'app_store_url' => env('AKEVAS_MOBILE_APP_STORE_URL', ''),
    ],
];
