@extends('layouts.guest')

@section('title', 'Masuk')
@section('heading', 'Masuk ke HikePass')
@section('subheading', 'Kelola jalur pendakian dan tiket dari satu tempat.')

@section('content')

  <form action="{{ route('login') }}" method="POST" class="mt-5 space-y-4">
    @csrf

    <div>
      <label for="email" class="mb-1 block text-xs font-medium text-slate-300">Email</label>
      <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
             autocomplete="email" placeholder="nama@email.com"
             class="w-full rounded-lg border bg-slate-950 px-3 py-2 text-sm text-slate-100 placeholder-slate-600 focus:outline-none focus:ring-1 focus:ring-emerald-500/50 {{ $errors->has('email') ? 'border-red-500/60' : 'border-slate-700 focus:border-emerald-500/60' }}">
    </div>

    <div>
      <label for="password" class="mb-1 block text-xs font-medium text-slate-300">Password</label>
      <input type="password" id="password" name="password" required
             autocomplete="current-password" placeholder="Password"
             class="w-full rounded-lg border bg-slate-950 px-3 py-2 text-sm text-slate-100 placeholder-slate-600 focus:outline-none focus:ring-1 focus:ring-emerald-500/50 {{ $errors->has('password') ? 'border-red-500/60' : 'border-slate-700 focus:border-emerald-500/60' }}">
    </div>

    <label class="flex items-center gap-2 text-xs text-slate-400">
      <input type="checkbox" name="remember" value="1" @checked(old('remember'))
             class="h-3.5 w-3.5 rounded border-slate-600 bg-slate-950 text-emerald-500 focus:ring-0">
      Ingat saya
    </label>

    <button type="submit"
            class="w-full rounded-lg bg-emerald-500 px-4 py-2 text-sm font-semibold text-slate-950 transition hover:bg-emerald-400">
      Masuk
    </button>
  </form>

  <p class="mt-5 border-t border-slate-800 pt-4 text-center text-xs text-slate-500">
    Belum punya akun?
    <a href="{{ route('register') }}" class="font-medium text-emerald-400 hover:text-emerald-300">Daftar</a>
  </p>

@endsection
