<?php
/**
 * Template Name: Pendaftaran Pelatihan
 * Description: Halaman Pendaftaran Pelatihan Multi-Step Wizard (Referensi Design1.3.png)
 *
 * Merakit seluruh langkah pendaftaran secara modular dari template-parts/registration/.
 *
 * @package Fresh_Consultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$requested_slug = isset( $_GET['pelatihan'] ) ? sanitize_title( wp_unslash( $_GET['pelatihan'] ) ) : '';
$prefill_title  = '';

if ( '' !== $requested_slug ) {
	$selected_training = fc_get_pelatihan_by_slug( $requested_slug );
	if ( $selected_training['slug'] === $requested_slug ) {
		$prefill_title = (string) $selected_training['judul'];
	}
}

$all_titles = array();
foreach ( fc_get_all_pelatihan() as $item ) {
	$all_titles[] = (string) $item['judul'];
}

get_header();
?>
<main id="main-content" class="fc-main fc-reg-page" data-fc-registration-page>
	<section class="fc-reg-section">
		<div class="fc-container">
			<div class="fc-reg-card" data-fc-reg-card>
				<?php
				// Panel Kiri Navy + Foto Pekerja K3
				get_template_part( 'template-parts/registration/visual-panel' );
				?>

				<!-- Panel Kanan: Multi-Step Wizard 3 Langkah -->
				<div class="fc-reg-form-panel">
					<header class="fc-reg-header" data-fc-reg-header>
						<h2 class="fc-reg-header__title">Daftarkan kebutuhan pelatihan Anda</h2>

						<div class="fc-reg-progress" role="progressbar" aria-valuemin="1" aria-valuemax="3" aria-valuenow="1" aria-label="Progres pendaftaran" data-fc-progress-bar>
							<span class="fc-reg-progress__segment is-active" data-fc-progress-seg="1"></span>
							<span class="fc-reg-progress__segment" data-fc-progress-seg="2"></span>
							<span class="fc-reg-progress__segment" data-fc-progress-seg="3"></span>
						</div>

						<div class="fc-reg-status">
							<span class="fc-reg-status__step" data-fc-step-counter>Langkah 1 dari 3</span>
							<span class="fc-reg-status__label" data-fc-step-label>Kebutuhan Pelatihan</span>
						</div>
					</header>

					<form class="fc-reg-form" method="post" novalidate data-fc-wizard-form>
						<input type="hidden" name="form_source" value="registration-wizard">

						<?php
						get_template_part(
							'template-parts/registration/step-1-pelatihan',
							null,
							array(
								'prefill_title' => $prefill_title,
								'all_titles'    => $all_titles,
							)
						);

						get_template_part( 'template-parts/registration/step-2-kontak' );

						get_template_part( 'template-parts/registration/step-3-konfirmasi' );
						?>
					</form>
				</div>
			</div>
		</div>
	</section>
</main>
<?php
get_footer();
