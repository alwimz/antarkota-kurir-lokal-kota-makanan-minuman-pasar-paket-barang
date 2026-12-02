<x-admin-layout title="Keuangan & COD — AntarKota" heading="Keuangan Kota: Top-Up, Withdraw & COD" subheading="Approval saldo atomik & rekonsiliasi setoran tunai kurir">
    @php
        $financeStatusMap = [
            'pending' => ['label' => 'Menunggu', 'class' => 'bg-amber-100 text-amber-800'],
            'approved' => ['label' => 'Disetujui', 'class' => 'bg-emerald-100 text-emerald-800'],
            'rejected' => ['label' => 'Ditolak', 'class' => 'bg-rose-100 text-rose-800'],
            'reconciled' => ['label' => 'Lunas', 'class' => 'bg-emerald-100 text-emerald-800'],
        ];
        $filters = $filters ?? [];
    @endphp

    <div class="space-y-6">
        <div class="rounded-[24px] bg-white p-5 shadow-card space-y-4">
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('admin.finance.index', ['tab' => 'topups']) }}" class="inline-flex min-h-[36px] items-center rounded-full px-5 py-2 text-xs font-extrabold transition {{ $tab === 'topups' ? 'bg-blue-700 text-white shadow-cta' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                    Approval Top-Up
                </a>
                <a href="{{ route('admin.finance.index', ['tab' => 'withdraws']) }}" class="inline-flex min-h-[36px] items-center rounded-full px-5 py-2 text-xs font-extrabold transition {{ $tab === 'withdraws' ? 'bg-blue-700 text-white shadow-cta' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                    Approval Withdraw
                </a>
                <a href="{{ route('admin.finance.index', ['tab' => 'cod']) }}" class="inline-flex min-h-[36px] items-center rounded-full px-5 py-2 text-xs font-extrabold transition {{ $tab === 'cod' ? 'bg-blue-700 text-white shadow-cta' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                    Rekonsiliasi Setoran COD
                </a>
            </div>

            <form method="GET" action="{{ route('admin.finance.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3 items-end">
                <input type="hidden" name="tab" value="{{ $tab }}">
                <div class="lg:col-span-2">
                    <label for="fin_search" class="mb-1.5 block text-xs font-semibold uppercase text-slate-600">Cari Kurir / Bank / Resi</label>
                    <input id="fin_search" name="search" type="text" value="{{ $filters['search'] ?? '' }}" class="ak-input" placeholder="{{ $tab === 'cod' ? 'AK-2026... atau nama kurir' : 'Nama kurir, bank, atau no. rekening' }}">
                </div>

                <x-select id="fin_status" name="status" label="Status">
                    <option value="">Semua Status</option>
                    @if ($tab === 'cod')
                        <option value="pending" @selected(($filters['status'] ?? '') === 'pending')>Menunggu</option>
                        <option value="reconciled" @selected(($filters['status'] ?? '') === 'reconciled')>Lunas</option>
                    @else
                        <option value="pending" @selected(($filters['status'] ?? '') === 'pending')>Menunggu</option>
                        <option value="approved" @selected(($filters['status'] ?? '') === 'approved')>Disetujui</option>
                        <option value="rejected" @selected(($filters['status'] ?? '') === 'rejected')>Ditolak</option>
                    @endif
                </x-select>

                <div>
                    <label for="fin_date_from" class="mb-1.5 block text-xs font-semibold uppercase text-slate-600">Dari Tanggal</label>
                    <input id="fin_date_from" name="date_from" type="date" value="{{ $filters['date_from'] ?? '' }}" class="ak-input">
                </div>

                <div>
                    <label for="fin_date_to" class="mb-1.5 block text-xs font-semibold uppercase text-slate-600">Sampai Tanggal</label>
                    <input id="fin_date_to" name="date_to" type="date" value="{{ $filters['date_to'] ?? '' }}" class="ak-input">
                </div>

                <div class="flex gap-2">
                    <button type="submit" class="flex-1 inline-flex min-h-[42px] items-center justify-center rounded-xl bg-slate-900 px-4 py-2.5 text-xs font-extrabold text-white hover:bg-slate-800 cursor-pointer">
                        Filter
                    </button>
                    <a href="{{ route('admin.finance.index', ['tab' => $tab]) }}" class="inline-flex min-h-[42px] items-center justify-center rounded-xl bg-slate-100 px-4 py-2.5 text-xs font-bold text-slate-700 hover:bg-slate-200">
                        Reset
                    </a>
                </div>
            </form>
        </div>

        @if ($tab === 'topups')
            <div class="rounded-[24px] bg-white shadow-card overflow-hidden">
                <div class="hidden md:block">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-slate-50 text-xs font-extrabold uppercase text-slate-500">
                            <tr>
                                <th class="px-5 py-4">Kurir</th>
                                <th class="px-5 py-4">Nominal &amp; Bank Pengirim</th>
                                <th class="px-5 py-4">Bukti Transfer</th>
                                <th class="px-5 py-4">Status</th>
                                <th class="px-5 py-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($topups as $tu)
                                @php
                                    $proofUrl = \App\Support\OrderSerializer::publicStorageUrl($tu->proof_image_path);
                                    $st = $financeStatusMap[$tu->status] ?? ['label' => ucfirst($tu->status), 'class' => 'bg-slate-100 text-slate-700'];
                                @endphp
                                <tr>
                                    <td class="px-5 py-4">
                                        <p class="font-bold text-slate-900">{{ $tu->courier?->name }}</p>
                                        <p class="text-xs text-slate-500 tabular-nums">{{ $tu->created_at?->format('d/m/Y H:i') }}</p>
                                    </td>
                                    <td class="px-5 py-4 tabular-nums">
                                        <p class="font-extrabold text-blue-700">Rp {{ number_format($tu->amount_idr, 0, ',', '.') }}</p>
                                        <p class="text-xs text-slate-600">{{ $tu->bank_sender }}</p>
                                    </td>
                                    <td class="px-5 py-4">
                                        @if ($proofUrl)
                                            <button type="button" onclick="openProofLightbox(@js($proofUrl), @js('Bukti Transfer Top-Up — ' . ($tu->courier?->name ?? 'Kurir')))" class="inline-flex min-h-[36px] items-center gap-2 rounded-xl p-1 text-left transition hover:bg-slate-100 cursor-pointer">
                                                <img src="{{ $proofUrl }}" alt="Bukti Top-Up" class="h-12 w-16 rounded-xl object-cover shadow-card">
                                                <span class="text-xs font-bold text-blue-700 hover:underline">Perbesar</span>
                                            </button>
                                        @else
                                            <span class="text-xs text-slate-400">Tidak ada foto</span>
                                        @endif
                                    </td>
                                    <td class="px-5 py-4">
                                        <span class="inline-flex rounded-full px-3 py-1 text-xs font-bold {{ $st['class'] }}">
                                            {{ $st['label'] }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-4 text-right space-x-1.5">
                                        @if ($tu->status === 'pending')
                                            <form method="POST" action="{{ route('admin.finance.topups.approve', $tu) }}" class="inline">
                                                @csrf
                                                <button type="submit" class="inline-flex min-h-[36px] items-center rounded-full bg-emerald-600 px-4 py-1.5 text-xs font-bold text-white hover:bg-emerald-700 cursor-pointer">Setujui</button>
                                            </form>
                                            <button type="button" onclick="openFinanceRejectModal('topups', {{ $tu->id }})" class="inline-flex min-h-[36px] items-center rounded-full bg-rose-50 px-4 py-1.5 text-xs font-bold text-rose-700 hover:bg-rose-100 cursor-pointer">Tolak</button>
                                        @else
                                            <span class="text-xs text-slate-400">Diproses</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="px-5 py-8 text-center text-sm text-slate-500">Belum ada pengajuan Top-Up yang sesuai filter.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="md:hidden p-4 space-y-3">
                    @forelse ($topups as $tu)
                        @php
                            $proofUrl = \App\Support\OrderSerializer::publicStorageUrl($tu->proof_image_path);
                            $st = $financeStatusMap[$tu->status] ?? ['label' => ucfirst($tu->status), 'class' => 'bg-slate-100 text-slate-700'];
                        @endphp
                        <div class="rounded-2xl bg-slate-50 p-4 space-y-3">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-sm font-extrabold text-slate-900">{{ $tu->courier?->name }}</span>
                                <span class="inline-flex rounded-full px-2.5 py-0.5 text-[11px] font-bold {{ $st['class'] }}">{{ $st['label'] }}</span>
                            </div>
                            <p class="text-sm font-extrabold text-blue-700 tabular-nums">Rp {{ number_format($tu->amount_idr, 0, ',', '.') }} <span class="text-xs font-semibold text-slate-600">({{ $tu->bank_sender }})</span></p>
                            @if ($proofUrl)
                                <div class="flex items-center gap-3 rounded-xl bg-white p-2.5 shadow-card">
                                    <img src="{{ $proofUrl }}" alt="Bukti Top-Up {{ $tu->courier?->name }}" class="h-12 w-16 rounded-lg object-cover shrink-0">
                                    <button type="button" onclick="openProofLightbox(@js($proofUrl), @js('Bukti Transfer Top-Up — ' . ($tu->courier?->name ?? 'Kurir')))" class="inline-flex min-h-[36px] items-center rounded-full bg-blue-50 px-3.5 py-1.5 text-xs font-bold text-blue-700 hover:bg-blue-100 cursor-pointer">
                                        Lihat Bukti
                                    </button>
                                </div>
                            @endif
                            @if ($tu->status === 'pending')
                                <div class="flex flex-wrap gap-2 pt-1">
                                    <form method="POST" action="{{ route('admin.finance.topups.approve', $tu) }}">
                                        @csrf
                                        <button type="submit" class="inline-flex min-h-[36px] items-center rounded-full bg-emerald-600 px-4 py-2 text-xs font-bold text-white cursor-pointer">Setujui</button>
                                    </form>
                                    <button type="button" onclick="openFinanceRejectModal('topups', {{ $tu->id }})" class="inline-flex min-h-[36px] items-center rounded-full bg-rose-100 px-4 py-2 text-xs font-bold text-rose-700 cursor-pointer">Tolak</button>
                                </div>
                            @endif
                        </div>
                    @empty
                        <div class="rounded-2xl bg-slate-50 p-6 text-center text-sm text-slate-500">Belum ada pengajuan Top-Up yang sesuai filter.</div>
                    @endforelse
                </div>
            </div>
            <div>{{ $topups->links() }}</div>
        @elseif ($tab === 'withdraws')
            <div class="rounded-[24px] bg-white shadow-card overflow-hidden">
                <div class="hidden md:block">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-slate-50 text-xs font-extrabold uppercase text-slate-500">
                            <tr>
                                <th class="px-5 py-4">Kurir</th>
                                <th class="px-5 py-4">Nominal Tarik</th>
                                <th class="px-5 py-4">Rekening Tujuan</th>
                                <th class="px-5 py-4">Status</th>
                                <th class="px-5 py-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($withdraws as $wd)
                                @php
                                    $st = $financeStatusMap[$wd->status] ?? ['label' => ucfirst($wd->status), 'class' => 'bg-slate-100 text-slate-700'];
                                @endphp
                                <tr>
                                    <td class="px-5 py-4">
                                        <p class="font-bold text-slate-900">{{ $wd->courier?->name }}</p>
                                        <p class="text-xs text-slate-500 tabular-nums">{{ $wd->created_at?->format('d/m/Y H:i') }}</p>
                                    </td>
                                    <td class="px-5 py-4 font-extrabold text-orange-600 tabular-nums">Rp {{ number_format($wd->amount_idr, 0, ',', '.') }}</td>
                                    <td class="px-5 py-4 text-xs">
                                        <p class="font-bold text-slate-900">{{ $wd->bank_name }} &bull; <span class="tabular-nums">{{ $wd->account_number }}</span></p>
                                        <p class="text-slate-500">a.n. {{ $wd->account_holder }}</p>
                                    </td>
                                    <td class="px-5 py-4">
                                        <span class="inline-flex rounded-full px-3 py-1 text-xs font-bold {{ $st['class'] }}">
                                            {{ $st['label'] }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-4 text-right space-x-1.5">
                                        @if ($wd->status === 'pending')
                                            <button type="button" onclick="openApproveWithdrawModal({{ $wd->id }})" class="inline-flex min-h-[36px] items-center rounded-full bg-emerald-600 px-4 py-1.5 text-xs font-bold text-white hover:bg-emerald-700 cursor-pointer">Setujui &amp; Transfer</button>
                                            <button type="button" onclick="openFinanceRejectModal('withdraws', {{ $wd->id }})" class="inline-flex min-h-[36px] items-center rounded-full bg-rose-50 px-4 py-1.5 text-xs font-bold text-rose-700 hover:bg-rose-100 cursor-pointer">Tolak &amp; Refund</button>
                                        @else
                                            <span class="text-xs text-slate-500 tabular-nums">{{ $wd->transfer_reference ?: 'Selesai' }}</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="px-5 py-8 text-center text-sm text-slate-500">Belum ada pengajuan Withdraw yang sesuai filter.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="md:hidden p-4 space-y-3">
                    @forelse ($withdraws as $wd)
                        @php
                            $st = $financeStatusMap[$wd->status] ?? ['label' => ucfirst($wd->status), 'class' => 'bg-slate-100 text-slate-700'];
                        @endphp
                        <div class="rounded-2xl bg-slate-50 p-4 space-y-2.5">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-sm font-extrabold text-slate-900">{{ $wd->courier?->name }}</span>
                                <span class="inline-flex rounded-full px-2.5 py-0.5 text-[11px] font-bold {{ $st['class'] }}">{{ $st['label'] }}</span>
                            </div>
                            <p class="text-sm font-extrabold text-orange-600 tabular-nums">Rp {{ number_format($wd->amount_idr, 0, ',', '.') }}</p>
                            <p class="text-xs text-slate-600">{{ $wd->bank_name }} {{ $wd->account_number }} ({{ $wd->account_holder }})</p>
                            @if ($wd->status === 'pending')
                                <div class="flex flex-wrap gap-2 pt-2">
                                    <button type="button" onclick="openApproveWithdrawModal({{ $wd->id }})" class="inline-flex min-h-[36px] items-center rounded-full bg-emerald-600 px-4 py-2 text-xs font-bold text-white cursor-pointer">Setujui</button>
                                    <button type="button" onclick="openFinanceRejectModal('withdraws', {{ $wd->id }})" class="inline-flex min-h-[36px] items-center rounded-full bg-rose-100 px-4 py-2 text-xs font-bold text-rose-700 cursor-pointer">Tolak</button>
                                </div>
                            @endif
                        </div>
                    @empty
                        <div class="rounded-2xl bg-slate-50 p-6 text-center text-sm text-slate-500">Belum ada pengajuan Withdraw yang sesuai filter.</div>
                    @endforelse
                </div>
            </div>
            <div>{{ $withdraws->links() }}</div>
        @else
            <div class="rounded-[24px] bg-white shadow-card overflow-hidden">
                <div class="hidden md:block">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-slate-50 text-xs font-extrabold uppercase text-slate-500">
                            <tr>
                                <th class="px-5 py-4">Resi Order</th>
                                <th class="px-5 py-4">Kurir</th>
                                <th class="px-5 py-4">Tunai / COD Diterima</th>
                                <th class="px-5 py-4">Komisi Kota</th>
                                <th class="px-5 py-4">Status</th>
                                <th class="px-5 py-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($cods as $cod)
                                @php
                                    $st = $financeStatusMap[$cod->status] ?? ['label' => ucfirst($cod->status), 'class' => 'bg-slate-100 text-slate-700'];
                                @endphp
                                <tr>
                                    <td class="px-5 py-4 font-extrabold text-slate-900 tabular-nums">{{ $cod->order?->resi_number }}</td>
                                    <td class="px-5 py-4 font-semibold text-slate-700">{{ $cod->courier?->name }}</td>
                                    <td class="px-5 py-4 font-extrabold text-slate-900 tabular-nums">Rp {{ number_format($cod->cash_collected_idr, 0, ',', '.') }}</td>
                                    <td class="px-5 py-4 font-bold text-emerald-700 tabular-nums">Rp {{ number_format($cod->platform_commission_idr, 0, ',', '.') }}</td>
                                    <td class="px-5 py-4">
                                        <span class="inline-flex rounded-full px-3 py-1 text-xs font-bold {{ $st['class'] }}">
                                            {{ $st['label'] }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-4 text-right">
                                        @if ($cod->status === 'pending')
                                            <form method="POST" action="{{ route('admin.finance.cod.reconcile', $cod) }}">
                                                @csrf
                                                <button type="submit" class="inline-flex min-h-[36px] items-center rounded-full bg-blue-700 px-4 py-1.5 text-xs font-bold text-white hover:bg-blue-800 cursor-pointer">Konfirmasi Lunas</button>
                                            </form>
                                        @else
                                            <span class="text-xs text-slate-400 tabular-nums">{{ $cod->reconciled_at?->format('d/m H:i') }}</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="px-5 py-8 text-center text-sm text-slate-500">Belum ada catatan COD yang sesuai filter.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="md:hidden p-4 space-y-3">
                    @forelse ($cods as $cod)
                        @php
                            $st = $financeStatusMap[$cod->status] ?? ['label' => ucfirst($cod->status), 'class' => 'bg-slate-100 text-slate-700'];
                        @endphp
                        <div class="rounded-2xl bg-slate-50 p-4 space-y-2.5">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-sm font-extrabold tabular-nums">{{ $cod->order?->resi_number }}</span>
                                <span class="inline-flex rounded-full px-2.5 py-0.5 text-[11px] font-bold {{ $st['class'] }}">{{ $st['label'] }}</span>
                            </div>
                            <p class="text-xs text-slate-600">{{ $cod->courier?->name }} &bull; Rp {{ number_format($cod->cash_collected_idr, 0, ',', '.') }}</p>
                            @if ($cod->status === 'pending')
                                <form method="POST" action="{{ route('admin.finance.cod.reconcile', $cod) }}">
                                    @csrf
                                    <button type="submit" class="inline-flex min-h-[36px] items-center rounded-full bg-blue-700 px-4 py-2 text-xs font-bold text-white cursor-pointer">Konfirmasi Lunas</button>
                                </form>
                            @endif
                        </div>
                    @empty
                        <div class="rounded-2xl bg-slate-50 p-6 text-center text-sm text-slate-500">Belum ada catatan COD yang sesuai filter.</div>
                    @endforelse
                </div>
            </div>
            <div>{{ $cods->links() }}</div>
        @endif
    </div>

    <!-- In-Page Proof Lightbox Modal -->
    <div id="proof_lightbox_modal" class="hidden fixed inset-0 z-50 bg-slate-900/75 backdrop-blur-sm flex items-center justify-center p-4" onclick="if (event.target === this) closeProofLightbox()">
        <div class="w-full max-w-2xl rounded-[28px] bg-white p-5 sm:p-6 shadow-floating space-y-4">
            <div class="flex items-center justify-between gap-3">
                <h3 id="proof_lightbox_title" class="text-base font-extrabold text-slate-900 truncate">Pratinjau Bukti Transfer</h3>
                <button type="button" onclick="closeProofLightbox()" class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-slate-100 text-slate-700 hover:bg-slate-200 cursor-pointer" aria-label="Tutup pratinjau bukti">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <div class="rounded-2xl bg-slate-100 p-2 flex items-center justify-center">
                <img id="proof_lightbox_img" src="" alt="Pratinjau Bukti" class="max-h-[72vh] w-auto rounded-xl object-contain">
            </div>
        </div>
    </div>

    <!-- Reject Finance Modal -->
    <div id="fin_reject_modal" class="hidden fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="w-full max-w-md rounded-[26px] bg-white p-6 shadow-floating space-y-4">
            <div class="flex items-center justify-between">
                <h3 class="text-base font-extrabold text-slate-900">Tolak Pengajuan Keuangan</h3>
                <button type="button" onclick="document.getElementById('fin_reject_modal').classList.add('hidden')" class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-slate-100 text-slate-600 cursor-pointer" aria-label="Tutup modal tolak">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <form id="fin_reject_form" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label for="fin_reject_reason" class="mb-1 block text-xs font-semibold uppercase text-slate-600">Alasan Penolakan <span class="text-rose-600">*</span></label>
                    <textarea id="fin_reject_reason" name="reason" rows="3" required class="ak-input" placeholder="Bukti transfer buram / nomor rekening tidak sesuai"></textarea>
                </div>
                <button type="submit" class="w-full rounded-full bg-rose-600 px-5 py-3 text-sm font-extrabold text-white cursor-pointer">Tolak Pengajuan</button>
            </form>
        </div>
    </div>

    <!-- Approve Withdraw Modal -->
    <div id="wd_approve_modal" class="hidden fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="w-full max-w-md rounded-[26px] bg-white p-6 shadow-floating space-y-4">
            <div class="flex items-center justify-between">
                <h3 class="text-base font-extrabold text-slate-900">Konfirmasi Transfer Withdraw</h3>
                <button type="button" onclick="document.getElementById('wd_approve_modal').classList.add('hidden')" class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-slate-100 text-slate-600 cursor-pointer" aria-label="Tutup modal withdraw">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <form id="wd_approve_form" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label for="wd_ref_input" class="mb-1 block text-xs font-semibold uppercase text-slate-600">Nomor Referensi Transfer Bank <span class="text-rose-600">*</span></label>
                    <input id="wd_ref_input" name="transfer_reference" type="text" required class="ak-input" placeholder="TRF-BCA-20261202-001">
                </div>
                <button type="submit" class="w-full rounded-full bg-emerald-600 px-5 py-3 text-sm font-extrabold text-white cursor-pointer">Tandai Sudah Transfer</button>
            </form>
        </div>
    </div>

    <script>
        function openProofLightbox(url, title) {
            document.getElementById('proof_lightbox_img').src = url;
            document.getElementById('proof_lightbox_title').innerText = title || 'Pratinjau Bukti Transfer';
            document.getElementById('proof_lightbox_modal').classList.remove('hidden');
        }
        function closeProofLightbox() {
            document.getElementById('proof_lightbox_modal').classList.add('hidden');
            document.getElementById('proof_lightbox_img').src = '';
        }
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                closeProofLightbox();
            }
        });
        function openFinanceRejectModal(type, id) {
            document.getElementById('fin_reject_form').action = '/admin/finance/' + type + '/' + id + '/reject';
            document.getElementById('fin_reject_modal').classList.remove('hidden');
        }
        function openApproveWithdrawModal(id) {
            document.getElementById('wd_approve_form').action = '/admin/finance/withdraws/' + id + '/approve';
            document.getElementById('wd_approve_modal').classList.remove('hidden');
        }
    </script>
</x-admin-layout>
