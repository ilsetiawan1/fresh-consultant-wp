# Fresh Consultant — WordPress Theme

Tema WordPress kustom, modular, dan responsif untuk portal program pelatihan **Fresh Consultant (PT Fresh Galang Mandiri)**, dibangun sebagai bagian dari tes teknis **Fullstack Website Developer — PT Arena Wisata Mandiri**.

---

## Fitur Utama

- **Siap Pakai Tanpa Impor Database (Zero-DB Setup):** Seluruh 30 data program pelatihan (15 Sertifikasi + 15 Non Sertifikasi — lengkap dengan kategori, metode, lokasi, modul kurikulum, persyaratan, fasilitas, training method, dan jadwal) tersimpan dalam array PHP terstruktur di `inc/data-pelatihan.php`. Konten langsung tampil utuh saat tema diaktifkan pada instalasi WordPress bersih tanpa CPT, plugin tambahan, maupun impor `.sql`.
- **3 Halaman Utama Sesuai Desain Referensi:**
  1. **Katalog Program Pelatihan** (`front-page.php` — `Design1.1.png`): Header transparan di atas hero banner, pencarian real-time, 5 dropdown filter (*Kategori, Metode, Sertifikasi, Lokasi, Urutkan*), seksi **Sertifikasi** & **Non Sertifikasi**, serta pagination responsif (6 program/halaman di mobile, 8 di tablet, dan 15 di desktop).
  2. **Detail Pelatihan** (`page-detail-pelatihan.php` — `Design1.2.png`): Header solid, hero 2 kolom + info strip 3 kolom, sticky anchor tabs dengan scroll-spy, accordion modul kurikulum interaktif, daftar persyaratan/fasilitas/training method, tabel jadwal responsif, sticky form sidebar, dan 3 kartu rekomendasi terkait.
  3. **Pendaftaran Pelatihan Multi-Step** (`page-pendaftaran.php` — `Design1.3.png`): Card 2 kolom dengan panel visual navy dan form wizard 3 langkah (*Kebutuhan Pelatihan → Data Kontak & Jadwal → Konfirmasi*), progress bar 3 segmen hijau, dropdown rencana jadwal 12 bulan ke depan, ringkasan otomatis, serta state sukses dengan kode referensi.
- **Nilai Tambah UX & Keamanan:**
  - **Right Slide-Over Navigation Drawer** dengan backdrop blur & atribut `inert` untuk aksesibilitas.
  - **Centered Command-Palette Search Modal (`Ctrl+K` / `Cmd+K`)** dengan *live search preview* (maks. 5 hasil instan + badge `Online`/`Offline`).
  - **Animasi Pure CSS & `IntersectionObserver`** (hero entrance, scroll-reveal stagger, micro-lift kartu, transisi antar-langkah) yang patuh terhadap `prefers-reduced-motion: reduce`.
  - **Validasi Client-Side & Server-Side WordPress AJAX** (`inc/form-handler.php` dengan verifikasi `wp_nonce`, sanitasi lengkap, validasi email & nomor HP angka murni `08`/`628` tanpa RegEx, penyimpanan transient ringan, dan **toast notifikasi soft-pastel** di pojok kanan atas).

---

## Cara Instalasi

### Prasyarat
- WordPress **6.0+**
- PHP **8.0+**
- Web server lokal seperti **Laragon**, LocalWP, atau XAMPP (atau server WordPress bersih lainnya).

### Langkah Instalasi

1. **Clone repository** ke dalam direktori tema WordPress (`wp-content/themes/`):
   ```bash
   cd /path/to/wordpress/wp-content/themes
   git clone https://github.com/ilsetiawan1/fresh-consultant-wp.git
   ```
   *(Di Laragon, lokasi default biasanya di `C:\laragon\www\<nama-site>\wp-content\themes\fresh-consultant-wp` atau `E:\laragon\www\<nama-site>\wp-content\themes\fresh-consultant-wp`.)*

