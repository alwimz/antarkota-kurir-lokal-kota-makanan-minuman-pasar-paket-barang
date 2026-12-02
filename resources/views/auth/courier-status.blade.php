<x-public-layout title="Status Mitra Kurir — AntarKota">
    <section class="py-12">
        <div class="mx-auto max-w-2xl px-4 sm:px-6 lg:px-8">
            <div class="rounded-[28px] bg-white p-8 shadow-floating text-center space-y-5">
                <img src="/images/antarkota/avatar-courier-default.png" alt="Profil Kurir" class="mx-auto h-24 w-24 rounded-full object-cover shadow-card">
                <div>
                    @if ($profile?->verification_status === 'active')
                        <span class="rounded-full bg-emerald-100 px-4 py-1.5 text-xs font-extrabold text-emerald-800">Mitra Kurir Terverifikasi Aktif</span>
                    @elseif ($profile?->verification_status === 'suspended' || $profile?->verification_status === 'rejected')
                        <span class="rounded-full bg-rose-100 px-4 py-1.5 text-xs font-extrabold text-rose-800">Status: {{ strtoupper($profile->verification_status) }}</span>
                    @else
                        <span class="rounded-full bg-amber-100 px-4 py-1.5 text-xs font-extrabold text-amber-800">Menunggu Verifikasi Admin Kota</span>
                    @endif
                    <h1 class="mt-3 text-2xl font-extrabold text-slate-900">{{ $user->name }}</h1>
                    <p class="text-sm font-medium text-slate-500">{{ $profile?->vehicle_type }} &bull; {{ $profile?->vehicle_plate }} &bull; {{ $profile?->homeZone?->name }}</p>
                </div>

                @if ($profile?->rejection_reason)
                    <div class="rounded-2xl bg-rose-50 p-4 text-xs font-semibold text-rose-700">
                        Catatan Admin: {{ $profile->rejection_reason }}
                    </div>
                @endif

                <div class="rounded-2xl bg-[#F4F6FA] p-5 text-sm text-slate-700 font-medium">
                    Gunakan Aplikasi Mobile <strong>AntarKota (Mode Mitra Kurir)</strong> untuk mengaktifkan status Online Siap Narik, mengambil order di Bursa Kota, dan mengelola Dompet Deposit Anda.
                </div>

                <div class="flex flex-wrap justify-center gap-3">
                    <a href="{{ route('courier.web.status') }}" class="rounded-full bg-blue-700 px-6 py-3 text-sm font-bold text-white shadow-cta">Refresh Status</a>
                    <a href="{{ route('home') }}" class="rounded-full bg-slate-100 px-6 py-3 text-sm font-bold text-slate-700">Kembali ke Beranda</a>
                </div>
            </div>
        </div>
    </section>
</x-public-layout>
