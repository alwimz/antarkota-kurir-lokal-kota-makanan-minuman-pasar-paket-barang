---
name: kantor-security-reliability
description: Standar Enterprise Security, Concurrency, Transaction Integrity & Backend/Mobile Architecture Kantor AI untuk Alif, Iwar, dan Ikram.
---

# Kantor Security, Reliability & Architecture Skill (`Lantai 1`)

Gunakan skill ini saat membangun atau mengaudit Backend (`Laravel`/`Node`), API, dan Mobile Client (`Flutter`/`Expo`) pada **Lantai 1** agar aplikasi lolos audit **Ikram** tanpa temuan `Critical` maupun `High`.

## 1. Keamanan Autentikasi, Pembayaran & Anti-IDOR
- **Payment Simulator / Bypass:** Endpoint simulator bayar **WAJIB** dikunci guard environment (`abort_unless(app()->environment(['local', 'testing']), 404)`) agar tidak bisa melunasi transaksi gratis di production. Webhook pembayaran asli wajib memverifikasi **HMAC signature**.
- **Access Control & Policy:** 100% endpoint mutasi dan detail sensitif wajib melewati Policy/Gate kepemilikan (anti-IDOR) dan validasi tipe input ketat lewat `FormRequest`.
- **Token & Session:** Tetapkan masa berlaku token (`Sanctum expiration`), cabut token lama saat ganti password, perketat rate limiter endpoint auth (`throttle:auth`), dan simpan token Mobile di `flutter_secure_storage` / `expo-secure-store` dengan auto-logout saat `401`.
- **Zero Mobile Secrets & Demo Bypass:** Dilarang menanam password plaintext atau tombol **`Demo Admin` / quick login** di production build (wajib bungkus ganda `if (kDebugMode && const bool.fromEnvironment('ENABLE_DEMO_AUTH', defaultValue: false))`).
- **Release HTTPS vs Simulator Lokal:** Wajib memaksa `https://` pada domain publik di release build, **NAMUN selalu izinkan `http://` untuk host lokal (`127.0.0.1`, `localhost`, `10.0.2.2`, `192.168.*`)** (via `network_security_config` / whitelist host lokal di `AppConfig`) agar Flutter Web Live Preview & APK lokal tetap berfungsi tanpa `StateError`.

## 2. Integritas Transaksi, Concurrency & Anti-Error Runtime
- **SQLite Lock Guard (`QA-009` Prevention):** Bila memakai `DB_CONNECTION=sqlite` lokal (`.env` / `backend-api/.env`), **WAJIB** set `CACHE_STORE=file` (JANGAN `database` yang mengunci tabel `cache` saat request API paralel!) serta set `'busy_timeout' => 5000` & `'journal_mode' => 'WAL'` di `config/database.php`.
- **Atomik (`DB::transaction` + `lockForUpdate()`):** Wajib membungkus seluruh mutasi saldo, stok, flash-sale, counter gagal login, pembukaan toko, dan kuota per user (`user_vouchers`), disertai idempotency key bila relevan.
- **Cancel / Refund Utuh:** Pembatalan/refund order wajib mengembalikan stok, `Payment.amount_idr`, kuota flash-sale/voucher, serta menarik bonus reward coins secara atomik.
- **Pisah Serializer Publik vs Privat:** Endpoint publik (contoh: etalase toko) **dilarang** membocorkan saldo internal, alasan suspend, email/HP privat, atau status verifikasi internal.
- **Zero Log Errors (`laravel.log` / Browser Console):** Sebelum selesai, wajib uji endpoint utama secara paralel & pastikan `storage/logs/laravel.log` **0 error `SQLSTATE` / HTTP 500** dan Console JS **0 uncaught exception**.

## 3. Protection Against Injection, Bug Kode & Anti-Pattern
- **Mass Assignment:** Keluarkan field sensitif (`role`, `balance_idr`, `coin_balance`, `is_active`, `verified_at`) dari `$fillable`.
- **CSV Formula Injection:** Awali nilai sel yang dimulai `=`, `+`, `-`, `@`, `\t`, atau `\r` dengan apostrof `'` sebelum ekspor CSV.
- **SQL Portability & Anti N+1:** Gunakan `whereJsonLength()` / query portabel lintas SQLite/MySQL/PostgreSQL, escape wildcard `LIKE`, gunakan eager loading (`with(...)`) & **paginasi eksplisit** (dilarang `Model::all()` mentah di Controller/endpoint daftar), plus DB index pada foreign key & kolom filter.
- **Upload Hardening:** Validasi MIME aktual file (bukan ekstensi saja) dan re-encode / strip EXIF metadata gambar yang diunggah.
- **Zero Swallowed Errors & Fake Stubs:** Dilarang `try/catch` kosong (baik PHP `catch (\Throwable) {}`, JS `.catch(() => {})`, maupun Dart `catchError((_) {})`), DAN form Mobile (`Daftar`/`Masuk`/`Order`) dilarang hanya menangkap `on ApiException` tanpa fallback `catch (e)` + indikator loading agar error jaringan/JSON tidak pernah hilang diam-diam. Dilarang pula hardcoded dummy array pada endpoint produksi.

## 4. Pre-Scanner, Live E2E API & Automated Tests Wajib
- Jalankan pre-scanner keamanan sebelum merilis/mengaudit (`0` temuan Critical/High, `0` error di `storage/logs/laravel.log`, dan untuk Flutter Web wajib `--no-web-resources-cdn`):
  `php /opt/homebrew/var/www/kantor-ai/storage/kantor-ai/tools/audit_security_fast.php --workspace .`
- Pastikan kontrak path API di Mobile Client (`ApiClient` + repository) sinkron 100% dengan `routes/api.php` dan `AppConfig.apiBaseUrl` (tidak menggandakan `/api/v1/api/v1` maupun menembak port static saat live preview), serta uji endpoint `register`, `login`, RBAC/IDOR, & concurrency hingga nol error.
- Tulis Feature/Unit Test nyata mencakup happy path, `401/403` anti-IDOR, `422` validasi, dan edge-case transaksi/refund, lalu jalankan test suite + `./vendor/bin/pint` (atau `flutter analyze && flutter test --no-pub --timeout 30s`) hingga **100% pass**.
