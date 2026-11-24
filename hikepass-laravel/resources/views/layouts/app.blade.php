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
  </style>
</head>
<body class="min-h-screen bg-slate-950 text-slate-200 antialiased">

@php
    $user = auth()->user();
    $initials = strtoupper(collect(explode(' ', $user->name))->filter()->take(2)->map(fn ($part) => mb_substr($part, 0, 1))->implode(''));
@endphp

<div class="min-h-screen lg:flex">

  {{-- ================= SIDEBAR (desktop) ================= --}}
  <aside class="hidden lg:flex w-60 shrink-0 flex-col border-r border-slate-800 bg-slate-900">
    <a href="{{ route('dashboard') }}" class="flex items-center gap-3 h-16 px-5 border-b border-slate-800">
      <span class="w-9 h-9 rounded-lg bg-emerald-500 flex items-center justify-center shrink-0">
        <i class="fa-solid fa-mountain text-slate-950 text-sm"></i>
      </span>
      <span>
        <span class="block text-base font-bold tracking-tight text-white leading-tight">HikePass</span>
        <span class="block text-[11px] text-slate-500 leading-tight">Pemesanan Tiket</span>
      </span>
    </a>

    <nav class="flex-1 px-3 py-4 space-y-0.5">
      <a href="{{ route('dashboard') }}"
         class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition {{ request()->routeIs('dashboard') ? 'bg-emerald-500/10 text-emerald-300' : 'text-slate-400 hover:bg-slate-800/70 hover:text-slate-200' }}">
        <i class="fa-solid fa-gauge-high w-4 text-center text-xs"></i> Dashboard
      </a>
      <a href="{{ route('jalur.index') }}"
         class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition {{ request()->routeIs('jalur.*') ? 'bg-emerald-500/10 text-emerald-300' : 'text-slate-400 hover:bg-slate-800/70 hover:text-slate-200' }}">
        <i class="fa-solid fa-route w-4 text-center text-xs"></i> Jalur Pendakian
      </a>
      <a href="{{ route('tiket.index') }}"
         class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition {{ request()->routeIs('tiket.*') ? 'bg-emerald-500/10 text-emerald-300' : 'text-slate-400 hover:bg-slate-800/70 hover:text-slate-200' }}">
        <i class="fa-solid fa-ticket w-4 text-center text-xs"></i> Tiket
      </a>
    </nav>

    <div class="border-t border-slate-800 px-4 py-4">
      <div class="flex items-center gap-3">
        <span class="w-8 h-8 shrink-0 rounded-full bg-slate-800 border border-slate-700 text-slate-300 text-[11px] font-semibold flex items-center justify-center">{{ $initials }}</span>
        <span class="min-w-0 flex-1">
          <span class="block text-xs font-semibold text-slate-200 truncate">{{ $user->name }}</span>
          <span class="block text-[11px] text-slate-500 truncate">{{ $user->email }}</span>
        </span>
        <form action="{{ route('logout') }}" method="POST" title="Keluar">
          @csrf
          <button type="submit" class="text-slate-500 hover:text-red-400 transition">
            <i class="fa-solid fa-arrow-right-from-bracket text-xs"></i>
          </button>
        </form>
      </div>
    </div>
  </aside>

  {{-- ================= KONTEN ================= --}}
  <div class="flex-1 flex flex-col min-w-0">

    <header class="h-14 shrink-0 flex items-center justify-between gap-3 border-b border-slate-800 bg-slate-900/70 px-4 lg:px-6">
      <div class="flex items-center gap-2.5 min-w-0">
        <span class="lg:hidden w-7 h-7 rounded-md bg-emerald-500 flex items-center justify-center shrink-0">
          <i class="fa-solid fa-mountain text-slate-950 text-[11px]"></i>
        </span>
        <h1 class="text-sm font-semibold text-slate-100 truncate">@yield('title', 'Dashboard')</h1>
      </div>

      <div class="flex items-center gap-2 text-[11px] text-slate-500 shrink-0">
        <span class="hidden sm:inline">{{ $user->email }}</span>
        <form action="{{ route('logout') }}" method="POST" class="sm:hidden">
          @csrf
          <button type="submit" class="rounded-md border border-slate-700 bg-slate-800 px-2 py-1 font-medium text-slate-300">Keluar</button>
        </form>
      </div>
    </header>

    {{-- Navigasi mobile --}}
    <nav class="lg:hidden grid grid-cols-3 border-b border-slate-800 bg-slate-900 text-xs">
      <a href="{{ route('dashboard') }}" class="py-2.5 text-center font-medium {{ request()->routeIs('dashboard') ? 'text-emerald-300 border-b-2 border-emerald-400' : 'text-slate-400' }}">
        <i class="fa-solid fa-gauge-high mr-1.5"></i>Dashboard
      </a>
      <a href="{{ route('jalur.index') }}" class="py-2.5 text-center font-medium {{ request()->routeIs('jalur.*') ? 'text-emerald-300 border-b-2 border-emerald-400' : 'text-slate-400' }}">
        <i class="fa-solid fa-route mr-1.5"></i>Jalur
      </a>
      <a href="{{ route('tiket.index') }}" class="py-2.5 text-center font-medium {{ request()->routeIs('tiket.*') ? 'text-emerald-300 border-b-2 border-emerald-400' : 'text-slate-400' }}">
        <i class="fa-solid fa-ticket mr-1.5"></i>Tiket
      </a>
    </nav>

    <main class="flex-1 w-full max-w-5xl mx-auto px-4 lg:px-6 py-6">

      @if (session('success'))
        <div class="mb-5 flex items-center gap-2.5 rounded-lg border border-emerald-500/30 bg-emerald-500/10 px-3.5 py-2.5 text-emerald-200 text-sm">
          <i class="fa-solid fa-circle-check text-xs"></i>
          <span>{{ session('success') }}</span>
        </div>
      @endif

      @yield('content')

    </main>

    <footer class="max-w-5xl w-full mx-auto px-4 lg:px-6 py-4 text-[11px] text-slate-600">
      HikePass &middot; Pemesanan tiket pendakian
    </footer>

  </div>
</div>

</body>
</html>
