<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Admin Kota — AntarKota' }}</title>
    <link rel="icon" type="image/png" href="/images/antarkota/ic_launcher.png">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#F4F6FA] text-slate-900 antialiased">
    @php
        $pendingOrdersCount = \App\Models\Order::where('status', 'menunggu_kurir')->count();
        $pendingCouriersCount = \App\Models\CourierProfile::where('verification_status', 'pending_verification')->count();
        $pendingFinanceCount = \App\Models\TopupRequest::where('status', 'pending')->count()
            + \App\Models\WithdrawRequest::where('status', 'pending')->count();
    @endphp

    <div class="flex min-h-screen">
        <!-- Sidebar Desktop & Tablet -->
        <aside id="admin-sidebar" class="fixed inset-y-0 left-0 z-50 w-64 -translate-x-full lg:translate-x-0 transition-transform duration-200 bg-[#0F296B] text-white flex flex-col shadow-floating">
            <div class="flex items-center justify-between px-5 py-5 border-b border-white/10">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center min-h-[40px]" aria-label="Dashboard AntarKota">
                    <img src="/images/antarkota/brand-logo-light.svg" alt="AntarKota" class="h-9 w-auto">
                </a>
                <button
                    type="button"
                    class="lg:hidden inline-flex h-10 w-10 items-center justify-center rounded-xl bg-white/10 text-white cursor-pointer"
                    aria-label="Tutup menu admin"
                    onclick="document.getElementById('admin-sidebar').classList.add('-translate-x-full')"
                >
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-1.5 text-sm font-semibold" aria-label="Menu Admin">
                @php
                    $navItems = [
                        ['route' => 'admin.dashboard', 'active' => 'admin.dashboard', 'label' => 'Dashboard', 'badge' => 0],
                        ['route' => 'admin.orders.index', 'active' => 'admin.orders.*', 'label' => 'Live Dispatch & Order', 'badge' => $pendingOrdersCount],
                        ['route' => 'admin.zones.index', 'active' => 'admin.zones.*', 'label' => 'Zona & Tarif', 'badge' => 0],
                        ['route' => 'admin.couriers.index', 'active' => 'admin.couriers.*', 'label' => 'Mitra Kurir', 'badge' => $pendingCouriersCount],
                        ['route' => 'admin.finance.index', 'active' => 'admin.finance.*', 'label' => 'Keuangan & COD', 'badge' => $pendingFinanceCount],
                        ['route' => 'admin.promos.index', 'active' => 'admin.promos.*', 'label' => 'Kode Promo', 'badge' => 0],
                        ['route' => 'admin.customers.index', 'active' => 'admin.customers.*', 'label' => 'Pelanggan', 'badge' => 0],
                        ['route' => 'admin.settings.index', 'active' => 'admin.settings.*', 'label' => 'Pengaturan Kota', 'badge' => 0],
                    ];
                @endphp

                @foreach ($navItems as $item)
                    @php $isActive = request()->routeIs($item['active']); @endphp
                    <a
                        href="{{ route($item['route']) }}"
                        class="flex items-center justify-between rounded-xl px-3.5 py-2.5 min-h-[42px] transition {{ $isActive ? 'bg-blue-600 text-white shadow-cta' : 'text-blue-100/85 hover:bg-white/10 hover:text-white' }}"
                    >
                        <span>{{ $item['label'] }}</span>
                        @if ($item['badge'] > 0)
                            <span class="inline-flex min-w-[24px] justify-center rounded-full bg-orange-500 px-2 py-0.5 text-[11px] font-extrabold text-white tabular-nums">
                                {{ $item['badge'] }}
                            </span>
                        @endif
                    </a>
                @endforeach
            </nav>

            <div class="p-4 border-t border-white/10 space-y-2">
                <a href="{{ route('home') }}" class="flex items-center justify-center rounded-xl bg-white/10 px-3 py-2.5 text-xs font-bold text-blue-100 hover:bg-white/15 transition">
                    Lihat Portal Publik
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full rounded-xl bg-rose-500/20 px-3 py-2.5 text-xs font-bold text-rose-200 hover:bg-rose-500/30 transition cursor-pointer">
                        Keluar Sesi Admin
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Workspace -->
        <div class="flex-1 lg:pl-64 flex flex-col min-w-0">
            <header class="sticky top-0 z-30 bg-white/90 backdrop-blur-md shadow-[0_4px_20px_-6px_rgba(15,23,42,0.08)]">
                <div class="flex items-center justify-between gap-4 px-4 py-3.5 sm:px-6 lg:px-8">
                    <div class="flex items-center gap-3 min-w-0">
                        <button
                            type="button"
                            class="lg:hidden inline-flex h-10 w-10 items-center justify-center rounded-xl bg-slate-100 text-slate-700 shrink-0 cursor-pointer"
                            aria-label="Buka sidebar admin"
                            onclick="document.getElementById('admin-sidebar').classList.remove('-translate-x-full')"
                        >
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                        </button>
                        <div class="min-w-0">
                            <h1 class="text-lg sm:text-xl font-extrabold text-slate-900 truncate">{{ $heading ?? 'Pusat Operasi Kota' }}</h1>
                            <p class="text-xs font-medium text-slate-500 truncate">{{ $subheading ?? 'AntarKota — Panel Kendali Admin Kota' }}</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-3 shrink-0">
                        <div class="hidden sm:block text-right">
                            <p class="text-xs font-bold text-slate-900">{{ auth()->user()->name }}</p>
                            <p class="text-[11px] font-medium text-emerald-600">Admin Kota Aktif</p>
                        </div>
                        <div class="h-10 w-10 rounded-full bg-blue-700 text-white font-extrabold text-sm flex items-center justify-center shadow-cta">
                            AK
                        </div>
                    </div>
                </div>
            </header>

            <main class="flex-1 px-4 py-6 sm:px-6 lg:px-8 max-w-7xl w-full mx-auto">
                @if (session('success'))
                    <div class="mb-5 rounded-2xl bg-emerald-50 px-5 py-3.5 text-sm font-semibold text-emerald-800 shadow-card flex items-center gap-3">
                        <svg class="h-5 w-5 text-emerald-600 shrink-0" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" /></svg>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-5 rounded-2xl bg-rose-50 px-5 py-3.5 text-sm font-semibold text-rose-800 shadow-card">
                        <p class="font-bold mb-1">Gagal memproses aksi:</p>
                        <ul class="list-disc pl-5 space-y-0.5 text-xs">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{ $slot }}
            </main>
        </div>
    </div>
</body>
</html>
