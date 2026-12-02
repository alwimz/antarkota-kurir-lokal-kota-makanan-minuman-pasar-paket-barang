<x-admin-layout title="Kode Promo — AntarKota" heading="Manajemen Kode Promo Ongkir" subheading="Kelola potongan flat/persen, batas kuota kota, & masa berlaku">
    @php $filters = $filters ?? ['search' => $search ?? '']; @endphp
    <div class="space-y-6">
        <div class="rounded-[24px] bg-white p-5 shadow-card space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Filter Promo Kota</p>
                <button type="button" onclick="openPromoModal()" class="inline-flex min-h-[40px] items-center rounded-full bg-blue-700 px-5 py-2.5 text-xs font-extrabold text-white shadow-cta hover:bg-blue-800 cursor-pointer">+ Tambah Promo</button>
            </div>
            <form method="GET" action="{{ route('admin.promos.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3 items-end">
                <div class="lg:col-span-2">
                    <label for="pr_search" class="mb-1.5 block text-xs font-semibold uppercase text-slate-600">Cari Kode / Judul Promo</label>
                    <input id="pr_search" name="search" type="text" value="{{ $filters['search'] ?? '' }}" class="ak-input" placeholder="HEMATKOTA30">
                </div>
                <x-select id="pr_status" name="status" label="Status">
                    <option value="">Semua Status</option>
                    <option value="active" @selected(($filters['status'] ?? '') === 'active')>Aktif</option>
                    <option value="inactive" @selected(($filters['status'] ?? '') === 'inactive')>Nonaktif</option>
                </x-select>
                <div>
                    <label for="pr_date_from" class="mb-1.5 block text-xs font-semibold uppercase text-slate-600">Berlaku Dari</label>
                    <input id="pr_date_from" name="date_from" type="date" value="{{ $filters['date_from'] ?? '' }}" class="ak-input">
                </div>
                <div>
                    <label for="pr_date_to" class="mb-1.5 block text-xs font-semibold uppercase text-slate-600">Berlaku Sampai</label>
                    <input id="pr_date_to" name="date_to" type="date" value="{{ $filters['date_to'] ?? '' }}" class="ak-input">
                </div>
                <div class="flex gap-2">
                    <button type="submit" class="flex-1 inline-flex min-h-[42px] items-center justify-center rounded-xl bg-slate-900 px-4 py-2.5 text-xs font-extrabold text-white hover:bg-slate-800 cursor-pointer">Filter</button>
                    <a href="{{ route('admin.promos.index') }}" class="inline-flex min-h-[42px] items-center justify-center rounded-xl bg-slate-100 px-4 py-2.5 text-xs font-bold text-slate-700 hover:bg-slate-200">Reset</a>
                </div>
            </form>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            @forelse ($promos as $p)
                <div class="rounded-[24px] bg-white p-6 shadow-card flex flex-col justify-between space-y-4">
                    <div>
                        <div class="flex items-center justify-between gap-2">
                            <span class="rounded-full bg-blue-50 px-3.5 py-1 text-xs font-extrabold text-blue-700 tabular-nums">{{ $p->code }}</span>
                            <span class="rounded-full px-3 py-1 text-xs font-bold {{ $p->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-600' }}">
                                {{ $p->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </div>
                        <h3 class="mt-3 text-base font-extrabold text-slate-900">{{ $p->title }}</h3>
                        <p class="mt-1 text-xs font-semibold text-slate-600 tabular-nums">
                            Diskon:
                            @if ($p->discount_type === 'percent')
                                {{ $p->discount_value }}% (Maks Rp {{ number_format($p->max_discount_idr ?? 0, 0, ',', '.') }})
                            @else
                                Rp {{ number_format($p->discount_value, 0, ',', '.') }}
                            @endif
                            &bull; Min. Ongkir Rp {{ number_format($p->min_order_idr, 0, ',', '.') }}
                        </p>
                    </div>

                    <div>
                        @php $pct = $p->max_quota > 0 ? min(100, round(($p->used_count / $p->max_quota) * 100)) : 0; @endphp
                        <div class="flex justify-between text-xs font-bold text-slate-600 tabular-nums mb-1.5">
                            <span>Kuota Terpakai</span>
                            <span>{{ $p->used_count }} / {{ $p->max_quota }}</span>
                        </div>
                        <div class="h-2 rounded-full bg-slate-100 overflow-hidden">
                            <div class="h-full rounded-full bg-blue-700" style="width: {{ $pct }}%"></div>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-2 pt-2 border-t border-slate-100 text-xs">
                        <span class="font-semibold text-slate-500 tabular-nums">Hingga {{ $p->ends_at?->format('d/m/Y') }}</span>
                        <div class="flex items-center gap-2">
                            <button type="button" onclick='openPromoModal(@json($p))' class="inline-flex min-h-[36px] items-center rounded-full bg-blue-50 px-4 py-1.5 font-bold text-blue-700 hover:bg-blue-100 transition cursor-pointer">Edit</button>
                            <form method="POST" action="{{ route('admin.promos.toggle', $p) }}" class="inline">
                                @csrf @method('PATCH')
                                <button type="submit" class="inline-flex min-h-[36px] items-center rounded-full bg-slate-100 px-4 py-1.5 font-bold text-slate-700 hover:bg-slate-200 transition cursor-pointer">{{ $p->is_active ? 'Matikan' : 'Aktifkan' }}</button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="md:col-span-2 rounded-[24px] bg-white p-8 text-center text-sm font-semibold text-slate-500 shadow-card">
                    Tidak ada kode promo yang sesuai filter saat ini.
                </div>
            @endforelse
        </div>

        <div>{{ $promos->links() }}</div>
    </div>

    <!-- Modal Add/Edit Promo -->
    <div id="promo_modal" class="hidden fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="w-full max-w-lg rounded-[28px] bg-white p-6 shadow-floating space-y-4">
            <div class="flex items-center justify-between">
                <h3 id="promo_modal_title" class="text-lg font-extrabold text-slate-900">Tambah Kode Promo</h3>
                <button type="button" onclick="document.getElementById('promo_modal').classList.add('hidden')" class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-slate-100 text-slate-600 cursor-pointer" aria-label="Tutup modal promo">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <form id="promo_form" method="POST" action="{{ route('admin.promos.store') }}" class="space-y-3">
                @csrf
                <input type="hidden" name="_method" id="promo_method" value="POST">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label for="pm_code" class="mb-1 block text-xs font-semibold uppercase text-slate-600">Kode Promo</label>
                        <input id="pm_code" name="code" type="text" required class="ak-input uppercase" placeholder="HEMAT10">
                    </div>
                    <div>
                        <label for="pm_title" class="mb-1 block text-xs font-semibold uppercase text-slate-600">Judul Promo</label>
                        <input id="pm_title" name="title" type="text" required class="ak-input" placeholder="Diskon Ongkir Hemat">
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <x-select id="pm_type" name="discount_type" label="Tipe Diskon" required>
                        <option value="percent">Persen (%)</option>
                        <option value="flat">Potongan Flat (Rp)</option>
                    </x-select>
                    <div>
                        <label for="pm_val" class="mb-1 block text-xs font-semibold uppercase text-slate-600">Nilai Diskon</label>
                        <input id="pm_val" name="discount_value" type="number" min="1" required class="ak-input tabular-nums" value="20">
                    </div>
                    <div>
                        <label for="pm_max_disc" class="mb-1 block text-xs font-semibold uppercase text-slate-600">Maks Diskon (Rp)</label>
                        <input id="pm_max_disc" name="max_discount_idr" type="number" min="1000" class="ak-input tabular-nums" value="8000">
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div>
                        <label for="pm_min_order" class="mb-1 block text-xs font-semibold uppercase text-slate-600">Min Ongkir (Rp)</label>
                        <input id="pm_min_order" name="min_order_idr" type="number" min="0" required class="ak-input tabular-nums" value="10000">
                    </div>
                    <div>
                        <label for="pm_quota" class="mb-1 block text-xs font-semibold uppercase text-slate-600">Kuota Total</label>
                        <input id="pm_quota" name="max_quota" type="number" min="1" required class="ak-input tabular-nums" value="100">
                    </div>
                    <div>
                        <label for="pm_per_user" class="mb-1 block text-xs font-semibold uppercase text-slate-600">Limit / User</label>
                        <input id="pm_per_user" name="per_user_limit" type="number" min="1" required class="ak-input tabular-nums" value="2">
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label for="pm_starts" class="mb-1 block text-xs font-semibold uppercase text-slate-600">Mulai Berlaku</label>
                        <input id="pm_starts" name="starts_at" type="date" required class="ak-input" value="{{ now()->format('Y-m-d') }}">
                    </div>
                    <div>
                        <label for="pm_ends" class="mb-1 block text-xs font-semibold uppercase text-slate-600">Berakhir Pada</label>
                        <input id="pm_ends" name="ends_at" type="date" required class="ak-input" value="{{ now()->addDays(30)->format('Y-m-d') }}">
                    </div>
                </div>
                <button type="submit" class="w-full rounded-full bg-blue-700 px-6 py-3 text-sm font-extrabold text-white shadow-cta cursor-pointer">Simpan Promo</button>
            </form>
        </div>
    </div>

    <script>
        function openPromoModal(promo = null) {
            const modal = document.getElementById('promo_modal');
            const form = document.getElementById('promo_form');
            const method = document.getElementById('promo_method');
            if (promo) {
                document.getElementById('promo_modal_title').innerText = 'Edit Promo ' + promo.code;
                form.action = '/admin/promos/' + promo.id;
                method.value = 'PUT';
                document.getElementById('pm_code').value = promo.code;
                document.getElementById('pm_title').value = promo.title;
                document.getElementById('pm_type').value = promo.discount_type;
                document.getElementById('pm_val').value = promo.discount_value;
                document.getElementById('pm_max_disc').value = promo.max_discount_idr || '';
                document.getElementById('pm_min_order').value = promo.min_order_idr;
                document.getElementById('pm_quota').value = promo.max_quota;
                document.getElementById('pm_per_user').value = promo.per_user_limit;
                document.getElementById('pm_starts').value = (promo.starts_at || '').substring(0, 10);
                document.getElementById('pm_ends').value = (promo.ends_at || '').substring(0, 10);
            } else {
                document.getElementById('promo_modal_title').innerText = 'Tambah Kode Promo';
                form.action = '{{ route('admin.promos.store') }}';
                method.value = 'POST';
                form.reset();
            }
            modal.classList.remove('hidden');
        }
    </script>
</x-admin-layout>
