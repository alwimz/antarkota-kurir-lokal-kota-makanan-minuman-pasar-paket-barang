<x-public-layout title="Masuk — AntarKota">
    <section class="py-10 sm:py-14">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
            <div class="rounded-[30px] bg-white shadow-floating overflow-hidden grid grid-cols-1 md:grid-cols-12">
                <!-- Left Cobalt Panel -->
                <div class="md:col-span-5 grad-cobalt p-8 text-white flex flex-col justify-between">
                    <div>
                        <img src="/images/antarkota/brand-logo-light.svg" alt="AntarKota" class="h-9 w-auto mb-6">
                        <h2 class="text-2xl font-extrabold leading-snug">Layanan Kurir Lokal Satu Kota</h2>
                        <p class="mt-2 text-xs font-medium text-blue-100 leading-relaxed">
                            Masuk sebagai Pelanggan, Mitra Kurir, atau Admin Kota untuk mengelola pengantaran harian Anda.
                        </p>
                    </div>
                    <div class="my-6 flex justify-center">
                        <img src="/images/antarkota/hero-courier-mascot.png" alt="Kurir AntarKota" class="h-44 w-auto object-contain">
                    </div>
                    <div class="space-y-2 text-xs font-semibold text-blue-100">
                        <p>&bull; Kalkulator Haversine Lokal Transparan</p>
                        <p>&bull; PIN 4-Digit Serah Terima Aman</p>
                        <p>&bull; 5 Layanan: Makanan, Minuman, Pasar, Paket, Barang</p>
                    </div>
                </div>

                <!-- Right Form -->
                <div class="md:col-span-7 p-6 sm:p-10">
                    <h1 class="text-2xl font-extrabold text-slate-900">Selamat Datang Kembali</h1>
                    <p class="mt-1 text-sm font-medium text-slate-500">Masukkan email atau nomor HP dan kata sandi Anda.</p>

                    <form method="POST" action="{{ route('login.store') }}" class="mt-6 space-y-4">
                        @csrf
                        <div>
                            <label for="login_identifier" class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-slate-600">
                                Email atau Nomor HP <span class="text-rose-600">*</span>
                            </label>
                            <input
                                id="login_identifier"
                                name="login"
                                type="text"
                                value="{{ old('login') }}"
                                required
                                autocomplete="username"
                                placeholder="nama@email.com atau 0812..."
                                class="ak-input"
                            >
                        </div>

                        <div>
                            <label for="login_password" class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-slate-600">
                                Kata Sandi <span class="text-rose-600">*</span>
                            </label>
                            <div class="relative">
                                <input
                                    id="login_password"
                                    name="password"
                                    type="password"
                                    required
                                    autocomplete="current-password"
                                    placeholder="Masukkan kata sandi"
                                    class="ak-input pr-12"
                                >
                                <button
                                    type="button"
                                    aria-label="Tampilkan atau sembunyikan kata sandi"
                                    onclick="const i=document.getElementById('login_password'); i.type = i.type === 'password' ? 'text' : 'password';"
                                    class="absolute inset-y-0 right-2 flex min-h-[38px] min-w-[48px] items-center justify-center px-2 text-xs font-bold text-slate-500 hover:text-blue-700 cursor-pointer"
                                >
                                    Lihat
                                </button>
                            </div>
                        </div>

                        <input type="hidden" id="remember_input" name="remember" value="0">
                        <button
                            type="button"
                            id="remember_toggle_btn"
                            onclick="const r=document.getElementById('remember_input'); const b=document.getElementById('remember_dot'); const active = r.value === '1'; r.value = active ? '0' : '1'; b.classList.toggle('bg-blue-700', !active); b.classList.toggle('bg-slate-200', active); b.firstElementChild.classList.toggle('translate-x-4', !active);"
                            class="inline-flex min-h-[38px] items-center gap-2.5 text-xs font-semibold text-slate-600 cursor-pointer"
                        >
                            <span id="remember_dot" class="inline-flex h-5 w-9 items-center rounded-full bg-slate-200 p-0.5 transition">
                                <span class="h-4 w-4 rounded-full bg-white shadow transition-transform"></span>
                            </span>
                            <span>Ingat sesi saya</span>
                        </button>

                        <button type="submit" class="w-full min-h-[48px] rounded-full bg-blue-700 px-6 py-3.5 text-sm font-extrabold text-white shadow-cta hover:bg-blue-800 transition cursor-pointer">
                            Masuk Sekarang
                        </button>
                    </form>

                    <div class="mt-6 pt-5 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs font-semibold text-slate-600">
                        <a href="{{ route('register') }}" class="inline-flex min-h-[38px] items-center px-2 text-blue-700 hover:underline font-bold">Daftar Pelanggan Baru</a>
                        <a href="{{ route('courier.register.form') }}" class="inline-flex min-h-[38px] items-center px-2 text-orange-600 hover:underline font-bold">Daftar Jadi Mitra Kurir</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-public-layout>
