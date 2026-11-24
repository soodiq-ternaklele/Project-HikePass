<?php

namespace App\Http\Controllers;

use App\Models\Jalur;
use App\Models\Ticket;
use Illuminate\View\View;

/**
 * Ringkasan data pendakian untuk halaman utama.
 */
class DashboardController extends Controller
{
    public function index(): View
    {
        $jalurs = Jalur::query()->orderBy('gunung')->orderBy('nama')->get();

        $totalKuota = $jalurs->sum('kuota');
        $terpakai = $jalurs->sum('terpakai');

        return view('dashboard', [
            'jalurs' => $jalurs,
            'tickets' => Ticket::query()->orderByDesc('tanggal')->limit(5)->get(),
            'totalKuota' => $totalKuota,
            'terpakai' => $terpakai,
            'sisaKuota' => max(0, $totalKuota - $terpakai),
            'tiketAktif' => Ticket::query()->where('status', 'Aktif')->count(),
            'totalTiket' => Ticket::query()->count(),
        ]);
    }
}
