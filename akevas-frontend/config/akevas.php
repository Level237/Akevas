<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Domaines des 4 portails Akevas
    |--------------------------------------------------------------------------
    */
    'domains' => [
        'client' => env('AKEVAS_DOMAIN_CLIENT', 'akevas.test'),
        'admin' => env('AKEVAS_DOMAIN_ADMIN', 'admin.akevas.test'),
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
        'catalog_ttl' => (int) env('AKEVAS_CACHE_CATALOG_TTL', 120),
        'geo_ttl' => (int) env('AKEVAS_CACHE_GEO_TTL', 3600),
    ],
];
