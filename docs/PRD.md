# Product Requirements Document (PRD) & Enterprise Architecture Contract
## **AntarKota — Platform Kurir Lokal Dalam Kota (Makanan, Minuman, Pasar, Paket & Barang)**

- **Versi Dokumen:** 1.0 (Gerbang 1 — Planning Sign-Off)
- **Disusun Oleh:** Iyan (Principal Product Manager & Delivery Architect)
- **Pemilik Proyek:** Bos Alwi
- **Target Platform:** `fullstack_web_mobile` (Laravel + Blade + Tailwind CSS + REST API `/api/v1/...` + Flutter Mobile App `mobile-app/`)
- **Database Target:** SQLite (Lokal Siap Jalan dengan `journal_mode = WAL`, `busy_timeout = 5000`, `CACHE_STORE = file`, `SESSION_DRIVER = file`)
- **Referensi Visual Wajib:** `docs/client-attachments/QuickDrop Delivery App.jpg` + Palet *Fresh Express Logistics* (`#1D4ED8`, `#F97316`, `#059669`, `#F8FAFC`)

---

## 1. Ringkasan Eksekutif & Target Kualitas Komersial

### 1.1 Visi Produk
**AntarKota** adalah platform layanan kurir lokal dalam kota berstandar produksi komersial yang menghubungkan **Pelanggan**, **Mitra Kurir**, dan **Admin Pusat Kota** dalam satu ekosistem terpadu. Platform ini melayani **5 layanan resmi dalam kota**:
1. **Makanan** — Ambil atau titip beli dari warung, resto, atau kafe lengkap dengan daftar item menu, catatan level pedas/porsi, dan estimasi modal talangan kurir.
2. **Minuman** — Pesan/titip beli kopi, boba, jus, atau minuman dingin lengkap dengan opsi catatan es/gula dan instruksi kemasan anti tumpah.
3. **Pasar** — Titip belanja kebutuhan pasar tradisional, sayur, lauk-pauk, atau swalayan dengan daftar item terstruktur (`nama item`, `qty/satuan`, `catatan`) dan estimasi modal talangan kurir.
4. **Paket** — Jemput dan antar paket olshop, kado, atau dokumen/kiriman antar-alamat dalam kota dengan deskripsi isi paket dan estimasi berat (`kg`).
5. **Barang** — Pengiriman barang harian, perlengkapan rumah tangga, maupun stok toko dengan input estimasi berat (`kg`), dimensi/penanganan khusus, dan detail barang.

### 1.2 Target Kualitas Komersial (>= 95% / Kelas Produksi Global)
1. **Kepatuhan Visual Terhadap Referensi (`docs/client-attachments/QuickDrop Delivery App.jpg`):**
   - Mengadopsi **100% visual language** referensi: header lengkung gradien (*curved gradient header*), *floating address selector pill* di dalam header, kartu layanan persegi membulat dengan ilustrasi penuh warna tanpa border kotak abu-abu kasar (*Anti-Wireframe Border Disease*), banner promo berdimensi 3D, kartu merchant/rekomendasi populer berfoto nyata, komponen *Cara Kerja* bernomor, kartu *Lacak Pesanan* berdesain *layered map + floating curved bottom sheet*, stepper 4 tahap ber-timestamp, kartu profil kurir dengan tombol telepon/chat, serta halaman Auth, Wizard/Kategori, Ringkasan Order, Pesanan Saya, dan Profil yang selaras.
   - Seluruh visual language tersebut dipadukan dengan identitas warna **Fresh Express Logistics**:
     - **Primary (Royal Cobalt Blue):** `#1D4ED8` (gradien `#0F296B` -> `#1D4ED8` untuk header lengkung & tombol utama/ikon aktif)
     - **Secondary / Accent (Express Orange):** `#F97316` (badge ETA, pin tujuan peta, aksen promo, CTA sekunder, tombol aksi kurir)
     - **Success / Mint:** `#059669` (status selesai, saldo aman, indikator Online Siap Narik, verifikasi PIN sukses)
     - **Canvas Background:** `#F8FAFC` / `#F4F6FA`
     - **Surface Card:** `#FFFFFF` dengan *layered elevation* (`shadow` lembut `rgba(15, 23, 42, 0.06)` blur `20px`), **tanpa** menumpuk garis `border: 1px solid #E2E8F0` polos berulang di semua komponen.
2. **Zero Gap & Zero Toy Deliverables:**
   - Kalkulasi ongkir 100% lokal di backend memakai rumus **Haversine** antar-koordinat Zona Kecamatan/Kelurahan tanpa API berbayar.
   - Seluruh operasi kritis (`Ambil Order`, `Selesai + Komisi`, `Top-Up Approval`, `Withdraw Approval`, `Batal Order + Pemulihan Kuota Promo`) dilindungi `DB::transaction` + `lockForUpdate()` + idempotency key.
   - Tidak ada ruang kosong `> 40%` pada layar dalam Mobile maupun Web Admin; tidak ada grid timpang (`3+2` bolong atau 1 kartu review sendirian).
   - Skor target audit teknis & visual: `auto_visual_score: 100/100`, `audit_security_fast.php`: `0` temuan Critical/High, `storage/logs/laravel.log`: `0` error, PHPUnit & Flutter tests: `100% PASS`.

---

## 2. User Personas & Matriks Hak Akses (RBAC)

### 2.1 Definisi 4 Peran Ketat
| Kode Role | Nama Peran | Platform Akses | Deskripsi & Batasan Keamanan |
| :--- | :--- | :--- | :--- |
| `guest` | **Pengunjung Publik** | Web Portal (`/`, `/track`, `/track/{resi}`), Public API | Tanpa login. Dapat cek estimasi ongkir antar-kecamatan, melihat 5 layanan & ulasan publik, serta melacak nomor resi publik (hanya data resi non-sensitif: status, timeline, nama zona, foto bukti serah terima). **Dilarang** melihat HP/email pelanggan, PIN 4-digit, atau data dompet/komisi. |
| `customer` | **Pelanggan** | Flutter App (**Mode Pelanggan**) & Web Order/Resi (`/customer/*` atau `/track`) | Dapat registrasi mandiri, kelola Alamat Favorit pribadi, buat order (5 layanan), gunakan kode promo, lihat PIN 4-digit miliknya, chat kurir pada order miliknya, batalkan order miliknya saat `menunggu_kurir`, dan beri rating/ulasan. **Anti-IDOR:** dilarang melihat/mengubah/membatalkan order milik pelanggan lain. |
| `courier` | **Mitra Kurir** | Flutter App (**Mode Mitra Kurir**) | Dapat mendaftar akun kurir (`pending_verification`), menunggu approval Admin. Setelah `active`, dapat toggle Online/Offline, ambil order dari Bursa Kota (jika saldo deposit mencukupi), update status step-by-step order yang **sedang ditugaskan kepadanya**, upload foto bukti/nota, verifikasi PIN 4-digit penerima, chat pelanggan pada order miliknya, serta kelola Dompet (Top-Up, Withdraw, lihat kewajiban setor COD). **Anti-IDOR:** dilarang melihat detail/mengubah/menyelesaikan order kurir lain atau mengubah order berstatus `selesai`. |
| `admin` | **Admin Kota** | Web Admin Pusat (`/admin/*`) | Mengelola seluruh operasi kota: Dashboard KPI, Live Dispatch (tugaskan/batalkan kurir manual), Export CSV aman, CRUD Zona Kecamatan & Tarif, Verifikasi/Suspend Mitra Kurir, Approval Top-Up & Withdraw, Rekonsiliasi Setoran COD harian, Manajemen Promo & Pelanggan, serta Pengaturan Kota (% komisi, jasa titip, min deposit, tarif berat). |

### 2.2 Matriks Hak Akses (RBAC) Per Fitur & Per Aksi
| Modul / Fitur | Aksi | `guest` | `customer` | `courier` | `admin` | Guard / Policy |
| :--- | :--- | :---: | :---: | :---: | :---: | :--- |
| Portal & Cek Ongkir | Read / Calculate | Allow | Allow | Allow | Allow | Public endpoint, rate-limited |
| Cek Resi Publik (`/track/{resi}`) | Read (Sanitized) | Allow | Allow | Allow | Allow | Public Serializer (tanpa PIN, HP, atau saldo) |
| Auth (Register Customer / Courier) | Create | Allow | - | - | - | `throttle:auth`, password hash, role dikunci server |
| Alamat Favorit Pelanggan | Create/Read/Update/Delete | Deny | Own Only | Deny | Read | `AddressPolicy` (`$address->user_id === $user->id`) |
| Buat Order Baru | Create | Deny | Allow | Deny | Deny | `OrderPolicy@create`, `Idempotency-Key` |
| Lihat Daftar & Detail Order | Read | Deny | Own Only | Assigned / Pool (Available Only) | All | `OrderPolicy@view` |
| Batalkan Order (`menunggu_kurir`) | Update/Cancel | Deny | Own Only (`menunggu_kurir`) | Deny | Any Unfinished | `OrderPolicy@cancel` + pulihkan kuota promo |
| Bursa Order Kota (Pool) | Read | Deny | Deny | Verified & Active Only | All | `CourierPolicy@accessPool` |
| Ambil Order (`take`) | Update (Atomic) | Deny | Deny | Verified + Active + Deposit >= Min | Assign Manual | `OrderPolicy@take` + `lockForUpdate()` |
| Update Step Status & Upload Bukti | Update | Deny | Deny | Assigned Courier Only | Override | `OrderPolicy@advanceStatus` |
| Verifikasi PIN 4-Digit Selesai | Update (Atomic) | Deny | Deny (Hanya Lihat PIN) | Assigned Courier Only | Deny | `OrderPolicy@completeWithPin` |
| Chat In-App Order | Read / Create | Deny | Own Order Only | Assigned Courier Only | Read Audit | `OrderPolicy@chat` |
| Rating & Ulasan (1–5 Bintang) | Create | Deny | Own Delivered Order (1x) | Read Own Rating | Read / Moderate | `OrderPolicy@review` |
| Dompet Kurir (Mutasi, Top-Up, Withdraw) | Read / Create | Deny | Deny | Own Wallet Only | Read All | `WalletPolicy` |
| Approval Top-Up & Withdraw & Rekonsiliasi COD | Approve / Reject / Reconcile | Deny | Deny | Deny | Allow | `AdminMiddleware` + `DB::transaction` + `lockForUpdate()` |
| CRUD Zona Kecamatan & Tarif | Create/Read/Update/Delete | Read Public List | Read Public List | Read Public List | Full CRUD | `AdminMiddleware` |
| Verifikasi / Suspend Mitra Kurir | Approve / Suspend | Deny | Deny | Deny | Allow | `AdminMiddleware` |
| Live Dispatch (Tugaskan / Batalkan Kurir) | Update | Deny | Deny | Deny | Allow | `AdminMiddleware` + `lockForUpdate()` |
| Promo Ongkir | Create/Read/Update/Delete | Read Active | Validate Code | Deny | Full CRUD | `AdminMiddleware` |
| Pelanggan & Pengaturan Kota | Read / Update | Deny | Deny | Deny | Allow | `AdminMiddleware` |
| Export CSV Order | Export | Deny | Deny | Deny | Allow | `AdminMiddleware` + Anti CSV Formula Injection |

---

## 3. End-to-End User Flows & Edge Cases

