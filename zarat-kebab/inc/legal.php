<?php
/**
 * Právní soulad pro český informační web restaurace (§ 435 OZ, GDPR, Cookies ÚOOÚ, ADR ČOI, Alergeny).
 *
 * @package ZaratKebab
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Vrátí URL odkaz na integrovanou právní stránku šablony.
 *
 * @param string $doc Identifikátor dokumentu ('gdpr' nebo 'podminky').
 */
function zarat_get_legal_url( string $doc ): string {
	$allowed = array( 'gdpr', 'podminky' );
	$slug    = in_array( $doc, $allowed, true ) ? $doc : 'gdpr';

	return add_query_arg( 'zarat_pravni', $slug, home_url( '/' ) );
}

/**
 * Vrátí identifikátor aktuálně požadovaného právního dokumentu nebo prázdný řetězec.
 */
function zarat_get_current_legal_doc(): string {
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$raw = isset( $_GET['zarat_pravni'] ) ? sanitize_key( wp_unslash( $_GET['zarat_pravni'] ) ) : '';

	return in_array( $raw, array( 'gdpr', 'podminky' ), true ) ? $raw : '';
}

/**
 * Vrátí seznam 14 povinně sledovaných alergenů dle Nařízení (EU) č. 1169/2011 a vyhlášky č. 417/2016 Sb.
 *
 * @return array<int, array{code:int, name:string, note:string}>
 */
function zarat_get_allergens_list(): array {
	return array(
		array( 'code' => 1, 'name' => __( 'Obiloviny obsahující lepek', 'zarat-kebab' ), 'note' => __( 'pšenice, žito, ječmen, oves, špalda', 'zarat-kebab' ) ),
		array( 'code' => 2, 'name' => __( 'Korýši', 'zarat-kebab' ), 'note' => __( 'a výrobky z nich', 'zarat-kebab' ) ),
		array( 'code' => 3, 'name' => __( 'Vejce', 'zarat-kebab' ), 'note' => __( 'a výrobky z nich', 'zarat-kebab' ) ),
		array( 'code' => 4, 'name' => __( 'Ryby', 'zarat-kebab' ), 'note' => __( 'a výrobky z nich', 'zarat-kebab' ) ),
		array( 'code' => 5, 'name' => __( 'Podzemnice olejná (arašídy)', 'zarat-kebab' ), 'note' => __( 'a výrobky z nich', 'zarat-kebab' ) ),
		array( 'code' => 6, 'name' => __( 'Sójové boby (sója)', 'zarat-kebab' ), 'note' => __( 'a výrobky z nich', 'zarat-kebab' ) ),
		array( 'code' => 7, 'name' => __( 'Mléko', 'zarat-kebab' ), 'note' => __( 'a výrobky z něj včetně laktózy', 'zarat-kebab' ) ),
		array( 'code' => 8, 'name' => __( 'Skořápkové plody', 'zarat-kebab' ), 'note' => __( 'mandle, lískové a vlašské ořechy, kešu, pistácie aj.', 'zarat-kebab' ) ),
		array( 'code' => 9, 'name' => __( 'Celer', 'zarat-kebab' ), 'note' => __( 'a výrobky z něj', 'zarat-kebab' ) ),
		array( 'code' => 10, 'name' => __( 'Hořčice', 'zarat-kebab' ), 'note' => __( 'a výrobky z ní', 'zarat-kebab' ) ),
		array( 'code' => 11, 'name' => __( 'Sezamová semena (sezam)', 'zarat-kebab' ), 'note' => __( 'a výrobky z nich', 'zarat-kebab' ) ),
		array( 'code' => 12, 'name' => __( 'Oxid siřičitý a siřičitany', 'zarat-kebab' ), 'note' => __( 'v koncentracích vyšších než 10 mg/kg nebo 10 mg/l', 'zarat-kebab' ) ),
		array( 'code' => 13, 'name' => __( 'Vlčí bob (lupina)', 'zarat-kebab' ), 'note' => __( 'a výrobky z něj', 'zarat-kebab' ) ),
		array( 'code' => 14, 'name' => __( 'Měkkýši', 'zarat-kebab' ), 'note' => __( 'a výrobky z nich', 'zarat-kebab' ) ),
	);
}

/**
 * Přesměruje zobrazení na právní šablonu při parametru ?zarat_pravni=...
 *
 * @param string $template Původní cesta k šabloně.
 */
function zarat_legal_template_include( string $template ): string {
	if ( '' === zarat_get_current_legal_doc() ) {
		return $template;
	}

	$legal_tpl = ZARAT_THEME_DIR . '/legal-page.php';
	if ( file_exists( $legal_tpl ) ) {
		return $legal_tpl;
	}

	return $template;
}
add_filter( 'template_include', 'zarat_legal_template_include', 99 );

/**
 * Nastaví titulek stránky při zobrazení právního dokumentu.
 *
 * @param array<string, string> $parts Části titulku.
 * @return array<string, string>
 */
function zarat_legal_document_title_parts( array $parts ): array {
	$doc = zarat_get_current_legal_doc();
	if ( 'gdpr' === $doc ) {
		$parts['title'] = __( 'Ochrana osobních údajů & Cookies', 'zarat-kebab' );
	} elseif ( 'podminky' === $doc ) {
		$parts['title'] = __( 'Povinné údaje, podmínky užívání & Spotřebitelské informace', 'zarat-kebab' );
	}

	return $parts;
}
add_filter( 'document_title_parts', 'zarat_legal_document_title_parts' );

/**
 * Krátký kód [zarat_pravni doc="gdpr|podminky"] pro případné vložení do WordPress stránky.
 *
 * @param array<string, mixed> $atts Atributy shortcodu.
 */
function zarat_legal_shortcode( array $atts = array() ): string {
	$parsed = shortcode_atts( array( 'doc' => 'gdpr' ), $atts, 'zarat_pravni' );
	$doc    = in_array( $parsed['doc'], array( 'gdpr', 'podminky' ), true ) ? (string) $parsed['doc'] : 'gdpr';

	set_query_var( 'zarat_legal_doc_override', $doc );
	ob_start();
	get_template_part( 'template-parts/legal-document' );
	set_query_var( 'zarat_legal_doc_override', '' );

	return (string) ob_get_clean();
}
if ( function_exists( 'add_shortcode' ) ) {
	add_shortcode( 'zarat_pravni', 'zarat_legal_shortcode' );
}
