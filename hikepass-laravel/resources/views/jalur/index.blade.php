@extends('layouts.app')

@section('title', 'Eksplorasi Gunung · PresidentKu')

@section('content')

  {{-- Hero Section --}}
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-8">
    <div class="rounded-2xl bg-gradient-to-br from-emerald-900/20 to-slate-900/80 border border-emerald-500/20 p-6 md:p-8 relative overflow-hidden">
      <div class="absolute -inset-1 bg-gradient-to-r from-emerald-500/10 to-transparent blur-2xl -z-10"></div>
      <div class="flex flex-col md:flex-row items-start md:items-center gap-6">
        <div class="flex-shrink-0 w-16 h-16 rounded-xl bg-emerald-500 flex items-center justify-center shadow-lg shadow-emerald-500/20">
          <i class="fa-solid fa-mountain text-white text-xl"></i>
        </div>
        <div class="flex-1">
          <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-500/10 text-emerald-400 text-[10px] font-semibold border border-emerald-500/20 mb-3">
            <i class="fa-solid fa-wifi"></i> Terintegrasi API & Real-Time
          </span>
          <h1 class="text-3xl md:text-4xl font-bold text-white mb-3 tracking-tight">Eksplorasi Gunung Indonesia<br>Secara Online</h1>
          <p class="text-slate-400 text-sm md:text-base max-w-xl leading-relaxed">
            Daftar pendakian, cek kuota real-time, dapatkan e-ticket QR Code, dan verifikasi langsung di pos tanpa antre manual.
          </p>
          <div class="mt-6 flex flex-wrap gap-3">
            <a href="{{ route('jalur.index') }}"
               class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-emerald-500 text-slate-950 text-sm font-semibold shadow-lg shadow-emerald-500/25 transition hover:bg-emerald-400">
              <i class="fa-solid fa-ticket"></i> Pesan Tiket Sekarang
            </a>
            <a href="{{ route('tiket.index') }}"
               class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl border border-slate-700 bg-slate-900 text-slate-300 text-sm font-semibold transition hover:bg-slate-800 hover:text-white hover:border-slate-600">
              <i class="fa-solid fa-calendar"></i> Lihat Kuota Hari Ini
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>

  {{-- Jalur Pendakian Section --}}
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex items-center justify-between mb-6">
      <div>
        <h2 class="text-xl font-bold text-white">Jalur Pendakian Populer</h2>
        <p class="text-slate-400 text-sm">Pilih jalur pendakian yang ingin anda kunjungi.</p>
      </div>
      <div class="relative w-full md:w-80">
        <i class="fa-solid fa-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-500 text-sm"></i>
        <input type="text" placeholder="Cari gunung atau jalur..." class="w-full pl-9 pr-4 py-2 rounded-lg bg-slate-900 border border-slate-800 text-sm text-slate-300 focus:ring-1 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition">
      </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
      @forelse ($jalurs as $jalur)
        <div class="group rounded-2xl border border-slate-800 bg-slate-900/50 overflow-hidden transition hover:border-emerald-500/50 hover:shadow-xl hover:shadow-emerald-500/10">
          {{-- Image --}}
          <div class="relative h-48 overflow-hidden">
            <img src="https://images.unsplash.com/photo-1506905925364-5e3573590133?w=600&q=80"
                 alt="{{ $jalur->nama }}"
                 class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
            {{-- Status Badge --}}
            <span class="absolute top-3 right-3 px-2.5 py-1 rounded-full text-[10px] font-bold
                   {{ $jalur->status === 'Open' ? 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20' : 'bg-red-500/10 text-red-400 border border-red-500/20' }}">
              <i class="fa-solid fa-{{ $jalur->status === 'Open' ? 'check' : 'lock' }} mr-0.5"></i>
              {{ $jalur->status === 'Open' ? 'Jalur Buka' : 'Jalur Tutup' }}
            </span>
            {{-- Save button --}}
            @auth
              <button class="absolute top-3 left-3 w-8 h-8 rounded-lg bg-black/60 backdrop-blur text-white hover:bg-emerald-500 transition flex items-center justify-center">
                <i class="fa-regular fa-heart text-sm"></i>
              </button>
            @endauth
          </div>

          {{-- Content --}}
          <div class="p-5">
            <div class="flex items-start justify-between gap-2 mb-1">
              <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded bg-slate-800 text-emerald-400 text-[10px] font-bold border border-slate-700">
                <i class="fa-solid fa-location-dot"></i> {{ $jalur->gunung ?: 'Lokasi' }}
              </span>
            </div>
            <h3 class="text-lg font-bold text-white mb-1 group-hover:text-emerald-400 transition">{{ $jalur->nama }}</h3>
            <p class="text-slate-400 text-xs mb-4 line-clamp-2">{{ $jalur->deskripsi }}</p>

            {{-- Quota Progress --}}
            @php
              $persen = $jalur->kuota > 0 ? (int) round(($jalur->terpakai / $jalur->kuota) * 100) : 0;
              $sisa = $jalur->kuota - $jalur->terpakai;
            @endphp
            <div class="mb-4">
              <div class="flex justify-between text-[10px] font-bold text-slate-400 mb-1">
                <span>Sisa Kuota Hari Ini</span>
                <span>{{ $sisa }} / {{ $jalur->kuota }} Slot</span>
              </div>
              <div class="w-full h-2 rounded-full bg-slate-800 overflow-hidden">
                <div class="h-full {{ $persen >= 85 ? 'bg-red-500' : ($persen >= 65 ? 'bg-amber-500' : 'bg-emerald-500') }} transition-all duration-700"
                     style="width: {{ min(100, $persen) }}%"></div>
              </div>
              <div class="flex justify-between text-[10px] text-slate-500 mt-1">
                <span>Terisi: {{ $persen }}%</span>
                <span>{{ $sisa <= 0 ? 'Penuh' : 'Tersedia' }}</span>
              </div>
            </div>

            {{-- Price & Action --}}
            <div class="flex items-center justify-between pt-4 border-t border-slate-800">
              <span class="text-lg font-bold text-white">Rp {{ number_format($jalur->harga, 0, ',', '.') }}</span>
              <div class="flex items-center gap-2">
                @if(auth()->user()?->isAdmin())
                  <a href="{{ route('jalur.edit', $jalur) }}"
                     class="text-xs font-medium text-emerald-400 hover:text-emerald-300 transition">
                    Kelola <i class="fa-solid fa-pen ml-0.5"></i>
                  </a>
                @else
                  @if ($jalur->status === 'Open' && $sisa > 0)
                    <a href="{{ route('tiket.create', ['jalur_id' => $jalur->id]) }}"
                       class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-emerald-500 text-slate-950 text-xs font-bold shadow-lg shadow-emerald-500/30 transition hover:bg-emerald-400 hover:shadow-emerald-500/50">
                      <i class="fa-solid fa-ticket"></i> Pesan Tiket
                    </a>
                  @elseif ($sisa <= 0)
                    <button class="px-3 py-1.5 rounded-xl bg-slate-800 text-slate-500 text-xs font-semibold cursor-not-allowed">
                      Kuota Penuh
                    </button>
                  @else
                    <button class="px-3 py-1.5 rounded-xl bg-slate-800 text-slate-500 text-xs font-semibold cursor-not-allowed">
                      Jalur Tutup
                    </button>
                  @endif
                @endif
              </div>
            </div>
          </div>
        </div>
      @empty
        <div class="col-span-3 text-center py-20">
          <div class="w-16 h-16 rounded-full bg-slate-800 flex items-center justify-center mx-auto mb-4">
            <i class="fa-solid fa-mountain text-slate-600 text-2xl"></i>
          </div>
          <h3 class="text-lg font-semibold text-white mb-2">Belum ada jalur pendakian</h3>
          <p class="text-slate-400 text-sm mb-6">Admin belum menambahkan jalur pendakian apapun.</p>
          @if(auth()->user()?->isAdmin())
            <a href="{{ route('jalur.create') }}"
               class="inline-flex items-center gap-2 px-5 py-2 rounded-xl bg-emerald-500 text-slate-950 text-xs font-bold transition hover:bg-emerald-400">
              <i class="fa-solid fa-plus"></i> Tambah Jalur Pertama
            </a>
          @endif
        </div>
      @endforelse
    </div>
  </div>

@endsection
