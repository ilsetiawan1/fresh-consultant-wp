# Spesifikasi & Rencana Arsitektur — Tema WordPress Fresh Consultant

Dokumen ini merangkum spesifikasi teknis, keputusan arsitektur, rincian desain UI dari referensi (`Design1.0.jpg`, `Design1.2.png`, `Design1.3.png`), aturan adaptasi responsivitas, struktur file, dan rencana pengerjaan untuk tes tahap pertama **Fullstack Website Developer — PT Arena Wisata Mandiri**.

---

## 1. Ringkasan Proyek

- **Tujuan:** Membangun tema WordPress kustom yang berfungsi penuh, responsif, dan akurat sesuai desain referensi untuk brand **Fresh Consultant (PT Fresh Galang Mandiri)**.
- **Lingkungan Lokal:** Laragon (Windows) dengan instalasi WordPress bersih.
- **Prinsip Utama:** Zero-configuration saat aktivasi tema — penguji cukup mengaktifkan tema di instalasi WordPress bersih tanpa perlu mengimpor file `.sql` atau menginstal plugin tambahan.

---

## 2. Keputusan Arsitektur

1. **Tanpa CPT, Taksonomi, atau Tabel Database Kustom**
   - Seluruh data pelatihan (judul, slug, kategori, metode, tipe sertifikasi/non-sertifikasi, lokasi, tanggal, deskripsi, modul kurikulum, persyaratan, fasilitas, training method, dan jadwal) disimpan dalam array PHP terstruktur di `inc/data-pelatihan.php`.
   - Dengan pendekatan ini, konten langsung tampil utuh saat tema diaktifkan tanpa bergantung pada isi database WordPress.
2. **Routing Halaman yang Sederhana & Andal**
   - **Beranda / Katalog Pelatihan:** Ditangani oleh `front-page.php` (dengan fallback `index.php`).
   - **Detail Pelatihan:** Menggunakan Custom Page Template `page-detail-pelatihan.php`. Mendukung query parameter `?pelatihan=<slug>` agar setiap kartu di katalog bisa membuka detail pelatihan masing-masing, dengan fallback otomatis ke pelatihan utama (*Pembinaan dan Sertifikasi TKBT Tingkat 2 by KEMNAKER RI*) jika dibuka langsung tanpa parameter.
   - **Pendaftaran Pelatihan:** Menggunakan Custom Page Template `page-pendaftaran.php`. Mendukung pre-fill judul pelatihan melalui query parameter `?pelatihan=<slug>`.
3. **Penanganan Form via WordPress AJAX (`admin-ajax.php`)**
   - Validasi dilakukan di sisi client (JavaScript) dan sisi server (PHP) lengkap dengan verifikasi `wp_nonce`.
   - Mengembalikan respons JSON terstruktur untuk menampilkan toast notifikasi sukses atau gagal tanpa perlu tabel database kustom (opsional mengirim email via `wp_mail()` dan tetap mengembalikan respons sukses yang rapi di lingkungan lokal).

---

## 3. Struktur Direktori Tema

```text
fresh-consultant-wp/
├── style.css                       # Header metadata tema WordPress & entry style
├── functions.php                   # Setup tema, enqueue CSS/JS, helper & AJAX handler
├── header.php                      # Header global (mendukung varian transparan & solid)
├── footer.php                      # Footer global PT Fresh Galang Mandiri
├── index.php                       # Fallback template standar WordPress
├── front-page.php                  # Halaman Katalog Program Pelatihan (Design1.2)
├── page-detail-pelatihan.php       # Custom Page Template: Detail Pelatihan (Design1.0)
├── page-pendaftaran.php            # Custom Page Template: Pendaftaran Multi-Step (Design1.3)
├── inc/
│   ├── data-pelatihan.php          # Sumber data array PHP seluruh pelatihan
│   └── form-handler.php            # Validasi server-side & AJAX endpoint form pendaftaran
├── template-parts/
│   ├── card-pelatihan.php          # Komponen kartu pelatihan horizontal reusable
│   └── toast-notification.php      # Markup kontainer toast notifikasi global
├── assets/
│   ├── css/
│   │   ├── tokens.css              # Design tokens (warna, tipografi, spacing, radius)
│   │   ├── layout.css              # Grid, header, footer, aturan responsivitas
│   │   └── components.css          # Kartu, form, accordion, tabs, toast, animasi
│   ├── js/
│   │   ├── main.js                 # Navbar mobile, dropdown, smooth scroll, toast utility
│   │   ├── catalog-filter.js       # Pencarian real-time, filter dropdown, sorting & pagination
│   │   ├── detail-page.js          # Accordion modul, scroll-spy tabs, validasi form sidebar
│   │   └── registration-wizard.js  # Multi-step form (3 langkah), validasi & submit AJAX
│   └── images/                     # Aset visual (ilustrasi K3, logo SVG, badge ALPK3 & ISO)
├── docs/
│   └── TASK.md                     # Dokumen spesifikasi & arsitektur ini
├── .gitignore
└── README.md
```

