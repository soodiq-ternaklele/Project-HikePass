<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Cross-Origin Resource Sharing (CORS) - Week 13
    |--------------------------------------------------------------------------
    |
    | Frontend (mis. http://localhost:3000) berjalan di origin berbeda dengan
    | API Laravel (http://127.0.0.1:8000). Origin yang diizinkan diatur lewat
    | FRONTEND_URL (boleh lebih dari satu, pisahkan dengan koma).
    |
    */

    'paths' => ['api/*', 'sanctum/csrf-cookie'],

    'allowed_methods' => ['*'],

    'allowed_origins' => array_values(array_filter(array_map(
        'trim',
        explode(',', (string) env('FRONTEND_URL', 'http://localhost:3000,http://127.0.0.1:3000')),
    ))),

    'allowed_origins_patterns' => [],

    'allowed_headers' => ['*'],

    'exposed_headers' => [],

    'max_age' => 0,

    'supports_credentials' => false,

];
