<?php
/**
 * Halaman Utama — Katalog Program Pelatihan (Referensi Design1.2.png)
 *
 * Merakit seluruh seksi katalog dari sub-komponen modular di template-parts/catalog/.
 *
 * @package Fresh_Consultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$all_pelatihan  = fc_get_all_pelatihan();
$filter_options = fc_get_filter_options();
$initial_query  = isset( $_GET['q'] ) ? sanitize_text_field( wp_unslash( $_GET['q'] ) ) : '';

$sertifikasi_items     = array();
$non_sertifikasi_items = array();

foreach ( $all_pelatihan as $item ) {
	if ( 'sertifikasi' === $item['tipe'] ) {
		$sertifikasi_items[] = $item;
	} else {
		$non_sertifikasi_items[] = $item;
	}
}

get_header();
?>
<main id="main-content" class="fc-main fc-catalog-page" data-fc-catalog>
	<?php
	get_template_part(
		'template-parts/catalog/hero',
		null,
		array(
			'hero_bg_uri' => FC_THEME_URI . '/assets/images/hero-catalog.jpg',
		)
	);

	get_template_part(
		'template-parts/catalog/filter-bar',
		null,
		array(
			'filter_options' => $filter_options,
			'initial_query'  => $initial_query,
		)
	);

	get_template_part(
		'template-parts/catalog/section-grid',
		null,
		array(
			'id'           => 'sertifikasi',
			'modifier'     => 'sertifikasi',
			'title'        => 'Sertifikasi',
			'items'        => $sertifikasi_items,
			'has_ornament' => false,
			'section_key'  => 'sertifikasi',
		)
	);

	get_template_part(
		'template-parts/catalog/section-grid',
		null,
		array(
			'id'           => 'non-sertifikasi',
			'modifier'     => 'non-sertifikasi',
			'title'        => 'Non Sertifikasi',
			'items'        => $non_sertifikasi_items,
			'has_ornament' => true,
			'section_key'  => 'non-sertifikasi',
		)
	);
	?>
</main>
<?php
get_footer();
