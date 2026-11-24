@extends('layouts.app')

@section('title', 'Detail Jalur')

@section('content')

  @php
      $sisa = max(0, $jalur->kuota - $jalur->terpakai);
      $persen = $jalur->kuota > 0 ? (int) round(($jalur->terpakai / $jalur->kuota) * 100) : 0;
  @endphp

  <div class="mb-4 flex items-center justify-between gap-3">
    <a href="{{ route('jalur.index') }}" class="text-xs font-medium text-slate-500 hover:text-emerald-400">&larr; Kembali</a>
    <div class="flex items-center gap-3 text-xs">
      <a href="{{ route('jalur.edit', $jalur) }}" class="font-medium text-slate-300 hover:text-white">Edit</a>
      <form action="{{ route('jalur.destroy', $jalur) }}" method="POST"
            onsubmit="return confirm('Hapus jalur {{ $jalur->nama }}?');">
        @csrf
        @method('DELETE')
        <button type="submit" class="font-medium text-red-400/80 hover:text-red-300">Hapus</button>
      </form>
    </div>
  </div>

  <div class="rounded-lg border border-slate-800 bg-slate-900">
    <div class="border-b border-slate-800 px-4 py-4 lg:px-5">
      <div class="flex flex-wrap items-center gap-2.5">
        <h2 class="text-lg font-semibold text-white">{{ $jalur->nama }}</h2>
        @include('partials.status', ['status' => $jalur->status])
      </div>
      <p class="mt-1 text-xs text-slate-500">
        {{ $jalur->gunung ?: 'Gunung belum diisi' }} &middot; Rp {{ number_format($jalur->harga, 0, ',', '.') }} per tiket
      </p>
    </div>

    <div class="grid grid-cols-3 divide-x divide-slate-800 border-b border-slate-800 text-center">
      <div class="px-3 py-4">
        <p class="text-[11px] uppercase tracking-wide text-slate-500">Kuota</p>
        <p class="mt-1 text-xl font-bold text-white">{{ $jalur->kuota }}</p>
      </div>
      <div class="px-3 py-4">
        <p class="text-[11px] uppercase tracking-wide text-slate-500">Terpakai</p>
        <p class="mt-1 text-xl font-bold text-amber-400">{{ $jalur->terpakai }}</p>
      </div>
      <div class="px-3 py-4">
        <p class="text-[11px] uppercase tracking-wide text-slate-500">Sisa</p>
        <p class="mt-1 text-xl font-bold text-emerald-400">{{ $sisa }}</p>
      </div>
    </div>

    <div class="px-4 py-4 lg:px-5">
      <div class="mb-4">
        <div class="mb-1 flex items-center justify-between text-[11px] text-slate-500">
          <span>Pemakaian kuota</span>
          <span>{{ $persen }}%</span>
        </div>
        <div class="h-1.5 rounded-full bg-slate-800">
          <div class="h-1.5 rounded-full {{ $persen >= 85 ? 'bg-red-400' : ($persen >= 65 ? 'bg-amber-400' : 'bg-emerald-400') }}" style="width: {{ min(100, $persen) }}%"></div>
        </div>
      </div>

      <p class="text-sm leading-relaxed text-slate-300">{{ $jalur->deskripsi }}</p>

      <dl class="mt-4 grid grid-cols-2 gap-3 border-t border-slate-800 pt-3 text-[11px]">
        <div>
          <dt class="text-slate-500">Dibuat</dt>
          <dd class="mt-0.5 text-slate-400">{{ $jalur->created_at?->format('d M Y, H:i') ?? '-' }}</dd>
        </div>
        <div>
          <dt class="text-slate-500">Diperbarui</dt>
          <dd class="mt-0.5 text-slate-400">{{ $jalur->updated_at?->format('d M Y, H:i') ?? '-' }}</dd>
        </div>
      </dl>
    </div>
  </div>

@endsection
