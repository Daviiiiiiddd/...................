<?php
/**
 * Šablona pro právní dokumenty (GDPR, Cookies, § 435 OZ, ČOI ADR).
 *
 * @package ZaratKebab
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<main id="main-content" class="zarat-main zarat-legal-main" tabindex="-1">
	<?php get_template_part( 'template-parts/legal-document' ); ?>
</main>

<?php
get_footer();
