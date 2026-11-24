<?php

return [

    /*
    |--------------------------------------------------------------------------
    | JWT Secret
    |--------------------------------------------------------------------------
    | Kunci rahasia untuk menandatangani token (HS256). Jika tidak diisi,
    | Laravel memakai APP_KEY yang sudah tersedia di .env.
    */

    'secret' => env('JWT_SECRET') ?: env('APP_KEY'),

    /*
    |--------------------------------------------------------------------------
    | JWT Time To Live (menit)
    |--------------------------------------------------------------------------
    | Lama token berlaku sebelum harus login ulang.
    */

    'ttl' => (int) env('JWT_TTL', 60),

];
