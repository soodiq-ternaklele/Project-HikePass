<?php

namespace Tests\Feature;

use App\Models\Jalur;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Pengujian CRUD web jalur pendakian.
 */
class JalurWebTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();

        // Pengelolaan jalur (create/update/delete) hanya untuk admin.
        $this->actingAs(User::query()->where('email', 'admin@example.com')->firstOrFail());
    }

    public function test_dashboard_menampilkan_ringkasan(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Kuota Jalur')
            ->assertSee('Tiket Terbaru');
    }

    public function test_index_menampilkan_jalur_dari_database(): void
    {
        $this->get('/jalur')
            ->assertOk()
            ->assertSee('Ranu Pane')
            ->assertSee('Gunung Semeru')
            ->assertSee('Sembalun');
    }

    public function test_create_menyimpan_jalur_baru(): void
    {
        $response = $this->post('/jalur', [
            'nama' => 'Tumpang',
            'gunung' => 'Gunung Semeru',
            'kuota' => 30,
            'terpakai' => 4,
            'harga' => 30000,
            'status' => 'Open',
            'deskripsi' => 'Jalur alternatif menuju Ranu Kumbolo.',
        ]);

        $response->assertRedirect(route('jalur.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('jalurs', [
            'nama' => 'Tumpang',
            'gunung' => 'Gunung Semeru',
            'kuota' => 30,
        ]);
    }

    public function test_create_gagal_bila_input_kosong(): void
    {
        $response = $this->from('/jalur/create')->post('/jalur', [
            'nama' => '',
            'deskripsi' => '',
        ]);

        $response->assertRedirect('/jalur/create');
        $response->assertSessionHasErrors([
            'nama' => 'Nama jalur wajib diisi.',
            'deskripsi' => 'Deskripsi wajib diisi.',
        ]);

        $this->assertDatabaseCount('jalurs', 4);
    }

    public function test_create_gagal_bila_nama_lebih_dari_100_karakter(): void
    {
        $response = $this->from('/jalur/create')->post('/jalur', [
            'nama' => str_repeat('a', 101),
            'deskripsi' => 'Deskripsi valid.',
        ]);

        $response->assertSessionHasErrors([
            'nama' => 'Nama jalur maksimal 100 karakter.',
        ]);
    }

    public function test_edit_menampilkan_data_jalur(): void
    {
        $jalur = Jalur::query()->where('nama', 'Ranu Pane')->firstOrFail();

        $this->get("/jalur/{$jalur->id}/edit")
            ->assertOk()
            ->assertSee('Ranu Pane')
            ->assertSee('Gunung Semeru');
    }

    public function test_update_mengubah_data_jalur(): void
    {
        $jalur = Jalur::query()->where('nama', 'Ranu Pane')->firstOrFail();

        $response = $this->put("/jalur/{$jalur->id}", [
            'nama' => 'Ranu Pane',
            'gunung' => 'Gunung Semeru',
            'kuota' => 70,
            'terpakai' => 45,
            'harga' => 40000,
            'status' => 'Open',
            'deskripsi' => 'Kuota harian ditambah menjelang musim pendakian.',
        ]);

        $response->assertRedirect(route('jalur.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('jalurs', [
            'id' => $jalur->id,
            'kuota' => 70,
            'harga' => 40000,
        ]);
    }

    public function test_delete_menghapus_jalur(): void
    {
        $jalur = Jalur::query()->where('nama', 'Sembalun')->firstOrFail();

        $response = $this->delete("/jalur/{$jalur->id}");

        $response->assertRedirect(route('jalur.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseMissing('jalurs', ['id' => $jalur->id]);
    }
}
