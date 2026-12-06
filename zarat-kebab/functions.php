<?php
/**
 * Bootstrap šablony Zarat Kebab.
 *
 * @package ZaratKebab
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'ZARAT_THEME_VERSION', '1.3.0' );
define( 'ZARAT_THEME_DIR', get_template_directory() );
define( 'ZARAT_THEME_URI', get_template_directory_uri() );
define( 'ZARAT_OPTION_KEY', 'zarat_kebab_settings' );

$zarat_modules = array(
	'/inc/theme-setup.php',
	'/inc/security.php',
	'/inc/assets.php',
	'/inc/svg-art.php',
	'/inc/cpt-menu.php',
	'/inc/cpt-gallery.php',
	'/inc/legal.php',
	'/inc/admin-settings.php',
	'/inc/admin-ux.php',
	'/inc/seo-schema.php',
	'/inc/demo-seeder.php',
);

foreach ( $zarat_modules as $zarat_module ) {
	$zarat_path = ZARAT_THEME_DIR . $zarat_module;
	if ( file_exists( $zarat_path ) ) {
		require_once $zarat_path;
	}
}
