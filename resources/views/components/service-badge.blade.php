@props(['service'])

@php
    $map = [
        'makanan' => ['label' => 'Makanan', 'bg' => 'bg-orange-50', 'text' => 'text-orange-700'],
        'minuman' => ['label' => 'Minuman', 'bg' => 'bg-sky-50', 'text' => 'text-sky-700'],
        'pasar' => ['label' => 'Pasar', 'bg' => 'bg-emerald-50', 'text' => 'text-emerald-700'],
        'paket' => ['label' => 'Paket', 'bg' => 'bg-blue-50', 'text' => 'text-blue-700'],
        'barang' => ['label' => 'Barang', 'bg' => 'bg-violet-50', 'text' => 'text-violet-700'],
    ];
    $cfg = $map[$service] ?? ['label' => ucfirst((string) $service), 'bg' => 'bg-slate-100', 'text' => 'text-slate-700'];
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center rounded-full px-2.5 py-1 text-xs font-bold {$cfg['bg']} {$cfg['text']}"]) }}>
    {{ $cfg['label'] }}
</span>