2. **Aktifkan Tema:**
   - Masuk ke **WordPress Admin** (`wp-admin`).
   - Buka menu **Appearance → Themes** (*Tampilan → Tema*).
   - Pilih tema **Fresh Consultant**, lalu klik **Activate** (*Aktifkan*).

3. **Pengaturan Halaman (Otomatis & Fallback Manual):**
   - **Halaman Beranda (Katalog Program Pelatihan):** Langsung tampil otomatis melalui `front-page.php` di URL root situs (`/`).
   - **Halaman Detail Pelatihan & Pendaftaran Pelatihan:** Saat tema diaktifkan, hook `after_switch_theme` di `functions.php` secara otomatis membuat 2 halaman standar WordPress:
     - `/detail-pelatihan/` menggunakan template **Detail Pelatihan** (`page-detail-pelatihan.php`)
     - `/pendaftaran-pelatihan/` menggunakan template **Pendaftaran Pelatihan** (`page-pendaftaran.php`)
   - *(Opsional jika permalink belum aktif atau ingin membuat halaman secara manual)*:
     - Pastikan **Settings → Permalinks** (*Pengaturan → Permalink*) diset ke **Post name** (`/%postname%/`), lalu klik **Save Changes**.
     - Jika halaman belum muncul, buka **Pages → Add New**, buat halaman **Detail Pelatihan** (pilih template **Detail Pelatihan**) dan **Pendaftaran Pelatihan** (pilih template **Pendaftaran Pelatihan**), lalu klik **Publish**.

> **Catatan:** Tidak diperlukan impor file `.sql` ataupun instalasi plugin pihak ketiga.

---

## Struktur Direktori Tema

Tema mengikuti standar resmi **WordPress Classic Theme** dengan pemecahan sub-komponen modular di `template-parts/` serta pemuatan CSS/JS kondisional per halaman melalui `functions.php`:

```text
fresh-consultant-wp/
├── style.css                             # Metadata tema WordPress
├── functions.php                         # Setup tema, enqueue CSS/JS kondisional, URL helper & auto-page activation
├── header.php                            # Header global (transparent & solid), Slide-Over Drawer, & Live Search Modal
├── footer.php                            # Footer global PT Fresh Galang Mandiri (responsif desktop/tablet/mobile)
├── index.php                             # Fallback template standar WordPress
├── front-page.php                        # Halaman Katalog Program Pelatihan (Design1.1)
├── page-detail-pelatihan.php             # Custom Page Template: Detail Pelatihan (Design1.2)
├── page-pendaftaran.php                  # Custom Page Template: Pendaftaran Multi-Step (Design1.3)
├── inc/
│   ├── data-pelatihan.php                # Data terstruktur 30 program pelatihan (Zero-DB) + helper filter
│   └── form-handler.php                  # AJAX handler server-side (nonce, sanitasi, validasi, transient)
├── template-parts/
│   ├── card-pelatihan.php                # Komponen kartu pelatihan horizontal reusable
│   ├── catalog/
│   │   ├── hero.php                      # Hero banner katalog
│   │   ├── filter-bar.php                # Search bar, 5 filter dropdown, reset & empty state
│   │   └── section-grid.php              # Seksi grid reusable (Sertifikasi & Non Sertifikasi + pagination)
│   ├── detail/
│   │   ├── hero.php                      # Hero 2 kolom & info strip 3 kolom
│   │   ├── sticky-tabs.php               # Sticky anchor tabs (Overview – Jadwal)
│   │   ├── main-content.php              # 6 seksi konten utama (termasuk accordion modul & tabel jadwal)
│   │   └── sidebar-form.php              # Sticky sidebar form pendaftaran cepat
│   └── registration/
│       ├── visual-panel.php              # Panel navy kiri & foto pekerja K3
│       ├── step-1-pelatihan.php          # Langkah 1: Informasi Pelatihan
│       ├── step-2-kontak.php             # Langkah 2: Data Kontak & Jadwal (select 12 bulan dinamis)
│       └── step-3-konfirmasi.php         # Langkah 3: Ringkasan, persetujuan & state sukses
├── assets/
│   ├── css/
│   │   ├── tokens.css                    # Design tokens (warna, tipografi, spacing, radius, reduced motion)
│   │   ├── layout.css                    # Header, footer, slide-over drawer, search modal & scrollbar gutter
│   │   ├── components.css                # Shared UI (buttons, badges, toast, reusable training card)
│   │   └── pages/
│   │       ├── catalog.css               # CSS kondisional halaman Katalog
│   │       ├── detail-pelatihan.css      # CSS kondisional halaman Detail Pelatihan
│   │       └── pendaftaran.css           # CSS kondisional halaman Pendaftaran Multi-Step
│   ├── js/
│   │   ├── main.js                       # Admin bar offset, slide-over drawer, search modal (Ctrl+K), toast
│   │   ├── catalog-filter.js             # Filter real-time, sorting, responsive pagination & scroll-reveal
│   │   ├── detail-page.js                # Accordion, scroll-spy tabs, validasi form sidebar & AJAX
│   │   └── registration-wizard.js        # Multi-step wizard 3 langkah, validasi, ringkasan & submit AJAX
│   └── images/                           # Logo SVG, badge ALPK3 & ISO SVG, serta foto fotografi K3
├── docs/
│   └── TASK.md                           # Spesifikasi teknis & rencana arsitektur proyek
├── .gitignore
└── README.md
```

