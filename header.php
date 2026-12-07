<?php
/**
 * Header Global Tema Fresh Consultant
 *
 * Mendukung dua varian tampilan:
 * - transparent (di atas hero gelap halaman Katalog)
 * - solid (latar putih bersih pada halaman Detail & Pendaftaran)
 *
 * @package Fresh_Consultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$header_variant  = fc_get_header_variant();
$home_url        = home_url( '/' );
$detail_url      = fc_get_detail_url();
$pendaftaran_url = fc_get_pendaftaran_url();
$logo_dark_uri   = FC_THEME_URI . '/assets/images/logo-dark.svg';
$logo_white_uri  = FC_THEME_URI . '/assets/images/logo-white.svg';

// Indeks ringkas pelatihan untuk Live Search Modal (disisipkan aman via wp_json_encode).
$fc_search_index = array();
foreach ( fc_get_all_pelatihan() as $fc_item ) {
	$fc_search_index[] = array(
		'judul'    => (string) $fc_item['judul'],
		'kategori' => (string) $fc_item['kategori'],
		'metode'   => (string) $fc_item['metode'],
		'lokasi'   => (string) $fc_item['lokasi'],
		'url'      => fc_get_detail_url( (string) $fc_item['slug'] ),
	);
}
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<?php wp_head(); ?>
</head>
<body <?php body_class( 'fc-body fc-header-mode-' . esc_attr( $header_variant ) ); ?>>
<?php wp_body_open(); ?>

<a class="fc-skip-link" href="#main-content"><?php esc_html_e( 'Lewati ke konten utama', 'fresh-consultant' ); ?></a>

<header class="fc-header fc-header--<?php echo esc_attr( $header_variant ); ?>" data-fc-header>
	<div class="fc-container fc-header__inner">
		<a class="fc-header__brand" href="<?php echo esc_url( $home_url ); ?>" aria-label="Fresh Consultant — Beranda">
			<img
				class="fc-header__logo fc-header__logo--dark"
				src="<?php echo esc_url( $logo_dark_uri ); ?>"
				alt="Fresh Consultant"
				width="98"
				height="50"
			>
			<img
				class="fc-header__logo fc-header__logo--white"
				src="<?php echo esc_url( $logo_white_uri ); ?>"
				alt="Fresh Consultant"
				width="98"
				height="50"
			>
		</a>

		<nav class="fc-nav" aria-label="<?php esc_attr_e( 'Navigasi Utama', 'fresh-consultant' ); ?>">
			<ul class="fc-nav__list">
				<li class="fc-nav__item">
					<a class="fc-nav__link <?php echo is_front_page() ? 'is-active' : ''; ?>" href="<?php echo esc_url( $home_url ); ?>">
						Beranda
					</a>
				</li>
				<li class="fc-nav__item">
					<a class="fc-nav__link" href="<?php echo esc_url( $home_url . '#tentang-kami' ); ?>">
						Tentang Kami
					</a>
				</li>
				<li class="fc-nav__item fc-nav__item--has-dropdown" data-fc-dropdown>
					<button
						type="button"
						class="fc-nav__link fc-nav__dropdown-toggle <?php echo ( is_page_template( 'page-detail-pelatihan.php' ) || is_page_template( 'page-pendaftaran.php' ) ) ? 'is-active' : ''; ?>"
						aria-expanded="false"
						aria-haspopup="true"
						data-fc-dropdown-toggle
					>
						<span>Pelatihan</span>
						<svg class="fc-icon fc-icon--chevron" width="14" height="14" viewBox="0 0 20 20" fill="none" aria-hidden="true">
							<path d="M5 7.5L10 12.5L15 7.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
						</svg>
					</button>
					<ul class="fc-dropdown" role="menu">
						<li role="none">
							<a class="fc-dropdown__link" role="menuitem" href="<?php echo esc_url( $home_url . '#sertifikasi' ); ?>">
								Program Sertifikasi
							</a>
						</li>
						<li role="none">
							<a class="fc-dropdown__link" role="menuitem" href="<?php echo esc_url( $home_url . '#non-sertifikasi' ); ?>">
								Program Non Sertifikasi
							</a>
						</li>
						<li role="none">
							<a class="fc-dropdown__link" role="menuitem" href="<?php echo esc_url( $detail_url ); ?>">
								Detail Pelatihan (TKBT Tingkat 2)
							</a>
						</li>
						<li role="none">
							<a class="fc-dropdown__link" role="menuitem" href="<?php echo esc_url( $pendaftaran_url ); ?>">
								Pendaftaran Pelatihan
							</a>
						</li>
					</ul>
				</li>
				<li class="fc-nav__item">
					<a class="fc-nav__link" href="<?php echo esc_url( $home_url . '#sertifikasi' ); ?>">
						Artikel
					</a>
				</li>
				<li class="fc-nav__item">
					<a class="fc-nav__link" href="<?php echo esc_url( $home_url . '#non-sertifikasi' ); ?>">
						Aktivitas
					</a>
				</li>
				<li class="fc-nav__item">
					<a class="fc-nav__link" href="#site-footer">
						Kontak
					</a>
				</li>
			</ul>
		</nav>

		<div class="fc-header__actions">
			<button
				type="button"
				class="fc-icon-btn fc-header__search-trigger"
				aria-label="Cari pelatihan"
				aria-expanded="false"
				aria-controls="fc-quick-search"
				data-fc-search-toggle
			>
				<svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
					<circle cx="11" cy="11" r="7" stroke="currentColor" stroke-width="2"/>
					<path d="M20 20L16.2 16.2" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
				</svg>
			</button>

			<a class="fc-btn fc-btn--primary fc-btn--pill fc-header__cta" href="<?php echo esc_url( $pendaftaran_url ); ?>">
				Hubungi Kami
			</a>

			<button
				type="button"
				class="fc-icon-btn fc-header__menu-toggle"
				aria-label="Buka menu navigasi"
				aria-expanded="false"
				aria-controls="fc-mobile-drawer"
				data-fc-menu-toggle
			>
				<svg class="fc-menu-icon fc-menu-icon--open" width="22" height="22" viewBox="0 0 24 24" fill="none" aria-hidden="true">
					<path d="M4 7H20M4 12H20M4 17H20" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
				</svg>
				<svg class="fc-menu-icon fc-menu-icon--close" width="22" height="22" viewBox="0 0 24 24" fill="none" aria-hidden="true">
					<path d="M6 6L18 18M18 6L6 18" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
				</svg>
			</button>
		</div>
	</div>
</header>

<!-- Centered Search Modal Overlay (Command-Palette Style) -->
<div
	class="fc-search-modal"
	id="fc-quick-search"
	role="dialog"
	aria-modal="true"
	aria-labelledby="fc-search-modal-title"
	aria-hidden="true"
	data-fc-search-modal
	data-fc-search-index="<?php echo esc_attr( wp_json_encode( $fc_search_index ) ); ?>"
>
	<div class="fc-search-modal__backdrop" data-fc-search-close></div>
	<div class="fc-search-modal__dialog">
		<h2 id="fc-search-modal-title" class="fc-sr-only">Cari Program Pelatihan</h2>
		<form class="fc-search-modal__form" action="<?php echo esc_url( $home_url ); ?>" method="get" data-fc-quick-search-form>
			<svg class="fc-search-modal__icon" width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
				<circle cx="11" cy="11" r="7" stroke="currentColor" stroke-width="2"/>
				<path d="M20 20L16.2 16.2" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
			</svg>
			<label class="fc-sr-only" for="fc-quick-search-input">Cari pelatihan atau kompetensi</label>
			<input
				id="fc-quick-search-input"
				class="fc-search-modal__input"
				type="search"
				name="q"
				placeholder="Cari pelatihan atau kompetensi (mis. TKBT, Ahli K3, ISO)..."
				autocomplete="off"
			>
			<button type="button" class="fc-search-modal__close" aria-label="Tutup pencarian" data-fc-search-close>
				<svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
					<path d="M6 6L18 18M18 6L6 18" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
				</svg>
			</button>
		</form>

		<div class="fc-search-modal__body">
			<p class="fc-search-modal__section-label" data-fc-search-label>Pelatihan Populer</p>
			<ul class="fc-search-modal__results" data-fc-search-results></ul>
			<p class="fc-search-modal__empty" data-fc-search-empty hidden>
				Tidak ada pelatihan yang cocok. Tekan Enter untuk melihat katalog lengkap.
			</p>
		</div>

		<div class="fc-search-modal__footer">
			<span><kbd class="fc-kbd">Enter</kbd> cari di katalog</span>
			<span><kbd class="fc-kbd">ESC</kbd> tutup</span>
		</div>
	</div>
</div>

<!-- Backdrop Blur & Right Slide-Over Side Sheet Navigasi -->
<div class="fc-drawer-backdrop" data-fc-drawer-backdrop aria-hidden="true"></div>
<aside
	class="fc-mobile-drawer"
	id="fc-mobile-drawer"
	aria-label="<?php esc_attr_e( 'Menu Navigasi Mobile', 'fresh-consultant' ); ?>"
	aria-hidden="true"
	inert
>
	<div class="fc-mobile-drawer__inner">
		<ul class="fc-mobile-nav">
			<li><a class="fc-mobile-nav__link" href="<?php echo esc_url( $home_url ); ?>">Beranda</a></li>
			<li><a class="fc-mobile-nav__link" href="<?php echo esc_url( $home_url . '#tentang-kami' ); ?>">Tentang Kami</a></li>
			<li class="fc-mobile-nav__group">
				<span class="fc-mobile-nav__label">Pelatihan</span>
				<ul class="fc-mobile-nav__sub">
					<li><a class="fc-mobile-nav__sublink" href="<?php echo esc_url( $home_url . '#sertifikasi' ); ?>">Program Sertifikasi</a></li>
					<li><a class="fc-mobile-nav__sublink" href="<?php echo esc_url( $home_url . '#non-sertifikasi' ); ?>">Program Non Sertifikasi</a></li>
					<li><a class="fc-mobile-nav__sublink" href="<?php echo esc_url( $detail_url ); ?>">Detail Pelatihan (TKBT Tingkat 2)</a></li>
					<li><a class="fc-mobile-nav__sublink" href="<?php echo esc_url( $pendaftaran_url ); ?>">Pendaftaran Pelatihan</a></li>
				</ul>
			</li>
			<li><a class="fc-mobile-nav__link" href="<?php echo esc_url( $home_url . '#sertifikasi' ); ?>">Artikel</a></li>
			<li><a class="fc-mobile-nav__link" href="<?php echo esc_url( $home_url . '#non-sertifikasi' ); ?>">Aktivitas</a></li>
			<li><a class="fc-mobile-nav__link" href="#site-footer">Kontak</a></li>
		</ul>
		<a class="fc-btn fc-btn--primary fc-btn--pill fc-btn--block fc-mobile-drawer__cta" href="<?php echo esc_url( $pendaftaran_url ); ?>">
			Hubungi Kami
		</a>
	</div>
</aside>
