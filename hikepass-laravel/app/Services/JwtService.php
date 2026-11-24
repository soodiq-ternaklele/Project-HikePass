<?php

namespace App\Services;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

/**
 * JWT Authentication
 * ------------------------------
 * Service kecil untuk membuat (encode) dan membaca (decode) JWT.
 * Token ditandatangani dengan algoritma HS256 memakai secret dari
 * config/jwt.php (environment variable JWT_SECRET).
 */
class JwtService
{
    /**
     * Membuat JWT baru dari claims yang diberikan.
     *
     * @param  array<string, mixed>  $claims
     */
    public function encode(array $claims): string
    {
        $now = time();

        $payload = array_merge([
            'iss' => config('app.url'),
            'iat' => $now,
            'nbf' => $now,
            'exp' => $now + ((int) config('jwt.ttl') * 60),
        ], $claims);

        return JWT::encode($payload, (string) config('jwt.secret'), 'HS256');
    }

    /**
     * Membaca dan memverifikasi JWT.
     *
     * @return array<string, mixed>
     *
     * @throws \Throwable jika token tidak valid atau kedaluwarsa.
     */
    public function decode(string $token): array
    {
        $decoded = JWT::decode(
            $token,
            new Key((string) config('jwt.secret'), 'HS256'),
        );

        return (array) $decoded;
    }
}
