<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Masuk') · HikePass</title>

  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  <style>
    body { font-family: 'Inter', ui-sans-serif, system-ui, sans-serif; }
    ::selection { background: rgba(16, 185, 129, .3); }
  </style>
</head>
<body class="min-h-screen bg-slate-950 text-slate-200 antialiased">

<div class="min-h-screen flex flex-col items-center justify-center px-4 py-10">

  <a href="{{ route('login') }}" class="mb-6 flex items-center gap-3">
    <span class="w-10 h-10 rounded-lg bg-emerald-500 flex items-center justify-center">
      <i class="fa-solid fa-mountain text-slate-950"></i>
    </span>
    <span>
      <span class="block text-lg font-bold tracking-tight text-white leading-tight">HikePass</span>
      <span class="block text-[11px] text-slate-500 leading-tight">Pemesanan tiket pendakian</span>
    </span>
  </a>

  <div class="w-full max-w-sm rounded-xl border border-slate-800 bg-slate-900 p-6">
    <h1 class="text-base font-semibold text-white">@yield('heading')</h1>
    <p class="mt-1 text-xs text-slate-500">@yield('subheading')</p>

    @if (session('success'))
      <div class="mt-4 rounded-lg border border-emerald-500/30 bg-emerald-500/10 px-3 py-2 text-xs text-emerald-200">
        {{ session('success') }}
      </div>
    @endif

    @if ($errors->any())
      <div class="mt-4 rounded-lg border border-red-500/30 bg-red-500/10 px-3 py-2">
        <ul class="list-inside list-disc space-y-0.5 text-xs text-red-200/90">
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    @yield('content')
  </div>

  <p class="mt-6 text-[11px] text-slate-600">HikePass &middot; Pemesanan tiket pendakian</p>

</div>

</body>
</html>
