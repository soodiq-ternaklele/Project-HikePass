<?php

namespace Tests\Feature;

use App\Models\Program;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * Pengujian CRUD web program + upload gambar (Week 12 - Sprint 10).
 */
class ProgramWebTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
        Storage::fake('public');
        $this->actingAs(User::query()->where('email', 'user@example.com')->firstOrFail());
    }

    private function pngContent(): string
    {
        return base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=');
    }

    private function validImage(string $name = 'program.png'): UploadedFile
    {
        return UploadedFile::fake()->createWithContent($name, $this->pngContent());
    }

    public function test_index_menampilkan_program_dari_database(): void
    {
        $this->get('/programs')
            ->assertOk()
            ->assertSee('Pendidikan')
            ->assertSee('Kesehatan');
    }

    public function test_form_create_dan_edit_ditampilkan_dengan_input_gambar(): void
    {
        $program = Program::query()->where('nama', 'Pendidikan')->firstOrFail();
        $program->update(['image' => 'programs/contoh.png']);

        $this->get('/programs/create')
            ->assertOk()
            ->assertSee('Tambah Program')
            ->assertSee('enctype="multipart/form-data"', false)
            ->assertSee('name="image"', false);

        $this->get("/programs/{$program->id}/edit")
            ->assertOk()
            ->assertSee('Edit Program')
            ->assertSee('storage/programs/contoh.png', false);
    }

    public function test_create_menyimpan_program_dengan_gambar(): void
    {
        $response = $this->post('/programs', [
            'nama' => 'Beasiswa',
            'deskripsi' => 'Program beasiswa untuk pelajar berprestasi.',
            'image' => $this->validImage(),
        ]);

        $response->assertRedirect(route('programs.index'));
        $response->assertSessionHas('success');

        $program = Program::query()->where('nama', 'Beasiswa')->firstOrFail();

        $this->assertNotNull($program->image);
        $this->assertStringStartsWith('programs/', $program->image);
        Storage::disk('public')->assertExists($program->image);
    }

    public function test_create_gagal_tanpa_gambar(): void
    {
        $response = $this->from('/programs/create')->post('/programs', [
            'nama' => 'Beasiswa',
            'deskripsi' => 'Program beasiswa.',
        ]);

        $response->assertRedirect('/programs/create');
        $response->assertSessionHasErrors(['image' => 'Gambar program wajib dipilih.']);
        $this->assertDatabaseMissing('programs', ['nama' => 'Beasiswa']);
    }

    public function test_create_gagal_bila_input_kosong(): void
    {
        $response = $this->from('/programs/create')->post('/programs', [
            'nama' => '',
            'deskripsi' => '',
        ]);

        $response->assertRedirect('/programs/create');
        $response->assertSessionHasErrors([
            'nama' => 'Nama program wajib diisi.',
            'deskripsi' => 'Deskripsi wajib diisi.',
        ]);
    }

    public function test_create_menolak_file_bukan_gambar(): void
    {
        $pdf = UploadedFile::fake()->createWithContent(
            'dokumen.pdf',
            "%PDF-1.4\n1 0 obj\n<<>>\nendobj\ntrailer\n<<>>\n%%EOF",
        );

        $response = $this->from('/programs/create')->post('/programs', [
            'nama' => 'Dokumen',
            'deskripsi' => 'Program dengan file PDF.',
            'image' => $pdf,
        ]);

        $response->assertSessionHasErrors('image');
        $this->assertDatabaseMissing('programs', ['nama' => 'Dokumen']);
    }

    public function test_create_menolak_gambar_lebih_dari_2048_kb(): void
    {
        $bigImage = UploadedFile::fake()->createWithContent(
            'besar.png',
            $this->pngContent().str_repeat("\0", 2_100_000),
        );

        $response = $this->from('/programs/create')->post('/programs', [
            'nama' => 'Besar',
            'deskripsi' => 'Gambar terlalu besar.',
            'image' => $bigImage,
        ]);

        $response->assertSessionHasErrors(['image' => 'Ukuran gambar maksimal 2048 KB (2 MB).']);
        $this->assertDatabaseMissing('programs', ['nama' => 'Besar']);
    }

    public function test_update_tanpa_gambar_baru_tetap_memakai_gambar_lama(): void
    {
        $program = Program::query()->where('nama', 'Pendidikan')->firstOrFail();
        $oldPath = 'programs/lama.png';

        Storage::disk('public')->put($oldPath, $this->pngContent());
        $program->update(['image' => $oldPath]);

        $response = $this->put("/programs/{$program->id}", [
            'nama' => 'Pendidikan Baru',
            'deskripsi' => 'Deskripsi program diperbarui.',
        ]);

        $response->assertRedirect(route('programs.index'));
        $response->assertSessionHas('success');

        $program->refresh();

        $this->assertSame('Pendidikan Baru', $program->nama);
        $this->assertSame($oldPath, $program->image);
        Storage::disk('public')->assertExists($oldPath);
    }

    public function test_update_dengan_gambar_baru_menghapus_gambar_lama(): void
    {
        $program = Program::query()->where('nama', 'Pendidikan')->firstOrFail();
        $oldPath = 'programs/lama.png';

        Storage::disk('public')->put($oldPath, $this->pngContent());
        $program->update(['image' => $oldPath]);

        $response = $this->put("/programs/{$program->id}", [
            'nama' => $program->nama,
            'deskripsi' => $program->deskripsi,
            'image' => $this->validImage('baru.png'),
        ]);

        $response->assertRedirect(route('programs.index'));
        $response->assertSessionHas('success');

        $program->refresh();

        $this->assertNotSame($oldPath, $program->image);
        $this->assertStringStartsWith('programs/', $program->image);
        Storage::disk('public')->assertMissing($oldPath);
        Storage::disk('public')->assertExists($program->image);
    }

    public function test_delete_menghapus_program_dan_file_gambar(): void
    {
        $program = Program::query()->where('nama', 'Pendidikan')->firstOrFail();
        $path = 'programs/hapus.png';

        Storage::disk('public')->put($path, $this->pngContent());
        $program->update(['image' => $path]);

        $response = $this->delete("/programs/{$program->id}");

        $response->assertRedirect(route('programs.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseMissing('programs', ['id' => $program->id]);
        Storage::disk('public')->assertMissing($path);
    }
}
