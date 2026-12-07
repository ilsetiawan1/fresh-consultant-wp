<?php
/**
 * Footer Global Tema Fresh Consultant (PT Fresh Galang Mandiri)
 *
 * @package Fresh_Consultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$home_url        = home_url( '/' );
$pendaftaran_url = fc_get_pendaftaran_url();
?>
<footer class="fc-footer" id="site-footer">
	<div class="fc-container">
		<!-- Logo di baris atas agar PT FRESH GALANG MANDIRI, Navigasi, dan Butuh bantuan? sejajar di desktop -->
		<a class="fc-footer__brand" href="<?php echo esc_url( $home_url ); ?>" aria-label="Fresh Consultant">
			<img
				src="<?php echo esc_url( FC_THEME_URI . '/assets/images/logo-white.svg' ); ?>"
				alt="Fresh Consultant"
				width="124"
				height="63"
			>
		</a>

		<div class="fc-footer__grid">
			<!-- Identitas & Alamat Perusahaan -->
			<div class="fc-footer__info">
				<p class="fc-footer__entity">PT FRESH GALANG MANDIRI</p>

				<hr class="fc-footer__divider">

				<address class="fc-footer__address">
					No. 41/B1, Perum Nitikan Jaya Residence Jl. Nitikan Baru, Sorosutan, Kec. Umbulharjo, Kota Yogyakarta, Daerah Istimewa Yogyakarta 55162
				</address>

				<hr class="fc-footer__divider fc-footer__divider--bottom">
			</div>

			<!-- Badge Legalitas & Sertifikasi (di bawah alamat pada desktop, di kanan Navigasi pada mobile) -->
			<div class="fc-footer__badges">
				<div class="fc-footer__badge-group">
					<span class="fc-footer__badge-label">Terdaftar di</span>
					<img
						class="fc-footer__badge-img fc-footer__badge-img--alpk3"
						src="<?php echo esc_url( FC_THEME_URI . '/assets/images/badge-alpk3.svg' ); ?>"
						alt="Terdaftar di ALPK3 Indonesia"
						width="148"
						height="45"
						loading="lazy"
					>
				</div>

				<div class="fc-footer__badge-group">
					<span class="fc-footer__badge-label">Tersertifikasi</span>
					<div class="fc-footer__iso-list">
						<img
							class="fc-footer__badge-img fc-footer__badge-img--iso"
							src="<?php echo esc_url( FC_THEME_URI . '/assets/images/badge-iso-9001.svg' ); ?>"
							alt="Tersertifikasi ISO 9001:2015"
							width="46"
							height="46"
							loading="lazy"
						>
						<img
							class="fc-footer__badge-img fc-footer__badge-img--iso"
							src="<?php echo esc_url( FC_THEME_URI . '/assets/images/badge-iso-45001.svg' ); ?>"
							alt="Tersertifikasi ISO 45001:2018"
							width="46"
							height="46"
							loading="lazy"
						>
					</div>
				</div>
			</div>

			<!-- Kolom Tengah: Navigasi -->
			<div class="fc-footer__nav">
				<h2 class="fc-footer__heading">Navigasi</h2>
				<ul class="fc-footer__links">
					<li><a href="<?php echo esc_url( $home_url ); ?>">Beranda</a></li>
					<li><a href="<?php echo esc_url( $home_url . '#tentang-kami' ); ?>">Tentang Kami</a></li>
					<li><a href="<?php echo esc_url( $pendaftaran_url ); ?>">Kontak</a></li>
					<li><a href="<?php echo esc_url( $home_url . '#sertifikasi' ); ?>">Artikel</a></li>
					<li><a href="<?php echo esc_url( $home_url . '#non-sertifikasi' ); ?>">Aktivitas</a></li>
				</ul>
			</div>

			<!-- Kolom Kanan: Butuh Bantuan? -->
			<div class="fc-footer__contact">
				<h2 class="fc-footer__heading">Butuh bantuan?</h2>
				<ul class="fc-footer__contact-list">
					<li>
						<a class="fc-footer__contact-item" href="tel:+622744221986">
							<span class="fc-footer__contact-icon" aria-hidden="true">
								<svg width="18" height="18" viewBox="0 0 24 24" fill="none">
									<path d="M6.6 10.8C8 13.5 10.5 16 13.2 17.4L15.4 15.2C15.7 14.9 16.1 14.8 16.4 14.9C17.5 15.3 18.7 15.5 20 15.5C20.6 15.5 21 15.9 21 16.5V20C21 20.6 20.6 21 20 21C10.6 21 3 13.4 3 4C3 3.4 3.4 3 4 3H7.5C8.1 3 8.5 3.4 8.5 4C8.5 5.3 8.7 6.5 9.1 7.6C9.2 7.9 9.1 8.3 8.8 8.6L6.6 10.8Z" fill="currentColor"/>
								</svg>
							</span>
							<span>
								<strong class="fc-footer__contact-title">Kontak</strong>
								<span class="fc-footer__contact-value">(0274) 422-1986</span>
							</span>
						</a>
					</li>
					<li>
						<a class="fc-footer__contact-item" href="mailto:fresh_consultant@yahoo.com">
							<span class="fc-footer__contact-icon" aria-hidden="true">
								<svg width="18" height="18" viewBox="0 0 24 24" fill="none">
									<path d="M4 6H20C21.1 6 22 6.9 22 8V16C22 17.1 21.1 18 20 18H4C2.9 18 2 17.1 2 16V8C2 6.9 2.9 6 4 6Z" stroke="currentColor" stroke-width="2"/>
									<path d="M22 8L12 13L2 8" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
								</svg>
							</span>
							<span>
								<strong class="fc-footer__contact-title">Email</strong>
								<span class="fc-footer__contact-value">fresh_consultant@yahoo.com</span>
							</span>
						</a>
					</li>
				</ul>
			</div>
		</div>

		<!-- Bottom Bar -->
		<div class="fc-footer__bottom">
			<p class="fc-footer__copyright">Copyright 2026. PT FRESH GALANG MANDIRI</p>
			<div class="fc-footer__socials" aria-label="Sosial Media Fresh Consultant">
				<a class="fc-social-btn" href="#site-footer" aria-label="LinkedIn">
					<svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M6.94 5a2 2 0 1 1-4-.002 2 2 0 0 1 4 .002ZM7 8.48H3V21h4V8.48Zm6.32 0H9.34V21h3.94v-6.57c0-3.66 4.77-4 4.77 0V21H22v-7.93c0-6.17-7.06-5.94-8.72-2.91l.04-1.68Z"/></svg>
				</a>
				<a class="fc-social-btn" href="#site-footer" aria-label="Instagram">
					<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/></svg>
				</a>
				<a class="fc-social-btn" href="#site-footer" aria-label="Facebook">
					<svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M14 13.5h2.5l1-4H14v-2c0-1.03 0-2 2-2h1.5V2.14c-.326-.043-1.557-.14-2.857-.14C11.928 2 10 3.657 10 6.7v2.8H7v4h3V22h4v-8.5Z"/></svg>
				</a>
				<a class="fc-social-btn" href="#site-footer" aria-label="YouTube">
					<svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M21.58 7.19a2.5 2.5 0 0 0-1.76-1.77C18.25 5 12 5 12 5s-6.25 0-7.82.42a2.5 2.5 0 0 0-1.76 1.77C2 8.76 2 12 2 12s0 3.24.42 4.81a2.5 2.5 0 0 0 1.76 1.77C5.75 19 12 19 12 19s6.25 0 7.82-.42a2.5 2.5 0 0 0 1.76-1.77C22 15.24 22 12 22 12s0-3.24-.42-4.81ZM10 15.25v-6.5L15.5 12 10 15.25Z"/></svg>
				</a>
				<a class="fc-social-btn" href="#site-footer" aria-label="TikTok">
					<svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-2.88 2.5 2.89 2.89 0 0 1-2.89-2.89 2.89 2.89 0 0 1 2.89-2.89c.28 0 .54.04.79.1V9.01a6.27 6.27 0 0 0-.79-.05 6.34 6.34 0 0 0-6.34 6.34 6.34 6.34 0 0 0 6.34 6.34 6.34 6.34 0 0 0 6.33-6.34V8.69a8.18 8.18 0 0 0 4.78 1.52V6.76a4.85 4.85 0 0 1-1.01-.07Z"/></svg>
				</a>
			</div>
		</div>
	</div>
</footer>

<!-- Kontainer Toast Notifikasi Global -->
<div class="fc-toast-container" id="fc-toast-container" aria-live="polite" aria-atomic="true"></div>

<?php wp_footer(); ?>
</body>
</html>
