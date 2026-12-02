# UI/UX Design Specification & Visual Blueprint
## **AntarKota — Platform Kurir Lokal Dalam Kota (Makanan, Minuman, Pasar, Paket & Barang)**

- **Disusun Oleh:** Winda (Creative Director & Principal UI/UX Designer — Kantor AI)
- **Untuk Eksekutor:** Alif (Web Laravel + Blade + Tailwind + API) & Iwar (Flutter Mobile App)
- **Auditor Visual & Kualitas:** Adi (QA & Visual Audit) & Ikram (Security & Architecture)
- **Referensi Utama:** `docs/client-attachments/QuickDrop Delivery App.jpg` + `docs/PRD.md` v1.0
- **Target Kualitas:** Produksi Komersial Global (`>= 95%`, kelas Gojek / Grab / Lalamove / Stripe)

---

## 1. Filosofi Desain & Aturan Anti-Wireframe (WAJIB DIPATUHI 100%)

1. **Adopsi Penuh Visual Language `QuickDrop Delivery App.jpg` dengan Palet *Fresh Express Logistics*:**
   - Mengambil struktur lengkung berkarakter, kedalaman kartu tanpa garis kaku, ilustrasi 3D & foto nyata terintegrasi mulus, *floating address pill*, *layered vector map + floating curved bottom sheet*, stepper 4-tahap ber-timestamp, serta layar dalam yang kaya informasi.
   - Mengalihkan tema kuning lampiran ke identitas resmi **AntarKota**: **Royal Cobalt Blue (`#1D4ED8` / `#0F296B`)**, **Express Orange (`#F97316`)**, dan **Emerald Mint (`#059669`)** di atas kanvas sejuk **`#F4F6FA` / `#F8FAFC`**.
2. **Basmi "Penyakit Kotak Garis Abu-Abu" (*Anti-Wireframe Border Disease*):**
   - **DILARANG** membungkus seluruh kartu, panel, atau baris list dengan `border: 1px solid #E2E8F0` tipis berulang di atas latar putih polos.
   - Gunakan **Layered Elevation**: kanvas `#F4F6FA` sebagai dasar, kartu `#FFFFFF` **tanpa border** (`border: 0`) dengan bayangan bertingkat lembut (`shadow-card`), serta pemisahan hierarki melalui kontras permukaan (`#F1F5F9` untuk input/chip, `#EFF6FF` untuk sorotan info) dan tipografi tegas.
   - Pengecualian border tipis (`1px`) hanya untuk **status focus input** (`#1D4ED8` 2px) atau **border semantik halus** (`#FECACA` pada banner error).
3. **Zero Ruang Kosong `> 40%` & Zero Grid Timpang:**
   - **Web:** Grid 5 layanan wajib simetris (`grid-cols-5` di `1440px`, 5-item bar rapi di `1024px`, horizontal rail / stacked cards di `390px`) — **DILARANG** grid `3+2` meninggalkan ruang kosong! Section testimoni wajib **3 kartu simetris** (dilarang 1 kartu review melebar penuh sendirian).
   - **Mobile & Admin:** Halaman dalam (`Pesanan Saya`, `Order Aktif`, `Lacak`, `Dompet`, `Profil`, `/admin/orders`) dilarang menyisakan `> 40%` area putih kosong saat data sedikit (tampilkan ringkasan performa, checklist muatan, ringkasan komisi, atau pintasan aksi cepat yang relevan di bagian bawah).
4. **Aset Nyata Menyatu Mulus:**
   - DILARANG menempel gambar stiker berkotak putih di atas kartu berwarna pastel.
   - DILARANG memakai emoji Unicode sebagai ikon navigasi/fitur utama di tombol/sidebar/profil (pakai Lucide/Heroicons SVG di Web & Material Symbols/Rounded Icons di Flutter). Emoji sapaan `👋` diperbolehkan hanya pada teks greeting `"Halo, Raka! 👋"`.

---

## 2. Identitas Brand, Logo & Inventaris Aset Visual

### 2.1 Nama Brand & Tagline
- **Nama Resmi:** **AntarKota**
- **Tagline Pendamping:** `Kurir Lokal Dalam Kota • Makanan, Minuman, Pasar, Paket & Barang`
- **Label Android Launcher:** `android:label="AntarKota"`

### 2.2 Master Logo SVG & App Icon
| Aset | Lokasi Web | Lokasi Mobile | Penggunaan |
| :--- | :--- | :--- | :--- |
| `brand-logo.svg` | `public/images/antarkota/brand-logo.svg` | `mobile-app/assets/images/brand-logo.svg` | Navbar terang, halaman Login/Register, Invoice/Cek Resi |
| `brand-logo-light.svg` | `public/images/antarkota/brand-logo-light.svg` | `mobile-app/assets/images/brand-logo-light.svg` | Sidebar Admin gelap/biru, Header gradien Cobalt Onboarding & Footer gelap |
| `ic_launcher.png` | `public/images/antarkota/ic_launcher.png` (Favicon/PWA) | `android/app/src/main/res/mipmap-*/ic_launcher.png` | Ikon aplikasi Android **full-bleed 100% kanvas** tanpa bingkai putih |

### 2.3 Inventaris 14 Aset PNG Kaya (`public/images/antarkota/` & `mobile-app/assets/images/`)
Seluruh aset berikut telah tersedia dan wajib didaftarkan di `mobile-app/pubspec.yaml` (`assets/images/`):
1. `hero-courier-mascot.png` — Maskot kurir 3D mengendarai skuter biru-oranye dengan boks AntarKota (Hero Web & Onboarding M1).
2. `service-makanan.png` — Ilustrasi 3D hidangan hangat Nusantara (Layanan `Makanan`).
3. `service-minuman.png` — Ilustrasi 3D es kopi susu gula aren & boba cup anti-tumpah (Layanan `Minuman`).
4. `service-pasar.png` — Ilustrasi 3D keranjang sayur segar, buah & bahan pasar (Layanan `Pasar`).
5. `service-paket.png` — Ilustrasi 3D paket kardus ekspres berlabel barcode & pita biru (Layanan `Paket`).
6. `service-barang.png` — Ilustrasi 3D kotak logistik barang & stok toko (Layanan `Barang`).
7. `promo-banner-gift.png` — Artwork 3D kotak kado oranye-biru dengan badge `%` (Banner Promo Web & Mobile).
8. `promo-free-delivery.png` — Artwork 3D skuter ekspres promo ongkir (Kartu Promo Sekunder / Ongkir Hemat).
9. `merchant-warung-nusantara.png` — Foto kuliner Nusantara appetizing (Kartu Rekomendasi Populer: Warung Nusantara).
10. `merchant-kopi-kota.png` — Foto minuman kafe modern (Kartu Rekomendasi Populer: Kedai Kopi Kota).
11. `merchant-pasar-pagi.png` — Foto lapak sayur & buah segar (Kartu Rekomendasi Populer: Pasar Pagi Segar).
12. `empty-orders.png` — Ilustrasi custom empty state kotak pengiriman dengan pin biru & pesawat kertas oranye.
13. `avatar-customer-default.png` — Avatar 3D pelanggan urban ramah.
14. `avatar-courier-default.png` — Avatar 3D mitra kurir berhelm & jaket Royal Cobalt Blue-Orange.

