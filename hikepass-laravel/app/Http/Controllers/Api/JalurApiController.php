<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Jalur;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * REST API jalur pendakian HikePass.
 *
 * GET    /api/jalur        -> 200 daftar jalur
 * POST   /api/jalur        -> 201 jalur dibuat
 * GET    /api/jalur/{id}   -> 200 detail jalur
 * PUT    /api/jalur/{id}   -> 200 jalur diperbarui
 * DELETE /api/jalur/{id}   -> 200 jalur dihapus
 */
class JalurApiController extends Controller
{
    public function index(): JsonResponse
    {
        $jalurs = Jalur::query()->orderBy('gunung')->orderBy('nama')->get();

        return response()->json([
            'data' => $jalurs,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $jalur = Jalur::create($this->validated($request));

        return response()->json([
            'message' => 'Jalur berhasil dibuat.',
            'data' => $jalur,
        ], 201);
    }

    public function show(string $id): JsonResponse
    {
        return response()->json([
            'data' => Jalur::findOrFail($id),
        ]);
    }

    public function update(Request $request, string $id): JsonResponse
    {
        $jalur = Jalur::findOrFail($id);
        $jalur->update($this->validated($request));

        return response()->json([
            'message' => 'Jalur berhasil diperbarui.',
            'data' => $jalur,
        ]);
    }

    public function destroy(string $id): JsonResponse
    {
        Jalur::findOrFail($id)->delete();

        return response()->json([
            'message' => 'Jalur berhasil dihapus.',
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
                'gunung' => 'nullable|max:100',
                'kuota' => 'nullable|integer|min:0',
                'terpakai' => 'nullable|integer|min:0',
                'harga' => 'nullable|integer|min:0',
                'status' => 'nullable|in:Open,Closed',
            ],
            [
                'nama.required' => 'Nama jalur wajib diisi.',
                'nama.max' => 'Nama jalur maksimal 100 karakter.',
                'deskripsi.required' => 'Deskripsi wajib diisi.',
            ],
        );

        return [
            'nama' => $validated['nama'],
            'deskripsi' => $validated['deskripsi'],
            'gunung' => $validated['gunung'] ?? '',
            'kuota' => (int) ($validated['kuota'] ?? 0),
            'terpakai' => (int) ($validated['terpakai'] ?? 0),
            'harga' => (int) ($validated['harga'] ?? 0),
            'status' => $validated['status'] ?? 'Open',
        ];
    }
}