### 3.1 Alur Registrasi & Autentikasi (Pelanggan & Mitra Kurir)
- **Happy Path Pelanggan:** Buka Mobile App -> Onboarding screen -> klik `Mulai Sekarang` -> Tab `Pelanggan` -> Klik `Daftar` -> Isi Nama Lengkap, No. HP, Email, Kata Sandi, Konfirmasi Kata Sandi -> `POST /api/v1/auth/register` -> Terima Sanctum token -> Simpan di `flutter_secure_storage` -> Masuk Beranda Mode Pelanggan.
- **Happy Path Mitra Kurir:** Tab `Mitra Kurir` -> Klik `Daftar Jadi Mitra Kurir` -> Isi Nama Lengkap, No. HP, Email, Kata Sandi, Plat Motor, Jenis Motor, pilih Zona Utama -> `POST /api/v1/auth/register-courier` -> Akun terbuat dengan `verification_status = pending_verification` -> Tampil layar status tunggu verifikasi Admin yang informatif (tetap dapat cek status atau keluar, tidak bisa masuk Bursa Order sebelum disetujui Admin).
- **Edge Cases:**
  1. **Validasi Gagal (`422`):** Email/HP sudah terdaftar, format plat motor kosong, password < 8 karakter -> tampilkan pesan error field per input + banner merah di atas tombol submit.
  2. **Login Kurir Pending / Suspended (`403`):** Kurir mencoba ambil order atau masuk Mode Aktif saat `pending_verification` atau `suspended` -> API mengembalikan `403` dengan `error_code: COURIER_NOT_VERIFIED` / `COURIER_SUSPENDED` dan alasan dari Admin.
  3. **Rate Limiting (`429`):** Gagal login > 5 kali dalam 1 menit (`throttle:auth`) -> blokir sementara dengan pesan sisa waktu tunggu.
  4. **Token Kedaluwarsa / Dicabut (`401`):** Interceptor Mobile menangkap `401 Unauthorized` -> hapus token di `flutter_secure_storage` -> arahkan ke halaman Masuk dengan pesan sesi berakhir.
  5. **Network / JSON Parse Error:** Tangkap `on ApiException` DAN `catch (e)` umum di seluruh form Mobile -> hentikan loading spinner dan tampilkan banner error + tombol Coba Lagi (dilarang silent failure).

### 3.2 Alur Pembuatan Order oleh Pelanggan (5 Layanan & Kalkulator Haversine)
- **Happy Path:**
  1. Pelanggan di Beranda memilih salah satu dari 5 layanan: `Makanan`, `Minuman`, `Pasar`, `Paket`, atau `Barang`.
  2. **Langkah 1 — Rute & Alamat:** Pilih Alamat Penjemputan (dari Alamat Favorit atau input baru + pilih Zona Kecamatan Asal) dan Alamat Tujuan (dari Alamat Favorit atau input baru + pilih Zona Kecamatan Tujuan, nama & no. HP penerima).
  3. **Langkah 2 — Detail Layanan (Dinamis per Kategori):**
     - Jika `Makanan` / `Minuman` / `Pasar`: Input nama toko/warung/pasar (opsional), **Daftar Item Belanjaan** (minimal 1 item: nama item, qty, catatan seperti level pedas/es/gula/kemasan anti tumpah), dan **Estimasi Harga Barang / Modal Talangan Kurir (`Rp`)**.
     - Jika `Paket` / `Barang`: Input **Detail Barang / Isi Paket**, **Estimasi Berat (`kg`)** (step `0.5 kg`, min `0.5 kg`), checkbox/catatan penanganan (`Fragile / Jangan Dibanting`).
  4. **Langkah 3 — Ringkasan Ongkir, Promo & Pembayaran:**
     - Sistem memanggil `POST /api/v1/orders/quote` untuk menghitung ongkir real-time berbasis Haversine + tarif zona + tambahan berat (>5 kg) + biaya jasa titip (jika `makanan`/`minuman`/`pasar` & talangan > 0).
     - Pelanggan dapat mengetik Kode Promo -> klik `PAKAI` -> potongan tampil real-time.
     - Pilih metode pembayaran: `Tunai di Penjemput`, `COD di Penerima (Talangan Kurir)`, atau `Transfer / Saldo`.
     - Klik `Pesan Kurir Sekarang` (mengirim header `Idempotency-Key: <uuid-v4>`).
  5. Backend membuat order berstatus `menunggu_kurir`, generate `resi_number` (`AK-YYYYMMDD-XXXX`) dan **PIN 4-digit acak (`handover_pin`)**, memotong kuota promo secara atomik jika dipakai, dan menampilkan Layar Live Tracking + PIN 4-digit untuk Pelanggan.
- **Edge Cases:**
  1. **Double-Submit:** User menekan tombol pesan dua kali cepat -> `Idempotency-Key` yang sama mengembalikan order yang sudah terbuat (`200`/`201` idempoten) tanpa membuat order ganda atau memotong kuota promo dua kali.
  2. **Kuota Promo Habis Saat Checkout (`422`):** Di dalam `DB::transaction` + `lockForUpdate()`, cek ulang kuota promo (`used_count < max_quota`) dan batas per user. Jika habis saat itu juga -> rollback seluruh order & kembalikan `422`.
  3. **Zona Nonaktif / Tidak Ditemukan (`422`):** Tolak pembuatan order jika zona asal atau tujuan dinonaktifkan Admin.
  4. **Pelanggan Batalkan Order (`409` jika sudah diambil):** Jika status masih `menunggu_kurir`, pembatalan mengubah status jadi `dibatalkan` dan mengembalikan kuota promo (`used_count--`). Jika sudah diambil kurir (`menuju_jemput` dst.), API menolak dengan `409 Conflict` dan mengarahkan untuk menghubungi Admin/Kurir via chat.

### 3.3 Alur Mitra Kurir: Bursa Order, Kunci Atomik, Progres, Foto & PIN
- **Happy Path:**
  1. Kurir mengaktifkan toggle `Online Siap Narik` (`PATCH /api/v1/courier/availability`).
  2. Kurir membuka Tab `Bursa` -> melihat daftar order `menunggu_kurir` lengkap dengan badge 5 layanan (`Makanan`/`Minuman`/`Pasar`/`Paket`/`Barang`), rute zona (`Asal -> Tujuan`), jarak (`km`), ongkir, estimasi pendapatan bersih kurir, serta nominal talangan bila ada.
  3. Kurir menekan tombol `Ambil Order` -> `POST /api/v1/courier/orders/{id}/take`.
  4. Backend menjalankan `DB::transaction`:
     - `lockForUpdate()` pada baris `orders` dan `courier_profiles`.
     - Cek `courier.verification_status === 'active'` & `courier.is_online === true`.
     - Cek `order.status === 'menunggu_kurir' && order.courier_id === null` (jika tidak -> **`409 Conflict`**).
     - Cek `courier.deposit_balance_idr >= city_settings.min_courier_deposit_idr` (jika kurang -> **`422 Unprocessable Entity`** dengan pesan saldo deposit minimum yang harus di-top-up).
     - Update `order.courier_id = courier.id`, `order.status = 'menuju_jemput'`, `accepted_at = now()`.
  5. **Eksekusi Step-by-Step di Layar Order Aktif (tombol >= 52dp):**
     - Status `menuju_jemput` -> Kurir tiba & belanja/ambil barang -> Upload Foto Bukti Paket / Nota Belanja (`multipart/form-data`) -> Tekan tombol `Belanja / Barang Diambil` -> status menjadi `belanja_diambil`. (Catatan: jika kategori talangan `makanan`/`minuman`/`pasar` dan ada selisih kecil/nota, foto nota tersimpan rapi dan dapat dilihat Pelanggan & Admin).
     - Status `belanja_diambil` -> Kurir berangkat ke penerima -> Tekan tombol `Mulai Pengantaran` -> status menjadi `dalam_pengantaran`.
     - Status `dalam_pengantaran` -> Kurir tiba di penerima -> Minta **PIN 4-digit** dari penerima -> Input ke modal/sheet verifikasi PIN + opsional foto serah terima -> Tekan `Verifikasi PIN & Selesaikan` (`POST /api/v1/courier/orders/{id}/complete`).
  6. Backend dalam `DB::transaction` + `lockForUpdate()`:
     - Validasi PIN 4-digit cocok dengan `orders.handover_pin` (jika salah -> `422` + catat log percobaan).
     - Ubah status -> `selesai`, `completed_at = now()`.
     - Hitung `platform_commission_idr` & `courier_net_earning_idr`.
     - Jika `tunai_penjemput` atau `cod_penerima`: potong `deposit_balance_idr` kurir sebesar `platform_commission_idr`, buat `wallet_transactions` (`commission_deduction`), dan jika `cod_penerima`, buat record `cod_reconciliations` status `pending`.
     - Jika `saldo_transfer`: kreditkan `courier_net_earning_idr + estimated_item_cost_idr` ke `deposit_balance_idr` kurir, buat `wallet_transactions` (`order_earning`, plus `talangan_reimbursement` jika ada).
- **Edge Cases:**
  1. **Race Condition 2 Kurir Rebutan 1 Order:** Kurir A & Kurir B memanggil `/take` bersamaan -> Kurir A memperoleh lock pertama dan sukses `200 OK`; Kurir B menunggu lock lalu melihat `status !== 'menunggu_kurir'` dan menerima `409 Conflict` (`"Order sudah diambil oleh mitra kurir lain"`). UI otomatis me-refresh daftar Bursa.
  2. **Saldo Deposit Kurir Tidak Cukup (`422`):** Kurir dengan saldo di bawah `min_courier_deposit_idr` (mis. Rp 10.000) menekan `Ambil Order` -> ditolak `422` + CTA pintasan ke halaman `Top-Up Saldo`.
  3. **Upload File Berbahaya / Bukan Gambar (`422`):** Validasi MIME server-side (`image/jpeg`, `image/png`, `image/webp`) + ukuran max `5MB` + re-encode via GD/Intervention/imagecreatefrom* untuk menghapus EXIF & payload berbahaya.
  4. **PIN Salah (`422`):** Order tetap pada status `dalam_pengantaran`, tidak ada mutasi dompet/komisi.

### 3.4 Alur Keuangan Kurir (Top-Up, Withdraw & Rekonsiliasi COD)
- **Top-Up Saldo Deposit:** Kurir mengisi nominal (min Rp 20.000) + upload foto bukti transfer -> status `pending`. Admin di `/admin/finance` memverifikasi foto bukti transfer -> klik `Setujui` -> `DB::transaction` + `lockForUpdate()` mengunci request (harus `pending`, jika sudah diproses -> `409`) -> tambah `deposit_balance_idr` + catat `wallet_transactions` (`topup`).
- **Withdraw (Pencairan Saldo):** Kurir mengisi nominal tarik (min Rp 25.000, max saldo tersedia), nama bank/e-wallet, nomor rekening, atas nama -> `DB::transaction` + `lockForUpdate()` langsung menahan/memvalidasi saldo cukup (`deposit_balance_idr >= amount`, tidak boleh minus!) dan membuat pengajuan `pending` (atau memotong saldo saat pengajuan dengan pengembalian atomik jika `rejected` oleh Admin agar saldo tidak pernah bisa ditarik ganda!). *Keputusan Arsitektur Tegas:* Saat kurir mengajukan Withdraw, sistem langsung memotong/mengunci saldo di `deposit_balance_idr` (`type = withdraw_hold`) di dalam `DB::transaction + lockForUpdate()`; jika Admin `Approve`, status withdraw menjadi `approved` (input referensi transfer Admin); jika Admin `Reject`, saldo dikembalikan penuh secara atomik (`withdraw_refund`) + alasan penolakan! Ini menjamin **0% peluang double-withdraw atau saldo minus**.
- **Rekonsiliasi COD Harian:** Untuk order `cod_penerima` atau `tunai_penjemput` yang memicu kewajiban setoran/rekonsiliasi (`cod_reconciliations`), Admin di `/admin/finance` melihat total COD/talangan per kurir & menandai `Terkonfirmasi Lunas` setelah kurir menyetor/menyelesaikan rekonsiliasi.

### 3.5 Alur Live Dispatch Admin & Pelacakan Publik
- **Admin Live Dispatch (`/admin/orders`):** Filter by Status, 5 Layanan, Zona, Pencarian Resi/Pelanggan/Kurir. Pada order `menunggu_kurir`, Admin klik `Tugaskan Kurir Manual` -> pilih kurir Online/Active yang memenuhi saldo deposit -> `lockForUpdate()` menugaskan order. Admin juga bisa klik `Batalkan Penugasan` (`menuju_jemput` -> `menunggu_kurir`) atau `Export CSV` dengan sanitasi sel anti-CSV-injection (`=`, `+`, `-`, `@`, `\t`, `\r` diawali `'`).
- **Cek Resi Publik (`/track` & `/track/{resi}`):** Pengunjung mengetik `AK-...` tanpa login -> tampil status timeline 4 tahap, jenis layanan, rute kecamatan, estimasi waktu, nama depan kurir + jenis motor, dan foto bukti paket/nota (jika sudah diupload). Nomor HP lengkap, alamat detil persis rumah, email, dan PIN 4-digit **disembunyikan** demi privasi.

---

