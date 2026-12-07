<?php
/**
 * Sub-komponen Detail Pelatihan: Sticky Anchor Tabs
 *
 * Ditempatkan langsung di dalam <main> agar position: sticky bekerja sepanjang halaman.
 *
 * @package Fresh_Consultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$tabs = array(
	'overview'        => 'Overview',
	'kurikulum'       => 'Kurikulum',
	'persyaratan'     => 'Persyaratan',
	'fasilitas'       => 'Fasilitas',
	'training-method' => 'Training Method',
	'jadwal'          => 'Jadwal',
);
?>
<nav class="fc-detail-tabs" aria-label="Navigasi Bagian Pelatihan" data-fc-detail-tabs>
	<div class="fc-container">
		<ul class="fc-detail-tabs__list">
			<?php
			$is_first = true;
			foreach ( $tabs as $target_id => $label ) :
				?>
				<li class="fc-detail-tabs__item">
					<a
						class="fc-detail-tabs__link <?php echo $is_first ? 'is-active' : ''; ?>"
						href="#<?php echo esc_attr( $target_id ); ?>"
						data-fc-tab-link="<?php echo esc_attr( $target_id ); ?>"
					>
						<?php echo esc_html( $label ); ?>
					</a>
				</li>
				<?php
				$is_first = false;
			endforeach;
			?>
		</ul>
	</div>
</nav>
