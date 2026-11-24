@php
    $map = [
        'Open' => 'border-emerald-500/30 bg-emerald-500/10 text-emerald-300',
        'Closed' => 'border-red-500/30 bg-red-500/10 text-red-300',
        'Aktif' => 'border-emerald-500/30 bg-emerald-500/10 text-emerald-300',
        'Selesai' => 'border-slate-600 bg-slate-700/40 text-slate-300',
        'Dibatalkan' => 'border-red-500/30 bg-red-500/10 text-red-300',
    ];
    $kelas = $map[$status] ?? 'border-slate-600 bg-slate-700/40 text-slate-300';
@endphp
<span class="inline-flex items-center gap-1.5 rounded-md border px-2 py-0.5 text-[11px] font-medium {{ $kelas }}">
    <span class="h-1.5 w-1.5 rounded-full bg-current"></span>{{ $status }}
</span>