---

## 3. Design System & Token (`Fresh Express Logistics`)

### 3.1 Palet Warna & Kontras (WCAG AA >= 4.5:1)
| Token | Hex | Kegunaan | Kontras Teks |
| :--- | :--- | :--- | :--- |
| `--color-primary` | `#1D4ED8` | Royal Cobalt Blue — tombol utama, active tab, link aktif, aksen brand | Teks putih `#FFFFFF` (6.7:1 PASS) |
| `--color-primary-deep` | `#0F296B` | Deep Cobalt — awal gradien header lengkung, sidebar Admin, hero accent | Teks putih `#FFFFFF` (12.8:1 PASS) |
| `--color-primary-soft` | `#EFF6FF` | Highlight biru lembut, pill latar ikon/badge info | Teks `#1E40AF` (7.9:1 PASS) |
| `--color-secondary` | `#F97316` | Express Orange — badge ETA, pin tujuan, promo tag, tombol aksi kurir | Teks `#FFFFFF` pada tombol besar bold / `#7C2D12` di soft `#FFF7ED` |
| `--color-secondary-deep` | `#EA580C` | Hover/pressed Express Orange & teks aksen oranye di atas putih | Teks `#FFFFFF` / di atas putih >= 3.6:1 (large) & `#C2410C` (5.2:1 normal) |
| `--color-mint` | `#059669` | Emerald Mint — status `selesai`, badge `Online Siap Narik`, saldo aman | Teks `#FFFFFF` (3.8:1 large) / `#047857` di atas `#ECFDF5` (5.0:1 PASS) |
| `--color-canvas` | `#F4F6FA` | Latar belakang utama halaman Web, Admin & Mobile | - |
| `--color-surface` | `#FFFFFF` | Permukaan kartu utama, modal, bottom sheet | Teks `#0F172A` (17.4:1 PASS) |
| `--color-surface-muted` | `#F1F5F9` | Isian input pill, badge netral, track progress bar | Teks `#334155` (10.5:1 PASS) |
| `--color-ink-primary` | `#0F172A` | Heading, label utama, nominal harga, nomor resi | - |
| `--color-ink-secondary` | `#475569` | Subjudul, metadata alamat, deskripsi | 7.5:1 di atas `#FFFFFF` |
| `--color-ink-muted` | `#64748B` | Timestamp, placeholder, label mikro | 4.7:1 di atas `#FFFFFF` |
| `--color-danger` | `#DC2626` | Error validasi, batalkan order, suspend, wajib setor tinggi | Teks `#FFFFFF` (4.8:1 PASS) / `#B91C1C` di `#FEF2F2` |
| `--color-warning` | `#D97706` | Status `menunggu_kurir` / `pending_verification` / deposit rendah | `#92400E` di `#FFFBEB` (6.9:1 PASS) |

### 3.2 Gradien Utama
- **Curved Header & Hero Gradient (`grad-cobalt`):** `linear-gradient(135deg, #0F296B 0%, #1D4ED8 62%, #2563EB 100%)`
- **Promo 3D Gradient (`grad-promo`):** `linear-gradient(135deg, #1D4ED8 0%, #3B82F6 55%, #F97316 120%)`
- **Promo Express Orange (`grad-orange`):** `linear-gradient(135deg, #EA580C 0%, #F97316 100%)`
- **Mobile Desktop Frame Backdrop (`grad-backdrop`):** `linear-gradient(160deg, #091945 0%, #0F296B 48%, #1E293B 100%)`

### 3.3 Layered Elevation Shadows & Radii
- `shadow-card`: `0 10px 30px -8px rgba(15, 23, 42, 0.07), 0 2px 6px -1px rgba(15, 23, 42, 0.04)` (Flutter: `BoxShadow(color: Color(0x120F172A), blurRadius: 24, offset: Offset(0, 8))`)
- `shadow-floating`: `0 18px 42px -10px rgba(15, 41, 107, 0.16)` (untuk *Floating Address Pill*, *Floating Tracking Bottom Sheet*, *Floating Preview Card* di Hero)
- `shadow-cta`: `0 10px 24px -4px rgba(29, 78, 216, 0.32)`
- **Radii:**
  - `radius-card`: `20px` (`20.0` dp)
  - `radius-sheet`: `32px` (`32.0` dp top-left & top-right pada Onboarding & Live Tracking Sheet)
  - `radius-pill`: `999px` (tombol CTA utama, address pill, status badge, segmented control)
  - `radius-input`: `14px` Web / `16px` Mobile

### 3.4 Tipografi (`Plus Jakarta Sans`)
- **Web:** Load lokal/CSS `Plus Jakarta Sans` (weight `400, 500, 600, 700, 800`) + fallback `Inter, system-ui, sans-serif`.
- **Mobile Flutter:** Wajib bundle file `.ttf` lokal di `mobile-app/assets/fonts/` (`PlusJakartaSans-Regular.ttf`, `Medium`, `SemiBold`, `Bold`, `ExtraBold`) dan daftarkan di `pubspec.yaml` (`family: 'PlusJakartaSans'`). **DILARANG** `GoogleFonts` runtime HTTP fetch agar aman offline & di Web `--no-web-resources-cdn`.
- **Skala Tipografi:**
  - `Display Hero (Web)`: `48px` (`1440px`) / `36px` (`1024px`) / `30px` (`390px`), Weight `800`, Line-height `1.12`, Letter-spacing `-0.03em`
  - `H1 Screen Title`: `24px`, Weight `800`, Line-height `1.22`
  - `H2 Section Header`: `18px`, Weight `700`, Line-height `1.3`
  - `Card Title`: `15px–16px`, Weight `700`, Line-height `1.35`
  - `Body Regular`: `14px`, Weight `500`, Line-height `1.5`
  - `Caption / Badge`: `12px`, Weight `600`, Line-height `1.3`
  - **Wajib `tabular-nums`** (`font-variant-numeric: tabular-nums` di CSS / `FontFeature.tabularFigures()` di Flutter) untuk seluruh nominal `Rp`, angka KPI, jarak `km`, durasi menit, kode resi, dan PIN 4-digit.

