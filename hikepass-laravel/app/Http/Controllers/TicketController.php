<?php

namespace App\Http\Controllers;

use App\Models\Jalur;
use App\Models\Ticket;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Pengelolaan tiket pendakian HikePass (CRUD).
 */
class TicketController extends Controller
{
    public function index(Request $request): View
    {
        $status = (string) $request->query('status', 'Semua');
        $cari = trim((string) $request->query('q', ''));

        $tickets = Ticket::query()
            ->when(in_array($status, ['Aktif', 'Selesai', 'Dibatalkan'], true), fn ($query) => $query->where('status', $status))
            ->when($cari !== '', function ($query) use ($cari) {
                $query->where(function ($query) use ($cari) {
                    $query->where('kode', 'like', "%{$cari}%")
                        ->orWhere('nama_pendaki', 'like', "%{$cari}%")
                        ->orWhere('gunung', 'like', "%{$cari}%");
                });
            })
            ->orderByDesc('tanggal')
            ->get();

        return view('tiket.index', [
            'tickets' => $tickets,
            'status' => $status,
            'cari' => $cari,
        ]);
    }

    public function create(Request $request): View
    {
        $jalurId = $request->query('jalur_id');
        $jalur = $jalurId ? Jalur::find($jalurId) : null;

        return view('tiket.create', compact('jalur'));
    }

    public function store(Request $request): RedirectResponse
    {
        Ticket::create($this->validated($request));

        return redirect()
            ->route('tiket.index')
            ->with('success', 'Tiket berhasil ditambahkan.');
    }

    public function show(Ticket $tiket): View
    {
        return view('tiket.show', ['ticket' => $tiket]);
    }

    public function edit(Ticket $tiket): View
    {
        return view('tiket.edit', ['ticket' => $tiket]);
    }

    public function update(Request $request, Ticket $tiket): RedirectResponse
    {
        $tiket->update($this->validated($request, $tiket->id));

        return redirect()
            ->route('tiket.index')
            ->with('success', 'Tiket berhasil diperbarui.');
    }

    public function destroy(Ticket $tiket): RedirectResponse
    {
        $tiket->delete();

        return redirect()
            ->route('tiket.index')
            ->with('success', 'Tiket berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request, ?int $ignoreId = null): array
    {
        $validated = $request->validate(
            [
                'kode' => 'required|max:20|unique:tickets,kode'.($ignoreId ? ','.$ignoreId : ''),
                'nama_pendaki' => 'required|max:100',
                'gunung' => 'required|max:100',
                'jalur' => 'required|max:100',
                'tanggal' => 'required|date',
                'jumlah_pendaki' => 'required|integer|min:1',
                'harga' => 'required|integer|min:0',
                'status' => 'required|in:Aktif,Selesai,Dibatalkan',
            ],
            [
                'kode.required' => 'Kode tiket wajib diisi.',
                'kode.unique' => 'Kode tiket sudah dipakai.',
                'nama_pendaki.required' => 'Nama pendaki wajib diisi.',
                'gunung.required' => 'Gunung wajib diisi.',
                'jalur.required' => 'Jalur wajib diisi.',
                'tanggal.required' => 'Tanggal wajib diisi.',
                'jumlah_pendaki.required' => 'Jumlah pendaki wajib diisi.',
                'jumlah_pendaki.min' => 'Jumlah pendaki minimal 1.',
                'harga.required' => 'Total harga wajib diisi.',
                'harga.integer' => 'Total harga harus berupa angka.',
                'status.required' => 'Status wajib dipilih.',
                'status.in' => 'Status tidak valid.',
            ],
        );

        return [
            'kode' => strtoupper($validated['kode']),
            'nama_pendaki' => $validated['nama_pendaki'],
            'gunung' => $validated['gunung'],
            'jalur' => $validated['jalur'],
            'tanggal' => $validated['tanggal'],
            'jumlah_pendaki' => (int) $validated['jumlah_pendaki'],
            'harga' => (int) $validated['harga'],
            'status' => $validated['status'],
        ];
    }
}
