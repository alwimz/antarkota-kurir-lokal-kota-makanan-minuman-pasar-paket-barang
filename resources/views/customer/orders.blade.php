<x-public-layout title="Pesanan Saya — AntarKota">
    <section class="py-10">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8 space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900">Pesanan Saya</h1>
                    <p class="mt-1 text-sm font-medium text-slate-600">Pantau order aktif, PIN 4-digit serah terima, dan riwayat pengantaran Anda.</p>
                </div>
                <a href="{{ route('customer.orders.create') }}" class="inline-flex items-center justify-center rounded-full bg-blue-700 px-6 py-3 text-sm font-extrabold text-white shadow-cta hover:bg-blue-800 transition">
                    + Buat Order Baru
                </a>
            </div>

            <!-- Summary Strip (Zero >40% Empty Space) -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="rounded-2xl bg-white p-5 shadow-card">
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Sedang Berjalan</p>
                    <p class="mt-1 text-2xl font-extrabold text-blue-700 tabular-nums">{{ $ongoingCount }}</p>
                </div>
                <div class="rounded-2xl bg-white p-5 shadow-card">
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Selesai Terantar</p>
                    <p class="mt-1 text-2xl font-extrabold text-emerald-600 tabular-nums">{{ $completedCount }}</p>
                </div>
                <div class="rounded-2xl grad-cobalt p-5 text-white shadow-card flex items-center justify-between">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-blue-200">Layanan Cepat</p>
                        <p class="mt-1 text-sm font-extrabold">Titip Beli / Kirim Paket</p>
                    </div>
                    <a href="{{ route('customer.orders.create') }}" class="inline-flex min-h-[38px] items-center rounded-full bg-white px-4 py-2 text-xs font-extrabold text-blue-800">Pesan</a>
                </div>
            </div>

            @if ($orders->isEmpty())
                <div class="rounded-[28px] bg-white p-10 text-center shadow-card">
                    <img src="/images/antarkota/empty-orders.png" alt="Belum ada pesanan" class="mx-auto h-40 w-auto mb-4">
                    <h2 class="text-xl font-extrabold text-slate-900">Belum Ada Pesanan</h2>
                    <p class="mt-1.5 text-sm font-medium text-slate-600">Mulai pesan kurir untuk Makanan, Minuman, Pasar, Paket, atau Barang sekarang.</p>
                    <a href="{{ route('customer.orders.create') }}" class="mt-5 inline-flex rounded-full bg-blue-700 px-6 py-3 text-sm font-bold text-white shadow-cta">Buat Pesanan Pertama</a>
                </div>
            @else
                <!-- Desktop Table -->
                <div class="hidden md:block rounded-[24px] bg-white shadow-card overflow-hidden">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-slate-50 text-xs font-extrabold uppercase tracking-wider text-slate-500">
                            <tr>
                                <th class="px-5 py-4">Resi &amp; Layanan</th>
                                <th class="px-5 py-4">Rute Kecamatan</th>
                                <th class="px-5 py-4">Kurir</th>
                                <th class="px-5 py-4">Total &amp; PIN</th>
                                <th class="px-5 py-4">Status</th>
                                <th class="px-5 py-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($orders as $order)
                                <tr class="hover:bg-slate-50/70 transition">
                                    <td class="px-5 py-4">
                                        <p class="font-extrabold text-slate-900 tabular-nums whitespace-nowrap">{{ $order->resi_number }}</p>
                                        <x-service-badge :service="$order->service_type" class="mt-1" />
                                    </td>
                                    <td class="px-5 py-4 text-xs font-semibold text-slate-700">
                                        {{ $order->originZone?->name }} &rarr; {{ $order->destinationZone?->name }}
                                    </td>
                                    <td class="px-5 py-4 text-xs font-semibold text-slate-700">
                                        {{ $order->courier?->name ?? 'Mencari kurir...' }}
                                    </td>
                                    <td class="px-5 py-4 tabular-nums">
                                        <p class="font-extrabold text-slate-900">Rp {{ number_format($order->grand_total_idr, 0, ',', '.') }}</p>
                                        <p class="text-[11px] font-bold text-blue-700">PIN: {{ $order->handover_pin }}</p>
                                    </td>
                                    <td class="px-5 py-4">
                                        <x-status-badge :status="$order->status" />
                                    </td>
                                    <td class="px-5 py-4 text-right">
                                        <a href="{{ route('customer.orders.show', $order->resi_number) }}" class="inline-flex rounded-full bg-blue-50 px-4 py-2 text-xs font-extrabold text-blue-700 hover:bg-blue-700 hover:text-white transition">
                                            Detail &amp; Lacak
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Mobile Card List -->
                <div class="md:hidden space-y-3">
                    @foreach ($orders as $order)
                        <div class="rounded-2xl bg-white p-5 shadow-card space-y-3">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-sm font-extrabold text-slate-900 tabular-nums">{{ $order->resi_number }}</span>
                                <x-status-badge :status="$order->status" />
                            </div>
                            <div class="flex items-center gap-2">
                                <x-service-badge :service="$order->service_type" />
                                <span class="text-xs font-semibold text-slate-600">{{ $order->originZone?->name }} &rarr; {{ $order->destinationZone?->name }}</span>
                            </div>
                            <div class="flex items-center justify-between pt-2 border-t border-slate-100">
                                <div class="tabular-nums">
                                    <p class="text-sm font-extrabold text-slate-900">Rp {{ number_format($order->grand_total_idr, 0, ',', '.') }}</p>
                                    <p class="text-xs font-bold text-blue-700">PIN: {{ $order->handover_pin }}</p>
                                </div>
                                <a href="{{ route('customer.orders.show', $order->resi_number) }}" class="inline-flex min-h-[38px] items-center rounded-full bg-blue-700 px-4 py-2 text-xs font-extrabold text-white">
                                    Lacak &amp; PIN
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div>{{ $orders->links() }}</div>
            @endif
        </div>
    </section>
</x-public-layout>
