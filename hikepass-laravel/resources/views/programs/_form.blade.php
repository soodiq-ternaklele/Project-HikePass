@php($editing = isset($program))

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

<form action="{{ $editing ? route('programs.update', $program) : route('programs.store') }}" method="POST"
      enctype="multipart/form-data"
      class="rounded-lg border border-slate-800 bg-slate-900 p-4 lg:p-5">
  @csrf
  @if ($editing)
    @method('PUT')
  @endif

  <div class="grid gap-4 sm:grid-cols-2">
    <div>
      <label for="nama" class="mb-1 block text-xs font-medium text-slate-300">Nama Program</label>
      <input type="text" id="nama" name="nama" maxlength="100" value="{{ old('nama', $editing ? $program->nama : '') }}"
             placeholder="Contoh: Pendidikan"
             class="w-full rounded-lg border bg-slate-950 px-3 py-2 text-sm text-slate-100 placeholder-slate-600 focus:outline-none focus:ring-1 focus:ring-emerald-500/50 {{ $errors->has('nama') ? 'border-red-500/60' : 'border-slate-700 focus:border-emerald-500/60' }}">
      @error('nama')<p class="mt-1 text-[11px] text-red-400">{{ $message }}</p>@enderror
    </div>

    <div class="sm:col-span-2">
      <label for="deskripsi" class="mb-1 block text-xs font-medium text-slate-300">Deskripsi</label>
      <textarea id="deskripsi" name="deskripsi" rows="4" placeholder="Keterangan singkat program PresidentKu..."
                class="w-full resize-y rounded-lg border bg-slate-950 px-3 py-2 text-sm text-slate-100 placeholder-slate-600 focus:outline-none focus:ring-1 focus:ring-emerald-500/50 {{ $errors->has('deskripsi') ? 'border-red-500/60' : 'border-slate-700 focus:border-emerald-500/60' }}">{{ old('deskripsi', $editing ? $program->deskripsi : '') }}</textarea>
      @error('deskripsi')<p class="mt-1 text-[11px] text-red-400">{{ $message }}</p>@enderror
    </div>

    <div class="sm:col-span-2">
      <label for="image" class="mb-1 block text-xs font-medium text-slate-300">Gambar Program</label>
      <input type="file" id="image" name="image" accept="image/*"
             class="block w-full cursor-pointer rounded-lg border border-slate-700 bg-slate-950 text-xs text-slate-300 file:mr-3 file:border-0 file:bg-slate-800 file:px-3 file:py-2 file:text-xs file:font-medium file:text-slate-200 hover:file:bg-slate-700 {{ $errors->has('image') ? 'border-red-500/60' : 'focus:border-emerald-500/60' }}">
      <p class="mt-1 text-[11px] text-slate-500">
        Format gambar (JPG, PNG, WEBP, GIF), maksimal 2 MB.
        @if ($editing)
          Biarkan kosong jika tidak ingin mengganti gambar.
        @endif
      </p>
      @error('image')<p class="mt-1 text-[11px] text-red-400">{{ $message }}</p>@enderror

      <div class="mt-3 flex items-center gap-3">
        <img id="image-preview"
             src="{{ $editing && $program->image ? asset('storage/' . $program->image) : '' }}"
             alt="Pratinjau gambar program"
             class="h-32 w-48 rounded-lg border border-slate-700 object-cover {{ $editing && $program->image ? '' : 'hidden' }}">
        <div id="image-empty-hint" class="text-[11px] text-slate-500 {{ $editing && $program->image ? 'hidden' : '' }}">
          Belum ada gambar dipilih.
        </div>
      </div>
    </div>
  </div>

  <div class="mt-5 flex items-center gap-4 border-t border-slate-800 pt-4">
    <button type="submit"
            class="inline-flex items-center gap-2 rounded-lg bg-emerald-500 px-4 py-2 text-xs font-semibold text-slate-950 transition hover:bg-emerald-400">
      <i class="fa-solid fa-check text-[10px]"></i>{{ $editing ? 'Simpan Perubahan' : 'Simpan' }}
    </button>
    <a href="{{ route('programs.index') }}" class="text-xs font-medium text-slate-400 hover:text-slate-200">Batal</a>
  </div>
</form>

<script>
  (function () {
    const input = document.getElementById('image');
    const preview = document.getElementById('image-preview');
    const emptyHint = document.getElementById('image-empty-hint');

    if (!input || !preview) {
      return;
    }

    input.addEventListener('change', function () {
      const file = input.files && input.files[0];

      if (!file) {
        return;
      }

      const reader = new FileReader();
      reader.onload = function (event) {
        preview.src = event.target.result;
        preview.classList.remove('hidden');
        if (emptyHint) {
          emptyHint.classList.add('hidden');
        }
      };
      reader.readAsDataURL(file);
    });
  })();
</script>
