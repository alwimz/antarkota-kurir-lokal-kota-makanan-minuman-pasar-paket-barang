# Laporan Audit Keamanan, Reliabilitas & Arsitektur — AntarKota

- **Auditor:** Ikram (Principal Application Security Engineer & Staff Architecture Reviewer)
- **Tanggal Audit:** 2026-12-02 (Iterasi 3 — Audit Security Ulang Pasca-Revisi #5)
- **Target Sistem:** Fullstack Web Laravel + Blade + Tailwind CSS + REST API `/api/v1/...` + Flutter Mobile App (`mobile-app/`)
- **Database Target:** SQLite (`journal_mode = WAL`, `busy_timeout = 5000`, `CACHE_STORE = file`, `SESSION_DRIVER = file`)

---

## 1. Ringkasan Eksekutif & Hasil Verifikasi Otomatis (Pasca-Revisi #5)

| Pemeriksaan | Perintah / Target | Hasil Nyata | Catatan |
| :--- | :--- | :--- | :--- |
| **Pre-Scanner Keamanan** | `php /opt/homebrew/var/www/kantor-ai/storage/kantor-ai/tools/audit_security_fast.php --workspace .` | `0` temuan kode / API / Mobile; `1` catatan log CLI historis | `storage/logs/laravel.log` berisi `1` entri CLI `local.ERROR: The "--compact" option does not exist.` (`12:25:15`, dari `php artisan route:list --compact`) dan `0` HTTP 500 / `SQLSTATE` error dari aplikasi. |
| **PHPUnit Feature & Unit** | `php artisan test` | **PASS** (`16 passed`, `174 assertions`, `9944ms`) | Seluruh test regresi `AuditRegressionTest` (`AUD-01` s/d `AUD-06`), `AntarKotaApiTest`, `AdminSecurityAndCsvTest`, `PricingServiceTest`, dan `ExampleTest` lulus 100%. |
| **Laravel Pint** | `./vendor/bin/pint --test` | **PASS** (`{"tool":"pint","result":"passed"}`) | Gaya kode seluruh file PHP bersih sesuai standar Laravel. |
| **Vite Web Build** | `npm run build` | **PASS** (`built in 255ms`) | `public/build/manifest.json` & `app-DugfmlDb.css` terkompilasi bersih pasca hardening `create-order.blade.php`. |
| **Flutter Static Analysis** | `cd mobile-app && flutter analyze` | **PASS** (`No issues found!`, `3.4s`) | Bersih dari warning/error analyzer setelah revisi `auth_screen.dart` & `onboarding_screen.dart`. |
| **Flutter Unit & Widget Tests** | `cd mobile-app && NO_PROXY=127.0.0.1,localhost flutter test --no-pub --timeout 30s` | **PASS** (`5/5 passed`) | `AppConfig`, `AppFormat`, `ApiClient 422/401`, `Onboarding -> Auth`, & `AuthScreen` portrait/landscape zero overflow. |
| **Aset PNG & Flutter Web Build** | Verifikasi RGBA alpha GD + MD5 + `mobile-app/build/web/` | **PASS** (`6/6` aset identik & transparan penuh) | `service-*.png` (`61.2%–62.0%` alpha transparan) & `hero-courier-mascot.png` (`62.5%` alpha transparan, 4 sudut alpha penuh) sinkron di `public/images/antarkota/`, `mobile-app/assets/images/`, & `mobile-app/build/web/assets/assets/images/` tanpa CDN `gstatic`. |

---

## 2. Status Verifikasi Ulang Temuan Audit (`AUD-01` s/d `AUD-06`)

| ID | Severity | Judul Temuan | Bukti Perbaikan Terverifikasi | Status |
| :--- | :---: | :--- | :--- | :---: |
| **AUD-01** | `HIGH` | Validasi Email Unik Case-Sensitive Menyebabkan HTTP 500 `SQLSTATE[23000]` Saat Registrasi | `RegisterCustomerRequest` (`prepareForValidation()` baris 14–21) & `RegisterCourierRequest` (`prepareForValidation()` baris 14–23) menormalkan `email` (`strtolower(trim(...))`) serta `trim` pada `name` & `phone` sebelum aturan `unique:users,email` dijalankan. Terverifikasi oleh `AuditRegressionTest::test_aud01_registration_normalizes_email_and_rejects_case_insensitive_duplicate_with_422` (`422` pada API & redirect error pada Web). | **FIXED** |
| **AUD-02** | `HIGH` | Mitra Kurir `suspended` / `rejected` Masih Bisa Re-Login & Menjalankan Progres Order / Top-Up via API | `AuthController::login()` (baris 83–100) menolak `STATUS_SUSPENDED` (`403 COURIER_SUSPENDED`) & `STATUS_REJECTED` (`403 COURIER_REJECTED`). `CourierOrderService::markPickup()`, `markInTransit()`, & `completeOrder()` (baris 78–79, 125–126, 162–163, 247–268) mengunci `CourierProfile` (`lockForUpdate()`) dan memanggil `assertCourierVerified()`. `CourierWalletController::storeTopup()` (baris 74, 102–124) menolak kurir `suspended`/`rejected`. Terverifikasi oleh `AuditRegressionTest::test_aud02...`. | **FIXED** |
| **AUD-03** | `MEDIUM` | Verifikasi PIN 4-Digit Tanpa Audit Log / Rate-Limit Percobaan & File Bukti Yatim Saat Transisi Gagal | `CourierOrderService::completeOrder()` (baris 158–245) menerapkan `RateLimiter` per `handover-pin:{courier_id}:{order_id}` (maks `5` percobaan / `900s` -> `429 PIN_ATTEMPTS_EXCEEDED`), mencatat `Log::warning(...)` saat PIN salah, dan menyimpan foto bukti (`storeSanitizedImage`) hanya setelah seluruh validasi domain & PIN lulus disertai cleanup `Storage::disk('public')->delete($photoPath)` di blok `catch`. Terverifikasi oleh `AuditRegressionTest::test_aud03...`. | **FIXED** |
| **AUD-04** | `MEDIUM` | `android:usesCleartextTraffic="true"` Global di `AndroidManifest.xml` | `mobile-app/android/app/src/main/AndroidManifest.xml` (baris 8) kini memakai `android:networkSecurityConfig="@xml/network_security_config"`, dengan `mobile-app/android/app/src/main/res/xml/network_security_config.xml` menetapkan `<base-config cleartextTrafficPermitted="false">` dan mengizinkan cleartext HTTP khusus untuk `localhost`, `127.0.0.1`, dan `10.0.2.2`. | **FIXED** |
| **AUD-05** | `MEDIUM` | Race Condition Konkuren pada `Idempotency-Key` Saat `createOrder` | Migrasi `create_antarkota_tables.php` (baris 134) & `database/database.sqlite` memiliki indeks unik komposit `orders_customer_id_idempotency_key_unique`; `OrderService::createOrder()` (baris 38–46, 157–169) memfilter per `(customer_id, idempotency_key)` dan menangkap `UniqueConstraintViolationException` untuk mengembalikan order yang sudah terbuat secara idempoten. Terverifikasi oleh `AuditRegressionTest::test_aud05...`. | **FIXED** |
| **AUD-06** | `LOW` | Duplikasi Logika Registrasi (`AuthController` vs `WebAuthController`) & Query Non-Agregat di Dashboard Admin | Logika registrasi customer/courier dipusatkan di `App\Services\AuthService` (dipakai bersama oleh `AuthController` dan `WebAuthController`); `AdminDashboardController::index()` (baris 16–25) memakai agregasi SQL `selectRaw('service_type, COUNT(*) as total')->groupBy('service_type')`. Terverifikasi oleh `AuditRegressionTest::test_aud06...`. | **FIXED** |
| **REV5-01** | `HIGH` | `hero-courier-mascot.png` Memiliki Latar Langit & Gedung Biru Opak | Terverifikasi ulang pada `public/images/antarkota/hero-courier-mascot.png`, `mobile-app/assets/images/hero-courier-mascot.png`, & `mobile-app/build/web/assets/assets/images/hero-courier-mascot.png` (identik MD5 `4696649d`, `1024x1024`, `62.5%` piksel transparan penuh), bersama `service-*.png` (`61.2%–62.0%` transparan penuh). | **FIXED** |
| **REV5-02** | `MEDIUM` | Wrapper `BoxShadow/ClipRRect` di `OnboardingScreen` & Rebuild Flutter Web | Terverifikasi `mobile-app/lib/presentation/screens/onboarding_screen.dart` baris 113–116 & 149–152 langsung merender `Image.asset` transparan tanpa bingkai kotak, `mobile-app/build/web/` ter-build bersih tanpa referensi `gstatic`, serta `docs/audit-ui/mobile-live-summary.json` & `summary.json` mencapai `auto_visual_score: 100` dengan `0` console error/failed request. | **FIXED** |

### 2.1 Pemeriksaan Terfokus Area Revisi #5
- **Web Form Order ([create-order.blade.php](file:///opt/homebrew/var/www/kantor-ai/storage/kantor-ai/workspaces/lantai-1-software-house/2026-12-02_antarkota-kurir-lokal-kota-makanan-minuman-pasar-paket-barang-39/resources/views/customer/create-order.blade.php)):** Dilengkapi token `@csrf`, `idempotency_key`, sanitasi DOM via `innerText` pada `refreshWebOrderQuote()`, `@js(...)` untuk alamat favorit, serta diperketat dengan validasi same-host (`parse_url($previousUrl, PHP_URL_HOST) === request()->getHost()`) pada tautan `Kembali` agar header `Referer` eksternal tidak dapat memicu open-redirect.
- **Mobile Auth ([auth_screen.dart](file:///opt/homebrew/var/www/kantor-ai/storage/kantor-ai/workspaces/lantai-1-software-house/2026-12-02_antarkota-kurir-lokal-kota-makanan-minuman-pasar-paket-barang-39/mobile-app/lib/presentation/screens/auth/auth_screen.dart)) & Komponen Pendukung:** Menangani `on ApiException` dan fallback `catch (e)` lengkap dengan state `_submitting`, bebas secret/demo-bypass hardcoded, dan terverifikasi tanpa overflow pada layout portrait maupun landscape.

---

## 3. Kesimpulan & Keputusan Audit Ulang

Seluruh temuan audit keamanan, konkurensi, reliabilitas, arsitektur, serta area Revisi #5 (`AUD-01` s/d `AUD-06`, `REV5-01`, `REV5-02`) telah beres dan terverifikasi ulang, lulus seluruh rangkaian uji `php artisan test` (`16/16`), `./vendor/bin/pint --test`, `npm run build`, serta `flutter analyze` & `flutter test` (`5/5`) dengan `0` temuan kode/API/Mobile dan `0` error `500`/`SQLSTATE` pada `storage/logs/laravel.log`.

VERDICT: PASS
