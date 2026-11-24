@php($editing = isset($jalur))

@if ($errors->any())
  <div class="mb-4 rounded-lg border border-red-500/30 bg-red-500/10 px-3.5 py-2.5">
    <p class="text-xs font-semibold text-red-300">Periksa kembali input berikut:</p>
    <ul class="mt-1 list-inside list-disc text-xs text-red-200/90">
      @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
  </div>
@endif

<form action="{{ $editing ? route('jalur.update', $jalur) : route('jalur.store') }}" method="POST"
      class="rounded-lg border border-slate-800 bg-slate-900 p-4 lg:p-5">
  @csrf
  @if ($editing)
    @method('PUT')
  @endif

  <div class="grid gap-4 sm:grid-cols-2">
    <div>
      <label for="nama" class="mb-1 block text-xs font-medium text-slate-300">Nama Jalur</label>
      <input type="text" id="nama" name="nama" maxlength="100" value="{{ old('nama', $editing ? $jalur->nama : '') }}"
             placeholder="Contoh: Ranu Pane"
             class="w-full rounded-lg border bg-slate-950 px-3 py-2 text-sm text-slate-100 placeholder-slate-600 focus:outline-none focus:ring-1 focus:ring-emerald-500/50 {{ $errors->has('nama') ? 'border-red-500/60' : 'border-slate-700 focus:border-emerald-500/60' }}">
      @error('nama')<p class="mt-1 text-[11px] text-red-400">{{ $message }}</p>@enderror
    </div>

    <div>
      <label for="gunung" class="mb-1 block text-xs font-medium text-slate-300">Gunung</label>
      <input type="text" id="gunung" name="gunung" maxlength="100" value="{{ old('gunung', $editing ? $jalur->gunung : '') }}"
             placeholder="Contoh: Gunung Semeru"
             class="w-full rounded-lg border bg-slate-950 px-3 py-2 text-sm text-slate-100 placeholder-slate-600 focus:outline-none focus:ring-1 focus:ring-emerald-500/50 {{ $errors->has('gunung') ? 'border-red-500/60' : 'border-slate-700 focus:border-emerald-500/60' }}">
      @error('gunung')<p class="mt-1 text-[11px] text-red-400">{{ $message }}</p>@enderror
    </div>

    <div>
      <label for="kuota" class="mb-1 block text-xs font-medium text-slate-300">Kuota Harian</label>
      <input type="number" id="kuota" name="kuota" min="0" value="{{ old('kuota', $editing ? $jalur->kuota : 0) }}"
             class="w-full rounded-lg border bg-slate-950 px-3 py-2 text-sm text-slate-100 focus:outline-none focus:ring-1 focus:ring-emerald-500/50 {{ $errors->has('kuota') ? 'border-red-500/60' : 'border-slate-700 focus:border-emerald-500/60' }}">
      @error('kuota')<p class="mt-1 text-[11px] text-red-400">{{ $message }}</p>@enderror
    </div>

    <div>
      <label for="terpakai" class="mb-1 block text-xs font-medium text-slate-300">Kuota Terpakai</label>
      <input type="number" id="terpakai" name="terpakai" min="0" value="{{ old('terpakai', $editing ? $jalur->terpakai : 0) }}"
             class="w-full rounded-lg border bg-slate-950 px-3 py-2 text-sm text-slate-100 focus:outline-none focus:ring-1 focus:ring-emerald-500/50 {{ $errors->has('terpakai') ? 'border-red-500/60' : 'border-slate-700 focus:border-emerald-500/60' }}">
      @error('terpakai')<p class="mt-1 text-[11px] text-red-400">{{ $message }}</p>@enderror
    </div>

    <div>
      <label for="harga" class="mb-1 block text-xs font-medium text-slate-300">Harga Tiket (Rp)</label>
      <input type="number" id="harga" name="harga" min="0" step="1000" value="{{ old('harga', $editing ? $jalur->harga : 0) }}"
             class="w-full rounded-lg border bg-slate-950 px-3 py-2 text-sm text-slate-100 focus:outline-none focus:ring-1 focus:ring-emerald-500/50 {{ $errors->has('harga') ? 'border-red-500/60' : 'border-slate-700 focus:border-emerald-500/60' }}">
      @error('harga')<p class="mt-1 text-[11px] text-red-400">{{ $message }}</p>@enderror
    </div>

    <div>
      <label for="status" class="mb-1 block text-xs font-medium text-slate-300">Status</label>
      <select id="status" name="status"
              class="w-full rounded-lg border border-slate-700 bg-slate-950 px-3 py-2 text-sm text-slate-100 focus:border-emerald-500/60 focus:outline-none focus:ring-1 focus:ring-emerald-500/50">
        <option value="Open" @selected(old('status', $editing ? $jalur->status : 'Open') === 'Open')>Open</option>
        <option value="Closed" @selected(old('status', $editing ? $jalur->status : 'Open') === 'Closed')>Closed</option>
      </select>
      @error('status')<p class="mt-1 text-[11px] text-red-400">{{ $message }}</p>@enderror
    </div>

    <div class="sm:col-span-2">
      <label for="deskripsi" class="mb-1 block text-xs font-medium text-slate-300">Deskripsi</label>
      <textarea id="deskripsi" name="deskripsi" rows="4" placeholder="Informasi singkat jalur, titik pendaftaran, atau syarat pendakian..."
                class="w-full resize-y rounded-lg border bg-slate-950 px-3 py-2 text-sm text-slate-100 placeholder-slate-600 focus:outline-none focus:ring-1 focus:ring-emerald-500/50 {{ $errors->has('deskripsi') ? 'border-red-500/60' : 'border-slate-700 focus:border-emerald-500/60' }}">{{ old('deskripsi', $editing ? $jalur->deskripsi : '') }}</textarea>
      @error('deskripsi')<p class="mt-1 text-[11px] text-red-400">{{ $message }}</p>@enderror
    </div>
  </div>

  <div class="mt-5 flex items-center gap-4 border-t border-slate-800 pt-4">
    <button type="submit"
            class="inline-flex items-center gap-2 rounded-lg bg-emerald-500 px-4 py-2 text-xs font-semibold text-slate-950 transition hover:bg-emerald-400">
      <i class="fa-solid fa-check text-[10px]"></i>{{ $editing ? 'Simpan Perubahan' : 'Simpan' }}
    </button>
    <a href="{{ route('jalur.index') }}" class="text-xs font-medium text-slate-400 hover:text-slate-200">Batal</a>
  </div>
</form>
