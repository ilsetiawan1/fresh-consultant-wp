<?php
/**
 * Template Name: Detail Pelatihan
 * Description: Halaman Detail Program Pelatihan (Referensi Design1.0.jpg)
 *
 * Merakit seluruh seksi secara modular dari template-parts/detail/
 * dan me-reuse template-parts/card-pelatihan.php untuk seksi rekomendasi.
 *
 * @package Fresh_Consultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$requested_slug  = isset( $_GET['pelatihan'] ) ? sanitize_title( wp_unslash( $_GET['pelatihan'] ) ) : '';
$pelatihan       = fc_get_pelatihan_by_slug( $requested_slug );
$related_items   = fc_get_related_pelatihan( (string) $pelatihan['slug'], 3 );
$pendaftaran_url = fc_get_pendaftaran_url( (string) $pelatihan['slug'] );

get_header();
?>
<main id="main-content" class="fc-main fc-detail-page" data-fc-detail-page>
	<?php
	// 1. Hero 2 Kolom & Info Strip 3 Kolom
	get_template_part(
		'template-parts/detail/hero',
		null,
		array(
			'pelatihan'       => $pelatihan,
			'pendaftaran_url' => $pendaftaran_url,
		)
	);

	// 2. Sticky Anchor Tabs (ditempatkan langsung di dalam <main> agar sticky bekerja sepanjang halaman)
	get_template_part( 'template-parts/detail/sticky-tabs' );
	?>

	<!-- 3. Konten Utama 2 Kolom: Detail Materi (Kiri) + Sticky Form Sidebar (Kanan) -->
	<section class="fc-detail-body">
		<div class="fc-container fc-detail-layout">
			<?php
			get_template_part(
				'template-parts/detail/main-content',
				null,
				array( 'pelatihan' => $pelatihan )
			);

			get_template_part(
				'template-parts/detail/sidebar-form',
				null,
				array( 'pelatihan' => $pelatihan )
			);
			?>
		</div>
	</section>

	<!-- 4. Rekomendasi: Pelatihan yang Mungkin Anda Butuhkan -->
	<section class="fc-detail-related" aria-labelledby="fc-related-heading">
		<div class="fc-container">
			<h2 id="fc-related-heading" class="fc-detail-related__title">
				Pelatihan yang Mungkin Anda Butuhkan
			</h2>

			<div class="fc-training-grid" data-fc-related-grid>
				<?php
				foreach ( $related_items as $related ) {
					get_template_part(
						'template-parts/card-pelatihan',
						null,
						array( 'item' => $related )
					);
				}
				?>
			</div>
		</div>
	</section>
</main>
<?php
get_footer();
