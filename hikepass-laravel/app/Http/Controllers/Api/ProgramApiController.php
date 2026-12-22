<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Program;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/**
 * REST API program PresidentKu.
 *
 * GET    /api/programs        -> 200 daftar program
 * POST   /api/programs        -> 201 program dibuat (multipart, field image/gambar)
 * GET    /api/programs/{id}   -> 200 detail program
 * PUT    /api/programs/{id}   -> 200 program diperbarui (multipart, image opsional)
 * DELETE /api/programs/{id}   -> 200 program dihapus
 *
 * Seluruh endpoint dilindungi middleware "jwt" (Authorization: Bearer <token>).
 */
class ProgramApiController extends Controller
{
    /**
     * Mengambil seluruh data program (200).
     */
    public function index(): JsonResponse
    {
        $programs = Program::query()->orderBy('nama')->get();

        return response()->json([
            'data' => $programs,
        ]);
    }

    /**
     * Membuat data program baru (201).
     */
    public function store(Request $request): JsonResponse
    {
        $this->normalizeImageInput($request);
        $validated = $this->validated($request, requireImage: true);
        $validated['image'] = $request->file('image')->store('programs', 'public');

        $program = Program::create($validated);

        return response()->json([
            'message' => 'Program berhasil dibuat.',
            'data' => $program,
        ], 201);
    }

    /**
     * Mengambil detail program berdasarkan ID (200).
     */
    public function show(string $id): JsonResponse
    {
        return response()->json([
            'data' => Program::findOrFail($id),
        ]);
    }

    /**
     * Memperbarui data program berdasarkan ID (200).
     *
     * Field gambar (image/gambar) opsional. Jika tidak dikirim, path gambar
     * lama tetap dipertahankan. Jika dikirim, file lama dihapus.
     */
    public function update(Request $request, string $id): JsonResponse
    {
        $program = Program::findOrFail($id);

        $this->normalizeImageInput($request);
        $validated = $this->validated($request, requireImage: false);
        $newImage = $request->file('image');

        if ($newImage) {
            $oldImage = $program->image;
            $validated['image'] = $newImage->store('programs', 'public');
            $program->update($validated);

            if ($oldImage) {
                Storage::disk('public')->delete($oldImage);
            }
        } else {
            $program->update($validated);
        }

        return response()->json([
            'message' => 'Program berhasil diperbarui.',
            'data' => $program,
        ]);
    }

    /**
     * Menghapus data program beserta file gambarnya (200).
     */
    public function destroy(string $id): JsonResponse
    {
        $program = Program::findOrFail($id);
        $image = $program->image;

        $program->delete();

        if ($image) {
            Storage::disk('public')->delete($image);
        }

        return response()->json([
            'message' => 'Program berhasil dihapus.',
        ]);
    }

    /**
     * Menerima alias field "gambar" (contoh slide Week 13) dengan tetap
     * memakai nama kanonik "image" sesuai Week 12.
     */
    private function normalizeImageInput(Request $request): void
    {
        // Akses FileBag mentah (bukan $request->file()) agar cache convertedFiles
        // Laravel belum terisi sebelum field "image" disisipkan.
        if (! $request->files->has('image') && $request->files->has('gambar')) {
            $request->files->set('image', $request->files->get('gambar'));
        }
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request, bool $requireImage): array
    {
        $imageRules = ($requireImage ? 'required' : 'nullable').'|image|max:2048';

        $validated = $request->validate(
            [
                'nama' => 'required|max:100',
                'deskripsi' => 'required',
                'image' => $imageRules,
            ],
            [
                'nama.required' => 'Nama program wajib diisi.',
                'nama.max' => 'Nama program maksimal 100 karakter.',
                'deskripsi.required' => 'Deskripsi wajib diisi.',
                'image.required' => 'Gambar program wajib dipilih.',
                'image.image' => 'File harus berupa gambar (JPG, PNG, WEBP, atau GIF).',
                'image.max' => 'Ukuran gambar maksimal 2048 KB (2 MB).',
                'image.uploaded' => 'Ukuran gambar melebihi batas upload server.',
            ],
        );

        return [
            'nama' => $validated['nama'],
            'deskripsi' => $validated['deskripsi'],
        ];
    }
}