### 3.5 Token 5 Layanan Resmi & Status Order
| Kode Layanan | Label | Aksen Warna | Latar Soft | Ikon PNG |
| :--- | :--- | :--- | :--- | :--- |
| `makanan` | **Makanan** | `#C2410C` | `#FFF7ED` | `service-makanan.png` |
| `minuman` | **Minuman** | `#0369A1` | `#F0F9FF` | `service-minuman.png` |
| `pasar` | **Pasar** | `#047857` | `#ECFDF5` | `service-pasar.png` |
| `paket` | **Paket** | `#1D4ED8` | `#EFF6FF` | `service-paket.png` |
| `barang` | **Barang** | `#6D28D9` | `#F5F3FF` | `service-barang.png` |

| Kode Status | Label UI | Warna Teks | Warna Pill | Stepper Index |
| :--- | :--- | :--- | :--- | :--- |
| `menunggu_kurir` | `Menunggu Kurir` | `#B45309` | `#FEF3C7` | `0` (Order Dibuat) |
| `menuju_jemput` | `Menuju Jemput` | `#1D4ED8` | `#DBEAFE` | `1` (Kurir Menuju Lokasi) |
| `belanja_diambil` | `Belanja / Diambil` | `#C2410C` | `#FFEDD5` | `2` (Belanja / Paket Diambil) |
| `dalam_pengantaran` | `Dalam Pengantaran` | `#0369A1` | `#E0F2FE` | `3` (Dalam Pengantaran) |
| `selesai` | `Selesai` | `#047857` | `#D1FAE5` | `4` (Diterima & Selesai) |
| `dibatalkan` | `Dibatalkan` | `#B91C1C` | `#FEE2E2` | `-` |

---

## 4. Blueprint Web Portal Publik & Pelanggan Web (Laravel + Blade + Tailwind)

### 4.1 Aturan Responsif Global (`1440px`, `1024px`, `390px`)
- Container maksimum: `max-w-7xl mx-auto px-4 sm:px-6 lg:px-8`.
- **Zero Horizontal Overflow:** Seluruh tabel data di `<= 768px` wajib berubah menjadi **Mobile Card List** (`hidden md:block` untuk `<table>`, `md:hidden space-y-3` untuk kartu).
- **Custom Select (`<x-select>`):** Gunakan `appearance-none` + SVG chevron kanan yang terpusat vertikal (`pointer-events-none`) + padding kanan `pr-10` agar teks tidak bertumpuk dengan panah native browser. Setiap input/select wajib memiliki `<label for="...">` eksplisit.

### 4.2 Menu W1: Beranda Portal Publik (`/`)
1. **Sticky Glass Navbar:**
   - Kiri: `brand-logo.svg` (`height: 36px`, clickable ke `/`).
   - Tengah (`hidden lg:flex`): `Layanan` (`#layanan`), `Cek Ongkir` (`#cek-ongkir`), `Lacak Resi` (`/track`), `Daftar Kurir` (`/daftar-kurir`).
   - Kanan: Tombol secondary pill `Masuk` (`/login`) + Primary pill `Pesan Sekarang` (`/pesan` atau `/register`); jika sudah login sebagai `admin` tampilkan tombol `Dashboard Admin` (`/admin/dashboard`), jika `customer` tampilkan `Pesanan Saya` (`/pesanan`).
   - `390px`: Logo kiri + tombol hamburger kanan membuka slide-down glass drawer berisi semua tautan & CTA.
2. **Hero Section Berdimensi:**
   - Latar lembut `#EFF6FF` ke `#F4F6FA` dengan aksen radial blur biru-oranye halus di belakang.
   - Grid `lg:grid-cols-12 gap-10 items-center`:
     - **Kolom Kiri (7 col):**
       - Badge pill atas: dot hijau animasi + `"Layanan Kurir Lokal Dalam Kota • 5 Layanan Express"`.
       - Headline H1: `"Kirim & Titip Beli Dalam Kota Lebih Cepat."` (`Kota` disorot warna `#1D4ED8`).
       - Subheadline: `"Dari makanan hangat, kopi kekinian, belanja pasar pagi, hingga paket & barang usaha — diantar mitra kurir terverifikasi dengan pelacakan live & PIN serah terima."`
       - **Inline Quick Track Bar (Elevated White Pill):** Input `"Masukkan nomor resi (mis. AK-20261202-0001)"` + tombol pill oranye `#F97316` `"Lacak Resi"`.
       - Dual CTA di bawahnya: Primary `#1D4ED8` `"Hitung Ongkir & Pesan"` + Outline soft `"Daftar Jadi Mitra Kurir"`.
     - **Kolom Kanan (5 col):**
       - Komposisi visual bertingkat: `hero-courier-mascot.png` tampil besar jernih tanpa kotak border, disertai **Floating Live Tracker Card** di pojok kiri bawah (`#AK-20261202-0001 • Dalam Pengantaran • ETA 12 mnt`, progress bar 4 tahap) dan **Trust Pill** di kanan atas (`★ 4.9/5 • 8 Zona Kecamatan`).
3. **Section 5 Layanan Resmi (`#layanan` — SIMETRIS PENUH):**
   - Header section terpusat: `"5 Layanan Resmi AntarKota"`.
   - **Grid Simetris:** `grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-5` pada desktop (`1440px` & `1024px` 5 kolom sejajar rata kiri-kanan; di `390px` 1 kolom ringkas atau 5-card list berikon samping agar ZERO grid bolong `3+2`!).
   - Setiap kartu layanan (`bg-white rounded-[22px] p-5 shadow-card hover:-translate-y-1 transition`):
     - Artwork PNG (`service-makanan.png`, dst.) ukuran `72x72` di atas piringan soft glow sesuai warna layanan (TANPA kotak putih bertumpuk!).
     - Judul Layanan + badge mikro (`Talangan Aktif` untuk Makanan/Minuman/Pasar; `Hingga 100 kg` untuk Paket/Barang).
     - Deskripsi 2 baris ringkas + CTA teks `"Cek Tarif ->"` (klik langsung memilih `service_type` pada Kalkulator Ongkir dan scroll halus ke `#cek-ongkir`).
