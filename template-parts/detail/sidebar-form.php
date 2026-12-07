<?php
/**
 * Sub-komponen Detail Pelatihan: Sticky Sidebar Form Pendaftaran Cepat
 *
 * @package Fresh_Consultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$pelatihan = isset( $args['pelatihan'] ) && is_array( $args['pelatihan'] ) ? $args['pelatihan'] : fc_get_pelatihan_by_slug();
?>
<aside class="fc-detail-sidebar" aria-label="Form Pendaftaran Cepat">
	<div class="fc-sidebar-card">
		<form class="fc-quick-form" method="post" novalidate data-fc-sidebar-form>
			<input type="hidden" name="form_source" value="detail-sidebar">
			<input type="hidden" name="pelatihan_slug" value="<?php echo esc_attr( (string) $pelatihan['slug'] ); ?>">

			<div class="fc-field">
				<label class="fc-field__label" for="fc-sidebar-nama">
					Nama Lengkap <span class="fc-field__req" aria-hidden="true">*</span>
				</label>
				<input
					id="fc-sidebar-nama"
					class="fc-field__input"
					type="text"
					name="nama_lengkap"
					placeholder="Masukan nama lengkap Anda"
					required
					autocomplete="name"
				>
				<span class="fc-field__error" data-fc-error-for="nama_lengkap" aria-live="polite"></span>
			</div>

			<div class="fc-field">
				<label class="fc-field__label" for="fc-sidebar-perusahaan">
					Nama Perusahaan <span class="fc-field__req" aria-hidden="true">*</span>
				</label>
				<input
					id="fc-sidebar-perusahaan"
					class="fc-field__input"
					type="text"
					name="nama_perusahaan"
					placeholder="Masukan nama perusahaan"
					required
					autocomplete="organization"
				>
				<span class="fc-field__error" data-fc-error-for="nama_perusahaan" aria-live="polite"></span>
			</div>

			<div class="fc-field">
				<label class="fc-field__label" for="fc-sidebar-email">
					Email <span class="fc-field__req" aria-hidden="true">*</span>
				</label>
				<input
					id="fc-sidebar-email"
					class="fc-field__input"
					type="email"
					name="email"
					placeholder="Masukan email Anda"
					required
					autocomplete="email"
				>
				<span class="fc-field__error" data-fc-error-for="email" aria-live="polite"></span>
			</div>

			<div class="fc-field">
				<label class="fc-field__label" for="fc-sidebar-phone">
					No Hp <span class="fc-field__req" aria-hidden="true">*</span>
				</label>
				<input
					id="fc-sidebar-phone"
					class="fc-field__input"
					type="tel"
					inputmode="numeric"
					name="no_hp"
					placeholder="Contoh : 081234567890"
					required
					autocomplete="tel"
				>
				<span class="fc-field__error" data-fc-error-for="no_hp" aria-live="polite"></span>
			</div>

			<div class="fc-field">
				<label class="fc-field__label" for="fc-sidebar-judul">
					Judul Pelatihan <span class="fc-field__req" aria-hidden="true">*</span>
				</label>
				<input
					id="fc-sidebar-judul"
					class="fc-field__input"
					type="text"
					name="judul_pelatihan"
					value="<?php echo esc_attr( (string) $pelatihan['judul'] ); ?>"
					placeholder="Masukan judul pelatihan"
					required
				>
				<span class="fc-field__error" data-fc-error-for="judul_pelatihan" aria-live="polite"></span>
			</div>

			<div class="fc-field">
				<label class="fc-field__label" for="fc-sidebar-pesan">
					Pesan <span class="fc-field__req" aria-hidden="true">*</span>
				</label>
				<textarea
					id="fc-sidebar-pesan"
					class="fc-field__input fc-field__textarea"
					name="pesan"
					rows="3"
					placeholder="Tulis pesan Anda"
					required
				></textarea>
				<span class="fc-field__error" data-fc-error-for="pesan" aria-live="polite"></span>
			</div>

			<button type="submit" class="fc-btn fc-btn--primary fc-btn--pill fc-btn--block fc-quick-form__submit" data-fc-submit-btn>
				Daftar Pelatihan Sekarang
			</button>
		</form>
	</div>
</aside>
