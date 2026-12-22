<?php

namespace Tests\Feature;

use App\Models\Program;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * Pengujian REST API program + upload gambar + JWT (Week 10-13).
 */
class ProgramApiTest extends TestCase
{
    use RefreshDatabase;

    private string $token;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
        Storage::fake('public');

        $this->token = $this->postJson('/api/login', [
            'email' => 'user@example.com',
            'password' => 'password',
        ])->json('access_token');
    }

    /**
     * @return array<string, string>
     */
    private function authHeaders(): array
    {
        return [
            'Authorization' => 'Bearer '.$this->token,
            'Accept' => 'application/json',
        ];
    }

    private function pngContent(): string
    {
        return base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=');
    }

    private function validImage(string $name = 'program.png'): UploadedFile
    {
        return UploadedFile::fake()->createWithContent($name, $this->pngContent());
    }

    /* =====================================================================
     *  Proteksi JWT
     * =================================================================== */

    public function test_api_programs_tanpa_token_ditolak_401(): void
    {
        $this->getJson('/api/programs')
            ->assertStatus(401)
            ->assertJson(['message' => 'Unauthenticated.']);
    }

    public function test_api_programs_token_invalid_ditolak_401(): void
    {
        $this->getJson('/api/programs', [
            'Authorization' => 'Bearer token.palsu.123',
        ])
            ->assertStatus(401)
            ->assertJson(['message' => 'Token is invalid.']);
    }

    /* =====================================================================
     *  READ
     * =================================================================== */

    public function test_get_semua_program_200(): void
    {
        $this->getJson('/api/programs', $this->authHeaders())
            ->assertOk()
            ->assertJsonCount(4, 'data');
    }

    public function test_get_detail_program_200(): void
    {
        $program = Program::query()->firstOrFail();

        $this->getJson("/api/programs/{$program->id}", $this->authHeaders())
            ->assertOk()
            ->assertJsonPath('data.id', $program->id)
            ->assertJsonPath('data.nama', $program->nama);
    }

    public function test_get_detail_program_tidak_ditemukan_404(): void
    {
        $this->getJson('/api/programs/9999', $this->authHeaders())
            ->assertStatus(404);
    }

    /* =====================================================================
     *  CREATE + UPLOAD
     * =================================================================== */

    public function test_post_membuat_program_dengan_upload_201(): void
    {
        $response = $this->post('/api/programs', [
            'nama' => 'Beasiswa',
            'deskripsi' => 'Program beasiswa untuk pelajar berprestasi.',
            'image' => $this->validImage(),
        ], $this->authHeaders());

        $response
            ->assertStatus(201)
            ->assertJsonPath('message', 'Program berhasil dibuat.')
            ->assertJsonPath('data.nama', 'Beasiswa');

        $program = Program::query()->where('nama', 'Beasiswa')->firstOrFail();

        $response->assertJsonPath('data.image', $program->image);
        $this->assertStringStartsWith('programs/', $program->image);
        Storage::disk('public')->assertExists($program->image);
        $this->assertDatabaseHas('programs', ['nama' => 'Beasiswa']);
    }

    public function test_post_menerima_field_gambar_sebagai_alias(): void
    {
        $response = $this->post('/api/programs', [
            'nama' => 'Kesehatan',
            'deskripsi' => 'Program kesehatan masyarakat.',
            'gambar' => $this->validImage('kesehatan.png'),
        ], $this->authHeaders());

        $response->assertStatus(201);

        $program = Program::query()->where('nama', 'Kesehatan')->whereNotNull('image')->firstOrFail();
        Storage::disk('public')->assertExists($program->image);
    }

    public function test_post_tanpa_gambar_422(): void
    {
        $this->postJson('/api/programs', [
            'nama' => 'Beasiswa',
            'deskripsi' => 'Program beasiswa.',
        ], $this->authHeaders())
            ->assertStatus(422)
            ->assertJsonValidationErrors(['image'])
            ->assertJsonPath('errors.image.0', 'Gambar program wajib dipilih.');

        $this->assertDatabaseMissing('programs', ['nama' => 'Beasiswa']);
    }

    public function test_post_file_bukan_gambar_422(): void
    {
        $pdf = UploadedFile::fake()->createWithContent(
            'dokumen.pdf',
            "%PDF-1.4\n1 0 obj\n<<>>\nendobj\ntrailer\n<<>>\n%%EOF",
        );

        $this->post('/api/programs', [
            'nama' => 'Dokumen',
            'deskripsi' => 'Program dengan file PDF.',
            'image' => $pdf,
        ], $this->authHeaders())
            ->assertStatus(422)
            ->assertJsonValidationErrors(['image']);

        $this->assertDatabaseMissing('programs', ['nama' => 'Dokumen']);
    }

    public function test_post_gambar_lebih_dari_2048_kb_422(): void
    {
        $bigImage = UploadedFile::fake()->createWithContent(
            'besar.png',
            $this->pngContent().str_repeat("\0", 2_100_000),
        );

        $this->post('/api/programs', [
            'nama' => 'Besar',
            'deskripsi' => 'Gambar terlalu besar.',
            'image' => $bigImage,
        ], $this->authHeaders())
            ->assertStatus(422)
            ->assertJsonValidationErrors(['image'])
            ->assertJsonPath('errors.image.0', 'Ukuran gambar maksimal 2048 KB (2 MB).');

        $this->assertDatabaseMissing('programs', ['nama' => 'Besar']);
    }

    /* =====================================================================
     *  UPDATE
     * =================================================================== */

    public function test_update_multipart_dengan_method_spoofing_mengganti_gambar(): void
    {
        $program = Program::query()->where('nama', 'Pendidikan')->firstOrFail();
        $oldPath = 'programs/lama.png';

        Storage::disk('public')->put($oldPath, $this->pngContent());
        $program->update(['image' => $oldPath]);

        $response = $this->post("/api/programs/{$program->id}", [
            '_method' => 'PUT',
            'nama' => 'Pendidikan Baru',
            'deskripsi' => 'Deskripsi program diperbarui.',
            'image' => $this->validImage('baru.png'),
        ], $this->authHeaders());

        $response
            ->assertOk()
            ->assertJsonPath('message', 'Program berhasil diperbarui.')
            ->assertJsonPath('data.nama', 'Pendidikan Baru');

        $program->refresh();

        $this->assertNotSame($oldPath, $program->image);
        Storage::disk('public')->assertMissing($oldPath);
        Storage::disk('public')->assertExists($program->image);
        $this->assertDatabaseHas('programs', ['id' => $program->id, 'nama' => 'Pendidikan Baru']);
    }

    public function test_update_tanpa_gambar_baru_mempertahankan_gambar_lama(): void
    {
        $program = Program::query()->where('nama', 'Pendidikan')->firstOrFail();
        $oldPath = 'programs/lama.png';

        Storage::disk('public')->put($oldPath, $this->pngContent());
        $program->update(['image' => $oldPath]);

        $this->putJson("/api/programs/{$program->id}", [
            'nama' => 'Pendidikan Baru',
            'deskripsi' => 'Deskripsi program diperbarui.',
        ], $this->authHeaders())
            ->assertOk()
            ->assertJsonPath('data.image', $oldPath);

        Storage::disk('public')->assertExists($oldPath);
    }

    /* =====================================================================
     *  DELETE
     * =================================================================== */

    public function test_delete_program_menghapus_gambar_200(): void
    {
        $program = Program::query()->where('nama', 'Pendidikan')->firstOrFail();
        $path = 'programs/hapus.png';

        Storage::disk('public')->put($path, $this->pngContent());
        $program->update(['image' => $path]);

        $this->deleteJson("/api/programs/{$program->id}", [], $this->authHeaders())
            ->assertOk()
            ->assertJson(['message' => 'Program berhasil dihapus.']);

        $this->assertDatabaseMissing('programs', ['id' => $program->id]);
        Storage::disk('public')->assertMissing($path);
    }
}