---

## 4. Sistem Desain & Komponen Global

### A. Design Tokens (Disarikan dari Referensi UI)
- **Warna Utama (Primary Royal Blue):** `#001E9A` (tombol CTA pill, badge `Online`/`Offline`, nomor pagination aktif, ikon bulat kontak & sosial media). Hover: `#001675`.
- **Warna Aksen Hero Bar:** `#1D4ED8` (garis vertikal di samping headline hero katalog).
- **Latar Footer (Deep Navy):** `#000D27`.
- **Latar Panel Kiri Pendaftaran (Navy):** `#071D45`.
- **Latar Seksi Non Sertifikasi:** `#E7EDF7` (dilengkapi aksen lengkung watermark halus di sudut kanan bawah).
- **Latar Halaman / Surface Lembut:** `#F8FAFC` (latar halaman pendaftaran, card accordion/list, info strip).
- **Latar Badge Info Sertifikat:** `#EEF4FF` dengan teks `#001E9A`.
- **Progress Bar Aktif (Multi-Step):** `#1EC55D` (hijau), track non-aktif `#E5E7EB`.
- **Teks & Border:** Teks utama `#111827`, teks sekunder/muted `#64748B`, border halus `#E5E7EB`.
- **Tipografi:** Sans-serif modern bersih (`Plus Jakarta Sans` / `Inter` via Google Fonts dengan fallback system sans-serif).
- **Radius:** Pill penuh (`9999px`) untuk tombol CTA, input pencarian, dropdown filter, badge metode, dan tombol pagination; `12px–16px` untuk card dan gambar.

### B. Header Global (`header.php`)
- **Dua Varian Tampilan:**
  1. **Transparent Overlay (`front-page.php`):** Menempel di atas hero banner gelap, menggunakan logo putih, teks navigasi putih, tombol search bulat ber-border putih transparan, dan tombol CTA pill biru `Hubungi Kami`. Bertransisi menjadi latar solid saat halaman di-scroll.
  2. **Solid Light (`page-detail-pelatihan.php` & `page-pendaftaran.php`):** Latar putih bersih dengan border bawah halus, logo versi gelap/biru, teks navigasi gelap, tombol search bulat ber-border abu-abu, dan tombol CTA pill biru `Hubungi Kami`.
- **Elemen Navigasi:**
  - Kiri: Logo **FRESH Consultant**.
  - Tengah: `Beranda`, `Tentang Kami`, `Pelatihan ⌄` (dropdown interaktif berisi tautan ke Katalog Sertifikasi, Non Sertifikasi, Detail Pelatihan, dan Pendaftaran Pelatihan), `Artikel`, `Aktivitas`, `Kontak`.
  - Kanan: Tombol ikon pencarian bulat (`🔍`, membuka bar/modal pencarian cepat) + tombol CTA pill **`Hubungi Kami`**.

