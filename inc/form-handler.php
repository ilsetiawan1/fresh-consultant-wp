<?php
/**
 * Server-Side AJAX Form Handler — Fresh Consultant WordPress Theme
 *
 * Melayani pengiriman form pendaftaran dari:
 * - Form Sidebar Halaman Detail (`form_source = detail-sidebar`)
 * - Form Multi-Step Wizard Pendaftaran (`form_source = registration-wizard`)
 *
 * Seluruh validasi menggunakan fungsi bawaan PHP/WordPress & loop karakter murni (0% RegEx).
 *
 * @package Fresh_Consultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Mengembalikan pesan error validasi nomor HP / WhatsApp Indonesia tanpa RegEx (string kosong jika valid).
 *
 * @param string $raw Nomor HP mentah dari input.
 * @return string
 */
function fc_get_phone_validation_error( string $raw ): string {
	$trimmed = trim( $raw );
	$length  = strlen( $trimmed );

	if ( '' === $trimmed ) {
		return 'Kolom ini wajib diisi.';
	}

	for ( $i = 0; $i < $length; $i++ ) {
		$ch = $trimmed[ $i ];
		if ( $ch < '0' || $ch > '9' ) {
			return 'Wajib angka (contoh: 081234567890)';
		}
	}

	if ( $length < 9 || $length > 15 ) {
		return 'Nomor tidak valid (contoh: 081234567890)';
	}

	if ( ! str_starts_with( $trimmed, '08' ) && ! str_starts_with( $trimmed, '628' ) ) {
		return 'Nomor tidak valid (contoh: 081234567890)';
	}

	return '';
}

/**
 * Validasi nomor HP / WhatsApp Indonesia tanpa RegEx.
 * Hanya menerima digit angka murni 0-9 (9–15 digit) diawali 08 atau 628 (menolak '+' atau simbol).
 *
 * @param string $raw Nomor HP mentah dari input.
 * @return bool
 */
function fc_is_valid_indonesian_phone( string $raw ): bool {
	return '' === fc_get_phone_validation_error( $raw );
}

/**
 * Sanitasi dan validasi payload pendaftaran dari kedua sumber form.
 *
 * @param array<string, mixed> $raw_post Array mentah (biasanya $_POST).
 * @return array{valid: bool, data: array<string, mixed>, errors: array<string, string>}
 */
