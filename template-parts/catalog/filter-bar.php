<?php
/**
 * Sub-komponen Katalog: Pencarian, 5 Dropdown Filter, Reset & Empty State Global
 *
 * @package Fresh_Consultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$filter_options = isset( $args['filter_options'] ) && is_array( $args['filter_options'] ) ? $args['filter_options'] : fc_get_filter_options();
$initial_query  = isset( $args['initial_query'] ) ? (string) $args['initial_query'] : '';
?>
<!-- Pencarian & Filter Multi-Kriteria -->
<section class="fc-catalog-controls" aria-label="Pencarian dan Filter Pelatihan">
	<div class="fc-container">
		<form class="fc-filter-form" role="search" data-fc-catalog-form>
			<div class="fc-search-row">
				<div class="fc-search-field">
					<svg class="fc-search-field__icon" width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
						<circle cx="11" cy="11" r="7" stroke="currentColor" stroke-width="2"/>
						<path d="M20 20L16.2 16.2" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
					</svg>
					<label class="fc-sr-only" for="fc-catalog-search">Cari pelatihan atau kompetensi</label>
					<input
						id="fc-catalog-search"
						class="fc-search-field__input"
						type="search"
						name="q"
						value="<?php echo esc_attr( $initial_query ); ?>"
						placeholder="Cari pelatihan atau kompetensi..."
						autocomplete="off"
						data-fc-filter-search
					>
				</div>
				<button type="submit" class="fc-btn fc-btn--primary fc-btn--pill fc-search-row__submit">
					Cari Pelatihan
				</button>
			</div>

			<div class="fc-filter-row">
				<div class="fc-select-pill">
					<label class="fc-sr-only" for="fc-filter-kategori">Filter Kategori</label>
					<select id="fc-filter-kategori" class="fc-select-pill__control" data-fc-filter-select="kategori">
						<option value="">Kategori</option>
						<?php foreach ( $filter_options['kategori'] as $opt ) : ?>
							<option value="<?php echo esc_attr( $opt ); ?>"><?php echo esc_html( $opt ); ?></option>
						<?php endforeach; ?>
					</select>
				</div>

				<div class="fc-select-pill">
					<label class="fc-sr-only" for="fc-filter-metode">Filter Metode</label>
					<select id="fc-filter-metode" class="fc-select-pill__control" data-fc-filter-select="metode">
						<option value="">Metode</option>
						<?php foreach ( $filter_options['metode'] as $opt ) : ?>
							<option value="<?php echo esc_attr( $opt ); ?>"><?php echo esc_html( $opt ); ?></option>
						<?php endforeach; ?>
					</select>
				</div>

				<div class="fc-select-pill">
					<label class="fc-sr-only" for="fc-filter-sertifikasi">Filter Sertifikasi</label>
					<select id="fc-filter-sertifikasi" class="fc-select-pill__control" data-fc-filter-select="tipe">
						<option value="">Sertifikasi</option>
						<option value="sertifikasi">Sertifikasi</option>
						<option value="non-sertifikasi">Non Sertifikasi</option>
					</select>
				</div>

				<div class="fc-select-pill">
					<label class="fc-sr-only" for="fc-filter-lokasi">Filter Lokasi</label>
					<select id="fc-filter-lokasi" class="fc-select-pill__control" data-fc-filter-select="lokasi">
						<option value="">Lokasi</option>
						<?php foreach ( $filter_options['lokasi'] as $opt ) : ?>
							<option value="<?php echo esc_attr( $opt ); ?>"><?php echo esc_html( $opt ); ?></option>
						<?php endforeach; ?>
					</select>
				</div>

				<div class="fc-select-pill">
					<label class="fc-sr-only" for="fc-filter-sort">Urutkan Pelatihan</label>
					<select id="fc-filter-sort" class="fc-select-pill__control" data-fc-filter-sort>
						<option value="default">Urutkan</option>
						<option value="date-asc">Tanggal Terdekat</option>
						<option value="title-asc">Nama A – Z</option>
						<option value="title-desc">Nama Z – A</option>
					</select>
				</div>

				<button type="button" class="fc-filter-reset" data-fc-filter-reset hidden>
					Reset Filter
				</button>
			</div>
		</form>
	</div>
</section>

<!-- Empty State Global saat Pencarian / Filter Tidak Menemukan Hasil -->
<section class="fc-catalog-empty" data-fc-catalog-empty hidden>
	<div class="fc-container">
		<div class="fc-empty-card">
			<div class="fc-empty-card__icon" aria-hidden="true">
				<svg width="32" height="32" viewBox="0 0 24 24" fill="none">
					<circle cx="11" cy="11" r="7" stroke="currentColor" stroke-width="1.8"/>
					<path d="M20 20L16.2 16.2" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
				</svg>
			</div>
			<h2 class="fc-empty-card__title">Pelatihan tidak ditemukan</h2>
			<p class="fc-empty-card__desc">
				Coba gunakan kata kunci lain atau ubah kombinasi filter kategori, metode, dan lokasi.
			</p>
			<button type="button" class="fc-btn fc-btn--primary fc-btn--pill" data-fc-filter-reset>
				Tampilkan Semua Pelatihan
			</button>
		</div>
	</div>
</section>
