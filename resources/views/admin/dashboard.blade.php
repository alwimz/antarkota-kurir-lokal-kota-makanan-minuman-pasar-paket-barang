<x-admin-layout title="Dashboard Admin — AntarKota" heading="Dashboard Operasi Kota" subheading="Pantauan real-time 5 layanan, omzet ongkir, & pengingat dispatch">
    <div class="space-y-6">
        <!-- 6 KPI Cards (3x2 Desktop, 2x3 Tablet, 1-Col Mobile) -->
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5">
            <div class="rounded-[22px] bg-white p-5 shadow-card">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Order Masuk Hari Ini</span>
                    <span class="rounded-full bg-blue-50 p-2 text-blue-700">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10" /></svg>
                    </span>
                </div>
                <p class="mt-2 text-3xl font-extrabold text-slate-900 tabular-nums">{{ $todayTotalOrders }}</p>
                <div class="mt-3 flex flex-wrap gap-1.5 text-[11px] font-bold">
                    <span class="rounded-full bg-orange-50 px-2.5 py-0.5 text-orange-700 tabular-nums">Mkn {{ $serviceCounts['makanan'] ?? 0 }}</span>
                    <span class="rounded-full bg-sky-50 px-2.5 py-0.5 text-sky-700 tabular-nums">Mnm {{ $serviceCounts['minuman'] ?? 0 }}</span>
                    <span class="rounded-full bg-emerald-50 px-2.5 py-0.5 text-emerald-700 tabular-nums">Psr {{ $serviceCounts['pasar'] ?? 0 }}</span>
                    <span class="rounded-full bg-blue-50 px-2.5 py-0.5 text-blue-700 tabular-nums">Pkt {{ $serviceCounts['paket'] ?? 0 }}</span>
                    <span class="rounded-full bg-violet-50 px-2.5 py-0.5 text-violet-700 tabular-nums">Brg {{ $serviceCounts['barang'] ?? 0 }}</span>
                </div>
            </div>

            <div class="rounded-[22px] bg-white p-5 shadow-card">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Sedang Diantar</span>
                    <span class="rounded-full bg-orange-50 p-2 text-orange-600">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg>
                    </span>
                </div>
                <p class="mt-2 text-3xl font-extrabold text-orange-600 tabular-nums">{{ $ongoingCount }}</p>
                <p class="mt-2 text-xs font-semibold text-slate-500">Order aktif di tangan mitra kurir</p>
            </div>

            <div class="rounded-[22px] bg-white p-5 shadow-card">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Selesai Hari Ini</span>
                    <span class="rounded-full bg-emerald-50 p-2 text-emerald-600">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>
                    </span>
                </div>
                <p class="mt-2 text-3xl font-extrabold text-emerald-600 tabular-nums">{{ $completedToday }}</p>
                <p class="mt-2 text-xs font-semibold text-slate-500">Terverifikasi PIN 4-digit penerima</p>
            </div>

            <div class="rounded-[22px] bg-white p-5 shadow-card">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Omzet Ongkir Hari Ini</span>
                    <span class="rounded-full bg-blue-50 p-2 text-blue-700">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8V7m0 10v1" /></svg>
                    </span>
                </div>
                <p class="mt-2 text-2xl font-extrabold text-slate-900 tabular-nums">Rp {{ number_format($omzetToday, 0, ',', '.') }}</p>
                <p class="mt-2 text-xs font-semibold text-slate-500">Total biaya pengantaran hari ini</p>
            </div>

            <div class="rounded-[22px] bg-white p-5 shadow-card">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Komisi Bersih Kota</span>
                    <span class="rounded-full bg-emerald-50 p-2 text-emerald-600">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6m6 0h6m-6 0V9a2 2 0 012-2h2a2 2 0 012 2v10m6 0v-4a2 2 0 00-2-2h-2a2 2 0 00-2 2v4" /></svg>
                    </span>
                </div>
                <p class="mt-2 text-2xl font-extrabold text-emerald-700 tabular-nums">Rp {{ number_format($commissionToday, 0, ',', '.') }}</p>
                <p class="mt-2 text-xs font-semibold text-slate-500">Komisi platform dari order selesai hari ini</p>
            </div>

            <div class="rounded-[22px] grad-cobalt p-5 text-white shadow-floating">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider text-blue-200">COD / Talangan &amp; Kurir</span>
                    <span class="rounded-full bg-emerald-400/20 px-2.5 py-0.5 text-[11px] font-extrabold text-emerald-300 tabular-nums">
                        {{ $onlineCouriers }} Kurir Online
                    </span>
                </div>
                <p class="mt-2 text-2xl font-extrabold tabular-nums">Rp {{ number_format($activeCodTalangan, 0, ',', '.') }}</p>
                <p class="mt-2 text-xs font-medium text-blue-100">Nilai COD &amp; talangan aktif berjalan</p>
            </div>
        </div>

        <!-- Chart + Urgent Alert -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <div class="lg:col-span-8 rounded-[24px] bg-white p-6 shadow-card">
                <div class="flex flex-wrap items-center justify-between gap-2 mb-5">
                    <div>
                        <h2 class="text-base font-extrabold text-slate-900">Tren Order &amp; Omzet 7 Hari Terakhir</h2>
                        <p class="text-xs font-medium text-slate-500">Ringkasan harian transaksi AntarKota</p>
                    </div>
                    <span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-bold text-blue-700">7 Hari Terakhir</span>
                </div>

                @php
                    $maxRev = max(1, collect($chartDays)->max('revenue'));
                @endphp
                <div class="w-full overflow-hidden">
                    <svg viewBox="0 0 640 210" class="w-full h-52" role="img" aria-label="Grafik 7 hari terakhir">
                        @foreach ($chartDays as $idx => $day)
                            @php
                                $barHeight = max(14, (int) round(($day['revenue'] / $maxRev) * 125));
                                $x = 34 + ($idx * 86);
                                $y = 155 - $barHeight;
                            @endphp
                            <rect x="{{ $x }}" y="{{ $y }}" width="44" height="{{ $barHeight }}" rx="10" fill="{{ $idx === 6 ? '#1D4ED8' : '#93C5FD' }}" />
                            <text x="{{ $x + 22 }}" y="{{ $y - 8 }}" text-anchor="middle" font-size="11" font-weight="700" fill="#0F172A">{{ $day['orders'] }} ord</text>
                            <text x="{{ $x + 22 }}" y="182" text-anchor="middle" font-size="11" font-weight="600" fill="#64748B">{{ $day['label'] }}</text>
                        @endforeach
                        <line x1="20" y1="158" x2="620" y2="158" stroke="#E2E8F0" stroke-width="1.5"/>
                    </svg>
                </div>
            </div>

            <div class="lg:col-span-4 rounded-[24px] bg-white p-6 shadow-card flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between gap-2 mb-4">
                        <h2 class="text-base font-extrabold text-slate-900">Pengingat Urgent</h2>
                        <span class="rounded-full bg-amber-100 px-2.5 py-1 text-xs font-extrabold text-amber-800 tabular-nums">{{ $urgentOrders->count() }}</span>
                    </div>
                    <p class="text-xs font-medium text-slate-500 mb-4">Order menunggu kurir &gt; 5 menit yang perlu segera di-dispatch.</p>

                    <div class="space-y-3">
                        @forelse ($urgentOrders as $uo)
                            <div class="rounded-2xl bg-amber-50/80 p-3.5 flex items-center justify-between gap-3">
                                <div class="min-w-0">
                                    <p class="text-xs font-extrabold text-slate-900 tabular-nums">{{ $uo->resi_number }}</p>
                                    <p class="text-[11px] font-semibold text-slate-600 truncate">{{ $uo->originZone?->name }} &rarr; {{ $uo->destinationZone?->name }}</p>
                                    <p class="text-[11px] font-bold text-amber-800 mt-0.5">{{ $uo->created_at?->diffForHumans() }}</p>
                                </div>
                                <a href="{{ route('admin.orders.show', $uo) }}" class="rounded-full bg-orange-500 px-3.5 py-2 text-xs font-extrabold text-white hover:bg-orange-600 transition shrink-0">
                                    Tugaskan
                                </a>
                            </div>
                        @empty
                            <div class="rounded-2xl bg-emerald-50 p-4 text-xs font-semibold text-emerald-800">
                                Semua order sudah ditangani mitra kurir dengan cepat.
                            </div>
                        @endforelse
                    </div>
                </div>

                <a href="{{ route('admin.orders.index') }}" class="mt-5 inline-flex items-center justify-center rounded-full bg-slate-100 px-4 py-2.5 text-xs font-extrabold text-slate-700 hover:bg-blue-700 hover:text-white transition">
                    Buka Papan Live Dispatch &rarr;
                </a>
            </div>
        </div>
    </div>
</x-admin-layout>