## 4. Backlog Fitur & Spesifikasi Menu Lengkap 100% Detail (P0 Wajib Rilis)

### 4.1 Portal Publik & Pelacakan Web (Laravel Blade + Tailwind CSS)

#### Menu W1: Beranda Portal Publik (`/`)
- **Komposisi Visual (Mengikuti Referensi + Standar Flagship):**
  1. **Navbar Sticky Transparan/Putih Elegan:** Logo SVG **AntarKota** + teks brand, tautan menu (`Layanan`, `Cek Ongkir`, `Lacak Resi`, `Daftar Kurir`), dan CTA kanan (`Masuk / Pesan Web` + `Portal Admin` untuk admin). Pada `390px`, hamburger drawer bersih.
  2. **Hero Section Modern Berdimensi:** Latar gradien biru halus ke `#F8FAFC`, sisi kiri headline kuat (`"Kirim & Titip Beli Dalam Kota Lebih Cepat"`), subheadline 5 layanan, input **Lacak Resi Cepat** inline (`AK-2026...` + tombol `Lacak`), CTA `Cek Ongkir Sekarang` & `Daftar Jadi Mitra Kurir`; sisi kanan artwork `hero-courier-mascot.png` + *floating live tracker preview card* (status resi contoh & rating 4.9/5).
  3. **Grid 5 Layanan Resmi (Simetris Penuh — 5 Kolom di `1440px`, 5-item rapi tanpa bolong di `1024px`, stack 1 kolom / slider di `390px`):**
     - Kartu `Makanan`, `Minuman`, `Pasar`, `Paket`, `Barang` masing-masing dengan gambar PNG kaya (`service-*.png`), deskripsi layanan spesifik, estimasi mulai tarif, dan tombol klik ke Kalkulator Ongkir dengan layanan otomatis terpilih.
  4. **Kalkulator Cek Ongkir Antar-Kecamatan (2-Panel Kiri-Kanan):**
     - **Form Fields:**
       - `service_type` (Select custom `<x-select>` ber-`<label for>`: `Makanan`, `Minuman`, `Pasar`, `Paket`, `Barang`; required).
       - `origin_zone_id` (Select Zona Kecamatan Asal; required).
       - `destination_zone_id` (Select Zona Kecamatan Tujuan; required).
       - `estimated_weight_kg` (Number, min `0.5`, max `100`, step `0.5`; tampil/aktif untuk `Paket`/`Barang`, opsional `1` kg default untuk lainnya).
       - `estimated_item_cost_idr` (Number, min `0`, max `5000000`; tampil/aktif untuk `Makanan`/`Minuman`/`Pasar` untuk menghitung Biaya Jasa Titip bila pakai talangan).
       - `promo_code` (Text, optional, uppercase).
     - **Output Panel Kanan:** Rincian jarak Haversine (`km`), Tarif Dasar, Tarif Jarak, Tambahan Berat (>5kg), Biaya Jasa Titip, Diskon Promo, **Total Estimasi Ongkir**, dan estimasi waktu tempuh.
  5. **Cara Kerja 4 Langkah (`1 -> 2 -> 3 -> 4`):** *Pilih Layanan*, *Isi Rincian & Alamat*, *Kurir Jemput & Pantau Live*, *Verifikasi PIN 4-Digit*.
  6. **Testimoni Pelanggan & Kurir (Grid Simetris 3 Kartu):** 3 kartu review berimbang (bukan 1 kartu lebar sendirian!) menampilkan avatar, nama, layanan yang dipakai, rating 5 bintang, dan ulasan nyata berbahasa Indonesia.
  7. **CTA Banner Daftar Mitra Kurir & Footer Lengkap:** Link ke `/track`, kalkulator, dan kontak operasional kota.

#### Menu W2: Halaman Cek Resi Publik (`/track` & `/track/{resi}`)
- **Form Pencarian:** Input `resi_number` (uppercase trim, placeholder `Contoh: AK-20261202-0001`), tombol `Lacak Sekarang`.
- **4 UI States:**
  - *Initial/Empty Prompt:* Ilustrasi `empty-orders.png` + contoh nomor resi demo yang dapat diklik sekali untuk mencoba langsung.
  - *Loading:* Skeleton card timeline.
  - *Not Found (`404`):* Pesan `"Nomor resi tidak ditemukan. Pastikan format AK-YYYYMMDD-XXXX benar."` + tombol cari ulang.
  - *Success:* Header kartu resi (Nomor Resi, Badge Layanan, Badge Status, Estimasi Jarak & Waktu), Visual Peta Rute SVG antar-koordinat zona asal -> tujuan, **Timeline 4-Tahap** lengkap dengan timestamp setiap perpindahan status (`status_logs`), Nama Depan Kurir + Jenis Motor + Plat disensor sebagian (mis. `B 4*** XY`), serta **Galeri Foto Bukti Paket / Nota Belanja & Bukti Serah Terima** (jika tersedia).

#### Menu W3: Halaman Pesan Cepat & Portal Pelanggan Web (`/login`, `/register`, `/pesan`, `/pesanan`)
- Agar alur Web juga mendukung pelanggan yang ingin memesan dari browser serta tombol `Masuk` admin/pelanggan terarah jelas:
  - `/login` & `/register`: Form login & daftar akun pelanggan (email/HP + kata sandi) dan link daftar mitra kurir (`/daftar-kurir`).
  - `/daftar-kurir`: Form pendaftaran Mitra Kurir berbasis web (Nama, No. HP, Email, Kata Sandi, Plat Motor, Jenis Motor, Zona Utama) yang langsung menyimpan akun `courier` berstatus `pending_verification`.
  - `/pesan` (Pelanggan terautentikasi): Wizard order web 5 layanan identik dengan alur kalkulator + input daftar item belanja / detail paket + metode bayar -> redirect ke halaman detail resi (`/pesanan/{resi}`) yang menampilkan **PIN 4-digit**, timeline live, chat kurir, dan rating setelah selesai.

---

### 4.2 Web Admin Pusat (`/admin/*` — Laravel Blade + Tailwind CSS)

> **Layout Global Admin:** Sidebar kiri persisten di desktop (`1024px`, `1440px`) dengan badge jumlah antrean real-time (`Order Menunggu Kurir`, `Kurir Pending`, `Top-Up Pending`, `Withdraw Pending`), drawer menu di mobile (`390px`), topbar dengan info Admin login + tombol keluar.

#### Menu A1: Dashboard Admin (`/admin/dashboard`)
- **6 Kartu KPI Hari Ini (Grid Simetris 3x2 di Desktop, 2x3 di Tablet, 1-kolom rapi di `390px`):**
  1. `Order Masuk Hari Ini` (total + breakdown mini per 5 layanan: Makanan, Minuman, Pasar, Paket, Barang).
  2. `Order Sedang Berjalan` (`menuju_jemput` + `belanja_diambil` + `dalam_pengantaran`).
  3. `Order Selesai Hari Ini` (`selesai`).
  4. `Omzet Ongkir Hari Ini` (`Rp ...`, `tabular-nums`).
  5. `Pendapatan Komisi Bersih Kota` (`Rp ...`).
  6. `Total COD / Talangan Berjalan & Kurir Online` (`Rp ...` | `X Kurir Online`).
- **Grafik SVG 7 Hari Terakhir:** Grafik batang/garis bersih tanpa tabrakan label menunjukkan tren `Jumlah Order` dan `Omzet Ongkir` 7 hari terakhir.
- **Panel Pengingat Urgent (Actionable Alert):** Daftar order berstatus `menunggu_kurir` yang belum mendapatkan kurir > 5 menit, dilengkapi tombol pintasan `Tugaskan Sekarang` menuju modal/detail Live Dispatch.

#### Menu A2: Live Dispatch & Manajemen Order (`/admin/orders` & `/admin/orders/{id}`)
- **Filter, Search, Sort & Paginasi:**
  - `search`: Nomor Resi, Nama Pelanggan, Nama Kurir, Alamat.
  - `service_type`: Semua, `Makanan`, `Minuman`, `Pasar`, `Paket`, `Barang`.
  - `status`: Semua, `Menunggu Kurir`, `Menuju Jemput`, `Belanja/Diambil`, `Dalam Pengantaran`, `Selesai`, `Dibatalkan`.
  - `payment_method`: Semua, `Tunai di Penjemput`, `COD di Penerima`, `Transfer/Saldo`.
  - `date_from` & `date_to`, `sort` (`newest`, `oldest`, `highest_total`), Paginasi `15` item/halaman.
- **Tombol Aksi Header:** `Export CSV` (mengunduh CSV dengan filter aktif; seluruh sel teks diawali `'` jika dimulai dengan `=`, `+`, `-`, `@`, `\t`, `\r` untuk mencegah CSV Formula Injection).
- **Tabel Desktop -> Card List di `390px`:** Menampilkan Resi, Layanan (badge warna), Pelanggan, Rute Zona, Metode Bayar & Total (`ongkir + talangan`), Kurir (atau badge `"Belum Ada Kurir"`), Status, dan tombol `Detail / Dispatch`.
- **Halaman/Modal Detail Order (`/admin/orders/{id}`):**
  - Rincian alamat penjemputan & tujuan + peta rute zona.
  - **Rincian Khusus Layanan:**
    - Untuk `Makanan`/`Minuman`/`Pasar`: Tabel daftar item belanjaan (`nama_item`, `qty`, `catatan`) & nominal `Estimasi Talangan`.
    - Untuk `Paket`/`Barang`: Detail isi barang, estimasi berat (`kg`), biaya tambahan berat (>5 kg).
  - Rincian tagihan lengkap + potongan promo + komisi platform + pendapatan bersih kurir.
  - **Galeri Foto Bukti Nota/Paket & Bukti Serah Terima** (klik untuk perbesar).
  - **Log Chat In-App** (read-only audit antara pelanggan & kurir).
  - **Panel Live Dispatch:**
    - Jika `menunggu_kurir`: Dropdown pilih kurir aktif (menampilkan nama, zona, status Online/Offline, saldo deposit) + tombol `Tugaskan Kurir Manual`.
    - Jika `menuju_jemput`: Tombol `Batalkan Penugasan Kurir` (kembalikan ke Bursa `menunggu_kurir`).
    - Jika `menunggu_kurir` / `menuju_jemput`: Tombol `Batalkan Order` + input alasan wajib (memulihkan kuota promo secara atomik).

#### Menu A3: Zona Kecamatan & Tarif Ongkir (`/admin/zones`)
- **Search & Filter:** Cari nama kecamatan/kelurahan, filter status (`Aktif`/`Nonaktif`), paginasi `15` per halaman.
- **Tabel/Card:** Kode Zona, Nama Kecamatan, Kelurahan Cakupan, Koordinat (`latitude`, `longitude`), Tarif Dasar (`base_fare_idr`), Tarif Per Km (`per_km_fare_idr`), Status Aktif, Tombol `Edit` & `Toggle Status` / `Hapus` (tolak hapus jika sudah dipakai order aktif -> sarankan nonaktifkan).
- **Modal/Form Tambah & Edit Zona:**
  - `name` (string, required, max 100, contoh: `Kecamatan Lowokwaru`)
  - `code` (string, required, unique, uppercase max 20, contoh: `MLG-LWK`)
  - `subdistricts` (string, optional, max 255, contoh: `Dinoyo, Ketawanggede, Tlogomas`)
  - `latitude` (numeric, required, `-90` s/d `90`, desimal 6 digit)
  - `longitude` (numeric, required, `-180` s/d `180`, desimal 6 digit)
  - `base_fare_idr` (integer, required, min `3000`, max `100000`)
  - `per_km_fare_idr` (integer, required, min `1000`, max `50000`)
  - `is_active` (boolean)

#### Menu A4: Manajemen Mitra Kurir (`/admin/couriers`)
- **Tab Filter:** `Semua`, `Menunggu Verifikasi` (badge jumlah), `Aktif`, `Ditangguhkan (Suspended)`.
- **Search & Filter:** Cari Nama, No. HP, Plat Motor; filter Zona Utama & Status Online (`Online`/`Offline`). Paginasi `15`.
- **Detail & Aksi per Kurir:**
  - Data identitas: Nama, No. HP, Email, Plat Motor, Jenis Motor, Zona Utama, Saldo Deposit (`deposit_balance_idr`), Rating Rata-Rata, Total Order Selesai, Kewajiban COD Belum Disetor.
  - **Aksi Verifikasi (`pending_verification`):** Tombol `Setujui Mitra` (ubah status ke `active`) atau `Tolak` (wajib isi `rejection_reason`, status ke `rejected`).
  - **Aksi Operasional (`active`/`suspended`):** Tombol `Tangguhkan (Suspend)` (wajib isi alasan, otomatis paksa `is_online = false` & cabut sesi token aktif jika perlu) atau `Aktifkan Kembali`.

