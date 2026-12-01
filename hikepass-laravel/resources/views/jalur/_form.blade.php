@php($editing = isset($jalur))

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

<form action="{{ $editing ? route('jalur.update', $jalur) : route('jalur.store') }}" method="POST"
      class="space-y-5">
  @csrf
  @if ($editing)
    @method('PUT')
  @endif

  <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
    <div>
      <label for="nama" class="mb-2 block text-xs font-semibold text-slate-400 uppercase tracking-wider">Nama Jalur</label>
      <input type="text" id="nama" name="nama" maxlength="100" value="{{ old('nama', $editing ? $jalur->nama : '') }}"
             placeholder="Contoh: Gunung Semeru"
             class="w-full rounded-xl border border-slate-700 bg-slate-950/50 px-4 py-3 text-sm text-slate-200 placeholder-slate-500 focus:outline-none focus:ring-1 focus:ring-emerald-500 focus:border-emerald-500 transition {{ $errors->has('nama') ? 'border-red-500' : '' }}">
      @error('nama')<p class="mt-1 text-[11px] text-red-400">{{ $message }}</p>@enderror
    </div>

    <div>
      <label for="gunung" class="mb-2 block text-xs font-semibold text-slate-400 uppercase tracking-wider">Gunung</label>
      <input type="text" id="gunung" name="gunung" maxlength="100" value="{{ old('gunung', $editing ? $jalur->gunung : '') }}"
             placeholder="Contoh: Gunung Semeru"
             class="w-full rounded-xl border border-slate-700 bg-slate-950/50 px-4 py-3 text-sm text-slate-200 placeholder-slate-500 focus:outline-none focus:ring-1 focus:ring-emerald-500 focus:border-emerald-500 transition {{ $errors->has('gunung') ? 'border-red-500' : '' }}">
      @error('gunung')<p class="mt-1 text-[11px] text-red-400">{{ $message }}</p>@enderror
    </div>

    <div class="md:col-span-2">
      <label for="deskripsi" class="mb-2 block text-xs font-semibold text-slate-400 uppercase tracking-wider">Deskripsi</label>
      <textarea id="deskripsi" name="deskripsi" rows="4" placeholder="Keterangan singkat jalur, titik pendaftaran, atau syarat pendakian..."
                class="w-full rounded-xl border border-slate-700 bg-slate-950/50 px-4 py-3 text-sm text-slate-200 placeholder-slate-500 focus:outline-none focus:ring-1 focus:ring-emerald-500 focus:border-emerald-500 transition resize-y {{ $errors->has('deskripsi') ? 'border-red-500' : '' }}">{{ old('deskripsi', $editing ? $jalur->deskripsi : '') }}</textarea>
      @error('deskripsi')<p class="mt-1 text-[11px] text-red-400">{{ $message }}</p>@enderror
    </div>

    <div>
      <label for="kuota" class="mb-2 block text-xs font-semibold text-slate-400 uppercase tracking-wider">Kuota Harian (Slot)</label>
      <input type="number" id="kuota" name="kuota" min="0" value="{{ old('kuota', $editing ? $jalur->kuota : 0) }}"
             class="w-full rounded-xl border border-slate-700 bg-slate-950/50 px-4 py-3 text-sm text-slate-200 focus:outline-none focus:ring-1 focus:ring-emerald-500 focus:border-emerald-500 transition {{ $errors->has('kuota') ? 'border-red-500' : '' }}">
      @error('kuota')<p class="mt-1 text-[11px] text-red-400">{{ $message }}</p>@enderror
    </div>

    <div>
      <label for="harga" class="mb-2 block text-xs font-semibold text-slate-400 uppercase tracking-wider">Harga Tiket (Rp)</label>
      <input type="number" id="harga" name="harga" min="0" step="1000" value="{{ old('harga', $editing ? $jalur->harga : 0) }}"
             class="w-full rounded-xl border border-slate-700 bg-slate-950/50 px-4 py-3 text-sm text-slate-200 focus:outline-none focus:ring-1 focus:ring-emerald-500 focus:border-emerald-500 transition {{ $errors->has('harga') ? 'border-red-500' : '' }}">
      @error('harga')<p class="mt-1 text-[11px] text-red-400">{{ $message }}</p>@enderror
    </div>

    <div>
      <label for="status" class="mb-2 block text-xs font-semibold text-slate-400 uppercase tracking-wider">Status Jalur</label>
      <select id="status" name="status"
              class="w-full rounded-xl border border-slate-700 bg-slate-950/50 px-4 py-3 text-sm text-slate-200 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500 transition">
        <option value="Open" @selected(old('status', $editing ? $jalur->status : 'Open') === 'Open')>Buka (Open)</option>
        <option value="Closed" @selected(old('status', $editing ? $jalur->status : 'Open') === 'Closed')>Tutup (Closed)</option>
      </select>
      <p class="mt-1 text-[10px] text-slate-500">Atur apakah jalur dapat dipesan atau ditutup sementara.</p>
    </div>
  </div>

  <div class="mt-8 flex items-center justify-between gap-3 border-t border-slate-800 pt-6">
    <a href="{{ route('jalur.index') }}"
       class="text-xs font-medium text-slate-400 hover:text-slate-200 transition">Batal</a>
    <div class="flex items-center gap-3">
      <a href="{{ route('jalur.index') }}"
         class="px-4 py-2.5 rounded-xl bg-slate-800 text-slate-300 text-xs font-bold transition hover:bg-slate-700">Kembali</a>
      <button type="submit"
              class="inline-flex items-center gap-2 px-6 py-2.5 rounded-xl bg-emerald-500 text-slate-950 text-xs font-bold shadow-lg shadow-emerald-500/30 transition hover:bg-emerald-400 hover:shadow-emerald-500/50 active:scale-95">
        <i class="fa-solid fa-check"></i> {{ $editing ? 'Simpan Perubahan' : 'Buat Jalur' }}
      </button>
    </div>
  </div>
</form>