4. **Section Kalkulator Cek Ongkir Antar-Kecamatan (`#cek-ongkir` — 2 Panel Kiri-Kanan):**
   - Container kartu putih besar (`rounded-[28px] shadow-card p-6 lg:p-8`) terbagi `grid-cols-1 lg:grid-cols-12 gap-8`:
     - **Panel Kiri (7 col — Form Input):**
       - `service_type`: Custom `<x-select>` ber-`<label for="calc_service">Jenis Layanan</label>` (`Makanan`, `Minuman`, `Pasar`, `Paket`, `Barang`).
       - `origin_zone_id` & `destination_zone_id` (`grid-cols-1 sm:grid-cols-2 gap-4`): Custom `<x-select>` berlabel `"Kecamatan Penjemputan"` & `"Kecamatan Tujuan"`.
       - Field Kondisional Dinamis (JS Alpine/Vanilla mulus):
         - Muncul saat `Paket` / `Barang`: `estimated_weight_kg` (`<label for="calc_weight">Estimasi Berat (kg)</label>`, min `0.5`, step `0.5`).
         - Muncul saat `Makanan` / `Minuman` / `Pasar`: `estimated_item_cost_idr` (`<label for="calc_talangan">Estimasi Harga Belanja / Talangan (Rp)</label>`, info `"Biaya jasa titip berlaku bila pakai talangan"`).
       - `promo_code`: Input uppercase + tombol pill `"Terapkan"`.
     - **Panel Kanan (5 col — Output Rincian Ongkir Cobalt Card):**
       - Latar gradien `#0F296B -> #1D4ED8` dengan teks putih kontras tinggi + `tabular-nums`:
         - Jarak Haversine (`km`) & Estimasi Waktu (`mnt`).
         - Rincian baris: `Tarif Dasar`, `Tarif Jarak`, `Tambahan Berat (>5 kg)`, `Biaya Jasa Titip`, `Diskon Promo` (hijau mint `#34D399`).
         - Garis pemisah tipis translucent `border-white/15`.
         - **Total Estimasi Ongkir** besar (`28px` bold) + subbaris `Total Termasuk Talangan` (jika ada).
         - Tombol CTA oranye `#F97316` penuh: `"Lanjut Pesan Layanan Ini ->"` (mengarahkan ke `/pesan?service=...&origin=...&dest=...`).
5. **Section Cara Kerja 4 Langkah (`grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6`):**
   - 4 kartu elevasi lembut dengan badge nomor bulat gradien biru-oranye (`01` s/d `04`): `Pilih Layanan`, `Isi Alamat & Rincian`, `Kurir Jemput & Pantau Live`, `Verifikasi PIN 4-Digit`.
6. **Section Rekomendasi Merchant & Promo 3D (`grid-cols-1 lg:grid-cols-12 gap-6`):**
   - Kiri (7 col): 3 kartu merchant simetris (`merchant-warung-nusantara.png`, `merchant-kopi-kota.png`, `merchant-pasar-pagi.png`) dengan foto full-bleed `aspect-[4/3]` + badge rating `★ 4.9` + tombol `Titip Beli`.
   - Kanan (5 col): Banner Promo 3D (`promo-banner-gift.png`) bergradien Cobalt-Orange menampilkan kode promo aktif (`HEMATKOTA30`) + tombol salin satu klik.
7. **Section Testimoni Pengguna (WAJIB 3 KARTU SIMETRIS — `grid-cols-1 md:grid-cols-3 gap-6`):**
   - 3 kartu ulasan berimbang menampilkan `avatar-customer-default.png` / `avatar-courier-default.png`, nama pelanggan/mitra, layanan yang digunakan (`Makanan`, `Pasar`, `Paket`), rating 5 bintang oranye, dan kutipan ulasan Bahasa Indonesia.
8. **CTA Banner Mitra Kurir & Footer Lengkap:**
   - Banner gelap-cobalt bergradasi dengan `promo-free-delivery.png` + tombol `Daftar Mitra Kurir Sekarang`.
   - Footer 4 kolom: Brand `brand-logo-light.svg` + deskripsi kota, Navigasi Portal, 5 Layanan, Kontak Operasional Kota (`WhatsApp Support`).

### 4.3 Menu W2: Halaman Cek Resi Publik (`/track` & `/track/{resi}`)
- **Search Card Atas:** Input besar `resi_number` + tombol `Lacak Sekarang` + **Chip Contoh Resi Demo** (`AK-20261202-0001`, `AK-20261202-0003`, `AK-20261202-0005`) agar Bos Alwi/pengunjung bisa klik sekali untuk langsung mencoba.
- **4 UI States:**
  1. *Initial/Empty:* Kartu putih elevated dengan `empty-orders.png`, judul `"Lacak Perjalanan Pesanan Anda"`, & tombol chip contoh resi.
  2. *Loading:* Skeleton shimmer biru-abu pada blok peta & 4 baris timeline.
  3. *Not Found (`404`):* Banner kartu santun `"Nomor Resi Tidak Ditemukan"` + keterangan format `AK-YYYYMMDD-XXXX` + tombol `Cari Resi Lain`.
  4. *Success:*
     - Header Resi: `#AK-...`, Badge 5 Layanan, Badge Status, & Pill `Estimasi Tiba / Jarak`.
     - **Visual Peta Rute SVG Interaktif:** Menampilkan node Kecamatan Asal -> kurva rute -> pin Kecamatan Tujuan + ikon skuter posisi kurir sesuai tahap status.
     - **Stepper Timeline 4-Tahap** lengkap dengan timestamp dari `order_status_logs`.
     - **Kartu Kurir Tersanitasi:** Avatar `avatar-courier-default.png`, Nama Depan Kurir, Jenis Motor, Plat disensor (`N 4*** AB`). **DILARANG** menampilkan `handover_pin`, HP lengkap, alamat rumah detail, atau saldo kurir!
     - **Galeri Foto Bukti:** `pickup_proof_photo` & `delivery_proof_photo` (klik untuk modal zoom).

