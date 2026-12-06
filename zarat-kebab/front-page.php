<?php
/**
 * Hlavní prezentační stránka podniku Zarat Kebab Jičín.
 *
 * @package ZaratKebab
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<main id="main-content" class="zarat-main" tabindex="-1">
	<?php
	get_template_part( 'template-parts/hero' );
	get_template_part( 'template-parts/menu-section' );
	get_template_part( 'template-parts/about-section' );
	get_template_part( 'template-parts/gallery-section' );
	get_template_part( 'template-parts/contact-section' );
	?>
</main>

<?php
get_footer();
