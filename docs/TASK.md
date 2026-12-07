# Spesifikasi & Rencana Arsitektur — Tema WordPress Fresh Consultant

Dokumen ini merangkum spesifikasi teknis, keputusan arsitektur, rincian desain UI dari referensi resmi (`Design1.1.png`, `Design1.2.png`, `Design1.3.png`), aturan adaptasi responsivitas, struktur file modular, dan tahapan pengerjaan untuk tes tahap pertama **Fullstack Website Developer — PT Arena Wisata Mandiri**.

---

## 1. Ringkasan Proyek

- **Tujuan:** Membangun tema WordPress kustom yang berfungsi penuh, modular, responsif, dan akurat sesuai desain referensi untuk brand **Fresh Consultant (PT Fresh Galang Mandiri)**.
- **Lingkungan Lokal:** Laragon (Windows) dengan instalasi WordPress bersih.
- **Prinsip Utama:** Zero-configuration saat aktivasi tema — penguji cukup mengaktifkan tema di instalasi WordPress bersih tanpa perlu mengimpor file `.sql` atau menginstal plugin tambahan.

---

## 2. Keputusan Arsitektur

1. **Tanpa CPT, Taksonomi, atau Tabel Database Kustom (Zero-DB)**
   - Seluruh 30 data program pelatihan (15 Sertifikasi + 15 Non Sertifikasi — judul, slug, kategori, metode, tipe, lokasi, tanggal, deskripsi, modul kurikulum, persyaratan, fasilitas, training method, dan jadwal) disimpan dalam array PHP terstruktur di `inc/data-pelatihan.php`.
   - Konten langsung tampil utuh saat tema diaktifkan tanpa bergantung pada isi database WordPress.
2. **Routing Halaman Standar & Auto-Page Activation**
   - **Beranda / Katalog Pelatihan (`Design1.1.png`):** Ditangani oleh `front-page.php` (dengan fallback `index.php`).
   - **Detail Pelatihan (`Design1.2.png`):** Custom Page Template `page-detail-pelatihan.php` dengan query `?pelatihan=<slug>` dan fallback otomatis ke pelatihan utama (*Pembinaan dan Sertifikasi TKBT Tingkat 2 by KEMNAKER RI*).
   - **Pendaftaran Pelatihan (`Design1.3.png`):** Custom Page Template `page-pendaftaran.php` dengan dukungan pre-fill `?pelatihan=<slug>`.
   - Hook `after_switch_theme` di `functions.php` otomatis membuat 2 halaman standar WordPress (`/detail-pelatihan/` dan `/pendaftaran-pelatihan/`) saat tema diaktifkan.
3. **Penanganan Form via WordPress AJAX (`inc/form-handler.php`) & 0% RegEx**
   - Melayani kedua form sekaligus (`detail-sidebar` dan `registration-wizard`) melalui `admin-ajax.php` (`action=fc_submit_registration`).
   - Verifikasi keamanan menggunakan `check_ajax_referer( 'fc_form_nonce', 'nonce', false )` (status `403` jika invalid), sanitasi lengkap (`wp_unslash`, `sanitize_text_field`, `sanitize_email`, `sanitize_textarea_field`, `absint`), serta validasi client & server **tanpa RegEx (0% RegEx)**.
   - Menghasilkan kode referensi (`FC-YYYYMMDD-XXXX`), menyimpan ringkasan submission terakhir ke transient ringan (`fc_last_registration_submission`), dan mengembalikan respons JSON terstruktur untuk **Toast Notification Soft-Pastel**.

---

## 3. Struktur Direktori Tema

Struktur mengikuti standar resmi **WordPress Classic Theme** dengan pemecahan sub-komponen di `template-parts/` serta pemuatan CSS/JS kondisional per halaman di `functions.php`:

