@php($editing = isset($ticket))

@if ($errors->any())
  <div class="mb-4 rounded-xl border border-red-500/30 bg-red-500/10 p-4">
    <p class="text-xs font-semibold text-red-300 flex items-center gap-2">
      <i class="fa-solid fa-triangle-exclamation"></i> Periksa kembali input berikut:
    </p>
    <ul class="mt-2 list-inside list-disc text-sm text-red-200/90 space-y-1">
      @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
  </div>
@endif

<form action="{{ $editing ? route('tiket.update', $ticket) : route('tiket.store') }}" method="POST"
      class="space-y-5">
  @csrf
  @if ($editing)
    @method('PUT')
  @endif

  <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
    <div>
      <label for="kode" class="mb-2 block text-xs font-semibold text-slate-400 uppercase tracking-wider">Kode Tiket</label>
      <input type="text" id="kode" name="kode" maxlength="20" value="{{ old('kode', $editing ? $ticket->kode : '') }}"
             placeholder="Contoh: HKP-2290"
             class="w-full rounded-xl border border-slate-700 bg-slate-950/50 px-4 py-3 font-mono text-sm uppercase text-slate-200 placeholder-slate-500 focus:outline-none focus:ring-1 focus:ring-emerald-500 focus:border-emerald-500 transition {{ $errors->has('kode') ? 'border-red-500' : '' }}">
      @error('kode')<p class="mt-1 text-[11px] text-red-400">{{ $message }}</p>@enderror
    </div>

    <div>
      <label for="nama_pendaki" class="mb-2 block text-xs font-semibold text-slate-400 uppercase tracking-wider">Nama Pendaki</label>
      <input type="text" id="nama_pendaki" name="nama_pendaki" maxlength="100" value="{{ old('nama_pendaki', $editing ? $ticket->nama_pendaki : auth()->user()?->name) }}"
             class="w-full rounded-xl border border-slate-700 bg-slate-950/50 px-4 py-3 text-sm text-slate-200 placeholder-slate-500 focus:outline-none focus:ring-1 focus:ring-emerald-500 focus:border-emerald-500 transition {{ $errors->has('nama_pendaki') ? 'border-red-500' : '' }}">
      @error('nama_pendaki')<p class="mt-1 text-[11px] text-red-400">{{ $message }}</p>@enderror
    </div>

    <div>
      <label for="gunung" class="mb-2 block text-xs font-semibold text-slate-400 uppercase tracking-wider">Gunung</label>
      <input type="text" id="gunung" name="gunung" maxlength="100" value="{{ old('gunung', $editing ? $ticket->gunung : ($jalur?->gunung ?? '')) }}"
             placeholder="Contoh: Gunung Semeru"
             class="w-full rounded-xl border border-slate-700 bg-slate-950/50 px-4 py-3 text-sm text-slate-200 placeholder-slate-500 focus:outline-none focus:ring-1 focus:ring-emerald-500 focus:border-emerald-500 transition {{ $errors->has('gunung') ? 'border-red-500' : '' }}"
             {{ $jalur ? 'readonly' : '' }}>
      @error('gunung')<p class="mt-1 text-[11px] text-red-400">{{ $message }}</p>@enderror
    </div>

    <div>
      <label for="jalur" class="mb-2 block text-xs font-semibold text-slate-400 uppercase tracking-wider">Jalur</label>
      <input type="text" id="jalur" name="jalur" maxlength="100" value="{{ old('jalur', $editing ? $ticket->jalur : ($jalur?->nama ?? '')) }}"
             placeholder="Contoh: Ranu Pane"
             class="w-full rounded-xl border border-slate-700 bg-slate-950/50 px-4 py-3 text-sm text-slate-200 placeholder-slate-500 focus:outline-none focus:ring-1 focus:ring-emerald-500 focus:border-emerald-500 transition {{ $errors->has('jalur') ? 'border-red-500' : '' }}"
             {{ $jalur ? 'readonly' : '' }}>
      @error('jalur')<p class="mt-1 text-[11px] text-red-400">{{ $message }}</p>@enderror
    </div>

    <div>
      <label for="tanggal" class="mb-2 block text-xs font-semibold text-slate-400 uppercase tracking-wider">Tanggal Pendakian</label>
      <input type="date" id="tanggal" name="tanggal" value="{{ old('tanggal', $editing ? $ticket->tanggal->format('Y-m-d') : now()->toDateString()) }}"
             class="w-full rounded-xl border border-slate-700 bg-slate-950/50 px-4 py-3 text-sm text-slate-200 focus:outline-none focus:ring-1 focus:ring-emerald-500 focus:border-emerald-500 transition {{ $errors->has('tanggal') ? 'border-red-500' : '' }}">
      @error('tanggal')<p class="mt-1 text-[11px] text-red-400">{{ $message }}</p>@enderror
    </div>

    <div>
      <label for="jumlah_pendaki" class="mb-2 block text-xs font-semibold text-slate-400 uppercase tracking-wider">Jumlah Pendaki</label>
      <input type="number" id="jumlah_pendaki" name="jumlah_pendaki" min="1" value="{{ old('jumlah_pendaki', $editing ? $ticket->jumlah_pendaki : 1) }}"
             class="w-full rounded-xl border border-slate-700 bg-slate-950/50 px-4 py-3 text-sm text-slate-200 focus:outline-none focus:ring-1 focus:ring-emerald-500 focus:border-emerald-500 transition {{ $errors->has('jumlah_pendaki') ? 'border-red-500' : '' }}">
      @error('jumlah_pendaki')<p class="mt-1 text-[11px] text-red-400">{{ $message }}</p>@enderror
    </div>

    <div>
      <label for="harga" class="mb-2 block text-xs font-semibold text-slate-400 uppercase tracking-wider">Total Harga (Rp)</label>
      <input type="number" id="harga" name="harga" min="0" step="1000" value="{{ old('harga', $editing ? $ticket->harga : ($jalur?->harga ?? 0)) }}"
             class="w-full rounded-xl border border-slate-700 bg-slate-950/50 px-4 py-3 text-sm text-slate-200 focus:outline-none focus:ring-1 focus:ring-emerald-500 focus:border-emerald-500 transition {{ $errors->has('harga') ? 'border-red-500' : '' }}"
             {{ $jalur ? 'readonly' : '' }}>
      @error('harga')<p class="mt-1 text-[11px] text-red-400">{{ $message }}</p>@enderror
    </div>

    <div>
      <label for="status" class="mb-2 block text-xs font-semibold text-slate-400 uppercase tracking-wider">Status Tiket</label>
      <select id="status" name="status"
              class="w-full rounded-xl border border-slate-700 bg-slate-950/50 px-4 py-3 text-sm text-slate-200 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500 transition">
        @foreach (['Aktif', 'Selesai', 'Dibatalkan'] as $option)
          <option value="{{ $option }}" @selected(old('status', $editing ? $ticket->status : 'Aktif') === $option)>{{ $option }}</option>
        @endforeach
      </select>
      @error('status')<p class="mt-1 text-[11px] text-red-400">{{ $message }}</p>@enderror
    </div>
  </div>

  <div class="mt-8 flex items-center justify-between gap-3 border-t border-slate-800 pt-6">
    <a href="{{ $editing ? route('tiket.index') : (route('jalur.index')) }}"
       class="text-xs font-medium text-slate-400 hover:text-slate-200 transition">Batal</a>
    <div class="flex items-center gap-3">
      <a href="{{ route('tiket.index') }}"
         class="px-4 py-2.5 rounded-xl bg-slate-800 text-slate-300 text-xs font-bold transition hover:bg-slate-700">Kembali</a>
      <button type="submit"
              class="inline-flex items-center gap-2 px-6 py-2.5 rounded-xl bg-emerald-500 text-slate-950 text-xs font-bold shadow-lg shadow-emerald-500/30 transition hover:bg-emerald-400 hover:shadow-emerald-500/50 active:scale-95">
        <i class="fa-solid fa-check"></i> {{ $editing ? 'Simpan Perubahan' : 'Buat Tiket' }}
      </button>
    </div>
  </div>
</form>
