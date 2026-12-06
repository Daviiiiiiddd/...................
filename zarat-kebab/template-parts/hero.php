<?php
/**
 * Úvodní sekce (Hero) a trojice plakátových kategorií v prvním pohledu.
 *
 * @package ZaratKebab
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$zarat_settings = zarat_get_settings();
$hero_img_id    = (int) ( $zarat_settings['hero_image_id'] ?? 0 );
$hero_status    = zarat_get_live_open_status( $zarat_settings );
?>
<section class="zarat-hero" aria-labelledby="zarat-hero-title">
	<div class="zarat-container zarat-hero-grid">
		<div class="zarat-hero-copy">
			<h1 id="zarat-hero-title" class="zarat-hero-title">
				<?php echo esc_html( (string) $zarat_settings['hero_headline'] ); ?>
			</h1>

			<?php if ( ! empty( $zarat_settings['hero_lead'] ) ) : ?>
				<p class="zarat-hero-lead"><?php echo esc_html( (string) $zarat_settings['hero_lead'] ); ?></p>
			<?php endif; ?>

			<div class="zarat-hero-cta-row">
				<a id="zarat-hero-cta" class="zarat-btn-primary" href="#menu">
					<span><?php echo esc_html( (string) $zarat_settings['hero_cta_text'] ); ?></span>
				</a>
				<a class="zarat-btn-outline" href="#kontakt">
					<?php echo zarat_svg_icon( 'map-pin' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<span><?php esc_html_e( 'Vchod z Palackého', 'zarat-kebab' ); ?></span>
				</a>
			</div>

			<ul class="zarat-hero-chips" aria-label="<?php esc_attr_e( 'Přednosti podniku', 'zarat-kebab' ); ?>">
				<li>
					<?php echo zarat_svg_icon( 'star' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<span><?php echo esc_html( (string) $zarat_settings['hero_badge_rating'] ); ?></span>
				</li>
				<li>
					<?php echo zarat_svg_icon( 'card' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<span><?php echo esc_html( (string) $zarat_settings['hero_badge_card'] ); ?></span>
				</li>
				<li>
					<?php echo zarat_svg_icon( 'fries' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<span><?php echo esc_html( (string) $zarat_settings['hero_badge_fries'] ); ?></span>
				</li>
			</ul>

			<div class="zarat-hero-mobile-status">
				<span class="zarat-status-pill <?php echo $hero_status['is_open'] ? 'is-open' : 'is-closed'; ?>" data-open-status>
					<span class="zarat-status-dot" aria-hidden="true"></span>
					<span data-status-label><?php echo esc_html( $hero_status['label'] ); ?></span>
					<span class="zarat-status-sep" aria-hidden="true">·</span>
					<span data-status-detail><?php echo esc_html( $hero_status['detail'] ); ?></span>
				</span>
			</div>
		</div>

		<div class="zarat-hero-visual">
			<?php if ( $hero_img_id ) : ?>
				<div class="zarat-hero-photo-frame">
					<?php
					echo wp_get_attachment_image(
						$hero_img_id,
						'zarat-hero-photo',
						false,
						array(
							'class'         => 'zarat-hero-photo-img',
							'fetchpriority' => 'high',
							'decoding'      => 'async',
						)
					);
					?>
				</div>
			<?php endif; ?>

			<div class="zarat-hero-artwork <?php echo $hero_img_id ? 'has-custom-photo' : ''; ?>">
				<?php echo zarat_svg_hero_illustration(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</div>

			<aside class="zarat-street-plaque" aria-label="<?php esc_attr_e( 'Adresa a otevírací doba', 'zarat-kebab' ); ?>">
				<span class="zarat-plaque-ornament" aria-hidden="true"><?php echo zarat_svg_plaque_scroll(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				<span class="zarat-plaque-street"><?php echo esc_html( (string) $zarat_settings['street'] ); ?></span>
				<span class="zarat-plaque-entrance"><?php esc_html_e( 'Vchod z Palackého ul.', 'zarat-kebab' ); ?></span>
				<span class="zarat-plaque-hours"><?php echo esc_html( (string) $zarat_settings['hero_plaque_hours'] ); ?></span>
				<span class="zarat-plaque-ornament is-flipped" aria-hidden="true"><?php echo zarat_svg_plaque_scroll(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			</aside>
		</div>
	</div>

	<div class="zarat-container zarat-spotlight-strip" aria-label="<?php esc_attr_e( 'Hlavní kategorie nabídky', 'zarat-kebab' ); ?>">
		<a class="zarat-spotlight-card zarat-spotlight-crimson" href="#menu" data-jump-cat="durum">
			<span class="zarat-flourish-tl"><?php echo zarat_svg_corner_flourish(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			<span class="zarat-flourish-tr"><?php echo zarat_svg_corner_flourish(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			<div class="zarat-spotlight-art">
				<?php echo zarat_svg_category_art( 'doner' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</div>
			<div class="zarat-spotlight-body">
				<h2><?php esc_html_e( 'Döner & Dürüm', 'zarat-kebab' ); ?></h2>
				<p><?php esc_html_e( 'Křehké maso v pita chlebu nebo tortille se zeleninou a omáčkou.', 'zarat-kebab' ); ?></p>
			</div>
		</a>

		<a class="zarat-spotlight-card zarat-spotlight-marigold" href="#menu" data-jump-cat="kebab-talir">
			<span class="zarat-flourish-tl"><?php echo zarat_svg_corner_flourish(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			<span class="zarat-flourish-tr"><?php echo zarat_svg_corner_flourish(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			<div class="zarat-spotlight-art">
				<?php echo zarat_svg_category_art( 'plate' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</div>
			<div class="zarat-spotlight-body">
				<h2><?php esc_html_e( 'Kebab Talíře', 'zarat-kebab' ); ?></h2>
				<p><?php esc_html_e( 'Štědrá porce masa, čerstvý salát a oblíbené domácí hranolky.', 'zarat-kebab' ); ?></p>
			</div>
		</a>

		<a class="zarat-spotlight-card zarat-spotlight-teal" href="#menu" data-jump-cat="vege-falafel">
			<span class="zarat-flourish-tl"><?php echo zarat_svg_corner_flourish(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			<span class="zarat-flourish-tr"><?php echo zarat_svg_corner_flourish(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			<div class="zarat-spotlight-art">
				<?php echo zarat_svg_category_art( 'vege' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</div>
			<div class="zarat-spotlight-body">
				<h2><?php esc_html_e( 'Falafel & Vege', 'zarat-kebab' ); ?></h2>
				<p><?php esc_html_e( 'Křupavý cizrnový falafel, halloumi i sýrové vegetariánské varianty.', 'zarat-kebab' ); ?></p>
			</div>
		</a>
	</div>
</section>
