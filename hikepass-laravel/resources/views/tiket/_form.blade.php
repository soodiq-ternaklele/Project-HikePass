@php($editing = isset($ticket))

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

<form action="{{ $editing ? route('tiket.update', $ticket) : route('tiket.store') }}" method="POST"
      class="rounded-lg border border-slate-800 bg-slate-900 p-4 lg:p-5">
  @csrf
  @if ($editing)
    @method('PUT')
  @endif

  <div class="grid gap-4 sm:grid-cols-2">
    <div>
      <label for="kode" class="mb-1 block text-xs font-medium text-slate-300">Kode Tiket</label>
      <input type="text" id="kode" name="kode" maxlength="20" value="{{ old('kode', $editing ? $ticket->kode : '') }}"
             placeholder="Contoh: HKP-2290"
             class="w-full rounded-lg border bg-slate-950 px-3 py-2 font-mono text-sm uppercase text-slate-100 placeholder-slate-600 focus:outline-none focus:ring-1 focus:ring-emerald-500/50 {{ $errors->has('kode') ? 'border-red-500/60' : 'border-slate-700 focus:border-emerald-500/60' }}">
      @error('kode')<p class="mt-1 text-[11px] text-red-400">{{ $message }}</p>@enderror
    </div>

    <div>
      <label for="nama_pendaki" class="mb-1 block text-xs font-medium text-slate-300">Nama Pendaki</label>
      <input type="text" id="nama_pendaki" name="nama_pendaki" maxlength="100" value="{{ old('nama_pendaki', $editing ? $ticket->nama_pendaki : auth()->user()->name) }}"
             class="w-full rounded-lg border bg-slate-950 px-3 py-2 text-sm text-slate-100 placeholder-slate-600 focus:outline-none focus:ring-1 focus:ring-emerald-500/50 {{ $errors->has('nama_pendaki') ? 'border-red-500/60' : 'border-slate-700 focus:border-emerald-500/60' }}">
      @error('nama_pendaki')<p class="mt-1 text-[11px] text-red-400">{{ $message }}</p>@enderror
    </div>

    <div>
      <label for="gunung" class="mb-1 block text-xs font-medium text-slate-300">Gunung</label>
      <input type="text" id="gunung" name="gunung" maxlength="100" value="{{ old('gunung', $editing ? $ticket->gunung : '') }}"
             placeholder="Contoh: Gunung Semeru"
             class="w-full rounded-lg border bg-slate-950 px-3 py-2 text-sm text-slate-100 placeholder-slate-600 focus:outline-none focus:ring-1 focus:ring-emerald-500/50 {{ $errors->has('gunung') ? 'border-red-500/60' : 'border-slate-700 focus:border-emerald-500/60' }}">
      @error('gunung')<p class="mt-1 text-[11px] text-red-400">{{ $message }}</p>@enderror
    </div>

    <div>
      <label for="jalur" class="mb-1 block text-xs font-medium text-slate-300">Jalur</label>
      <input type="text" id="jalur" name="jalur" maxlength="100" value="{{ old('jalur', $editing ? $ticket->jalur : '') }}"
             placeholder="Contoh: Ranu Pane"
             class="w-full rounded-lg border bg-slate-950 px-3 py-2 text-sm text-slate-100 placeholder-slate-600 focus:outline-none focus:ring-1 focus:ring-emerald-500/50 {{ $errors->has('jalur') ? 'border-red-500/60' : 'border-slate-700 focus:border-emerald-500/60' }}">
      @error('jalur')<p class="mt-1 text-[11px] text-red-400">{{ $message }}</p>@enderror
    </div>

    <div>
      <label for="tanggal" class="mb-1 block text-xs font-medium text-slate-300">Tanggal Pendakian</label>
      <input type="date" id="tanggal" name="tanggal" value="{{ old('tanggal', $editing ? $ticket->tanggal->format('Y-m-d') : '') }}"
             class="w-full rounded-lg border bg-slate-950 px-3 py-2 text-sm text-slate-100 focus:outline-none focus:ring-1 focus:ring-emerald-500/50 {{ $errors->has('tanggal') ? 'border-red-500/60' : 'border-slate-700 focus:border-emerald-500/60' }}">
      @error('tanggal')<p class="mt-1 text-[11px] text-red-400">{{ $message }}</p>@enderror
    </div>

    <div>
      <label for="jumlah_pendaki" class="mb-1 block text-xs font-medium text-slate-300">Jumlah Pendaki</label>
      <input type="number" id="jumlah_pendaki" name="jumlah_pendaki" min="1" value="{{ old('jumlah_pendaki', $editing ? $ticket->jumlah_pendaki : 1) }}"
             class="w-full rounded-lg border bg-slate-950 px-3 py-2 text-sm text-slate-100 focus:outline-none focus:ring-1 focus:ring-emerald-500/50 {{ $errors->has('jumlah_pendaki') ? 'border-red-500/60' : 'border-slate-700 focus:border-emerald-500/60' }}">
      @error('jumlah_pendaki')<p class="mt-1 text-[11px] text-red-400">{{ $message }}</p>@enderror
    </div>

    <div>
      <label for="harga" class="mb-1 block text-xs font-medium text-slate-300">Total Harga (Rp)</label>
      <input type="number" id="harga" name="harga" min="0" step="1000" value="{{ old('harga', $editing ? $ticket->harga : 0) }}"
             class="w-full rounded-lg border bg-slate-950 px-3 py-2 text-sm text-slate-100 focus:outline-none focus:ring-1 focus:ring-emerald-500/50 {{ $errors->has('harga') ? 'border-red-500/60' : 'border-slate-700 focus:border-emerald-500/60' }}">
      @error('harga')<p class="mt-1 text-[11px] text-red-400">{{ $message }}</p>@enderror
    </div>

    <div>
      <label for="status" class="mb-1 block text-xs font-medium text-slate-300">Status</label>
      <select id="status" name="status"
              class="w-full rounded-lg border border-slate-700 bg-slate-950 px-3 py-2 text-sm text-slate-100 focus:border-emerald-500/60 focus:outline-none focus:ring-1 focus:ring-emerald-500/50">
        @foreach (['Aktif', 'Selesai', 'Dibatalkan'] as $option)
          <option value="{{ $option }}" @selected(old('status', $editing ? $ticket->status : 'Aktif') === $option)>{{ $option }}</option>
        @endforeach
      </select>
      @error('status')<p class="mt-1 text-[11px] text-red-400">{{ $message }}</p>@enderror
    </div>
  </div>

  <div class="mt-5 flex items-center gap-4 border-t border-slate-800 pt-4">
    <button type="submit"
            class="inline-flex items-center gap-2 rounded-lg bg-emerald-500 px-4 py-2 text-xs font-semibold text-slate-950 transition hover:bg-emerald-400">
      <i class="fa-solid fa-check text-[10px]"></i>{{ $editing ? 'Simpan Perubahan' : 'Simpan' }}
    </button>
    <a href="{{ route('tiket.index') }}" class="text-xs font-medium text-slate-400 hover:text-slate-200">Batal</a>
  </div>
</form>