### C. Footer Global (`footer.php` — Latar `#000D27`)
- **Bagian Atas (3 Kolom di Desktop):**
  1. **Kolom Kiri — Identitas & Legalitas:**
     - Logo **FRESH Consultant** (putih).
     - Nama entitas: **PT FRESH GALANG MANDIRI** (bold, uppercase).
     - Divider horizontal tipis.
     - Alamat: `No. 41/B1, Perum Nitikan Jaya Residence Jl. Nitikan Baru, Sorosutan, Kec. Umbulharjo, Kota Yogyakarta, Daerah Istimewa Yogyakarta 55162`.
     - Divider horizontal tipis.
     - 2 grup badge sejajar:
       - Label `Terdaftar di` → Badge pill putih **ALPK3 INDONESIA**.
       - Label `Tersertifikasi` → 2 badge bulat putih **ISO 9001** & **ISO 45001**.
  2. **Kolom Tengah — Navigasi:**
     - Heading `Navigasi` (abu kebiruan), diikuti tautan vertikal: `Beranda`, `Tentang Kami`, `Kontak`, `Artikel`, `Aktivitas`.
  3. **Kolom Kanan — Kontak (`Butuh bantuan?`):**
     - Heading `Butuh bantuan?`.
     - Item 1: Ikon telepon dalam lingkaran biru + **Kontak** `(0274) 422-1986`.
     - Item 2: Ikon amplop dalam lingkaran biru + **Email** `fresh_consultant@yahoo.com`.
- **Bottom Bar:**
  - Divider horizontal penuh.
  - Kiri: `Copyright 2026. PT FRESH GALANG MANDIRI`.
  - Kanan: 5 tombol ikon sosial media bulat biru (`LinkedIn`, `Instagram`, `Facebook`, `YouTube`, `TikTok`).

### D. Komponen Kartu Pelatihan Reusable (`template-parts/card-pelatihan.php`)
- Digunakan pada seksi **Sertifikasi**, **Non Sertifikasi**, dan **Pelatihan yang Mungkin Anda Butuhkan**.
- **Struktur Horizontal Card** (latar putih, `border-radius: 12px`, shadow halus, efek hover lift):
  - **Sisi Kiri:** Thumbnail foto pelatihan rounded (`aspect-ratio` mendekati persegi) dengan **badge pill biru di sudut kiri atas** menampilkan metode (`Online` atau `Offline`).
  - **Sisi Kanan:**
    - Judul pelatihan (bold, maksimal 2 baris dengan `line-clamp: 2`).
    - Baris meta 1: `Kategori | Lokasi` (contoh: `K3 & Safety | Yogyakarta`).
    - Baris meta 2: Ikon kalender kecil + tanggal pelaksanaan (contoh: `12 September 2026`).
- Seluruh area kartu merupakan tautan menuju `page-detail-pelatihan.php` dengan parameter `?pelatihan=<slug>`.

---

## 5. Spesifikasi Rinci 3 Halaman

### Halaman 1: Katalog Program Pelatihan (`front-page.php` — Referensi `Design1.2.png`)

1. **Hero Banner (Full-Width):**
   - Foto latar profesional K3/pelatihan dengan overlay gradien navy gelap agar keterbacaan teks tetap tinggi.
   - Teks rata kiri di dalam container:
     - Label kecil (eyebrow): `Program Pelatihan`
     - Headline (`h1`) dengan aksen garis vertikal biru di sisi kiri: `Kembangkan Kompetensi, Siapkan Diri untuk Tantangan Profesional`
2. **Search & Multi-Filter Bar:**
   - **Baris 1 (Pencarian):** Input teks lebar penuh berbentuk pill dengan ikon `🔍` di kiri & placeholder `Cari pelatihan atau kompetensi...`, disandingkan dengan tombol pill biru **`Cari Pelatihan`** di kanan.
   - **Baris 2 (Filter Dropdown Pill):** 5 dropdown ber-border halus dengan ikon panah bawah (`⌄`):
     - `Kategori` (Semua Kategori, K3 & Safety, Konstruksi, Lingkungan, Manajemen Mutu, Kelistrikan)
     - `Metode` (Semua Metode, Online, Tatap Muka / Offline)
     - `Sertifikasi` (Semua, Sertifikasi, Non Sertifikasi)
     - `Lokasi` (Semua Lokasi, Yogyakarta, Jakarta, Surabaya, Bandung)
     - `Urutkan` (Terbaru, Tanggal Terdekat, Nama A–Z, Nama Z–A)
   - Interaksi real-time via `assets/js/catalog-filter.js` (memfilter langsung saat mengetik/mengubah dropdown maupun saat klik tombol *Cari Pelatihan*), dilengkapi indikator jumlah hasil dan tombol *Reset Filter* saat hasil kosong.
