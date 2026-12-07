<?php
/**
 * Komponen Kartu Pelatihan Horizontal Reusable
 *
 * Digunakan pada:
 * - Seksi Sertifikasi & Non Sertifikasi di front-page.php (Design1.2)
 * - Seksi Rekomendasi "Pelatihan yang Mungkin Anda Butuhkan" di page-detail-pelatihan.php (Design1.0)
 *
 * @package Fresh_Consultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$item = isset( $args['item'] ) && is_array( $args['item'] ) ? $args['item'] : null;
if ( ! $item ) {
	return;
}

$detail_url   = fc_get_detail_url( (string) $item['slug'] );
$search_index = strtolower(
	implode(
		' ',
		array(
			$item['judul'],
			$item['kategori'],
			$item['metode'],
			$item['lokasi'],
			$item['tipe'],
		)
	)
);
?>
<article
	class="fc-training-card"
	data-fc-card
	data-search="<?php echo esc_attr( $search_index ); ?>"
	data-title="<?php echo esc_attr( strtolower( (string) $item['judul'] ) ); ?>"
	data-kategori="<?php echo esc_attr( (string) $item['kategori'] ); ?>"
	data-metode="<?php echo esc_attr( (string) $item['metode'] ); ?>"
	data-tipe="<?php echo esc_attr( (string) $item['tipe'] ); ?>"
	data-lokasi="<?php echo esc_attr( (string) $item['lokasi'] ); ?>"
	data-date="<?php echo esc_attr( (string) $item['tanggal_sort'] ); ?>"
>
	<a class="fc-training-card__link" href="<?php echo esc_url( $detail_url ); ?>">
		<div class="fc-training-card__media">
			<span class="fc-training-card__badge fc-badge fc-badge--primary">
				<?php echo esc_html( (string) $item['metode'] ); ?>
			</span>
			<img
				class="fc-training-card__img"
				src="<?php echo esc_url( (string) $item['gambar'] ); ?>"
				alt="<?php echo esc_attr( (string) $item['judul'] ); ?>"
				width="120"
				height="96"
				loading="lazy"
			>
		</div>

		<div class="fc-training-card__body">
			<h3 class="fc-training-card__title">
				<?php echo esc_html( (string) $item['judul'] ); ?>
			</h3>

			<p class="fc-training-card__meta">
				<span><?php echo esc_html( (string) $item['kategori'] ); ?></span>
				<span class="fc-training-card__sep" aria-hidden="true">|</span>
				<span><?php echo esc_html( (string) $item['lokasi'] ); ?></span>
			</p>

			<p class="fc-training-card__date">
				<svg class="fc-training-card__date-icon" width="13" height="13" viewBox="0 0 24 24" fill="none" aria-hidden="true">
					<rect x="3" y="5" width="18" height="16" rx="2.5" stroke="currentColor" stroke-width="1.8"/>
					<path d="M16 3V7M8 3V7M3 10H21" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
				</svg>
				<span><?php echo esc_html( (string) $item['tanggal'] ); ?></span>
			</p>
		</div>
	</a>
</article>
