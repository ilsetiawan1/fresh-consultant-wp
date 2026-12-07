<?php
/**
 * Sub-komponen Pendaftaran: Panel Kiri Visual Navy (Design1.3)
 *
 * @package Fresh_Consultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$worker_img_uri = FC_THEME_URI . '/assets/images/registration-worker.jpg';
?>
<aside class="fc-reg-visual" aria-label="Informasi Pendaftaran Pelatihan">
	<div class="fc-reg-visual__copy">
		<h1 class="fc-reg-visual__title">Pendaftaran Pelatihan</h1>
		<p class="fc-reg-visual__subtitle">Lengkapi data secara bertahap</p>
	</div>

	<div class="fc-reg-visual__media">
		<img
			class="fc-reg-visual__img"
			src="<?php echo esc_url( $worker_img_uri ); ?>"
			alt="Peserta Pelatihan K3 Fresh Consultant"
			width="430"
			height="410"
		>
	</div>
</aside>
