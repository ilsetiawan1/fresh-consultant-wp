<?php
/**
 * Fallback Template Standar WordPress — Fresh Consultant
 *
 * @package Fresh_Consultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<main id="main-content" class="fc-main fc-fallback-page">
	<div class="fc-container">
		<div class="fc-fallback-card">
			<span class="fc-badge fc-badge--soft">Fresh Consultant WordPress Theme</span>
			<h1>Selamat Datang di Fresh Consultant</h1>
			<p>
				Fondasi tema WordPress <strong>PT Fresh Galang Mandiri</strong> telah aktif dengan
				<strong><?php echo esc_html( (string) count( fc_get_all_pelatihan() ) ); ?></strong> program pelatihan siap pakai di data layer.
			</p>
			<div class="fc-fallback-actions">
				<a class="fc-btn fc-btn--primary fc-btn--pill" href="<?php echo esc_url( fc_get_detail_url() ); ?>">
					Lihat Detail Pelatihan
				</a>
				<a class="fc-btn fc-btn--outline fc-btn--pill" href="<?php echo esc_url( fc_get_pendaftaran_url() ); ?>">
					Pendaftaran Pelatihan
				</a>
			</div>
		</div>
	</div>
</main>
<?php
get_footer();