3. **Seksi `Sertifikasi` (Latar Putih):**
   - Heading `Sertifikasi`.
   - Grid kartu horizontal 3 kolom (desktop) menggunakan `template-parts/card-pelatihan.php`.
   - **Pagination Bulat di Tengah Bawah:** Tombol panah kiri biru (`‹`), nomor halaman bulat (`1`, `2`, `3`, ... dengan state aktif biru solid `#001E9A`), dan tombol panah kanan biru (`›`).
4. **Seksi `Non Sertifikasi` (Latar `#E7EDF7`):**
   - Heading `Non Sertifikasi` dengan ornamen garis lengkung halus di pojok kanan bawah seksi.
   - Grid kartu horizontal 3 kolom + pagination bulat mandiri.
   - Jika filter `Sertifikasi` memilih hanya salah satu tipe, seksi yang tidak relevan disembunyikan otomatis secara halus.

---

### Halaman 2: Detail Pelatihan (`page-detail-pelatihan.php` — Referensi `Design1.0.jpg`)

1. **Hero Detail (2 Kolom, Latar Putih):**
   - **Kolom Kiri:**
     - Judul utama (`h1`): contoh default `Pembinaan dan Sertifikasi Tenaga Kerja Bangunan Tinggi (TKBT) Tingkat 2 by KEMNAKER RI`.
     - Strip badge info (`#EEF4FF`, rounded): ikon sertifikat/perisai + teks `Termasuk Sertifikat Kompetensi KEMNAKER RI (Lulus Ujian Evaluasi)`.
     - Tombol CTA pill biru: **`Daftar Pelatihan Sekarang`** (menuju halaman `page-pendaftaran.php?pelatihan=<slug>` atau smooth scroll ke form).
   - **Kolom Kanan:** Gambar ilustrasi pelatihan rounded (`border-radius: 16px`).
2. **Info Ringkas Strip (3 Kolom, Latar `#F5F7FA`):**
   - 3 item sejajar dengan ikon outline di atas teks:
     - **Tanggal:** `2 - 4 September 2026`
     - **Metode:** `Tatap Muka (Offline)`
     - **Lokasi:** `Yogyakarta`
3. **Sub-Navigasi Tab Sticky:**
   - Bar putih dengan border bawah tipis, menempel di bawah header saat di-scroll.
   - 6 tab anchor: `Overview`, `Kurikulum`, `Persyaratan`, `Fasilitas`, `Training Method`, `Jadwal`.
   - Tab aktif ditandai warna teks `#001E9A` dan underline `2px solid #001E9A` yang otomatis berpindah mengikuti posisi scroll (scroll-spy).
