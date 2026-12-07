<?php
/**
 * Data Pelatihan Terstruktur — Fresh Consultant (PT Fresh Galang Mandiri)
 *
 * Seluruh katalog pelatihan (Sertifikasi & Non Sertifikasi) disimpan dalam array PHP
 * agar konten langsung tampil utuh saat tema diaktifkan di instalasi WordPress bersih
 * tanpa memerlukan CPT, taksonomi, atau impor database (.sql).
 *
 * @package Fresh_Consultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Mengembalikan daftar lengkap seluruh program pelatihan.
 *
 * @return array<int, array<string, mixed>>
 */
function fc_get_all_pelatihan(): array {
	$default_img = get_template_directory_uri() . '/assets/images/training-k3.jpg';

	$default_persyaratan = array(
		'Berpendidikan sekurang-kurangnya berpendidikan SLTA / sederajat',
		'Berbadan sehat jasmani dan rohani',
		'Berkelakuan baik',
		'Bekerja penuh di instansi atau perusahaan yang bersangkutan',
	);

	$default_fasilitas = array(
		'Training Kit',
		'Handout Materi (Softcopy & Hardcopy)',
		'Sertifikat Pelatihan',
		'1x Makan Siang & 2x Coffee Break (untuk kelas Tatap Muka)',
		'Souvenir Eksklusif Fresh Consultant',
	);

	$default_methods = array(
		'Pre Test',
		'Presentation',
		'Discussion',
		'Case Study',
		'Final Test',
		'Evaluation',
	);

	$items = array(
		// =====================================================================
		// PROGRAM SERTIFIKASI (15 Program)
		// =====================================================================
		array(
			'slug'             => 'pembinaan-sertifikasi-tkbt-tingkat-2-kemnaker-ri',
			'judul'            => 'Pembinaan dan Sertifikasi Tenaga Kerja Bangunan Tinggi (TKBT) Tingkat 2 by KEMNAKER RI',
			'tipe'             => 'sertifikasi',
			'kategori'         => 'K3 & Safety',
			'metode'           => 'Offline',
			'metode_label'     => 'Tatap Muka (Offline)',
			'lokasi'           => 'Yogyakarta',
			'tanggal'          => '2 - 4 September 2026',
			'tanggal_sort'     => '2026-09-02',
			'gambar'           => $default_img,
			'badge_sertifikat' => 'Termasuk Sertifikat Kompetensi KEMNAKER RI (Lulus Ujian Evaluasi)',
			'deskripsi'        => 'Terjatuh dari ketinggian adalah salah satu penyebab kematian paling umum di lokasi konstruksi, tetapi dalam setiap jenis usaha, bekerja di ketinggian adalah kegiatan berisiko tinggi. Bekerja dari tangga, perancah dan platform adalah contoh yang jelas, tetapi ada banyak kegiatan yang lebih di mana orang dituntut untuk bekerja di ketinggian. Contohnya termasuk bekerja pada atap datar di atas tangki, lubang dan struktur. Bahkan mengubah lampu langit-langit di kantor melibatkan bekerja di ketinggian. Pelatihan Kesadaran "Bekerja di Ketinggian" dirancang untuk menyediakan personil dengan kemampuan untuk mengenali potensi cedera serius saat bekerja di ketinggian dan menentukan metode yang aman yang tersedia untuk meminimalkan risiko. Mengurangi kecelakaan di tempat kerja adalah praktik manajemen yang baik. Bukan hanya tidak membuat tenaga kerja Anda bahagia, tetapi Anda akan menghemat uang melalui meningkatkan output dan mengurangi risiko denda dan klaim kompensasi. Aktivitas kerja banyak yang melibatkan bekerja di ketinggian. Pelatihan ini dirancang untuk membekali peserta dengan pengetahuan dan keterampilan untuk bekerja dengan aman dalam setiap situasi ketinggian.',
			'kurikulum'        => array(
				array(
					'kelompok' => 'Kelompok Dasar',
					'materi'   => array(
						'Peraturan Perundang-Undangan K3 dalam Pekerjaan Pada Ketinggian (2 JP)',
					),
				),
				array(
					'kelompok' => 'Kelompok Inti',
					'materi'   => array(
						'Karakteristik Lantai Kerja Tetap dan Lantai Kerja Sementara (2 JP)',
						'Alat Pencegah dan Penahan Jatuh Kolektif serta Alat Pembatas Gerak (3 JP)',
						'Prinsip Penerapan Faktor Jatuh (2 JP)',
						'Teori dan Praktek Bergerak Horizontal atau Vertikal Menggunakan Struktur Bangunan (4 JP)',
						'Teori dan Praktek Teknik Bekerja Aman pada Struktur Bangunan dan Bekerja dengan Posisi Miring dan Struktur Miring (7 JP)',
						'Teori dan Praktek Teknik Menaikkan dan Menurunkan Barang dengan Sistem Katrol (4 JP)',
					),
				),
				array(
					'kelompok' => 'Kelompok Penunjang',
					'materi'   => array(
						'Teori dan Praktek Upaya Penyelamatan dalam Keadaan Darurat (3 JP)',
					),
				),
			),
			'persyaratan'      => array(
				'Berpendidikan sekurang-kurangnya berpendidikan SD',
				'Berbadan sehat',
				'Berkelakuan baik',
				'Bekerja penuh di instansi yang bersangkutan',
			),
			'fasilitas'        => array(
				'Training Kit',
				'Handout',
				'Sertifikat',
				'1x Makan Siang & 2x Coffee Break',
				'Souvenir',
			),
			'training_method'  => $default_methods,
			'jadwal'           => array(
				array(
					'tanggal' => '12 - 18 Agustus 2026',
					'tempat'  => '-',
					'kota'    => 'Yogyakarta',
				),
				array(
					'tanggal' => '2 - 4 September 2026',
					'tempat'  => 'Hotel Harper Malioboro',
					'kota'    => 'Yogyakarta',
				),
			),
		),
		array(
			'slug'             => 'pelatihan-ahli-k3-umum-kemnaker-ri',
			'judul'            => 'Pelatihan Ahli K3 Umum by KEMNAKER RI',
			'tipe'             => 'sertifikasi',
			'kategori'         => 'K3 & Safety',
			'metode'           => 'Online',
			'metode_label'     => 'Online (Live Zoom)',
			'lokasi'           => 'Yogyakarta',
			'tanggal'          => '12 September 2026',
			'tanggal_sort'     => '2026-09-12',
			'gambar'           => $default_img,
			'badge_sertifikat' => 'Termasuk Sertifikat & SKP Ahli K3 Umum KEMNAKER RI',
			'deskripsi'        => 'Program pembinaan calon Ahli Keselamatan dan Kesehatan Kerja (K3) Umum dirancang untuk mempersiapkan praktisi K3 yang kompeten dalam mengawasi pelaksanaan norma K3 di tempat kerja sesuai UU No. 1 Tahun 1970.',
			'kurikulum'        => array(
				array(
					'kelompok' => 'Kelompok Dasar',
					'materi'   => array(
						'Kebijakan Keselamatan dan Kesehatan Kerja (2 JP)',
						'Undang-Undang No. 1 Tahun 1970 (2 JP)',
					),
				),
				array(
					'kelompok' => 'Kelompok Inti',
					'materi'   => array(
						'Pengawasan Norma K3 Kelembagaan dan Keahlian K3 (4 JP)',
						'Pengawasan Norma K3 Pesawat Uap, Bejana Tekan & Mekanik (8 JP)',
						'Pengawasan Norma K3 Listrik dan Penanggulangan Kebakaran (8 JP)',
						'Pengawasan Norma K3 Lingkungan Kerja & Bahan Berbahaya (6 JP)',
						'Sistem Manajemen K3 (SMK3) & Audit K3 (6 JP)',
					),
				),
				array(
					'kelompok' => 'Kelompok Penunjang',
					'materi'   => array(
						'Praktek Kerja Lapangan (PKL) dan Seminar Laporan (10 JP)',
					),
				),
			),
			'jadwal'           => array(
				array(
					'tanggal' => '12 - 24 September 2026',
					'tempat'  => 'Zoom Meeting Interactive',
					'kota'    => 'Yogyakarta',
				),
				array(
					'tanggal' => '5 - 17 Oktober 2026',
					'tempat'  => 'Zoom Meeting Interactive',
					'kota'    => 'Jakarta',
				),
			),
		),
		array(
			'slug'             => 'sertifikasi-ahli-k3-listrik-kemnaker-ri',
			'judul'            => 'Pembinaan dan Sertifikasi Ahli K3 Listrik KEMNAKER RI',
			'tipe'             => 'sertifikasi',
			'kategori'         => 'Kelistrikan',
			'metode'           => 'Offline',
			'metode_label'     => 'Tatap Muka (Offline)',
			'lokasi'           => 'Jakarta',
			'tanggal'          => '15 September 2026',
			'tanggal_sort'     => '2026-09-15',
			'gambar'           => $default_img,
			'badge_sertifikat' => 'Termasuk Sertifikat & Lisensi Ahli K3 Listrik KEMNAKER RI',
			'deskripsi'        => 'Pelatihan intensif bagi tenaga teknik kelistrikan untuk memahami inspeksi, pengujian, dan pengendalian bahaya listrik industri sesuai Permenaker No. 12 Tahun 2015 dan PUIL terbaru.',
		),
		array(
			'slug'             => 'sertifikasi-auditor-smk3-kemnaker-ri',
			'judul'            => 'Pembinaan dan Sertifikasi Auditor SMK3 PP No. 50 Tahun 2012',
			'tipe'             => 'sertifikasi',
			'kategori'         => 'Manajemen Mutu',
			'metode'           => 'Online',
			'metode_label'     => 'Online (Live Zoom)',
			'lokasi'           => 'Yogyakarta',
			'tanggal'          => '18 September 2026',
			'tanggal_sort'     => '2026-09-18',
			'gambar'           => $default_img,
			'badge_sertifikat' => 'Termasuk Sertifikat Auditor SMK3 KEMNAKER RI',
			'deskripsi'        => 'Membekali peserta kemampuan merencanakan, melaksanakan, dan melaporkan audit Sistem Manajemen Keselamatan dan Kesehatan Kerja (SMK3) berdasarkan 166 kriteria PP No. 50 Tahun 2012.',
		),
		array(
			'slug'             => 'sertifikasi-k3-konstruksi-muda-kemnaker',
			'judul'            => 'Sertifikasi Ahli Muda K3 Konstruksi KEMNAKER RI',
			'tipe'             => 'sertifikasi',
			'kategori'         => 'Konstruksi',
			'metode'           => 'Offline',
			'metode_label'     => 'Tatap Muka (Offline)',
			'lokasi'           => 'Surabaya',
			'tanggal'          => '21 September 2026',
			'tanggal_sort'     => '2026-09-21',
			'gambar'           => $default_img,
			'badge_sertifikat' => 'Termasuk Sertifikat Kompetensi K3 Konstruksi KEMNAKER RI',
			'deskripsi'        => 'Program sertifikasi resmi untuk pengawas dan praktisi proyek konstruksi dalam mengelola risiko pekerjaan struktur, galian, perancah, dan alat berat di lapangan.',
		),
		array(
			'slug'             => 'sertifikasi-petugas-p3k-di-tempat-kerja',
			'judul'            => 'Pembinaan dan Sertifikasi Petugas P3K di Tempat Kerja',
			'tipe'             => 'sertifikasi',
			'kategori'         => 'K3 & Safety',
			'metode'           => 'Offline',
			'metode_label'     => 'Tatap Muka (Offline)',
			'lokasi'           => 'Yogyakarta',
			'tanggal'          => '24 September 2026',
			'tanggal_sort'     => '2026-09-24',
			'gambar'           => $default_img,
			'badge_sertifikat' => 'Termasuk Lisensi & Buku Petugas P3K KEMNAKER RI',
			'deskripsi'        => 'Pelatihan teori dan simulasi pertolongan pertama pada kecelakaan kerja meliputi CPR/RJP, penanganan pendarahan, luka bakar, fraktur, serta evakuasi korban darurat.',
		),
		array(
			'slug'             => 'sertifikasi-petugas-peran-kebakaran-kelas-d',
			'judul'            => 'Sertifikasi Petugas Peran Kebakaran Kelas D KEMNAKER RI',
			'tipe'             => 'sertifikasi',
			'kategori'         => 'K3 & Safety',
			'metode'           => 'Offline',
			'metode_label'     => 'Tatap Muka (Offline)',
			'lokasi'           => 'Bandung',
			'tanggal'          => '28 September 2026',
			'tanggal_sort'     => '2026-09-28',
			'gambar'           => $default_img,
			'badge_sertifikat' => 'Termasuk Sertifikat & Lisensi Petugas Kebakaran Kelas D',
			'deskripsi'        => 'Membekali tim tanggap darurat perusahaan dengan pengetahuan teori api, identifikasi bahaya kebakaran, serta praktek langsung pemadaman menggunakan APAR dan hidran.',
		),
		array(
			'slug'             => 'sertifikasi-operator-forklift-kelas-2-kemnaker',
			'judul'            => 'Pembinaan dan Sertifikasi Operator Forklift Kelas II',
			'tipe'             => 'sertifikasi',
			'kategori'         => 'Konstruksi',
			'metode'           => 'Offline',
			'metode_label'     => 'Tatap Muka (Offline)',
			'lokasi'           => 'Surabaya',
			'tanggal'          => '3 Oktober 2026',
			'tanggal_sort'     => '2026-10-03',
			'gambar'           => $default_img,
			'badge_sertifikat' => 'Termasuk SIO (Surat Izin Operator) Forklift KEMNAKER RI',
			'deskripsi'        => 'Pelatihan pengoperasian forklift aman kapasitas s.d. 15 ton mencakup pemeriksaan harian, stabilitas beban, manuver gudang, dan uji kompetensi lapangan.',
		),
		array(
			'slug'             => 'sertifikasi-k3-ruang-terbatas-confined-space',
			'judul'            => 'Sertifikasi Petugas Utama K3 Ruang Terbatas (Confined Space)',
			'tipe'             => 'sertifikasi',
			'kategori'         => 'K3 & Safety',
			'metode'           => 'Offline',
			'metode_label'     => 'Tatap Muka (Offline)',
			'lokasi'           => 'Jakarta',
			'tanggal'          => '7 Oktober 2026',
			'tanggal_sort'     => '2026-10-07',
			'gambar'           => $default_img,
			'badge_sertifikat' => 'Termasuk Sertifikat & Lisensi K3 Ruang Terbatas',
			'deskripsi'        => 'Mempersiapkan pekerja untuk identifikasi bahaya gas beracun, gas testing, penggunaan SCBA, izin kerja (work permit), serta prosedur penyelamatan di ruang terbatas.',
		),
		array(
			'slug'             => 'sertifikasi-ahli-k3-kimia-kemnaker-ri',
			'judul'            => 'Pembinaan dan Sertifikasi Ahli K3 Kimia KEMNAKER RI',
			'tipe'             => 'sertifikasi',
			'kategori'         => 'Lingkungan',
			'metode'           => 'Online',
			'metode_label'     => 'Online (Live Zoom)',
			'lokasi'           => 'Yogyakarta',
			'tanggal'          => '10 Oktober 2026',
			'tanggal_sort'     => '2026-10-10',
			'gambar'           => $default_img,
			'badge_sertifikat' => 'Termasuk Sertifikat & SKP Ahli K3 Kimia KEMNAKER RI',
			'deskripsi'        => 'Pelatihan pengelolaan bahan kimia berbahaya (B3), penyusunan Lembar Data Keselamatan Bahan (SDS/MSDS), pengendalian tumpahan, dan pelaporan potensi bahaya besar.',
		),
		array(
			'slug'             => 'sertifikasi-teknisi-k3-perancah-scaffolding',
			'judul'            => 'Sertifikasi Teknisi K3 Perancah (Scaffolding) KEMNAKER RI',
			'tipe'             => 'sertifikasi',
			'kategori'         => 'Konstruksi',
			'metode'           => 'Offline',
			'metode_label'     => 'Tatap Muka (Offline)',
			'lokasi'           => 'Bandung',
			'tanggal'          => '14 Oktober 2026',
			'tanggal_sort'     => '2026-10-14',
			'gambar'           => $default_img,
			'badge_sertifikat' => 'Termasuk Lisensi Teknisi Perancah KEMNAKER RI',
			'deskripsi'        => 'Kompetensi pemasangan, pembongkaran, dan inspeksi struktur perancah sesuai standar keselamatan konstruksi dan beban kerja aman.',
		),
		array(
			'slug'             => 'sertifikasi-penanggung-jawab-pengendalian-pencemaran-air',
			'judul'            => 'Sertifikasi PPPA (Pengendalian Pencemaran Air) BNSP',
			'tipe'             => 'sertifikasi',
			'kategori'         => 'Lingkungan',
			'metode'           => 'Online',
			'metode_label'     => 'Online (Live Zoom)',
			'lokasi'           => 'Jakarta',
			'tanggal'          => '19 Oktober 2026',
			'tanggal_sort'     => '2026-10-19',
			'gambar'           => $default_img,
			'badge_sertifikat' => 'Termasuk Sertifikat Kompetensi Resmi BNSP',
			'deskripsi'        => 'Pelatihan berbasis SKKNI untuk penanggung jawab operasional IPAL, pemantauan baku mutu air limbah industri, dan pelaporan lingkungan berkala.',
		),
		array(
			'slug'             => 'sertifikasi-teknisi-k3-listrik-kemnaker',
			'judul'            => 'Sertifikasi Teknisi K3 Listrik KEMNAKER RI',
			'tipe'             => 'sertifikasi',
			'kategori'         => 'Kelistrikan',
			'metode'           => 'Offline',
			'metode_label'     => 'Tatap Muka (Offline)',
			'lokasi'           => 'Yogyakarta',
			'tanggal'          => '22 Oktober 2026',
			'tanggal_sort'     => '2026-10-22',
			'gambar'           => $default_img,
			'badge_sertifikat' => 'Termasuk Lisensi Teknisi K3 Listrik KEMNAKER RI',
			'deskripsi'        => 'Membekali teknisi pemeliharaan instalasi listrik industri dengan prosedur LOTO, perlindungan arc flash, grounding, dan keselamatan kerja panel tegangan rendah hingga menengah.',
		),
		array(
			'slug'             => 'sertifikasi-lead-auditor-iso-45001-2018',
			'judul'            => 'Sertifikasi Lead Auditor ISO 45001:2018 (OH&S Management)',
			'tipe'             => 'sertifikasi',
			'kategori'         => 'Manajemen Mutu',
			'metode'           => 'Online',
			'metode_label'     => 'Online (Live Zoom)',
			'lokasi'           => 'Jakarta',
			'tanggal'          => '26 Oktober 2026',
			'tanggal_sort'     => '2026-10-26',
			'gambar'           => $default_img,
			'badge_sertifikat' => 'Termasuk Sertifikat Lead Auditor Internasional',
			'deskripsi'        => 'Pelatihan komprehensif interpretasi klausul ISO 45001:2018 dan metodologi audit berdasarkan ISO 19011 bagi manajer QHSE dan auditor internal/eksternal.',
		),
		array(
			'slug'             => 'sertifikasi-operator-pesawat-angkat-angkut-crane',
			'judul'            => 'Sertifikasi Operator Overhead Crane Kelas II KEMNAKER RI',
			'tipe'             => 'sertifikasi',
			'kategori'         => 'Konstruksi',
			'metode'           => 'Offline',
			'metode_label'     => 'Tatap Muka (Offline)',
			'lokasi'           => 'Surabaya',
			'tanggal'          => '30 Oktober 2026',
			'tanggal_sort'     => '2026-10-30',
			'gambar'           => $default_img,
			'badge_sertifikat' => 'Termasuk SIO Overhead Crane KEMNAKER RI',
			'deskripsi'        => 'Pembinaan teknis pengoperasian overhead crane, rigging dasar, perhitungan kapasitas sling, dan prosedur pengangkatan beban aman di pabrik dan galangan.',
		),

		// =====================================================================
		// PROGRAM NON SERTIFIKASI (15 Program)
		// =====================================================================
		array(
			'slug'             => 'workshop-hiradc-dan-jsa-praktis',
			'judul'            => 'Workshop Penyusunan HIRADC & Job Safety Analysis (JSA)',
			'tipe'             => 'non-sertifikasi',
			'kategori'         => 'K3 & Safety',
			'metode'           => 'Online',
			'metode_label'     => 'Online (Live Zoom)',
			'lokasi'           => 'Yogyakarta',
			'tanggal'          => '12 September 2026',
			'tanggal_sort'     => '2026-09-12',
			'gambar'           => $default_img,
			'badge_sertifikat' => 'Termasuk E-Sertifikat Pelatihan Resmi Fresh Consultant',
			'deskripsi'        => 'Pelatihan praktis mengidentifikasi bahaya, menilai tingkat risiko, serta menentukan hierarki pengendalian melalui matriks HIRADC dan dokumen JSA di unit kerja.',
		),
		array(
			'slug'             => 'awareness-iso-9001-2015-sistem-manajemen-mutu',
			'judul'            => 'Awareness & Implementasi ISO 9001:2015 Sistem Manajemen Mutu',
			'tipe'             => 'non-sertifikasi',
			'kategori'         => 'Manajemen Mutu',
			'metode'           => 'Online',
			'metode_label'     => 'Online (Live Zoom)',
			'lokasi'           => 'Yogyakarta',
			'tanggal'          => '14 September 2026',
			'tanggal_sort'     => '2026-09-14',
			'gambar'           => $default_img,
			'badge_sertifikat' => 'Termasuk E-Sertifikat Pelatihan Resmi Fresh Consultant',
			'deskripsi'        => 'Memahami prinsip manajemen mutu, pendekatan berbasis proses, risk-based thinking, dan persiapan dokumentasi audit ISO 9001:2015.',
		),
		array(
			'slug'             => 'pelatihan-basic-safety-training-industri',
			'judul'            => 'Basic Safety Training (BST) untuk Karyawan & Supervisor',
			'tipe'             => 'non-sertifikasi',
			'kategori'         => 'K3 & Safety',
			'metode'           => 'Offline',
			'metode_label'     => 'Tatap Muka (Offline)',
			'lokasi'           => 'Jakarta',
			'tanggal'          => '17 September 2026',
			'tanggal_sort'     => '2026-09-17',
			'gambar'           => $default_img,
			'badge_sertifikat' => 'Termasuk Sertifikat Pelatihan Resmi Fresh Consultant',
			'deskripsi'        => 'Membangun budaya keselamatan kerja sejak hari pertama melalui pengenalan APD, house keeping 5R, ergonomi kerja, dan pelaporan kondisi tidak aman.',
		),
		array(
			'slug'             => 'investigasi-kecelakaan-kerja-root-cause-analysis',
			'judul'            => 'Teknik Investigasi Kecelakaan Kerja & Root Cause Analysis',
			'tipe'             => 'non-sertifikasi',
			'kategori'         => 'K3 & Safety',
			'metode'           => 'Online',
			'metode_label'     => 'Online (Live Zoom)',
			'lokasi'           => 'Yogyakarta',
			'tanggal'          => '20 September 2026',
			'tanggal_sort'     => '2026-09-20',
			'gambar'           => $default_img,
			'badge_sertifikat' => 'Termasuk E-Sertifikat Pelatihan Resmi Fresh Consultant',
			'deskripsi'        => 'Mempelajari metode SCAT, 5 Whys, dan Fishbone Diagram untuk menemukan akar penyebab insiden serta menyusun tindakan korektif yang efektif.',
		),
		array(
			'slug'             => 'pengelolaan-limbah-b3-dan-manifes-festronik',
			'judul'            => 'Pelatihan Pengelolaan Limbah B3 & Pelaporan Festronik',
			'tipe'             => 'non-sertifikasi',
			'kategori'         => 'Lingkungan',
			'metode'           => 'Online',
			'metode_label'     => 'Online (Live Zoom)',
			'lokasi'           => 'Surabaya',
			'tanggal'          => '23 September 2026',
			'tanggal_sort'     => '2026-09-23',
			'gambar'           => $default_img,
			'badge_sertifikat' => 'Termasuk E-Sertifikat Pelatihan Resmi Fresh Consultant',
			'deskripsi'        => 'Panduan teknis penyimpanan sementara (TPS) Limbah B3, pelabelan kemasan, neraca limbah, dan kepatuhan pelaporan elektronik KLHK.',
		),
		array(
			'slug'             => 'electrical-safety-dan-loto-lockout-tagout',
			'judul'            => 'Electrical Safety & Penerapan LOTO (Lockout Tagout)',
			'tipe'             => 'non-sertifikasi',
			'kategori'         => 'Kelistrikan',
			'metode'           => 'Offline',
			'metode_label'     => 'Tatap Muka (Offline)',
			'lokasi'           => 'Bandung',
			'tanggal'          => '26 September 2026',
			'tanggal_sort'     => '2026-09-26',
			'gambar'           => $default_img,
			'badge_sertifikat' => 'Termasuk Sertifikat Pelatihan Resmi Fresh Consultant',
			'deskripsi'        => 'Prosedur isolasi energi berbahaya selama perawatan mesin dan instalasi listrik guna mencegah aktivasi tidak disengaja dan sengatan listrik.',
		),
		array(
			'slug'             => 'internal-audit-iso-14001-2015-lingkungan',
			'judul'            => 'Pelatihan Internal Audit ISO 14001:2015 Sistem Lingkungan',
			'tipe'             => 'non-sertifikasi',
			'kategori'         => 'Lingkungan',
			'metode'           => 'Online',
			'metode_label'     => 'Online (Live Zoom)',
			'lokasi'           => 'Yogyakarta',
			'tanggal'          => '29 September 2026',
			'tanggal_sort'     => '2026-09-29',
			'gambar'           => $default_img,
			'badge_sertifikat' => 'Termasuk E-Sertifikat Pelatihan Resmi Fresh Consultant',
			'deskripsi'        => 'Menyiapkan tim auditor internal perusahaan untuk mengevaluasi kepatuhan aspek dampak lingkungan dan efektivitas implementasi ISO 14001:2015.',
		),
		array(
			'slug'             => 'defensive-driving-training-armada-operasional',
			'judul'            => 'Defensive Driving Training (DDT) Armada Operasional',
			'tipe'             => 'non-sertifikasi',
			'kategori'         => 'K3 & Safety',
			'metode'           => 'Offline',
			'metode_label'     => 'Tatap Muka (Offline)',
			'lokasi'           => 'Jakarta',
			'tanggal'          => '2 Oktober 2026',
			'tanggal_sort'     => '2026-10-02',
			'gambar'           => $default_img,
			'badge_sertifikat' => 'Termasuk Sertifikat Pelatihan Resmi Fresh Consultant',
			'deskripsi'        => 'Pelatihan mengemudi aman dan antisipatif bagi pengemudi kendaraan operasional perusahaan untuk menekan angka kecelakaan lalu lintas kerja.',
		),
		array(
			'slug'             => 'safety-leadership-dan-behavior-based-safety',
			'judul'            => 'Safety Leadership & Behavior Based Safety (BBS)',
			'tipe'             => 'non-sertifikasi',
			'kategori'         => 'Manajemen Mutu',
			'metode'           => 'Online',
			'metode_label'     => 'Online (Live Zoom)',
			'lokasi'           => 'Yogyakarta',
			'tanggal'          => '6 Oktober 2026',
			'tanggal_sort'     => '2026-10-06',
			'gambar'           => $default_img,
			'badge_sertifikat' => 'Termasuk E-Sertifikat Pelatihan Resmi Fresh Consultant',
			'deskripsi'        => 'Mengembangkan peran pemimpin lini depan dalam membangun komunikasi K3 proaktif, observasi perilaku aman, dan intervensi positif di lapangan.',
		),
		array(
			'slug'             => 'emergency-response-plan-dan-simulasi-evakuasi',
			'judul'            => 'Penyusunan Emergency Response Plan (ERP) & Evakuasi',
			'tipe'             => 'non-sertifikasi',
			'kategori'         => 'K3 & Safety',
			'metode'           => 'Offline',
			'metode_label'     => 'Tatap Muka (Offline)',
			'lokasi'           => 'Yogyakarta',
			'tanggal'          => '9 Oktober 2026',
			'tanggal_sort'     => '2026-10-09',
			'gambar'           => $default_img,
			'badge_sertifikat' => 'Termasuk Sertifikat Pelatihan Resmi Fresh Consultant',
			'deskripsi'        => 'Merancang struktur organisasi tanggap darurat, jalur evakuasi, skenario kebakaran/gempa bumi, serta pelaksanaan drill berkala di gedung dan pabrik.',
		),
		array(
			'slug'             => 'manajemen-k3-konstruksi-dan-contractor-safety-csms',
			'judul'            => 'Implementasi CSMS (Contractor Safety Management System)',
			'tipe'             => 'non-sertifikasi',
			'kategori'         => 'Konstruksi',
			'metode'           => 'Online',
			'metode_label'     => 'Online (Live Zoom)',
			'lokasi'           => 'Jakarta',
			'tanggal'          => '13 Oktober 2026',
			'tanggal_sort'     => '2026-10-13',
			'gambar'           => $default_img,
			'badge_sertifikat' => 'Termasuk E-Sertifikat Pelatihan Resmi Fresh Consultant',
			'deskripsi'        => 'Panduan penyusunan dokumen prakualifikasi K3 kontraktor, evaluasi kinerja HSE vendor, hingga audit pasca proyek secara terukur.',
		),
		array(
			'slug'             => 'ergonomi-perkantoran-dan-kesehatan-kerja-industri',
			'judul'            => 'Ergonomi Tempat Kerja & Pencegahan Penyakit Akibat Kerja',
			'tipe'             => 'non-sertifikasi',
			'kategori'         => 'K3 & Safety',
			'metode'           => 'Online',
			'metode_label'     => 'Online (Live Zoom)',
			'lokasi'           => 'Bandung',
			'tanggal'          => '16 Oktober 2026',
			'tanggal_sort'     => '2026-10-16',
			'gambar'           => $default_img,
			'badge_sertifikat' => 'Termasuk E-Sertifikat Pelatihan Resmi Fresh Consultant',
			'deskripsi'        => 'Penilaian postur kerja menggunakan metode RULA/REBA, pencegahan gangguan muskuloskeletal, serta desain stasiun kerja yang sehat dan produktif.',
		),
		array(
			'slug'             => 'manajemen-risiko-iso-31000-2018',
			'judul'            => 'Manajemen Risiko Operasional Berbasis ISO 31000:2018',
			'tipe'             => 'non-sertifikasi',
			'kategori'         => 'Manajemen Mutu',
			'metode'           => 'Online',
			'metode_label'     => 'Online (Live Zoom)',
			'lokasi'           => 'Surabaya',
			'tanggal'          => '21 Oktober 2026',
			'tanggal_sort'     => '2026-10-21',
			'gambar'           => $default_img,
			'badge_sertifikat' => 'Termasuk E-Sertifikat Pelatihan Resmi Fresh Consultant',
			'deskripsi'        => 'Kerangka kerja identifikasi, analisis, evaluasi, dan mitigasi risiko bisnis serta operasional perusahaan mengikuti pedoman ISO 31000:2018.',
		),
		array(
			'slug'             => 'inspeksi-dan-pemeliharaan-panel-listrik-industri',
			'judul'            => 'Inspeksi Thermography & Pemeliharaan Panel Listrik',
			'tipe'             => 'non-sertifikasi',
			'kategori'         => 'Kelistrikan',
			'metode'           => 'Offline',
			'metode_label'     => 'Tatap Muka (Offline)',
			'lokasi'           => 'Yogyakarta',
			'tanggal'          => '25 Oktober 2026',
			'tanggal_sort'     => '2026-10-25',
			'gambar'           => $default_img,
			'badge_sertifikat' => 'Termasuk Sertifikat Pelatihan Resmi Fresh Consultant',
			'deskripsi'        => 'Deteksi dini hotspot panel distribusi, preventive maintenance switchgear, dan standar dokumentasi inspeksi kelistrikan pabrik.',
		),
		array(
			'slug'             => 'pelatihan-5r-kaizen-dan-produktivitas-kerja',
			'judul'            => 'Implementasi 5R (Ringkas, Rapi, Resik, Rawat, Rajin) & Kaizen',
			'tipe'             => 'non-sertifikasi',
			'kategori'         => 'Manajemen Mutu',
			'metode'           => 'Offline',
			'metode_label'     => 'Tatap Muka (Offline)',
			'lokasi'           => 'Bandung',
			'tanggal'          => '29 Oktober 2026',
			'tanggal_sort'     => '2026-10-29',
			'gambar'           => $default_img,
			'badge_sertifikat' => 'Termasuk Sertifikat Pelatihan Resmi Fresh Consultant',
			'deskripsi'        => 'Transformasi area kerja lebih aman, tertata, dan efisien melalui audit 5R harian serta siklus perbaikan berkelanjutan Kaizen.',
		),
	);

	// Lengkapi field default untuk item yang tidak mendefinisikan ulang kurikulum/persyaratan/jadwal.
	foreach ( $items as &$item ) {
		if ( empty( $item['kurikulum'] ) ) {
			$item['kurikulum'] = array(
				array(
					'kelompok' => 'Kelompok Dasar',
					'materi'   => array(
						'Regulasi, Kebijakan, dan Standar K3 Terkait (2 JP)',
						'Konsep Dasar Manajemen Risiko di Tempat Kerja (2 JP)',
					),
				),
				array(
					'kelompok' => 'Kelompok Inti',
					'materi'   => array(
						'Identifikasi Bahaya dan Pengendalian Teknis ' . $item['kategori'] . ' (4 JP)',
						'Prosedur Kerja Aman, Inspeksi, dan Implementasi Lapangan (6 JP)',
						'Studi Kasus dan Simulasi Penanganan Kendala Operasional (4 JP)',
					),
				),
				array(
					'kelompok' => 'Kelompok Penunjang',
					'materi'   => array(
						'Evaluasi Pemahaman, Ujian Akhir, dan Rencana Tindak Lanjut (2 JP)',
					),
				),
			);
		}
		if ( empty( $item['persyaratan'] ) ) {
			$item['persyaratan'] = $default_persyaratan;
		}
		if ( empty( $item['fasilitas'] ) ) {
			$item['fasilitas'] = $default_fasilitas;
		}
		if ( empty( $item['training_method'] ) ) {
			$item['training_method'] = $default_methods;
		}
		if ( empty( $item['jadwal'] ) ) {
			$item['jadwal'] = array(
				array(
					'tanggal' => $item['tanggal'],
					'tempat'  => 'Online' === $item['metode'] ? 'Zoom Meeting Interactive' : 'Training Center Fresh Consultant',
					'kota'    => $item['lokasi'],
				),
			);
		}
	}
	unset( $item );

	return $items;
}

