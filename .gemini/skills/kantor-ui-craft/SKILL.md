---
name: kantor-ui-craft
description: Standar Principal UI/UX Design & Creative Direction 100% kelas studio & startup global (Apple, Linear, Stripe, Nintendo, Supercell) untuk Web, Apps, Web Game, & Mobile Game pada Lantai 1.
---

# Kantor UI/UX Craft — Standar Desain Flagship 100% (`Lantai 1`)

Tujuan skill ini memastikan setiap produk (**Website, SaaS, Web App, Mobile App, Web Game, & Mobile Game**) dirancang dengan **kreativitas penuh tanpa batasan kaku**, sekaligus tetap kokoh di tata letak, hierarki visual, tipografi, interaksi nyata, responsivitas multi-layar, dan bebas bug runtime.

## 0. Wajib Bedah & Ikuti 100% Brief + Lampiran Referensi Klien (`docs/client-attachments/`)
- **Iyan, Winda, Alif, Iwar, dan Adi WAJIB memanggil `read_file` langsung pada seluruh lampiran klien** sebelum merancang, coding, atau mengaudit.
- **Jangan cuma menyalin judul section dari referensi!** Tangkap dan terapkan **visual language aslinya**: kedalaman bayangan kartu, foto/banner full-bleed, kontras permukaan, header lengkung/floating, avatar/gambar produk nyata, komposisi layar, dan flow klien **100%** — dilarang menurunkan referensi kelas produk mahal menjadi kotak-garis wireframe 50%!

---

## 1. Filosofi Desain Kelas Produk Mahal Global vs "Wireframe 2024" (Anti Kotak Garis!)
Setiap produk (**Website, SaaS, Web App, Mobile App, maupun Game**) wajib terasa setara produk bernilai miliaran (**Gojek, Grab, Lalamove, Uber, Airbnb, Stripe, Linear, Supercell**):
1. **Basmi "Penyakit Kotak Garis Abu-Abu" (*Anti-Wireframe Border Disease*):** DILARANG membungkus setiap blok dengan `border: 1px solid #E2E8F0` tipis berulang di atas latar polos! Untuk Web & Mobile Apps modern, gunakan **Layered Elevation** (kanvas netral lembut `#F4F6FA`/`#F8FAFC` atau dark surface `#0B1120`, kartu putih **tanpa garis border kasar** memakai `shadow` bertingkat lembut, radius konsisten, pemisahan visual lewat warna permukaan/padding lega, & aksen tegas hanya pada CTA).
2. **Aset Visual Kaya & Nyata (Bukan 5 Ikon Kecil Doang!):** Di Web maupun Mobile App komersial, Winda WAJIB men-generate lewat `image-generator` aset hero penuh, foto/ilustrasi produk/kuliner/merchant/kategori yang menyatu mulus (tanpa stiker latar kotak putih di kartu warna!), avatar kurir/pelanggan berkarakter, serta ilustrasi empty-state khas brand.
3. **Dilarang Menumpuk Pola Kaku atau Layar Setengah Kosong:** Setiap layar punya fokus visual, ritme, & proporsi seimbang (grid kartu Web harus simetris — DILARANG `3+2` timpang menyisakan lubang atau `1` kartu review memanjang `1200px` sendirian!; layar dalam Mobile/Admin DILARANG kosong putih `> 40%`).
4. **Dilarang Hanya Rapi di Beranda & Anti Blokir Safari:** Halaman Dalam, Auth, Order Wizard, Live Tracking, Order Aktif, Dompet, Profil, Modal, Web Admin (`/admin/*`), Empty/Error State wajib sama matangnya; animasi halus (`200ms ease`) & **DILARANG `await audio.playBgm(...)` sebelum loading selesai (`_loading = false`)**.

---

## 2. Mode Website, Portal Publik, SaaS & Web Admin (`/admin/*`)
Rancang agar tampil sekelas situs & dashboard startup global (**Stripe, Linear, Lalamove, Airbnb** — BEBAS dari template Tailwind/Bootstrap 2024):
- **Hero & Komposisi Landing Kelas Atas:** Hero berdimensi (kombinasi tipografi kontras tajam `tabular-nums`, *floating preview card*/status tracker, artwork/foto beresolusi tinggi yang terintegrasi ke latar, & *Quick Track / CTA* mencolok). Section kartu layanan disusun **simetris penuh** (mis. 5 kolom seragam di `1440px` atau Bento `2` besar + `3` seragam yang rata kiri-kanan!), bagian testimoni/ulasan WAJIB **multi-kartu seimbang** (minimal 3 kartu grid, bukan 1 baris memanjang sendirian), & kalkulator/CTA punya pemisahan panel kiri-kanan modern berbayang lembut.
- **Web Admin & Halaman Pelanggan yang Kaya & Ergonomis:** Sidebar/header elegan dengan badge antrean real-time, kartu KPI berikon warna lembut & tren angka, grafik SVG bersih tanpa tabrakan label, filter chip + `<x-select>` custom chevron + `<label for="...">` eksplisit, serta tabel adaptif menjadi card list terstruktur di `390px`.
- **Zero Error & Responsive Utuh:** `zero horizontal overflow` di `1440px`, `1024px`, `390px`, webfont lokal/modern konsisten di seluruh halaman.

