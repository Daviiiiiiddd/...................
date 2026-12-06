<?php
/**
 * Načítání stylů, skriptů a lokálních písem.
 *
 * @package ZaratKebab
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Přidá preload pro klíčové lokální WOFF2 soubory písem kvůli rychlému vykreslení LCP.
 */
function zarat_preload_fonts(): void {
	if ( is_admin() ) {
		return;
	}

	$fonts = array(
		'antonio-latin-ext.woff2',
		'golos-text-latin-ext.woff2',
		'zilla-slab-700-latin-ext.woff2',
	);

	foreach ( $fonts as $font ) {
		$path = ZARAT_THEME_DIR . '/assets/fonts/' . $font;
		if ( file_exists( $path ) ) {
			echo '<link rel="preload" href="' . esc_url( ZARAT_THEME_URI . '/assets/fonts/' . $font ) . '" as="font" type="font/woff2" crossorigin>' . "\n";
		}
	}
}
add_action( 'wp_head', 'zarat_preload_fonts', 1 );

/**
 * Načte styly a skripty frontendu.
 */
function zarat_enqueue_frontend_assets(): void {
	$css_path = ZARAT_THEME_DIR . '/assets/css/main.css';
	$css_ver  = file_exists( $css_path ) ? (string) filemtime( $css_path ) : ZARAT_THEME_VERSION;

	wp_enqueue_style(
		'zarat-kebab-main',
		ZARAT_THEME_URI . '/assets/css/main.css',
		array(),
		$css_ver
	);

	$js_path = ZARAT_THEME_DIR . '/assets/js/main.js';
	$js_ver  = file_exists( $js_path ) ? (string) filemtime( $js_path ) : ZARAT_THEME_VERSION;

	wp_enqueue_script(
		'zarat-kebab-main',
		ZARAT_THEME_URI . '/assets/js/main.js',
		array(),
		$js_ver,
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);

	$settings = zarat_get_settings();
	$config   = array(
		'hours'    => $settings['hours'] ?? array(),
		'weekdays' => zarat_get_weekdays_map(),
		'gps'      => array(
			'lat' => (float) ( $settings['gps_lat'] ?? 50.4378481 ),
			'lng' => (float) ( $settings['gps_lng'] ?? 15.3519061 ),
		),
		'privacy'  => array(
			'bannerMode' => (string) ( $settings['cookie_banner_mode'] ?? 'technical_only' ),
		),
		'i18n'     => array(
			'openNow'    => __( 'Právě otevřeno', 'zarat-kebab' ),
			'closedNow'  => __( 'Momentálně zavřeno', 'zarat-kebab' ),
			'todayUntil' => __( 'Dnes do', 'zarat-kebab' ),
			'opensToday' => __( 'Otevíráme dnes v', 'zarat-kebab' ),
			'opensAt'    => __( 'Otevíráme', 'zarat-kebab' ),
			'tomorrow'   => __( 'zítra', 'zarat-kebab' ),
			'noItems'    => __( 'Pro zvolený filtr jsme v této kategorii nenašli žádné položky.', 'zarat-kebab' ),
			'closeModal' => __( 'Zavřít náhled fotografie', 'zarat-kebab' ),
		),
	);

	wp_add_inline_script(
		'zarat-kebab-main',
		'window.ZARAT_CONFIG = ' . wp_json_encode( $config, JSON_HEX_TAG | JSON_HEX_AMP ) . ';',
		'before'
	);
}
add_action( 'wp_enqueue_scripts', 'zarat_enqueue_frontend_assets' );

/**
 * Načte styly a skripty pouze na obrazovkách administrace Zarat Kebab.
 *
 * @param string $hook_suffix Identifikátor aktuální stránky administrace.
 */
function zarat_enqueue_admin_assets( string $hook_suffix ): void {
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	$is_zarat_screen = false;

	if ( false !== strpos( $hook_suffix, 'zarat-kebab' ) ) {
		$is_zarat_screen = true;
	} elseif ( $screen && in_array( $screen->post_type, array( 'zarat_menu_item', 'zarat_gallery_item' ), true ) ) {
		$is_zarat_screen = true;
	} elseif ( 'index.php' === $hook_suffix ) {
		$is_zarat_screen = true;
	}

	if ( ! $is_zarat_screen ) {
		return;
	}

	if ( false !== strpos( $hook_suffix, 'zarat-kebab-settings' ) ) {
		wp_enqueue_media();
	}

	$admin_css = ZARAT_THEME_DIR . '/assets/css/admin.css';
	wp_enqueue_style(
		'zarat-kebab-admin',
		ZARAT_THEME_URI . '/assets/css/admin.css',
		array(),
		file_exists( $admin_css ) ? (string) filemtime( $admin_css ) : ZARAT_THEME_VERSION
	);

	$admin_js = ZARAT_THEME_DIR . '/assets/js/admin.js';
	wp_enqueue_script(
		'zarat-kebab-admin',
		ZARAT_THEME_URI . '/assets/js/admin.js',
		array( 'jquery' ),
		file_exists( $admin_js ) ? (string) filemtime( $admin_js ) : ZARAT_THEME_VERSION,
		true
	);
}
add_action( 'admin_enqueue_scripts', 'zarat_enqueue_admin_assets' );
