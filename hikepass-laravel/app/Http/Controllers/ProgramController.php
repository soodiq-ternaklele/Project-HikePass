<?php

namespace App\Http\Controllers;

use App\Models\Program;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Pengelolaan program PresidentKu (CRUD berbasis halaman web).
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
        Program::create($this->validated($request));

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
     */
    public function update(Request $request, Program $program): RedirectResponse
    {
        $program->update($this->validated($request));

        return redirect()
            ->route('programs.index')
            ->with('success', 'Program berhasil diperbarui.');
    }

    /**
     * Menghapus data program dari database (DELETE).
     */
    public function destroy(Program $program): RedirectResponse
    {
        $program->delete();

        return redirect()
            ->route('programs.index')
            ->with('success', 'Program berhasil dihapus.');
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