#### Menu A5: Keuangan Kota: Top-Up, Withdraw & Rekonsiliasi COD (`/admin/finance`)
Memiliki **3 Tab Utama**:
1. **Tab Approval Top-Up Saldo Kurir:**
   - Filter status (`pending`, `approved`, `rejected`), cari nama kurir/referensi.
   - Menampilkan: Tanggal, Nama Kurir, Nominal Top-Up (`amount_idr`), Metode/Bank Pengirim, Preview **Foto Bukti Transfer** (modal zoom), Status, dan Aksi (`Setujui` / `Tolak`).
   - Klik `Setujui` -> `DB::transaction + lockForUpdate()` -> saldo kurir bertambah atomik & tercatat di `wallet_transactions`. Klik `Tolak` -> wajib isi alasan penolakan.
2. **Tab Approval Withdraw (Pencairan Saldo):**
   - Filter status (`pending`, `approved`, `rejected`), cari nama kurir/rekening.
   - Menampilkan: Tanggal, Nama Kurir, Nominal Tarik (`amount_idr`), Bank/E-Wallet, No. Rekening & Nama Pemilik, Status, dan Aksi (`Setujui & Tandai Sudah Transfer` + input nomor referensi transfer; atau `Tolak & Kembalikan Saldo` + alasan wajib).
3. **Tab Rekonsiliasi Setoran COD & Talangan Harian:**
   - Filter tanggal, status (`pending`, `reconciled`), cari kurir/resi.
   - Menampilkan: Nomor Resi, Kurir, Tanggal Order Selesai, Metode Bayar (`cod_penerima`/`tunai_penjemput`), Nominal Tunai/COD Diterima Kurir, Fee Komisi Kota, Status Rekonsiliasi, dan tombol `Konfirmasi Rekonsiliasi Lunas` (atomik mencatat `reconciled_at` & `reconciled_by`).

#### Menu A6: Kode Promo Ongkir (`/admin/promos`)
- **Filter & Search:** Cari kode promo/judul, filter status (`Aktif`, `Kadaluarsa`, `Nonaktif`), paginasi `15`.
- **Form Tambah/Edit Promo:**
  - `code` (string, required, uppercase alphanumeric max 24, unique, contoh: `HEMATKOTA10`)
  - `title` (string, required, max 120)
  - `discount_type` (`flat` | `percent`, required)
  - `discount_value` (integer, required, min `1`; jika `percent` max `100`)
  - `max_discount_idr` (integer, nullable/required jika `percent`, min `1000`)
  - `min_order_idr` (integer, required, min `0`)
  - `max_quota` (integer, required, min `1`)
  - `per_user_limit` (integer, required, min `1`, default `1`)
  - `starts_at` & `ends_at` (datetime, `ends_at >= starts_at`)
  - `is_active` (boolean)

#### Menu A7: Manajemen Pelanggan (`/admin/customers`)
- **Search & Paginasi:** Cari nama, email, atau no. HP pelanggan (`15`/halaman).
- **Tabel/Card:** Nama, Kontak, Jumlah Alamat Favorit, Total Order, Total Belanja Ongkir, Status Akun (`Aktif`/`Nonaktif`), serta tombol lihat riwayat order pelanggan & toggle aktif/nonaktif akun.

#### Menu A8: Pengaturan Kota (`/admin/settings`)
- **Form Pengaturan Tunggal (Single-City Config):**
  - `city_name` (string, required, contoh: `Kota Malang`)
  - `platform_commission_percent` (numeric, required, `1` s/d `50`, default `15` %)
  - `jastip_fee_idr` (integer, required, `0` s/d `50000`, default `3000` — biaya jasa titip khusus Makanan/Minuman/Pasar saat ada talangan)
  - `extra_weight_threshold_kg` (numeric, required, default `5`)
  - `extra_weight_fare_per_kg_idr` (integer, required, `0` s/d `50000`, default `2000`)
  - `min_courier_deposit_idr` (integer, required, `0` s/d `500000`, default `20000` — saldo minimal kurir agar bisa ambil order)
  - `support_whatsapp` (string, required, validasi format no. telepon)

---

### 4.3 Aplikasi Mobile Flutter (`mobile-app/`)

> **Arsitektur 1 Aplikasi Dual-Mode:** Aplikasi mendukung `kIsWeb` dan Android. Saat lebar layar browser `>= 680px`, shell aplikasi dibungkus bingkai ponsel terpusat (`maxWidth: 440px`) di atas latar gradasi lembut `#0F296B` -> `#1E293B` dengan bayangan elegan. Token disimpan di `flutter_secure_storage`. Seluruh font memakai file `.ttf` lokal di `assets/fonts/` (`PlusJakartaSans`). Tidak ada pemanggilan `db.execute('PRAGMA ...')` di Android `sqflite`.

#### Layar M1: Onboarding & Welcome Screen (Mengacu Phone 1 di `QuickDrop Delivery App.jpg`)
- Latar atas Royal Cobalt Blue gradien dengan siluet skyline kota halus + Logo SVG/PNG **AntarKota** + tagline `Makanan • Minuman • Pasar • Paket • Barang` + maskot `hero-courier-mascot.png`.
- Bottom white curved sheet (`topLeft/topRight radius 36dp`): 3 slide onboarding interaktif dengan dot indicator + tombol pill gelap/biru kontras tinggi `Mulai Sekarang ->`.

#### Layar M2: Autentikasi (Masuk, Daftar Pelanggan, & Daftar Mitra Kurir)
- **Layar Masuk:** Segmented pill di atas form: **Pelanggan** | **Mitra Kurir** (memilih konteks UX login & mengarahkan pendaftaran yang sesuai), input `Email atau No. HP`, input `Kata Sandi` (toggle mata), tombol pill `Masuk`, tautan daftar (`Daftar Pelanggan Baru` / `Daftar Mitra Kurir`).
  - *Security Guard:* Dilarang menanam tombol quick-login / password plaintext di release build! Hanya tampil jika `kDebugMode && const bool.fromEnvironment('ENABLE_DEMO_AUTH', defaultValue: false)`.
- **Layar Daftar Pelanggan:** `Nama Lengkap`, `No. HP`, `Email`, `Kata Sandi`, `Konfirmasi Kata Sandi`. Validasi form + tangkap semua `ApiException` & error umum (`catch (e)`).
- **Layar Pendaftaran Mitra Kurir:** `Nama Lengkap`, `No. HP`, `Email`, `Kata Sandi`, `Konfirmasi Kata Sandi`, `Plat Nomor Motor` (contoh `N 4218 AB`), `Jenis/Merek Motor` (contoh `Honda Vario 160`), `Zona Kecamatan Utama` (dropdown dari `GET /api/v1/zones`). Setelah daftar sukses, kurir masuk ke **Layar Status Verifikasi Pending** (menampilkan status, data kendaraan, dan tombol `Refresh Status` / `Keluar`).

#### Layar M3–M7: MODE PELANGGAN (4 Tab Bottom Bar: `Beranda`, `Pesanan`, `Lacak`, `Profil`)

1. **Tab Beranda Pelanggan (Layar M3 — Adopsi Penuh Phone 2 & Long Screen `QuickDrop Delivery App.jpg`):**
   - **Curved Header Biru Gradien (`#0F296B` -> `#1D4ED8`):**
     - Sapaan `"Halo, [Nama Depan]! 👋"` + subjudul `"Mau kirim atau titip beli apa hari ini?"` + Avatar bulat kanan atas (tap ke Profil).
     - **Floating Address Pill** berwarna putih lembut di dalam area lengkung header: ikon pin oranye + label `"Antar ke"` + nama & alamat Alamat Favorit aktif + panah dropdown (tap untuk membuka bottom sheet pilih/tambah Alamat Favorit).
   - **Bilah Lacak / Cari Cepat:** Search pill untuk langsung cari layanan atau ketik nomor resi.
   - **Baris 5 Layanan Resmi AntarKota:** 5 ubin kartu putih membulat berbayang lembut (TANPA border abu-abu kasar) menampilkan artwork PNG kaya `service-makanan.png`, `service-minuman.png`, `service-pasar.png`, `service-paket.png`, `service-barang.png` dalam tata letak simetris (horizontal scroll/5-tile pill bar yang selalu pas di `390px` tanpa celah `3+2` timpang!) -> tap langsung membuka **Order Wizard** untuk layanan tersebut.
   - **Shortcut Order Berjalan (Jika ada order aktif):** Mini-card interaktif `"Lacak Pesanan Anda"` menampilkan `#AK-...`, badge status, progress bar 4 tahap, & tombol cepat ke Live Tracking.
   - **Section Merchant / Rekomendasi Populer (`Lihat Semua ->`):** Kartu horizontal/list berfoto nyata (`merchant-warung-nusantara.png`, `merchant-kopi-kota.png`, `merchant-pasar-pagi.png`) + estimasi waktu + rating bintang + tombol `Titip Beli` (otomatis mengisi wizard dengan nama toko & item rekomendasi!).
   - **Banner Promo 3D:** Banner gradien dengan `promo-banner-gift.png` menampilkan kode promo aktif dari API (`GET /api/v1/promos/active`) + tombol `Salin Kode`.
   - **Section Cara Kerja (4 Langkah Ringkas):** 4 langkah bernomor bulat biru-oranye (`Pilih Layanan`, `Isi Detail`, `Pantau Kurir`, `PIN Serah Terima`).

2. **Order Wizard & Ringkasan Checkout (Layar M4 — Multi-Step Modal/Page):**
   - **Step 1 (Alamat & Zona):** Pilih Alamat Jemput (dari Alamat Favorit atau input alamat manual + Zona Kecamatan Asal) & Alamat Tujuan (dari Alamat Favorit atau input alamat manual + Zona Kecamatan Tujuan + Nama & No. HP Penerima).
   - **Step 2 (Detail Khusus 5 Layanan):**
     - **Makanan / Minuman / Pasar:** Input Nama Toko/Warung/Pasar (opsional) + Dynamic **Daftar Item Belanja** (Tombol `+ Tambah Item`; setiap item punya `nama_item`, `qty`, `catatan` seperti *"pedas sedang"*, *"less ice"*, *"sayur segar"*) + Input `Estimasi Harga Barang / Modal Talangan (Rp)` (numeric).
     - **Paket / Barang:** Input `Detail Isi Paket / Barang` (required), Input `Estimasi Berat (kg)` (stepper `0.5 kg` s/d `100 kg`), Switch `Barang Mudah Pecah (Fragile)` + Catatan Penjemputan.
   - **Step 3 (Ringkasan Order & Pembayaran — Mengacu Layar `My Cart` di Attachment):**
     - Menampilkan rincian item/paket, jarak (`km`), rincian ongkir transparan (`Tarif Dasar`, `Tarif Jarak`, `Tambahan Berat >5kg`, `Jasa Titip`, `Diskon Promo`), `Estimasi Talangan`, dan `Grand Total`.
     - Input `Punya kode promo?` + tombol `PAKAI` (validasi ke `/api/v1/orders/quote`).
     - Radio Card **Metode Pembayaran**: `Tunai di Penjemput`, `COD di Penerima (Talangan Kurir)`, `Transfer / Saldo`.
     - Tombol penuh `52dp` `Pesan Kurir Sekarang` dengan loading spinner & `Idempotency-Key`.

3. **Tab Pesanan Saya (Layar M5 — Mengacu Layar `My Orders` + Anti Layar Kosong >40%):**
   - Segmented Tab: `Berjalan` | `Riwayat Selesai`.
   - Filter chip layanan (`Semua`, `Makanan`, `Minuman`, `Pasar`, `Paket`, `Barang`) + Search resi.
   - Kartu order berbayang lembut menampilkan ikon layanan, Resi `#AK-...`, rute kecamatan, badge status berwarna, total biaya, dan tombol cepat (`Lacak & PIN` untuk order berjalan; `Pesan Lagi` / `Beri Rating` untuk order selesai).
   - **Pengisi Ruang Bermakna (Zero >40% Empty Space):** Di bawah daftar (terutama jika hanya 1–2 order aktif), tampilkan kartu **Ringkasan Aktivitas Bulan Ini** (total kirim, layanan favorit) + kartu **Shortcut Pesan Cepat 5 Layanan** agar layar tetap padat informasi dan proporsional.