### 4.4 Menu W3: Auth & Portal Pelanggan Web (`/login`, `/register`, `/daftar-kurir`, `/pesan`, `/pesanan`, `/pesanan/{resi}`)
- **`/login` & `/register`:** Layout centered split-card (`max-w-4xl`): sisi kiri panel Cobalt (`brand-logo-light.svg`, `hero-courier-mascot.png`, 3 keunggulan layanan), sisi kanan form bersih dengan `<label for>`, toggle lihat sandi, error banner jelas per field.
- **`/daftar-kurir`:** Form pendaftaran Mitra Kurir lengkap (`Nama`, `No. HP`, `Email`, `Kata Sandi`, `Konfirmasi`, `Plat Motor`, `Jenis Motor`, `Zona Utama` via `<x-select>`) -> redirect ke halaman status `Menunggu Verifikasi Admin`.
- **`/pesan` (Pelanggan Login):** Wizard 3 langkah terstruktur di Web (`Alamat & Zona` -> `Dinamis Item/Talangan vs Berat/Detail` -> `Ringkasan Ongkir Haversine + Promo + Metode Bayar`) + `Idempotency-Key` hidden input.
- **`/pesanan` & `/pesanan/{resi}`:** Daftar order milik pelanggan (tabel desktop -> kartu di `390px`) dan halaman detail yang menampilkan **Kartu PIN 4-Digit Besar**, timeline 4-tahap, foto bukti, **Live Chat Kurir**, tombol `Batalkan Pesanan` (`menunggu_kurir`), & form `Beri Rating 1–5 Bintang` (`selesai`).

---

## 5. Blueprint Web Admin Pusat (`/admin/*`)

### 5.1 Shell & Navigasi Admin
- **Desktop & Tablet (`>= 1024px`):** Sidebar kiri tetap lebar `256px` berlatar `#0F296B` (Deep Cobalt) dengan `brand-logo-light.svg` di atas, daftar menu berikon SVG + **Live Queue Pill Badges**:
  1. `Dashboard` (`/admin/dashboard`)
  2. `Live Dispatch & Order` (`/admin/orders`) — badge jumlah `menunggu_kurir` (oranye)
  3. `Zona & Tarif` (`/admin/zones`)
  4. `Mitra Kurir` (`/admin/couriers`) — badge jumlah `pending_verification` (kuning/oranye)
  5. `Keuangan & COD` (`/admin/finance`) — badge jumlah `(topup_pending + withdraw_pending)`
  6. `Kode Promo` (`/admin/promos`)
  7. `Pelanggan` (`/admin/customers`)
  8. `Pengaturan Kota` (`/admin/settings`)
- **Mobile (`390px`):** Topbar dengan tombol menu kiri (membuka slide-over drawer sidebar), judul halaman, dan avatar Admin + tombol Keluar.

### 5.2 Spesifikasi Tiap Menu Admin (`A1–A8`)
1. **A1 Dashboard (`/admin/dashboard`):**
   - **6 Kartu KPI (`grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5`):**
     1. `Order Masuk Hari Ini` (total + mini pill breakdown 5 layanan: `Mkn`, `Mnm`, `Psr`, `Pkt`, `Brg`).
     2. `Sedang Berjalan` (`menuju_jemput` + `belanja_diambil` + `dalam_pengantaran`).
     3. `Selesai Hari Ini` (plus persentase penyelesaian).
     4. `Omzet Ongkir Hari Ini` (`Rp ...`, `tabular-nums`).
     5. `Komisi Bersih Platform` (`Rp ...`).
     6. `Total COD/Talangan & Kurir Online` (`Rp ...` | badge mint `X Kurir Online`).
   - **Grafik SVG 7 Hari Terakhir (`grid-cols-1 lg:grid-cols-12 gap-6`):**
     - Kiri (8 col): Grafik batang + garis tren 7 hari (`Jumlah Order` & `Omzet Ongkir`) dengan sumbu X tanggal pendek (`02/12`) agar bebas tabrakan label, plus tooltip hover.
     - Kanan (4 col): **Panel Pengingat Urgent** — daftar order `menunggu_kurir > 5 menit` lengkap dengan durasi tunggu dan tombol `Tugaskan ->` ke detail dispatch.
2. **A2 Live Dispatch & Order (`/admin/orders` & `/admin/orders/{id}`):**
   - **Toolbar Filter Elevated Card:** Input `search`, `<x-select>` `service_type` (5 layanan), `status`, `payment_method`, `date_from`, `date_to`, `sort`, tombol `Filter` + `Reset`, dan tombol kanan hijau-biru **`Export CSV`** (dengan sanitasi anti-formula-injection `=,+,-,@,\t,\r`).
   - **Tabel (`hidden md:block`) & Card List (`md:hidden`):** Kolom Resi, Layanan (pill warna), Pelanggan, Rute Zona, Bayar & Total (`tabular-nums`), Kurir (atau badge peringatan `"Belum Ada Kurir"`), Status, Aksi `Detail / Dispatch`. Paginasi `15`/halaman.
   - **Detail Order (`/admin/orders/{id}`):**
     - Rincian alamat jemput & tujuan + rute zona.
     - Panel Dinamis: Tabel Item Belanja + Talangan (`Makanan`/`Minuman`/`Pasar`) ATAU Detail Barang + Berat kg + Fragile (`Paket`/`Barang`).
     - Rincian Billing + Promo + Komisi Platform + Bersih Kurir.
     - Galeri Foto Bukti Nota/Paket & Serah Terima (klik -> modal zoom) + Log Chat Read-Only.
     - **Panel Aksi Live Dispatch:** `<x-select>` pilih kurir aktif & online (tampilkan nama, zona, saldo deposit) + tombol `Tugaskan Kurir Manual`; tombol `Batalkan Penugasan` (bila `menuju_jemput`); tombol `Batalkan Order` (modal konfirmasi + input alasan wajib).