4. **Konten Utama 2 Kolom (Rasio Desktop ~67% Kiri / ~33% Kanan):**
   - **Kolom Kiri:**
     - **`Tentang Pelatihan` (`#overview`):** Paragraf deskripsi mendalam mengenai urgensi keselamatan kerja di ketinggian, tujuan pelatihan, dan manfaatnya bagi tenaga kerja serta perusahaan.
     - **`Modul yang Dipelajari` (`#kurikulum`):** 3 grup **accordion interaktif** (latar `#F8FAFC`, header bisa diklik dengan animasi rotasi chevron `^`/`v`, `aria-expanded` & `aria-controls`):
       1. **Kelompok Dasar** — *Peraturan Perundang-Undangan K3 dalam Pekerjaan Pada Ketinggian (2 JP)*.
       2. **Kelompok Inti** *(penyesuaian semantik dari duplikasi label di mockup)* — 6 modul dengan durasi JP (Karakteristik Lantai Kerja 2 JP, Alat Pencegah & Penahan Jatuh 3 JP, Prinsip Faktor Jatuh 2 JP, Bergerak Horizontal/Vertikal 4 JP, Teknik Bekerja Aman Struktur/Miring 7 JP, Sistem Katrol 4 JP).
       3. **Kelompok Penunjang** — *Teori dan Praktek Upaya Penyelamatan dalam Keadaan Darurat (3 JP)*.
     - **`Persyaratan Peserta` (`#persyaratan`):** Box `#F8FAFC` berisi daftar berikon centang & divider:
       - Berpendidikan sekurang-kurangnya berpendidikan SD
       - Berbadan sehat
       - Berkelakuan baik
       - Bekerja penuh di instansi yang bersangkutan
     - **`Fasilitas` (`#fasilitas`):** Box `#F8FAFC` berisi daftar berikon centang & divider:
       - Training Kit, Handout, Sertifikat, 1x Makan Siang & 2x Coffee Break, Souvenir.
     - **`Training Method` (`#training-method`):** Box `#F8FAFC` berisi daftar berikon centang & divider:
       - Pre Test, Presentation, Discussion, Case Study, Final Test, Evaluation.
     - **`Jadwal Pelatihan Tersedia` (`#jadwal`):** Tabel responsif dengan header navy gelap (`#0B1B3B`, teks putih, sudut atas membulat) dan 3 kolom: **Tanggal** | **Tempat** | **Kota** (contoh: `12 - 18 Agustus 2026` | `-` | `Yogyakarta`).
   - **Kolom Kanan (Sticky Form Sidebar):**
     - Card putih ber-border tipis & shadow halus (`position: sticky`).
     - 6 field wajib bertanda `*` (input rounded lembut dengan placeholder):
       1. `Nama Lengkap *` (`Masukan nama lengkap Anda`)
       2. `Nama Perusahaan *` (`Masukan nama perusahaan`)
       3. `Email *` (`Masukan email Anda`)
       4. `No Hp *` (`Masukan nomor HP Anda`)
       5. `Judul Pelatihan *` (`Masukan judul pelatihan` — otomatis terisi judul pelatihan aktif)
       6. `Pesan *` (`Tulis pesan Anda`)
     - Tombol submit full-width pill biru: **`Daftar Pelatihan Sekarang`**.
     - Validasi client-side (inline error per field) + submit AJAX ke `inc/form-handler.php` + toast notifikasi sukses/gagal.
5. **Seksi Rekomendasi (`Pelatihan yang Mungkin Anda Butuhkan`):**
   - Grid 3 kolom berisi 3 kartu pelatihan terkait menggunakan `template-parts/card-pelatihan.php`.

---

### Halaman 3: Pendaftaran Pelatihan Multi-Step (`page-pendaftaran.php` — Referensi `Design1.3.png`)

1. **Struktur Container:**
   - Latar halaman `#F8FAFC` dengan ruang vertikal lega.
   - Satu card utama terpusat (`max-width: 1080px`, `border-radius: 16px`, shadow lembut, `overflow: hidden`) terbagi 2 kolom (rasio ~35% kiri / ~65% kanan):
2. **Panel Kiri (Visual Navy `#071D45`):**
   - Judul putih bold: `Pendaftaran Pelatihan`
   - Subjudul putih: `Lengkapi data secara bertahap` *(perbaikan ejaan dari mockup)*.
   - Foto pekerja K3 mengenakan helm putih & memegang tablet menempel rapi di bawah panel, dengan ornamen lengkung tipis di latar.