---

## 3. Mode Game (Web Game & Mobile Game `Flutter`/`Expo`/Canvas)
Rancang agar tampil **100% layaknya game studio berkelas di Play Store / Steam / Nintendo / Supercell**, bebas berkreasi membangun dunia, UI tematik, dan efek atmosfer sesuai tema game:
- **Title Screen:** Visual penuh panggung game + emblem/logo berkarakter + animasi hidup + CTA jelas tanpa menutup pemandangan dengan kotak form putih kantor.
- **Peta Dunia / Seleksi Stage (`World Map`):** Tampilkan eksplorasi peta/jalur berkarakter (bukan daftar `ListView` + `SearchBar` + `FilterChip` ala aplikasi admin!).
- **Toko / Koleksi / Peringkat / Pengaturan:** Setiap layar memiliki pengalaman visual khas game (showcase, galeri artwork, podium/ranking tematik, kartu terkunci pakai grayscale + opacity — jangan pakai `BlendMode.srcATop` yang menimpa gambar jadi kotak abu-abu polos!).
- **Gameplay HUD & Visual In-Game:** HUD ringkas & responsif agar arena bermain tetap lega. Karakter, musuh, bos, properti dunia, dan latar belakang menggunakan artwork/sprite PNG transparan & berkualitas hasil `image-generator` **sebanyak yang benar-benar dibutuhkan dunia game tersebut** (dilarang mengganti karakter/musuh dengan kotak `drawRect` polos).
- **Audio & Fisika Nyata:** Generate & sambungkan SFX/BGM nyata via `python3 /opt/homebrew/var/www/kantor-ai/storage/kantor-ai/tools/generate_game_audio.py --out assets/audio` (`AudioService`), terapkan non-blocking BGM di Web/Safari, serta aktifkan fisika/gravitasi/kolisi pada **seluruh musuh & bos**.

---

## 4. Standar Visual Flagship & Teknikal Mobile Commercial (`Flutter` / `Expo` — Kelas Native Gojek / Grab / Lalamove!)
- **Tampilan Native Mahal, Anti Wireframe Kotak Garis:** Gunakan kanvas halus (`#F4F6FA`), header warna gradien berkarakter dengan lengkung atau *floating search/address pill*, dan **kartu putih berbayang lembut (`BoxShadow` blur halus, HINDARI garis `Border.all` tipis `#E2E8F0` berulang di semua kartu!)**. Icon kategori/layanan harus tajam menyatu dengan ubin lembut/ilustrasi kaya — JANGAN menempel stiker PNG latar putih kotak di dalam pastel atau membuat grid `3+2` terasa seperti form wireframe!
- **Kelengkapan Beranda & Layar Dalam (ZERO > 40% Ruang Putih Kosong!):**
  - **Beranda Pelanggan:** Header sapaan + avatar berkarakter + dropdown lokasi cepat, bilah cari/lacak cepat, baris kategori ikon seragam elegan, section visual kaya (mis. *Rekomendasi Populer / Tarif Cepat / Merchant Unggulan* dengan gambar/foto nyata), banner promo berdimensi, & ringkasan order berjalan interaktif.
  - **Layar Pelacakan / Peta Live:** Jangan hanya menggambar kotak grid polos dengan 1 garis lurus — sajikan komponen peta rute kaya bertingkat (jalan utama, taman/area visual, pin jemput/antar berlabel, ikon kurir aktif, badge jarak & ETA *Arriving in X min*, serta **floating curved sheet** berisi stepper 4-tahap, kartu kurir berfoto + tombol telepon/chat, dan kartu PIN 4-digit mencolok).
  - **Layar Order Aktif / Detail / Bursa / Dompet / Profil:** Dilarang menyisakan layar `70–75%` putih kosong (seperti halaman `Order Saya` cuma berisi 1 card kecil di atas)! Isi ruang bawah secara bermakna (mis. ringkasan performa/komisi hari ini, checklist langkah aktif kurir, quick-action upload bukti/chat/PIN, atau riwayat/pintasan relevan) dan lengkapi tab `Profil`/`Akun` dengan header gradien + summary KPI + daftar menu terkelompok berikon vektor.
