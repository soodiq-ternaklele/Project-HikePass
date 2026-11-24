<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Program;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * REST API program PresidentKu.
 *
 * GET    /api/programs        -> 200 daftar program
 * POST   /api/programs        -> 201 program dibuat
 * GET    /api/programs/{id}   -> 200 detail program
 * PUT    /api/programs/{id}   -> 200 program diperbarui
 * DELETE /api/programs/{id}   -> 200 program dihapus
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
        $program = Program::create($this->validated($request));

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
     */
    public function update(Request $request, string $id): JsonResponse
    {
        $program = Program::findOrFail($id);
        $program->update($this->validated($request));

        return response()->json([
            'message' => 'Program berhasil diperbarui.',
            'data' => $program,
        ]);
    }

    /**
     * Menghapus data program berdasarkan ID (200).
     */
    public function destroy(string $id): JsonResponse
    {
        Program::findOrFail($id)->delete();

        return response()->json([
            'message' => 'Program berhasil dihapus.',
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        $validated = $request->validate(
            [
                'nama' => 'required|max:100',
                'deskripsi' => 'required',
            ],
            [
                'nama.required' => 'Nama program wajib diisi.',
                'nama.max' => 'Nama program maksimal 100 karakter.',
                'deskripsi.required' => 'Deskripsi wajib diisi.',
            ],
        );

        return [
            'nama' => $validated['nama'],
            'deskripsi' => $validated['deskripsi'],
        ];
    }
}
