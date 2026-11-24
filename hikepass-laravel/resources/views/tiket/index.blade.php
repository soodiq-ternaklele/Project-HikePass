@extends('layouts.app')

@section('title', 'Tiket Pendakian')

@section('content')

  <div class="mb-4 flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
    <div class="flex items-center gap-0.5 self-start rounded-lg border border-slate-800 bg-slate-900 p-1 text-xs">
      @foreach (['Semua', 'Aktif', 'Selesai', 'Dibatalkan'] as $tab)
        <a href="{{ route('tiket.index', array_filter(['status' => $tab, 'q' => $cari])) }}"
           class="rounded-md px-2.5 py-1.5 font-medium transition {{ $status === $tab ? 'bg-slate-800 text-slate-100' : 'text-slate-400 hover:text-slate-200' }}">
          {{ $tab }}
        </a>
      @endforeach
    </div>

    <div class="flex flex-wrap items-center gap-2">
      <form method="GET" action="{{ route('tiket.index') }}" class="flex items-center gap-2">
        <input type="hidden" name="status" value="{{ $status }}">
        <input type="search" name="q" value="{{ $cari }}" placeholder="Cari kode, pendaki, gunung"
               class="w-52 rounded-lg border border-slate-700 bg-slate-950 px-3 py-1.5 text-xs text-slate-200 placeholder-slate-600 focus:border-emerald-500/60 focus:outline-none">
        <button type="submit" class="rounded-lg border border-slate-700 bg-slate-900 px-2.5 py-1.5 text-xs font-medium text-slate-300 hover:bg-slate-800">
          Cari
        </button>
      </form>

      <a href="{{ route('tiket.create') }}"
         class="inline-flex items-center gap-2 rounded-lg bg-emerald-500 px-3.5 py-2 text-xs font-semibold text-slate-950 transition hover:bg-emerald-400">
        <i class="fa-solid fa-plus text-[10px]"></i> Tambah Tiket
      </a>
    </div>
  </div>

  <div class="rounded-lg border border-slate-800 bg-slate-900 overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full text-sm">
        <thead>
          <tr class="text-left text-[11px] uppercase tracking-wide text-slate-500">
            <th class="px-4 py-2.5 font-medium">Kode</th>
            <th class="px-4 py-2.5 font-medium">Pendaki</th>
            <th class="px-4 py-2.5 font-medium">Gunung</th>
            <th class="px-4 py-2.5 font-medium w-28">Tanggal</th>
            <th class="px-4 py-2.5 font-medium w-24 text-right">Total</th>
            <th class="px-4 py-2.5 font-medium w-24">Status</th>
            <th class="px-4 py-2.5 font-medium w-32 text-right">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-800">
          @forelse ($tickets as $ticket)
            <tr class="hover:bg-slate-800/40">
              <td class="px-4 py-3">
                <a href="{{ route('tiket.show', $ticket) }}" class="font-mono text-xs font-medium text-slate-200 hover:text-emerald-300">{{ $ticket->kode }}</a>
              </td>
              <td class="px-4 py-3">
                <p class="text-slate-200">{{ $ticket->nama_pendaki }}</p>
                <p class="text-[11px] text-slate-500">{{ $ticket->jumlah_pendaki }} pendaki</p>
              </td>
              <td class="px-4 py-3">
                <p class="text-slate-200">{{ $ticket->gunung }}</p>
                <p class="text-[11px] text-slate-500">{{ $ticket->jalur }}</p>
              </td>
              <td class="px-4 py-3 text-[11px] text-slate-400">{{ $ticket->tanggal->format('d M Y') }}</td>
              <td class="px-4 py-3 text-right text-[11px] tabular-nums text-slate-300">Rp {{ number_format($ticket->harga, 0, ',', '.') }}</td>
              <td class="px-4 py-3">@include('partials.status', ['status' => $ticket->status])</td>
              <td class="px-4 py-3">
                <div class="flex items-center justify-end gap-3 text-xs">
                  <a href="{{ route('tiket.edit', $ticket) }}" class="font-medium text-slate-400 hover:text-slate-100">Edit</a>
                  <form action="{{ route('tiket.destroy', $ticket) }}" method="POST"
                        onsubmit="return confirm('Hapus tiket {{ $ticket->kode }}?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="font-medium text-red-400/80 hover:text-red-300">Hapus</button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="7" class="px-4 py-10 text-center">
                <p class="text-sm text-slate-400">Tidak ada tiket yang cocok.</p>
                <a href="{{ route('tiket.index') }}" class="mt-2 inline-block text-xs font-medium text-emerald-400 hover:text-emerald-300">Reset filter</a>
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  <p class="mt-3 text-[11px] text-slate-600">{{ $tickets->count() }} tiket ditampilkan</p>

@endsection
