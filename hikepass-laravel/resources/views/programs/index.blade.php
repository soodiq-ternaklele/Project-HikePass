@extends('layouts.app')

@section('title', 'Program Management - PresidentKu')

@section('content')

  <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
    <p class="text-sm text-slate-400">
      {{ $programs->count() }} program &middot; data tersimpan di database
    </p>
    <a href="{{ route('programs.create') }}"
       class="inline-flex items-center gap-2 rounded-lg bg-emerald-500 px-3.5 py-2 text-xs font-semibold text-slate-950 transition hover:bg-emerald-400">
      <i class="fa-solid fa-plus text-[10px]"></i> Tambah Program
    </a>
  </div>

  <div class="rounded-lg border border-slate-800 bg-slate-900 overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full text-sm">
        <thead>
          <tr class="text-left text-[11px] uppercase tracking-wide text-slate-500">
            <th class="px-4 py-2.5 font-medium w-16">No</th>
            <th class="px-4 py-2.5 font-medium w-28">Gambar</th>
            <th class="px-4 py-2.5 font-medium">Nama Program</th>
            <th class="px-4 py-2.5 font-medium w-64">Deskripsi</th>
            <th class="px-4 py-2.5 font-medium w-32 text-right">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-800">
          @forelse ($programs as $program)
            <tr class="hover:bg-slate-800/40">
              <td class="px-4 py-3 text-slate-400">{{ $loop->iteration }}</td>
              <td class="px-4 py-3">
                @if ($program->image)
                  <img src="{{ asset('storage/' . $program->image) }}"
                       alt="Gambar {{ $program->nama }}"
                       class="h-14 w-20 rounded-md border border-slate-700 object-cover">
                @else
                  <span class="inline-flex h-14 w-20 items-center justify-center rounded-md border border-dashed border-slate-700 px-1 text-center text-[10px] leading-tight text-slate-500">
                    Tanpa gambar
                  </span>
                @endif
              </td>
              <td class="px-4 py-3 font-medium text-slate-100">{{ $program->nama }}</td>
              <td class="px-4 py-3 text-slate-400">{{ $program->deskripsi }}</td>
              <td class="px-4 py-3">
                <div class="flex items-center justify-end gap-3 text-xs">
                  <a href="{{ route('programs.edit', $program) }}"
                     class="font-medium text-slate-400 hover:text-slate-100">Edit</a>
                  <form action="{{ route('programs.destroy', $program) }}" method="POST"
                        onsubmit="return confirm('Hapus program {{ $program->nama }}?');">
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
                <p class="text-sm text-slate-400">Belum ada program PresidentKu.</p>
                <a href="{{ route('programs.create') }}" class="mt-2 inline-block text-xs font-medium text-emerald-400 hover:text-emerald-300">Tambah program</a>
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

@endsection