3. **A3 Zona Kecamatan (`/admin/zones`):** Search, filter status, tombol `+ Tambah Zona`, tabel->mobile card list, Modal Tambah/Edit Zona (`code`, `name`, `subdistricts`, `latitude`, `longitude`, `base_fare_idr`, `per_km_fare_idr`, `is_active`), tombol toggle status & hapus aman.
4. **A4 Mitra Kurir (`/admin/couriers`):** Tab status (`Semua`, `Menunggu Verifikasi`, `Aktif`, `Ditangguhkan`), search + filter zona & online status, tabel->mobile cards, tombol `Setujui Mitra`, modal `Tolak` (alasan wajib), modal `Tangguhkan` (alasan wajib), tombol `Aktifkan Kembali`.
5. **A5 Keuangan Kota (`/admin/finance`):** 3 Tab (`Approval Top-Up`, `Approval Withdraw`, `Rekonsiliasi COD`).
   - Top-Up: Preview thumbnail bukti transfer + klik **Lightbox Modal**, tombol `Setujui` & modal `Tolak` (alasan wajib).
   - Withdraw: Info rekening lengkap, modal `Setujui & Tandai Transfer` (`transfer_reference` input) & modal `Tolak & Kembalikan Saldo` (alasan wajib).
   - COD: Filter tanggal & status, tombol `Konfirmasi Lunas` per baris.
6. **A6 Kode Promo (`/admin/promos`):** Search & filter, kuota progress bar (`used_count / max_quota`), Modal Tambah/Edit Promo, toggle aktif.
7. **A7 Pelanggan (`/admin/customers`):** Search & paginasi, jumlah alamat & total order, link lihat order, toggle aktif/nonaktif akun.
8. **A8 Pengaturan Kota (`/admin/settings`):** Kartu form tunggal terbagi 2 kelompok logis (*Komisi & Biaya Jasa* + *Batas Berat, Deposit & Kontak*) dengan label jelas, helper text satuan (`%`, `Rp`, `kg`), dan tombol `Simpan Pengaturan`.

---

## 6. Blueprint Aplikasi Mobile Flutter (`mobile-app/`)

### 6.1 Arsitektur Shell, Web Frame, SafeArea & Font Lokal
- **Responsive Shell:**
  - Jika `kIsWeb && MediaQuery.of(context).size.width >= 680`: bungkus root scaffold dalam centered phone bezel (`maxWidth: 430`, `borderRadius: 36`, shadow elegan) di atas latar gradasi `#091945 -> #0F296B -> #1E293B`.
  - Jika mobile portrait (`390x844`) atau landscape (`844x390`): full-bleed dengan `SafeArea` dan `SingleChildScrollView` / `LayoutBuilder` agar zero RenderFlex overflow pada orientasi apa pun.
- **Material 3 Theme & Font:** `useMaterial3: true`, `fontFamily: 'PlusJakartaSans'` (lokal `.ttf` di `assets/fonts/`), `ThemeData.scaffoldBackgroundColor = Color(0xFFF4F6FA)`.
- **Security & State Guard:**
  - Token disimpan di `flutter_secure_storage` (tidak memakai `SharedPreferences` untuk bearer token, tidak memanggil `db.execute('PRAGMA ...')`).
  - Seluruh tombol submit form memakai loading state + `try { ... } on ApiException catch (e) { ... } catch (e) { ... }` sehingga error jaringan/validasi selalu tampil sebagai banner error merah jelas (`>= 4.5:1`).
  - Tombol Quick-Login demo **HANYA** tampil bila `kDebugMode && const bool.fromEnvironment('ENABLE_DEMO_AUTH', defaultValue: false)`.

### 6.2 Layar M1: Onboarding & Welcome (Adopsi Phone 1 `QuickDrop Delivery App.jpg`)
- **Bagian Atas (~54%):** Gradien `#0F296B -> #1D4ED8` dengan CustomPainter siluet skyline gedung kota biru halus, `brand-logo-light.svg` (atau emblem + teks `AntarKota`), pill tagline `"Makanan • Minuman • Pasar • Paket • Barang"`, dan `hero-courier-mascot.png` berukuran besar di tengah.
- **Bagian Bawah (~46%) — Curved White Sheet (`BorderRadius.vertical(top: Radius.circular(36))`):**
  - `PageView` 3 slide onboarding:
    1. `"Kirim & Titip Beli Dalam Kota Lebih Cepat"`
    2. `"Belanja Pasar, Makanan & Minuman Pakai Talangan"`
    3. `"Lacak Live & Serah Terima Aman Pakai PIN 4-Digit"`
  - Progress dots (dot aktif pill panjang `#1D4ED8`, dot lain `#CBD5E1`).
  - Tombol CTA utama `height: 54dp` pill gelap-cobalt `#0F172A` / `#1D4ED8` bertuliskan `"Mulai Sekarang"` + ikon panah kanan.

### 6.3 Layar M2: Autentikasi (`Masuk`, `Daftar Pelanggan`, `Daftar Mitra Kurir`, `Pending Verifikasi`)
- **Layar Masuk:**
  - Header bersih dengan `brand-logo.svg`, judul `"Selamat Datang Kembali"`, subjudul `"Masuk untuk mulai kirim atau ambil order kota"`.
  - **Segmented Role Pill (`Pelanggan` | `Mitra Kurir`)** dengan animasi halus `#1D4ED8` aktif.
  - Input pill berikon prefix (`Email atau No. HP`, `Kata Sandi` + toggle mata), error field inline.
  - Tombol `52dp` `"Masuk"`, link `"Daftar Pelanggan Baru"` dan `"Daftar Jadi Mitra Kurir"`.
- **Layar Daftar Pelanggan:** `Nama Lengkap`, `No. HP`, `Email`, `Kata Sandi`, `Konfirmasi Kata Sandi`.
- **Layar Daftar Mitra Kurir:** Data akun + section khusus kendaraan (`Plat Nomor Motor`, `Jenis Motor`, Dropdown `Zona Kecamatan Utama` dari `/api/v1/zones`).
- **Layar Status Menunggu Verifikasi Kurir (`pending_verification` / `rejected`):**
  - Kartu status informatif dengan ikon jam pasir / badge status, rincian kendaraan & zona terdaftar, alasan penolakan (jika `rejected`), tombol `Refresh Status` & tombol `Keluar`.

