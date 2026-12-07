<?php
/**
 * Sub-komponen Pendaftaran: Langkah 1 — Informasi / Kebutuhan Pelatihan
 *
 * @package Fresh_Consultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$prefill_title = isset( $args['prefill_title'] ) ? (string) $args['prefill_title'] : '';
$all_titles    = isset( $args['all_titles'] ) && is_array( $args['all_titles'] ) ? $args['all_titles'] : array();
?>
<div class="fc-reg-step is-active" data-fc-step="1" data-fc-step-title="Kebutuhan Pelatihan">
	<h3 class="fc-reg-step__heading" tabindex="-1" data-fc-step-heading>Informasi Pelatihan</h3>

	<div class="fc-reg-grid fc-reg-grid--2col">
		<div class="fc-reg-field">
			<label class="fc-reg-field__label" for="fc-reg-judul">
				Judul Pelatihan <span class="fc-reg-field__req" aria-hidden="true">*</span>
			</label>
			<div class="fc-combobox" data-fc-combobox>
				<input
					id="fc-reg-judul"
					class="fc-reg-field__input"
					type="text"
					name="judul_pelatihan"
					value="<?php echo esc_attr( $prefill_title ); ?>"
					placeholder="Masukan atau pilih judul pelatihan"
					role="combobox"
					aria-autocomplete="list"
					aria-expanded="false"
					aria-controls="fc-judul-listbox"
					required
					autocomplete="off"
					data-fc-combobox-input
				>
				<ul id="fc-judul-listbox" class="fc-combobox__list" role="listbox" hidden data-fc-combobox-list>
					<?php foreach ( $all_titles as $idx => $title_opt ) : ?>
						<li
							id="fc-judul-opt-<?php echo esc_attr( (string) $idx ); ?>"
							class="fc-combobox__option"
							role="option"
							aria-selected="false"
							data-fc-combobox-option
							data-value="<?php echo esc_attr( $title_opt ); ?>"
						>
							<?php echo esc_html( $title_opt ); ?>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
			<span class="fc-reg-field__error" data-fc-error-for="judul_pelatihan" aria-live="polite"></span>
		</div>

		<div class="fc-reg-field">
			<label class="fc-reg-field__label" for="fc-reg-peserta">
				Jumlah Peserta <span class="fc-reg-field__req" aria-hidden="true">*</span>
			</label>
			<input
				id="fc-reg-peserta"
				class="fc-reg-field__input"
				type="number"
				name="jumlah_peserta"
				min="1"
				max="500"
				placeholder="Contoh : 10 Peserta"
				required
			>
			<span class="fc-reg-field__error" data-fc-error-for="jumlah_peserta" aria-live="polite"></span>
		</div>
	</div>

	<div class="fc-reg-grid">
		<div class="fc-reg-field">
			<label class="fc-reg-field__label" for="fc-reg-perusahaan">
				Nama Perusahaan <span class="fc-reg-field__req" aria-hidden="true">*</span>
			</label>
			<input
				id="fc-reg-perusahaan"
				class="fc-reg-field__input"
				type="text"
				name="nama_perusahaan"
				placeholder="Masukan nama perusahaan"
				required
				autocomplete="organization"
			>
			<span class="fc-reg-field__error" data-fc-error-for="nama_perusahaan" aria-live="polite"></span>
		</div>
	</div>

	<div class="fc-reg-actions fc-reg-actions--end">
		<button type="button" class="fc-btn fc-btn--primary fc-btn--pill fc-reg-btn-next" data-fc-next-step="2">
			<span>Selanjutnya</span>
			<svg width="16" height="16" viewBox="0 0 20 20" fill="none" aria-hidden="true">
				<path d="M7.5 5L12.5 10L7.5 15" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
			</svg>
		</button>
	</div>
</div>
