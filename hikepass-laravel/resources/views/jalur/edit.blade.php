@extends('layouts.app')

@section('title', 'Edit Jalur')

@section('content')

  <div class="mb-4">
    <a href="{{ route('jalur.index') }}" class="text-xs font-medium text-slate-500 hover:text-emerald-400">&larr; Kembali</a>
    <h2 class="mt-1 text-base font-semibold text-white">Edit Jalur &mdash; {{ $jalur->nama }}</h2>
  </div>

  @include('jalur._form', ['jalur' => $jalur])

@endsection
