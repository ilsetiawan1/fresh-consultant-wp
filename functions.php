<?php
/**
 * Fresh Consultant Theme Functions & Setup
 *
 * @package Fresh_Consultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'FC_THEME_VERSION', '1.0.0' );
define( 'FC_THEME_DIR', get_template_directory() );
define( 'FC_THEME_URI', get_template_directory_uri() );

// Muat data pelatihan terstruktur (tanpa CPT / tabel DB kustom).
require_once FC_THEME_DIR . '/inc/data-pelatihan.php';

// Muat form AJAX handler jika sudah tersedia (Fase 5).
if ( file_exists( FC_THEME_DIR . '/inc/form-handler.php' ) ) {
	require_once FC_THEME_DIR . '/inc/form-handler.php';
}

/**
 * Setup dasar tema WordPress.
 */
function fc_theme_setup(): void {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' )
	);

	register_nav_menus(
		array(
			'primary' => __( 'Navigasi Utama', 'fresh-consultant' ),
			'footer'  => __( 'Navigasi Footer', 'fresh-consultant' ),
		)
	);
}
add_action( 'after_setup_theme', 'fc_theme_setup' );

/**
 * Buat halaman standar WordPress untuk 2 Custom Page Template saat tema diaktifkan
 * agar tautan antar-halaman langsung bekerja di instalasi WordPress bersih.
 */
function fc_create_default_pages_on_activation(): void {
	$pages = array(
		array(
			'title'    => 'Detail Pelatihan',
			'slug'     => 'detail-pelatihan',
			'template' => 'page-detail-pelatihan.php',
		),
		array(
			'title'    => 'Pendaftaran Pelatihan',
			'slug'     => 'pendaftaran-pelatihan',
			'template' => 'page-pendaftaran.php',
		),
	);

	foreach ( $pages as $page_cfg ) {
		$existing = get_page_by_path( $page_cfg['slug'] );
		if ( $existing ) {
			update_post_meta( $existing->ID, '_wp_page_template', $page_cfg['template'] );
			continue;
		}

		$page_id = wp_insert_post(
			array(
				'post_title'   => $page_cfg['title'],
				'post_name'    => $page_cfg['slug'],
				'post_status'  => 'publish',
				'post_type'    => 'page',
				'post_content' => '',
			)
		);

		if ( $page_id && ! is_wp_error( $page_id ) ) {
			update_post_meta( $page_id, '_wp_page_template', $page_cfg['template'] );
		}
	}
}
add_action( 'after_switch_theme', 'fc_create_default_pages_on_activation' );

/**
 * Enqueue Google Fonts, stylesheet modular, dan script interaktif.
 */
