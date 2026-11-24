<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Pengujian login, registrasi, logout, dan proteksi halaman panel.
 */
class AuthTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
    }

    private function demoUser(): User
    {
        return User::query()->where('email', 'user@example.com')->firstOrFail();
    }

    public function test_halaman_login_tampil(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('Masuk ke HikePass')
            ->assertSee('Daftar');
    }

    public function test_halaman_register_tampil(): void
    {
        $this->get('/register')
            ->assertOk()
            ->assertSee('Buat akun HikePass');
    }

    public function test_pengunjung_tanpa_login_diarahkan_ke_halaman_login(): void
    {
        $this->get('/')->assertRedirect('/login');
        $this->get('/jalur')->assertRedirect('/login');
        $this->get('/tiket')->assertRedirect('/login');
    }

    public function test_registrasi_membuat_akun_dan_langsung_masuk(): void
    {
        $response = $this->post('/register', [
            'name' => 'Rina Pratiwi',
            'email' => 'rina@example.com',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', ['email' => 'rina@example.com']);
    }

    public function test_registrasi_menolak_email_yang_sudah_dipakai(): void
    {
        $response = $this->from('/register')->post('/register', [
            'name' => 'Aris Lain',
            'email' => 'user@example.com',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ]);

        $response->assertRedirect('/register');
        $response->assertSessionHasErrors(['email' => 'Email sudah terdaftar.']);
        $this->assertGuest();
    }

    public function test_registrasi_menolak_konfirmasi_password_berbeda(): void
    {
        $response = $this->from('/register')->post('/register', [
            'name' => 'Rina Pratiwi',
            'email' => 'rina@example.com',
            'password' => 'rahasia123',
            'password_confirmation' => 'beda12345',
        ]);

        $response->assertSessionHasErrors(['password' => 'Konfirmasi password tidak sama.']);
        $this->assertGuest();
    }

    public function test_login_berhasil_diarahkan_ke_dashboard(): void
    {
        $response = $this->post('/login', [
            'email' => 'user@example.com',
            'password' => 'password',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($this->demoUser());
    }

    public function test_login_dengan_password_salah_ditolak(): void
    {
        $response = $this->from('/login')->post('/login', [
            'email' => 'user@example.com',
            'password' => 'password-salah',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors(['email' => 'Email atau password salah.']);
        $this->assertGuest();
    }

    public function test_logout_mengeluarkan_pengguna(): void
    {
        $this->actingAs($this->demoUser());

        $response = $this->post('/logout');

        $response->assertRedirect(route('login'));
        $this->assertGuest();
    }
}