---

## Penjelasan Penggunaan AI

| Area | Dibantu AI | Dikerjakan & Disempurnakan Sendiri |
| --- | --- | --- |
| **Arsitektur & Setup** | Draf awal `docs/TASK.md`, `README.md`, dan `.gitignore`. | Keputusan arsitektur **Zero-DB** (tanpa CPT/impor `.sql`), pembagian *feature branch* & PR per fase, serta pemisahan CSS/template modular per halaman. |
| **Template & Data** | Kerangka file tema WordPress dan 30 data pelatihan di `inc/data-pelatihan.php`. | Audit kesesuaian konten dengan desain referensi (`Design1.1`–`1.3`), perbaikan posisi sticky tabs, serta dropdown jadwal 12 bulan dinamis. |
| **UI & Aset Visual** | Draf awal `tokens.css`, grid layout, dan kerangka SVG logo/badge. | Penggantian ilustrasi ke foto K3 asli, penyempurnaan kurva logo & badge ALPK3/ISO, tata ulang footer responsif, gradasi seamless panel daftar, dan toast *soft-pastel*. |
| **Interaksi & AJAX** | Boilerplate filter katalog, accordion, wizard 3 langkah, dan `inc/form-handler.php`. | Aturan **0% RegEx** (termasuk validasi *on-blur* nomor HP `08`/`628`), *Slide-Over Drawer*, *Search Modal (`Ctrl+K`)*, *Bottom Sheet* filter mobile, pagination 3 breakpoint (6/8/15), dan uji responsif di Laragon. |

---

## Verifikasi Pengujian

- **PHP Syntax Lint (`php -l`):** Seluruh 21 file PHP lulus tanpa error (PHP 8.3).
- **JavaScript Syntax Check (`node --check`):** Seluruh 4 file JS (`main.js`, `catalog-filter.js`, `detail-page.js`, `registration-wizard.js`) lulus tanpa error.
- **PHP CLI Smoke Tests:** Pengujian data layer (`inc/data-pelatihan.php`) dan validasi server-side (`inc/form-handler.php` — skenario valid, field kosong, email salah, dan nomor HP invalid).
- **CSS & Zero-RegEx Audit:** 0 selector duplikat antar-stylesheet modular dan 0 penggunaan RegEx di seluruh kode PHP/JS.
- **Responsive Testing:** Diuji pada instalasi WordPress bersih di Laragon untuk viewport **Desktop, Tablet, dan Mobile** tanpa *horizontal overflow* maupun *layout shift*.

---

## Lisensi & Catatan

Dibuat khusus untuk keperluan tes teknis Fullstack Website Developer **PT Arena Wisata Mandiri**.
