@extends('layouts.app')

@section('title', 'Edit Jalur · PresidentKu')

@section('content')
  <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex items-center justify-between mb-6">
      <div>
        <a href="{{ route('jalur.index') }}"
           class="inline-flex items-center gap-2 text-sm font-medium text-slate-400 hover:text-emerald-400 transition">
          <i class="fa-solid fa-arrow-left"></i> Kembali ke Daftar Jalur
        </a>
        <h2 class="mt-2 text-xl font-bold text-white">Edit Jalur: {{ $jalur->nama }}</h2>
      </div>
    </div>

    <div class="rounded-2xl border border-slate-800 bg-slate-900/50 p-6 md:p-8">
      @include('jalur._form', ['jalur' => $jalur])
    </div>
  </div>
@endsection