3. **Panel Kanan (Multi-Step Wizard Form — 3 Langkah):**
   - Judul form: `Daftarkan kebutuhan pelatihan Anda`.
   - **Progress Indicator:** 3 segmen bar horizontal (`height: 4px`, rounded); segmen aktif & selesai berwarna hijau `#1EC55D`, sisanya abu-abu `#E5E7EB`.
   - **Status Bar:** Kiri menampilkan `Langkah X dari 3`, kanan menampilkan label tahap aktif (`Kebutuhan Pelatihan` / `Data Kontak & Jadwal` / `Konfirmasi Pendaftaran`).
   - **Langkah 1 — `Informasi Pelatihan`:**
     - Grid 2 kolom: `Judul Pelatihan` (`Masukan judul pelatihan`, otomatis pre-fill jika ada `?pelatihan=<slug>`) & `Jumlah Peserta` (`Contoh : 10 Peserta`).
     - Full-width: `Nama Perusahaan *` (`Masukan nama perusahaan` — *perbaikan ejaan dari mockup*).
     - Navigasi: Tombol pill biru rata kanan **`Selanjutnya ›`**.
   - **Langkah 2 — `Data Kontak & Jadwal`:**
     - Grid 2 kolom: `Nama Lengkap *` & `Jabatan / Divisi`.
     - Grid 2 kolom: `Email *` & `No HP / WhatsApp *`.
     - Grid 2 kolom: `Metode Pelatihan *` (Online / Tatap Muka / In-House) & `Rencana Jadwal`.
     - Navigasi: Tombol outline **`‹ Kembali`** di kiri & tombol pill biru **`Selanjutnya ›`** di kanan.
   - **Langkah 3 — `Konfirmasi Pendaftaran`:**
     - Card ringkasan otomatis menampilkan seluruh data yang diisi di Langkah 1 & 2.
     - Field opsional `Catatan Tambahan` (`textarea`).
     - Checkbox persetujuan kebenaran data (`*`).
     - Navigasi: Tombol outline **`‹ Kembali`** di kiri & tombol pill biru **`Kirim Pendaftaran`** di kanan.
   - **Validasi & Feedback:** Tiap langkah memvalidasi field wajib sebelum lanjut; saat submit akhir menampilkan loading state pada tombol, mengirim via AJAX ke `inc/form-handler.php`, menampilkan **toast notifikasi sukses/gagal**, dan menyediakan state sukses yang rapi dengan tombol kembali ke katalog.

---

## 6. Aturan Adaptasi Responsivitas (Desktop, Tablet & Mobile)

Seluruh halaman harus bebas dari *horizontal overflow*, menjaga keterbacaan tipografi (`clamp()` untuk heading, body minimal `14px–16px`), serta memastikan ukuran area sentuh (*tap target*) minimal `44×44px` pada perangkat layar sentuh.

| Komponen / Bagian | Desktop (`>= 1025px`) | Tablet (`768px – 1024px`) | Mobile (`<= 767px`) |
| --- | --- | --- | --- |
| **Header & Navigasi** | Menu horizontal penuh + dropdown `Pelatihan` + ikon search bulat + tombol pill `Hubungi Kami`. | Menu horizontal ringkas atau beralih ke tombol hamburger bila ruang sempit (`<= 960px`). | Logo kiri + tombol search & hamburger kanan. Menu navigasi, submenu `Pelatihan`, dan tombol `Hubungi Kami` tampil dalam slide-down / off-canvas drawer yang mudah disentuh. |
| **Hero Katalog (`Design1.2`)** | Full-width tinggi lega (`~440–480px`), headline besar rata kiri dengan garis aksen biru. | Tinggi sedang (`~360–400px`), padding horizontal `24px`. | Tinggi proporsional (`~300–340px`), headline skalabel dengan `clamp()`, padding `16px–20px`. |
| **Search & Filter Bar** | Input pill + tombol `Cari Pelatihan` sejajar 1 baris; 5 filter dropdown sejajar di baris kedua. | Input + tombol sejajar; filter dropdown wrap rapi menjadi 2 baris bila perlu. | Input pencarian dan tombol `Cari Pelatihan` stack 100% full-width; filter dropdown tersusun dalam grid 2 kolom atau horizontal scroll bar dengan gap nyaman. |
| **Grid Kartu Pelatihan** | **3 kolom** sejajar (card horizontal). | **2 kolom** sejajar. | **1 kolom** full-width; thumbnail menyesuaikan proporsi (`~96–110px`) agar teks judul & meta tetap lega. |
| **Pagination** | Bulat terpusat dengan panah kiri/kanan. | Tetap terpusat, gap sedikit dirapatkan. | Terpusat, ukuran tombol min `38–44px`, menampilkan nomor ringkas agar tidak meluber. |
| **Hero Detail (`Design1.0`)** | 2 kolom sejajar (teks & CTA kiri, gambar kanan). | 2 kolom dengan rasio 55% / 45%. | Stack **1 kolom** (judul, badge sertifikat, CTA di atas; gambar ilustrasi full-width di bawah). |
| **Info Strip Detail** | 3 kolom horizontal (Tanggal, Metode, Lokasi). | 3 kolom horizontal ringkas. | Grid 1 kolom (atau 3 item stack dengan ikon kiri & teks kanan) agar tidak sempit. |
| **Sub-Nav Tab Detail** | 6 tab horizontal sejajar, sticky di bawah header. | 6 tab horizontal sejajar / scroll bila perlu. | Bar horizontal scrollable (`overflow-x: auto; white-space: nowrap`) dengan indikator tab aktif tetap jelas. |
| **Konten & Sidebar Detail** | 2 kolom (~67% konten kiri, ~33% form sidebar sticky kanan). | Stack **1 kolom** (`<= 1024px`); form pendaftaran tampil rapi di bawah konten utama (tidak sticky). | Stack **1 kolom**; seluruh card accordion, list, dan form memakai padding `16px`. Tombol CTA hero dapat mengarahkan langsung ke form atau halaman pendaftaran. |
| **Tabel Jadwal Detail** | Tabel 3 kolom penuh. | Tabel 3 kolom penuh. | Dibungkus `.table-responsive` (`overflow-x: auto`) agar kolom tetap terbaca tanpa merusak layout halaman. |
| **Card Pendaftaran (`Design1.3`)** | 2 kolom (35% panel navy kiri + 65% form kanan); field langkah 1 & 2 memakai grid 2 kolom. | Stack **1 kolom** (`<= 900px`): panel navy menjadi banner ringkas di atas card; grid input tetap 2 kolom. | Stack **1 kolom**: panel navy ringkas di atas (foto disembunyikan/diperkecil agar form langsung tampak di layar), semua input menjadi **1 kolom** full-width, tombol *Kembali* & *Selanjutnya* full-width/sejajar dengan min-height `44px`. |
| **Footer Global** | 3 kolom (Identitas 45%, Navigasi 25%, Kontak 30%) + bottom bar 2 sisi. | 2 kolom (Identitas full-width atas, Navigasi & Kontak 2 kolom bawah). | Stack **1 kolom** vertikal dengan spacing rapi; bottom bar (copyright + 5 ikon sosmed) stack rata kiri/tengah. |