function fc_validate_registration_payload( array $raw_post ): array {
	$get_text = static function ( string $key ) use ( $raw_post ): string {
		if ( ! isset( $raw_post[ $key ] ) ) {
			return '';
		}
		return sanitize_text_field( wp_unslash( (string) $raw_post[ $key ] ) );
	};

	$get_textarea = static function ( string $key ) use ( $raw_post ): string {
		if ( ! isset( $raw_post[ $key ] ) ) {
			return '';
		}
		return sanitize_textarea_field( wp_unslash( (string) $raw_post[ $key ] ) );
	};

	$source          = $get_text( 'form_source' );
	$source          = in_array( $source, array( 'detail-sidebar', 'registration-wizard' ), true ) ? $source : 'registration-wizard';
	$judul_pelatihan = $get_text( 'judul_pelatihan' );
	$nama_perusahaan = $get_text( 'nama_perusahaan' );
	$nama_lengkap    = $get_text( 'nama_lengkap' );
	$jabatan         = $get_text( 'jabatan' );
	$email           = isset( $raw_post['email'] ) ? sanitize_email( wp_unslash( (string) $raw_post['email'] ) ) : '';
	$no_hp           = $get_text( 'no_hp' );
	$metode          = $get_text( 'metode_pelatihan' );
	$rencana_jadwal  = $get_text( 'rencana_jadwal' );
	$pesan           = $get_textarea( 'pesan' );
	$catatan         = $get_textarea( 'catatan' );
	$jumlah_peserta  = isset( $raw_post['jumlah_peserta'] ) ? absint( wp_unslash( (string) $raw_post['jumlah_peserta'] ) ) : 0;
	$persetujuan     = isset( $raw_post['persetujuan'] ) ? $get_text( 'persetujuan' ) : '';

	$errors = array();

	// Field wajib bersama
	if ( '' === $judul_pelatihan ) {
		$errors['judul_pelatihan'] = 'Judul pelatihan wajib diisi.';
	}

	if ( '' === $nama_perusahaan ) {
		$errors['nama_perusahaan'] = 'Nama perusahaan wajib diisi.';
	}

	if ( '' === $nama_lengkap ) {
		$errors['nama_lengkap'] = 'Nama lengkap wajib diisi.';
	}

	if ( '' === $email || ! is_email( $email ) ) {
		$errors['email'] = 'Format email tidak valid (contoh: nama@perusahaan.com).';
	}

	$phone_error = fc_get_phone_validation_error( $no_hp );
	if ( '' !== $phone_error ) {
		$errors['no_hp'] = $phone_error;
	}

	// Validasi spesifik sumber form (pesan pada detail-sidebar bersifat opsional)
	if ( 'detail-sidebar' !== $source ) {
		if ( $jumlah_peserta < 1 ) {
			$errors['jumlah_peserta'] = 'Jumlah peserta minimal 1 orang.';
		}

		$allowed_metode = array( 'Online', 'Tatap Muka (Offline)', 'In-House Training' );
		if ( '' === $metode || ! in_array( $metode, $allowed_metode, true ) ) {
			$errors['metode_pelatihan'] = 'Silakan pilih metode pelatihan yang tersedia.';
		}

		if ( '1' !== $persetujuan && 'on' !== $persetujuan && 'true' !== $persetujuan ) {
			$errors['persetujuan'] = 'Anda wajib menyetujui konfirmasi kebenaran data.';
		}
	}

	$data = array(
		'form_source'      => $source,
		'judul_pelatihan'  => $judul_pelatihan,
		'jumlah_peserta'   => $jumlah_peserta,
		'nama_perusahaan'  => $nama_perusahaan,
		'nama_lengkap'     => $nama_lengkap,
		'jabatan'          => $jabatan,
		'email'            => $email,
		'no_hp'            => $no_hp,
		'metode_pelatihan' => $metode,
		'rencana_jadwal'   => $rencana_jadwal,
		'pesan'            => 'detail-sidebar' === $source ? $pesan : $catatan,
	);

	return array(
		'valid'  => empty( $errors ),
		'data'   => $data,
		'errors' => $errors,
	);
}

/**
 * Endpoint WordPress AJAX untuk pendaftaran pelatihan.
 */
function fc_handle_ajax_registration(): void {
	if ( ! check_ajax_referer( 'fc_form_nonce', 'nonce', false ) ) {
		wp_send_json_error(
			array(
				'message' => 'Sesi keamanan tidak valid atau kedaluwarsa. Silakan muat ulang halaman.',
			),
			403
		);
	}

	$result = fc_validate_registration_payload( $_POST );

	if ( ! $result['valid'] ) {
		wp_send_json_error(
			array(
				'message'      => 'Mohon periksa kembali data yang Anda masukkan.',
				'field_errors' => $result['errors'],
			),
			422
		);
	}

	$ref_code = 'FC-' . gmdate( 'Ymd' ) . '-' . str_pad( (string) wp_rand( 1000, 9999 ), 4, '0', STR_PAD_LEFT );
	$record   = array_merge(
		$result['data'],
		array(
			'reference_code' => $ref_code,
			'submitted_at'   => current_time( 'mysql' ),
		)
	);

	// Simpan ringkasan submission terakhir ke transient ringan sebagai simulasi pencatatan server.
	set_transient( 'fc_last_registration_submission', $record, DAY_IN_SECONDS );

	wp_send_json_success(
		array(
			'message'        => 'Pendaftaran berhasil diterima dengan kode referensi ' . $ref_code . '. Tim Fresh Consultant akan segera menghubungi Anda.',
			'reference_code' => $ref_code,
			'submission'     => array(
				'judul_pelatihan' => $record['judul_pelatihan'],
				'nama_perusahaan' => $record['nama_perusahaan'],
				'nama_lengkap'    => $record['nama_lengkap'],
				'email'           => $record['email'],
			),
		)
	);
}
add_action( 'wp_ajax_fc_submit_registration', 'fc_handle_ajax_registration' );
add_action( 'wp_ajax_nopriv_fc_submit_registration', 'fc_handle_ajax_registration' );
