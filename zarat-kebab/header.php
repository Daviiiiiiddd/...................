<?php
/**
 * Hlavička webu Zarat Kebab.
 *
 * @package ZaratKebab
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$zarat_settings = zarat_get_settings();
$zarat_status   = zarat_get_live_open_status( $zarat_settings );
$zarat_phone    = (string) ( $zarat_settings['phone'] ?? '+420 721 830 303' );
$zarat_tel_href = zarat_phone_href( $zarat_phone );
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<?php wp_head(); ?>
</head>
<body <?php body_class( 'zarat-body' ); ?>>
<?php wp_body_open(); ?>

<a class="zarat-skip-link" href="#main-content"><?php esc_html_e( 'Přeskočit na obsah', 'zarat-kebab' ); ?></a>

<div class="zarat-poster-shell">
	<header class="zarat-header" role="banner">
		<div class="zarat-header-inner">
			<a class="zarat-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<?php if ( has_custom_logo() ) : ?>
					<?php the_custom_logo(); ?>
				<?php else : ?>
					<span class="zarat-brand-text"><?php echo esc_html( (string) $zarat_settings['brand_name'] ); ?></span>
				<?php endif; ?>
			</a>

			<div class="zarat-header-mobile-controls">
				<?php if ( $zarat_tel_href ) : ?>
					<a class="zarat-phone-pill zarat-phone-pill-compact" href="<?php echo esc_url( $zarat_tel_href ); ?>" aria-label="<?php esc_attr_e( 'Zavolat do Zarat Kebab', 'zarat-kebab' ); ?>">
						<?php echo zarat_svg_icon( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<span><?php esc_html_e( 'Zavolat', 'zarat-kebab' ); ?></span>
					</a>
				<?php endif; ?>
				<button type="button" class="zarat-nav-toggle" data-nav-toggle aria-expanded="false" aria-controls="zarat-primary-nav" aria-label="<?php esc_attr_e( 'Otevřít hlavní menu', 'zarat-kebab' ); ?>">
					<span class="zarat-nav-icon-open" aria-hidden="true"><?php echo zarat_svg_icon( 'menu' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					<span class="zarat-nav-icon-close" aria-hidden="true"><?php echo zarat_svg_icon( 'close' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					<span class="zarat-nav-label-open"><?php esc_html_e( 'Menu', 'zarat-kebab' ); ?></span>
					<span class="zarat-nav-label-close"><?php esc_html_e( 'Zavřít', 'zarat-kebab' ); ?></span>
				</button>
			</div>

			<nav id="zarat-primary-nav" class="zarat-nav" data-nav-panel aria-label="<?php esc_attr_e( 'Hlavní navigace', 'zarat-kebab' ); ?>">
				<?php
				if ( has_nav_menu( 'primary' ) ) {
					wp_nav_menu(
						array(
							'theme_location' => 'primary',
							'container'      => false,
							'menu_class'     => 'zarat-nav-list',
							'depth'          => 1,
						)
					);
				} else {
					?>
					<ul class="zarat-nav-list">
						<li><a href="<?php echo esc_url( home_url( '/#menu' ) ); ?>"><?php esc_html_e( 'Menu', 'zarat-kebab' ); ?></a></li>
						<li><a href="<?php echo esc_url( home_url( '/#o-nas' ) ); ?>"><?php esc_html_e( 'O nás', 'zarat-kebab' ); ?></a></li>
						<li><a href="<?php echo esc_url( home_url( '/#galerie' ) ); ?>"><?php esc_html_e( 'Galerie', 'zarat-kebab' ); ?></a></li>
						<li><a href="<?php echo esc_url( home_url( '/#kontakt' ) ); ?>"><?php esc_html_e( 'Kudy k nám', 'zarat-kebab' ); ?></a></li>
					</ul>
					<?php
				}
				?>

				<div class="zarat-header-actions zarat-header-actions-mobile">
					<span class="zarat-status-pill <?php echo $zarat_status['is_open'] ? 'is-open' : 'is-closed'; ?>" data-open-status>
						<span class="zarat-status-dot" aria-hidden="true"></span>
						<span data-status-label><?php echo esc_html( $zarat_status['label'] ); ?></span>
						<span class="zarat-status-sep" aria-hidden="true">·</span>
						<span data-status-detail><?php echo esc_html( $zarat_status['detail'] ); ?></span>
					</span>
					<?php if ( $zarat_tel_href ) : ?>
						<a class="zarat-phone-pill" href="<?php echo esc_url( $zarat_tel_href ); ?>">
							<?php echo zarat_svg_icon( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<span><?php echo esc_html( $zarat_phone ); ?></span>
						</a>
					<?php endif; ?>
				</div>
			</nav>

			<div class="zarat-header-actions zarat-header-actions-desktop">
				<span class="zarat-status-pill <?php echo $zarat_status['is_open'] ? 'is-open' : 'is-closed'; ?>" data-open-status>
					<span class="zarat-status-dot" aria-hidden="true"></span>
					<span data-status-label><?php echo esc_html( $zarat_status['label'] ); ?></span>
					<span class="zarat-status-sep" aria-hidden="true">·</span>
					<span data-status-detail><?php echo esc_html( $zarat_status['detail'] ); ?></span>
				</span>
				<?php if ( $zarat_tel_href ) : ?>
					<a class="zarat-phone-pill" href="<?php echo esc_url( $zarat_tel_href ); ?>">
						<?php echo zarat_svg_icon( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<span><?php echo esc_html( $zarat_phone ); ?></span>
					</a>
				<?php endif; ?>
			</div>
		</div>
	</header>