function fc_enqueue_assets(): void {
	// Google Font: Plus Jakarta Sans.
	wp_enqueue_style(
		'fc-google-fonts',
		'https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap',
		array(),
		null
	);

	// Modular CSS global.
	wp_enqueue_style( 'fc-tokens', FC_THEME_URI . '/assets/css/tokens.css', array( 'fc-google-fonts' ), FC_THEME_VERSION );
	wp_enqueue_style( 'fc-layout', FC_THEME_URI . '/assets/css/layout.css', array( 'fc-tokens' ), FC_THEME_VERSION );
	wp_enqueue_style( 'fc-components', FC_THEME_URI . '/assets/css/components.css', array( 'fc-layout' ), FC_THEME_VERSION );

	// CSS khusus halaman (dimuat secara kondisional agar tetap ringan).
	if ( is_front_page() && file_exists( FC_THEME_DIR . '/assets/css/pages/catalog.css' ) ) {
		wp_enqueue_style( 'fc-catalog-page', FC_THEME_URI . '/assets/css/pages/catalog.css', array( 'fc-components' ), FC_THEME_VERSION );
	}

	if ( is_page_template( 'page-detail-pelatihan.php' ) && file_exists( FC_THEME_DIR . '/assets/css/pages/detail-pelatihan.css' ) ) {
		wp_enqueue_style( 'fc-detail-page', FC_THEME_URI . '/assets/css/pages/detail-pelatihan.css', array( 'fc-components' ), FC_THEME_VERSION );
	}

	if ( is_page_template( 'page-pendaftaran.php' ) && file_exists( FC_THEME_DIR . '/assets/css/pages/pendaftaran.css' ) ) {
		wp_enqueue_style( 'fc-pendaftaran-page', FC_THEME_URI . '/assets/css/pages/pendaftaran.css', array( 'fc-components' ), FC_THEME_VERSION );
	}

	// Core JS.
	wp_enqueue_script( 'fc-main', FC_THEME_URI . '/assets/js/main.js', array(), FC_THEME_VERSION, true );
	wp_localize_script(
		'fc-main',
		'fcThemeConfig',
		array(
			'ajaxUrl'        => admin_url( 'admin-ajax.php' ),
			'nonce'          => wp_create_nonce( 'fc_form_nonce' ),
			'homeUrl'        => home_url( '/' ),
			'detailUrl'      => fc_get_detail_url(),
			'pendaftaranUrl' => fc_get_pendaftaran_url(),
		)
	);

	// Script khusus halaman (hanya dimuat jika file dan halaman cocok).
	if ( is_front_page() && file_exists( FC_THEME_DIR . '/assets/js/catalog-filter.js' ) ) {
		wp_enqueue_script( 'fc-catalog-filter', FC_THEME_URI . '/assets/js/catalog-filter.js', array( 'fc-main' ), FC_THEME_VERSION, true );
	}

	if ( is_page_template( 'page-detail-pelatihan.php' ) && file_exists( FC_THEME_DIR . '/assets/js/detail-page.js' ) ) {
		wp_enqueue_script( 'fc-detail-page', FC_THEME_URI . '/assets/js/detail-page.js', array( 'fc-main' ), FC_THEME_VERSION, true );
	}

	if ( is_page_template( 'page-pendaftaran.php' ) && file_exists( FC_THEME_DIR . '/assets/js/registration-wizard.js' ) ) {
		wp_enqueue_script( 'fc-registration-wizard', FC_THEME_URI . '/assets/js/registration-wizard.js', array( 'fc-main' ), FC_THEME_VERSION, true );
	}
}
add_action( 'wp_enqueue_scripts', 'fc_enqueue_assets' );

/**
 * Menentukan varian header: 'transparent' pada halaman katalog utama, 'solid' pada halaman lain.
 *
 * @return string
 */
function fc_get_header_variant(): string {
	if ( is_front_page() && file_exists( FC_THEME_DIR . '/front-page.php' ) ) {
		return 'transparent';
	}
	return 'solid';
}

/**
 * Mencari URL halaman berdasarkan nama file Custom Page Template.
 *
 * @param string $template_file Nama file template, mis. 'page-detail-pelatihan.php'.
 * @param string $fallback_slug Slug fallback jika halaman belum dibuat.
 * @return string
 */
function fc_get_page_url_by_template( string $template_file, string $fallback_slug ): string {
	$pages = get_pages(
		array(
			'meta_key'   => '_wp_page_template',
			'meta_value' => $template_file,
			'number'     => 1,
		)
	);

	if ( ! empty( $pages ) ) {
		return get_permalink( $pages[0]->ID );
	}

	return home_url( '/' . trim( $fallback_slug, '/' ) . '/' );
}

/**
 * Helper URL ke halaman Detail Pelatihan (opsional dengan parameter slug).
 *
 * @param string $slug Slug pelatihan.
 * @return string
 */
function fc_get_detail_url( string $slug = '' ): string {
	$base = fc_get_page_url_by_template( 'page-detail-pelatihan.php', 'detail-pelatihan' );
	if ( '' !== $slug ) {
		return add_query_arg( 'pelatihan', sanitize_title( $slug ), $base );
	}
	return $base;
}

/**
 * Helper URL ke halaman Pendaftaran Pelatihan (opsional dengan parameter slug).
 *
 * @param string $slug Slug pelatihan.
 * @return string
 */
function fc_get_pendaftaran_url( string $slug = '' ): string {
	$base = fc_get_page_url_by_template( 'page-pendaftaran.php', 'pendaftaran-pelatihan' );
	if ( '' !== $slug ) {
		return add_query_arg( 'pelatihan', sanitize_title( $slug ), $base );
	}
	return $base;
}