### 6.4 Mode Pelanggan (`M3–M7`) — 4 Tab Bottom Navigation (`Beranda`, `Pesanan`, `Lacak`, `Profil`)
1. **M3 Tab Beranda (Adopsi Phone 2 & Long Screen `QuickDrop Delivery App.jpg`):**
   - **Curved Cobalt Header (`#0F296B -> #1D4ED8`, bottom radius `28dp`):**
     - Baris atas: Sapaan `"Halo, [Nama Depan]! 👋"` + subjudul `"Mau kirim atau titip beli apa hari ini?"` + Avatar bulat kanan atas (`avatar-customer-default.png`).
     - **Floating Address Pill (putih lembut, `shadow-floating`):** Pin oranye `#F97316` + `"Antar ke"` + nama alamat favorit aktif (`"Rumah • Lowokwaru"`) + chevron (tap buka bottom sheet pilih/tambah alamat).
   - **Bilah Cari / Lacak Cepat:** Pill `#FFFFFF` berbayang halus (`"Cari layanan atau ketik nomor resi AK-..."`).
   - **5 Ubin Layanan Resmi AntarKota:** Baris simetris 5 layanan (`Makanan`, `Minuman`, `Pasar`, `Paket`, `Barang`) menggunakan kartu putih membulat berbayang lembut (`BoxShadow` tanpa border abu-abu!) dan artwork `service-*.png` menyatu rapi -> tap langsung buka `M4 Order Wizard`. (Pada layar `390px`, tampilkan `ListView.separated` horizontal dengan lebar tile ~`78dp` + gap `10dp` sehingga 4.5–5 tile terlihat sekaligus dengan indikasi scroll halus — atau 5 icon grid rapat simetris; **JANGAN** grid `3+2` yang bolong!).
   - **Mini-Card Order Aktif (jika ada):** Kartu Cobalt-soft menampilkan resi `#AK-...`, badge status, progress bar 4-tahap, & tombol `"Lacak"`.
   - **Section Rekomendasi Populer (`Lihat Semua ->`):** Kartu horizontal dengan foto nyata (`merchant-warung-nusantara.png`, `merchant-kopi-kota.png`, `merchant-pasar-pagi.png`), nama merchant, ETA, rating bintang, & pill `"Titip Beli"`.
   - **Banner Promo 3D:** Kartu gradien dengan `promo-banner-gift.png`, judul promo dari API, kode promo `HEMATKOTA30` + tombol `"Salin"`.
   - **Section Cara Kerja (4 Langkah):** 4 row/card bernomor bulat biru-oranye (`Pilih Layanan`, `Isi Detail`, `Pantau Kurir`, `PIN 4-Digit`).
2. **M4 Order Wizard & Checkout (`My Cart` Style):**
   - Step indicator atas (`1. Alamat` -> `2. Detail` -> `3. Bayar`).
   - Step 1: Pilih dari Alamat Favorit (1-tap isi otomatis!) atau input manual + pilih Zona Asal & Tujuan + Nama/HP Penerima.
   - Step 2:
     - `Makanan`/`Minuman`/`Pasar`: Nama toko (opsional), Dynamic Item List (`+ Tambah Item` dengan `nama_item`, `qty`, `catatan` pedas/es/gula), & `Estimasi Harga Barang / Talangan (Rp)`.
     - `Paket`/`Barang`: `Detail Isi Paket/Barang`, Stepper `Estimasi Berat (kg)` (`0.5` step), Switch `Barang Mudah Pecah (Fragile)`, catatan penjemputan.
   - Step 3 (Ringkasan Order): Daftar item/paket, jarak `km`, breakdown ongkir transparan (`Tarif Dasar`, `Tarif Jarak`, `Tambahan Berat`, `Jasa Titip`, `Diskon`), Input `Kode Promo` + tombol `PAKAI`, 3 Radio Cards Metode Bayar (`Tunai di Penjemput`, `COD di Penerima`, `Transfer / Saldo`), & tombol `52dp` `"Pesan Kurir Sekarang"`.
3. **M5 Tab Pesanan Saya (Zero >40% Empty Space!):**
   - Segmented Tab: `Berjalan` | `Riwayat Selesai` + chip filter 5 layanan + search resi.
   - Kartu order berbayang lembut (`shadow-card`, NO border): badge layanan, `#AK-...`, rute zona, status pill, grand total (`tabular-nums`), tombol cepat `Lacak & PIN` / `Pesan Lagi` / `Beri Rating`.
   - **Footer Bermakna di Bawah List:** Kartu **Ringkasan Aktivitas Bulan Ini** (`Order Bulan Ini`, `Layanan Favorit`) + **Baris Pintasan Pesan Cepat 5 Layanan** sehingga layar tetap kaya & seimbang meski order masih sedikit.
4. **M6 Layar Live Tracking, PIN 4-Digit, Chat & Rating (Adopsi Phone 3 `QuickDrop Delivery App.jpg`):**
   - **Bagian Atas (~44% tinggi layar):** `CustomPainter` peta vektor kota bertingkat (blok kota `#E2E8F0` lembut, taman `#DCFCE7`, jalan raya putih bertepi halus, sungai biru muda `#DBEAFE`, rute lengkung putus-putus/solid biru-oranye, pin toko/jemput, pin tujuan oranye, dan ikon skuter kurir yang posisinya bergerak proporsional terhadap status). Header overlay tombol kembali + tombol refresh.
   - **Floating Curved Bottom Sheet (`BorderRadius.vertical(top: Radius.circular(32))`, `shadow-floating`):**
     - Drag handle pill di tengah atas.
     - Baris judul: `#AK-...` + Status Terkini di kiri | `"Estimasi Tiba"` + Pill Oranye `"12 mnt"` di kanan.
     - **Stepper 4-Tahap Horizontal** (lingkaran ikon centang aktif biru/hijau, garis progres, label singkat, jam real-time).
     - **Kartu PIN 4-Digit Serah Terima:** Latar `#EFF6FF`, 4 kotak digit besar bold (`7`, `4`, `9`, `2`), teks pengingat keamanan.
     - **Kartu Mitra Kurir (saat sudah diambil):** Avatar `avatar-courier-default.png`, Nama, Plat & Motor, Rating, tombol bulat `Chat` (buka `M11`) & `Foto Bukti` (dialog zoom foto nota/paket).
     - Tombol `Batalkan Pesanan` (muncul hanya jika `menunggu_kurir`) dengan dialog konfirmasi.
     - Kartu/Sheet `Beri Rating 1–5 Bintang` (muncul jika `selesai` dan belum di-review).
5. **M7 Tab Profil Pelanggan:**
   - Curved header profil dengan `avatar-customer-default.png`, Nama, Email/HP, dan **2 Mini-KPI Card** (`Order Selesai`, `Alamat Tersimpan`).
   - Kartu menu elevasi lembut: `Alamat Favorit (CRUD)`, `Pesanan Saya`, `Notifikasi Status` (switch), `Pusat Bantuan Kota`, dan `Keluar` (merah + konfirmasi).

