# Kantor AI — Standar Proyek Produksi Kelas Global (>= 95%)

Seluruh karyawan (Iyan, Winda, Alif, Iwar, Adi, Ikram) WAJIB membaca `.gemini/skills/kantor-ui-craft/SKILL.md`, `.gemini/skills/kantor-security-reliability/SKILL.md`, `docs/PRD.md`, `docs/UI_UX_SPEC.md`, serta seluruh file `docs/client-attachments/*` sebelum bekerja.

## Aturan Mutlak Website, Aplikasi Mobile & Game
1. **Standar Produk Mahal (Bukan Wireframe 50%):** Untuk Web & Mobile App, hindari menumpuk kotak border `1px solid #E2E8F0` polos di semua komponen. Gunakan layered elevation, shadow lembut, hero & foto/artwork penuh warna hasil `image-generator` (6-12+ aset kaya, bukan stiker ikon kotak putih di atas pastel), grid simetris (zero `3+2` bolong atau `1` review sendirian), dan nol layar dalam kosong `> 40%`.
2. **Sesuai 100% Referensi & Brief:** Jika ada gambar di `docs/client-attachments/*`, adopsi visual language-nya secara presisi (shadow, kartu, banner, foto, peta/bottom sheet) — jangan hanya menyalin judul section.
3. **Kelengkapan Fitur, Security & Reliabilitas Produksi:** Terapkan `Service + FormRequest + Policy` (anti-IDOR), `DB::transaction + lockForUpdate()` + idempotency key, zero Mass Assignment/CSV injection/N+1/empty catch, zero silent form failure di Mobile (`on ApiException` + `catch (e)`), & zero error di `storage/logs/laravel.log`.
4. **Audit Nyata Tanpa Kecolongan:** Adi wajib mengaudit Web + Web Admin dalam kondisi LOGIN (`audit_ui_fast.mjs`) + minimal 4-6 screenshot layar dalam Mobile + benchmark langsung (*side-by-side*) ke `docs/client-attachments/*`; Ikram wajib mengaudit kode + keamanan + arsitektur end-to-end hingga nol temuan Critical/High.
