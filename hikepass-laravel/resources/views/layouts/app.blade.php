<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Dashboard') · HikePass</title>

  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  <style>
    body { font-family: 'Inter', ui-sans-serif, system-ui, sans-serif; }
    ::selection { background: rgba(16, 185, 129, .3); }
    .glass {
      background: rgba(15, 23, 42, 0.6);
      backdrop-filter: blur(12px);
      border: 1px solid rgba(255, 255, 255, 0.08);
    }
  </style>
</head>
<body class="min-h-screen bg-slate-950 text-slate-200 antialiased">

@php
    $user = auth()->user();
    $initials = $user ? strtoupper(collect(explode(' ', $user->name))->filter()->take(2)->map(fn ($part) => mb_substr($part, 0, 1))->implode('')) : 'HP';
    $roleBadge = $user && $user->isAdmin()
      ? '<span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full bg-emerald-500/10 text-emerald-400 text-[10px] font-semibold border border-emerald-500/20"><i class="fa-solid fa-shield-halved"></i> Admin</span>'
      : '<span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full bg-slate-800 text-slate-400 text-[10px] font-semibold border border-slate-700"><i class="fa-solid fa-user"></i> Member</span>';
@endphp

<nav class="fixed top-0 left-0 right-0 z-50 glass">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex items-center justify-between h-16">
      <div class="flex items-center gap-3">
        <div class="w-8 h-8 rounded-lg bg-emerald-500 flex items-center justify-center shrink-0">
          <i class="fa-solid fa-mountain text-slate-950 text-xs"></i>
        </div>
        <div>
          <span class="text-sm font-bold text-white tracking-tight">HikePass</span>
          <span class="text-[10px] text-slate-400">Sistem Pendakian Terpadu</span>
        </div>
      </div>

      <div class="hidden md:flex items-center gap-6 text-xs font-medium text-slate-400">
        <a href="{{ route('dashboard') }}"
           class="flex items-center gap-1.5 px-3 py-1.5 rounded-lg transition {{ request()->routeIs('dashboard') ? 'bg-emerald-500/10 text-emerald-300 border border-emerald-500/30' : 'text-slate-400 hover:text-slate-200 hover:bg-slate-800/50' }}">
          <i class="fa-solid fa-gauge-high"></i> Dashboard
        </a>
        <a href="{{ route('jalur.index') }}"
           class="flex items-center gap-1.5 px-3 py-1.5 rounded-lg transition {{ request()->routeIs('jalur.*') ? 'bg-emerald-500/10 text-emerald-300 border border-emerald-500/30' : 'text-slate-400 hover:text-slate-200 hover:bg-slate-800/50' }}">
          <i class="fa-solid fa-route"></i> Eksplorasi Gunung
        </a>
        <a href="{{ route('tiket.index') }}"
           class="flex items-center gap-1.5 px-3 py-1.5 rounded-lg transition {{ request()->routeIs('tiket.*') ? 'bg-emerald-500/10 text-emerald-300 border border-emerald-500/30' : 'text-slate-400 hover:text-slate-200 hover:bg-slate-800/50' }}">
          <i class="fa-solid fa-ticket"></i> Pesan Tiket
        </a>
        <a href="{{ route('programs.index') }}"
           class="flex items-center gap-1.5 px-3 py-1.5 rounded-lg transition {{ request()->routeIs('programs.*') ? 'bg-emerald-500/10 text-emerald-300 border border-emerald-500/30' : 'text-slate-400 hover:text-slate-200 hover:bg-slate-800/50' }}">
          <i class="fa-solid fa-layer-group"></i> Program Management
        </a>
      </div>

      <div class="flex items-center gap-3">
        @if ($user)
          <div class="hidden sm:flex items-center gap-3 px-4 py-1.5 rounded-full bg-slate-900/50 border border-slate-800">
            <span class="text-slate-400">{{ $roleBadge }}</span>
            <span class="text-slate-300 text-sm truncate max-w-xs">{{ $user->name }}</span>
            <span class="text-[10px] text-slate-500 truncate max-w-xs">{{ $user->email }}</span>
          </div>
          <form action="{{ route('logout') }}" method="POST" class="ml-1">
            @csrf
            <button type="submit" class="w-8 h-8 rounded-lg bg-slate-900 border border-slate-800 text-slate-400 hover:text-red-400 hover:bg-red-500/10 transition flex items-center justify-center">
              <i class="fa-solid fa-sign-out-alt text-xs"></i>
            </button>
          </form>
        @else
          <a href="{{ route('login') }}" class="px-4 py-1.5 rounded-lg bg-emerald-500 text-slate-950 text-xs font-bold transition hover:bg-emerald-400">Masuk</a>
          <a href="{{ route('register') }}" class="px-4 py-1.5 rounded-lg border border-slate-700 bg-slate-900 text-slate-300 text-xs transition hover:bg-slate-800 hover:text-white">Daftar</a>
        @endif
        <button class="md:hidden p-1.5 text-slate-400 hover:text-white">
          <i class="fa-solid fa-bars text-sm"></i>
        </button>
      </div>
    </div>
  </div>
</nav>

<main class="pt-20 min-h-screen">
  @if (session('success'))
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-6">
      <div class="flex items-center gap-2.5 rounded-lg border border-emerald-500/30 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-200">
        <i class="fa-solid fa-circle-check"></i>
        <span>{{ session('success') }}</span>
      </div>
    </div>
  @endif

  @if (session('error'))
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-6">
      <div class="flex items-center gap-2.5 rounded-lg border border-red-500/30 bg-red-500/10 px-4 py-3 text-sm text-red-200">
        <i class="fa-solid fa-circle-exclamation"></i>
        <span>{{ session('error') }}</span>
      </div>
    </div>
  @endif

  @yield('content')
</main>

<footer class="border-t border-slate-900 bg-slate-950 py-6 mt-auto">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row justify-between items-center gap-3">
    <span class="text-[11px] text-slate-500">HikePass &middot; Sistem Pendakian Terpadu</span>
    <div class="flex gap-4 text-[11px] text-slate-500">
      @if ($user)
        <span>Login sebagai: <strong class="text-slate-300">{{ $user->name }}</strong> ({{ $user->role }})</span>
      @else
        <span>Belum login</span>
      @endif
    </div>
  </div>
</footer>

</body>
</html>