/**
 * Mengambil satu pelatihan berdasarkan slug, atau fallback ke pelatihan utama (TKBT Tingkat 2).
 *
 * @param string $slug Slug pelatihan dari query parameter.
 * @return array<string, mixed>
 */
function fc_get_pelatihan_by_slug( string $slug = '' ): array {
	$all = fc_get_all_pelatihan();

	if ( '' !== $slug ) {
		foreach ( $all as $item ) {
			if ( $item['slug'] === $slug ) {
				return $item;
			}
		}
	}

	return $all[0];
}

/**
 * Mengambil daftar pelatihan rekomendasi terkait (mengecualikan slug aktif).
 *
 * @param string $current_slug Slug pelatihan yang sedang dilihat.
 * @param int    $limit        Jumlah maksimal kartu rekomendasi.
 * @return array<int, array<string, mixed>>
 */
function fc_get_related_pelatihan( string $current_slug = '', int $limit = 3 ): array {
	$all     = fc_get_all_pelatihan();
	$related = array();

	foreach ( $all as $item ) {
		if ( $item['slug'] !== $current_slug ) {
			$related[] = $item;
		}
		if ( count( $related ) >= $limit ) {
			break;
		}
	}

	return $related;
}

/**
 * Mengekstrak opsi unik untuk dropdown filter katalog.
 *
 * @return array<string, array<int, string>>
 */
function fc_get_filter_options(): array {
	$all      = fc_get_all_pelatihan();
	$kategori = array();
	$metode   = array();
	$lokasi   = array();

	foreach ( $all as $item ) {
		$kategori[ $item['kategori'] ] = $item['kategori'];
		$metode[ $item['metode'] ]     = $item['metode'];
		$lokasi[ $item['lokasi'] ]     = $item['lokasi'];
	}

	ksort( $kategori );
	ksort( $metode );
	ksort( $lokasi );

	return array(
		'kategori' => array_values( $kategori ),
		'metode'   => array_values( $metode ),
		'lokasi'   => array_values( $lokasi ),
	);
}