```text
fresh-consultant-wp/
├── style.css                             # Metadata tema WordPress
├── functions.php                         # Setup tema, enqueue CSS/JS kondisional, URL helper & auto-page activation
├── header.php                            # Header global (transparent & solid), Slide-Over Drawer, & Live Search Modal
├── footer.php                            # Footer global PT Fresh Galang Mandiri & #fc-toast-container
├── index.php                             # Fallback template standar WordPress
├── front-page.php                        # Halaman Katalog Program Pelatihan (Design1.1)
├── page-detail-pelatihan.php             # Custom Page Template: Detail Pelatihan (Design1.2)
├── page-pendaftaran.php                  # Custom Page Template: Pendaftaran Multi-Step (Design1.3)
├── inc/
│   ├── data-pelatihan.php                # Data terstruktur 30 program pelatihan (Zero-DB) + helper filter
│   └── form-handler.php                  # AJAX handler server-side (nonce, sanitasi, validasi 0% RegEx, transient)
├── template-parts/
│   ├── card-pelatihan.php                # Komponen kartu pelatihan horizontal reusable
│   ├── catalog/
│   │   ├── hero.php                      # Hero banner katalog
│   │   ├── filter-bar.php                # Search bar, 5 filter dropdown & mobile bottom sheet modal + empty state
│   │   └── section-grid.php              # Seksi grid reusable (Sertifikasi & Non Sertifikasi + pagination)
│   ├── detail/
│   │   ├── hero.php                      # Hero 2 kolom & info strip 3 kolom
│   │   ├── sticky-tabs.php               # Sticky anchor tabs langsung di dalam <main> (Overview – Jadwal)
│   │   ├── main-content.php              # 6 seksi konten utama (termasuk accordion modul & tabel jadwal)
│   │   └── sidebar-form.php              # Sticky sidebar form pendaftaran cepat
│   └── registration/
│       ├── visual-panel.php              # Panel navy kiri & foto pekerja K3
│       ├── step-1-pelatihan.php          # Langkah 1: Informasi Pelatihan + custom searchable combobox
│       ├── step-2-kontak.php             # Langkah 2: Data Kontak & Jadwal (select 12 bulan dinamis)
│       └── step-3-konfirmasi.php         # Langkah 3: Ringkasan, persetujuan & state sukses kompak
├── assets/
│   ├── css/
│   │   ├── tokens.css                    # Design tokens (warna, tipografi, spacing, radius, reduced motion)
│   │   ├── layout.css                    # Header, footer, slide-over drawer, search modal & scrollbar gutter
│   │   ├── components.css                # Shared UI (buttons, badges, soft-pastel toast, reusable training card)
│   │   └── pages/
│   │       ├── catalog.css               # CSS kondisional halaman Katalog
│   │       ├── detail-pelatihan.css      # CSS kondisional halaman Detail Pelatihan
│   │       └── pendaftaran.css           # CSS kondisional halaman Pendaftaran Multi-Step
│   ├── js/
│   │   ├── main.js                       # Admin bar offset, slide-over drawer, search modal (Ctrl+K), toast
│   │   ├── catalog-filter.js             # Filter real-time, sorting, responsive pagination (6/8/15) & scroll-reveal
│   │   ├── detail-page.js                # Accordion, scroll-spy tabs, validasi form sidebar & AJAX
│   │   └── registration-wizard.js        # Multi-step wizard 3 langkah, combobox, validasi & submit AJAX
│   └── images/                           # Logo SVG, badge ALPK3 & ISO SVG, serta foto fotografi K3
├── docs/
│   └── TASK.md                           # Dokumen spesifikasi & arsitektur ini
├── .gitignore
└── README.md
```

---

## 4. Sistem Desain & Komponen Global

### A. Design Tokens (Disarikan dari Referensi UI)
- **Warna Utama (Primary Royal Blue):** `#001E9A` (tombol CTA pill, badge `Online`/`Offline`, nomor pagination aktif, ikon bulat kontak & sosial media). Hover: `#001675`.
- **Warna Aksen Hero Bar:** `#1D4ED8` (garis vertikal di samping headline hero katalog).
- **Latar Footer (Deep Navy):** `#000D27`.
- **Latar Panel Kiri Pendaftaran:** Gradasi seamless `#09214F → #1B499E` dengan *feather mask* pada foto `registration-worker.jpg` agar menyatu tanpa garis batas.
- **Latar Seksi Non Sertifikasi:** `#E7EDF7` (dilengkapi aksen lengkung watermark halus di sudut kanan bawah).
- **Latar Halaman / Surface Lembut:** `#F8FAFC` (latar halaman pendaftaran, card accordion/list, info strip).
- **Latar Badge Info Sertifikat:** `#EEF4FF` dengan teks `#001E9A` (`13px`, `font-weight: 400`).
- **Progress Bar Aktif (Multi-Step):** `#1EC55D` (hijau), track non-aktif `#E5E7EB`.
- **Toast Notification (Soft-Pastel Alert):** Sukses `#EEFBF3` (ikon centang `#34C782`), Error `#FEF1F1` (ikon peringatan `#EF4444`), terpasang di pojok kanan atas tepat di bawah header.
- **Tipografi:** `Plus Jakarta Sans` via Google Fonts dengan fallback system sans-serif.

