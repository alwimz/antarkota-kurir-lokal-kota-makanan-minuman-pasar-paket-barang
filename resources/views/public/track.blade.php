<x-public-layout title="Cek Resi Publik — AntarKota">
    <section class="py-10">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8 space-y-6">
            <!-- Search Card -->
            <div class="rounded-[28px] bg-white p-6 sm:p-8 shadow-card">
                <span class="inline-flex rounded-full bg-blue-50 px-3 py-1 text-xs font-bold text-blue-700 uppercase tracking-wider mb-2">
                    Pelacakan Publik Tanpa Login
                </span>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900">Lacak Perjalanan Pesanan Anda</h1>
                <p class="mt-1.5 text-sm font-medium text-slate-600">
                    Masukkan nomor resi resmi AntarKota untuk memantau posisi kurir, timeline 4 tahap, dan bukti serah terima.
                </p>

                <form action="{{ route('track.index') }}" method="GET" class="mt-5 flex flex-col sm:flex-row gap-3">
                    <div class="flex-1">
                        <input
                            id="track_resi_input"
                            name="resi"
                            type="text"
                            aria-label="Nomor Resi Pesanan"
                            value="{{ $queryResi }}"
                            placeholder="Contoh: AK-20261202-0001"
                            class="ak-input uppercase font-bold tabular-nums min-h-[46px]"
                        >
                    </div>
                    <button type="submit" class="min-h-[46px] rounded-2xl bg-blue-700 px-7 py-3.5 text-sm font-extrabold text-white shadow-cta hover:bg-blue-800 transition cursor-pointer shrink-0">
                        Lacak Sekarang
                    </button>
                </form>

                <div class="mt-4 flex flex-wrap items-center gap-2 text-xs">
                    <span class="font-semibold text-slate-500">Coba resi demo:</span>
                    @foreach ($demoResis as $demo)
                        <a href="{{ route('track.show', $demo) }}" class="inline-flex min-h-[36px] items-center rounded-full bg-slate-100 px-4 py-1.5 font-bold text-blue-700 hover:bg-blue-700 hover:text-white transition tabular-nums">
                            {{ $demo }}
                        </a>
                    @endforeach
                </div>
            </div>

            @if ($notFound)
                <div class="rounded-[28px] bg-white p-8 text-center shadow-card">
                    <img src="/images/antarkota/empty-orders.png" alt="Resi tidak ditemukan" class="mx-auto h-36 w-auto mb-4">
                    <h2 class="text-xl font-extrabold text-slate-900">Nomor Resi Tidak Ditemukan</h2>
                    <p class="mt-2 text-sm font-medium text-slate-600 max-w-md mx-auto">
                        Resi <strong class="text-rose-600 tabular-nums">{{ $queryResi }}</strong> tidak ditemukan. Pastikan format <code class="rounded bg-slate-100 px-2 py-0.5 font-bold">AK-YYYYMMDD-XXXX</code> benar.
                    </p>
                    <a href="{{ route('track.index') }}" class="mt-5 inline-flex rounded-full bg-blue-700 px-6 py-3 text-sm font-bold text-white shadow-cta">
                        Cari Resi Lain
                    </a>
                </div>
            @elseif ($trackData)
                <!-- Result Card -->
                <div class="rounded-[28px] bg-white overflow-hidden shadow-floating">
                    <!-- Visual SVG City Route Map -->
                    <div class="relative bg-gradient-to-br from-[#EFF6FF] via-[#F8FAFC] to-[#FFF7ED] p-6">
                        <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
                            <div class="flex items-center gap-2.5">
                                <span class="text-lg font-extrabold text-slate-900 tabular-nums">{{ $trackData['resi_number'] }}</span>
                                <x-service-badge :service="$trackData['service_type']" />
                                <x-status-badge :status="$trackData['status']" />
                            </div>
                            <span class="rounded-full bg-orange-100 px-4 py-1.5 text-xs font-extrabold text-orange-700 tabular-nums">
                                {{ $trackData['distance_km'] }} km &bull; Estimasi {{ $trackData['eta_minutes'] }} mnt
                            </span>
                        </div>

                        <div class="rounded-2xl bg-white/80 backdrop-blur p-4 shadow-card">
                            <svg viewBox="0 0 640 160" class="w-full h-36 sm:h-44" role="img" aria-label="Peta rute pengantaran antar kecamatan">
                                <rect x="0" y="0" width="640" height="160" rx="16" fill="#F8FAFC"/>
                                <rect x="24" y="18" width="90" height="44" rx="10" fill="#E2E8F0" opacity="0.5"/>
                                <rect x="145" y="96" width="110" height="44" rx="10" fill="#DCFCE7" opacity="0.8"/>
                                <rect x="370" y="20" width="120" height="46" rx="10" fill="#DBEAFE" opacity="0.7"/>
                                <rect x="515" y="92" width="95" height="46" rx="10" fill="#E2E8F0" opacity="0.5"/>
                                <path d="M 85 110 C 210 25, 420 135, 555 58" fill="none" stroke="#CBD5E1" stroke-width="6" stroke-linecap="round"/>
                                @php
                                    $progressMap = ['menunggu_kurir' => 10, 'menuju_jemput' => 32, 'belanja_diambil' => 58, 'dalam_pengantaran' => 80, 'selesai' => 100];
                                    $pct = $progressMap[$trackData['status']] ?? 10;
                                    $cx = 85 + (470 * ($pct / 100));
                                    $cy = $pct < 50 ? 110 - ($pct * 0.9) : 65 + (($pct - 50) * 0.1);
                                @endphp
                                <path d="M 85 110 C 210 25, 420 135, 555 58" fill="none" stroke="#1D4ED8" stroke-width="4" stroke-dasharray="8 6" stroke-linecap="round"/>
                                <circle cx="85" cy="110" r="10" fill="#1D4ED8"/>
                                <circle cx="85" cy="110" r="4" fill="#FFFFFF"/>
                                <text x="85" y="138" text-anchor="middle" font-size="11" font-weight="700" fill="#0F172A">{{ $trackData['origin_zone']['name'] }}</text>

                                <circle cx="555" cy="58" r="10" fill="#F97316"/>
                                <circle cx="555" cy="58" r="4" fill="#FFFFFF"/>
                                <text x="555" y="86" text-anchor="middle" font-size="11" font-weight="700" fill="#0F172A">{{ $trackData['destination_zone']['name'] }}</text>

                                <circle cx="{{ round($cx) }}" cy="{{ round($cy) }}" r="13" fill="#059669"/>
                                <text x="{{ round($cx) }}" y="{{ round($cy) + 4 }}" text-anchor="middle" font-size="10" font-weight="800" fill="#FFFFFF">AK</text>
                            </svg>
                        </div>
                    </div>

                    <div class="p-6 sm:p-8 space-y-6">
                        <!-- 4-Step Horizontal Progress -->
                        @php
                            $stepDefs = [
                                ['key' => 'menunggu_kurir', 'label' => 'Order Dibuat'],
                                ['key' => 'menuju_jemput', 'label' => 'Menuju Jemput'],
                                ['key' => 'belanja_diambil', 'label' => 'Belanja / Diambil'],
                                ['key' => 'dalam_pengantaran', 'label' => 'Dalam Pengantaran'],
                                ['key' => 'selesai', 'label' => 'Selesai'],
                            ];
                            $orderIdx = array_search($trackData['status'], array_column($stepDefs, 'key'), true);
                            $orderIdx = $orderIdx === false ? -1 : $orderIdx;
                        @endphp

                        <div>
                            <h2 class="text-sm font-extrabold uppercase tracking-wider text-slate-400 mb-4">Timeline Pengantaran</h2>
                            <div class="grid grid-cols-1 sm:grid-cols-5 gap-3">
                                @foreach ($stepDefs as $i => $step)
                                    @php $done = $i <= $orderIdx; @endphp
                                    <div class="rounded-2xl p-3.5 {{ $done ? 'bg-blue-50 text-blue-900' : 'bg-slate-50 text-slate-400' }}">
                                        <div class="flex items-center gap-2 mb-1">
                                            <span class="h-6 w-6 rounded-full flex items-center justify-center text-xs font-extrabold {{ $done ? 'bg-blue-700 text-white' : 'bg-slate-200 text-slate-500' }}">
                                                {{ $i + 1 }}
                                            </span>
                                            <span class="text-xs font-extrabold">{{ $step['label'] }}</span>
                                        </div>
                                        @php
                                            $logMatch = collect($trackData['logs'])->firstWhere('to_status', $step['key']);
                                        @endphp
                                        <p class="text-[11px] font-semibold tabular-nums">
                                            {{ $logMatch['time_label'] ?? 'Menunggu' }}
                                        </p>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Sanitized Courier Card -->
                            <div class="rounded-2xl bg-[#F4F6FA] p-5">
                                <h3 class="text-xs font-extrabold uppercase tracking-wider text-slate-400 mb-3">Mitra Kurir Bertugas</h3>
                                @if ($trackData['courier'])
                                    <div class="flex items-center gap-4">
                                        <img src="/images/antarkota/avatar-courier-default.png" alt="Mitra Kurir" class="h-14 w-14 rounded-full object-cover bg-white">
                                        <div>
                                            <p class="text-base font-extrabold text-slate-900">{{ $trackData['courier']['first_name'] }}</p>
                                            <p class="text-xs font-semibold text-slate-600">
                                                {{ $trackData['courier']['vehicle_type'] }} &bull; <span class="tabular-nums font-bold">{{ $trackData['courier']['masked_plate'] }}</span>
                                            </p>
                                            <p class="text-xs font-bold text-orange-600 mt-0.5 tabular-nums">Rating &#9733; {{ number_format($trackData['courier']['rating_avg'], 2) }}</p>
                                        </div>
                                    </div>
                                @else
                                    <p class="text-sm font-semibold text-slate-600">Sedang mencarikan mitra kurir aktif terdekat di kota Anda.</p>
                                @endif
                            </div>

                            <!-- Proof Photos -->
                            <div class="rounded-2xl bg-[#F4F6FA] p-5">
                                <h3 class="text-xs font-extrabold uppercase tracking-wider text-slate-400 mb-3">Bukti Nota &amp; Serah Terima</h3>
                                <div class="flex flex-wrap gap-3">
                                    @if ($trackData['pickup_proof_photo_url'])
                                        <a href="{{ $trackData['pickup_proof_photo_url'] }}" target="_blank" class="group block">
                                            <img src="{{ $trackData['pickup_proof_photo_url'] }}" alt="Bukti Pengambilan" class="h-20 w-28 rounded-xl object-cover shadow-card">
                                            <span class="mt-1 block text-[11px] font-bold text-blue-700">Foto Ambil/Nota</span>
                                        </a>
                                    @endif
                                    @if ($trackData['delivery_proof_photo_url'])
                                        <a href="{{ $trackData['delivery_proof_photo_url'] }}" target="_blank" class="group block">
                                            <img src="{{ $trackData['delivery_proof_photo_url'] }}" alt="Bukti Serah Terima" class="h-20 w-28 rounded-xl object-cover shadow-card">
                                            <span class="mt-1 block text-[11px] font-bold text-emerald-700">Foto Serah Terima</span>
                                        </a>
                                    @endif
                                    @if (! $trackData['pickup_proof_photo_url'] && ! $trackData['delivery_proof_photo_url'])
                                        <p class="text-xs font-semibold text-slate-500">Foto bukti akan tampil setelah kurir mengambil pesanan/paket.</p>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Audit Log -->
                        <div>
                            <h3 class="text-xs font-extrabold uppercase tracking-wider text-slate-400 mb-3">Riwayat Aktivitas Resi</h3>
                            <div class="space-y-2.5">
                                @foreach ($trackData['logs'] as $log)
                                    <div class="flex items-start justify-between gap-4 rounded-xl bg-slate-50 px-4 py-3 text-xs">
                                        <div>
                                            <span class="font-extrabold text-slate-900">{{ $log['status_label'] }}</span>
                                            <p class="font-medium text-slate-600 mt-0.5">{{ $log['note'] }}</p>
                                        </div>
                                        <span class="font-bold text-slate-500 tabular-nums shrink-0">{{ $log['time_label'] }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <div class="rounded-[28px] bg-white p-10 text-center shadow-card">
                    <img src="/images/antarkota/empty-orders.png" alt="Lacak Resi AntarKota" class="mx-auto h-40 w-auto mb-4">
                    <h2 class="text-xl font-extrabold text-slate-900">Masukkan Resi untuk Melihat Posisi Kurir</h2>
                    <p class="mt-2 text-sm font-medium text-slate-600 max-w-md mx-auto">
                        Privasi tetap terjaga: nomor HP, alamat detail rumah, dan PIN 4-digit hanya terlihat di akun pelanggan.
                    </p>
                </div>
            @endif
        </div>
    </section>
</x-public-layout>
