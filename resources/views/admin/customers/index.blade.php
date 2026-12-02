<x-admin-layout title="Pelanggan — AntarKota" heading="Manajemen Pelanggan Kota" subheading="Pantau aktivitas pelanggan, alamat tersimpan, & status akun">
    <div class="space-y-6">
        <div class="rounded-[24px] bg-white p-5 shadow-card">
            <form method="GET" action="{{ route('admin.customers.index') }}" class="flex flex-col sm:flex-row gap-3 items-end">
                <div class="flex-1 w-full">
                    <label for="cust_search" class="mb-1.5 block text-xs font-semibold uppercase text-slate-600">Cari Nama / Email / No. HP</label>
                    <input id="cust_search" name="search" type="text" value="{{ $search }}" class="ak-input" placeholder="Raka, Nadia, 0812...">
                </div>
                <button type="submit" class="rounded-xl bg-slate-900 px-6 py-3 text-xs font-extrabold text-white cursor-pointer">Cari Pelanggan</button>
            </form>
        </div>

        <div class="hidden md:block rounded-[24px] bg-white shadow-card overflow-hidden">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs font-extrabold uppercase text-slate-500">
                    <tr>
                        <th class="px-5 py-4">Pelanggan</th>
                        <th class="px-5 py-4">Kontak</th>
                        <th class="px-5 py-4">Alamat Favorit</th>
                        <th class="px-5 py-4">Total Order &amp; Ongkir</th>
                        <th class="px-5 py-4">Status</th>
                        <th class="px-5 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($customers as $c)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-5 py-4 font-extrabold text-slate-900">{{ $c->name }}</td>
                            <td class="px-5 py-4 text-xs text-slate-600 tabular-nums">
                                <p>{{ $c->phone }}</p>
                                <p>{{ $c->email }}</p>
                            </td>
                            <td class="px-5 py-4 text-xs font-bold text-slate-700 tabular-nums">{{ $c->addresses_count }} alamat</td>
                            <td class="px-5 py-4 text-xs tabular-nums">
                                <p class="font-extrabold text-slate-900">{{ $c->customer_orders_count }} order</p>
                                <p class="text-slate-500">Rp {{ number_format((int) ($c->customer_orders_sum_delivery_fee_total_idr ?? 0), 0, ',', '.') }}</p>
                            </td>
                            <td class="px-5 py-4">
                                <span class="rounded-full px-3 py-1 text-xs font-bold {{ $c->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }}">
                                    {{ $c->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-right space-x-2">
                                <a href="{{ route('admin.orders.index', ['search' => $c->name]) }}" class="inline-flex min-h-[36px] items-center rounded-full bg-blue-50 px-4 py-1.5 text-xs font-bold text-blue-700 hover:bg-blue-100 transition">Riwayat Order</a>
                                <form method="POST" action="{{ route('admin.customers.toggle', $c) }}" class="inline">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="inline-flex min-h-[36px] items-center rounded-full bg-slate-100 px-4 py-1.5 text-xs font-bold text-slate-700 hover:bg-slate-200 transition cursor-pointer">
                                        {{ $c->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="md:hidden space-y-3">
            @foreach ($customers as $c)
                <div class="rounded-2xl bg-white p-5 shadow-card space-y-2.5">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-sm font-extrabold text-slate-900">{{ $c->name }}</span>
                        <span class="inline-flex rounded-full px-2.5 py-0.5 text-[11px] font-bold {{ $c->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }}">{{ $c->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                    </div>
                    <p class="text-xs text-slate-600 tabular-nums">{{ $c->phone }} &bull; {{ $c->email }}</p>
                    <p class="text-xs font-bold text-blue-700 tabular-nums">{{ $c->customer_orders_count }} order &bull; {{ $c->addresses_count }} alamat &bull; Rp {{ number_format((int) ($c->customer_orders_sum_delivery_fee_total_idr ?? 0), 0, ',', '.') }}</p>
                    <div class="flex flex-wrap gap-2 pt-2 border-t border-slate-100">
                        <a href="{{ route('admin.orders.index', ['search' => $c->name]) }}" class="inline-flex min-h-[36px] items-center rounded-full bg-blue-50 px-4 py-1.5 text-xs font-bold text-blue-700 hover:bg-blue-100 transition">Riwayat Order</a>
                        <form method="POST" action="{{ route('admin.customers.toggle', $c) }}" class="inline">
                            @csrf @method('PATCH')
                            <button type="submit" class="inline-flex min-h-[36px] items-center rounded-full bg-slate-100 px-4 py-1.5 text-xs font-bold text-slate-700 hover:bg-slate-200 transition cursor-pointer">
                                {{ $c->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>

        <div>{{ $customers->links() }}</div>
    </div>
</x-admin-layout>
