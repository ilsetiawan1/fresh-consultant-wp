<?php
/**
 * Sub-komponen Katalog: Hero Banner (Design1.2)
 *
 * @package Fresh_Consultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$hero_bg_uri = isset( $args['hero_bg_uri'] ) ? (string) $args['hero_bg_uri'] : FC_THEME_URI . '/assets/images/hero-catalog.jpg';
?>
<!-- Hero Banner Katalog -->
<section class="fc-catalog-hero" style="--fc-hero-bg: url('<?php echo esc_url( $hero_bg_uri ); ?>');">
	<div class="fc-catalog-hero__overlay" aria-hidden="true"></div>
	<div class="fc-container">
		<div class="fc-catalog-hero__content">
			<p class="fc-catalog-hero__eyebrow">Program Pelatihan</p>
			<h1 class="fc-catalog-hero__title">
				Kembangkan Kompetensi, Siapkan Diri untuk Tantangan Profesional
			</h1>
		</div>
	</div>
</section>
