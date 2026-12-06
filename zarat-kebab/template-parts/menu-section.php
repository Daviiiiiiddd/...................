<?php
/**
 * Sekce Jídelní lístek s dynamickými kategoriemi a produkty z WordPressu.
 *
 * @package ZaratKebab
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$categories = zarat_get_ordered_menu_categories();
$items      = zarat_get_menu_items_data();

$has_unverified = false;
foreach ( $items as $check_item ) {
	if ( ! empty( $check_item['needs_verification'] ) ) {
		$has_unverified = true;
		break;
	}
}
?>
<section id="menu" class="zarat-section zarat-menu-section" aria-labelledby="zarat-menu-title">
	<div class="zarat-container">
		<div class="zarat-section-head">
			<h2 id="zarat-menu-title"><?php esc_html_e( 'Jídelní lístek', 'zarat-kebab' ); ?></h2>
			<p class="zarat-section-sub">
				<?php esc_html_e( 'Čerstvě krájené maso, křupavá zelenina, domácí hranolky i vegetariánské speciality z našeho pultu na adrese Židovská 69.', 'zarat-kebab' ); ?>
			</p>
		</div>

		<?php if ( $has_unverified ) : ?>
			<div class="zarat-truth-banner" role="note">
				<?php echo zarat_svg_icon( 'clock' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<p>
					<?php esc_html_e( 'Některé položky nesou štítek „Orientační · k ověření“ podle veřejných podkladů — aktuální denní cenu a složení rádi potvrdíme telefonicky nebo přímo u pultu.', 'zarat-kebab' ); ?>
				</p>
			</div>
		<?php endif; ?>

		<?php if ( ! empty( $categories ) && ! empty( $items ) ) : ?>
			<div class="zarat-menu-controls">
				<div class="zarat-cat-tabs" role="tablist" aria-label="<?php esc_attr_e( 'Kategorie jídelního lístku', 'zarat-kebab' ); ?>">
					<button type="button" class="zarat-tab-btn is-active" role="tab" aria-selected="true" data-menu-cat="all">
						<?php esc_html_e( 'Celá nabídka', 'zarat-kebab' ); ?>
					</button>
					<?php foreach ( $categories as $cat ) : ?>
						<button type="button" class="zarat-tab-btn" role="tab" aria-selected="false" data-menu-cat="<?php echo esc_attr( $cat->slug ); ?>">
							<?php echo esc_html( $cat->name ); ?>
						</button>
					<?php endforeach; ?>
				</div>

				<div class="zarat-tag-filters" aria-label="<?php esc_attr_e( 'Upřesnit výběr', 'zarat-kebab' ); ?>">
					<button type="button" class="zarat-chip-btn is-active" aria-pressed="true" data-menu-tag="all">
						<?php esc_html_e( 'Vše', 'zarat-kebab' ); ?>
					</button>
					<button type="button" class="zarat-chip-btn" aria-pressed="false" data-menu-tag="featured">
						<?php echo zarat_svg_icon( 'star' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<span><?php esc_html_e( 'Oblíbené', 'zarat-kebab' ); ?></span>
					</button>
					<button type="button" class="zarat-chip-btn" aria-pressed="false" data-menu-tag="veg">
						<?php echo zarat_svg_icon( 'leaf' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<span><?php esc_html_e( 'Vegetariánské', 'zarat-kebab' ); ?></span>
					</button>
					<button type="button" class="zarat-chip-btn" aria-pressed="false" data-menu-tag="spicy">
						<?php echo zarat_svg_icon( 'flame' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<span><?php esc_html_e( 'Pikantní', 'zarat-kebab' ); ?></span>
					</button>
				</div>
			</div>

			<div class="zarat-menu-groups">
				<?php
				foreach ( $categories as $cat ) :
					$cat_items = array_filter(
						$items,
						static function ( array $item ) use ( $cat ): bool {
							return in_array( $cat->slug, $item['categories'], true );
						}
					);
					if ( empty( $cat_items ) ) {
						continue;
					}
					$cat_subtitle = (string) get_term_meta( $cat->term_id, '_zarat_cat_subtitle', true );
					$cat_icon     = (string) get_term_meta( $cat->term_id, '_zarat_cat_icon', true );
					if ( '' === $cat_icon ) {
						$cat_icon = 'doner';
					}
					?>
					<div class="zarat-menu-group" data-menu-group="<?php echo esc_attr( $cat->slug ); ?>">
						<div class="zarat-menu-group-header">
							<div class="zarat-menu-group-icon">
								<?php echo zarat_svg_category_art( $cat_icon ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</div>
							<div>
								<h3 class="zarat-menu-group-title"><?php echo esc_html( $cat->name ); ?></h3>
								<?php if ( '' !== $cat_subtitle ) : ?>
									<p class="zarat-menu-group-sub"><?php echo esc_html( $cat_subtitle ); ?></p>
								<?php endif; ?>
							</div>
						</div>

						<div class="zarat-dish-list">
							<?php foreach ( $cat_items as $dish ) : ?>
								<article class="zarat-dish-row <?php echo ! empty( $dish['thumb_id'] ) ? 'has-thumb' : ''; ?>"
									data-menu-item
									data-veg="<?php echo $dish['is_vegetarian'] ? '1' : '0'; ?>"
									data-spicy="<?php echo $dish['is_spicy'] ? '1' : '0'; ?>"
									data-featured="<?php echo $dish['is_featured'] ? '1' : '0'; ?>">
									<?php if ( ! empty( $dish['thumb_id'] ) ) : ?>
										<div class="zarat-dish-thumb">
											<?php
											echo wp_get_attachment_image(
												(int) $dish['thumb_id'],
												'zarat-dish-thumb',
												false,
												array(
													'loading'  => 'lazy',
													'decoding' => 'async',
												)
											);
											?>
										</div>
									<?php endif; ?>

									<div class="zarat-dish-main">
										<div class="zarat-dish-top">
											<h4 class="zarat-dish-name"><?php echo esc_html( (string) $dish['title'] ); ?></h4>
											<?php if ( '' !== $dish['portion'] ) : ?>
												<span class="zarat-dish-portion"><?php echo esc_html( (string) $dish['portion'] ); ?></span>
											<?php endif; ?>
											<?php if ( $dish['is_featured'] ) : ?>
												<span class="zarat-dish-flag zarat-flag-featured">
													<?php echo zarat_svg_icon( 'star' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
													<span><?php esc_html_e( 'Oblíbené', 'zarat-kebab' ); ?></span>
												</span>
											<?php endif; ?>
											<?php if ( $dish['is_vegetarian'] ) : ?>
												<span class="zarat-dish-flag zarat-flag-veg">
													<?php echo zarat_svg_icon( 'leaf' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
													<span><?php esc_html_e( 'Vege', 'zarat-kebab' ); ?></span>
												</span>
											<?php endif; ?>
											<?php if ( $dish['is_spicy'] ) : ?>
												<span class="zarat-dish-flag zarat-flag-spicy">
													<?php echo zarat_svg_icon( 'flame' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
													<span><?php esc_html_e( 'Pikantní', 'zarat-kebab' ); ?></span>
												</span>
											<?php endif; ?>
										</div>

										<?php if ( '' !== $dish['description'] ) : ?>
											<p class="zarat-dish-desc"><?php echo esc_html( (string) $dish['description'] ); ?></p>
										<?php endif; ?>

										<?php if ( '' !== $dish['allergens'] ) : ?>
											<p class="zarat-dish-allergens">
												<?php echo esc_html__( 'Alergeny:', 'zarat-kebab' ) . ' ' . esc_html( (string) $dish['allergens'] ); ?>
											</p>
										<?php endif; ?>
									</div>

									<div class="zarat-dish-price-col">
										<span class="zarat-dish-price"><?php echo esc_html( zarat_format_price( $dish['price'] ) ); ?></span>
										<?php if ( ! empty( $dish['needs_verification'] ) ) : ?>
											<span class="zarat-verify-tag"><?php esc_html_e( 'Orientační · k ověření', 'zarat-kebab' ); ?></span>
										<?php endif; ?>
									</div>
								</article>
							<?php endforeach; ?>
						</div>
					</div>
				<?php endforeach; ?>
			</div>

			<p class="zarat-menu-empty" data-menu-empty hidden></p>

			<?php
			$allergens = function_exists( 'zarat_get_allergens_list' ) ? zarat_get_allergens_list() : array();
			if ( ! empty( $allergens ) ) :
				?>
				<details class="zarat-allergens-legend">
					<summary>
						<span><?php esc_html_e( 'Seznam alergenů (1–14) a právní informace k jídelnímu lístku', 'zarat-kebab' ); ?></span>
					</summary>
					<div class="zarat-allergens-body">
						<p class="zarat-allergens-intro">
							<?php esc_html_e( 'Přesné a závazné složení i obsah alergenů v konkrétním pokrmu vám na požádání před objednáním sdělí obsluha na provozovně (nařízení EU č. 1169/2011, vyhláška č. 417/2016 Sb.). Uvedená prezentace má informativní charakter a nepředstavuje návrh na uzavření smlouvy (§ 1732 odst. 2 OZ).', 'zarat-kebab' ); ?>
						</p>
						<ol class="zarat-allergens-grid">
							<?php foreach ( $allergens as $allergen ) : ?>
								<li>
									<strong><?php echo esc_html( (string) $allergen['code'] . '. ' . $allergen['name'] ); ?></strong>
									<span><?php echo esc_html( ' – ' . $allergen['note'] ); ?></span>
								</li>
							<?php endforeach; ?>
						</ol>
					</div>
				</details>
			<?php endif; ?>
		<?php else : ?>
			<div class="zarat-poster-panel">
				<p><?php esc_html_e( 'Jídelní lístek se připravuje. Položky můžete přidat v administraci WordPressu v sekci Jídelní lístek.', 'zarat-kebab' ); ?></p>
			</div>
		<?php endif; ?>
	</div>
</section>
