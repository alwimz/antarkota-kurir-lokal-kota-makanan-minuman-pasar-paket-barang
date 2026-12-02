<x-public-layout title="Detail Pesanan {{ $order->resi_number }} — AntarKota">
    <section class="py-10">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8 space-y-6">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <a href="{{ route('customer.orders.index') }}" class="inline-flex min-h-[36px] items-center rounded-full bg-white px-4 py-1.5 text-xs font-bold text-blue-700 shadow-card hover:bg-blue-50 transition">&larr; Kembali ke Pesanan Saya</a>
                    <h1 class="mt-2 text-2xl font-extrabold text-slate-900 tabular-nums">{{ $order->resi_number }}</h1>
                </div>
                <div class="flex items-center gap-2">
                    <x-service-badge :service="$order->service_type" />
                    <x-status-badge :status="$order->status" />
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                <div class="lg:col-span-7 space-y-6">
                    <!-- PIN 4-Digit Card -->
                    <div class="rounded-[24px] grad-cobalt p-6 text-white shadow-floating flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-wider text-blue-200">PIN Serah Terima 4-Digit</p>
                            <p class="mt-1 text-xs font-medium text-blue-100">Sebutkan PIN ini ke kurir hanya saat pesanan sudah diterima.</p>
                        </div>
                        <div class="flex gap-2 tabular-nums">
                            @foreach (str_split($order->handover_pin) as $digit)
                                <span class="inline-flex h-12 w-11 items-center justify-center rounded-2xl bg-white text-2xl font-extrabold text-blue-900 shadow-card">{{ $digit }}</span>
                            @endforeach
                        </div>
                    </div>

                    <!-- Rute & Muatan -->
                    <div class="rounded-[24px] bg-white p-6 shadow-card space-y-4">
                        <h2 class="text-base font-extrabold text-slate-900">Rincian Pengantaran</h2>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                            <div class="rounded-2xl bg-slate-50 p-4">
                                <p class="font-bold text-blue-700 uppercase mb-1">Penjemputan ({{ $order->originZone?->name }})</p>
                                <p class="font-bold text-slate-900">{{ $order->pickup_contact_name }} &bull; {{ $order->pickup_contact_phone }}</p>
                                <p class="mt-1 font-medium text-slate-600">{{ $order->pickup_address }}</p>
                            </div>
                            <div class="rounded-2xl bg-slate-50 p-4">
                                <p class="font-bold text-orange-600 uppercase mb-1">Tujuan ({{ $order->destinationZone?->name }})</p>
                                <p class="font-bold text-slate-900">{{ $order->recipient_name }} &bull; {{ $order->recipient_phone }}</p>
                                <p class="mt-1 font-medium text-slate-600">{{ $order->dropoff_address }}</p>
                            </div>
                        </div>

                        @if ($order->items->isNotEmpty())
                            <div>
                                <p class="text-xs font-bold uppercase text-slate-500 mb-2">Daftar Item Belanjaan</p>
                                <div class="space-y-2">
                                    @foreach ($order->items as $item)
                                        <div class="flex items-center justify-between rounded-xl bg-slate-50 px-4 py-2.5 text-xs">
                                            <div>
                                                <span class="font-bold text-slate-900">{{ $item->qty }}x {{ $item->item_name }}</span>
                                                @if ($item->notes)
                                                    <span class="text-slate-500 ml-1">({{ $item->notes }})</span>
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @elseif ($order->package_description)
                            <div class="rounded-2xl bg-slate-50 p-4 text-xs">
                                <p class="font-bold text-slate-700">Detail Paket/Barang ({{ number_format($order->estimated_weight_kg, 1) }} kg):</p>
                                <p class="mt-1 text-slate-600">{{ $order->package_description }}</p>
                            </div>
                        @endif
                    </div>

                    <!-- Chat In-App -->
                    <div class="rounded-[24px] bg-white p-6 shadow-card space-y-4">
                        <h2 class="text-base font-extrabold text-slate-900">Chat dengan Mitra Kurir</h2>
                        <div class="space-y-2.5 max-h-64 overflow-y-auto pr-1">
                            @forelse ($order->messages as $msg)
                                @php $isMe = $msg->sender_id === auth()->id(); @endphp
                                <div class="flex {{ $isMe ? 'justify-end' : 'justify-start' }}">
                                    <div class="max-w-[80%] rounded-2xl px-4 py-2.5 text-xs {{ $isMe ? 'bg-blue-700 text-white' : 'bg-slate-100 text-slate-800' }}">
                                        <p class="font-bold text-[10px] opacity-80 mb-0.5">{{ $msg->sender->name }} &bull; {{ $msg->created_at?->format('H:i') }}</p>
                                        <p>{{ $msg->message }}</p>
                                    </div>
                                </div>
                            @empty
                                <p class="text-xs font-medium text-slate-500">Belum ada pesan. Kirim pesan jika ada arahan tambahan untuk kurir.</p>
                            @endforelse
                        </div>

                        <form method="POST" action="{{ route('customer.orders.messages.store', $order) }}" class="flex gap-2">
                            @csrf
                            <input id="chat_message" name="message" type="text" aria-label="Tulis pesan untuk kurir" required class="ak-input flex-1" placeholder="Tulis pesan untuk kurir...">
                            <button type="submit" class="min-h-[42px] rounded-xl bg-blue-700 px-5 py-2.5 text-xs font-extrabold text-white hover:bg-blue-800 cursor-pointer">Kirim</button>
                        </form>
                    </div>
                </div>

                <!-- Right Column: Billing, Cancel, Review -->
                <div class="lg:col-span-5 space-y-6">
                    <div class="rounded-[24px] bg-white p-6 shadow-card space-y-3 text-sm tabular-nums">
                        <h2 class="text-base font-extrabold text-slate-900">Rincian Biaya ({{ $order->paymentLabel() }})</h2>
                        <div class="flex justify-between text-slate-600"><span>Tarif Dasar + Jarak ({{ $order->distance_km }} km)</span><span class="font-bold text-slate-900">Rp {{ number_format($order->base_fare_idr + $order->distance_fare_idr, 0, ',', '.') }}</span></div>
                        @if ($order->weight_surcharge_idr > 0)
                            <div class="flex justify-between text-slate-600"><span>Tambahan Berat</span><span class="font-bold text-slate-900">Rp {{ number_format($order->weight_surcharge_idr, 0, ',', '.') }}</span></div>
                        @endif
                        @if ($order->jastip_fee_idr > 0)
                            <div class="flex justify-between text-slate-600"><span>Biaya Jasa Titip</span><span class="font-bold text-slate-900">Rp {{ number_format($order->jastip_fee_idr, 0, ',', '.') }}</span></div>
                        @endif
                        @if ($order->discount_idr > 0)
                            <div class="flex justify-between text-emerald-700"><span>Diskon Promo</span><span class="font-bold">- Rp {{ number_format($order->discount_idr, 0, ',', '.') }}</span></div>
                        @endif
                        @if ($order->estimated_item_cost_idr > 0)
                            <div class="flex justify-between text-slate-600"><span>Estimasi Talangan Barang</span><span class="font-bold text-slate-900">Rp {{ number_format($order->estimated_item_cost_idr, 0, ',', '.') }}</span></div>
                        @endif
                        <div class="border-t border-slate-100 pt-3 flex justify-between items-center">
                            <span class="font-bold text-slate-900">Total Tagihan</span>
                            <span class="text-xl font-extrabold text-blue-700">Rp {{ number_format($order->grand_total_idr, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    @if ($order->status === 'menunggu_kurir')
                        <div class="rounded-[24px] bg-white p-6 shadow-card">
                            <h3 class="text-sm font-extrabold text-slate-900 mb-2">Batalkan Pesanan</h3>
                            <p class="text-xs font-medium text-slate-500 mb-3">Pesanan masih dapat dibatalkan selama belum diambil kurir.</p>
                            <form method="POST" action="{{ route('customer.orders.cancel', $order) }}" class="space-y-3">
                                @csrf
                                <input id="cancel_reason" name="reason" type="text" aria-label="Alasan pembatalan pesanan" class="ak-input" placeholder="Alasan pembatalan (opsional)">
                                <button type="submit" class="w-full min-h-[44px] rounded-full bg-rose-600 px-5 py-3 text-xs font-extrabold text-white hover:bg-rose-700 transition cursor-pointer">
                                    Batalkan Pesanan
                                </button>
                            </form>
                        </div>
                    @endif

                    @if ($order->status === 'selesai')
                        <div class="rounded-[24px] bg-white p-6 shadow-card">
                            <h3 class="text-sm font-extrabold text-slate-900 mb-2">Rating &amp; Ulasan Layanan</h3>
                            @if ($order->review)
                                <p class="text-xs font-bold text-orange-600 mb-1">Rating: {{ $order->review->rating }} / 5 Bintang</p>
                                <p class="text-xs font-medium text-slate-700">"{{ $order->review->comment }}"</p>
                            @else
                                <form method="POST" action="{{ route('customer.orders.review', $order) }}" class="space-y-3">
                                    @csrf
                                    <x-select id="rev_rating" name="rating" label="Pilih Bintang" required>
                                        <option value="5">5 Bintang - Sangat Memuaskan</option>
                                        <option value="4">4 Bintang - Baik</option>
                                        <option value="3">3 Bintang - Cukup</option>
                                        <option value="2">2 Bintang - Kurang</option>
                                        <option value="1">1 Bintang - Buruk</option>
                                    </x-select>
                                    <div>
                                        <label for="rev_comment" class="mb-1 block text-xs font-semibold uppercase text-slate-600">Ulasan Anda</label>
                                        <textarea id="rev_comment" name="comment" rows="2" class="ak-input" placeholder="Ceritakan pengalaman pengantaran kurir"></textarea>
                                    </div>
                                    <button type="submit" class="w-full rounded-full bg-blue-700 px-5 py-3 text-xs font-extrabold text-white shadow-cta cursor-pointer">Kirim Ulasan</button>
                                </form>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>
</x-public-layout>