4. **Layar Live Tracking, PIN 4-Digit, Chat & Rating (Layar M6 — Mengacu Phone 3 di `QuickDrop Delivery App.jpg`):**
   - Dapat diakses dari Tab `Lacak` atau klik order berjalan. (Jika tab `Lacak` dibuka tanpa memilih order, otomatis menampilkan order berjalan terbaru, atau empty state berilustrasi `empty-orders.png` + tombol `Buat Order Baru`).
   - **Bagian Atas (~45% tinggi layar):** Peta Kota Vektor Bertingkat (*CustomPainter* kaya: blok kota, taman hijau, sungai/jalan utama, rute lengkung biru-oranye, pin toko/jemput, pin tujuan oranye, marker skuter kurir yang posisinya bergerak proporsional terhadap tahap status) + header bar kembali.
   - **Floating Curved Sheet (Overlapping Map):**
     - Nomor Resi + Status Terkini + Pill `Estimasi Tiba: X mnt`.
     - **Stepper 4-Tahap Horizontal** dengan ikon centang & jam real-time (`Menunggu/Jemput`, `Belanja/Ambil`, `Diantar`, `Selesai`).
     - **Kartu PIN 4-Digit Serah Terima:** Tampil mencolok dengan 4 kotak digit besar (`7 4 9 2`) + keterangan `"Berikan PIN ini ke kurir hanya saat barang/pesanan diterima"`.
     - **Kartu Mitra Kurir (Saat sudah diambil):** Avatar kurir, Nama Kurir, Plat & Jenis Motor, Rating, dan tombol bulat `Chat` (membuka **Layar Chat In-App** realtime-polling) + tombol `Detail Item / Foto Bukti` (menampilkan foto nota/paket yang diupload kurir!).
     - Tombol `Batalkan Pesanan` (muncul **hanya** saat status masih `menunggu_kurir`).
     - **Modal/Kartu Rating (Muncul saat status `selesai` dan belum di-review):** Bintang interaktif `1–5` + kolom komentar ulasan + tombol `Kirim Ulasan`.

5. **Tab Profil & Alamat Favorit Pelanggan (Layar M7 — Mengacu Layar `Profile` di Attachment):**
   - Header profil dengan avatar, nama, email/no. HP, dan 2 mini-KPI (`Order Selesai`, `Alamat Tersimpan`).
   - Daftar menu berikon vektor dalam kartu elevasi lembut:
     - `Alamat Favorit (Rumah / Kantor / Toko)` -> Layar/Sheet CRUD Alamat Favorit (`label`, `recipient_name`, `recipient_phone`, `zone_id`, `full_address`, `notes`, `is_default`).
     - `Pesanan Saya` -> pindah ke Tab Pesanan.
     - `Notifikasi Status` (toggle preferensi lokal/akun).
     - `Pusat Bantuan & Syarat Layanan` -> sheet info operasional & kontak WhatsApp Admin Kota.
     - `Keluar` -> konfirmasi logout + hapus token di `flutter_secure_storage`.

---

#### Layar M8–M12: MODE MITRA KURIR (4 Tab Bottom Bar: `Bursa`, `Aktif`, `Dompet`, `Profil`)

1. **Tab Bursa Order Kota (Layar M8):**
   - **Header Kurir Bergradien Biru:** Avatar kurir, Nama & Zona Utama, **Toggle Besar `Online Siap Narik` / `Offline`**, serta 2 pill metrik ringkas: `Saldo Deposit: Rp ...` & `Setoran COD: Rp ...` (dengan peringatan kuning/merah jika saldo deposit di bawah `min_courier_deposit_idr` + pintasan `Top-Up`).
   - **Filter Layanan:** Chips `Semua`, `Makanan`, `Minuman`, `Pasar`, `Paket`, `Barang` + filter `Zona Saya` / `Semua Zona`.
   - **Daftar Kartu Order Bursa:**
     - Badge warna 5 layanan (`Makanan`/`Minuman`/`Pasar`/`Paket`/`Barang`), Resi `#AK-...`, Zona Asal -> Zona Tujuan, estimasi jarak (`km`).
     - Ringkasan singkat item/berat (mis. `"3 item belanja • Talangan Rp 65.000"` atau `"Paket • 2.5 kg"`), Metode Bayar (`COD`/`Tunai`/`Saldo`), Ongkir total & **Estimasi Pendapatan Bersih Kurir**.
     - Tombol penuh (`>= 52dp`) **`Ambil Order`** -> memanggil `POST /api/v1/courier/orders/{id}/take` dengan proteksi `409 Conflict` & `422 Saldo Kurang`.

2. **Tab Order Aktif Kurir (Layar M9 — Zero >40% Empty Space!):**
   - Jika tidak ada order aktif: tampilkan ilustrasi `empty-orders.png` + ringkasan performa hari ini (`Order Selesai`, `Pendapatan Bersih Hari Ini`, `Status Online`) + tombol `Cari Order di Bursa`.
   - Jika ada order aktif (dan jika >1 order aktif, pilih di switcher atas):
     - Header Resi + Badge Layanan + Badge Metode Bayar (`COD` / `Tunai` / `Saldo`) + Nama & Alamat Jemput -> Tujuan + tombol `Chat Pelanggan` & `Salin Alamat`.
     - **Checklist & Rincian Muatan:** Daftar item belanja (dengan estimasi modal talangan) atau detail paket/berat (`kg`).
     - **Area Foto Bukti Paket / Nota Belanja:** Picker kamera/galeri -> preview thumbnail -> tombol `Upload Foto Bukti`.
     - **Tombol Aksi Step-by-Step Besar (`height >= 52dp`):**
       - Saat `menuju_jemput`: Tombol **`Sudah Ambil / Selesai Belanja`** (mendorong upload foto bukti paket/nota terlebih dahulu atau bersamaan) -> status `belanja_diambil`.
       - Saat `belanja_diambil`: Tombol **`Mulai Pengantaran ke Tujuan`** -> status `dalam_pengantaran`.
       - Saat `dalam_pengantaran`: Kartu **Verifikasi PIN 4-Digit Penerima** (4 kotak input angka besar + tombol **`Verifikasi PIN & Selesaikan Order`**). Jika ada order `cod_penerima`, tampilkan kotak konfirmasi nominal uang tunai yang harus ditagih (`Ongkir + Talangan`).
     - **Ringkasan Keuangan Order di Bagian Bawah:** Komisi Platform, Pendapatan Bersih Kurir, dan Dampak ke Saldo Deposit agar bagian bawah layar padat, informatif, dan membantu kurir.

3. **Tab Dompet, Mutasi, Top-Up & Withdraw (Layar M10):**
   - **Kartu Saldo Deposit Utama:** Menampilkan `Saldo Deposit Tersedia`, `Kewajiban Setoran COD Belum Rekonsiliasi`, `Total Pendapatan Hari Ini`, serta 2 tombol aksi sejajar (`>= 48dp`): **`Ajukan Top-Up`** dan **`Tarik Saldo (Withdraw)`**.
   - **Modal/Layar Ajukan Top-Up:** Input `Nominal Top-Up (Rp)` (min `20000`), pilih rekening tujuan Admin, upload `Foto Bukti Transfer` (`image/jpeg`/`png`), tombol `Kirim Pengajuan Top-Up`.
   - **Modal/Layar Ajukan Withdraw:** Info saldo tersedia, input `Nominal Tarik (Rp)` (min `25000`, max saldo tersedia), `Nama Bank / E-Wallet`, `Nomor Rekening`, `Nama Pemilik Rekening`, tombol `Ajukan Pencairan`.
   - **Daftar Riwayat Mutasi & Pengajuan (`wallet_transactions`, `topup_requests`, `withdraw_requests`):** Segmented filter `Mutasi Saldo` | `Status Top-Up` | `Status Withdraw` lengkap dengan badge status (`Menunggu`, `Disetujui`, `Ditolak` + alasan jika ditolak).

4. **Layar Chat In-App (Layar M11 — Dipakai Pelanggan & Kurir):**
   - Header info lawan bicara & nomor resi `#AK-...`.
   - Bubble chat kanan-kiri (biru untuk pengirim, putih berbayang lembut untuk lawan bicara) + timestamp + auto-polling setiap 4 detik saat layar terbuka (tanpa error jika background).
   - Input teks + tombol kirim (`>= 48dp`).

5. **Tab Profil Mitra Kurir (Layar M12):**
   - Header gradien biru: Avatar kurir, Nama, Rating Bintang, Status Verifikasi (`Terverifikasi Aktif`), Plat & Jenis Motor, Zona Utama.
   - Kartu Statistik Kinerja (`Total Order Selesai`, `Order Bulan Ini`, `Saldo Deposit`).
   - Menu: `Ubah Zona Utama & Info Kendaraan` (jika diizinkan/request), `Riwayat Order Selesai`, `Pusat Bantuan Mitra`, `Keluar`.

---

## 5. Arsitektur Data (ERD) & Kontrak Endpoint Web/API

### 5.1 Konfigurasi Database & Reliabilitas Wajib (SQLite Lokal & Security)
1. **`.env` & `config/database.php`:**
   - `DB_CONNECTION=sqlite`
   - `CACHE_STORE=file` (**WAJIB**, dilarang `database` agar tidak terjadi `SQLITE_BUSY` saat request paralel!)
   - `SESSION_DRIVER=file`
   - Pada koneksi `sqlite`: `'busy_timeout' => 5000`, `'journal_mode' => 'WAL'`, `'foreign_keys' => true`.
2. **Keamanan Model & Upload:**
   - Field sensitif (`role`, `is_active`, `verification_status`, `deposit_balance_idr`, `verified_at`, `handover_pin`, `platform_commission_idr`) **TIDAK BOLEH** berada di `$fillable` yang diisi langsung dari `$request->all()`; wajib menggunakan `$request->validated()` melalui `FormRequest` dan mutasi lewat `Service` layer.
   - Setiap upload gambar (`proof_photo`, `receipt_photo`, `transfer_proof`) wajib lolos validasi MIME aktual (`mimes:jpg,jpeg,png,webp`, max `5120` KB) dan di-re-encode di server (GD) untuk menghapus EXIF metadata.

### 5.2 Skema Tabel (ERD) & Indeks
1. **`users`**
   - `id` (PK), `name` (string), `email` (string, unique), `phone` (string, unique), `password` (string hashed), `role` (enum/string: `admin`, `customer`, `courier`; index), `avatar_path` (nullable string), `is_active` (boolean default true), `created_at`, `updated_at`.
2. **`zones`**
   - `id` (PK), `code` (string, unique), `name` (string), `subdistricts` (nullable string), `latitude` (decimal 10,6), `longitude` (decimal 10,6), `base_fare_idr` (unsigned integer), `per_km_fare_idr` (unsigned integer), `is_active` (boolean default true; index), `created_at`, `updated_at`.
3. **`courier_profiles`**
   - `id` (PK), `user_id` (FK `users.id` unique), `home_zone_id` (FK `zones.id`; index), `vehicle_type` (string), `vehicle_plate` (string), `verification_status` (string: `pending_verification`, `active`, `suspended`, `rejected`; index), `rejection_reason` (nullable text), `is_online` (boolean default false; index), `deposit_balance_idr` (bigInteger default 0), `rating_avg` (decimal 3,2 default 5.00), `completed_orders_count` (unsigned integer default 0), `verified_at` (nullable timestamp), `created_at`, `updated_at`.
4. **`customer_addresses`**
   - `id` (PK), `user_id` (FK `users.id`; index), `zone_id` (FK `zones.id`), `label` (string: `Rumah`, `Kantor`, `Toko`, `Lainnya`), `recipient_name` (string), `recipient_phone` (string), `full_address` (text), `notes` (nullable string), `is_default` (boolean default false), `created_at`, `updated_at`.
