<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'AntarKota — Kurir Lokal Dalam Kota' }}</title>
    <link rel="icon" type="image/png" href="/images/antarkota/ic_launcher.png">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#F4F6FA] text-slate-900 antialiased flex flex-col">
    <header class="sticky top-0 z-40 bg-white/90 backdrop-blur-md shadow-[0_4px_20px_-6px_rgba(15,23,42,0.08)]">
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-3 sm:px-6 lg:px-8">
            <a href="{{ route('home') }}" class="flex items-center shrink-0 min-h-[40px]" aria-label="Beranda AntarKota">
                <img src="/images/antarkota/brand-logo.svg" alt="AntarKota" class="h-9 w-auto">
            </a>

            <nav class="hidden lg:flex items-center gap-7 text-sm font-semibold text-slate-600" aria-label="Navigasi Utama">
                <a href="{{ route('home') }}#layanan" class="hover:text-blue-700 transition py-2">Layanan</a>
                <a href="{{ route('home') }}#cek-ongkir" class="hover:text-blue-700 transition py-2">Cek Ongkir</a>
                <a href="{{ route('track.index') }}" class="{{ request()->routeIs('track.*') ? 'text-blue-700 font-bold' : 'hover:text-blue-700' }} transition py-2">Lacak Resi</a>
                <a href="{{ route('courier.register.form') }}" class="{{ request()->routeIs('courier.register.*') ? 'text-blue-700 font-bold' : 'hover:text-blue-700' }} transition py-2">Daftar Kurir</a>
            </nav>

            <div class="hidden lg:flex items-center gap-3 shrink-0">
                @auth
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-2 rounded-full bg-blue-700 px-5 py-2.5 text-sm font-bold text-white shadow-cta hover:bg-blue-800 transition">
                            Dashboard Admin
                        </a>
                    @elseif (auth()->user()->isCustomer())
                        <a href="{{ route('customer.orders.index') }}" class="inline-flex items-center rounded-full bg-slate-100 px-4 py-2.5 text-sm font-bold text-slate-700 hover:bg-slate-200 transition">
                            Pesanan Saya
                        </a>
                        <a href="{{ route('customer.orders.create') }}" class="inline-flex items-center rounded-full bg-blue-700 px-5 py-2.5 text-sm font-bold text-white shadow-cta hover:bg-blue-800 transition">
                            Pesan Kurir
                        </a>
                    @else
                        <span class="rounded-full bg-blue-50 px-4 py-2 text-xs font-bold text-blue-700">Mitra Kurir: {{ auth()->user()->name }}</span>
                    @endif
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="inline-flex items-center rounded-full bg-slate-100 px-4 py-2.5 text-sm font-semibold text-slate-600 hover:bg-rose-50 hover:text-rose-700 transition cursor-pointer">
                            Keluar
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="inline-flex items-center rounded-full bg-slate-100 px-5 py-2.5 text-sm font-bold text-slate-700 hover:bg-slate-200 transition">
                        Masuk
                    </a>
                    <a href="{{ route('customer.orders.create') }}" class="inline-flex items-center rounded-full bg-blue-700 px-5 py-2.5 text-sm font-bold text-white shadow-cta hover:bg-blue-800 transition">
                        Pesan Sekarang
                    </a>
                @endauth
            </div>

            <button
                type="button"
                id="mobile-menu-toggle"
                class="lg:hidden inline-flex h-11 w-11 items-center justify-center rounded-xl bg-slate-100 text-slate-700 hover:bg-slate-200 transition cursor-pointer"
                aria-label="Buka menu navigasi"
                onclick="document.getElementById('mobile-drawer').classList.toggle('hidden')"
            >
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
        </div>

        <div id="mobile-drawer" class="hidden lg:hidden bg-white px-4 pb-5 pt-2 shadow-card">
            <div class="flex flex-col gap-2 text-sm font-semibold text-slate-700">
                <a href="{{ route('home') }}#layanan" class="rounded-xl px-3 py-2.5 hover:bg-slate-100">5 Layanan Resmi</a>
                <a href="{{ route('home') }}#cek-ongkir" class="rounded-xl px-3 py-2.5 hover:bg-slate-100">Cek Ongkir</a>
                <a href="{{ route('track.index') }}" class="rounded-xl px-3 py-2.5 hover:bg-slate-100">Lacak Resi</a>
                <a href="{{ route('courier.register.form') }}" class="rounded-xl px-3 py-2.5 hover:bg-slate-100">Daftar Mitra Kurir</a>
                <div class="mt-2 flex flex-col gap-2 pt-2">
                    @auth
                        @if (auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="rounded-full bg-blue-700 px-4 py-3 text-center font-bold text-white">Dashboard Admin</a>
                        @elseif (auth()->user()->isCustomer())
                            <a href="{{ route('customer.orders.index') }}" class="rounded-full bg-slate-100 px-4 py-3 text-center font-bold text-slate-800">Pesanan Saya</a>
                            <a href="{{ route('customer.orders.create') }}" class="rounded-full bg-blue-700 px-4 py-3 text-center font-bold text-white">Pesan Kurir</a>
                        @endif
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full rounded-full bg-rose-50 px-4 py-3 text-center font-bold text-rose-700">Keluar</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="rounded-full bg-slate-100 px-4 py-3 text-center font-bold text-slate-800">Masuk</a>
                        <a href="{{ route('customer.orders.create') }}" class="rounded-full bg-blue-700 px-4 py-3 text-center font-bold text-white">Pesan Sekarang</a>
                    @endauth
                </div>
            </div>
        </div>
    </header>

    <main class="flex-1">
        @if (session('success'))
            <div class="mx-auto mt-4 max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="rounded-2xl bg-emerald-50 px-5 py-3.5 text-sm font-semibold text-emerald-800 shadow-card flex items-center gap-3">
                    <svg class="h-5 w-5 text-emerald-600 shrink-0" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" /></svg>
                    <span>{{ session('success') }}</span>
                </div>
            </div>
        @endif

        @if ($errors->any())
            <div class="mx-auto mt-4 max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="rounded-2xl bg-rose-50 px-5 py-3.5 text-sm font-semibold text-rose-800 shadow-card">
                    <p class="font-bold mb-1">Periksa kembali data Anda:</p>
                    <ul class="list-disc pl-5 space-y-0.5 text-xs">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        {{ $slot }}
    </main>

    <footer class="mt-16 bg-[#0F296B] text-white">
        <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 gap-8 md:grid-cols-2 lg:grid-cols-4">
                <div>
                    <img src="/images/antarkota/brand-logo-light.svg" alt="AntarKota" class="h-10 w-auto mb-4">
                    <p class="text-sm text-blue-100/85 leading-relaxed">
                        Platform kurir lokal dalam kota untuk pengantaran Makanan, Minuman, Belanja Pasar, Paket, dan Barang dengan pelacakan live &amp; PIN 4-digit.
                    </p>
                </div>
                <div>
                    <h3 class="text-sm font-bold uppercase tracking-wider text-blue-200 mb-3">Navigasi Portal</h3>
                    <ul class="space-y-1 text-sm text-blue-100/85">
                        <li><a href="{{ route('home') }}" class="inline-flex items-center min-h-[36px] hover:text-white transition">Beranda Portal</a></li>
                        <li><a href="{{ route('home') }}#cek-ongkir" class="inline-flex items-center min-h-[36px] hover:text-white transition">Kalkulator Cek Ongkir</a></li>
                        <li><a href="{{ route('track.index') }}" class="inline-flex items-center min-h-[36px] hover:text-white transition">Lacak Nomor Resi</a></li>
                        <li><a href="{{ route('courier.register.form') }}" class="inline-flex items-center min-h-[36px] hover:text-white transition">Daftar Mitra Kurir</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-sm font-bold uppercase tracking-wider text-blue-200 mb-3">5 Layanan Resmi</h3>
                    <ul class="space-y-2 text-sm text-blue-100/85">
                        <li>Makanan (Warung &amp; Resto)</li>
                        <li>Minuman (Kopi, Boba &amp; Jus)</li>
                        <li>Belanja Pasar &amp; Swalayan</li>
                        <li>Paket Olshop &amp; Kado</li>
                        <li>Barang Harian &amp; Stok Toko</li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-sm font-bold uppercase tracking-wider text-blue-200 mb-3">Operasional Kota</h3>
                    @php $citySetting = \App\Models\CitySetting::current(); @endphp
                    <p class="text-sm text-blue-100/85 mb-2">Wilayah Layanan: <strong class="text-white">{{ $citySetting->city_name }}</strong></p>
                    <p class="text-sm text-blue-100/85 mb-3">WhatsApp Support: <strong class="text-white tabular-nums">{{ $citySetting->support_whatsapp }}</strong></p>
                    <span class="inline-flex items-center gap-2 rounded-full bg-emerald-500/20 px-3 py-1 text-xs font-bold text-emerald-300">
                        <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                        Layanan Aktif Setiap Hari
                    </span>
                </div>
            </div>
            <div class="mt-10 border-t border-white/10 pt-6 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-blue-200/75">
                <p>&copy; {{ date('Y') }} AntarKota Express Lokal. Seluruh hak cipta dilindungi.</p>
                <p>Tarif Transparan Haversine &bull; Tanpa Biaya Tersembunyi</p>
            </div>
        </div>
    </footer>
</body>
</html>
