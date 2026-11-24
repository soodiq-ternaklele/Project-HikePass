@extends('layouts.app')

@section('title', 'Jalur Pendakian')

@section('content')

  <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
    <p class="text-sm text-slate-400">
      {{ $jalurs->count() }} jalur &middot; total kuota {{ $jalurs->sum('kuota') }} pendaki/hari
    </p>
    <a href="{{ route('jalur.create') }}"
       class="inline-flex items-center gap-2 rounded-lg bg-emerald-500 px-3.5 py-2 text-xs font-semibold text-slate-950 transition hover:bg-emerald-400">
      <i class="fa-solid fa-plus text-[10px]"></i> Tambah Jalur
    </a>
  </div>

  <div class="rounded-lg border border-slate-800 bg-slate-900 overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full text-sm">
        <thead>
          <tr class="text-left text-[11px] uppercase tracking-wide text-slate-500">
            <th class="px-4 py-2.5 font-medium">Jalur</th>
            <th class="px-4 py-2.5 font-medium w-52">Kuota</th>
            <th class="px-4 py-2.5 font-medium w-28 text-right">Harga</th>
            <th class="px-4 py-2.5 font-medium w-24">Status</th>
            <th class="px-4 py-2.5 font-medium w-32 text-right">Aksi</th>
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
                <a href="{{ route('jalur.show', $jalur) }}" class="font-medium text-slate-100 hover:text-emerald-300">{{ $jalur->nama }}</a>
                <p class="text-[11px] text-slate-500">{{ $jalur->gunung ?: 'Gunung belum diisi' }}</p>
              </td>
              <td class="px-4 py-3">
                <div class="flex items-center gap-2">
                  <div class="h-1.5 flex-1 rounded-full bg-slate-800">
                    <div class="h-1.5 rounded-full {{ $warna }}" style="width: {{ min(100, $persen) }}%"></div>
                  </div>
                  <span class="w-14 text-right text-[11px] tabular-nums text-slate-400">{{ $jalur->terpakai }}/{{ $jalur->kuota }}</span>
                </div>
              </td>
              <td class="px-4 py-3 text-right text-[11px] tabular-nums text-slate-300">
                Rp {{ number_format($jalur->harga, 0, ',', '.') }}
              </td>
              <td class="px-4 py-3">@include('partials.status', ['status' => $jalur->status])</td>
              <td class="px-4 py-3">
                <div class="flex items-center justify-end gap-3 text-xs">
                  <a href="{{ route('jalur.edit', $jalur) }}" class="font-medium text-slate-400 hover:text-slate-100">Edit</a>
                  <form action="{{ route('jalur.destroy', $jalur) }}" method="POST"
                        onsubmit="return confirm('Hapus jalur {{ $jalur->nama }}?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="font-medium text-red-400/80 hover:text-red-300">Hapus</button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="5" class="px-4 py-10 text-center">
                <p class="text-sm text-slate-400">Belum ada jalur pendakian.</p>
                <a href="{{ route('jalur.create') }}" class="mt-2 inline-block text-xs font-medium text-emerald-400 hover:text-emerald-300">Tambah jalur</a>
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

@endsection
