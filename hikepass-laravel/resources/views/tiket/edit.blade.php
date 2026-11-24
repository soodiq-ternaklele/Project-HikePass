@extends('layouts.app')

@section('title', 'Edit Tiket')

@section('content')

  <div class="mb-4">
    <a href="{{ route('tiket.index') }}" class="text-xs font-medium text-slate-500 hover:text-emerald-400">&larr; Kembali</a>
    <h2 class="mt-1 text-base font-semibold text-white">Edit Tiket &mdash; {{ $ticket->kode }}</h2>
  </div>

  @include('tiket._form', ['ticket' => $ticket])

@endsection
