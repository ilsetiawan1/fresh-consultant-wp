<?php
/**
 * Sub-komponen Katalog: Seksi Grid Program Pelatihan (Reusable untuk Sertifikasi & Non Sertifikasi)
 *
 * @package Fresh_Consultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$section_id   = isset( $args['id'] ) ? (string) $args['id'] : '';
$modifier     = isset( $args['modifier'] ) ? (string) $args['modifier'] : '';
$title        = isset( $args['title'] ) ? (string) $args['title'] : '';
$items        = isset( $args['items'] ) && is_array( $args['items'] ) ? $args['items'] : array();
$has_ornament = ! empty( $args['has_ornament'] );
$section_key  = isset( $args['section_key'] ) ? (string) $args['section_key'] : $section_id;

$section_classes = 'fc-catalog-section';
if ( '' !== $modifier ) {
	$section_classes .= ' fc-catalog-section--' . $modifier;
}
?>
<section
	class="<?php echo esc_attr( $section_classes ); ?>"
	id="<?php echo esc_attr( $section_id ); ?>"
	data-fc-section="<?php echo esc_attr( $section_key ); ?>"
>
	<?php if ( $has_ornament ) : ?>
		<svg class="fc-catalog-section__ornament" viewBox="0 0 320 220" fill="none" aria-hidden="true">
			<circle cx="250" cy="190" r="145" stroke="#CBD8EE" stroke-width="22"/>
			<circle cx="250" cy="190" r="88" stroke="#CBD8EE" stroke-width="18"/>
		</svg>
	<?php endif; ?>

	<div class="fc-container">
		<div class="fc-catalog-section__head">
			<h2 class="fc-catalog-section__title"><?php echo esc_html( $title ); ?></h2>
			<span class="fc-catalog-section__count" data-fc-section-count="<?php echo esc_attr( $section_key ); ?>">
				<?php echo esc_html( count( $items ) . ' Program' ); ?>
			</span>
		</div>

		<div class="fc-training-grid" data-fc-grid="<?php echo esc_attr( $section_key ); ?>">
			<?php
			foreach ( $items as $item ) {
				get_template_part(
					'template-parts/card-pelatihan',
					null,
					array( 'item' => $item )
				);
			}
			?>
		</div>

		<nav
			class="fc-pagination"
			aria-label="<?php echo esc_attr( 'Navigasi halaman ' . $title ); ?>"
			data-fc-pagination="<?php echo esc_attr( $section_key ); ?>"
		></nav>
	</div>
</section>
