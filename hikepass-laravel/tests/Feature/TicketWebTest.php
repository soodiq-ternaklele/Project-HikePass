<?php

namespace Tests\Feature;

use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Pengujian CRUD tiket pendakian HikePass.
 */
class TicketWebTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();

        $this->actingAs(User::query()->where('email', 'user@example.com')->firstOrFail());
    }

    public function test_index_menampilkan_tiket(): void
    {
        $this->get('/tiket')
            ->assertOk()
            ->assertSee('HKP-2290')
            ->assertSee('Gunung Semeru')
            ->assertSee('Selesai');
    }

    public function test_filter_status_aktif(): void
    {
        $this->get('/tiket?status=Aktif')
            ->assertOk()
            ->assertSee('HKP-3184')
            ->assertDontSee('HKP-2290');
    }

    public function test_pencarian_tiket(): void
    {
        $this->get('/tiket?q=Rinjani')
            ->assertOk()
            ->assertSee('HKP-5507')
            ->assertDontSee('HKP-2290');
    }

    public function test_create_menyimpan_tiket_baru(): void
    {
        $response = $this->post('/tiket', [
            'kode' => 'HKP-9001',
            'nama_pendaki' => 'Rina Pratiwi',
            'gunung' => 'Gunung Gede',
            'jalur' => 'Cibodas',
            'tanggal' => '2027-02-10',
            'jumlah_pendaki' => 2,
            'harga' => 60000,
            'status' => 'Aktif',
        ]);

        $response->assertRedirect(route('tiket.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('tickets', [
            'kode' => 'HKP-9001',
            'nama_pendaki' => 'Rina Pratiwi',
            'status' => 'Aktif',
        ]);
    }

    public function test_create_gagal_bila_input_kosong(): void
    {
        $response = $this->from('/tiket/create')->post('/tiket', [
            'kode' => '',
            'nama_pendaki' => '',
            'gunung' => '',
            'jalur' => '',
            'tanggal' => '',
            'jumlah_pendaki' => '',
            'harga' => '',
            'status' => '',
        ]);

        $response->assertRedirect('/tiket/create');
        $response->assertSessionHasErrors([
            'kode',
            'nama_pendaki',
            'gunung',
            'jalur',
            'tanggal',
            'jumlah_pendaki',
            'harga',
            'status',
        ]);
    }

    public function test_kode_tiket_harus_unik(): void
    {
        $response = $this->from('/tiket/create')->post('/tiket', [
            'kode' => 'HKP-2290',
            'nama_pendaki' => 'Pendaki Lain',
            'gunung' => 'Gunung Semeru',
            'jalur' => 'Ranu Pane',
            'tanggal' => '2027-03-01',
            'jumlah_pendaki' => 1,
            'harga' => 25000,
            'status' => 'Aktif',
        ]);

        $response->assertSessionHasErrors(['kode']);
    }

    public function test_update_mengubah_tiket(): void
    {
        $ticket = Ticket::query()->where('kode', 'HKP-3184')->firstOrFail();

        $response = $this->put("/tiket/{$ticket->id}", [
            'kode' => 'HKP-3184',
            'nama_pendaki' => 'Aris Setiawan',
            'gunung' => 'Gunung Prau',
            'jalur' => 'Patak Banteng',
            'tanggal' => '2026-12-05',
            'jumlah_pendaki' => 1,
            'harga' => 20000,
            'status' => 'Selesai',
        ]);

        $response->assertRedirect(route('tiket.index'));

        $this->assertDatabaseHas('tickets', [
            'id' => $ticket->id,
            'status' => 'Selesai',
        ]);
    }

    public function test_delete_menghapus_tiket(): void
    {
        $ticket = Ticket::query()->where('kode', 'HKP-5507')->firstOrFail();

        $response = $this->delete("/tiket/{$ticket->id}");

        $response->assertRedirect(route('tiket.index'));
        $this->assertDatabaseMissing('tickets', ['id' => $ticket->id]);
    }
}
