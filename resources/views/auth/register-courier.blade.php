<x-public-layout title="Daftar Mitra Kurir — AntarKota">
    <section class="py-10 sm:py-14">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
            <div class="rounded-[30px] bg-white shadow-floating overflow-hidden grid grid-cols-1 md:grid-cols-12">
                <div class="md:col-span-5 grad-cobalt p-8 text-white flex flex-col justify-between">
                    <div>
                        <img src="/images/antarkota/brand-logo-light.svg" alt="AntarKota" class="h-9 w-auto mb-6">
                        <h2 class="text-2xl font-extrabold leading-snug">Gabung Mitra Kurir AntarKota</h2>
                        <p class="mt-2 text-xs font-medium text-blue-100 leading-relaxed">
                            Pendaftaran cepat. Setelah mendaftar, Admin Kota akan memverifikasi data motor &amp; zona utama Anda.
                        </p>
                    </div>
                    <div class="my-6 flex justify-center">
                        <img src="/images/antarkota/avatar-courier-default.png" alt="Mitra Kurir AntarKota" class="h-40 w-40 rounded-full object-cover shadow-floating">
                    </div>
                    <div class="rounded-2xl bg-white/10 p-3.5 text-xs font-semibold text-blue-100">
                        Komisi kompetitif &bull; Bursa Order real-time &bull; Penarikan saldo cepat
                    </div>
                </div>

                <div class="md:col-span-7 p-6 sm:p-10">
                    <h1 class="text-2xl font-extrabold text-slate-900">Formulir Pendaftaran Mitra Kurir</h1>
                    <p class="mt-1 text-sm font-medium text-slate-500">Isi identitas &amp; informasi kendaraan motor Anda.</p>

                    <form method="POST" action="{{ route('courier.register.store') }}" class="mt-6 space-y-4">
                        @csrf
                        <div>
                            <label for="cr_name" class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-slate-600">Nama Lengkap Sesuai KTP <span class="text-rose-600">*</span></label>
                            <input id="cr_name" name="name" type="text" value="{{ old('name') }}" required class="ak-input" placeholder="Contoh: Hendra Wijaya">
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="cr_phone" class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-slate-600">No. HP / WhatsApp <span class="text-rose-600">*</span></label>
                                <input id="cr_phone" name="phone" type="text" value="{{ old('phone') }}" required class="ak-input tabular-nums" placeholder="0813xxxxxxxx">
                            </div>
                            <div>
                                <label for="cr_email" class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-slate-600">Email Aktif <span class="text-rose-600">*</span></label>
                                <input id="cr_email" name="email" type="email" value="{{ old('email') }}" required class="ak-input" placeholder="kurir@email.com">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="cr_vehicle_type" class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-slate-600">Jenis / Merek Motor <span class="text-rose-600">*</span></label>
                                <input id="cr_vehicle_type" name="vehicle_type" type="text" value="{{ old('vehicle_type') }}" required class="ak-input" placeholder="Honda Vario 160">
                            </div>
                            <div>
                                <label for="cr_vehicle_plate" class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-slate-600">Plat Nomor Motor <span class="text-rose-600">*</span></label>
                                <input id="cr_vehicle_plate" name="vehicle_plate" type="text" value="{{ old('vehicle_plate') }}" required class="ak-input uppercase" placeholder="N 4128 AB">
                            </div>
                        </div>

                        <x-select id="cr_home_zone" name="home_zone_id" label="Zona Kecamatan Utama" required>
                            @foreach ($zones as $z)
                                <option value="{{ $z->id }}" @selected((int) old('home_zone_id') === $z->id)>{{ $z->name }} ({{ $z->subdistricts }})</option>
                            @endforeach
                        </x-select>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="cr_password" class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-slate-600">Kata Sandi (Min. 8) <span class="text-rose-600">*</span></label>
                                <input id="cr_password" name="password" type="password" required class="ak-input" placeholder="Minimal 8 karakter">
                            </div>
                            <div>
                                <label for="cr_password_confirm" class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-slate-600">Konfirmasi Sandi <span class="text-rose-600">*</span></label>
                                <input id="cr_password_confirm" name="password_confirmation" type="password" required class="ak-input" placeholder="Ulangi kata sandi">
                            </div>
                        </div>

                        <button type="submit" class="w-full rounded-full grad-orange px-6 py-3.5 text-sm font-extrabold text-white shadow-orange-cta hover:opacity-95 transition cursor-pointer">
                            Kirim Pendaftaran Mitra Kurir
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>
</x-public-layout>
