<?php
/**
 * Sub-komponen Detail Pelatihan: Hero 2 Kolom & Info Strip 3 Kolom
 *
 * @package Fresh_Consultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$pelatihan       = isset( $args['pelatihan'] ) && is_array( $args['pelatihan'] ) ? $args['pelatihan'] : fc_get_pelatihan_by_slug();
$pendaftaran_url = isset( $args['pendaftaran_url'] ) ? (string) $args['pendaftaran_url'] : fc_get_pendaftaran_url( (string) $pelatihan['slug'] );
?>
<!-- Hero Detail 2 Kolom -->
<section class="fc-detail-hero">
	<div class="fc-container fc-detail-hero__grid">
		<div class="fc-detail-hero__content">
			<h1 class="fc-detail-hero__title">
				<?php echo esc_html( (string) $pelatihan['judul'] ); ?>
			</h1>

			<?php if ( ! empty( $pelatihan['badge_sertifikat'] ) ) : ?>
				<div class="fc-detail-cert-banner">
					<svg class="fc-detail-cert-banner__icon" width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
						<path d="M12 2L4 5.5V11.2C4 16.4 7.4 21.1 12 22.5C16.6 21.1 20 16.4 20 11.2V5.5L12 2Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
						<path d="M9 12L11 14L15.5 9.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
					</svg>
					<span><?php echo esc_html( (string) $pelatihan['badge_sertifikat'] ); ?></span>
				</div>
			<?php endif; ?>

			<div class="fc-detail-hero__actions">
				<a class="fc-btn fc-btn--primary fc-btn--pill fc-detail-hero__cta" href="<?php echo esc_url( $pendaftaran_url ); ?>">
					Daftar Pelatihan Sekarang
				</a>
			</div>
		</div>

		<div class="fc-detail-hero__media">
			<img
				class="fc-detail-hero__img"
				src="<?php echo esc_url( (string) $pelatihan['gambar'] ); ?>"
				alt="<?php echo esc_attr( (string) $pelatihan['judul'] ); ?>"
				width="560"
				height="360"
			>
		</div>
	</div>
</section>

<!-- Info Strip 3 Kolom: Tanggal, Metode, Lokasi -->
<section class="fc-detail-meta-strip" aria-label="Ringkasan Pelaksanaan Pelatihan">
	<div class="fc-container">
		<div class="fc-detail-meta-grid">
			<div class="fc-detail-meta-item">
				<span class="fc-detail-meta-item__icon" aria-hidden="true">
					<svg width="20" height="20" viewBox="0 0 24 24" fill="none">
						<rect x="3" y="5" width="18" height="16" rx="2.5" stroke="currentColor" stroke-width="1.75"/>
						<path d="M16 3V7M8 3V7M3 10H21" stroke="currentColor" stroke-width="1.75" stroke-linecap="round"/>
					</svg>
				</span>
				<span class="fc-detail-meta-item__text"><?php echo esc_html( (string) $pelatihan['tanggal'] ); ?></span>
			</div>

			<div class="fc-detail-meta-item">
				<span class="fc-detail-meta-item__icon" aria-hidden="true">
					<svg width="20" height="20" viewBox="0 0 24 24" fill="none">
						<rect x="3" y="4" width="18" height="12" rx="2" stroke="currentColor" stroke-width="1.75"/>
						<path d="M8 20H16M12 16V20" stroke="currentColor" stroke-width="1.75" stroke-linecap="round"/>
					</svg>
				</span>
				<span class="fc-detail-meta-item__text"><?php echo esc_html( (string) $pelatihan['metode_label'] ); ?></span>
			</div>

			<div class="fc-detail-meta-item">
				<span class="fc-detail-meta-item__icon" aria-hidden="true">
					<svg width="20" height="20" viewBox="0 0 24 24" fill="none">
						<path d="M12 21C12 21 18.5 15.2 18.5 10C18.5 6.4 15.6 3.5 12 3.5C8.4 3.5 5.5 6.4 5.5 10C5.5 15.2 12 21 12 21Z" stroke="currentColor" stroke-width="1.75"/>
						<circle cx="12" cy="10" r="2.25" stroke="currentColor" stroke-width="1.75"/>
					</svg>
				</span>
				<span class="fc-detail-meta-item__text"><?php echo esc_html( (string) $pelatihan['lokasi'] ); ?></span>
			</div>
		</div>
	</div>
</section>