5. **`city_settings`**
   - `id` (PK), `city_name` (string), `platform_commission_percent` (decimal 5,2), `jastip_fee_idr` (unsigned integer), `extra_weight_threshold_kg` (decimal 5,2), `extra_weight_fare_per_kg_idr` (unsigned integer), `min_courier_deposit_idr` (unsigned integer), `support_whatsapp` (string), `updated_at`, `created_at`.
6. **`promo_codes`**
   - `id` (PK), `code` (string, unique), `title` (string), `discount_type` (string: `flat`, `percent`), `discount_value` (unsigned integer), `max_discount_idr` (nullable unsigned integer), `min_order_idr` (unsigned integer default 0), `max_quota` (unsigned integer), `used_count` (unsigned integer default 0), `per_user_limit` (unsigned integer default 1), `starts_at` (timestamp), `ends_at` (timestamp), `is_active` (boolean default true; index), `created_at`, `updated_at`.
7. **`orders`**
   - `id` (PK), `resi_number` (string, unique), `idempotency_key` (nullable string, unique), `customer_id` (FK `users.id`; index), `courier_id` (nullable FK `users.id`; index), `service_type` (string: `makanan`, `minuman`, `pasar`, `paket`, `barang`; index), `status` (string: `menunggu_kurir`, `menuju_jemput`, `belanja_diambil`, `dalam_pengantaran`, `selesai`, `dibatalkan`; index), `payment_method` (string: `tunai_penjemput`, `cod_penerima`, `saldo_transfer`; index), `origin_zone_id` (FK `zones.id`; index), `destination_zone_id` (FK `zones.id`; index), `pickup_address` (text), `pickup_contact_name` (string), `pickup_contact_phone` (string), `dropoff_address` (text), `recipient_name` (string), `recipient_phone` (string), `merchant_name` (nullable string), `package_description` (nullable text), `is_fragile` (boolean default false), `estimated_weight_kg` (decimal 6,2 default 1.00), `distance_km` (decimal 6,2), `base_fare_idr` (unsigned integer), `distance_fare_idr` (unsigned integer), `weight_surcharge_idr` (unsigned integer default 0), `jastip_fee_idr` (unsigned integer default 0), `promo_code_id` (nullable FK `promo_codes.id`), `discount_idr` (unsigned integer default 0), `delivery_fee_total_idr` (unsigned integer), `estimated_item_cost_idr` (unsigned integer default 0), `grand_total_idr` (unsigned integer), `platform_commission_idr` (unsigned integer default 0), `courier_net_earning_idr` (unsigned integer default 0), `handover_pin` (string length 4), `pickup_proof_photo` (nullable string), `delivery_proof_photo` (nullable string), `customer_notes` (nullable text), `cancel_reason` (nullable text), `accepted_at` (nullable timestamp), `picked_up_at` (nullable timestamp), `in_transit_at` (nullable timestamp), `completed_at` (nullable timestamp), `cancelled_at` (nullable timestamp), `created_at`, `updated_at`.
8. **`order_items`** (Untuk layanan `makanan`, `minuman`, `pasar`)
   - `id` (PK), `order_id` (FK `orders.id` cascade delete; index), `item_name` (string), `qty` (unsigned integer default 1), `unit` (nullable string), `notes` (nullable string), `estimated_price_idr` (unsigned integer default 0), `created_at`, `updated_at`.
9. **`order_status_logs`**
   - `id` (PK), `order_id` (FK `orders.id` cascade delete; index), `actor_id` (nullable FK `users.id`), `from_status` (nullable string), `to_status` (string), `note` (nullable string), `created_at`, `updated_at`.
10. **`promo_usages`**
    - `id` (PK), `promo_code_id` (FK `promo_codes.id`; index), `user_id` (FK `users.id`; index), `order_id` (FK `orders.id` unique), `discount_idr` (unsigned integer), `created_at`, `updated_at`.
11. **`order_messages`** (Chat In-App)
    - `id` (PK), `order_id` (FK `orders.id` cascade delete; index), `sender_id` (FK `users.id`; index), `message` (text), `created_at`, `updated_at`.
12. **`order_reviews`** (Rating 1–5 & Ulasan)
    - `id` (PK), `order_id` (FK `orders.id` unique), `customer_id` (FK `users.id`; index), `courier_id` (FK `users.id`; index), `rating` (unsigned tinyInteger `1..5`), `comment` (nullable text), `created_at`, `updated_at`.
13. **`wallet_transactions`**
    - `id` (PK), `courier_user_id` (FK `users.id`; index), `order_id` (nullable FK `orders.id`; index), `type` (string: `topup`, `withdraw_hold`, `withdraw_refund`, `commission_deduction`, `order_earning`, `talangan_reimbursement`, `admin_adjustment`; index), `amount_idr` (bigInteger — positif kredit, negatif debit), `balance_before_idr` (bigInteger), `balance_after_idr` (bigInteger), `description` (string), `created_at`, `updated_at`.
14. **`topup_requests`**
    - `id` (PK), `courier_user_id` (FK `users.id`; index), `amount_idr` (unsigned integer), `bank_sender` (string), `proof_image_path` (string), `status` (string: `pending`, `approved`, `rejected`; index), `admin_note` (nullable text), `reviewed_by` (nullable FK `users.id`), `reviewed_at` (nullable timestamp), `created_at`, `updated_at`.
15. **`withdraw_requests`**
    - `id` (PK), `courier_user_id` (FK `users.id`; index), `amount_idr` (unsigned integer), `bank_name` (string), `account_number` (string), `account_holder` (string), `status` (string: `pending`, `approved`, `rejected`; index), `transfer_reference` (nullable string), `admin_note` (nullable text), `reviewed_by` (nullable FK `users.id`), `reviewed_at` (nullable timestamp), `created_at`, `updated_at`.
16. **`cod_reconciliations`**
    - `id` (PK), `order_id` (FK `orders.id` unique), `courier_user_id` (FK `users.id`; index), `payment_method` (string), `cash_collected_idr` (unsigned integer), `platform_commission_idr` (unsigned integer), `status` (string: `pending`, `reconciled`; index), `reconciled_by` (nullable FK `users.id`), `reconciled_at` (nullable timestamp), `created_at`, `updated_at`.

### 5.3 Kontrak Endpoint REST API (`/api/v1/...`) & Web Routes

> **Format Respons JSON Standar:**
> - Sukses: `{ "success": true, "message": "...", "data": ... }` (dengan `meta` paginasi untuk endpoint daftar).
> - Error: `{ "success": false, "message": "...", "error_code": "...", "errors": { ... } }`.

#### A. Endpoint Publik (Tanpa Token)
| Method & Path | Deskripsi | Request Payload / Query | Status Codes & Output Utama |
| :--- | :--- | :--- | :--- |
| `GET /api/v1/health` | Health check API & DB | - | `200`: `{ status: "ok", app: "AntarKota" }` |
| `GET /api/v1/zones` | Daftar zona kecamatan aktif | `?search=...` | `200`: Array zona (`id, code, name, subdistricts, base_fare_idr, per_km_fare_idr`) |
| `GET /api/v1/promos/active` | Daftar promo aktif untuk beranda | - | `200`: Array promo publik (`code, title, discount_type, discount_value, min_order_idr, ends_at`) |
| `GET /api/v1/settings/public` | Pengaturan publik kota & 5 layanan | - | `200`: `{ city_name, services, jastip_fee_idr, extra_weight_threshold_kg, extra_weight_fare_per_kg_idr, support_whatsapp }` |
| `POST /api/v1/orders/quote` | Kalkulator cek ongkir Haversine | `{ service_type, origin_zone_id, destination_zone_id, estimated_weight_kg?, estimated_item_cost_idr?, promo_code? }` | `200`: Breakdown `{ distance_km, base_fare_idr, distance_fare_idr, weight_surcharge_idr, jastip_fee_idr, discount_idr, delivery_fee_total_idr, estimated_item_cost_idr, grand_total_idr, promo_valid, promo_message }` / `422` |
| `GET /api/v1/track/{resi}` | Lacak resi publik (Sanitized!) | Path `resi` | `200`: Resi, layanan, status, zona asal/tujuan, kurir (nama depan + motor), `logs`, `pickup_proof_photo_url`, `delivery_proof_photo_url` (TANPA HP/alamat detil/PIN/komisi) / `404` |

#### B. Autentikasi (`/api/v1/auth/...`, `throttle:auth`)
| Method & Path | Deskripsi | Request Payload | Status Codes |
| :--- | :--- | :--- | :--- |
| `POST /api/v1/auth/register` | Daftar Pelanggan baru | `{ name, email, phone, password, password_confirmation }` | `201`: `{ token, user }` / `422` |
| `POST /api/v1/auth/register-courier` | Daftar Mitra Kurir baru | `{ name, email, phone, password, password_confirmation, vehicle_type, vehicle_plate, home_zone_id }` | `201`: `{ token, user, courier_profile (status: pending_verification) }` / `422` |
| `POST /api/v1/auth/login` | Masuk Pelanggan / Kurir / Admin | `{ login (email/phone), password, device_name? }` | `200`: `{ token, user, courier_profile? }` / `401` / `422` / `429` |
| `GET /api/v1/auth/me` | Profil user login saat ini | Bearer Token | `200`: `{ user, courier_profile?, stats }` / `401` |
| `POST /api/v1/auth/logout` | Logout & hapus token aktif | Bearer Token | `200`: `{ message }` / `401` |

#### C. Pelanggan (`/api/v1/customer/...`, Role `customer`)
| Method & Path | Deskripsi | Payload / Query | Status Codes |
| :--- | :--- | :--- | :--- |
| `GET /api/v1/customer/addresses` | Daftar Alamat Favorit milik user | - | `200` / `401` / `403` |
| `POST /api/v1/customer/addresses` | Tambah Alamat Favorit | `{ zone_id, label, recipient_name, recipient_phone, full_address, notes?, is_default? }` | `201` / `422` |
| `PUT /api/v1/customer/addresses/{id}` | Edit Alamat Favorit (Own Only) | Sama seperti POST | `200` / `403` (IDOR) / `422` |
| `DELETE /api/v1/customer/addresses/{id}` | Hapus Alamat Favorit (Own Only) | - | `200` / `403` (IDOR) |
| `GET /api/v1/customer/orders` | Daftar Order milik pelanggan (Paginated) | `?status_group=ongoing\|past&service_type=...&search=...&page=1` | `200`: Paginated list + ringkasan aktivitas |
| `POST /api/v1/customer/orders` | Buat Order Baru (Idempotent + Atomic) | Header `Idempotency-Key` + `{ service_type, origin_zone_id, destination_zone_id, pickup_address, pickup_contact_name, pickup_contact_phone, dropoff_address, recipient_name, recipient_phone, payment_method, merchant_name?, package_description?, is_fragile?, estimated_weight_kg?, estimated_item_cost_idr?, promo_code?, customer_notes?, items?: [{ item_name, qty, unit?, notes?, estimated_price_idr? }] }` | `201`: Order lengkap termasuk `handover_pin` / `422` (validasi / promo habis) |
| `GET /api/v1/customer/orders/{id}` | Detail Order + Timeline + PIN + Foto Bukti | Own Only | `200` / `403` (IDOR) / `404` |
| `POST /api/v1/customer/orders/{id}/cancel` | Batalkan Order (`menunggu_kurir` only) | `{ reason? }` | `200` (kuota promo pulih) / `403` / `409` (sudah diambil) |
| `POST /api/v1/customer/orders/{id}/review` | Beri Rating 1–5 & Ulasan (`selesai` only) | `{ rating (1..5), comment? }` | `201` / `403` / `409` (sudah direview) / `422` |