### B. Header Global (`header.php`)
- **Dua Varian Tampilan:**
  1. **Transparent Overlay (`front-page.php`):** Menempel di atas hero banner gelap dengan logo putih dan bertransisi menjadi solid saat di-scroll.
  2. **Solid Light (`page-detail-pelatihan.php` & `page-pendaftaran.php`):** Latar putih bersih dengan logo `#1E5C93`.
- **Sinkronisasi `#wpadminbar`:** Offset `--fc-admin-bar-offset` dihitung dinamis oleh `main.js` (`getBoundingClientRect().bottom`) agar tidak pernah terjadi celah kosong atau tumpang tindih saat user login WP Admin.
- **Elemen Navigasi:**
  - Kiri: Logo **FRESH Consultant**.
  - Tengah: `Beranda`, `Tentang Kami`, `Pelatihan ⌄` (*Program Sertifikasi*, *Program Non Sertifikasi*, *Pendaftaran Pelatihan*), `Artikel`, `Aktivitas`, `Kontak`.
  - Kanan: Tombol ikon pencarian bulat (membuka **Centered Search Modal `Ctrl+K`** dengan *live preview* maks. 5 program) + tombol CTA pill **`Hubungi Kami`** (disembunyikan di top bar mobile `<= 767px`, tersedia di dalam **Right Slide-Over Side Sheet**).

### C. Footer Global (`footer.php` — Latar `#000D27`)
- **Logo di Baris Atas** agar ketiga kolom di bawahnya (**PT FRESH GALANG MANDIRI**, **Navigasi**, dan **Butuh bantuan?**) sejajar pada garis atas yang sama di desktop.
- **Identitas & Legalitas:** Alamat lengkap Yogyakarta + badge `Terdaftar di` (**ALPK3 INDONESIA**) dan `Tersertifikasi` (**ISO 9001:2015** & **ISO 45001:2018**).
- **Navigasi & Kontak:** Tautan vertikal + Kontak `(0274) 422-1986` & Email `fresh_consultant@yahoo.com`.
- **Bottom Bar:** `Copyright 2026. PT FRESH GALANG MANDIRI` + 5 ikon sosial media bulat biru (`LinkedIn`, `Instagram`, `Facebook`, `YouTube`, `TikTok`).

### D. Komponen Kartu Pelatihan Reusable (`template-parts/card-pelatihan.php`)
- Digunakan pada seksi **Sertifikasi**, **Non Sertifikasi**, dan **Pelatihan yang Mungkin Anda Butuhkan**.
- Horizontal card putih dengan thumbnail + badge pill biru `Online`/`Offline`, judul max 2 baris, `Kategori | Lokasi`, ikon kalender + tanggal, efek hover *micro-lift* + *subtle zoom*, dan *scroll-reveal stagger* (`IntersectionObserver`).

---

## 5. Spesifikasi Rinci 3 Halaman

### Halaman 1: Katalog Program Pelatihan (`front-page.php` — Referensi `Design1.1.png`)
1. **Hero Banner (`template-parts/catalog/hero.php`):** Latar `hero-catalog.jpg` dengan overlay gelap, eyebrow `Program Pelatihan`, dan headline bergaris aksen vertikal biru yang sejajar vertikal dengan logo navbar.
2. **Search & Multi-Filter Bar (`template-parts/catalog/filter-bar.php`):**
   - Desktop/Tablet: Search pill + tombol `Cari Pelatihan` + 5 filter dropdown inline (*Kategori, Metode, Sertifikasi, Lokasi, Urutkan*) + tombol *Reset Filter*.
   - Mobile (`<= 767px`): 1 search pill bersih dengan ikon *sliders* di sisi kanan yang membuka **Bottom Sheet Filter Modal** ber-backdrop blur.
   - Global empty state + tombol reset saat tidak ada hasil.
3. **Seksi `Sertifikasi` & `Non Sertifikasi` (`template-parts/catalog/section-grid.php`):**
   - Masing-masing 15 program dengan pagination bulat mandiri yang responsif di **3 breakpoint** (**6** mobile / **8** tablet / **15** desktop).

