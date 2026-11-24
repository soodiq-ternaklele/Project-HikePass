@extends('layouts.app')

@section('title', 'Edit Program · PresidentKu')

@section('content')

  <div class="max-w-xl mx-auto">
    <a href="{{ route('programs.index') }}"
       class="mb-4 inline-block text-xs font-medium text-slate-400 hover:text-slate-200">
      ← Kembali ke Daftar Program
    </a>

    <div class="rounded-lg border border-slate-800 bg-slate-900 p-4 lg:p-5">
      <h2 class="mb-4 text-sm font-semibold text-slate-100">Edit Program</h2>

      @include('programs._form', ['program' => $program])
    </div>
  </div>

@endsection
