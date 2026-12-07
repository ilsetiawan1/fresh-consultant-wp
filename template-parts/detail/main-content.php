<?php
/**
 * Sub-komponen Detail Pelatihan: Kolom Kiri (6 Seksi Konten Utama)
 *
 * Mencakup:
 * 1. Tentang Pelatihan (#overview)
 * 2. Modul yang Dipelajari — Accordion (#kurikulum)
 * 3. Persyaratan Peserta (#persyaratan)
 * 4. Fasilitas (#fasilitas)
 * 5. Training Method (#training-method)
 * 6. Jadwal Pelatihan Tersedia — Tabel Responsif (#jadwal)
 *
 * @package Fresh_Consultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$pelatihan = isset( $args['pelatihan'] ) && is_array( $args['pelatihan'] ) ? $args['pelatihan'] : fc_get_pelatihan_by_slug();
$kurikulum = isset( $pelatihan['kurikulum'] ) && is_array( $pelatihan['kurikulum'] ) ? $pelatihan['kurikulum'] : array();
$syarat    = isset( $pelatihan['persyaratan'] ) && is_array( $pelatihan['persyaratan'] ) ? $pelatihan['persyaratan'] : array();
$fasilitas = isset( $pelatihan['fasilitas'] ) && is_array( $pelatihan['fasilitas'] ) ? $pelatihan['fasilitas'] : array();
$methods   = isset( $pelatihan['training_method'] ) && is_array( $pelatihan['training_method'] ) ? $pelatihan['training_method'] : array();
$jadwal    = isset( $pelatihan['jadwal'] ) && is_array( $pelatihan['jadwal'] ) ? $pelatihan['jadwal'] : array();
?>
<div class="fc-detail-main">
	<!-- 1. Overview / Tentang Pelatihan -->
	<section class="fc-detail-section" id="overview" data-fc-spy-section="overview">
		<h2 class="fc-detail-section__title">Tentang Pelatihan</h2>
		<div class="fc-detail-overview__text">
			<p><?php echo esc_html( (string) $pelatihan['deskripsi'] ); ?></p>
		</div>
	</section>

	<!-- 2. Kurikulum / Modul yang Dipelajari (Accordion Interaktif) -->
	<section class="fc-detail-section" id="kurikulum" data-fc-spy-section="kurikulum">
		<h2 class="fc-detail-section__title">Modul yang Dipelajari</h2>

		<div class="fc-accordion-list" data-fc-accordion-group>
			<?php foreach ( $kurikulum as $index => $group ) : ?>
				<?php
				$panel_id = 'fc-modul-panel-' . ( $index + 1 );
				$materi   = isset( $group['materi'] ) && is_array( $group['materi'] ) ? $group['materi'] : array();
				?>
				<div class="fc-accordion is-open" data-fc-accordion>
					<h3 class="fc-accordion__heading">
						<button
							type="button"
							class="fc-accordion__trigger"
							aria-expanded="true"
							aria-controls="<?php echo esc_attr( $panel_id ); ?>"
							data-fc-accordion-trigger
						>
							<span class="fc-accordion__title"><?php echo esc_html( (string) $group['kelompok'] ); ?></span>
							<svg class="fc-accordion__chevron" width="18" height="18" viewBox="0 0 20 20" fill="none" aria-hidden="true">
								<path d="M5 12.5L10 7.5L15 12.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
							</svg>
						</button>
					</h3>

					<div class="fc-accordion__panel" id="<?php echo esc_attr( $panel_id ); ?>" data-fc-accordion-panel>
						<ul class="fc-detail-check-list fc-detail-check-list--inside">
							<?php foreach ( $materi as $item_materi ) : ?>
								<li class="fc-detail-check-list__item">
									<span class="fc-detail-check-list__icon" aria-hidden="true">
										<svg width="16" height="16" viewBox="0 0 24 24" fill="none">
											<rect x="4" y="3" width="16" height="18" rx="2.5" stroke="currentColor" stroke-width="1.7"/>
											<path d="M8 8H16M8 12H16M8 16H12.5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
										</svg>
									</span>
									<span><?php echo esc_html( (string) $item_materi ); ?></span>
								</li>
							<?php endforeach; ?>
						</ul>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</section>

	<!-- 3. Persyaratan Peserta -->
	<section class="fc-detail-section" id="persyaratan" data-fc-spy-section="persyaratan">
		<h2 class="fc-detail-section__title">Persyaratan Peserta</h2>
		<div class="fc-detail-box">
			<ul class="fc-detail-check-list">
				<?php foreach ( $syarat as $item_syarat ) : ?>
					<li class="fc-detail-check-list__item">
						<span class="fc-detail-check-list__icon" aria-hidden="true">
							<svg width="16" height="16" viewBox="0 0 24 24" fill="none">
								<circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.75"/>
								<path d="M8.5 12.2L10.8 14.5L15.5 9.8" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
							</svg>
						</span>
						<span><?php echo esc_html( (string) $item_syarat ); ?></span>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	</section>

	<!-- 4. Fasilitas -->
	<section class="fc-detail-section" id="fasilitas" data-fc-spy-section="fasilitas">
		<h2 class="fc-detail-section__title">Fasilitas</h2>
		<div class="fc-detail-box">
			<ul class="fc-detail-check-list">
				<?php foreach ( $fasilitas as $item_fasilitas ) : ?>
					<li class="fc-detail-check-list__item">
						<span class="fc-detail-check-list__icon" aria-hidden="true">
							<svg width="16" height="16" viewBox="0 0 24 24" fill="none">
								<circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.75"/>
								<path d="M8.5 12.2L10.8 14.5L15.5 9.8" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
							</svg>
						</span>
						<span><?php echo esc_html( (string) $item_fasilitas ); ?></span>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	</section>

	<!-- 5. Training Method -->
	<section class="fc-detail-section" id="training-method" data-fc-spy-section="training-method">
		<h2 class="fc-detail-section__title">Training Method</h2>
		<div class="fc-detail-box">
			<ul class="fc-detail-check-list">
				<?php foreach ( $methods as $item_method ) : ?>
					<li class="fc-detail-check-list__item">
						<span class="fc-detail-check-list__icon" aria-hidden="true">
							<svg width="16" height="16" viewBox="0 0 24 24" fill="none">
								<circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.75"/>
								<path d="M8.5 12.2L10.8 14.5L15.5 9.8" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
							</svg>
						</span>
						<span><?php echo esc_html( (string) $item_method ); ?></span>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	</section>

	<!-- 6. Jadwal Pelatihan Tersedia -->
	<section class="fc-detail-section" id="jadwal" data-fc-spy-section="jadwal">
		<h2 class="fc-detail-section__title">Jadwal Pelatihan Tersedia</h2>
		<div class="fc-table-responsive">
			<table class="fc-schedule-table">
				<thead>
					<tr>
						<th scope="col">Tanggal</th>
						<th scope="col">Tempat</th>
						<th scope="col">Kota</th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ( $jadwal as $row ) : ?>
						<tr>
							<td><?php echo esc_html( (string) $row['tanggal'] ); ?></td>
							<td><?php echo esc_html( (string) $row['tempat'] ); ?></td>
							<td><?php echo esc_html( (string) $row['kota'] ); ?></td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
	</section>
</div>
