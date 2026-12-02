<x-admin-layout title="Pengaturan Kota — AntarKota" heading="Pengaturan Operasional Kota" subheading="Atur persentase komisi platform, biaya jasa titip, & batas deposit kurir">
    <form method="POST" action="{{ route('admin.settings.update') }}" class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        @csrf
        @method('PUT')

        <div class="lg:col-span-6 rounded-[24px] bg-white p-6 shadow-card space-y-4">
            <h2 class="text-base font-extrabold text-slate-900">Komisi &amp; Biaya Jasa Titip</h2>
            <div>
                <label for="st_city_name" class="mb-1.5 block text-xs font-semibold uppercase text-slate-600">Nama Kota Operasional</label>
                <input id="st_city_name" name="city_name" type="text" required value="{{ old('city_name', $setting->city_name) }}" class="ak-input">
            </div>
            <div>
                <label for="st_commission" class="mb-1.5 block text-xs font-semibold uppercase text-slate-600">Persentase Komisi Platform (%)</label>
                <input id="st_commission" name="platform_commission_percent" type="number" step="0.5" min="1" max="50" required value="{{ old('platform_commission_percent', $setting->platform_commission_percent) }}" class="ak-input tabular-nums">
                <p class="mt-1 text-xs text-slate-500">Dipotong otomatis dari deposit kurir saat order Tunai/COD selesai.</p>
            </div>
            <div>
                <label for="st_jastip" class="mb-1.5 block text-xs font-semibold uppercase text-slate-600">Biaya Jasa Titip Talangan (Rp)</label>
                <input id="st_jastip" name="jastip_fee_idr" type="number" min="0" step="500" required value="{{ old('jastip_fee_idr', $setting->jastip_fee_idr) }}" class="ak-input tabular-nums">
                <p class="mt-1 text-xs text-slate-500">Berlaku untuk layanan Makanan, Minuman, &amp; Pasar saat memakai talangan belanja.</p>
            </div>
        </div>

        <div class="lg:col-span-6 rounded-[24px] bg-white p-6 shadow-card space-y-4 flex flex-col justify-between">
            <div class="space-y-4">
                <h2 class="text-base font-extrabold text-slate-900">Batas Berat, Deposit &amp; Kontak</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="st_weight_thresh" class="mb-1.5 block text-xs font-semibold uppercase text-slate-600">Ambang Berat Gratis (kg)</label>
                        <input id="st_weight_thresh" name="extra_weight_threshold_kg" type="number" step="0.5" min="1" required value="{{ old('extra_weight_threshold_kg', $setting->extra_weight_threshold_kg) }}" class="ak-input tabular-nums">
                    </div>
                    <div>
                        <label for="st_weight_fare" class="mb-1.5 block text-xs font-semibold uppercase text-slate-600">Tarif Kelebihan Berat / kg (Rp)</label>
                        <input id="st_weight_fare" name="extra_weight_fare_per_kg_idr" type="number" min="0" step="500" required value="{{ old('extra_weight_fare_per_kg_idr', $setting->extra_weight_fare_per_kg_idr) }}" class="ak-input tabular-nums">
                    </div>
                </div>
                <div>
                    <label for="st_min_deposit" class="mb-1.5 block text-xs font-semibold uppercase text-slate-600">Saldo Deposit Minimal Kurir (Rp)</label>
                    <input id="st_min_deposit" name="min_courier_deposit_idr" type="number" min="0" step="1000" required value="{{ old('min_courier_deposit_idr', $setting->min_courier_deposit_idr) }}" class="ak-input tabular-nums">
                </div>
                <div>
                    <label for="st_wa" class="mb-1.5 block text-xs font-semibold uppercase text-slate-600">Nomor WhatsApp Support Kota</label>
                    <input id="st_wa" name="support_whatsapp" type="text" required value="{{ old('support_whatsapp', $setting->support_whatsapp) }}" class="ak-input tabular-nums">
                </div>
            </div>

            <button type="submit" class="w-full rounded-full bg-blue-700 px-6 py-3.5 text-sm font-extrabold text-white shadow-cta hover:bg-blue-800 transition cursor-pointer">
                Simpan Pengaturan Kota
            </button>
        </div>
    </form>
</x-admin-layout>
