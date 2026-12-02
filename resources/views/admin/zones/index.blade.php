<x-admin-layout title="Zona Kecamatan & Tarif — AntarKota" heading="Zona Kecamatan & Tarif Ongkir" subheading="Kelola koordinat Haversine, tarif dasar, & tarif per km">
    <div class="space-y-6">
        <div class="rounded-[24px] bg-white p-5 shadow-card flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <form method="GET" action="{{ route('admin.zones.index') }}" class="flex flex-wrap items-end gap-3 flex-1">
                <div class="flex-1 min-w-[200px]">
                    <label for="z_search" class="mb-1.5 block text-xs font-semibold uppercase text-slate-600">Cari Kecamatan / Kode</label>
                    <input id="z_search" name="search" type="text" value="{{ $filters['search'] ?? '' }}" class="ak-input" placeholder="Lowokwaru, Klojen, MLG-...">
                </div>
                <x-select id="z_status" name="status" label="Status">
                    <option value="">Semua</option>
                    <option value="active" @selected(($filters['status'] ?? '') === 'active')>Aktif</option>
                    <option value="inactive" @selected(($filters['status'] ?? '') === 'inactive')>Nonaktif</option>
                </x-select>
                <button type="submit" class="rounded-xl bg-slate-900 px-5 py-3 text-xs font-extrabold text-white cursor-pointer">Filter</button>
            </form>

            <button
                type="button"
                onclick="openZoneModal()"
                class="rounded-full bg-blue-700 px-5 py-3 text-xs font-extrabold text-white shadow-cta hover:bg-blue-800 cursor-pointer shrink-0"
            >
                + Tambah Zona
            </button>
        </div>

        <div class="hidden md:block rounded-[24px] bg-white shadow-card overflow-hidden">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs font-extrabold uppercase text-slate-500">
                    <tr>
                        <th class="px-5 py-4">Kode &amp; Kecamatan</th>
                        <th class="px-5 py-4">Kelurahan Cakupan</th>
                        <th class="px-5 py-4">Koordinat</th>
                        <th class="px-5 py-4">Tarif Dasar / Km</th>
                        <th class="px-5 py-4">Status</th>
                        <th class="px-5 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($zones as $z)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-5 py-4">
                                <span class="text-[11px] font-extrabold text-blue-700 uppercase">{{ $z->code }}</span>
                                <p class="font-bold text-slate-900">{{ $z->name }}</p>
                            </td>
                            <td class="px-5 py-4 text-xs text-slate-600">{{ $z->subdistricts }}</td>
                            <td class="px-5 py-4 text-xs font-semibold text-slate-600 tabular-nums">{{ $z->latitude }}, {{ $z->longitude }}</td>
                            <td class="px-5 py-4 text-xs tabular-nums">
                                <p class="font-bold text-slate-900">Base Rp {{ number_format($z->base_fare_idr, 0, ',', '.') }}</p>
                                <p class="text-slate-500">Rp {{ number_format($z->per_km_fare_idr, 0, ',', '.') }} / km</p>
                            </td>
                            <td class="px-5 py-4">
                                <span class="rounded-full px-3 py-1 text-xs font-bold {{ $z->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-600' }}">
                                    {{ $z->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-right space-x-1.5">
                                <button type="button" onclick='openZoneModal(@json($z))' class="rounded-full bg-blue-50 px-3.5 py-1.5 text-xs font-bold text-blue-700 cursor-pointer">Edit</button>
                                <form method="POST" action="{{ route('admin.zones.toggle', $z) }}" class="inline">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="rounded-full bg-slate-100 px-3.5 py-1.5 text-xs font-bold text-slate-700 cursor-pointer">
                                        {{ $z->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Mobile Cards -->
        <div class="md:hidden space-y-3">
            @foreach ($zones as $z)
                <div class="rounded-2xl bg-white p-5 shadow-card space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-extrabold text-blue-700">{{ $z->code }}</span>
                        <span class="rounded-full px-2.5 py-0.5 text-[11px] font-bold {{ $z->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-600' }}">
                            {{ $z->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </div>
                    <h3 class="text-sm font-extrabold text-slate-900">{{ $z->name }}</h3>
                    <p class="text-xs text-slate-500">{{ $z->subdistricts }}</p>
                    <div class="flex items-center justify-between pt-2 border-t border-slate-100 text-xs tabular-nums">
                        <span class="font-bold text-slate-900">Rp {{ number_format($z->base_fare_idr, 0, ',', '.') }} + Rp {{ number_format($z->per_km_fare_idr, 0, ',', '.') }}/km</span>
                        <button type="button" onclick='openZoneModal(@json($z))' class="inline-flex min-h-[36px] items-center rounded-full bg-blue-700 px-4 py-1.5 font-bold text-white">Edit</button>
                    </div>
                </div>
            @endforeach
        </div>

        <div>{{ $zones->links() }}</div>
    </div>

    <!-- Modal Add/Edit Zone -->
    <div id="zone_modal" class="hidden fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="w-full max-w-lg rounded-[28px] bg-white p-6 shadow-floating space-y-4">
            <div class="flex items-center justify-between">
                <h3 id="zone_modal_title" class="text-lg font-extrabold text-slate-900">Tambah Zona Kecamatan</h3>
                <button type="button" onclick="document.getElementById('zone_modal').classList.add('hidden')" class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-slate-100 text-slate-600 hover:bg-slate-200 cursor-pointer" aria-label="Tutup modal zona">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <form id="zone_form" method="POST" action="{{ route('admin.zones.store') }}" class="space-y-3">
                @csrf
                <input type="hidden" name="_method" id="zone_method" value="POST">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label for="zm_code" class="mb-1 block text-xs font-semibold uppercase text-slate-600">Kode Zona</label>
                        <input id="zm_code" name="code" type="text" required class="ak-input uppercase" placeholder="MLG-KJN">
                    </div>
                    <div>
                        <label for="zm_name" class="mb-1 block text-xs font-semibold uppercase text-slate-600">Nama Kecamatan</label>
                        <input id="zm_name" name="name" type="text" required class="ak-input" placeholder="Kecamatan Klojen">
                    </div>
                </div>
                <div>
                    <label for="zm_subs" class="mb-1 block text-xs font-semibold uppercase text-slate-600">Kelurahan Cakupan</label>
                    <input id="zm_subs" name="subdistricts" type="text" class="ak-input" placeholder="Alun-alun, Oro-oro Dowo">
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label for="zm_lat" class="mb-1 block text-xs font-semibold uppercase text-slate-600">Latitude</label>
                        <input id="zm_lat" name="latitude" type="number" step="0.000001" required class="ak-input tabular-nums" value="-7.977800">
                    </div>
                    <div>
                        <label for="zm_lng" class="mb-1 block text-xs font-semibold uppercase text-slate-600">Longitude</label>
                        <input id="zm_lng" name="longitude" type="number" step="0.000001" required class="ak-input tabular-nums" value="112.630500">
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label for="zm_base" class="mb-1 block text-xs font-semibold uppercase text-slate-600">Tarif Dasar (Rp)</label>
                        <input id="zm_base" name="base_fare_idr" type="number" min="3000" required class="ak-input tabular-nums" value="6000">
                    </div>
                    <div>
                        <label for="zm_km" class="mb-1 block text-xs font-semibold uppercase text-slate-600">Tarif per Km (Rp)</label>
                        <input id="zm_km" name="per_km_fare_idr" type="number" min="1000" required class="ak-input tabular-nums" value="2500">
                    </div>
                </div>
                <button type="submit" class="w-full rounded-full bg-blue-700 px-6 py-3 text-sm font-extrabold text-white shadow-cta cursor-pointer">
                    Simpan Zona
                </button>
            </form>
        </div>
    </div>

    <script>
        function openZoneModal(zone = null) {
            const modal = document.getElementById('zone_modal');
            const form = document.getElementById('zone_form');
            const method = document.getElementById('zone_method');
            if (zone) {
                document.getElementById('zone_modal_title').innerText = 'Edit Zona ' + zone.name;
                form.action = '/admin/zones/' + zone.id;
                method.value = 'PUT';
                document.getElementById('zm_code').value = zone.code;
                document.getElementById('zm_name').value = zone.name;
                document.getElementById('zm_subs').value = zone.subdistricts || '';
                document.getElementById('zm_lat').value = zone.latitude;
                document.getElementById('zm_lng').value = zone.longitude;
                document.getElementById('zm_base').value = zone.base_fare_idr;
                document.getElementById('zm_km').value = zone.per_km_fare_idr;
            } else {
                document.getElementById('zone_modal_title').innerText = 'Tambah Zona Kecamatan';
                form.action = '{{ route('admin.zones.store') }}';
                method.value = 'POST';
                form.reset();
            }
            modal.classList.remove('hidden');
        }
    </script>
</x-admin-layout>