---

## 7. Nilai Tambah (UX, Interaksi & Aksesibilitas)

- **Animasi & Transisi Halus:** Hover lift pada kartu pelatihan, transisi buka-tutup accordion, transisi antar-langkah pada multi-step form, serta kepatuhan terhadap `prefers-reduced-motion`.
- **Validasi & Notifikasi:** Validasi format email, nomor HP Indonesia, angka jumlah peserta, dan field wajib; error message inline per input; serta toast notifikasi (sukses/gagal) di sudut layar yang dapat ditutup manual maupun otomatis.
- **Aksesibilitas Dasar:** Semantic HTML5 (`<header>`, `<nav>`, `<main>`, `<section>`, `<article>`, `<footer>`), atribut `aria-expanded`, `aria-controls`, `aria-live="polite"` untuk toast, serta fokus keyboard (`:focus-visible`) yang jelas.

---

## 8. Rencana Tahapan Pengerjaan (Commit Milestones)

1. **Inisialisasi Proyek & Dokumentasi** — Setup `.gitignore`, `docs/TASK.md`, dan kerangka `README.md`.
2. **Fondasi Tema & Data Layer** — `style.css`, `functions.php`, `header.php`, `footer.php`, `index.php`, `inc/data-pelatihan.php`, design tokens & layout CSS, serta aset visual.
3. **Halaman Katalog & Filter Real-Time** — `front-page.php`, `template-parts/card-pelatihan.php`, dan `assets/js/catalog-filter.js`.
4. **Halaman Detail Pelatihan** — `page-detail-pelatihan.php`, accordion kurikulum, sticky anchor tabs, dan form sidebar (`assets/js/detail-page.js`).
5. **Halaman Pendaftaran Multi-Step & AJAX Handler** — `page-pendaftaran.php`, `assets/js/registration-wizard.js`, `inc/form-handler.php`, dan `template-parts/toast-notification.php`.
6. **Pengujian Responsif, Polish & Finalisasi README** — Uji di Laragon (desktop, tablet, mobile), perbaikan bug/edge case, dan melengkapi catatan penggunaan AI di `README.md`.
