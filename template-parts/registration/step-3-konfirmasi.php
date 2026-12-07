<?php
/**
 * Sub-komponen Pendaftaran: Langkah 3 — Konfirmasi & Success State
 *
 * @package Fresh_Consultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$home_url = home_url( '/' );
?>
<div class="fc-reg-step" data-fc-step="3" data-fc-step-title="Konfirmasi Pendaftaran" hidden>
	<h3 class="fc-reg-step__heading" tabindex="-1" data-fc-step-heading>Konfirmasi Pendaftaran</h3>

	<div class="fc-reg-summary" aria-label="Ringkasan Data Pendaftaran">
		<dl class="fc-reg-summary__list">
			<div class="fc-reg-summary__row">
				<dt>Judul Pelatihan</dt>
				<dd data-fc-summary="judul_pelatihan">-</dd>
			</div>
			<div class="fc-reg-summary__row">
				<dt>Jumlah Peserta</dt>
				<dd data-fc-summary="jumlah_peserta">-</dd>
			</div>
			<div class="fc-reg-summary__row">
				<dt>Nama Perusahaan</dt>
				<dd data-fc-summary="nama_perusahaan">-</dd>
			</div>
			<div class="fc-reg-summary__row">
				<dt>Nama Lengkap</dt>
				<dd data-fc-summary="nama_lengkap">-</dd>
			</div>
			<div class="fc-reg-summary__row">
				<dt>Email &amp; No HP</dt>
				<dd data-fc-summary="kontak">-</dd>
			</div>
			<div class="fc-reg-summary__row">
				<dt>Metode &amp; Jadwal</dt>
				<dd data-fc-summary="jadwal_metode">-</dd>
			</div>
		</dl>
	</div>

	<div class="fc-reg-grid">
		<div class="fc-reg-field">
			<label class="fc-reg-field__label" for="fc-reg-catatan">
				Catatan Tambahan (Opsional)
			</label>
			<textarea
				id="fc-reg-catatan"
				class="fc-reg-field__input fc-reg-field__textarea"
				name="catatan"
				rows="3"
				placeholder="Tulis kebutuhan khusus, lokasi in-house, atau pertanyaan lainnya..."
			></textarea>
		</div>
	</div>

	<div class="fc-reg-consent">
		<label class="fc-reg-checkbox" for="fc-reg-persetujuan">
			<input id="fc-reg-persetujuan" type="checkbox" name="persetujuan" value="1" required>
			<span>
				Saya menyatakan data yang diisi sudah benar dan bersedia dihubungi oleh tim
				<strong>Fresh Consultant</strong> terkait penawaran serta jadwal pelatihan.
			</span>
		</label>
		<span class="fc-reg-field__error" data-fc-error-for="persetujuan" aria-live="polite"></span>
	</div>

	<div class="fc-reg-actions fc-reg-actions--between">
		<button type="button" class="fc-btn fc-btn--outline fc-btn--pill" data-fc-prev-step="2">
			<svg width="16" height="16" viewBox="0 0 20 20" fill="none" aria-hidden="true">
				<path d="M12.5 5L7.5 10L12.5 15" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
			</svg>
			<span>Kembali</span>
		</button>

		<button type="submit" class="fc-btn fc-btn--primary fc-btn--pill" data-fc-wizard-submit>
			Kirim Pendaftaran
		</button>
	</div>
</div>

<!-- State Sukses Setelah Pendaftaran Terkirim -->
<div class="fc-reg-success" data-fc-reg-success hidden>
	<div class="fc-reg-success__icon" aria-hidden="true">
		<svg width="32" height="32" viewBox="0 0 24 24" fill="none">
			<circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2"/>
			<path d="M8 12.2L10.8 15L16 9.5" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
		</svg>
	</div>
	<h3 class="fc-reg-success__title" tabindex="-1" data-fc-success-heading>Pendaftaran Berhasil Dikirim!</h3>
	<p class="fc-reg-success__desc">
		Terima kasih telah mendaftarkan kebutuhan pelatihan Anda di <span class="fc-reg-success__brand">Fresh Consultant</span>.
		Tim kami akan menghubungi Anda maksimal 1×24 jam kerja.
	</p>
	<p class="fc-reg-success__ref">
		Kode Referensi: <strong data-fc-ref-code>FC-2026-0000</strong>
	</p>
	<div class="fc-reg-success__actions">
		<a class="fc-btn fc-btn--primary fc-btn--pill fc-reg-success__btn-primary" href="<?php echo esc_url( $home_url ); ?>">
			Kembali ke Katalog Pelatihan
		</a>
		<button type="button" class="fc-btn fc-btn--pill fc-reg-success__btn-secondary" data-fc-reset-wizard>
			Daftarkan Pelatihan Lain
		</button>
	</div>
</div>
