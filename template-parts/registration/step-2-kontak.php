<?php
/**
 * Sub-komponen Pendaftaran: Langkah 2 — Data Kontak & Jadwal
 *
 * @package Fresh_Consultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Generate 12 bulan ke depan dalam Bahasa Indonesia untuk dropdown Rencana Jadwal.
$fc_indonesian_months = array(
	1  => 'Januari',
	2  => 'Februari',
	3  => 'Maret',
	4  => 'April',
	5  => 'Mei',
	6  => 'Juni',
	7  => 'Juli',
	8  => 'Agustus',
	9  => 'September',
	10 => 'Oktober',
	11 => 'November',
	12 => 'Desember',
);
$fc_schedule_months   = array();
$fc_base_year         = (int) gmdate( 'Y' );
$fc_base_month        = (int) gmdate( 'n' );

for ( $m = 0; $m < 12; $m++ ) {
	$month_num              = ( ( $fc_base_month - 1 + $m ) % 12 ) + 1;
	$year_num               = $fc_base_year + intdiv( $fc_base_month - 1 + $m, 12 );
	$fc_schedule_months[]   = $fc_indonesian_months[ $month_num ] . ' ' . $year_num;
}
?>
<div class="fc-reg-step" data-fc-step="2" data-fc-step-title="Data Kontak &amp; Jadwal" hidden>
	<h3 class="fc-reg-step__heading" tabindex="-1" data-fc-step-heading>Data Kontak &amp; Jadwal</h3>

	<div class="fc-reg-grid fc-reg-grid--2col">
		<div class="fc-reg-field">
			<label class="fc-reg-field__label" for="fc-reg-nama">
				Nama Lengkap <span class="fc-reg-field__req" aria-hidden="true">*</span>
			</label>
			<input
				id="fc-reg-nama"
				class="fc-reg-field__input"
				type="text"
				name="nama_lengkap"
				placeholder="Masukan nama lengkap Anda"
				required
				autocomplete="name"
			>
			<span class="fc-reg-field__error" data-fc-error-for="nama_lengkap" aria-live="polite"></span>
		</div>

		<div class="fc-reg-field">
			<label class="fc-reg-field__label" for="fc-reg-jabatan">
				Jabatan / Divisi
			</label>
			<input
				id="fc-reg-jabatan"
				class="fc-reg-field__input"
				type="text"
				name="jabatan"
				placeholder="Contoh : HSE Officer / HRD"
				autocomplete="organization-title"
			>
		</div>
	</div>

	<div class="fc-reg-grid fc-reg-grid--2col">
		<div class="fc-reg-field">
			<label class="fc-reg-field__label" for="fc-reg-email">
				Email <span class="fc-reg-field__req" aria-hidden="true">*</span>
			</label>
			<input
				id="fc-reg-email"
				class="fc-reg-field__input"
				type="email"
				name="email"
				placeholder="nama@perusahaan.com"
				required
				autocomplete="email"
			>
			<span class="fc-reg-field__error" data-fc-error-for="email" aria-live="polite"></span>
		</div>

		<div class="fc-reg-field">
			<label class="fc-reg-field__label" for="fc-reg-phone">
				No HP / WhatsApp <span class="fc-reg-field__req" aria-hidden="true">*</span>
			</label>
			<input
				id="fc-reg-phone"
				class="fc-reg-field__input"
				type="tel"
				inputmode="numeric"
				name="no_hp"
				placeholder="Contoh : 081234567890"
				required
				autocomplete="tel"
			>
			<span class="fc-reg-field__error" data-fc-error-for="no_hp" aria-live="polite"></span>
		</div>
	</div>

	<div class="fc-reg-grid fc-reg-grid--2col">
		<div class="fc-reg-field">
			<label class="fc-reg-field__label" for="fc-reg-metode">
				Metode Pelatihan <span class="fc-reg-field__req" aria-hidden="true">*</span>
			</label>
			<select id="fc-reg-metode" class="fc-reg-field__input fc-reg-field__select" name="metode_pelatihan" required>
				<option value="">Pilih metode pelatihan</option>
				<option value="Online">Online</option>
				<option value="Tatap Muka (Offline)">Tatap Muka (Offline)</option>
				<option value="In-House Training">In-House Training</option>
			</select>
			<span class="fc-reg-field__error" data-fc-error-for="metode_pelatihan" aria-live="polite"></span>
		</div>

		<div class="fc-reg-field">
			<label class="fc-reg-field__label" for="fc-reg-jadwal">
				Rencana Jadwal / Bulan
			</label>
			<select id="fc-reg-jadwal" class="fc-reg-field__input fc-reg-field__select" name="rencana_jadwal">
				<option value="">Pilih rencana jadwal / bulan</option>
				<option value="Fleksibel / Menyesuaikan Jadwal Batch">Fleksibel / Menyesuaikan Jadwal Batch</option>
				<?php foreach ( $fc_schedule_months as $month_label ) : ?>
					<option value="<?php echo esc_attr( $month_label ); ?>"><?php echo esc_html( $month_label ); ?></option>
				<?php endforeach; ?>
			</select>
		</div>
	</div>

	<div class="fc-reg-actions fc-reg-actions--between">
		<button type="button" class="fc-btn fc-btn--outline fc-btn--pill" data-fc-prev-step="1">
			<svg width="16" height="16" viewBox="0 0 20 20" fill="none" aria-hidden="true">
				<path d="M12.5 5L7.5 10L12.5 15" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
			</svg>
			<span>Kembali</span>
		</button>

		<button type="button" class="fc-btn fc-btn--primary fc-btn--pill fc-reg-btn-next" data-fc-next-step="3">
			<span>Selanjutnya</span>
			<svg width="16" height="16" viewBox="0 0 20 20" fill="none" aria-hidden="true">
				<path d="M7.5 5L12.5 10L7.5 15" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
			</svg>
		</button>
	</div>
</div>
