@extends('layouts.app')

@section('title', 'Detail Tiket')

@section('content')

  <div class="mb-4 flex items-center justify-between gap-3">
    <a href="{{ route('tiket.index') }}" class="text-xs font-medium text-slate-500 hover:text-emerald-400">&larr; Kembali</a>
    <div class="flex items-center gap-3 text-xs">
      <a href="{{ route('tiket.edit', $ticket) }}" class="font-medium text-slate-300 hover:text-white">Edit</a>
      <form action="{{ route('tiket.destroy', $ticket) }}" method="POST"
            onsubmit="return confirm('Hapus tiket {{ $ticket->kode }}?');">
        @csrf
        @method('DELETE')
        <button type="submit" class="font-medium text-red-400/80 hover:text-red-300">Hapus</button>
      </form>
    </div>
  </div>

  <div class="rounded-lg border border-slate-800 bg-slate-900">
    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-800 px-4 py-4 lg:px-5">
      <div>
        <p class="font-mono text-xs text-slate-500">{{ $ticket->kode }}</p>
        <h2 class="mt-0.5 text-lg font-semibold text-white">{{ $ticket->gunung }} &middot; {{ $ticket->jalur }}</h2>
      </div>
      @include('partials.status', ['status' => $ticket->status])
    </div>

    <dl class="grid grid-cols-2 divide-slate-800 sm:grid-cols-4 sm:divide-x">
      <div class="px-4 py-4 lg:px-5">
        <dt class="text-[11px] uppercase tracking-wide text-slate-500">Pendaki</dt>
        <dd class="mt-1 text-sm font-medium text-slate-200">{{ $ticket->nama_pendaki }}</dd>
      </div>
      <div class="px-4 py-4 lg:px-5">
        <dt class="text-[11px] uppercase tracking-wide text-slate-500">Tanggal</dt>
        <dd class="mt-1 text-sm font-medium text-slate-200">{{ $ticket->tanggal->format('d M Y') }}</dd>
      </div>
      <div class="px-4 py-4 lg:px-5">
        <dt class="text-[11px] uppercase tracking-wide text-slate-500">Jumlah</dt>
        <dd class="mt-1 text-sm font-medium text-slate-200">{{ $ticket->jumlah_pendaki }} orang</dd>
      </div>
      <div class="px-4 py-4 lg:px-5">
        <dt class="text-[11px] uppercase tracking-wide text-slate-500">Total</dt>
        <dd class="mt-1 text-sm font-semibold text-emerald-400">Rp {{ number_format($ticket->harga, 0, ',', '.') }}</dd>
      </div>
    </dl>

    <div class="border-t border-slate-800 px-4 py-3 lg:px-5 text-[11px] text-slate-500 flex flex-wrap gap-x-6 gap-y-1">
      <span>Dibuat {{ $ticket->created_at?->format('d M Y, H:i') ?? '-' }}</span>
      <span>Diperbarui {{ $ticket->updated_at?->format('d M Y, H:i') ?? '-' }}</span>
    </div>
  </div>

@endsection
