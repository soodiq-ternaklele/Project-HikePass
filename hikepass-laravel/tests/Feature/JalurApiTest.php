<?php

namespace Tests\Feature;

use App\Models\Jalur;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

/**
 * Pengujian REST API jalur pendakian + registrasi/login JWT.
 */
class JalurApiTest extends TestCase
{
    use RefreshDatabase;

    private string $token;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();

        $this->token = $this->login()->json('access_token');
    }

    private function login(string $password = 'password'): TestResponse
    {
        return $this->postJson('/api/login', [
            'email' => 'user@example.com',
            'password' => $password,
        ]);
    }

    /**
     * @return array<string, string>
     */
    private function authHeaders(): array
    {
        return ['Authorization' => 'Bearer '.$this->token];
    }

    /* =====================================================================
     *  Registrasi & login JWT
     * =================================================================== */

    public function test_registrasi_api_langsung_memberi_token(): void
    {
        $response = $this->postJson('/api/register', [
            'name' => 'Rina Pratiwi',
            'email' => 'rina@example.com',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ]);

        $response
            ->assertStatus(201)
            ->assertJsonStructure(['access_token', 'token_type', 'expires_in', 'user' => ['id', 'name', 'email']])
            ->assertJsonPath('user.email', 'rina@example.com');

        $this->assertDatabaseHas('users', ['email' => 'rina@example.com']);

        // Token hasil registrasi bisa langsung dipakai.
        $this->getJson('/api/me', [
            'Authorization' => 'Bearer '.$response->json('access_token'),
        ])
            ->assertOk()
            ->assertJsonPath('data.email', 'rina@example.com');
    }

    public function test_registrasi_api_menolak_email_duplikat_422(): void
    {
        $this->postJson('/api/register', [
            'name' => 'Aris Lain',
            'email' => 'user@example.com',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['email'])
            ->assertJsonPath('errors.email.0', 'Email sudah terdaftar.');
    }

    public function test_login_berhasil_menghasilkan_jwt(): void
    {
        $this->login()
            ->assertOk()
            ->assertJsonStructure(['access_token', 'token_type', 'expires_in'])
            ->assertJsonPath('token_type', 'bearer');
    }

    public function test_login_password_salah_ditolak_401(): void
    {
        $this->login('password-salah')
            ->assertStatus(401)
            ->assertJson(['message' => 'Email atau password salah.']);
    }

    /* =====================================================================
     *  Proteksi token
     * =================================================================== */

    public function test_api_tanpa_token_ditolak_401(): void
    {
        $this->getJson('/api/jalur')
            ->assertStatus(401)
            ->assertJson(['message' => 'Unauthenticated.']);
    }

    public function test_api_token_invalid_ditolak_401(): void
    {
        $this->getJson('/api/jalur', [
            'Authorization' => 'Bearer token.palsu.123',
        ])
            ->assertStatus(401)
            ->assertJson(['message' => 'Token is invalid.']);
    }

    public function test_me_mengembalikan_pemilik_token(): void
    {
        $this->getJson('/api/me', $this->authHeaders())
            ->assertOk()
            ->assertJsonPath('data.email', 'user@example.com');
    }

    /* =====================================================================
     *  CRUD API
     * =================================================================== */

    public function test_get_semua_jalur_200(): void
    {
        $this->getJson('/api/jalur', $this->authHeaders())
            ->assertOk()
            ->assertJsonCount(4, 'data')
            ->assertJsonPath('data.0.gunung', 'Gunung Gede');
    }

    public function test_api_programs_menampilkan_data_awal_200(): void
    {
        $this->getJson('/api/programs', $this->authHeaders())
            ->assertOk()
            ->assertJsonCount(4, 'data');
    }

    public function test_post_membuat_jalur_201(): void
    {
        $this->postJson('/api/jalur', [
            'nama' => 'Tumpang',
            'gunung' => 'Gunung Semeru',
            'kuota' => 30,
            'harga' => 30000,
            'deskripsi' => 'Jalur alternatif menuju Ranu Kumbolo.',
        ], $this->authHeaders())
            ->assertStatus(201)
            ->assertJsonPath('data.nama', 'Tumpang')
            ->assertJsonPath('data.gunung', 'Gunung Semeru');

        $this->assertDatabaseHas('jalurs', ['nama' => 'Tumpang']);
    }

    public function test_get_detail_jalur_200(): void
    {
        $jalur = Jalur::query()->firstOrFail();

        $this->getJson("/api/jalur/{$jalur->id}", $this->authHeaders())
            ->assertOk()
            ->assertJsonPath('data.id', $jalur->id)
            ->assertJsonPath('data.nama', $jalur->nama);
    }

    public function test_get_detail_jalur_tidak_ditemukan_404(): void
    {
        $this->getJson('/api/jalur/9999', $this->authHeaders())
            ->assertStatus(404);
    }

    public function test_put_update_jalur_200(): void
    {
        $jalur = Jalur::query()->firstOrFail();

        $this->putJson("/api/jalur/{$jalur->id}", [
            'nama' => $jalur->nama,
            'deskripsi' => 'Informasi jalur terbaru.',
        ], $this->authHeaders())
            ->assertOk()
            ->assertJsonPath('data.deskripsi', 'Informasi jalur terbaru.');

        $this->assertDatabaseHas('jalurs', [
            'id' => $jalur->id,
            'deskripsi' => 'Informasi jalur terbaru.',
        ]);
    }

    public function test_delete_jalur_200(): void
    {
        $jalur = Jalur::query()->firstOrFail();

        $this->deleteJson("/api/jalur/{$jalur->id}", [], $this->authHeaders())
            ->assertOk()
            ->assertJson(['message' => 'Jalur berhasil dihapus.']);

        $this->assertDatabaseMissing('jalurs', ['id' => $jalur->id]);
    }

    /* =====================================================================
     *  Validasi
     * =================================================================== */

    public function test_validasi_input_kosong_422(): void
    {
        $this->postJson('/api/jalur', [
            'nama' => '',
            'deskripsi' => '',
        ], $this->authHeaders())
            ->assertStatus(422)
            ->assertJsonValidationErrors(['nama', 'deskripsi'])
            ->assertJsonPath('errors.nama.0', 'Nama jalur wajib diisi.')
            ->assertJsonPath('errors.deskripsi.0', 'Deskripsi wajib diisi.');
    }

    public function test_validasi_nama_terlalu_panjang_422(): void
    {
        $this->postJson('/api/jalur', [
            'nama' => str_repeat('a', 101),
            'deskripsi' => 'Deskripsi valid.',
        ], $this->authHeaders())
            ->assertStatus(422)
            ->assertJsonPath('errors.nama.0', 'Nama jalur maksimal 100 karakter.');
    }
}
