<?php
/**
 * Šablona chybové stránky 404.
 *
 * @package ZaratKebab
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<main id="main-content" class="zarat-main zarat-page-main" tabindex="-1">
	<div class="zarat-container">
		<section class="zarat-poster-panel zarat-404-card">
			<span class="zarat-flourish-tl"><?php echo zarat_svg_corner_flourish(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			<span class="zarat-flourish-tr"><?php echo zarat_svg_corner_flourish(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			<h1><?php esc_html_e( 'Stránka nebyla nalezena', 'zarat-kebab' ); ?></h1>
			<p><?php esc_html_e( 'Omlouváme se, ale tato adresa na webu Zarat Kebab Jičín neexistuje. Vše důležité najdete na úvodní stránce.', 'zarat-kebab' ); ?></p>
			<div class="zarat-404-actions">
				<a class="zarat-btn-primary" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Zpět na úvodní stránku', 'zarat-kebab' ); ?></a>
				<a class="zarat-btn-outline" href="<?php echo esc_url( home_url( '/#menu' ) ); ?>"><?php esc_html_e( 'Otevřít jídelní lístek', 'zarat-kebab' ); ?></a>
			</div>
		</section>
	</div>
</main>
<?php
get_footer();
