<?php
/**
 * Bezpečnostní standardy a hardening WordPressu.
 *
 * @package ZaratKebab
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Vypne XML-RPC a odhalování verze WordPressu.
 */
add_filter( 'xmlrpc_enabled', '__return_false' );
add_filter( 'the_generator', '__return_empty_string' );

remove_action( 'wp_head', 'wp_generator' );
remove_action( 'wp_head', 'rsd_link' );
remove_action( 'wp_head', 'wlwmanifest_link' );
remove_action( 'wp_head', 'wp_shortlink_wp_head' );

/**
 * Nastaví základní bezpečnostní HTTP hlavičky pro veřejné stránky.
 */
function zarat_send_security_headers(): void {
	if ( is_admin() || headers_sent() ) {
		return;
	}

	header( 'X-Content-Type-Options: nosniff' );
	header( 'X-Frame-Options: SAMEORIGIN' );
	header( 'Referrer-Policy: strict-origin-when-cross-origin' );
	header( 'Permissions-Policy: camera=(), microphone=(), geolocation=()' );
	header( "Content-Security-Policy: frame-ancestors 'self'; object-src 'none'; base-uri 'self'" );

	$host = (string) wp_parse_url( home_url(), PHP_URL_HOST );
	$is_local = in_array( $host, array( 'localhost', '127.0.0.1' ), true ) || '.local' === substr( $host, -6 );
	if ( is_ssl() && ! $is_local ) {
		header( 'Strict-Transport-Security: max-age=31536000; includeSubDomains' );
	}
}
add_action( 'send_headers', 'zarat_send_security_headers' );

/**
 * Zabrání zjišťování uživatelských jmen přes ?author=N, ?author_name= nebo archiv /author/.
 */
function zarat_block_author_enumeration(): void {
	if ( is_admin() ) {
		return;
	}

	// phpcs:ignore WordPress.Security.NonceVerification.Recommended
	if ( is_author() || isset( $_GET['author'] ) || isset( $_GET['author_name'] ) ) {
		wp_safe_redirect( home_url( '/' ), 301 );
		exit;
	}
}
add_action( 'template_redirect', 'zarat_block_author_enumeration' );

/**
 * Skryje uživatelská jména z veřejných oEmbed odpovědí.
 *
 * @param array<string, mixed> $data Data oEmbed odpovědi.
 * @return array<string, mixed>
 */
function zarat_strip_oembed_author( array $data ): array {
	unset( $data['author_name'], $data['author_url'] );
	return $data;
}
add_filter( 'oembed_response_data', 'zarat_strip_oembed_author' );

/**
 * Skryje přihlašovací/zobrazované jméno autora v RSS/Atom feedech.
 *
 * @param string $author Původní jméno autora.
 */
function zarat_hide_feed_author( string $author ): string {
	if ( ! is_feed() ) {
		return $author;
	}

	$settings = function_exists( 'zarat_get_settings' ) ? zarat_get_settings() : array();
	return (string) ( $settings['brand_name'] ?? 'Zarat Kebab' );
}
add_filter( 'the_author', 'zarat_hide_feed_author' );

/**
 * Vrátí jednotnou chybu přihlášení bez rozlišení neexistujícího uživatele vs. špatného hesla.
 */
function zarat_generic_login_error(): string {
	return __( 'Neplatné přihlašovací údaje.', 'zarat-kebab' );
}
add_filter( 'login_errors', 'zarat_generic_login_error' );

/**
 * Vypne veřejné výpisy uživatelů přes REST API pro nepřihlášené návštěvníky.
 *
 * @param array<string, mixed> $endpoints Registrované REST endpointy.
 * @return array<string, mixed>
 */
function zarat_restrict_rest_user_endpoints( array $endpoints ): array {
	if ( ! is_user_logged_in() ) {
		unset( $endpoints['/wp/v2/users'] );
		unset( $endpoints['/wp/v2/users/(?P<id>[\d]+)'] );
	}
	return $endpoints;
}
add_filter( 'rest_endpoints', 'zarat_restrict_rest_user_endpoints' );

/**
 * Zakáže pingbacky v hlavičkách.
 *
 * @param array<string, string> $headers HTTP hlavičky.
 * @return array<string, string>
 */
function zarat_remove_x_pingback( array $headers ): array {
	unset( $headers['X-Pingback'] );
	return $headers;
}
add_filter( 'wp_headers', 'zarat_remove_x_pingback' );
