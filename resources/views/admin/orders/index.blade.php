<x-admin-layout title="Live Dispatch & Order — AntarKota" heading="Live Dispatch & Manajemen Order" subheading="Filter, tugaskan kurir manual, & ekspor laporan CSV aman">
    <div class="space-y-6">
        <!-- Toolbar Filter -->
        <div class="rounded-[24px] bg-white p-5 shadow-card">
            <form method="GET" action="{{ route('admin.orders.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 items-end">
                <div class="sm:col-span-2 lg:col-span-2">
                    <label for="ord_f_search" class="mb-1.5 block text-xs font-semibold uppercase text-slate-600">Cari Resi / Pelanggan / Alamat</label>
                    <input id="ord_f_search" name="search" type="text" value="{{ $filters['search'] ?? '' }}" class="ak-input" placeholder="AK-2026... atau nama">
                </div>

                <x-select id="ord_f_service" name="service_type" label="5 Layanan">
                    <option value="">Semua Layanan</option>
                    @foreach (\App\Models\Order::SERVICES as $code => $label)
                        <option value="{{ $code }}" @selected(($filters['service_type'] ?? '') === $code)>{{ $label }}</option>
                    @endforeach
                </x-select>

                <x-select id="ord_f_status" name="status" label="Status Order">
                    <option value="">Semua Status</option>
                    @foreach (\App\Models\Order::STATUSES as $code => $label)
                        <option value="{{ $code }}" @selected(($filters['status'] ?? '') === $code)>{{ $label }}</option>
                    @endforeach
                </x-select>

                <x-select id="ord_f_payment" name="payment_method" label="Metode Bayar">
                    <option value="">Semua Metode</option>
                    @foreach (\App\Models\Order::PAYMENT_METHODS as $code => $label)
                        <option value="{{ $code }}" @selected(($filters['payment_method'] ?? '') === $code)>{{ $label }}</option>
                    @endforeach
                </x-select>

                <div>
                    <label for="ord_f_date_from" class="mb-1.5 block text-xs font-semibold uppercase text-slate-600">Dari Tanggal</label>
                    <input id="ord_f_date_from" name="date_from" type="date" value="{{ $filters['date_from'] ?? '' }}" class="ak-input">
                </div>

                <div>
                    <label for="ord_f_date_to" class="mb-1.5 block text-xs font-semibold uppercase text-slate-600">Sampai Tanggal</label>
                    <input id="ord_f_date_to" name="date_to" type="date" value="{{ $filters['date_to'] ?? '' }}" class="ak-input">
                </div>

                <x-select id="ord_f_sort" name="sort" label="Urutkan">
                    <option value="newest" @selected(($filters['sort'] ?? 'newest') === 'newest')>Terbaru</option>
                    <option value="oldest" @selected(($filters['sort'] ?? '') === 'oldest')>Terlama</option>
                    <option value="highest_total" @selected(($filters['sort'] ?? '') === 'highest_total')>Total Tertinggi</option>
                </x-select>

                <div class="sm:col-span-2 lg:col-span-4 flex flex-wrap items-center justify-end gap-2 pt-1">
                    <a href="{{ route('admin.orders.index') }}" class="inline-flex min-h-[40px] items-center justify-center rounded-xl bg-slate-100 px-4 py-2 text-xs font-bold text-slate-700 hover:bg-slate-200 transition">
                        Reset
                    </a>
                    <button type="submit" class="inline-flex min-h-[40px] items-center justify-center rounded-xl bg-blue-700 px-5 py-2 text-xs font-extrabold text-white shadow-cta hover:bg-blue-800 cursor-pointer">
                        Filter
                    </button>
                    <a href="{{ route('admin.orders.export', request()->query()) }}" class="inline-flex min-h-[40px] items-center justify-center rounded-xl bg-emerald-600 px-4 py-2 text-xs font-extrabold text-white hover:bg-emerald-700 transition">
                        Export CSV
                    </a>
                </div>
            </form>
        </div>

        <!-- Desktop Table -->
        <div class="hidden md:block rounded-[24px] bg-white shadow-card overflow-hidden">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs font-extrabold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-5 py-4">Resi &amp; Layanan</th>
                        <th class="px-5 py-4">Pelanggan &amp; Rute</th>
                        <th class="px-5 py-4">Bayar &amp; Total</th>
                        <th class="px-5 py-4">Kurir</th>
                        <th class="px-5 py-4">Status</th>
                        <th class="px-5 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($orders as $order)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="px-5 py-4">
                                <p class="font-extrabold text-slate-900 tabular-nums whitespace-nowrap">{{ $order->resi_number }}</p>
                                <x-service-badge :service="$order->service_type" class="mt-1" />
                            </td>
                            <td class="px-5 py-4 text-xs">
                                <p class="font-bold text-slate-900">{{ $order->customer?->name }}</p>
                                <p class="text-slate-500 mt-0.5">{{ $order->originZone?->name }} &rarr; {{ $order->destinationZone?->name }}</p>
                            </td>
                            <td class="px-5 py-4 text-xs tabular-nums">
                                <p class="font-extrabold text-slate-900">Rp {{ number_format($order->grand_total_idr, 0, ',', '.') }}</p>
                                <p class="text-slate-500">{{ $order->paymentLabel() }}</p>
                            </td>
                            <td class="px-5 py-4 text-xs font-semibold whitespace-nowrap">
                                @if ($order->courier)
                                    <span class="text-slate-800">{{ $order->courier->name }}</span>
                                @else
                                    <span class="inline-flex rounded-full bg-amber-100 px-2.5 py-1 text-[11px] font-bold text-amber-800">Belum Ada Kurir</span>
                                @endif
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap">
                                <x-status-badge :status="$order->status" />
                            </td>
                            <td class="px-5 py-4 text-right whitespace-nowrap">
                                <a href="{{ route('admin.orders.show', $order) }}" class="inline-flex min-h-[36px] items-center whitespace-nowrap rounded-full bg-blue-50 px-4 py-2 text-xs font-extrabold text-blue-700 hover:bg-blue-700 hover:text-white transition">
                                    Detail / Dispatch
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-10 text-center text-sm font-semibold text-slate-500">
                                Tidak ada order yang cocok dengan filter saat ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Mobile Card List -->
        <div class="md:hidden space-y-3">
            @forelse ($orders as $order)
                <div class="rounded-2xl bg-white p-5 shadow-card space-y-2.5">
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-extrabold text-slate-900 tabular-nums">{{ $order->resi_number }}</span>
                        <x-status-badge :status="$order->status" />
                    </div>
                    <div class="flex items-center gap-2">
                        <x-service-badge :service="$order->service_type" />
                        <span class="text-xs font-semibold text-slate-600">{{ $order->customer?->name }}</span>
                    </div>
                    <p class="text-xs text-slate-500">{{ $order->originZone?->name }} &rarr; {{ $order->destinationZone?->name }}</p>
                    <div class="flex items-center justify-between pt-2 border-t border-slate-100">
                        <span class="text-sm font-extrabold text-slate-900 tabular-nums">Rp {{ number_format($order->grand_total_idr, 0, ',', '.') }}</span>
                        <a href="{{ route('admin.orders.show', $order) }}" class="inline-flex min-h-[36px] items-center rounded-full bg-blue-700 px-4 py-2 text-xs font-extrabold text-white">Dispatch</a>
                    </div>
                </div>
            @empty
                <div class="rounded-2xl bg-white p-6 text-center text-sm font-semibold text-slate-500 shadow-card">Tidak ada order ditemukan.</div>
            @endforelse
        </div>

        <div>{{ $orders->links() }}</div>
    </div>
</x-admin-layout>