#### D. Mitra Kurir (`/api/v1/courier/...`, Role `courier`)
| Method & Path | Deskripsi | Payload / Query | Status Codes |
| :--- | :--- | :--- | :--- |
| `PATCH /api/v1/courier/availability` | Toggle Online/Offline Siap Narik | `{ is_online: boolean }` | `200` / `403` (belum verifikasi/suspended) |
| `GET /api/v1/courier/pool` | Bursa Order `menunggu_kurir` (Paginated) | `?service_type=...&zone_id=...&page=1` | `200`: Array order + estimasi bersih kurir / `403` |
| `GET /api/v1/courier/orders` | Daftar Order yang ditugaskan ke kurir ini | `?status_group=active\|history&page=1` | `200` / `403` |
| `GET /api/v1/courier/orders/{id}` | Detail Order milik kurir ini | Assigned Only | `200` / `403` (IDOR) / `404` |
| `POST /api/v1/courier/orders/{id}/take` | **Ambil Order (Atomic Lock + Cek Deposit)** | - | `200` (status `menuju_jemput`) / `409` (sudah diambil kurir lain) / `422` (deposit < min) / `403` |
| `POST /api/v1/courier/orders/{id}/pickup` | Update `menuju_jemput` -> `belanja_diambil` + Foto Nota/Paket | `multipart/form-data`: `proof_photo` (file image), `note?` | `200` / `403` / `409` / `422` |
| `POST /api/v1/courier/orders/{id}/transit` | Update `belanja_diambil` -> `dalam_pengantaran` | `{ note? }` | `200` / `403` / `409` |
| `POST /api/v1/courier/orders/{id}/complete` | Verifikasi **PIN 4-Digit** -> `selesai` + Proses Komisi Atomik | `multipart/form-data` atau JSON: `handover_pin` (4 digit), `delivery_proof_photo?` | `200` / `403` / `409` / `422` (PIN salah) |
| `GET /api/v1/courier/wallet` | Ringkasan Dompet, Setoran COD & Mutasi (Paginated) | `?tab=transactions\|topups\|withdraws&page=1` | `200` |
| `POST /api/v1/courier/wallet/topup` | Ajukan Top-Up Deposit + Bukti Transfer | `multipart/form-data`: `amount_idr` (>=20000), `bank_sender`, `proof_image` | `201` / `422` |
| `POST /api/v1/courier/wallet/withdraw` | Ajukan Withdraw (Hold Saldo Atomik) | `{ amount_idr (>=25000), bank_name, account_number, account_holder }` | `201` / `422` (saldo tidak cukup) |

#### E. Chat In-App (`/api/v1/orders/{id}/messages`, Role `customer` / `courier` Pemilik/Ditugaskan)
| Method & Path | Deskripsi | Payload | Status Codes |
| :--- | :--- | :--- | :--- |
| `GET /api/v1/orders/{id}/messages` | Riwayat pesan chat order | - | `200` / `403` (IDOR) |
| `POST /api/v1/orders/{id}/messages` | Kirim pesan chat ke lawan transaksi | `{ message (required, max 1000) }` | `201` / `403` / `422` |

#### F. Web Routes Publik & Admin (Laravel Blade + Session Auth)
- Publik: `GET /`, `GET /track`, `GET /track/{resi}`, `GET /login`, `POST /login`, `GET /register`, `POST /register`, `GET /daftar-kurir`, `POST /daftar-kurir`, `POST /logout`.
- Pelanggan Web: `GET /pesan`, `POST /pesan`, `GET /pesanan`, `GET /pesanan/{resi}`, `POST /pesanan/{id}/cancel`, `POST /pesanan/{id}/review`, `POST /pesanan/{id}/messages`.
- Admin Kota (`/admin/*` dilindungi `auth` + `role:admin`):
  - `GET /admin/dashboard`
  - `GET /admin/orders`, `GET /admin/orders/export`, `GET /admin/orders/{id}`, `POST /admin/orders/{id}/assign`, `POST /admin/orders/{id}/unassign`, `POST /admin/orders/{id}/cancel`
  - `GET /admin/zones`, `POST /admin/zones`, `PUT /admin/zones/{id}`, `PATCH /admin/zones/{id}/toggle`, `DELETE /admin/zones/{id}`
  - `GET /admin/couriers`, `POST /admin/couriers/{id}/approve`, `POST /admin/couriers/{id}/reject`, `POST /admin/couriers/{id}/suspend`, `POST /admin/couriers/{id}/activate`
  - `GET /admin/finance`, `POST /admin/finance/topups/{id}/approve`, `POST /admin/finance/topups/{id}/reject`, `POST /admin/finance/withdraws/{id}/approve`, `POST /admin/finance/withdraws/{id}/reject`, `POST /admin/finance/cod/{id}/reconcile`
  - `GET /admin/promos`, `POST /admin/promos`, `PUT /admin/promos/{id}`, `PATCH /admin/promos/{id}/toggle`
  - `GET /admin/customers`, `PATCH /admin/customers/{id}/toggle`
  - `GET /admin/settings`, `PUT /admin/settings`

---

## 6. Spesifikasi Aset Visual, Seeder Realistis & Automated Verification

### 6.1 Daftar Aset Visual PNG (`image-generator`) & Branding
Untuk menghindari tampilan wireframe kotak polos dan memenuhi standar produk flagship (`kantor-ui-craft`), **Winda** wajib menghasilkan SVG Master Logo **AntarKota** + `ic_launcher.png` penuh kanvas (`android:label="AntarKota"`) + **14 aset PNG kaya** lewat `image-generator` (dilarang mengganti dengan kotak warna/stiker putih):
1. `hero-courier-mascot.png` (Maskot kurir 3D naik skuter biru-oranye membawa boks AntarKota, latar bersih/transparan serasi).
2. `service-makanan.png` (Ilustrasi 3D sajian makanan hangat siap antar tanpa kotak putih).
3. `service-minuman.png` (Ilustrasi 3D es kopi susu & boba kemasan cup anti-tumpah).
4. `service-pasar.png` (Ilustrasi 3D keranjang belanja pasar sayur segar, buah, & bahan dapur).
5. `service-paket.png` (Ilustrasi 3D paket kardus ekspres dengan label resi & pita pengaman).
6. `service-barang.png` (Ilustrasi 3D kotak logistik barang rumah tangga/stok toko).
7. `promo-banner-gift.png` (Artwork 3D kotak hadiah oranye-biru dengan badge diskon `%`).
8. `promo-free-delivery.png` (Artwork 3D skuter mini ekspres dengan badge gratis ongkir).
9. `merchant-warung-nusantara.png` (Foto kuliner lokal Warung Nusantara untuk kartu Rekomendasi Populer).
10. `merchant-kopi-kota.png` (Foto minuman Kedai Kopi Kota untuk kartu Rekomendasi Populer).
11. `merchant-pasar-pagi.png` (Foto lapak sayur & buah segar Pasar Pagi untuk kartu Rekomendasi Populer).
12. `empty-orders.png` (Ilustrasi custom empty state kotak pengiriman ramah bernuansa biru-oranye).
13. `avatar-customer-default.png` (Avatar pelanggan ramah bergaya 3D modern).
14. `avatar-courier-default.png` (Avatar mitra kurir berhelm & jaket Royal Cobalt Blue-Orange).

*(Seluruh aset ditaruh di `public/images/antarkota/` untuk Web dan disalin ke `mobile-app/assets/images/` serta didaftarkan di `pubspec.yaml` agar tidak ada aset rusak di web maupun mobile!)*

### 6.2 Data Seeder Wajib (Bahasa Indonesia Alami & Unik)
Seeder wajib mengisi data realistis:
- **1 City Setting:** `Kota Malang`, komisi `15%`, jasa titip `Rp 3.000`, batas berat `5 kg` (`Rp 2.000/kg` berlebih), min deposit kurir `Rp 20.000`, WA Support `081234567890`.
- **1 Admin Kota:** `Admin AntarKota` (`admin@antarkota.id` / `081100000001`).
- **8 Zona Kecamatan (Koordinat Riil Berjarak Jelas):**
  1. `MLG-KJN` — `Kecamatan Klojen` (Alun-alun, Oro-oro Dowo, Rampal Celaket) — Base `Rp 6.000`, `/km Rp 2.500`
  2. `MLG-LWK` — `Kecamatan Lowokwaru` (Dinoyo, Ketawanggede, Tlogomas) — Base `Rp 6.000`, `/km Rp 2.500`
  3. `MLG-BLM` — `Kecamatan Blimbing` (Arjosari, Purwantoro, Polehan) — Base `Rp 6.500`, `/km Rp 2.500`
  4. `MLG-SKN` — `Kecamatan Sukun` (Bandulan, Pisangcandi, Gadang) — Base `Rp 6.500`, `/km Rp 2.500`
  5. `MLG-KDK` — `Kecamatan Kedungkandang` (Sawojajar, Lesanpuro, Buring) — Base `Rp 7.000`, `/km Rp 2.800`
  6. `MLG-Dau` — `Kecamatan Dau` (Landungsari, Mulyoagung, Sengkaling) — Base `Rp 8.000`, `/km Rp 3.000`
  7. `MLG-KGP` — `Kecamatan Karangploso` (Kepuharjo, Girimoyo, Ngijo) — Base `Rp 8.500`, `/km Rp 3.000`
  8. `MLG-PKJ` — `Kecamatan Pakis` (Mangliawan, Sekarpuro, Asrikaton) — Base `Rp 8.500`, `/km Rp 3.000`
- **2 Pelanggan + Alamat Favorit:**
  1. `Raka Pratama` (`raka@antarkota.id` / `081211112222`) — 2 Alamat Favorit (`Rumah` di Lowokwaru, `Kantor` di Klojen).
  2. `Nadia Kusuma` (`nadia@antarkota.id` / `081233334444`) — 2 Alamat Favorit (`Rumah` di Blimbing, `Toko` di Sawojajar/Kedungkandang).
- **3 Mitra Kurir (2 Aktif + 1 Menunggu Verifikasi):**
  1. `Budi Santoso` (`budi.kurir@antarkota.id` / `081355556661`, `Honda Vario 160`, `N 4128 AB`, Zona Klojen, `active`, `is_online: true`, deposit `Rp 150.000`).
  2. `Dimas Wahyu` (`dimas.kurir@antarkota.id` / `081355556662`, `Yamaha NMAX`, `N 5890 CD`, Zona Lowokwaru, `active`, `is_online: true`, deposit `Rp 95.000`).
  3. `Fajar Hidayat` (`fajar.kurir@antarkota.id` / `081355556663`, `Honda Beat Street`, `N 3317 EF`, Zona Sukun, `pending_verification`, `is_online: false`, deposit `Rp 0`).
- **2 Kode Promo:**
  1. `HEMATKOTA30` — Diskon `30%` maks `Rp 8.000`, min ongkir `Rp 10.000`, kuota `100`.
  2. `KIRIMBARANG5K` — Potongan flat `Rp 5.000`, min ongkir `Rp 12.000`, kuota `50`.
- **6 Order Contoh Mewakili Seluruh 5 Layanan Lintas Status:**
  1. `AK-20261202-0001` — **`Makanan`** (`Warung Bu Sari`, 2 item + catatan pedas + talangan `Rp 42.000`, `cod_penerima`, status `dalam_pengantaran`, kurir `Budi Santoso`, PIN `4821`, chat aktif 2 pesan).
  2. `AK-20261202-0002` — **`Minuman`** (`Kedai Kopi Kota`, 3 cup + catatan less ice/anti tumpah + talangan `Rp 54.000`, `saldo_transfer`, status `belanja_diambil`, kurir `Dimas Wahyu`, PIN `7390`).
  3. `AK-20261202-0003` — **`Pasar`** (`Pasar Besar Malang`, 4 item sayur/ayam/bumbu + talangan `Rp 85.000`, `cod_penerima`, status `menunggu_kurir`, belum diambil kurir -> siap diuji ambil di Bursa/Dispatch!).
  4. `AK-20261202-0004` — **`Paket`** (`Paket Olshop Baju`, berat `1.5 kg`, `tunai_penjemput`, status `menuju_jemput`, kurir `Budi Santoso`, PIN `5164`).
  5. `AK-20261202-0005` — **`Barang`** (`Stok Kertas & Perlengkapan Toko`, berat `8.0 kg` -> kena surcharge `3 kg` > 5 kg, `saldo_transfer`, status `selesai`, kurir `Dimas Wahyu`, sudah ada `order_reviews` bintang 5 + mutasi komisi!).
  6. `AK-20261202-0006` — **`Makanan`** (`Bakso Bakar Tlogomas`, 2 porsi, `tunai_penjemput`, status `selesai`, kurir `Budi Santoso`, sudah ada `order_reviews` bintang 5) — ditambah 1 pengajuan Top-Up `pending` dari `Dimas Wahyu` dan 1 pengajuan Withdraw `pending` dari `Budi Santoso` untuk siap diuji di `/admin/finance`!

