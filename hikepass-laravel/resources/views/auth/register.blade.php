@extends('layouts.guest')

@section('title', 'Daftar')
@section('heading', 'Buat akun HikePass')
@section('subheading', 'Satu akun untuk memantau jalur dan tiket pendakian.')

@section('content')

  <form action="{{ route('register') }}" method="POST" class="mt-5 space-y-4">
    @csrf

    <div>
      <label for="name" class="mb-1 block text-xs font-medium text-slate-300">Nama</label>
      <input type="text" id="name" name="name" value="{{ old('name') }}" required autofocus
             autocomplete="name" maxlength="100" placeholder="Nama lengkap"
             class="w-full rounded-lg border bg-slate-950 px-3 py-2 text-sm text-slate-100 placeholder-slate-600 focus:outline-none focus:ring-1 focus:ring-emerald-500/50 {{ $errors->has('name') ? 'border-red-500/60' : 'border-slate-700 focus:border-emerald-500/60' }}">
    </div>

    <div>
      <label for="email" class="mb-1 block text-xs font-medium text-slate-300">Email</label>
      <input type="email" id="email" name="email" value="{{ old('email') }}" required
             autocomplete="email" maxlength="255" placeholder="nama@email.com"
             class="w-full rounded-lg border bg-slate-950 px-3 py-2 text-sm text-slate-100 placeholder-slate-600 focus:outline-none focus:ring-1 focus:ring-emerald-500/50 {{ $errors->has('email') ? 'border-red-500/60' : 'border-slate-700 focus:border-emerald-500/60' }}">
    </div>

    <div>
      <label for="password" class="mb-1 block text-xs font-medium text-slate-300">Password</label>
      <input type="password" id="password" name="password" required
             autocomplete="new-password" placeholder="Minimal 8 karakter"
             class="w-full rounded-lg border bg-slate-950 px-3 py-2 text-sm text-slate-100 placeholder-slate-600 focus:outline-none focus:ring-1 focus:ring-emerald-500/50 {{ $errors->has('password') ? 'border-red-500/60' : 'border-slate-700 focus:border-emerald-500/60' }}">
    </div>

    <div>
      <label for="password_confirmation" class="mb-1 block text-xs font-medium text-slate-300">Ulangi password</label>
      <input type="password" id="password_confirmation" name="password_confirmation" required
             autocomplete="new-password" placeholder="Ulangi password"
             class="w-full rounded-lg border border-slate-700 bg-slate-950 px-3 py-2 text-sm text-slate-100 placeholder-slate-600 focus:border-emerald-500/60 focus:outline-none focus:ring-1 focus:ring-emerald-500/50">
    </div>

    <button type="submit"
            class="w-full rounded-lg bg-emerald-500 px-4 py-2 text-sm font-semibold text-slate-950 transition hover:bg-emerald-400">
      Daftar
    </button>
  </form>

  <p class="mt-5 border-t border-slate-800 pt-4 text-center text-xs text-slate-500">
    Sudah punya akun?
    <a href="{{ route('login') }}" class="font-medium text-emerald-400 hover:text-emerald-300">Masuk</a>
  </p>

@endsection
