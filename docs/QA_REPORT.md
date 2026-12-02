# Laporan Audit QA & Fungsional — AntarKota

- **Auditor:** Adi (Principal QA Engineer & Reviewer Independen)
- **Tanggal Audit:** 2026-12-02 (Iterasi 7 — Audit QA Ulang Pasca-Fix #6)
- **Target Sistem:** Fullstack Web Laravel + Blade + Tailwind CSS + REST API `/api/v1/...` + Flutter Mobile App (`mobile-app/`)

---

## 1. Ringkasan Hasil Pengujian Otomatis & Keamanan (Iterasi 5 — Pasca-Fix #4)

| Pemeriksaan | Perintah & Kondisi | Hasil Nyata | Catatan |
| :--- | :--- | :--- | :--- |
| **Laravel PHPUnit Suite** | `php artisan test` | **PASS** (`16 tests, 174 assertions`, `10785ms`) | Mencakup `AuditRegressionTest` (`AUD-01`–`AUD-06`), `PricingServiceTest`, `AntarKotaApiTest`, `AdminSecurityAndCsvTest`, `ExampleTest`. |
| **Laravel Pint** | `./vendor/bin/pint --test` | **PASS** (`{"tool":"pint","result":"passed"}`) | Gaya kode seluruh file PHP bersih sesuai standar Laravel. |
| **Security Pre-Scanner** | `php .../audit_security_fast.php --workspace .` | **PASS (1 catatan `AUD-04`)** | Scanner melapor 1 *candidate finding* (`Missing android:usesCleartextTraffic="true"` di `AndroidManifest.xml`), yang merupakan penggantian disengaja sesuai `AUD-04` memakai `android:networkSecurityConfig="@xml/network_security_config"` (`localhost`, `127.0.0.1`, `10.0.2.2` saja). |
| **Flutter Static Analysis** | `cd mobile-app && flutter analyze` | **PASS** (`No issues found!`, `2.9s`) | Bersih tanpa warning/error analyzer. |
| **Flutter Unit & Widget Tests** | `NO_PROXY=127.0.0.1,localhost flutter test --no-pub --timeout 30s` | **PASS** (`4/4 tests passed`) | `AppConfig` (termasuk hash/query `?api_base_url=`), `AppFormat/Models`, `ApiClient 422/401`, `Onboarding -> Auth`. |
| **Mobile Static Audit (`audit_mobile_fast.mjs`)** | `node .../audit_mobile_fast.mjs --workspace .` | **PASS (`100 / 100`)** | `auto_issues: []` (17 file aset, 15 aset raster kaya, 55 file UI Dart). |
| **Web & Admin Audit (`audit_ui_fast.mjs`)** | Chrome CDP login (`17` rute Web & Admin) | **PASS (`100 / 100`)** | `auto_issues: []`, `console_errors: []`, `failed_requests: []`; memverifikasi `/admin/dashboard`, `/register`, `/daftar-kurir` pasca-refaktor `AUD-06`. |
| **Live E2E API & Skema SQLite** | `php -S 127.0.0.1:18199` + `PRAGMA index_list(orders)` & `storage/logs/laravel.log` | **PASS** | `POST /api/v1/auth/register` dengan `"RAKA@antarkota.id"` membalas `HTTP 422 VALIDATION_ERROR`; `orders` memiliki unique index komposit `orders_customer_id_idempotency_key_unique`; `storage/logs/laravel.log` memiliki **0** error `500`/`SQLSTATE` (hanya 4 baris `local.WARNING` audit PIN gagal dari `AUD-03`). |

---

## 2. AUDIT KELENGKAPAN FITUR & PRD (Verifikasi Item Open Iterasi 1 + Dampak Langsung)

| Area / Fitur | Temuan Sebelumnya / Kebutuhan PRD | Status Iterasi 2 | Bukti Verifikasi Nyata |
| :--- | :--- | :--- | :--- |
| **Mobile `AppConfig.apiBaseUrl` (`QA-001`)** | Parameter `?api_base_url=` terhapus router Flutter Web saat startup | **FIXED & Teruji E2E** | `AppConfig.ensureInitialized()` dipanggil di `main.dart` sebelum `runApp()`; `mobile-app/build/web/main.dart.js` terbuild ulang; live E2E Register (`201`), Login (`200`), Quote (`200`), & Create Order (`201`) sukses ke port API asli (`staticApiHits: 0`). |
| **Admin A2 Live Dispatch (`/admin/orders`, `/admin/orders/{id}`)** (`QA-002`, `QA-004`, `QA-005`) | Tambah filter `date_from`, `date_to`, `sort`, `Reset`; ganti `target="_blank"` bukti order dengan Lightbox Modal; tap target `>= 36px` | **FIXED & Teruji** | `desktop-11-admin-orders.png` menampilkan seluruh filter + `Reset`; di `/admin/orders/5` `blankProofs: 0`, klik `Perbesar Nota/Paket` membuka `#order_proof_modal`, tinggi link kembali `36px`. |
| **Admin A4 Mitra Kurir (`/admin/couriers`)** (`QA-003`, `QA-005`) | Lokalisasi badge status ke Bahasa Indonesia & perbesar tap target tombol aksi | **FIXED & Teruji** | `desktop-13-admin-couriers.png` & `mobile-13-admin-couriers.png` menampilkan `Menunggu Verifikasi`, `Aktif`, `Ditangguhkan`; `tapTargets < 32px = []`. |
| **Admin A5 Keuangan (`/admin/finance`)** (`QA-002`, `QA-003`, `QA-004`, `QA-005`) | Lightbox Modal bukti transfer, thumbnail + tombol bukti di Mobile `390px`, lokalisasi status & tombol `Setujui`, filter search/status/tanggal | **FIXED & Teruji** | `desktop-14-admin-finance.png`, `mobile-14-admin-finance.png`, & `verify-admin-finance-lightbox.png` membuktikan Lightbox Modal in-page (`#proof_lightbox_modal`), kartu mobile `Lihat Bukti`, badge `Menunggu`, dan filter lengkap aktif. |
| **Admin A6–A7 Promo & Pelanggan (`/admin/promos`, `/admin/customers`)** (`QA-004`, `QA-005`) | Filter status & tanggal promo, tombol aksi kartu mobile pelanggan, tap target `>= 36px` | **FIXED & Teruji** | `desktop-15-admin-promos.png`, `desktop-16-admin-customers.png`, & `mobile-16-admin-customers.png` menampilkan filter promo + tombol `Riwayat Order` & `Nonaktifkan` di mobile; `tapTargets < 32px = []`. |
| **Kebersihan Log & Seeder (`QA-006`)** | Zero error `laravel.log` & seeder SQLite bersih | **FIXED & Teruji** | `storage/logs/laravel.log` = `0B`; `database/database.sqlite` direset via `migrate:fresh --seed --force` (6 user resmi, 7 order lintas 5 layanan). |
| **Mobile Order Wizard & Home Card Polish (`QA-007`, `QA-008`)** | Perbaikan tombol `Kembali` di `WizardBottomBar` Step 2–3 & nomor resi utuh di kartu `Order Berjalan` Beranda Pelanggan | **FIXED & Teruji Live** | `wizard_chrome.dart:106-129` memakai `Expanded(flex: 2)` + `ConstrainedBox(minWidth: 118, minHeight: 52)` + `FittedBox(fit: BoxFit.scaleDown)` (`maxLines: 1, softWrap: false`); `customer_home_tab.dart:358-387` memisahkan header `Order Berjalan` + `StatusPill` dari baris resi `#${order.resiNumber}` di bawahnya. Terverifikasi nyata pada `mobile-app/build/web` di Chrome CDP (`mobile-app-customer-wizard-step2.png`, `mobile-app-customer-wizard-step3.png`, `verify-flutter-live-home-raka.png`). |

---

## 3. Status Seluruh Temuan QA & Keamanan (Iterasi 5)

Seluruh temuan QA Iterasi 1–4 (`QA-001` s/d `QA-008`) serta seluruh temuan Audit Keamanan & Arsitektur (`AUD-01` s/d `AUD-06`) terverifikasi **`fixed`** / **PASS**:

| ID Temuan | Ringkasan Perbaikan yang Diverifikasi | Status | Bukti Uji |
| :--- | :--- | :---: | :--- |
| **AUD-01** | `prepareForValidation()` pada `RegisterCustomerRequest` & `RegisterCourierRequest` menormalkan `email` lowercase & `trim` sebelum rule `unique`. | **FIXED** | `AuditRegressionTest::test_aud01...` + live `POST /api/v1/auth/register` `"RAKA@antarkota.id"` -> `422` (0 HTTP 500). |
| **AUD-02** | `AuthController::login` menolak `suspended`/`rejected` (`403`); `CourierOrderService::markPickup`, `markInTransit`, `completeOrder` mengunci `CourierProfile` (`lockForUpdate()`) & memeriksa `verification_status === active`; `CourierWalletController::storeTopup` menolak kurir `suspended`/`rejected`. | **FIXED** | `AuditRegressionTest::test_aud02...` pass. |
| **AUD-03** | `CourierOrderService::completeOrder` membatasi 5 percobaan PIN salah per `(courier_id, order_id)` (`429` + `Log::warning`), dan penyimpanan foto bukti dipindahkan setelah validasi domain + hapus otomatis jika transaksi gagal. | **FIXED** | `AuditRegressionTest::test_aud03...` pass; 0 file yatim di `proofs/*`. |
| **AUD-04** | `AndroidManifest.xml` memakai `android:networkSecurityConfig="@xml/network_security_config"` (`cleartextTrafficPermitted="false"` default, hanya `localhost`/`127.0.0.1`/`10.0.2.2` diizinkan HTTP). | **FIXED** | Inspeksi `AndroidManifest.xml` & `network_security_config.xml`. |
| **AUD-05** | Unique index komposit `(customer_id, idempotency_key)` di migrasi & SQLite aktif, serta `OrderService::createOrder` menangkap `UniqueConstraintViolationException` untuk mengembalikan order idempoten. | **FIXED** | `PRAGMA index_list(orders)` & `AuditRegressionTest::test_aud05...` pass. |
| **AUD-06** | `App\Services\AuthService` dipakai bersama oleh `AuthController` dan `WebAuthController`; `AdminDashboardController::index` memakai query SQL `groupBy('service_type')`. | **FIXED** | `AuditRegressionTest::test_aud06...` & `audit_ui_fast.mjs` (`100/100`). |

---

## 4. Verifikasi Revisi Klien #5 (Iterasi 6 — Fokus Area Revisi)

| Item Revisi #5 | Owner | Hasil Verifikasi Nyata | Status |
| :--- | :---: | :--- | :---: |
| **5 Ikon Layanan Transparan Penuh (`service-*.png`)** | `Winda` | Inspeksi channel alpha PNG di `public/images/antarkota/` & `mobile-app/assets/images/`: seluruh 5 ikon (`makanan`, `minuman`, `pasar`, `paket`, `barang`) memiliki `56.9%–57.8%` piksel transparan penuh (`alpha=0` pada 4 sudut & tepi). Screenshot `desktop-01-home.png`, `mobile-01-home.png`, & `mobile-app-auto-customer-home.png` menyatu mulus di atas ubin pastel tanpa stiker kotak putih. | **PASS** |
| **Maskot Hero Transparan Penuh (`hero-courier-mascot.png`)** | `Winda` | **GAGAL (`REV5-01`):** Inspeksi RGBA `hero-courier-mascot.png` (`1020x1000`, `md5: 141cd554`) menunjukkan baru `3.7%` transparan (hanya sudut luar membulat). Latar langit biru muda, siluet gedung, & jalan putih masih **96.3% opak**, sehingga tetap tampak sebagai kotak persegi berbingkai di `desktop-01-home.png`, `desktop-03-login.png`, `mobile-app-mobile-entry.png`, `mobile-app-landscape-entry.png`, dan `mobile-app-desktop-entry.png`. | **FAIL (`open`)** |
| **Poles Halaman Login Mobile (`auth_screen.dart`)** | `Iwar` | `mobile-app-auto-auth.png` menampilkan header lengkung Royal Cobalt + logo + pill `5 Layanan Kota`, form card `Pelanggan | Mitra Kurir`, kartu daftar `Daftar Pelanggan | Daftar Kurir`, serta `AuthTrustHighlightsCard` di bagian bawah tanpa ruang kosong tengah yang janggal. `AuthScreen` test portrait & landscape lulus (`5/5 tests passed`). | **PASS (Layout Auth)** |
| **Onboarding Wrapper & Rebuild Flutter Web** | `Iwar` | **TERTUNDA (`REV5-02`):** `onboarding_screen.dart:106-118,150-156` masih membungkus `hero-courier-mascot.png` dalam `Container(borderRadius: 28, boxShadow: AppColors.floatingShadow)` + `ClipRRect`, dan `flutter build web --release --no-web-resources-cdn` wajib dijalankan ulang setelah `hero-courier-mascot.png` transparan dari `Winda` masuk. | **FAIL (`open`)** |
| **Header & Tombol Kembali Form Order Web (`/pesan`)** | `Alif` | `resources/views/customer/create-order.blade.php` telah menambahkan tombol `< Kembali` (`min-h-[42px]`) sejajar 1 baris dengan `Lihat Pesanan Saya` di `mobile-07-pesan.png` (`390px`) dan `desktop-07-pesan.png` (`1440px`), serta tombol sekunder `< Kembali` (`min-h-[48px]`) di samping `Pesan Kurir Sekarang`. | **PASS** |

### Pemeriksaan Regresi & Kebersihan Log (Iterasi 6)
- `php artisan test`: **PASS** (`16 tests, 174 assertions`, `9093ms`)
- `./vendor/bin/pint --test`: **PASS**
- `flutter analyze`: **PASS** (`No issues found!`)
- `NO_PROXY=127.0.0.1,localhost flutter test --no-pub --timeout 30s`: **PASS** (`5/5 tests passed`)
- `audit_mobile_fast.mjs`: **PASS** (`auto_mobile_score: 100`, `auto_issues: []`)
- `audit_ui_fast.mjs` Web (`17` rute) & Mobile (`--target mobile`): **PASS otomatis** (`auto_visual_score: 100`, `console_errors: []`, `failed_requests: []`), namun inspeksi visual PNG menandai `REV5-01` dan `REV5-02` wajib diperbaiki.
- `storage/logs/laravel.log` (`5.8K`): 0 error HTTP 500 request API/Web (terdapat log test `local.WARNING` PIN gagal dan 1 stack trace CLI `--compact` `12:25:15`, bukan runtime route).

---

## 5. Verifikasi Audit QA Ulang Pasca-Fix #6 (Iterasi 7)

Seluruh temuan `open` dari Iterasi 6 (`REV5-01` dan `REV5-02`) terverifikasi **FIXED** tanpa regresi pada modul lain:

| Item Revisi | Owner | Hasil Verifikasi Nyata (Pasca-Fix #6) | Status |
| :--- | :---: | :--- | :---: |
| **`REV5-01`: Maskot Hero Transparan Penuh (`hero-courier-mascot.png`)** | `Winda` | Pemeriksaan file `public/images/antarkota/hero-courier-mascot.png` & `mobile-app/assets/images/hero-courier-mascot.png` memastikan kedua file identik (`md5: 4696649d2abdc3c65a690614854104cb`, `1024x1024 RGBA`) dengan **61.8% piksel transparan penuh** (`647.594 / 1.048.576` piksel `alpha=0`, keempat sudut `[0, 0, 0, 0]`). Screenshot live `desktop-01-home.png`, `mobile-01-home.png`, dan `desktop-03-login.png` membuktikan maskot kurir menyatu mulus di atas gradien Royal Cobalt tanpa kotak/bingkai langit biru. | **FIXED** |
| **`REV5-02`: Wrapper `OnboardingScreen` & Rebuild Flutter Web** | `Iwar` | `mobile-app/lib/presentation/screens/onboarding_screen.dart` baris `111–118` (`_buildPortrait`) dan `147–154` (`_buildLandscape`) kini merender `Image.asset('assets/images/hero-courier-mascot.png', fit: BoxFit.contain)` langsung di dalam `Expanded(child: Center(...))` tanpa `Container(boxShadow)` maupun `ClipRRect`. `mobile-app/build/web/main.dart.js` & aset build web telah di-build ulang pasca perubahan (`20:55:53`), dan screenshot `mobile-app-mobile-entry.png`, `mobile-app-landscape-entry.png`, serta `mobile-app-desktop-entry.png` menampilkan maskot cutout melayang bersih di atas skyline Royal Cobalt. | **FIXED** |

### Ringkasan Eksekusi Uji Pasca-Fix #6
- **Laravel PHPUnit (`php artisan test`):** **PASS** (`16 tests, 174 assertions`, `9135ms`)
- **Laravel Pint (`./vendor/bin/pint --test`):** **PASS**
- **Flutter Analyze (`flutter analyze`):** **PASS** (`No issues found!`)
- **Flutter Test (`NO_PROXY=127.0.0.1,localhost flutter test --no-pub --timeout 30s`):** **PASS** (`5/5 tests passed`)
- **Mobile Static Audit (`audit_mobile_fast.mjs`):** **PASS** (`auto_mobile_score: 100`, `auto_issues: []`, `56` UI files, `15` rich raster assets)
- **Web & Admin Audit (`audit_ui_fast.mjs` — 17 rute):** **PASS** (`auto_visual_score: 100`, `auto_issues: []`, `console_errors: []`, `failed_requests: []`)
- **Mobile Live Simulator (`audit_ui_fast.mjs --target mobile`):** **PASS** (`auto_visual_score: 100`, `auto_issues: []`, `console_errors: []`, `failed_requests: []`)
- **Log Server (`storage/logs/laravel.log`, `6.0K`):** **0** error HTTP 500 / `SQLSTATE` pada rute Web/API (tambahan baris hanya `local.WARNING` uji audit PIN gagal dari test regresi `AUD-03`).

---

VERDICT: PASS
