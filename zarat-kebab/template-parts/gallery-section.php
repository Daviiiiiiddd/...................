<?php
/**
 * Sekce Fotogalerie jídel a provozovny s přístupným lightboxem.
 *
 * @package ZaratKebab
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$gallery_items = zarat_get_gallery_items_data();
$groups        = get_terms(
	array(
		'taxonomy'   => 'zarat_gallery_group',
		'hide_empty' => true,
	)
);
?>
<section id="galerie" class="zarat-section zarat-gallery-section" aria-labelledby="zarat-gallery-title">
	<div class="zarat-container">
		<div class="zarat-section-head">
			<h2 id="zarat-gallery-title"><?php esc_html_e( 'Fotogalerie jídel a provozovny', 'zarat-kebab' ); ?></h2>
			<p class="zarat-section-sub">
				<?php esc_html_e( 'Nahlédněte do naší kuchyně i do provozovny v ulici Židovská 69 se vstupem z Palackého ulice.', 'zarat-kebab' ); ?>
			</p>
		</div>

		<?php if ( ! is_wp_error( $groups ) && ! empty( $groups ) ) : ?>
			<div class="zarat-gallery-filters" role="group" aria-label="<?php esc_attr_e( 'Filtrovat fotogalerii', 'zarat-kebab' ); ?>">
				<button type="button" class="zarat-chip-btn is-active" aria-pressed="true" data-gallery-filter="all">
					<?php esc_html_e( 'Vše', 'zarat-kebab' ); ?>
				</button>
				<?php foreach ( $groups as $group ) : ?>
					<button type="button" class="zarat-chip-btn" aria-pressed="false" data-gallery-filter="<?php echo esc_attr( $group->slug ); ?>">
						<?php echo esc_html( $group->name ); ?>
					</button>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

		<?php if ( ! empty( $gallery_items ) ) : ?>
			<div class="zarat-gallery-grid">
				<?php
				foreach ( $gallery_items as $item ) :
					$thumb_id   = (int) $item['thumb_id'];
					$full_url   = $thumb_id ? (string) wp_get_attachment_image_url( $thumb_id, 'full' ) : '';
					$alt_text   = '' !== $item['alt'] ? (string) $item['alt'] : (string) $item['title'];
					$caption    = '' !== $item['caption'] ? (string) $item['caption'] : (string) $item['title'];
					$group_attr = implode( ',', $item['groups'] );
					?>
					<figure class="zarat-gallery-card" data-gallery-item data-gallery-groups="<?php echo esc_attr( $group_attr ); ?>">
						<?php if ( $thumb_id && $full_url ) : ?>
							<button type="button" class="zarat-gallery-trigger"
								data-lightbox-src="<?php echo esc_url( $full_url ); ?>"
								data-lightbox-alt="<?php echo esc_attr( $alt_text ); ?>"
								data-lightbox-caption="<?php echo esc_attr( $caption ); ?>">
								<?php
								echo wp_get_attachment_image(
									$thumb_id,
									'zarat-gallery-card',
									false,
									array(
										'loading'  => 'lazy',
										'decoding' => 'async',
										'alt'      => $alt_text,
									)
								);
								?>
							</button>
						<?php else : ?>
							<div class="zarat-gallery-sample-box">
								<?php echo zarat_svg_gallery_placeholder( (string) $item['fallback'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								<span class="zarat-sample-ribbon"><?php esc_html_e( 'Ilustrační motiv · foto doplňujeme', 'zarat-kebab' ); ?></span>
							</div>
						<?php endif; ?>
						<figcaption class="zarat-gallery-caption">
							<strong><?php echo esc_html( (string) $item['title'] ); ?></strong>
							<?php if ( '' !== $item['caption'] ) : ?>
								<span><?php echo esc_html( (string) $item['caption'] ); ?></span>
							<?php endif; ?>
						</figcaption>
					</figure>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>

	<dialog id="zarat-lightbox" class="zarat-lightbox" aria-label="<?php esc_attr_e( 'Zvětšená fotografie', 'zarat-kebab' ); ?>">
		<div class="zarat-lightbox-inner">
			<button type="button" class="zarat-lightbox-close" data-lightbox-close aria-label="<?php esc_attr_e( 'Zavřít náhled', 'zarat-kebab' ); ?>">
				<?php echo zarat_svg_icon( 'close' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</button>
			<div class="zarat-lightbox-stage">
				<button type="button" class="zarat-lightbox-nav zarat-lightbox-prev" data-lightbox-prev aria-label="<?php esc_attr_e( 'Předchozí fotografie', 'zarat-kebab' ); ?>">
					<?php echo zarat_svg_icon( 'chevron-left' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</button>
				<div class="zarat-lightbox-media" data-lightbox-media></div>
				<button type="button" class="zarat-lightbox-nav zarat-lightbox-next" data-lightbox-next aria-label="<?php esc_attr_e( 'Další fotografie', 'zarat-kebab' ); ?>">
					<?php echo zarat_svg_icon( 'chevron-right' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</button>
			</div>
			<p class="zarat-lightbox-caption" data-lightbox-caption></p>
		</div>
	</dialog>
</section>
