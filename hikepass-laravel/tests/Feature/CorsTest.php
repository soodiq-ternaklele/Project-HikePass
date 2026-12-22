<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Pengujian CORS untuk frontend SPA (Week 13 - Task 01).
 *
 * Frontend berjalan di origin http://localhost:3000, sedangkan API Laravel
 * di http://127.0.0.1:8000 (atau http://localhost:8000). Origin frontend
 * harus diizinkan lewat config/cors.php (FRONTEND_URL) agar browser tidak
 * memblokir pembacaan respons API.
 */
class CorsTest extends TestCase
{
    use RefreshDatabase;

    private string $token;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();

        $this->token = $this->postJson('/api/login', [
            'email' => 'user@example.com',
            'password' => 'password',
        ])->json('access_token');
    }

    public function test_preflight_dari_origin_frontend_mendapat_izin_cors(): void
    {
        $response = $this->call('OPTIONS', '/api/programs', [], [], [], [
            'HTTP_ORIGIN' => 'http://localhost:3000',
            'HTTP_ACCESS_CONTROL_REQUEST_METHOD' => 'GET',
            'HTTP_ACCESS_CONTROL_REQUEST_HEADERS' => 'authorization, content-type',
        ]);

        $response
            ->assertStatus(204)
            ->assertHeader('Access-Control-Allow-Origin', 'http://localhost:3000')
            ->assertHeader('Access-Control-Allow-Methods', 'GET');
    }

    public function test_request_nyata_dari_origin_frontend_membawa_header_cors(): void
    {
        $response = $this->getJson('/api/programs', [
            'Authorization' => 'Bearer '.$this->token,
            'Origin' => 'http://localhost:3000',
        ]);

        $response
            ->assertOk()
            ->assertHeader('Access-Control-Allow-Origin', 'http://localhost:3000');
    }

    public function test_origin_tidak_diizinkan_tidak_mendapat_izin_cors(): void
    {
        $response = $this->call('OPTIONS', '/api/programs', [], [], [], [
            'HTTP_ORIGIN' => 'https://evil.example.com',
            'HTTP_ACCESS_CONTROL_REQUEST_METHOD' => 'GET',
            'HTTP_ACCESS_CONTROL_REQUEST_HEADERS' => 'authorization',
        ]);

        $this->assertNotEquals(
            'https://evil.example.com',
            $response->headers->get('Access-Control-Allow-Origin')
        );
    }
}
