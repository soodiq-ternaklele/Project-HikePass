@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

  @php
      $jalurOpen = $jalurs->where('status', 'Open')->count();
      $persenTerpakai = $totalKuota > 0 ? (int) round(($terpakai / $totalKuota) * 100) : 0;
  @endphp

  {{-- Ringkasan --}}
  <div class="grid grid-cols-2 gap-3 lg:grid-cols-4">
    <div class="rounded-lg border border-slate-800 bg-slate-900 p-4">
      <p class="text-[11px] font-medium uppercase tracking-wide text-slate-500">Jalur Pendakian</p>
      <p class="mt-1.5 text-2xl font-bold text-white">{{ $jalurs->count() }}</p>
      <p class="mt-0.5 text-[11px] text-slate-500">{{ $jalurOpen }} jalur dibuka</p>
    </div>
    <div class="rounded-lg border border-slate-800 bg-slate-900 p-4">
      <p class="text-[11px] font-medium uppercase tracking-wide text-slate-500">Kuota Harian</p>
      <p class="mt-1.5 text-2xl font-bold text-white">{{ $totalKuota }}</p>
      <p class="mt-0.5 text-[11px] text-slate-500">{{ $sisaKuota }} slot tersisa</p>
    </div>
    <div class="rounded-lg border border-slate-800 bg-slate-900 p-4">
      <p class="text-[11px] font-medium uppercase tracking-wide text-slate-500">Kuota Terpakai</p>
      <p class="mt-1.5 text-2xl font-bold text-white">{{ $terpakai }}</p>
      <p class="mt-0.5 text-[11px] text-slate-500">{{ $persenTerpakai }}% dari total</p>
    </div>
    <div class="rounded-lg border border-slate-800 bg-slate-900 p-4">
      <p class="text-[11px] font-medium uppercase tracking-wide text-slate-500">Tiket Aktif</p>
      <p class="mt-1.5 text-2xl font-bold text-emerald-400">{{ $tiketAktif }}</p>
      <p class="mt-0.5 text-[11px] text-slate-500">dari {{ $totalTiket }} tiket</p>
    </div>
  </div>

  {{-- Kuota jalur --}}
  <section class="mt-6 rounded-lg border border-slate-800 bg-slate-900 overflow-hidden">
    <div class="flex items-center justify-between gap-3 border-b border-slate-800 px-4 py-3">
      <h2 class="text-sm font-semibold text-slate-100">Kuota Jalur</h2>
      <a href="{{ route('jalur.index') }}" class="text-xs font-medium text-emerald-400 hover:text-emerald-300">Kelola</a>
    </div>

    <div class="overflow-x-auto">
      <table class="w-full text-sm">
        <thead>
          <tr class="text-left text-[11px] uppercase tracking-wide text-slate-500">
            <th class="px-4 py-2.5 font-medium">Jalur</th>
            <th class="px-4 py-2.5 font-medium w-52">Kuota</th>
            <th class="px-4 py-2.5 font-medium w-24">Status</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-800">
          @forelse ($jalurs as $jalur)
            @php
                $persen = $jalur->kuota > 0 ? (int) round(($jalur->terpakai / $jalur->kuota) * 100) : 0;
                $warna = $persen >= 85 ? 'bg-red-400' : ($persen >= 65 ? 'bg-amber-400' : 'bg-emerald-400');
            @endphp
            <tr class="hover:bg-slate-800/40">
              <td class="px-4 py-3">
                <p class="font-medium text-slate-100">{{ $jalur->nama }}</p>
                <p class="text-[11px] text-slate-500">{{ $jalur->gunung ?: 'Gunung belum diisi' }} &middot; Rp {{ number_format($jalur->harga, 0, ',', '.') }}</p>
              </td>
              <td class="px-4 py-3">
                <div class="flex items-center gap-2">
                  <div class="h-1.5 flex-1 rounded-full bg-slate-800">
                    <div class="h-1.5 rounded-full {{ $warna }}" style="width: {{ min(100, $persen) }}%"></div>
                  </div>
                  <span class="w-14 text-right text-[11px] tabular-nums text-slate-400">{{ $jalur->terpakai }}/{{ $jalur->kuota }}</span>
                </div>
              </td>
              <td class="px-4 py-3">@include('partials.status', ['status' => $jalur->status])</td>
            </tr>
          @empty
            <tr>
              <td colspan="3" class="px-4 py-8 text-center text-sm text-slate-500">Belum ada jalur pendakian.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </section>

  {{-- Tiket terbaru --}}
  <section class="mt-6 rounded-lg border border-slate-800 bg-slate-900 overflow-hidden">
    <div class="flex items-center justify-between gap-3 border-b border-slate-800 px-4 py-3">
      <h2 class="text-sm font-semibold text-slate-100">Tiket Terbaru</h2>
      <a href="{{ route('tiket.index') }}" class="text-xs font-medium text-emerald-400 hover:text-emerald-300">Lihat semua</a>
    </div>

    <div class="overflow-x-auto">
      <table class="w-full text-sm">
        <thead>
          <tr class="text-left text-[11px] uppercase tracking-wide text-slate-500">
            <th class="px-4 py-2.5 font-medium">Kode</th>
            <th class="px-4 py-2.5 font-medium">Pendaki</th>
            <th class="px-4 py-2.5 font-medium">Gunung</th>
            <th class="px-4 py-2.5 font-medium w-28">Tanggal</th>
            <th class="px-4 py-2.5 font-medium w-24">Status</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-800">
          @forelse ($tickets as $ticket)
            <tr class="hover:bg-slate-800/40">
              <td class="px-4 py-3 font-mono text-xs text-slate-300">{{ $ticket->kode }}</td>
              <td class="px-4 py-3 text-slate-200">{{ $ticket->nama_pendaki }}</td>
              <td class="px-4 py-3">
                <p class="text-slate-200">{{ $ticket->gunung }}</p>
                <p class="text-[11px] text-slate-500">{{ $ticket->jalur }}</p>
              </td>
              <td class="px-4 py-3 text-[11px] text-slate-400">{{ $ticket->tanggal->format('d M Y') }}</td>
              <td class="px-4 py-3">@include('partials.status', ['status' => $ticket->status])</td>
            </tr>
          @empty
            <tr>
              <td colspan="5" class="px-4 py-8 text-center text-sm text-slate-500">Belum ada tiket.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </section>

@endsection
