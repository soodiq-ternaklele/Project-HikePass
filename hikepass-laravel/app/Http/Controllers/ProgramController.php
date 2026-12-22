<?php

namespace App\Http\Controllers;

use App\Models\Program;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

/**
 * Pengelolaan program PresidentKu (CRUD berbasis halaman web).
 *
 * Week 12 - Sprint 10: upload gambar program, validasi file, simpan path
 * ke database, dan tampilkan gambar dari storage disk "public".
 */
class ProgramController extends Controller
{
    /**
     * Menampilkan seluruh data program (READ).
     */
    public function index(): View
    {
        $programs = Program::query()->orderBy('nama')->get();

        return view('programs.index', compact('programs'));
    }

    /**
     * Menampilkan form tambah program (FORM).
     */
    public function create(): View
    {
        return view('programs.create');
    }

    /**
     * Memproses dan menyimpan data program baru (CREATE).
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validated($request, requireImage: true);
        $validated['image'] = $request->file('image')->store('programs', 'public');

        Program::create($validated);

        return redirect()
            ->route('programs.index')
            ->with('success', 'Program berhasil ditambahkan.');
    }

    /**
     * Menampilkan form edit program berdasarkan ID (FORM EDIT).
     */
    public function edit(Program $program): View
    {
        return view('programs.edit', compact('program'));
    }

    /**
     * Memperbarui data program yang sudah tersimpan (UPDATE).
     *
     * Gambar baru bersifat opsional. Jika tidak memilih file baru, path
     * gambar lama tetap dipakai. Jika memilih file baru, file lama dihapus.
     */
    public function update(Request $request, Program $program): RedirectResponse
    {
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

        return redirect()
            ->route('programs.index')
            ->with('success', 'Program berhasil diperbarui.');
    }

    /**
     * Menghapus data program beserta file gambarnya dari database (DELETE).
     */
    public function destroy(Program $program): RedirectResponse
    {
        $image = $program->image;
        $program->delete();

        if ($image) {
            Storage::disk('public')->delete($image);
        }

        return redirect()
            ->route('programs.index')
            ->with('success', 'Program berhasil dihapus.');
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
