<x-public-layout title="Daftar Pelanggan — AntarKota">
    <section class="py-10 sm:py-14">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
            <div class="rounded-[30px] bg-white shadow-floating overflow-hidden grid grid-cols-1 md:grid-cols-12">
                <div class="md:col-span-5 grad-cobalt p-8 text-white flex flex-col justify-between">
                    <div>
                        <img src="/images/antarkota/brand-logo-light.svg" alt="AntarKota" class="h-9 w-auto mb-6">
                        <h2 class="text-2xl font-extrabold leading-snug">Buat Akun Pelanggan AntarKota</h2>
                        <p class="mt-2 text-xs font-medium text-blue-100 leading-relaxed">
                            Simpan alamat favorit, pantau resi live, chat kurir langsung, dan dapatkan promo ongkir kota.
                        </p>
                    </div>
                    <div class="my-6 flex justify-center">
                        <img src="/images/antarkota/avatar-customer-default.png" alt="Pelanggan AntarKota" class="h-40 w-40 rounded-full object-cover shadow-floating">
                    </div>
                    <p class="text-xs font-semibold text-blue-100">Gratis pendaftaran &bull; Langsung aktif</p>
                </div>

                <div class="md:col-span-7 p-6 sm:p-10">
                    <h1 class="text-2xl font-extrabold text-slate-900">Daftar Pelanggan Baru</h1>
                    <p class="mt-1 text-sm font-medium text-slate-500">Lengkapi data diri Anda untuk mulai memesan kurir.</p>

                    <form method="POST" action="{{ route('register.store') }}" class="mt-6 space-y-4">
                        @csrf
                        <div>
                            <label for="reg_name" class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-slate-600">Nama Lengkap <span class="text-rose-600">*</span></label>
                            <input id="reg_name" name="name" type="text" value="{{ old('name') }}" required class="ak-input" placeholder="Nama lengkap Anda">
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="reg_phone" class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-slate-600">No. HP / WhatsApp <span class="text-rose-600">*</span></label>
                                <input id="reg_phone" name="phone" type="text" value="{{ old('phone') }}" required class="ak-input tabular-nums" placeholder="0812xxxxxxxx">
                            </div>
                            <div>
                                <label for="reg_email" class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-slate-600">Alamat Email <span class="text-rose-600">*</span></label>
                                <input id="reg_email" name="email" type="email" value="{{ old('email') }}" required class="ak-input" placeholder="nama@email.com">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="reg_password" class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-slate-600">Kata Sandi (Min. 8) <span class="text-rose-600">*</span></label>
                                <input id="reg_password" name="password" type="password" required class="ak-input" placeholder="Minimal 8 karakter">
                            </div>
                            <div>
                                <label for="reg_password_confirm" class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-slate-600">Konfirmasi Sandi <span class="text-rose-600">*</span></label>
                                <input id="reg_password_confirm" name="password_confirmation" type="password" required class="ak-input" placeholder="Ulangi kata sandi">
                            </div>
                        </div>

                        <button type="submit" class="w-full rounded-full bg-blue-700 px-6 py-3.5 text-sm font-extrabold text-white shadow-cta hover:bg-blue-800 transition cursor-pointer">
                            Daftar &amp; Mulai Pesan
                        </button>
                    </form>

                    <p class="mt-5 text-center text-xs font-semibold text-slate-600">
                        Sudah punya akun? <a href="{{ route('login') }}" class="inline-flex min-h-[36px] items-center px-1.5 text-blue-700 font-bold hover:underline">Masuk di sini</a>
                    </p>
                </div>
            </div>
        </div>
    </section>
</x-public-layout>