### 6.5 Mode Mitra Kurir (`M8–M12`) — 4 Tab Bottom Navigation (`Bursa`, `Aktif`, `Dompet`, `Profil`)
1. **M8 Tab Bursa Order Kota:**
   - **Header Gradien Cobalt:** Avatar `avatar-courier-default.png`, Nama & Zona Utama, **Switch Besar `Online Siap Narik` / `Offline`** (berindikator dot Mint `#059669`), serta 2 pill metrik (`Saldo Deposit` & `Setoran COD`). Jika deposit < minimum, tampilkan banner peringatan kuning/oranye dengan tombol cepat `Top-Up Sekarang`.
   - Filter horizontal: Chips `Semua`, `Makanan`, `Minuman`, `Pasar`, `Paket`, `Barang` + toggle `Zona Saya` / `Semua Zona`.
   - **Kartu Bursa Order:** Badge layanan, `#AK-...`, Zona Asal -> Tujuan (`km`), ringkasan muatan (`"4 item pasar • Talangan Rp 85.000"` atau `"Paket • 1.5 kg"`), metode bayar, **Estimasi Bersih Kurir** (sorot hijau/biru bold), dan tombol **`Ambil Order` (`height: 52dp`)**. Menangani `409 Conflict` (snackbar/banner + auto refresh pool) & `422 Deposit Kurang` (dialog pintasan Top-Up).
2. **M9 Tab Order Aktif Kurir (Zero >40% Empty Space!):**
   - *Empty State:* `empty-orders.png` + kartu **Ringkasan Performa Hari Ini** (`Order Selesai`, `Pendapatan Hari Ini`, `Status Online`) + tombol `52dp` `Cari Order di Bursa`.
   - *Active State:* Switcher chip jika kurir memegang >1 order aktif, Header Resi + Alamat Jemput & Tujuan (tombol `Salin` + `Chat Pelanggan`), Checklist Item Belanja / Detail Berat, **Area Upload Foto Bukti Paket/Nota** (preview thumbnail + pilih kamera/galeri + upload), **Tombol Aksi Utama (`height: 54dp`)** sesuai state:
     - `menuju_jemput` -> `"Sudah Ambil / Selesai Belanja"` (oranye/biru)
     - `belanja_diambil` -> `"Mulai Pengantaran ke Tujuan"`
     - `dalam_pengantaran` -> **Kartu Verifikasi PIN 4-Digit** (4 kotak input angka besar + kotak tagihan tunai COD bila `cod_penerima` + tombol `"Verifikasi PIN & Selesaikan"`).
   - **Kartu Ringkasan Keuangan Order di Bawah:** Menampilkan Ongkir, Komisi Platform, Pendapatan Bersih Kurir, & Dampak ke Saldo Deposit agar layar selalu informatif penuh.
3. **M10 Tab Dompet Kurir:**
   - **Kartu Saldo Deposit Utama (Gradien Cobalt):** `Saldo Deposit Tersedia` besar (`tabular-nums`), `Kewajiban Setoran COD`, `Pendapatan Hari Ini`, dan 2 tombol sejajar (`height: 48dp`): **`Ajukan Top-Up`** & **`Tarik Saldo`**.
   - Modal Bottom Sheet `Ajukan Top-Up` (nominal >= 20.000, bank pengirim, picker foto bukti transfer) & `Ajukan Withdraw` (nominal >= 25.000, bank/e-wallet, no rekening, atas nama).
   - Segmented Tab Riwayat: `Mutasi Saldo` | `Status Top-Up` | `Status Withdraw` dengan badge status & alasan penolakan jika ada.
4. **M11 Layar Chat In-App (Shared Pelanggan & Kurir):** Header nama lawan bicara & `#AK-...`, bubble chat kanan (biru `#1D4ED8`, teks putih) dan kiri (putih berbayang lembut), timestamp, auto-polling tiap 4 detik saat aktif, input pill + tombol kirim `>= 48dp`.
5. **M12 Tab Profil Mitra Kurir:** Header gradien biru (`avatar-courier-default.png`, nama, rating bintang, badge `Terverifikasi Aktif`, plat & motor, zona utama), kartu 3 KPI (`Total Selesai`, `Bulan Ini`, `Deposit`), menu (`Riwayat Order`, `Bantuan Mitra`, `Keluar`).

---

## 7. Standar 4 UI States & Checklist Implementasi (Alif & Iwar)

| State | Web (Blade + Tailwind) | Mobile (Flutter) |
| :--- | :--- | :--- |
| **1. Loading** | Skeleton shimmer (`animate-pulse bg-slate-200/80 rounded-2xl`) pada kalkulator, tracker, & filter tabel | `ShimmerCard` / skeleton placeholders sesuai layout kartu asli |
| **2. Empty** | `empty-orders.png` + judul jelas + 1 tombol CTA utama (`Buat Order` / `Reset Filter`) | `empty-orders.png` + pesan ramah + CTA utama + kartu ringkasan relevan (anti layar kosong!) |
| **3. Error** | Inline field error merah (`#DC2626`) + toast/alert banner terpusat dengan tombol `Coba Lagi` | Catch `ApiException` DAN `Exception` umum -> banner error merah jelas + tombol `Coba Lagi` |
| **4. Success** | Toast konfirmasi hijau `#059669` + update state / redirect mulus tanpa reload kasar | Snackbar sukses + update state real-time + transisi mulus |

### Checklist Pra-Audit Adi & Ikram:
- [ ] Seluruh 14 PNG + 2 SVG + `ic_launcher.png` terpasang di `public/images/antarkota/` dan `mobile-app/assets/images/`.
- [ ] `ic_launcher.png` full-bleed 100% di `android/app/src/main/res/mipmap-*/ic_launcher.png` dengan `android:label="AntarKota"`.
- [ ] Font lokal `.ttf` `PlusJakartaSans` terpasang di `mobile-app/assets/fonts/` (nol fetch `GoogleFonts` saat runtime).
- [ ] Zero `border: 1px solid #E2E8F0` spam di Web maupun Mobile (pakai *Layered Elevation*).
- [ ] Zero `horizontal overflow` di `1440px`, `1024px`, `390px`, dan `844x390`.
- [ ] Zero layar dalam dengan `> 40%` ruang putih kosong.
- [ ] Seluruh tabel Admin & Pelanggan Web berubah menjadi Card List rapi di `390px`.
- [ ] Semua tombol aksi utama Mobile minimal `48–54dp`.