### Halaman 2: Detail Pelatihan (`page-detail-pelatihan.php` — Referensi `Design1.2.png`)
1. **Hero Detail & Info Strip (`template-parts/detail/hero.php`):** Judul utama, badge sertifikat proporsional (`13px` regular), CTA `Daftar Pelatihan Sekarang` menuju `fc_get_pendaftaran_url( $slug )`, foto ilustrasi kanan, dan strip 3 kolom (*Tanggal, Metode, Lokasi*).
2. **Sticky Anchor Tabs (`template-parts/detail/sticky-tabs.php`):** Ditempatkan langsung di dalam `<main>` dengan 6 tab (*Overview, Kurikulum, Persyaratan, Fasilitas, Training Method, Jadwal*) + *scroll-spy* aktif.
3. **Konten Utama Kiri (`template-parts/detail/main-content.php`):** 6 seksi lengkap termasuk accordion interaktif *Modul yang Dipelajari* (Kelompok Dasar, Kelompok Inti, Kelompok Penunjang) dan tabel jadwal responsif ber-header navy `#0B1B3B`.
4. **Sticky Form Sidebar (`template-parts/detail/sidebar-form.php`):** 5 field wajib bertanda `*` (*Nama Lengkap, Nama Perusahaan, Email, No Hp, Judul Pelatihan*) + kolom **`Pesan (Opsional)`** tanpa `*`, validasi client & server **0% RegEx** (*on-blur* & submit), terhubung ke `inc/form-handler.php`.
5. **Rekomendasi Bawah:** 3 kartu *"Pelatihan yang Mungkin Anda Butuhkan"* me-reuse `template-parts/card-pelatihan.php`.

### Halaman 3: Pendaftaran Pelatihan Multi-Step (`page-pendaftaran.php` — Referensi `Design1.3.png`)
1. **Container Viewport & Card 2 Kolom:** `.fc-reg-section` memakai `min-height: 100vh` (dikurangi tinggi header) pada tablet & desktop agar card terpusat rapi tanpa footer mengintip. Card tanpa `overflow: hidden` agar dropdown tidak terpotong.
2. **Panel Kiri (`template-parts/registration/visual-panel.php`):** Gradasi navy `#09214F → #1B499E` menyatu seamless dengan `registration-worker.jpg`.
3. **Panel Kanan (3 Langkah + Success State):**
   - **Langkah 1 (`step-1-pelatihan.php`):** **Custom Searchable Combobox** `Judul Pelatihan *` (filter real-time 30 program + navigasi keyboard), `Jumlah Peserta *`, `Nama Perusahaan *`.
   - **Langkah 2 (`step-2-kontak.php`):** `Nama Lengkap *`, `Jabatan / Divisi`, `Email *`, `No HP / WhatsApp *` (`type="tel" inputmode="numeric"`, validasi angka murni `08`/`628` on-blur), `Metode Pelatihan *`, dan dropdown `<select>` `Rencana Jadwal / Bulan` berisi *Fleksibel* + **12 bulan ke depan dalam Bahasa Indonesia**.
   - **Langkah 3 (`step-3-konfirmasi.php`):** Ringkasan otomatis, `Catatan Tambahan (Opsional)`, checkbox persetujuan `*`, submit AJAX ke `inc/form-handler.php`, serta **Success State** kompak (tipografi ringan + tombol medium) yang muat 1 layar penuh tanpa scroll.

---

## 6. Aturan Adaptasi Responsivitas (Desktop, Tablet & Mobile)

Seluruh halaman bebas *horizontal overflow*, bebas *scrollbar layout shift* (`html { scrollbar-gutter: stable; }` + pengukuran `afterWidth - beforeWidth`), menjaga keterbacaan tipografi, dan mematuhi `prefers-reduced-motion: reduce`.

