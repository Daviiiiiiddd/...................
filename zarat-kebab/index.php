<?php
/**
 * Záložní šablona (fallback), pokud není nastavena statická úvodní stránka nebo při prohlížení standardní stránky.
 *
 * @package ZaratKebab
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( is_front_page() || is_home() ) {
	require ZARAT_THEME_DIR . '/front-page.php';
	return;
}

get_header();
?>
<main id="main-content" class="zarat-main zarat-page-main" tabindex="-1">
	<div class="zarat-container">
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<article <?php post_class( 'zarat-poster-panel zarat-single-article' ); ?>>
				<h1><?php the_title(); ?></h1>
				<div class="zarat-entry-content">
					<?php the_content(); ?>
				</div>
			</article>
		<?php endwhile; ?>
	</div>
</main>
<?php
get_footer();