### 6.3 Rencana Pengujian Otomatis & Audit Wajib
1. **Laravel PHPUnit Feature & Unit Tests:**
   - Kalkulasi tarif Haversine untuk seluruh 5 layanan (berat >5 kg, jasa titip talangan, promo valid & promo habis).
   - Anti-IDOR (`403` saat Pelanggan B lihat/batal order Pelanggan A; `403` saat Kurir B update order Kurir A; `403` saat Pelanggan akses endpoint Admin/Kurir).
   - Race Condition / Atomic Lock (`POST /api/v1/courier/orders/{id}/take`: Kurir 1 dapat `200 OK`, Kurir 2 dapat `409 Conflict`).
   - Cek saldo deposit minimal (`422` saat kurir deposit < `min_courier_deposit_idr` mencoba ambil order).
   - Komisi atomik saat `selesai` (verifikasi PIN salah -> `422`; PIN benar -> `200`, `tunai_penjemput`/`cod_penerima` memotong deposit kurir & buat rekonsiliasi COD; `saldo_transfer` mengkredit pendapatan bersih + talangan).
   - Approval Top-Up & Withdraw atomik (double-approve ditolak `409`, withdraw ditolak mengembalikan saldo penuh, saldo tidak boleh minus).
   - Pembatalan order sebelum diambil memulihkan kuota promo (`used_count`).
   - Export CSV aman dari formula injection (`=`, `+`, `-`, `@`).
2. **Flutter Analyze & Tests:**
   - `flutter analyze`, `flutter test --no-pub --timeout 30s` (model parsing, quote calculation display, auth/order state handling), dan `flutter build web --release --no-web-resources-cdn`.
3. **Audit Keamanan & Visual UI (`1440px`, `1024px`, `844x390`, `390px`):**
   - `php /opt/homebrew/var/www/kantor-ai/storage/kantor-ai/tools/audit_security_fast.php --workspace .` -> `0` Critical/High.
   - `node /opt/homebrew/var/www/kantor-ai/storage/kantor-ai/tools/audit_ui_fast.mjs --workspace .` (Web + Admin kondisi LOGIN).
   - `node /opt/homebrew/var/www/kantor-ai/storage/kantor-ai/tools/audit_mobile_fast.mjs --workspace .` & `--target mobile` (E2E Register/Login/Order API asli + potret >= 5 layar dalam Pelanggan & Mitra Kurir).

---

## 7. Acceptance Criteria Objektif (Given / When / Then)

### AC-01: Kalkulator & Order 5 Layanan (Haversine + Biaya Spesifik)
- **Given** Pelanggan atau pengunjung memilih layanan `Pasar` dari Zona `Lowokwaru` ke `Klojen` dengan estimasi talangan `Rp 50.000` dan kode promo aktif `HEMATKOTA30`,
- **When** sistem menghitung ongkir via `POST /api/v1/orders/quote`,
- **Then** backend menghitung jarak Haversine lokal antar koordinat zona, menambahkan `jastip_fee_idr` (`Rp 3.000`), menerapkan diskon `30%` (maks `Rp 8.000`), dan mengembalikan rincian angka `200 OK` tanpa memanggil API berbayar eksternal.
- **Given** Pelanggan memilih layanan `Barang` dengan berat `8 kg` (melebihi ambang `5 kg`),
- **When** kalkulator dijalankan,
- **Then** sistem menambahkan `weight_surcharge_idr` sebesar `3 * Rp 2.000 = Rp 6.000` pada rincian ongkir.

### AC-02: Keamanan RBAC & Anti-IDOR
- **Given** Pelanggan A memiliki order `#AK-...`,
- **When** Pelanggan B mencoba mengakses `GET /api/v1/customer/orders/{id_A}` atau `POST /api/v1/customer/orders/{id_A}/cancel`,
- **Then** sistem mengembalikan `403 Forbidden` dan data order A tidak pernah bocor atau berubah.
- **Given** Pengunjung publik mengakses `GET /track/{resi}` atau `GET /api/v1/track/{resi}`,
- **When** respons ditampilkan,
- **Then** status timeline dan foto bukti paket tampil tanpa menampilkan `handover_pin`, nomor HP pribadi pelanggan/penerima, alamat rumah lengkap, maupun saldo/komisi kurir.

### AC-03: Concurrency Lock Ambil Order & Saldo Minimal Deposit
- **Given** 1 order `menunggu_kurir` di Bursa Kota dan 2 kurir terverifikasi dengan saldo deposit cukup,
- **When** kedua kurir menekan `Ambil Order` secara bersamaan,
- **Then** tepat 1 kurir memperoleh `200 OK` (`menuju_jemput`) dan kurir kedua menerima `409 Conflict` berkat `DB::transaction` + `lockForUpdate()`.
- **Given** kurir memiliki saldo deposit `Rp 5.000` (di bawah batas minimal `Rp 20.000`),
- **When** kurir menekan `Ambil Order`,
- **Then** sistem menolak dengan `422 Unprocessable Entity` dan menampilkan pesan ajakan Top-Up saldo.

### AC-04: Progres Kurir, Bukti Foto, PIN 4-Digit & Komisi Atomik
- **Given** kurir berada pada status `dalam_pengantaran` untuk order `cod_penerima` senilai ongkir `Rp 12.000` + talangan `Rp 42.000`,
- **When** kurir menginput PIN salah (`0000`),
- **Then** sistem menolak dengan `422` tanpa memproses komisi.
- **When** kurir menginput PIN 4-digit yang benar,
- **Then** status menjadi `selesai`, `deposit_balance_idr` kurir dipotong komisi `15%` (`Rp 1.800`) secara atomik di `wallet_transactions`, dan record `cod_reconciliations` terbuat dengan status `pending`.

### AC-05: Approval Keuangan Atomik, Pembatalan & Anti CSV Injection
- **Given** kurir mengajukan Withdraw `Rp 50.000` dari saldo `Rp 100.000`,
- **When** pengajuan dikirim,
- **Then** saldo langsung tertahan menjadi `Rp 50.000` (`withdraw_hold`); jika Admin menolak pengajuan tersebut, saldo kembali ke `Rp 100.000` (`withdraw_refund`) secara atomik tanpa mungkin minus.
- **Given** Pelanggan membatalkan order `menunggu_kurir` yang memakai promo `HEMATKOTA30`,
- **When** `POST /api/v1/customer/orders/{id}/cancel` sukses,
- **Then** `promo_codes.used_count` berkurang `1` secara atomik.
- **Given** catatan order pelanggan dimulai dengan karakter `=CMD()`,
- **When** Admin menekan `Export CSV`,
- **Then** nilai sel pada file CSV diawali apostrof `'=CMD()` sehingga aman dibuka di spreadsheet.

### AC-06: Standar Visual & Responsivitas Multi-Layar (`390px`, `844x390`, `1024px`, `1440px`)
- **Given** seluruh halaman Portal Publik, Web Admin (kondisi login), dan Flutter Mobile (Pelanggan & Mitra Kurir),
- **When** dibuka pada viewport `390px` (portrait HP), `844x390` (landscape HP), `1024px` (tablet), dan `1440px` (desktop),
- **Then** tidak ada `horizontal overflow`, tidak ada navbar/tombol terpotong, tidak ada layar dalam dengan ruang putih kosong `> 40%`, tidak ada pengulangan border wireframe `1px solid #E2E8F0` polos pada seluruh kartu, dan tombol aksi utama kurir memiliki tinggi `>= 52dp`.

---

## 8. Audit Kelengkapan PRD (Self-Check 100% Traceability Matrix)

Tabel ini memetakan **setiap kalimat dan poin** pada **Brief Bos Alwi** serta **Lampiran Referensi (`QuickDrop Delivery App.jpg`)** ke bagian/menu di `docs/PRD.md` guna membuktikan **0 kebutuhan klien yang terlewat**:

| Sumber Permintaan (Brief Bos Alwi & Lampiran) | Poin Kebutuhan Spesifik | Lokasi di `docs/PRD.md` |
| :--- | :--- | :--- |
| Brief Pembuka (A) | Website Portal Publik & Web Admin Pusat (Laravel + Blade + Tailwind + REST API `/api/v1/...`) | Bab 1.1, Bab 4.1 (`W1–W3`), Bab 4.2 (`A1–A8`), Bab 5.3 |
| Brief Pembuka (B) | Aplikasi Mobile Flutter (`mobile-app/`) 1 aplikasi berisi Mode Pelanggan & Mode Mitra Kurir + Registrasi keduanya | Bab 2.1, Bab 3.1, Bab 4.3 (`M1–M12`) |
| Brief #1 (5 Layanan Resmi) | Makanan (warung/resto/kafe, level pedas, talangan), Minuman (kopi/boba/jus, es/gula, anti tumpah), Pasar (daftar item belanja, modal talangan), Paket (olshop/kado, berat kg), Barang (stok/rumah, berat kg & detail) | Bab 1.1, Bab 3.2, Bab 4.1 (`W1`), Bab 4.3 (`M3`, `M4`), Bab 5.2 (`orders`, `order_items`) |
| Brief #2 (4 Peran & Anti-IDOR) | Admin Kota (`/admin`), Pelanggan (order, alamat favorit, 3 metode bayar, chat, timeline + PIN 4-digit, rating 1–5), Mitra Kurir (daftar plat/motor/zona -> pending, Online/Offline, bursa, step-by-step, upload foto bukti/nota, PIN 4-digit, chat, dompet/COD/topup/withdraw), Publik `/track` & `/track/{resi}` | Bab 2.1–2.2 (RBAC Matrix), Bab 3.1–3.5, Bab 4.1 (`W2`), Bab 4.2 (`A1–A8`), Bab 4.3 (`M1–M12`) |
| Brief #2 (Kunci Atomik & Haversine) | `DB::transaction + lockForUpdate()`, `409 Conflict` rebutan order, `422` saldo deposit kurang, komisi atomik Tunai/COD vs Non-Tunai, Top-Up/Withdraw atomik anti-minus, batal pulihkan kuota promo, Haversine lokal tanpa API berbayar + berat (>5 kg) + jasa titip - promo | Bab 3.2–3.4, Bab 5.1–5.3, Bab 7 (`AC-01` s/d `AC-05`) |
| Brief #3 (Web Admin & Portal) | Portal `/`, `/track`, Dashboard `/admin/dashboard` (KPI, grafik 7 hari, pengingat), `/admin/orders` (filter, detail, tugaskan manual, Export CSV aman), `/admin/zones`, `/admin/couriers`, `/admin/finance` (Top-Up, Withdraw, COD), `/admin/promos`, `/admin/customers`, `/admin/settings` | Bab 4.1 (`W1–W3`), Bab 4.2 (`A1–A8`) |
| Brief #4 (Mobile Flutter) | Konek REST API nyata, `--dart-define=API_BASE_URL`, `kIsWeb`, `flutter_secure_storage`, bebas crash `sqflite` (`PRAGMA`), Mode Pelanggan (5 card, alamat, resi, wizard item/berat, promo, chat, rating), Mode Kurir (Online/Offline, deposit & COD, bursa badge 5 layanan, order aktif tombol >=52dp + upload foto + PIN 4-digit, dompet) | Bab 4.3 (`M1–M12`), Bab 5.1, Bab 5.3 (`C, D, E`) |
| Brief #5 (Branding, Seed & Test) | Tema *Fresh Express Logistics* (`#1D4ED8`, `#F97316`, `#059669`, `#F8FAFC`), Master Logo SVG + `ic_launcher.png` + 5+ ilustrasi `image-generator`, zero overflow & 4 UI state (`1440px`, `1024px`, `390px`), seeder 1 Admin + 8 Zona + 2 Pelanggan + 3 Kurir + 2 Promo + 6 Order 5 layanan, PHPUnit + Flutter tests | Bab 1.2, Bab 6.1–6.3, Bab 7 (`AC-06`) |
| Lampiran `QuickDrop Delivery App.jpg` | Onboarding curved white sheet + 3D kurir skuter + dots + pill CTA; Home curved header + greeting + avatar + floating address pill + kategori bulat lembut + merchant populer berfoto + promo 3D + Cara Kerja 1–4 + active tracker + ulasan + bottom nav; Tracking peta bertingkat + curved sheet + ETA + 4-step progress + kartu kurir; Auth, Kategori, Cart/Ringkasan, My Orders, Profile | Bab 1.2, Bab 4.1 (`W1`), Bab 4.3 (`M1–M7`), Bab 6.1 |
