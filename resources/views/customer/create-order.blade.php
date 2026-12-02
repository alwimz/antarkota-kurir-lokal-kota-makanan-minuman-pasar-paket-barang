<x-public-layout title="Pesan Kurir Web — AntarKota">
    @php
        $previousUrl = url()->previous();
        $isSameHost = $previousUrl && parse_url($previousUrl, PHP_URL_HOST) === request()->getHost();
        $backUrl = ($isSameHost && $previousUrl !== url()->current() && !str_contains($previousUrl, '/login') && !str_contains($previousUrl, '/register'))
            ? $previousUrl
            : route('home');
    @endphp

    <section class="py-6 sm:py-10">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
            <div class="mb-6 flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                <div class="order-2 md:order-1 min-w-0">
                    <div class="mb-2 inline-flex items-center gap-2 rounded-full bg-blue-50 px-3 py-1 text-[11px] font-bold text-blue-700">
                        <span class="h-1.5 w-1.5 rounded-full bg-blue-600"></span>
                        <span>Form Pemesanan Kurir Kota</span>
                    </div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-slate-900">Buat Pesanan Kurir Lokal</h1>
                    <p class="mt-1 text-sm font-medium text-slate-600">Pilih layanan, lengkapi rute &amp; item, lalu pantau kurir dengan PIN 4-digit.</p>
                </div>

                <div class="order-1 md:order-2 flex items-center justify-between md:justify-end gap-2.5 shrink-0">
                    <a
                        href="{{ $backUrl }}"
                        class="inline-flex min-h-[42px] items-center justify-center gap-1.5 rounded-full bg-white px-4 py-2 text-xs sm:text-sm font-extrabold text-slate-700 shadow-card hover:bg-slate-50 hover:text-blue-700 transition whitespace-nowrap"
                    >
                        <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
                        </svg>
                        <span>Kembali</span>
                    </a>
                    <a
                        href="{{ route('customer.orders.index') }}"
                        class="inline-flex min-h-[42px] items-center justify-center gap-1.5 rounded-full bg-white px-4 sm:px-5 py-2 text-xs sm:text-sm font-extrabold text-blue-700 shadow-card hover:bg-blue-50 transition whitespace-nowrap"
                    >
                        <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <span>Lihat Pesanan Saya</span>
                    </a>
                </div>
            </div>

            <form method="POST" action="{{ route('customer.orders.store') }}" id="web_order_form" class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                @csrf
                <input type="hidden" name="idempotency_key" value="{{ $idempotencyKey }}">

                <div class="lg:col-span-7 space-y-6">
                    <!-- Step 1: Layanan & Rute -->
                    <div class="rounded-[24px] bg-white p-6 shadow-card space-y-4">
                        <div class="flex items-center gap-2.5">
                            <span class="inline-flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-blue-700 text-xs font-extrabold text-white">1</span>
                            <h2 class="text-base font-extrabold text-slate-900">Layanan &amp; Rute Pengantaran</h2>
                        </div>

                        <x-select id="ord_service" name="service_type" label="Pilih Layanan Resmi" required>
                            @foreach (\App\Models\Order::SERVICES as $code => $label)
                                <option value="{{ $code }}" @selected(old('service_type', $prefillService) === $code)>{{ $label }}</option>
                            @endforeach
                        </x-select>

                        @if ($addresses->isNotEmpty())
                            <div class="rounded-2xl bg-blue-50/70 p-4">
                                <p class="text-xs font-bold text-blue-900 mb-2">Isi Tujuan Cepat dari Alamat Favorit:</p>
                                <div class="flex flex-wrap gap-2">
                                    @foreach ($addresses as $addr)
                                        <button
                                            type="button"
                                            onclick="applyFavoriteDropoff({{ $addr->zone_id }}, @js($addr->full_address), @js($addr->recipient_name), @js($addr->recipient_phone))"
                                            class="inline-flex min-h-[38px] items-center rounded-full bg-white px-4 py-2 text-xs font-bold text-blue-700 shadow-card hover:bg-blue-700 hover:text-white transition cursor-pointer"
                                        >
                                            {{ $addr->label }} ({{ $addr->zone?->name }})
                                        </button>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <x-select id="ord_origin_zone" name="origin_zone_id" label="Zona Penjemputan / Toko" required>
                                @foreach ($zones as $z)
                                    <option value="{{ $z->id }}" @selected((int) old('origin_zone_id', $prefillOrigin) === $z->id)>{{ $z->name }}</option>
                                @endforeach
                            </x-select>

                            <x-select id="ord_dest_zone" name="destination_zone_id" label="Zona Tujuan Penerima" required>
                                @foreach ($zones as $z)
                                    <option value="{{ $z->id }}" @selected((int) old('destination_zone_id', $prefillDest) === $z->id)>{{ $z->name }}</option>
                                @endforeach
                            </x-select>
                        </div>

                        <div>
                            <label for="ord_pickup_address" class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-slate-600">Alamat Lengkap Penjemputan / Warung <span class="text-rose-600">*</span></label>
                            <textarea id="ord_pickup_address" name="pickup_address" rows="2" required class="ak-input" placeholder="Jl. Kawi No. 14, sebelah apotek">{{ old('pickup_address') }}</textarea>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="ord_pickup_name" class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-slate-600">Nama Kontak Penjemputan <span class="text-rose-600">*</span></label>
                                <input id="ord_pickup_name" name="pickup_contact_name" type="text" required value="{{ old('pickup_contact_name', $prefillMerchant ?: auth()->user()->name) }}" class="ak-input">
                            </div>
                            <div>
                                <label for="ord_pickup_phone" class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-slate-600">No. HP Penjemputan <span class="text-rose-600">*</span></label>
                                <input id="ord_pickup_phone" name="pickup_contact_phone" type="text" required value="{{ old('pickup_contact_phone', auth()->user()->phone) }}" class="ak-input tabular-nums">
                            </div>
                        </div>

                        <div>
                            <label for="ord_dropoff_address" class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-slate-600">Alamat Lengkap Tujuan <span class="text-rose-600">*</span></label>
                            <textarea id="ord_dropoff_address" name="dropoff_address" rows="2" required class="ak-input" placeholder="Alamat tujuan lengkap beserta patokan">{{ old('dropoff_address') }}</textarea>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="ord_recipient_name" class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-slate-600">Nama Penerima <span class="text-rose-600">*</span></label>
                                <input id="ord_recipient_name" name="recipient_name" type="text" required value="{{ old('recipient_name', auth()->user()->name) }}" class="ak-input">
                            </div>
                            <div>
                                <label for="ord_recipient_phone" class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-slate-600">No. HP Penerima <span class="text-rose-600">*</span></label>
                                <input id="ord_recipient_phone" name="recipient_phone" type="text" required value="{{ old('recipient_phone', auth()->user()->phone) }}" class="ak-input tabular-nums">
                            </div>
                        </div>
                    </div>

                    <!-- Step 2: Detail Dinamis per Layanan -->
                    <div class="rounded-[24px] bg-white p-6 shadow-card space-y-4">
                        <div class="flex items-center gap-2.5">
                            <span class="inline-flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-blue-700 text-xs font-extrabold text-white">2</span>
                            <h2 class="text-base font-extrabold text-slate-900">Detail Muatan / Daftar Belanjaan</h2>
                        </div>

                        <div id="talangan_section" class="space-y-4">
                            <div>
                                <label for="ord_merchant_name" class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-slate-600">Nama Warung / Kedai / Pasar (Opsional)</label>
                                <input id="ord_merchant_name" name="merchant_name" type="text" value="{{ old('merchant_name', $prefillMerchant) }}" class="ak-input" placeholder="Mis. Warung Bu Sari / Pasar Besar">
                            </div>

                            <div class="space-y-2.5">
                                <div class="flex items-center justify-between">
                                    <span class="text-xs font-semibold uppercase tracking-wide text-slate-600">Daftar Item Belanjaan</span>
                                    <button type="button" onclick="addOrderItemRow()" class="inline-flex min-h-[38px] items-center rounded-full bg-blue-50 px-4 py-2 text-xs font-bold text-blue-700 hover:bg-blue-700 hover:text-white transition cursor-pointer">
                                        + Tambah Item
                                    </button>
                                </div>
                                <div id="items_container" class="space-y-3">
                                    <div class="grid grid-cols-1 sm:grid-cols-12 gap-2.5 rounded-2xl bg-slate-50 p-3 item-row">
                                        <div class="sm:col-span-5">
                                            <label for="item_name_0" class="mb-1 block text-[11px] font-bold text-slate-500">Nama Item</label>
                                            <input id="item_name_0" name="items[0][item_name]" type="text" class="ak-input" placeholder="Ayam Goreng / Es Kopi / Sayur">
                                        </div>
                                        <div class="sm:col-span-2">
                                            <label for="item_qty_0" class="mb-1 block text-[11px] font-bold text-slate-500">Qty</label>
                                            <input id="item_qty_0" name="items[0][qty]" type="number" min="1" value="1" class="ak-input tabular-nums">
                                        </div>
                                        <div class="sm:col-span-5">
                                            <label for="item_notes_0" class="mb-1 block text-[11px] font-bold text-slate-500">Catatan (Pedas/Es/Gula)</label>
                                            <input id="item_notes_0" name="items[0][notes]" type="text" class="ak-input" placeholder="Level pedas / less ice">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div>
                                <label for="ord_item_cost" class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-slate-600">Estimasi Harga Barang / Modal Talangan Kurir (Rp)</label>
                                <input id="ord_item_cost" name="estimated_item_cost_idr" type="number" min="0" step="1000" value="{{ old('estimated_item_cost_idr', 40000) }}" class="ak-input tabular-nums" onchange="refreshWebOrderQuote()">
                            </div>
                        </div>

                        <div id="package_section" class="hidden space-y-4">
                            <div>
                                <label for="ord_package_desc" class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-slate-600">Detail Isi Paket / Barang <span class="text-rose-600">*</span></label>
                                <textarea id="ord_package_desc" name="package_description" rows="2" class="ak-input" placeholder="Contoh: 2 dus pakaian olshop / stok perlengkapan toko">{{ old('package_description') }}</textarea>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 items-center">
                                <div>
                                    <label for="ord_weight" class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-slate-600">Estimasi Berat (kg)</label>
                                    <input id="ord_weight" name="estimated_weight_kg" type="number" min="0.5" max="100" step="0.5" value="{{ old('estimated_weight_kg', 1.5) }}" class="ak-input tabular-nums" onchange="refreshWebOrderQuote()">
                                </div>
                                <label for="ord_fragile" class="inline-flex items-center gap-2.5 rounded-2xl bg-slate-50 px-4 py-3.5 text-xs font-bold text-slate-700 cursor-pointer mt-4">
                                    <input id="ord_fragile" name="is_fragile" type="checkbox" value="1" class="h-4 w-4 rounded text-blue-700">
                                    <span>Barang Mudah Pecah / Fragile</span>
                                </label>
                            </div>
                        </div>

                        <div>
                            <label for="ord_customer_notes" class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-slate-600">Catatan Tambahan untuk Kurir</label>
                            <input id="ord_customer_notes" name="customer_notes" type="text" value="{{ old('customer_notes') }}" class="ak-input" placeholder="Patokan rumah atau instruksi khusus">
                        </div>
                    </div>
                </div>

                <!-- Right Summary & Checkout -->
                <div class="lg:col-span-5 space-y-6 lg:sticky lg:top-24">
                    <div class="rounded-[24px] bg-white p-6 shadow-card space-y-4">
                        <div class="flex items-center gap-2.5">
                            <span class="inline-flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-blue-700 text-xs font-extrabold text-white">3</span>
                            <h2 class="text-base font-extrabold text-slate-900">Metode Pembayaran &amp; Promo</h2>
                        </div>

                        <x-select id="ord_payment_method" name="payment_method" label="Pilih Metode Bayar" required>
                            @foreach (\App\Models\Order::PAYMENT_METHODS as $code => $label)
                                <option value="{{ $code }}" @selected(old('payment_method', 'cod_penerima') === $code)>{{ $label }}</option>
                            @endforeach
                        </x-select>

                        <div>
                            <label for="ord_promo_code" class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-slate-600">Kode Promo Ongkir</label>
                            <div class="flex gap-2">
                                <input id="ord_promo_code" name="promo_code" type="text" value="{{ old('promo_code') }}" class="ak-input uppercase flex-1" placeholder="HEMATKOTA30">
                                <button type="button" onclick="refreshWebOrderQuote()" class="min-h-[44px] rounded-xl bg-slate-900 px-5 py-2.5 text-xs font-bold text-white hover:bg-blue-700 transition cursor-pointer">
                                    Cek
                                </button>
                            </div>
                            <p id="ord_promo_msg" class="mt-1.5 text-xs font-semibold hidden"></p>
                        </div>
                    </div>

                    <div class="rounded-[24px] grad-cobalt p-6 text-white shadow-floating space-y-4 tabular-nums">
                        <div class="flex items-center justify-between border-b border-white/15 pb-3">
                            <span class="text-xs font-bold uppercase tracking-wider text-blue-200">Ringkasan Tagihan</span>
                            <span id="ord_distance_badge" class="rounded-full bg-white/15 px-3 py-1 text-xs font-bold">- km</span>
                        </div>
                        <div class="space-y-2 text-sm">
                            <div class="flex justify-between text-blue-100"><span>Tarif Dasar &amp; Jarak</span><span id="ord_base_dist" class="font-bold text-white">Rp 0</span></div>
                            <div class="flex justify-between text-blue-100"><span>Tambahan Berat / Jasa Titip</span><span id="ord_extra_fee" class="font-bold text-white">Rp 0</span></div>
                            <div class="flex justify-between text-emerald-300"><span>Diskon Promo</span><span id="ord_discount" class="font-bold">- Rp 0</span></div>
                            <div class="flex justify-between text-blue-100"><span>Estimasi Talangan Belanja</span><span id="ord_talangan_out" class="font-bold text-white">Rp 0</span></div>
                        </div>
                        <div class="border-t border-white/15 pt-3">
                            <p class="text-xs font-semibold text-blue-200">Total Pembayaran</p>
                            <p id="ord_grand_total" class="text-3xl font-extrabold text-white">Rp 0</p>
                        </div>

                        <div class="pt-1 flex items-center gap-3">
                            <a
                                href="{{ $backUrl }}"
                                class="inline-flex min-h-[48px] shrink-0 items-center justify-center gap-1.5 rounded-full bg-white/15 px-3.5 sm:px-5 py-3 text-sm font-bold text-white hover:bg-white/25 transition whitespace-nowrap"
                            >
                                <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
                                </svg>
                                <span>Kembali</span>
                            </a>
                            <button type="submit" class="flex-1 inline-flex min-h-[48px] items-center justify-center rounded-full grad-orange px-3.5 sm:px-5 py-3 text-sm font-extrabold text-white shadow-orange-cta hover:opacity-95 transition cursor-pointer whitespace-nowrap">
                                Pesan Kurir Sekarang
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </section>

    <script>
        let itemRowIndex = 1;
        function addOrderItemRow() {
            const container = document.getElementById('items_container');
            const idx = itemRowIndex++;
            const div = document.createElement('div');
            div.className = 'grid grid-cols-1 sm:grid-cols-12 gap-2.5 rounded-2xl bg-slate-50 p-3 item-row';
            div.innerHTML = `
                <div class="sm:col-span-5">
                    <label for="item_name_${idx}" class="mb-1 block text-[11px] font-bold text-slate-500">Nama Item</label>
                    <input id="item_name_${idx}" name="items[${idx}][item_name]" type="text" required class="ak-input" placeholder="Nama item belanja">
                </div>
                <div class="sm:col-span-2">
                    <label for="item_qty_${idx}" class="mb-1 block text-[11px] font-bold text-slate-500">Qty</label>
                    <input id="item_qty_${idx}" name="items[${idx}][qty]" type="number" min="1" value="1" class="ak-input tabular-nums">
                </div>
                <div class="sm:col-span-5">
                    <label for="item_notes_${idx}" class="mb-1 block text-[11px] font-bold text-slate-500">Catatan</label>
                    <input id="item_notes_${idx}" name="items[${idx}][notes]" type="text" class="ak-input" placeholder="Catatan opsional">
                </div>
            `;
            container.appendChild(div);
        }

        function applyFavoriteDropoff(zoneId, address, recipient, phone) {
            document.getElementById('ord_dest_zone').value = zoneId;
            document.getElementById('ord_dropoff_address').value = address;
            document.getElementById('ord_recipient_name').value = recipient;
            document.getElementById('ord_recipient_phone').value = phone;
            refreshWebOrderQuote();
        }

        function syncServiceFormMode() {
            const svc = document.getElementById('ord_service').value;
            const isTalangan = ['makanan', 'minuman', 'pasar'].includes(svc);
            document.getElementById('talangan_section').classList.toggle('hidden', !isTalangan);
            document.getElementById('package_section').classList.toggle('hidden', isTalangan);
            document.querySelectorAll('#items_container input[name*="[item_name]"]').forEach((el) => {
                el.required = isTalangan;
            });
            document.getElementById('ord_package_desc').required = !isTalangan;
        }

        async function refreshWebOrderQuote() {
            const svc = document.getElementById('ord_service').value;
            const origin = parseInt(document.getElementById('ord_origin_zone').value, 10);
            const dest = parseInt(document.getElementById('ord_dest_zone').value, 10);
            const weight = parseFloat(document.getElementById('ord_weight').value || '1');
            const talangan = ['makanan', 'minuman', 'pasar'].includes(svc) ? parseInt(document.getElementById('ord_item_cost').value || '0', 10) : 0;
            const promo = document.getElementById('ord_promo_code').value.trim();

            try {
                const res = await fetch('/api/v1/orders/quote', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                    body: JSON.stringify({
                        service_type: svc,
                        origin_zone_id: origin,
                        destination_zone_id: dest,
                        estimated_weight_kg: weight,
                        estimated_item_cost_idr: talangan,
                        promo_code: promo || null,
                    }),
                });
                const json = await res.json();
                if (!res.ok || !json.success) return;
                const d = json.data;
                document.getElementById('ord_distance_badge').innerText = d.distance_km + ' km \u2022 ' + d.eta_minutes + ' mnt';
                document.getElementById('ord_base_dist').innerText = 'Rp ' + Number(d.base_fare_idr + d.distance_fare_idr).toLocaleString('id-ID');
                document.getElementById('ord_extra_fee').innerText = 'Rp ' + Number(d.weight_surcharge_idr + d.jastip_fee_idr).toLocaleString('id-ID');
                document.getElementById('ord_discount').innerText = '- Rp ' + Number(d.discount_idr).toLocaleString('id-ID');
                document.getElementById('ord_talangan_out').innerText = 'Rp ' + Number(d.estimated_item_cost_idr).toLocaleString('id-ID');
                document.getElementById('ord_grand_total').innerText = 'Rp ' + Number(d.grand_total_idr).toLocaleString('id-ID');

                const pMsg = document.getElementById('ord_promo_msg');
                if (d.promo_message) {
                    pMsg.innerText = d.promo_message;
                    pMsg.className = 'mt-1.5 text-xs font-semibold ' + (d.promo_valid ? 'text-emerald-700' : 'text-amber-700');
                } else {
                    pMsg.classList.add('hidden');
                }
            } catch (e) {
                console.error('Quote fetch error', e);
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            ['ord_service', 'ord_origin_zone', 'ord_dest_zone'].forEach((id) => {
                document.getElementById(id).addEventListener('change', () => {
                    syncServiceFormMode();
                    refreshWebOrderQuote();
                });
            });
            syncServiceFormMode();
            refreshWebOrderQuote();
        });
    </script>
</x-public-layout>
