# Fresh Consultant — WordPress Theme

Tema WordPress kustom dan responsif untuk portal program pelatihan **Fresh Consultant (PT Fresh Galang Mandiri)**, dibuat sebagai bagian dari tes teknis Fullstack Website Developer **PT Arena Wisata Mandiri**.

---

## Fitur Utama

- **Siap Pakai Tanpa Impor Database:** Seluruh data pelatihan (kategori, metode, sertifikasi, lokasi, modul kurikulum, persyaratan, fasilitas, dan jadwal) tersimpan dalam array PHP terstruktur di `inc/data-pelatihan.php`, sehingga tampilan langsung muncul utuh saat tema diaktifkan pada instalasi WordPress bersih.
- **3 Halaman Utama Sesuai Desain:**
  1. **Katalog Program Pelatihan** (`front-page.php`) — Hero banner, pencarian real-time, filter multi-kriteria (Kategori, Metode, Sertifikasi, Lokasi, Urutkan), seksi Sertifikasi & Non Sertifikasi, serta pagination.
  2. **Detail Pelatihan** (`page-detail-pelatihan.php`) — Hero detail, info strip, sticky anchor tabs, accordion modul kurikulum, daftar persyaratan/fasilitas/metode, tabel jadwal, form pendaftaran sidebar, dan rekomendasi pelatihan.
  3. **Pendaftaran Pelatihan Multi-Step** (`page-pendaftaran.php`) — Form wizard 3 langkah dengan progress bar, validasi bertahap, dan halaman ringkasan konfirmasi.
- **Responsif & Interaktif:** Mendukung desktop, tablet, dan mobile dengan transisi halus, validasi input (client-side & server-side AJAX), serta toast notifikasi sukses/gagal.

---

## Cara Instalasi

### Prasyarat
- WordPress 6.0+
- PHP 8.0+
- Web server lokal seperti **Laragon**, LocalWP, atau XAMPP (untuk pengujian lokal).

### Langkah Instalasi

1. **Clone repository** ke dalam folder tema WordPress (`wp-content/themes/`):
   ```bash
   cd /path/to/wordpress/wp-content/themes
   git clone <URL_REPOSITORY_GITHUB> fresh-consultant-wp
   ```
   *(Di Laragon, lokasi default biasanya di `C:\laragon\www\<nama-site>\wp-content\themes\fresh-consultant-wp`.)*

2. **Aktifkan Tema:**
   - Masuk ke **WordPress Admin** (`wp-admin`).
   - Buka menu **Appearance → Themes**.
   - Pilih tema **Fresh Consultant** lalu klik **Activate**.

3. **Siapkan Halaman Custom Template (Opsional jika belum dibuat otomatis):**
   - Buat halaman baru **Detail Pelatihan** (`Pages → Add New`), lalu pilih template **Detail Pelatihan** pada panel *Page Attributes / Template*, dan klik **Publish**.
   - Buat halaman baru **Pendaftaran Pelatihan** (`Pages → Add New`), lalu pilih template **Pendaftaran Pelatihan**, dan klik **Publish**.
   - Halaman utama (**Katalog Program Pelatihan**) akan langsung tampil di beranda situs tanpa perlu pengaturan tambahan.

> **Catatan:** Tidak diperlukan impor file `.sql` ataupun instalasi plugin pihak ketiga.

---

## Struktur Singkat Tema

```text
fresh-consultant-wp/
├── style.css
├── functions.php
├── header.php
├── footer.php
├── index.php
├── front-page.php
├── page-detail-pelatihan.php
├── page-pendaftaran.php
├── inc/
│   ├── data-pelatihan.php
│   └── form-handler.php
├── template-parts/
│   ├── card-pelatihan.php
│   └── toast-notification.php
└── assets/
    ├── css/
    ├── js/
    └── images/
```

---

## Penjelasan Penggunaan AI

Sesuai ketentuan tes, berikut transparansi bagian proyek yang dibantu oleh AI dan bagian yang diperbaiki, divalidasi, atau disesuaikan secara mandiri:

| Area | Bagian yang Dibantu AI | Bagian yang Diperbaiki / Disesuaikan Sendiri |
| --- | --- | --- |
| **Perencanaan & Arsitektur** | Penyusunan draf spesifikasi di `docs/TASK.md`, kerangka `README.md`, dan `.gitignore`. | Penentuan keputusan arsitektur tanpa CPT/DB kustom agar kompatibel dengan instalasi WordPress bersih, serta penyesuaian alur testing dengan Laragon. |
| **Struktur & Template WordPress** | *(Akan diisi setelah implementasi)* | *(Akan diisi setelah pengujian & penyesuaian)* |
| **Styling & Responsivitas** | *(Akan diisi setelah implementasi)* | *(Akan diisi setelah pengujian visual di browser)* |
| **JavaScript, Validasi & AJAX** | *(Akan diisi setelah implementasi)* | *(Akan diisi setelah pengujian interaksi & edge case)* |

---

## Lisensi & Catatan

Dibuat khusus untuk keperluan tes teknis PT Arena Wisata Mandiri.
