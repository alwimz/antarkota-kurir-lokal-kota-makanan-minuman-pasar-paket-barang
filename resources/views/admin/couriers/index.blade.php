<x-admin-layout title="Mitra Kurir — AntarKota" heading="Manajemen Mitra Kurir" subheading="Verifikasi pendaftaran kurir baru, pantau deposit, & status narik">
    @php
        $courierStatusMap = [
            'pending_verification' => ['label' => 'Menunggu Verifikasi', 'class' => 'bg-amber-100 text-amber-800'],
            'active' => ['label' => 'Aktif', 'class' => 'bg-emerald-100 text-emerald-800'],
            'suspended' => ['label' => 'Ditangguhkan', 'class' => 'bg-rose-100 text-rose-800'],
            'rejected' => ['label' => 'Ditolak', 'class' => 'bg-rose-100 text-rose-800'],
        ];
    @endphp
    <div class="space-y-6">
        <!-- Status Tabs + Filters -->
        <div class="rounded-[24px] bg-white p-5 shadow-card space-y-4">
            <div class="flex flex-wrap gap-2">
                @php
                    $tabs = [
                        '' => ['label' => 'Semua Mitra', 'count' => $counts['all']],
                        'pending_verification' => ['label' => 'Menunggu Verifikasi', 'count' => $counts['pending']],
                        'active' => ['label' => 'Aktif', 'count' => $counts['active']],
                        'suspended' => ['label' => 'Ditangguhkan', 'count' => $counts['suspended']],
                    ];
                @endphp
                @foreach ($tabs as $val => $t)
                    @php $active = ($filters['status'] ?? '') === $val; @endphp
                    <a href="{{ route('admin.couriers.index', array_filter(['status' => $val])) }}" class="inline-flex min-h-[36px] items-center gap-2 rounded-full px-4 py-2 text-xs font-bold transition {{ $active ? 'bg-blue-700 text-white shadow-cta' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                        <span>{{ $t['label'] }}</span>
                        <span class="rounded-full px-2 py-0.5 text-[10px] tabular-nums {{ $active ? 'bg-white/20 text-white' : 'bg-white text-slate-800' }}">{{ $t['count'] }}</span>
                    </a>
                @endforeach
            </div>

            <form method="GET" action="{{ route('admin.couriers.index') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3 items-end">
                <input type="hidden" name="status" value="{{ $filters['status'] ?? '' }}">
                <div>
                    <label for="cr_search" class="mb-1.5 block text-xs font-semibold uppercase text-slate-600">Cari Nama / HP / Plat</label>
                    <input id="cr_search" name="search" type="text" value="{{ $filters['search'] ?? '' }}" class="ak-input" placeholder="Budi / N 4128">
                </div>
                <x-select id="cr_zone" name="zone_id" label="Zona Utama">
                    <option value="">Semua Zona</option>
                    @foreach ($zones as $z)
                        <option value="{{ $z->id }}" @selected((string) ($filters['zone_id'] ?? '') === (string) $z->id)>{{ $z->name }}</option>
                    @endforeach
                </x-select>
                <x-select id="cr_online" name="online" label="Status Narik">
                    <option value="">Semua</option>
                    <option value="1" @selected(($filters['online'] ?? '') === '1')>Online Siap Narik</option>
                    <option value="0" @selected(($filters['online'] ?? '') === '0')>Offline</option>
                </x-select>
                <div class="flex gap-2">
                    <button type="submit" class="flex-1 inline-flex min-h-[42px] items-center justify-center rounded-xl bg-slate-900 px-5 py-2.5 text-xs font-extrabold text-white cursor-pointer">Terapkan Filter</button>
                    <a href="{{ route('admin.couriers.index') }}" class="inline-flex min-h-[42px] items-center justify-center rounded-xl bg-slate-100 px-4 py-2.5 text-xs font-bold text-slate-700 hover:bg-slate-200">Reset</a>
                </div>
            </form>
        </div>

        <!-- Desktop Table -->
        <div class="hidden md:block rounded-[24px] bg-white shadow-card overflow-hidden">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs font-extrabold uppercase text-slate-500">
                    <tr>
                        <th class="px-5 py-4">Mitra Kurir</th>
                        <th class="px-5 py-4">Kendaraan &amp; Zona</th>
                        <th class="px-5 py-4">Deposit &amp; Kinerja</th>
                        <th class="px-5 py-4">Status</th>
                        <th class="px-5 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($couriers as $c)
                        @php
                            $cs = $courierStatusMap[$c->verification_status] ?? ['label' => ucfirst(str_replace('_', ' ', $c->verification_status)), 'class' => 'bg-slate-100 text-slate-700'];
                        @endphp
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-5 py-4">
                                <p class="font-extrabold text-slate-900">{{ $c->user?->name }}</p>
                                <p class="text-xs font-medium text-slate-500 tabular-nums">{{ $c->user?->phone }} &bull; {{ $c->user?->email }}</p>
                            </td>
                            <td class="px-5 py-4 text-xs">
                                <p class="font-bold text-slate-900">{{ $c->vehicle_type }} ({{ $c->vehicle_plate }})</p>
                                <p class="text-slate-500">{{ $c->homeZone?->name }}</p>
                            </td>
                            <td class="px-5 py-4 text-xs tabular-nums">
                                <p class="font-extrabold text-blue-700">Rp {{ number_format($c->deposit_balance_idr, 0, ',', '.') }}</p>
                                <p class="text-slate-500">{{ $c->completed_orders_count }} order &bull; &#9733; {{ number_format($c->rating_avg, 2) }}</p>
                            </td>
                            <td class="px-5 py-4 space-y-1">
                                <span class="inline-flex rounded-full px-2.5 py-0.5 text-[11px] font-bold {{ $cs['class'] }}">
                                    {{ $cs['label'] }}
                                </span>
                                @if ($c->verification_status === 'active')
                                    <span class="block text-[11px] font-bold {{ $c->is_online ? 'text-emerald-600' : 'text-slate-400' }}">
                                        {{ $c->is_online ? 'Online Siap Narik' : 'Offline' }}
                                    </span>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-right space-x-1.5">
                                @if ($c->verification_status === 'pending_verification')
                                    <form method="POST" action="{{ route('admin.couriers.approve', $c) }}" class="inline">
                                        @csrf
                                        <button type="submit" class="inline-flex min-h-[36px] items-center rounded-full bg-emerald-600 px-4 py-1.5 text-xs font-bold text-white hover:bg-emerald-700 cursor-pointer">Setujui Mitra</button>
                                    </form>
                                    <button type="button" onclick="openCourierReasonModal('reject', {{ $c->id }}, @js($c->user?->name))" class="inline-flex min-h-[36px] items-center rounded-full bg-rose-50 px-4 py-1.5 text-xs font-bold text-rose-700 hover:bg-rose-100 cursor-pointer">Tolak</button>
                                @elseif ($c->verification_status === 'active')
                                    <button type="button" onclick="openCourierReasonModal('suspend', {{ $c->id }}, @js($c->user?->name))" class="inline-flex min-h-[36px] items-center rounded-full bg-rose-50 px-4 py-1.5 text-xs font-bold text-rose-700 hover:bg-rose-100 cursor-pointer">Suspend</button>
                                @else
                                    <form method="POST" action="{{ route('admin.couriers.activate', $c) }}" class="inline">
                                        @csrf
                                        <button type="submit" class="inline-flex min-h-[36px] items-center rounded-full bg-blue-700 px-4 py-1.5 text-xs font-bold text-white hover:bg-blue-800 cursor-pointer">Aktifkan Lagi</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Mobile Cards -->
        <div class="md:hidden space-y-3">
            @foreach ($couriers as $c)
                @php
                    $cs = $courierStatusMap[$c->verification_status] ?? ['label' => ucfirst(str_replace('_', ' ', $c->verification_status)), 'class' => 'bg-slate-100 text-slate-700'];
                @endphp
                <div class="rounded-2xl bg-white p-5 shadow-card space-y-2.5">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-sm font-extrabold text-slate-900">{{ $c->user?->name }}</span>
                        <span class="inline-flex rounded-full px-2.5 py-0.5 text-[11px] font-bold {{ $cs['class'] }}">
                            {{ $cs['label'] }}
                        </span>
                    </div>
                    <p class="text-xs text-slate-600">{{ $c->vehicle_type }} ({{ $c->vehicle_plate }}) &bull; {{ $c->homeZone?->name }}</p>
                    <p class="text-xs font-extrabold text-blue-700 tabular-nums">Deposit: Rp {{ number_format($c->deposit_balance_idr, 0, ',', '.') }}</p>
                    <div class="flex flex-wrap gap-2 pt-2 border-t border-slate-100">
                        @if ($c->verification_status === 'pending_verification')
                            <form method="POST" action="{{ route('admin.couriers.approve', $c) }}">
                                @csrf
                                <button type="submit" class="inline-flex min-h-[36px] items-center rounded-full bg-emerald-600 px-4 py-2 text-xs font-bold text-white cursor-pointer">Setujui</button>
                            </form>
                            <button type="button" onclick="openCourierReasonModal('reject', {{ $c->id }}, @js($c->user?->name))" class="inline-flex min-h-[36px] items-center rounded-full bg-rose-50 px-4 py-2 text-xs font-bold text-rose-700 cursor-pointer">Tolak</button>
                        @elseif ($c->verification_status === 'active')
                            <button type="button" onclick="openCourierReasonModal('suspend', {{ $c->id }}, @js($c->user?->name))" class="inline-flex min-h-[36px] items-center rounded-full bg-rose-50 px-4 py-2 text-xs font-bold text-rose-700 cursor-pointer">Suspend</button>
                        @else
                            <form method="POST" action="{{ route('admin.couriers.activate', $c) }}">
                                @csrf
                                <button type="submit" class="inline-flex min-h-[36px] items-center rounded-full bg-blue-700 px-4 py-2 text-xs font-bold text-white cursor-pointer">Aktifkan</button>
                            </form>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        <div>{{ $couriers->links() }}</div>
    </div>

    <!-- Reject/Suspend Reason Modal -->
    <div id="courier_reason_modal" class="hidden fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="w-full max-w-md rounded-[26px] bg-white p-6 shadow-floating space-y-4">
            <div class="flex items-center justify-between">
                <h3 id="cr_modal_title" class="text-base font-extrabold text-slate-900">Konfirmasi Aksi Kurir</h3>
                <button type="button" onclick="document.getElementById('courier_reason_modal').classList.add('hidden')" class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-slate-100 text-slate-600 cursor-pointer" aria-label="Tutup modal kurir">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <form id="courier_reason_form" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label for="cr_reason_input" class="mb-1.5 block text-xs font-semibold uppercase text-slate-600">Alasan Wajib <span class="text-rose-600">*</span></label>
                    <textarea id="cr_reason_input" name="reason" rows="3" required class="ak-input" placeholder="Tuliskan alasan penolakan atau penangguhan..."></textarea>
                </div>
                <button type="submit" class="w-full rounded-full bg-rose-600 px-5 py-3 text-sm font-extrabold text-white cursor-pointer">Kirim Keputusan</button>
            </form>
        </div>
    </div>

    <script>
        function openCourierReasonModal(action, id, name) {
            const form = document.getElementById('courier_reason_form');
            const title = document.getElementById('cr_modal_title');
            form.action = '/admin/couriers/' + id + '/' + action;
            title.innerText = (action === 'reject' ? 'Tolak Pendaftaran: ' : 'Tangguhkan Kurir: ') + name;
            document.getElementById('courier_reason_modal').classList.remove('hidden');
        }
    </script>
</x-admin-layout>
