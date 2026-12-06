<?php
/**
 * Sekce O nás, hodnocení zákazníků a vybavení provozovny.
 *
 * @package ZaratKebab
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$zarat_settings = zarat_get_settings();
$about_img_id   = (int) ( $zarat_settings['about_image_id'] ?? 0 );
?>
<section id="o-nas" class="zarat-section zarat-about-section" aria-labelledby="zarat-about-title">
	<div class="zarat-container zarat-about-grid">
		<div class="zarat-about-copy">
			<h2 id="zarat-about-title"><?php echo esc_html( (string) $zarat_settings['about_heading'] ); ?></h2>
			<p class="zarat-about-story"><?php echo esc_html( (string) $zarat_settings['about_story'] ); ?></p>

			<?php if ( empty( $zarat_settings['about_story_verified'] ) && current_user_can( 'manage_options' ) ) : ?>
				<p class="zarat-about-verify-note">
					<?php esc_html_e( 'Poznámka pro správce: Text příběhu můžete upravit a potvrdit v sekci Zarat Kebab → O nás.', 'zarat-kebab' ); ?>
				</p>
			<?php endif; ?>

			<ul class="zarat-amenities-list" aria-label="<?php esc_attr_e( 'Služby a zázemí v provozovně', 'zarat-kebab' ); ?>">
				<?php if ( ! empty( $zarat_settings['amenity_takeaway'] ) ) : ?>
					<li><?php echo zarat_svg_icon( 'takeaway' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php esc_html_e( 'S sebou i na místě', 'zarat-kebab' ); ?></span></li>
				<?php endif; ?>
				<?php if ( ! empty( $zarat_settings['amenity_cards'] ) ) : ?>
					<li><?php echo zarat_svg_icon( 'card' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php esc_html_e( 'Platba kartou', 'zarat-kebab' ); ?></span></li>
				<?php endif; ?>
				<?php if ( ! empty( $zarat_settings['amenity_pluxee'] ) ) : ?>
					<li><?php echo zarat_svg_icon( 'card' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php esc_html_e( 'Karty Pluxee / stravenky', 'zarat-kebab' ); ?></span></li>
				<?php endif; ?>
				<?php if ( ! empty( $zarat_settings['amenity_wifi'] ) ) : ?>
					<li><?php echo zarat_svg_icon( 'wifi' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php esc_html_e( 'Wi-Fi připojení', 'zarat-kebab' ); ?></span></li>
				<?php endif; ?>
				<?php if ( ! empty( $zarat_settings['amenity_wheelchair'] ) ) : ?>
					<li><?php echo zarat_svg_icon( 'wheelchair' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php esc_html_e( 'Bezbariérový přístup', 'zarat-kebab' ); ?></span></li>
				<?php endif; ?>
			</ul>

			<?php if ( ! empty( $zarat_settings['operator_name'] ) || ! empty( $zarat_settings['ico'] ) ) : ?>
				<p class="zarat-operator-meta">
					<?php
					echo esc_html(
						trim(
							sprintf(
								/* translators: 1: provozovatel, 2: ICO */
								__( 'Provozovatel: %1$s · IČO %2$s (jičínská provozovna od září 2025)', 'zarat-kebab' ),
								(string) $zarat_settings['operator_name'],
								(string) $zarat_settings['ico']
							)
						)
					);
					?>
				</p>
			<?php endif; ?>
		</div>

		<div class="zarat-about-aside">
			<?php if ( $about_img_id ) : ?>
				<figure class="zarat-about-photo-frame">
					<?php
					echo wp_get_attachment_image(
						$about_img_id,
						'zarat-gallery-card',
						false,
						array(
							'loading'  => 'lazy',
							'decoding' => 'async',
						)
					);
					?>
				</figure>
			<?php endif; ?>

			<div class="zarat-rating-poster">
				<div class="zarat-rating-head">
					<span class="zarat-rating-score"><?php echo esc_html( (string) $zarat_settings['rating_score'] ); ?></span>
					<div class="zarat-rating-meta">
						<span class="zarat-rating-stars" aria-hidden="true">
							<?php
							for ( $i = 0; $i < 5; $i++ ) {
								echo zarat_svg_icon( 'star' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
							}
							?>
						</span>
						<span class="zarat-rating-source"><?php echo esc_html( (string) $zarat_settings['rating_source'] ); ?></span>
					</div>
				</div>

				<ul class="zarat-rating-points">
					<?php if ( ! empty( $zarat_settings['rating_highlight_1'] ) ) : ?>
						<li><?php echo esc_html( (string) $zarat_settings['rating_highlight_1'] ); ?></li>
					<?php endif; ?>
					<?php if ( ! empty( $zarat_settings['rating_highlight_2'] ) ) : ?>
						<li><?php echo esc_html( (string) $zarat_settings['rating_highlight_2'] ); ?></li>
					<?php endif; ?>
					<?php if ( ! empty( $zarat_settings['rating_highlight_3'] ) ) : ?>
						<li><?php echo esc_html( (string) $zarat_settings['rating_highlight_3'] ); ?></li>
					<?php endif; ?>
				</ul>
			</div>
		</div>
	</div>
</section>