- **Browser Desktop vs HP (`390px`), Anti Tombol Pecah & Safe Scroll Padding:** Saat dibuka di browser desktop (`width >= 680px`), bungkus app shell dalam bingkai ponsel responsif terpusat (`maxWidth: 430–480px`) dengan latar gradasi halus. Pada tombol baris berdampingan seperti `Kembali` + `Lanjutkan`, **DILARANG** memakai `Expanded(flex: 1)` sempit yang membuat kata `"Kembali"` pecah menjadi `"Kembal\ni"` — berikan proporsi cukup (`flex: 2` vs `flex: 3` atau minimum width) + `maxLines: 1, softWrap: false` / `FittedBox(fit: BoxFit.scaleDown)`. Nomor resi di kartu beranda dilarang kepotong `#AK-202...` (letakkan badge status terpisah atau beri baris sendiri), semua `assets/images/service-*.png` & maskot **WAJIB PNG RGBA transparan tanpa kotak putih/biru**, dan halaman scroll yang memakai `BottomNavigationBar` wajib punya `padding.bottom >= 28` agar kartu terbawah tidak terpotong tepi nav bar.
- **Interaksi & Form Anti Macet:** Setiap form submit (`Daftar`, `Masuk`, `Buat Order`, `Ambil Order`, `Top-Up`) wajib menampilkan loading spinner & menangkap **SEMUA error** (`on ApiException` DAN `catch (e)` umum) menjadi banner error terlihat.
- **Standar Teknikal Wajib:** Font `.ttf` lokal di `assets/fonts/` (tanpa fetch `GoogleFonts`), `SafeArea`, `OrientationBuilder`/`LayoutBuilder`, 4 UI states (*Loading Shimmer*, *Empty berilustrasi + CTA*, *Error + Retry*, *Success*), tombol aksi `48–54dp`, file modular `< 450` baris/file, `android:label` + `ic_launcher.png` penuh 100% kanvas + `INTERNET`/`usesCleartextTraffic="true"`, serta build `flutter build web --release --no-web-resources-cdn`.

---

## 5. Standar Audit Menyeluruh Adi (Web + Admin Login + Mobile + Benchmark Referensi!)
Sebelum memberi verdict, **Adi** wajib membandingkan hasil akhir **SECARA LANGSUNG (*side-by-side*!) dengan `docs/client-attachments/*` serta standar aplikasi & web komersial sungguhan (`Gojek/Grab/Stripe/Supercell`)**, BUKAN sekadar mencocokkan terhadap `docs/UI_UX_SPEC.md`:
- **Web & Web Admin (WAJIB DALAM KONDISI LOGIN!):** Jalankan `node /opt/homebrew/var/www/kantor-ai/storage/kantor-ai/tools/audit_ui_fast.mjs --workspace .` (`summary.json`). Pastikan rute `/admin/*` & portal pelanggan TIDAK ter-redirect `/login`!
- **Mobile Static + Live Simulator (`>= 4` layar dalam setelah login!):**
  1. Jalankan `node /opt/homebrew/var/www/kantor-ai/storage/kantor-ai/tools/audit_mobile_fast.mjs --workspace .` (`mobile-summary.json`)
  2. Jalankan `node /opt/homebrew/var/www/kantor-ai/storage/kantor-ai/tools/audit_ui_fast.mjs --workspace . --target mobile` (`mobile-live-summary.json`)
  3. Aktifkan Semantics Flutter (`document.querySelector('flt-semantics-placeholder')?.click()`), **uji klik E2E Register/Login/Order langsung ke server API asli (`200/201`)**, wajib **melangkahi seluruh Multi-Step Form / Wizard hingga akhir (`Step 1 -> isi -> Step 2 -> Step 3`, bukan cuma Step 1!)** serta **state sukses `/track/{resi}` & modal bukti Admin (dilarang `target="_blank"`)**, lalu login ke **SEMUA peran & tab utama Mobile + seluruh submenu `/admin/*`**, potret ke `docs/audit-ui/`, dan panggil `read_file` pada **SEMUA PNG Web, Admin, Mobile, DAN gambar referensi `docs/client-attachments/*`**.
- **HARD FAIL (`VERDICT: FAIL`) — DILARANG KERAS MELULUSKAN JIKA:**
  - Masih ada detail mikro cacat: tombol pecah baris (`"Kembal\ni"`), teks/resi terpotong (`#AK-202...`), stiker ikon PNG kotak putih di atas tile pastel, maskot kotak berbingkai, sidebar Admin tanpa ikon SVG, `target="_blank"` foto bukti Admin, atau `smallTapTargets > 0` di `summary.json`.
  - Tampilan Web, Admin, maupun Mobile App masih terasa **"kotak garis wireframe `50%`"**, datar tanpa visual kaya/foto/ilustrasi bermutu, atau tertinggal jauh dari komposisi & kualitas `docs/client-attachments/*` / aplikasi komersial di luar sana (**jangan tertipu `auto_visual_score: 100`** — periksa selalu kualitas visual nyata di PNG!).
  - Ada layar dengan `> 40%` ruang putih kosong melompong (seperti `Order Aktif` cuma 1 card, `Profil` hanya 2 baris `ListTile`, atau landing page cuma 1 kartu review memanjang), ada rute `/admin/*` yang ter-redirect `/login`, `mobile-app-*.png` kurang dari 3 layar dalam, atau E2E Register/Login gagal!
- **Ambang Kelulusan:** Seluruh aspek visual, UX flow, kelengkapan fitur PRD+Brief, kebersihan kode, zero error runtime/`laravel.log` wajib mencapai **>= 95% (`10.0 / 10`, layaknya produk komersial siap rilis)**! Jika masih terasa `<= 8.5 / 10`, **WAJIB `VERDICT: FAIL`**, tulis temuan detail ke `docs/audit_findings.json` (`owner: Winda/Alif/Iwar`), dan ulangi perbaikan seperti siklus Game Nusantara 2D hingga benar-benar sempurna!