| Komponen / Bagian | Desktop (`>= 1024px`) | Tablet (`768px – 1023px`) | Mobile (`<= 767px`) |
| --- | --- | --- | --- |
| **Header, Drawer & Search** | Menu horizontal penuh + dropdown `Pelatihan` + Search Modal (`Ctrl+K`) + CTA `Hubungi Kami`. | Logo + Search + `Hubungi Kami` + Hamburger (`<= 960px`); **Right Slide-Over Side Sheet** tanpa duplikasi CTA. | Logo + Search Modal + Hamburger; CTA `Hubungi Kami` tampil di dalam **Right Slide-Over Side Sheet** (`inert` saat tutup). |
| **Search & Filter Katalog** | Search pill + tombol `Cari Pelatihan` sejajar; 5 filter dropdown inline di bawahnya. | Input + tombol sejajar; 5 dropdown wrap rapi. | 1 Search pill tunggal dengan ikon *sliders* di kanan yang membuka **Bottom Sheet Filter Modal** ber-backdrop blur. |
| **Grid Kartu & Pagination** | **3 kolom** sejajar; **15** program/halaman. | **2 kolom** sejajar; **8** program/halaman. | **1 kolom** full-width; **6** program/halaman (auto reset saat resize). |
| **Detail Pelatihan** | Hero 2 kolom, Info Strip 3 kolom, konten + sticky sidebar form (`67%/33%`), 3 kartu rekomendasi. | Hero 2 kolom, layout konten stack **1 kolom** (`<= 1024px`, form tidak sticky), 2 kartu rekomendasi/baris. | Stack **1 kolom**, scrollable horizontal sticky tabs, `.fc-table-responsive` untuk jadwal, badge sertifikat `12.5px`. |
| **Pendaftaran Multi-Step** | Card 2 kolom terpusat di viewport `100vh` (footer di bawah lipatan), input 2 kolom. | Stack **1 kolom** (`<= 900px`) dengan banner navy ringkas di atas, viewport `100vh`, input 2 kolom. | Stack **1 kolom**, input 1 kolom penuh, tombol `‹ Kembali` & `Selanjutnya ›` tetap **sejajar horizontal**, Success State muat 1 layar. |
| **Footer Global** | Logo di atas + grid **3 kolom** sejajar + bottom bar 2 sisi. | Logo + 2 kolom (`info`/`badges` atas, `nav` & `contact` bawah). | `info` atas, **badge `Terdaftar di`/`Tersertifikasi` di sebelah kanan `Navigasi`**, `contact` bawah, bottom bar **rata tengah**. |

---

## 7. Nilai Tambah (UX, Interaksi & Aksesibilitas)

- **Animasi Pure CSS + `IntersectionObserver`:** Hero entrance, scroll-reveal stagger, micro-lift kartu, slide-over drawer, search modal, transisi antar-langkah, dan smooth toast enter/exit — seluruhnya patuh `prefers-reduced-motion: reduce`.
- **Validasi 0% RegEx & Soft-Pastel Toast:** Validasi email (`checkValidity` + `is_email()`), nomor HP angka murni `08`/`628` dengan pesan ringkas spesifik (*`"Wajib angka (contoh: 081234567890)"`* / *`"Nomor tidak valid (contoh: 081234567890)"`*), dan **Soft-Pastel Toast** di pojok kanan atas.
- **Aksesibilitas:** Semantic HTML5, `aria-expanded`, `aria-controls`, `aria-modal`, `inert` pada drawer tertutup, `role="combobox"` + navigasi keyboard, serta `aria-live="polite"`.

---

## 8. Tahapan Pengerjaan & Riwayat Branch (Completed)

1. ✅ **Inisialisasi Proyek & Dokumentasi** (`main`) — Setup `.gitignore`, `docs/TASK.md`, dan kerangka `README.md`.
2. ✅ **Fondasi Tema & Data Layer** (`feat/theme-foundation` — PR #1) — Core WP files, 30 data pelatihan di `inc/data-pelatihan.php`, aset logo/badge/foto asli, `tokens.css`, `layout.css`, `components.css`, `main.js`.
3. ✅ **Halaman Katalog & Filter Real-Time** (`feat/training-catalog` — PR #2) — `front-page.php`, `template-parts/catalog/*`, `card-pelatihan.php`, conditional `pages/catalog.css`, `catalog-filter.js`.
4. ✅ **Halaman Detail Pelatihan & Navigasi Modern** (`feat/training-detail` — PR #3) — `page-detail-pelatihan.php`, `template-parts/detail/*`, `pages/detail-pelatihan.css`, `detail-page.js`, Slide-Over Drawer, & Search Modal `Ctrl+K`.
5. ✅ **Halaman Pendaftaran Multi-Step & AJAX Handler** (`feat/registration-wizard` — PR #4) — `page-pendaftaran.php`, `template-parts/registration/*`, `pages/pendaftaran.css`, `registration-wizard.js`, `inc/form-handler.php`.
6. ✅ **Responsive Polish, UX Final & Sinkronisasi Dokumentasi** (`chore/responsive-polish-docs` — PR #5) — Soft-Pastel Toast kanan atas, Mobile Filter Bottom Sheet, pagination 3 breakpoint (6/8/15), validasi No HP on-blur, `Pesan (Opsional)`, gradasi seamless panel daftar, sinkronisasi `docs/TASK.md`, dan finalisasi `README.md`.
