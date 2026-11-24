<?php

namespace App\Http\Controllers;

use App\Models\Jalur;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Pengelolaan jalur pendakian HikePass (CRUD).
 */
class JalurController extends Controller
{
    public function index(): View
    {
        $jalurs = Jalur::query()->orderBy('gunung')->orderBy('nama')->get();

        return view('jalur.index', compact('jalurs'));
    }

    public function create(): View
    {
        return view('jalur.create');
    }

    public function store(Request $request): RedirectResponse
    {
        Jalur::create($this->validated($request));

        return redirect()
            ->route('jalur.index')
            ->with('success', 'Jalur berhasil ditambahkan.');
    }

    public function show(Jalur $jalur): View
    {
        return view('jalur.show', compact('jalur'));
    }

    public function edit(Jalur $jalur): View
    {
        return view('jalur.edit', compact('jalur'));
    }

    public function update(Request $request, Jalur $jalur): RedirectResponse
    {
        $jalur->update($this->validated($request));

        return redirect()
            ->route('jalur.index')
            ->with('success', 'Jalur berhasil diperbarui.');
    }

    public function destroy(Jalur $jalur): RedirectResponse
    {
        $jalur->delete();

        return redirect()
            ->route('jalur.index')
            ->with('success', 'Jalur berhasil dihapus.');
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
                'gunung.max' => 'Nama gunung maksimal 100 karakter.',
                'kuota.integer' => 'Kuota harus berupa angka.',
                'terpakai.integer' => 'Terpakai harus berupa angka.',
                'harga.integer' => 'Harga harus berupa angka.',
                'status.in' => 'Status harus Open atau Closed.',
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
