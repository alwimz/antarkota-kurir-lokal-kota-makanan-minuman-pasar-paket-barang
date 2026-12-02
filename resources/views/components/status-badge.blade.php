@props(['status'])

@php
    $map = [
        'menunggu_kurir' => ['label' => 'Menunggu Kurir', 'bg' => 'bg-amber-100', 'text' => 'text-amber-800', 'dot' => 'bg-amber-500'],
        'menuju_jemput' => ['label' => 'Menuju Jemput', 'bg' => 'bg-blue-100', 'text' => 'text-blue-800', 'dot' => 'bg-blue-600'],
        'belanja_diambil' => ['label' => 'Belanja / Diambil', 'bg' => 'bg-orange-100', 'text' => 'text-orange-800', 'dot' => 'bg-orange-500'],
        'dalam_pengantaran' => ['label' => 'Dalam Pengantaran', 'bg' => 'bg-sky-100', 'text' => 'text-sky-800', 'dot' => 'bg-sky-600'],
        'selesai' => ['label' => 'Selesai', 'bg' => 'bg-emerald-100', 'text' => 'text-emerald-800', 'dot' => 'bg-emerald-600'],
        'dibatalkan' => ['label' => 'Dibatalkan', 'bg' => 'bg-rose-100', 'text' => 'text-rose-800', 'dot' => 'bg-rose-600'],
    ];
    $cfg = $map[$status] ?? ['label' => ucfirst((string) $status), 'bg' => 'bg-slate-100', 'text' => 'text-slate-700', 'dot' => 'bg-slate-500'];
@endphp

<span {{ $attributes->merge(['class' => "inline-flex whitespace-nowrap items-center gap-1.5 rounded-full px-3 py-1 text-xs font-bold {$cfg['bg']} {$cfg['text']}"]) }}>
    <span class="h-1.5 w-1.5 rounded-full {{ $cfg['dot'] }}"></span>
    {{ $cfg['label'] }}
</span>
