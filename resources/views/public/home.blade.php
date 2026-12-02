<x-public-layout title="AntarKota — Kurir Lokal Dalam Kota (Makanan, Minuman, Pasar, Paket & Barang)">
    <!-- Hero Section -->
    <section class="relative overflow-hidden bg-gradient-to-br from-[#EFF6FF] via-[#F4F6FA] to-[#FFF7ED]/70 pt-10 pb-14 lg:pt-14 lg:pb-20">
        <div class="pointer-events-none absolute -top-24 -right-24 h-80 w-80 rounded-full bg-blue-500/10 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-24 -left-24 h-80 w-80 rounded-full bg-orange-400/10 blur-3xl"></div>

        <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                <div class="lg:col-span-7 space-y-6">
                    <div class="inline-flex items-center gap-2 rounded-full bg-white px-4 py-2 text-xs font-bold text-blue-800 shadow-card">
                        <span class="h-2 w-2 rounded-full bg-emerald-500 animate-pulse"></span>
                        <span>Kurir Lokal {{ $settings->city_name }} &bull; 5 Layanan Express</span>
                    </div>

                    <h1 class="text-3xl sm:text-4xl lg:text-[48px] font-extrabold tracking-tight text-slate-900 leading-[1.12]">
                        Kirim &amp; Titip Beli Dalam <span class="text-blue-700">Kota</span> Lebih Cepat.
                    </h1>

                    <p class="max-w-2xl text-base sm:text-lg font-medium text-slate-600 leading-relaxed">
                        Dari makanan hangat, kopi kekinian, belanja pasar pagi, hingga paket &amp; barang usaha &mdash; diantar mitra kurir terverifikasi dengan pelacakan live &amp; PIN 4-digit serah terima.
                    </p>

                    <!-- Inline Quick Track Bar -->
                    <form action="{{ route('track.index') }}" method="GET" class="rounded-2xl sm:rounded-full bg-white p-2 shadow-floating flex flex-col sm:flex-row items-stretch sm:items-center gap-2 max-w-xl">
                        <div class="flex flex-1 items-center gap-2.5 pl-3">
                            <svg class="h-5 w-5 text-blue-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                            </svg>
                            <input
                                id="hero_resi"
                                name="resi"
                                type="text"
                                aria-label="Nomor Resi Pesanan"
                                placeholder="Lacak resi (mis. AK-20261202-0001)"
                                class="w-full bg-transparent py-2.5 text-sm font-semibold text-slate-900 placeholder:text-slate-400 focus:outline-none uppercase"
                            >
                        </div>
                        <button type="submit" class="inline-flex min-h-[44px] items-center justify-center rounded-xl sm:rounded-full grad-orange px-6 py-3 text-sm font-bold text-white shadow-orange-cta hover:opacity-95 transition cursor-pointer shrink-0">
                            Lacak Resi
                        </button>
                    </form>

                    <div class="flex flex-wrap items-center gap-3 pt-1">
                        <a href="#cek-ongkir" class="inline-flex items-center gap-2 rounded-full bg-blue-700 px-6 py-3.5 text-sm font-bold text-white shadow-cta hover:bg-blue-800 transition">
                            Hitung Ongkir &amp; Pesan
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" /></svg>
                        </a>
                        <a href="{{ route('courier.register.form') }}" class="inline-flex items-center gap-2 rounded-full bg-white px-6 py-3.5 text-sm font-bold text-slate-800 shadow-card hover:bg-slate-50 transition">
                            Daftar Jadi Mitra Kurir
                        </a>
                    </div>
                </div>

                <!-- Right Layered Artwork + Floating Tracker -->
                <div class="lg:col-span-5 relative">
                    <div class="relative rounded-[32px] grad-cobalt p-6 pb-8 text-white shadow-floating overflow-hidden">
                        <div class="absolute right-4 top-4 rounded-full bg-white/15 backdrop-blur px-3.5 py-1.5 text-xs font-bold text-white flex items-center gap-1.5">
                            <svg class="h-4 w-4 text-orange-400" viewBox="0 0 20 20" fill="currentColor"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" /></svg>
                            <span>4.9/5 &bull; {{ $zones->count() }} Zona Kota</span>
                        </div>

                        <div class="flex justify-center pt-5 pb-14">
                            <img src="/images/antarkota/hero-courier-mascot.png" alt="Kurir AntarKota Express" class="h-60 sm:h-68 w-auto object-contain drop-shadow-2xl">
                        </div>

                        <!-- Floating Live Tracker Card -->
                        <div class="rounded-2xl bg-white p-4 text-slate-900 shadow-floating">
                            <div class="flex items-center justify-between gap-2 mb-2.5">
                                <div>
                                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Live Tracking Resi</p>
                                    <p class="text-sm font-extrabold text-slate-900 tabular-nums">{{ $featuredTrack['resi_number'] ?? 'AK-20261202-0001' }}</p>
                                </div>
                                <span class="rounded-full bg-orange-100 px-3 py-1 text-xs font-extrabold text-orange-700 tabular-nums">
                                    ETA {{ $featuredTrack['eta_minutes'] ?? 16 }} mnt
                                </span>
                            </div>
                            <div class="grid grid-cols-4 gap-1.5 mb-2">
                                <span class="h-1.5 rounded-full bg-blue-700"></span>
                                <span class="h-1.5 rounded-full bg-blue-700"></span>
                                <span class="h-1.5 rounded-full bg-blue-700"></span>
                                <span class="h-1.5 rounded-full bg-slate-200"></span>
                            </div>
                            <div class="flex items-center justify-between text-xs font-semibold text-slate-600">
                                <span>{{ $featuredTrack['origin_zone']['name'] ?? 'Klojen' }} &rarr; {{ $featuredTrack['destination_zone']['name'] ?? 'Lowokwaru' }}</span>
                                <span class="text-emerald-600 font-bold">PIN 4-Digit Aktif</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Section 5 Layanan Resmi (Simetris Penuh 5 Kolom Desktop) -->
    <section id="layanan" class="py-14">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-10">
                <span class="inline-flex rounded-full bg-blue-50 px-3.5 py-1 text-xs font-bold text-blue-700 uppercase tracking-wider mb-3">
                    5 Layanan Resmi AntarKota
                </span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                    Satu Aplikasi untuk Semua Kebutuhan Kota
                </h2>
                <p class="mt-2.5 text-sm sm:text-base font-medium text-slate-600">
                    Pilih jenis layanan sesuai kebutuhan Anda &mdash; mendukung titip beli talangan kurir maupun pengantaran paket &amp; stok usaha.
                </p>
            </div>

            @php
                $services = [
                    ['code' => 'makanan', 'name' => 'Makanan', 'badge' => 'Talangan Aktif', 'desc' => 'Ambil atau titip beli warung & resto favorit lengkap dengan catatan pedas.', 'img' => 'service-makanan.png', 'soft' => 'bg-orange-50', 'badgeText' => 'text-orange-700'],
                    ['code' => 'minuman', 'name' => 'Minuman', 'badge' => 'Anti Tumpah', 'desc' => 'Kopi, boba, & jus segar dengan catatan es/gula dan kemasan aman.', 'img' => 'service-minuman.png', 'soft' => 'bg-sky-50', 'badgeText' => 'text-sky-700'],
                    ['code' => 'pasar', 'name' => 'Pasar', 'badge' => 'Titip Belanja', 'desc' => 'Belanja sayur, lauk, & swalayan pagi hari dengan modal talangan kurir.', 'img' => 'service-pasar.png', 'soft' => 'bg-emerald-50', 'badgeText' => 'text-emerald-700'],
                    ['code' => 'paket', 'name' => 'Paket', 'badge' => 'Jemput Cepat', 'desc' => 'Kirim paket olshop, kado, & dokumen antar-alamat kota dalam hitungan menit.', 'img' => 'service-paket.png', 'soft' => 'bg-blue-50', 'badgeText' => 'text-blue-700'],
                    ['code' => 'barang', 'name' => 'Barang', 'badge' => 'Hingga 100 kg', 'desc' => 'Kirim perlengkapan rumah & stok toko dengan kalkulasi berat transparan.', 'img' => 'service-barang.png', 'soft' => 'bg-violet-50', 'badgeText' => 'text-violet-700'],
                ];
            @endphp

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-5">
                @foreach ($services as $svc)
                    <div class="group rounded-[24px] bg-white p-5 shadow-card hover:-translate-y-1 transition duration-200 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between gap-2 mb-4">
                                <span class="rounded-full {{ $svc['soft'] }} {{ $svc['badgeText'] }} px-3 py-1 text-[11px] font-bold">
                                    {{ $svc['badge'] }}
                                </span>
                            </div>
                            <div class="mx-auto mb-4 flex h-24 w-24 items-center justify-center rounded-3xl {{ $svc['soft'] }}">
                                <img src="/images/antarkota/{{ $svc['img'] }}" alt="Layanan {{ $svc['name'] }}" class="h-20 w-20 object-contain group-hover:scale-105 transition">
                            </div>
                            <h3 class="text-lg font-extrabold text-slate-900 mb-1.5">{{ $svc['name'] }}</h3>
                            <p class="text-xs font-medium text-slate-600 leading-relaxed">{{ $svc['desc'] }}</p>
                        </div>

                        <button
                            type="button"
                            onclick="selectCalculatorService('{{ $svc['code'] }}')"
                            class="mt-4 inline-flex min-h-[38px] items-center gap-1.5 text-xs font-extrabold text-blue-700 hover:text-orange-600 transition cursor-pointer"
                        >
                            <span>Cek Tarif {{ $svc['name'] }}</span>
                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" /></svg>
                        </button>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Kalkulator Cek Ongkir Antar-Kecamatan (2 Panel Kiri-Kanan) -->
    <section id="cek-ongkir" class="py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="rounded-[28px] bg-white p-6 sm:p-8 shadow-card">
                <div class="mb-6 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                    <div>
                        <span class="inline-flex rounded-full bg-orange-50 px-3 py-1 text-xs font-bold text-orange-700 uppercase tracking-wider mb-2">
                            Kalkulator Haversine Lokal
                        </span>
                        <h2 class="text-2xl font-extrabold text-slate-900">Cek Estimasi Ongkir Antar-Kecamatan</h2>
                    </div>
                    <p class="text-xs font-semibold text-slate-500">
                        Jasa titip talangan: <span class="text-slate-800 font-bold tabular-nums">Rp {{ number_format($settings->jastip_fee_idr, 0, ',', '.') }}</span> &bull;
                        Berat &gt; {{ $settings->extra_weight_threshold_kg }} kg: <span class="text-slate-800 font-bold tabular-nums">+Rp {{ number_format($settings->extra_weight_fare_per_kg_idr, 0, ',', '.') }}/kg</span>
                    </p>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-stretch">
                    <!-- Panel Kiri: Form Input -->
                    <div class="lg:col-span-7 space-y-5">
                        <x-select id="calc_service" name="service_type" label="Jenis Layanan" required>
                            <option value="makanan">Makanan (Warung, Resto &amp; Kafe)</option>
                            <option value="minuman">Minuman (Kopi, Boba &amp; Jus)</option>
                            <option value="pasar">Pasar (Belanja Sayur, Lauk &amp; Swalayan)</option>
                            <option value="paket">Paket (Olshop, Kado &amp; Dokumen)</option>
                            <option value="barang">Barang (Harian &amp; Stok Toko)</option>
                        </x-select>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <x-select id="calc_origin" name="origin_zone_id" label="Kecamatan Penjemputan" required>
                                @foreach ($zones as $z)
                                    <option value="{{ $z->id }}" @selected($loop->first)>{{ $z->name }} ({{ $z->subdistricts }})</option>
                                @endforeach
                            </x-select>

                            <x-select id="calc_dest" name="destination_zone_id" label="Kecamatan Tujuan" required>
                                @foreach ($zones as $z)
                                    <option value="{{ $z->id }}" @selected($loop->index === 1)>{{ $z->name }} ({{ $z->subdistricts }})</option>
                                @endforeach
                            </x-select>
                        </div>

                        <div id="calc_talangan_wrap">
                            <label for="calc_talangan" class="mb-1.5 block text-xs font-semibold tracking-wide text-slate-600 uppercase">
                                Estimasi Harga Belanja / Talangan Kurir (Rp)
                            </label>
                            <input
                                id="calc_talangan"
                                type="number"
                                min="0"
                                step="1000"
                                value="45000"
                                class="ak-input tabular-nums"
                                placeholder="Contoh: 45000"
                            >
                            <p class="mt-1 text-xs font-medium text-slate-500">Biaya jasa titip Rp {{ number_format($settings->jastip_fee_idr, 0, ',', '.') }} aktif bila memakai talangan belanja.</p>
                        </div>

                        <div id="calc_weight_wrap" class="hidden">
                            <label for="calc_weight" class="mb-1.5 block text-xs font-semibold tracking-wide text-slate-600 uppercase">
                                Estimasi Berat Muatan (kg)
                            </label>
                            <input
                                id="calc_weight"
                                type="number"
                                min="0.5"
                                max="100"
                                step="0.5"
                                value="2.0"
                                class="ak-input tabular-nums"
                                placeholder="Contoh: 2.0"
                            >
                            <p class="mt-1 text-xs font-medium text-slate-500">Gratis biaya tambahan hingga {{ $settings->extra_weight_threshold_kg }} kg pertama.</p>
                        </div>

                        <div>
                            <label for="calc_promo" class="mb-1.5 block text-xs font-semibold tracking-wide text-slate-600 uppercase">
                                Kode Promo (Opsional)
                            </label>
                            <div class="flex flex-col sm:flex-row gap-2.5">
                                <input
                                    id="calc_promo"
                                    type="text"
                                    value="{{ $activePromo?->code ?? '' }}"
                                    placeholder="Masukkan kode promo (mis. HEMATKOTA30)"
                                    class="ak-input uppercase flex-1"
                                >
                                <button
                                    type="button"
                                    id="calc_submit_btn"
                                    onclick="calculateQuote()"
                                    class="rounded-xl bg-slate-900 px-6 py-3 text-sm font-bold text-white hover:bg-blue-700 transition cursor-pointer shrink-0"
                                >
                                    Hitung Tarif
                                </button>
                            </div>
                            <p id="calc_promo_feedback" class="mt-1.5 text-xs font-semibold text-emerald-700 hidden"></p>
                            <p id="calc_error_banner" class="mt-2 rounded-xl bg-rose-50 px-3.5 py-2.5 text-xs font-semibold text-rose-700 hidden"></p>
                        </div>
                    </div>

                    <!-- Panel Kanan: Output Cobalt Card -->
                    <div class="lg:col-span-5 rounded-[24px] grad-cobalt p-6 text-white shadow-floating flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between gap-2 pb-4 border-b border-white/15">
                                <div>
                                    <p class="text-xs font-bold uppercase tracking-wider text-blue-200">Rincian Estimasi Ongkir</p>
                                    <p id="out_route_label" class="text-sm font-bold text-white mt-0.5">Klojen &rarr; Lowokwaru</p>
                                </div>
                                <span id="out_distance_pill" class="rounded-full bg-white/15 px-3 py-1 text-xs font-extrabold tabular-nums">
                                    4.5 km &bull; 28 mnt
                                </span>
                            </div>

                            <div class="mt-5 space-y-3 text-sm tabular-nums">
                                <div class="flex items-center justify-between text-blue-100">
                                    <span>Tarif Dasar Zona</span>
                                    <span id="out_base_fare" class="font-bold text-white">Rp 6.000</span>
                                </div>
                                <div class="flex items-center justify-between text-blue-100">
                                    <span>Tarif Jarak</span>
                                    <span id="out_distance_fare" class="font-bold text-white">Rp 11.250</span>
                                </div>
                                <div class="flex items-center justify-between text-blue-100">
                                    <span>Tambahan Berat (&gt;5 kg)</span>
                                    <span id="out_weight_fare" class="font-bold text-white">Rp 0</span>
                                </div>
                                <div class="flex items-center justify-between text-blue-100">
                                    <span>Biaya Jasa Titip</span>
                                    <span id="out_jastip_fare" class="font-bold text-white">Rp 3.000</span>
                                </div>
                                <div class="flex items-center justify-between text-emerald-300">
                                    <span>Diskon Promo</span>
                                    <span id="out_discount" class="font-bold">- Rp 0</span>
                                </div>
                            </div>

                            <div class="mt-5 pt-4 border-t border-white/15">
                                <p class="text-xs font-semibold text-blue-200">Total Estimasi Ongkir</p>
                                <p id="out_delivery_total" class="text-3xl font-extrabold text-white tabular-nums mt-0.5">Rp 20.250</p>
                                <p id="out_grand_total_note" class="text-xs font-medium text-blue-100 mt-1 tabular-nums">
                                    Total Termasuk Talangan: Rp 65.250
                                </p>
                            </div>
                        </div>

                        <a
                            id="out_order_link"
                            href="{{ route('customer.orders.create') }}"
                            class="mt-6 inline-flex w-full items-center justify-center gap-2 rounded-full grad-orange px-6 py-3.5 text-sm font-extrabold text-white shadow-orange-cta hover:opacity-95 transition"
                        >
                            <span>Lanjut Pesan Layanan Ini</span>
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" /></svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Cara Kerja 4 Langkah -->
    <section class="py-12">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-xl mx-auto mb-10">
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900">Cara Kerja AntarKota</h2>
                <p class="mt-2 text-sm font-medium text-slate-600">Proses pesan hingga serah terima aman dalam 4 langkah cepat.</p>
            </div>

            @php
                $steps = [
                    ['num' => '01', 'title' => 'Pilih Layanan', 'desc' => 'Tentukan Makanan, Minuman, Pasar, Paket, atau Barang sesuai keperluan Anda.'],
                    ['num' => '02', 'title' => 'Isi Alamat & Rincian', 'desc' => 'Pilih alamat favorit, daftar belanjaan atau berat kg, serta metode bayar.'],
                    ['num' => '03', 'title' => 'Kurir Jemput & Pantau', 'desc' => 'Mitra kurir terverifikasi menjemput pesanan dengan foto bukti nota/paket live.'],
                    ['num' => '04', 'title' => 'Verifikasi PIN 4-Digit', 'desc' => 'Sebutkan PIN 4-digit saat pesanan tiba di tangan penerima agar transaksi sah selesai.'],
                ];
            @endphp

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach ($steps as $st)
                    <div class="rounded-[22px] bg-white p-6 shadow-card">
                        <div class="mb-4 inline-flex h-11 w-11 items-center justify-center rounded-2xl grad-cobalt text-sm font-extrabold text-white shadow-cta tabular-nums">
                            {{ $st['num'] }}
                        </div>
                        <h3 class="text-base font-extrabold text-slate-900 mb-1.5">{{ $st['title'] }}</h3>
                        <p class="text-xs font-medium text-slate-600 leading-relaxed">{{ $st['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Rekomendasi Merchant & Banner Promo 3D -->
    <section class="py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
                <div class="lg:col-span-8">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900">Rekomendasi Titip Beli Populer</h2>
                        <a href="{{ route('customer.orders.create') }}" class="inline-flex min-h-[36px] items-center text-xs font-bold text-blue-700 hover:underline">Pesan Custom &rarr;</a>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                        @php
                            $merchants = [
                                ['name' => 'Warung Nusantara', 'service' => 'makanan', 'eta' => '20–30 mnt', 'rating' => '4.9', 'img' => 'merchant-warung-nusantara.png'],
                                ['name' => 'Kedai Kopi Kota', 'service' => 'minuman', 'eta' => '15–25 mnt', 'rating' => '4.8', 'img' => 'merchant-kopi-kota.png'],
                                ['name' => 'Pasar Pagi Segar', 'service' => 'pasar', 'eta' => '30–40 mnt', 'rating' => '4.9', 'img' => 'merchant-pasar-pagi.png'],
                            ];
                        @endphp
                        @foreach ($merchants as $m)
                            <div class="rounded-[22px] bg-white overflow-hidden shadow-card flex flex-col justify-between">
                                <div>
                                    <div class="relative aspect-[4/3] overflow-hidden bg-slate-100">
                                        <img src="/images/antarkota/{{ $m['img'] }}" alt="{{ $m['name'] }}" class="h-full w-full object-cover">
                                        <span class="absolute top-3 right-3 rounded-full bg-white/95 px-2.5 py-1 text-xs font-extrabold text-slate-900 shadow-card tabular-nums">
                                            &#9733; {{ $m['rating'] }}
                                        </span>
                                    </div>
                                    <div class="p-4">
                                        <h3 class="text-sm font-extrabold text-slate-900">{{ $m['name'] }}</h3>
                                        <p class="text-xs font-medium text-slate-500 mt-0.5 tabular-nums">Estimasi {{ $m['eta'] }}</p>
                                    </div>
                                </div>
                                <div class="px-4 pb-4">
                                    <a href="{{ route('customer.orders.create', ['service' => $m['service'], 'merchant' => $m['name']]) }}" class="inline-flex w-full items-center justify-center rounded-xl bg-blue-50 px-4 py-2.5 text-xs font-extrabold text-blue-700 hover:bg-blue-700 hover:text-white transition">
                                        Titip Beli Sekarang
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Banner Promo 3D -->
                <div class="lg:col-span-4 rounded-[26px] grad-promo p-6 text-white shadow-floating flex flex-col justify-between">
                    <div>
                        <span class="inline-flex rounded-full bg-white/20 px-3 py-1 text-xs font-bold uppercase tracking-wider">Promo Ongkir Aktif</span>
                        <h3 class="mt-3 text-2xl font-extrabold leading-snug">
                            {{ $activePromo?->title ?? 'Diskon Ongkir 30% Dalam Kota' }}
                        </h3>
                        <p class="mt-2 text-xs font-medium text-blue-100">
                            Berlaku untuk seluruh 5 layanan AntarKota. Gunakan kode promo di kalkulator atau checkout.
                        </p>
                    </div>
                    <div class="my-4 flex justify-center">
                        <img src="/images/antarkota/promo-banner-gift.png" alt="Promo AntarKota" class="h-32 w-auto object-contain">
                    </div>
                    <div class="rounded-2xl bg-white/15 backdrop-blur p-3 flex items-center justify-between gap-2">
                        <div>
                            <p class="text-[10px] uppercase tracking-wider text-blue-100 font-bold">Kode Promo</p>
                            <p id="promo_code_text" class="text-base font-extrabold tracking-wide tabular-nums">{{ $activePromo?->code ?? 'HEMATKOTA30' }}</p>
                        </div>
                        <button
                            type="button"
                            onclick="copyPromoCode()"
                            id="copy_promo_btn"
                            class="rounded-full bg-white px-4 py-2 text-xs font-extrabold text-blue-800 hover:bg-orange-500 hover:text-white transition cursor-pointer"
                        >
                            Salin Kode
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimoni Pengguna (3 Kartu Simetris dari Database) -->
    <section class="py-12">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-xl mx-auto mb-10">
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900">Dipercaya Pelanggan Kota</h2>
                <p class="mt-2 text-sm font-medium text-slate-600">Ulasan nyata dari pengiriman Makanan, Minuman, Pasar, Paket &amp; Barang.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach ($reviews as $idx => $rev)
                    <article class="rounded-[22px] bg-white p-6 shadow-card flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between gap-2 mb-4">
                                <div class="flex items-center gap-1 text-orange-500" aria-label="Rating {{ $rev->rating }} bintang">
                                    @for ($s = 0; $s < $rev->rating; $s++)
                                        <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" /></svg>
                                    @endfor
                                </div>
                                <x-service-badge :service="$rev->order?->service_type ?? 'paket'" />
                            </div>
                            <p class="text-sm font-medium text-slate-700 leading-relaxed">"{{ $rev->comment }}"</p>
                        </div>
                        <div class="mt-5 pt-4 flex items-center gap-3">
                            <img
                                src="{{ $idx === 1 ? '/images/antarkota/avatar-courier-default.png' : '/images/antarkota/avatar-customer-default.png' }}"
                                alt="{{ $rev->customer?->name }}"
                                class="h-10 w-10 rounded-full object-cover bg-slate-100"
                            >
                            <div>
                                <p class="text-sm font-bold text-slate-900">{{ $rev->customer?->name ?? 'Pelanggan Kota' }}</p>
                                <p class="text-xs font-medium text-slate-500">Resi {{ $rev->order?->resi_number }}</p>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Banner Mitra Kurir -->
    <section class="py-6">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="rounded-[28px] grad-cobalt p-8 sm:p-10 text-white shadow-floating flex flex-col lg:flex-row items-center justify-between gap-8">
                <div class="max-w-xl space-y-3">
                    <span class="inline-flex rounded-full bg-emerald-500/20 px-3.5 py-1 text-xs font-bold text-emerald-300">Kemitraan Kurir Lokal</span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold">Gabung Jadi Mitra Kurir AntarKota</h2>
                    <p class="text-sm font-medium text-blue-100 leading-relaxed">
                        Atur jam narik fleksibel, pilih order terdekat dari Bursa Kota, pantau pendapatan bersih &amp; mutasi dompet transparan setiap hari.
                    </p>
                    <div class="pt-2">
                        <a href="{{ route('courier.register.form') }}" class="inline-flex items-center gap-2 rounded-full grad-orange px-6 py-3.5 text-sm font-extrabold text-white shadow-orange-cta hover:opacity-95 transition">
                            Daftar Mitra Kurir Sekarang
                        </a>
                    </div>
                </div>
                <img src="/images/antarkota/promo-free-delivery.png" alt="Mitra Kurir AntarKota" class="h-44 w-auto object-contain shrink-0">
            </div>
        </div>
    </section>

    <script>
        function formatIdr(amount) {
            return 'Rp ' + Number(amount || 0).toLocaleString('id-ID');
        }

        function toggleServiceCalcFields() {
            const svc = document.getElementById('calc_service').value;
            const isTalangan = ['makanan', 'minuman', 'pasar'].includes(svc);
            document.getElementById('calc_talangan_wrap').classList.toggle('hidden', !isTalangan);
            document.getElementById('calc_weight_wrap').classList.toggle('hidden', isTalangan);
        }

        function selectCalculatorService(svc) {
            const sel = document.getElementById('calc_service');
            sel.value = svc;
            toggleServiceCalcFields();
            calculateQuote();
            document.getElementById('cek-ongkir').scrollIntoView({ behavior: 'smooth' });
        }

        function copyPromoCode() {
            const code = document.getElementById('promo_code_text').innerText.trim();
            navigator.clipboard?.writeText(code);
            document.getElementById('calc_promo').value = code;
            const btn = document.getElementById('copy_promo_btn');
            btn.innerText = 'Tersalin!';
            setTimeout(() => { btn.innerText = 'Salin Kode'; }, 1800);
            calculateQuote();
        }

        async function calculateQuote() {
            const service = document.getElementById('calc_service').value;
            const origin = document.getElementById('calc_origin').value;
            const dest = document.getElementById('calc_dest').value;
            const weight = parseFloat(document.getElementById('calc_weight').value || '1');
            const talangan = parseInt(document.getElementById('calc_talangan').value || '0', 10);
            const promo = document.getElementById('calc_promo').value.trim();

            const errorBanner = document.getElementById('calc_error_banner');
            const promoFeedback = document.getElementById('calc_promo_feedback');
            errorBanner.classList.add('hidden');
            promoFeedback.classList.add('hidden');

            try {
                const res = await fetch('/api/v1/orders/quote', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({
                        service_type: service,
                        origin_zone_id: parseInt(origin, 10),
                        destination_zone_id: parseInt(dest, 10),
                        estimated_weight_kg: weight,
                        estimated_item_cost_idr: ['makanan', 'minuman', 'pasar'].includes(service) ? talangan : 0,
                        promo_code: promo || null,
                    }),
                });
                const json = await res.json();
                if (!res.ok || !json.success) {
                    errorBanner.innerText = json.message || 'Gagal menghitung tarif ongkir.';
                    errorBanner.classList.remove('hidden');
                    return;
                }
                const d = json.data;
                document.getElementById('out_route_label').innerText = d.origin_zone_name + ' \u2192 ' + d.destination_zone_name;
                document.getElementById('out_distance_pill').innerText = d.distance_km + ' km \u2022 ' + d.eta_minutes + ' mnt';
                document.getElementById('out_base_fare').innerText = formatIdr(d.base_fare_idr);
                document.getElementById('out_distance_fare').innerText = formatIdr(d.distance_fare_idr);
                document.getElementById('out_weight_fare').innerText = formatIdr(d.weight_surcharge_idr);
                document.getElementById('out_jastip_fare').innerText = formatIdr(d.jastip_fee_idr);
                document.getElementById('out_discount').innerText = '- ' + formatIdr(d.discount_idr);
                document.getElementById('out_delivery_total').innerText = formatIdr(d.delivery_fee_total_idr);
                document.getElementById('out_grand_total_note').innerText = d.estimated_item_cost_idr > 0
                    ? 'Total Termasuk Talangan: ' + formatIdr(d.grand_total_idr)
                    : 'Tanpa modal talangan belanja';
                document.getElementById('out_order_link').href = '/pesan?service=' + encodeURIComponent(service) + '&origin=' + encodeURIComponent(origin) + '&dest=' + encodeURIComponent(dest);

                if (d.promo_message) {
                    promoFeedback.innerText = d.promo_message;
                    promoFeedback.classList.remove('hidden', 'text-emerald-700', 'text-amber-700');
                    promoFeedback.classList.add(d.promo_valid ? 'text-emerald-700' : 'text-amber-700');
                }
            } catch (err) {
                errorBanner.innerText = 'Koneksi ke server kalkulator gagal. Silakan coba lagi.';
                errorBanner.classList.remove('hidden');
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            ['calc_service', 'calc_origin', 'calc_dest'].forEach((id) => {
                document.getElementById(id).addEventListener('change', () => {
                    toggleServiceCalcFields();
                    calculateQuote();
                });
            });
            toggleServiceCalcFields();
            calculateQuote();
        });
    </script>
</x-public-layout>
