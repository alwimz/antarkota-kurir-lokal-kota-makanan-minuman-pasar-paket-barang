<x-admin-layout title="Detail Order {{ $order->resi_number }} — AntarKota" heading="Detail & Dispatch {{ $order->resi_number }}" subheading="Kelola penugasan kurir, rincian muatan, bukti foto, & log chat">
    <div class="space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <a href="{{ route('admin.orders.index') }}" class="inline-flex min-h-[36px] items-center rounded-full bg-white px-4 py-1.5 text-xs font-bold text-blue-700 shadow-card hover:bg-blue-50 transition">&larr; Kembali ke Live Dispatch</a>
            <div class="flex items-center gap-2">
                <x-service-badge :service="$order->service_type" />
                <x-status-badge :status="$order->status" />
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <div class="lg:col-span-7 space-y-6">
                <div class="rounded-[24px] bg-white p-6 shadow-card space-y-4">
                    <h2 class="text-base font-extrabold text-slate-900">Informasi Pelanggan &amp; Rute</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                        <div class="rounded-2xl bg-slate-50 p-4">
                            <p class="font-bold text-blue-700 uppercase mb-1">Jemput ({{ $order->originZone?->name }})</p>
                            <p class="font-bold text-slate-900">{{ $order->pickup_contact_name }} &bull; {{ $order->pickup_contact_phone }}</p>
                            <p class="mt-1 text-slate-600">{{ $order->pickup_address }}</p>
                        </div>
                        <div class="rounded-2xl bg-slate-50 p-4">
                            <p class="font-bold text-orange-600 uppercase mb-1">Tujuan ({{ $order->destinationZone?->name }})</p>
                            <p class="font-bold text-slate-900">{{ $order->recipient_name }} &bull; {{ $order->recipient_phone }}</p>
                            <p class="mt-1 text-slate-600">{{ $order->dropoff_address }}</p>
                        </div>
                    </div>

                    @if ($order->items->isNotEmpty())
                        <div>
                            <h3 class="text-xs font-extrabold uppercase text-slate-500 mb-2">Daftar Item Belanjaan</h3>
                            <div class="space-y-2">
                                @foreach ($order->items as $item)
                                    <div class="flex justify-between rounded-xl bg-slate-50 px-4 py-2.5 text-xs">
                                        <span><strong>{{ $item->qty }}x {{ $item->item_name }}</strong> @if($item->notes) ({{ $item->notes }}) @endif</span>
                                        <span class="font-bold tabular-nums">Rp {{ number_format($item->estimated_price_idr, 0, ',', '.') }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @elseif ($order->package_description)
                        <div class="rounded-2xl bg-slate-50 p-4 text-xs">
                            <p class="font-bold text-slate-800">Detail Muatan ({{ number_format($order->estimated_weight_kg, 1) }} kg {{ $order->is_fragile ? '• Fragile' : '' }})</p>
                            <p class="mt-1 text-slate-600">{{ $order->package_description }}</p>
                        </div>
                    @endif
                </div>

                <!-- Proof Photos & Chat Audit -->
                <div class="rounded-[24px] bg-white p-6 shadow-card space-y-4">
                    <h2 class="text-base font-extrabold text-slate-900">Foto Bukti &amp; Audit Chat In-App</h2>
                    <div class="flex flex-wrap gap-4">
                        @if ($order->pickup_proof_photo)
                            @php $pickupProofUrl = \App\Support\OrderSerializer::publicStorageUrl($order->pickup_proof_photo); @endphp
                            <button type="button" onclick="openOrderProofModal(@js($pickupProofUrl), 'Foto Nota / Paket Diambil')" class="group text-left rounded-2xl bg-slate-50 p-2 transition hover:bg-blue-50/70 cursor-pointer">
                                <img src="{{ $pickupProofUrl }}" alt="Bukti Ambil" class="h-24 w-36 rounded-xl object-cover shadow-card">
                                <span class="mt-1.5 inline-flex min-h-[36px] items-center text-xs font-bold text-blue-700 group-hover:underline">Perbesar Nota/Paket</span>
                            </button>
                        @endif
                        @if ($order->delivery_proof_photo)
                            @php $deliveryProofUrl = \App\Support\OrderSerializer::publicStorageUrl($order->delivery_proof_photo); @endphp
                            <button type="button" onclick="openOrderProofModal(@js($deliveryProofUrl), 'Foto Bukti Serah Terima')" class="group text-left rounded-2xl bg-slate-50 p-2 transition hover:bg-emerald-50/70 cursor-pointer">
                                <img src="{{ $deliveryProofUrl }}" alt="Bukti Serah Terima" class="h-24 w-36 rounded-xl object-cover shadow-card">
                                <span class="mt-1.5 inline-flex min-h-[36px] items-center text-xs font-bold text-emerald-700 group-hover:underline">Perbesar Serah Terima</span>
                            </button>
                        @endif
                        @if (! $order->pickup_proof_photo && ! $order->delivery_proof_photo)
                            <p class="text-xs font-semibold text-slate-500">Belum ada foto bukti diunggah.</p>
                        @endif
                    </div>

                    <div class="border-t border-slate-100 pt-4 space-y-2">
                        <h3 class="text-xs font-extrabold uppercase text-slate-500">Log Chat Pelanggan &amp; Kurir (Read-Only)</h3>
                        @forelse ($order->messages as $msg)
                            <div class="rounded-xl bg-slate-50 px-3.5 py-2 text-xs">
                                <span class="font-extrabold text-slate-900">{{ $msg->sender?->name }}</span>
                                <span class="text-slate-400 mx-1">&bull; {{ $msg->created_at?->format('H:i') }}</span>
                                <p class="text-slate-700 mt-0.5">{{ $msg->message }}</p>
                            </div>
                        @empty
                            <p class="text-xs text-slate-500">Tidak ada riwayat chat.</p>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Right Panel: Dispatch & Billing -->
            <div class="lg:col-span-5 space-y-6">
                <div class="rounded-[24px] bg-white p-6 shadow-card space-y-4">
                    <h2 class="text-base font-extrabold text-slate-900">Panel Aksi Live Dispatch</h2>
                    <p class="text-xs font-semibold text-slate-500">Kurir Saat Ini: <strong class="text-slate-900">{{ $order->courier?->name ?? 'Belum Ditugaskan' }}</strong></p>

                    @if ($order->status === 'menunggu_kurir')
                        <form method="POST" action="{{ route('admin.orders.assign', $order) }}" class="space-y-3">
                            @csrf
                            <x-select id="disp_courier" name="courier_user_id" label="Tugaskan Mitra Kurir Manual" required>
                                @foreach ($eligibleCouriers as $c)
                                    <option value="{{ $c->id }}">
                                        {{ $c->name }} ({{ $c->courierProfile?->homeZone?->name }} • Deposit Rp {{ number_format($c->courierProfile?->deposit_balance_idr ?? 0, 0, ',', '.') }})
                                    </option>
                                @endforeach
                            </x-select>
                            <button type="submit" class="w-full rounded-full bg-blue-700 px-5 py-3 text-xs font-extrabold text-white shadow-cta hover:bg-blue-800 cursor-pointer">
                                Tugaskan Kurir Sekarang
                            </button>
                        </form>
                    @elseif ($order->status === 'menuju_jemput')
                        <form method="POST" action="{{ route('admin.orders.unassign', $order) }}" class="space-y-3">
                            @csrf
                            <label for="unassign_reason" class="mb-1 block text-xs font-semibold uppercase text-slate-600">Alasan Lepas Penugasan</label>
                            <input id="unassign_reason" name="reason" type="text" class="ak-input" placeholder="Kurir terkendala di jalan">
                            <button type="submit" class="w-full rounded-full bg-amber-500 px-5 py-3 text-xs font-extrabold text-white hover:bg-amber-600 cursor-pointer">
                                Batalkan Penugasan Kurir
                            </button>
                        </form>
                    @endif

                    @if (in_array($order->status, ['menunggu_kurir', 'menuju_jemput'], true))
                        <form method="POST" action="{{ route('admin.orders.cancel', $order) }}" class="pt-3 border-t border-slate-100 space-y-3">
                            @csrf
                            <label for="admin_cancel_reason" class="mb-1 block text-xs font-semibold uppercase text-slate-600">Batalkan Order (Alasan Wajib)</label>
                            <input id="admin_cancel_reason" name="reason" type="text" required class="ak-input" placeholder="Permintaan pelanggan / toko tutup">
                            <button type="submit" class="w-full rounded-full bg-rose-600 px-5 py-3 text-xs font-extrabold text-white hover:bg-rose-700 cursor-pointer">
                                Batalkan Order &amp; Pulihkan Kuota Promo
                            </button>
                        </form>
                    @endif
                </div>

                <div class="rounded-[24px] grad-cobalt p-6 text-white shadow-floating space-y-2.5 text-sm tabular-nums">
                    <h2 class="text-base font-extrabold mb-3">Rincian Tagihan &amp; Komisi</h2>
                    <div class="flex justify-between text-blue-100"><span>Metode Bayar</span><span class="font-bold text-white">{{ $order->paymentLabel() }}</span></div>
                    <div class="flex justify-between text-blue-100"><span>Total Ongkir</span><span class="font-bold text-white">Rp {{ number_format($order->delivery_fee_total_idr, 0, ',', '.') }}</span></div>
                    <div class="flex justify-between text-blue-100"><span>Talangan Belanja</span><span class="font-bold text-white">Rp {{ number_format($order->estimated_item_cost_idr, 0, ',', '.') }}</span></div>
                    <div class="flex justify-between text-emerald-300"><span>Komisi Kota</span><span class="font-bold">Rp {{ number_format($order->platform_commission_idr, 0, ',', '.') }}</span></div>
                    <div class="flex justify-between text-blue-100"><span>Bersih Kurir</span><span class="font-bold text-white">Rp {{ number_format($order->courier_net_earning_idr, 0, ',', '.') }}</span></div>
                    <div class="border-t border-white/15 pt-3 flex justify-between items-center">
                        <span class="font-bold">Grand Total</span>
                        <span class="text-xl font-extrabold">Rp {{ number_format($order->grand_total_idr, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- In-Page Order Proof Lightbox Modal -->
    <div id="order_proof_modal" class="hidden fixed inset-0 z-50 bg-slate-900/75 backdrop-blur-sm flex items-center justify-center p-4" onclick="if (event.target === this) closeOrderProofModal()">
        <div class="w-full max-w-2xl rounded-[28px] bg-white p-5 sm:p-6 shadow-floating space-y-4">
            <div class="flex items-center justify-between gap-3">
                <h3 id="order_proof_title" class="text-base font-extrabold text-slate-900 truncate">Pratinjau Foto Bukti</h3>
                <button type="button" onclick="closeOrderProofModal()" class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-slate-100 text-slate-700 hover:bg-slate-200 cursor-pointer" aria-label="Tutup pratinjau foto">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <div class="rounded-2xl bg-slate-100 p-2 flex items-center justify-center">
                <img id="order_proof_img" src="" alt="Foto Bukti Order" class="max-h-[75vh] w-auto rounded-xl object-contain">
            </div>
        </div>
    </div>

    <script>
        function openOrderProofModal(url, title) {
            document.getElementById('order_proof_img').src = url;
            document.getElementById('order_proof_title').innerText = title || 'Pratinjau Foto Bukti';
            document.getElementById('order_proof_modal').classList.remove('hidden');
        }
        function closeOrderProofModal() {
            document.getElementById('order_proof_modal').classList.add('hidden');
            document.getElementById('order_proof_img').src = '';
        }
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                closeOrderProofModal();
            }
        });
    </script>
</x-admin-layout>
