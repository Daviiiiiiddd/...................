<?php
/**
 * Sekce Kudy k nám, otevírací doba, mapa, rozvoz a sociální sítě.
 *
 * @package ZaratKebab
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$zarat_settings = zarat_get_settings();
$weekdays       = zarat_get_weekdays_map();
$hours          = is_array( $zarat_settings['hours'] ?? null ) ? $zarat_settings['hours'] : array();
$status         = zarat_get_live_open_status( $zarat_settings );
$phone          = (string) ( $zarat_settings['phone'] ?? '+420 721 830 303' );
$tel_href       = zarat_phone_href( $phone );
$lat            = (float) ( $zarat_settings['gps_lat'] ?? 50.4378481 );
$lng            = (float) ( $zarat_settings['gps_lng'] ?? 15.3519061 );

$bbox_min_lng = number_format( $lng - 0.0032, 6, '.', '' );
$bbox_min_lat = number_format( $lat - 0.0020, 6, '.', '' );
$bbox_max_lng = number_format( $lng + 0.0032, 6, '.', '' );
$bbox_max_lat = number_format( $lat + 0.0020, 6, '.', '' );
$osm_src      = sprintf(
	'https://www.openstreetmap.org/export/embed.html?bbox=%s%%2C%s%%2C%s%%2C%s&layer=mapnik&marker=%s%%2C%s',
	$bbox_min_lng,
	$bbox_min_lat,
	$bbox_max_lng,
	$bbox_max_lat,
	number_format( $lat, 7, '.', '' ),
	number_format( $lng, 7, '.', '' )
);
?>
<section id="kontakt" class="zarat-section zarat-contact-section" aria-labelledby="zarat-contact-title">
	<div class="zarat-container">
		<div class="zarat-section-head">
			<h2 id="zarat-contact-title"><?php esc_html_e( 'Kudy k nám & Otevírací doba', 'zarat-kebab' ); ?></h2>
			<p class="zarat-section-sub">
				<?php esc_html_e( 'Najdete nás v historickém centru Jičína. Důležitý orientační bod: oficiální adresa je Židovská 69, hlavní vchod do provozovny vede z Palackého ulice.', 'zarat-kebab' ); ?>
			</p>
		</div>

		<div class="zarat-contact-grid">
			<div class="zarat-poster-panel zarat-hours-panel">
				<span class="zarat-flourish-tl"><?php echo zarat_svg_corner_flourish(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				<span class="zarat-flourish-tr"><?php echo zarat_svg_corner_flourish(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>

				<div class="zarat-panel-header">
					<h3><?php esc_html_e( 'Otevírací doba', 'zarat-kebab' ); ?></h3>
					<span class="zarat-status-pill <?php echo $status['is_open'] ? 'is-open' : 'is-closed'; ?>" data-open-status>
						<span class="zarat-status-dot" aria-hidden="true"></span>
						<span data-status-label><?php echo esc_html( $status['label'] ); ?></span>
					</span>
				</div>

				<table class="zarat-hours-table">
					<tbody>
						<?php
						foreach ( $weekdays as $day_key => $day_info ) :
							$row = $hours[ $day_key ] ?? array( 'open' => '11:00', 'close' => '22:00', 'closed' => 0 );
							?>
							<tr data-day-row="<?php echo esc_attr( $day_key ); ?>">
								<th scope="row"><?php echo esc_html( $day_info['label'] ); ?></th>
								<td class="zarat-hours-val">
									<?php if ( ! empty( $row['closed'] ) ) : ?>
										<span class="zarat-closed-label"><?php esc_html_e( 'Zavřeno', 'zarat-kebab' ); ?></span>
									<?php else : ?>
										<?php echo esc_html( (string) $row['open'] . ' – ' . (string) $row['close'] ); ?>
									<?php endif; ?>
								</td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>

				<?php if ( ! empty( $zarat_settings['hours_note'] ) ) : ?>
					<p class="zarat-hours-note"><?php echo esc_html( (string) $zarat_settings['hours_note'] ); ?></p>
				<?php endif; ?>
			</div>

			<div class="zarat-poster-panel zarat-info-panel">
				<span class="zarat-flourish-tl"><?php echo zarat_svg_corner_flourish(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				<span class="zarat-flourish-tr"><?php echo zarat_svg_corner_flourish(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>

				<h3><?php esc_html_e( 'Kontakty & Navigace', 'zarat-kebab' ); ?></h3>

				<div class="zarat-entrance-callout">
					<?php echo zarat_svg_icon( 'map-pin' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<div>
						<strong><?php echo esc_html( (string) $zarat_settings['street'] . ', ' . (string) $zarat_settings['city_zip'] ); ?></strong>
						<span><?php echo esc_html( (string) $zarat_settings['entrance_note'] ); ?></span>
					</div>
				</div>

				<dl class="zarat-contact-dl">
					<?php if ( $tel_href ) : ?>
						<div>
							<dt><?php esc_html_e( 'Telefon', 'zarat-kebab' ); ?></dt>
							<dd><a class="zarat-inline-link" href="<?php echo esc_url( $tel_href ); ?>"><?php echo esc_html( $phone ); ?></a></dd>
						</div>
					<?php endif; ?>
					<?php if ( ! empty( $zarat_settings['email'] ) ) : ?>
						<div>
							<dt><?php esc_html_e( 'E-mail', 'zarat-kebab' ); ?></dt>
							<dd><a class="zarat-inline-link" href="<?php echo esc_url( 'mailto:' . (string) $zarat_settings['email'] ); ?>"><?php echo esc_html( (string) $zarat_settings['email'] ); ?></a></dd>
						</div>
					<?php endif; ?>
					<div>
						<dt><?php esc_html_e( 'GPS', 'zarat-kebab' ); ?></dt>
						<dd class="zarat-tabular"><?php echo esc_html( (string) $zarat_settings['gps_lat'] . 'N, ' . (string) $zarat_settings['gps_lng'] . 'E' ); ?></dd>
					</div>
				</dl>

				<div class="zarat-nav-buttons">
					<?php if ( ! empty( $zarat_settings['mapy_url'] ) ) : ?>
						<a class="zarat-btn-primary" href="<?php echo esc_url( (string) $zarat_settings['mapy_url'] ); ?>" target="_blank" rel="noopener noreferrer">
							<?php echo zarat_svg_icon( 'map-pin' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<span><?php esc_html_e( 'Otevřít v Mapy.com', 'zarat-kebab' ); ?></span>
						</a>
					<?php endif; ?>
					<?php if ( ! empty( $zarat_settings['google_maps_url'] ) ) : ?>
						<a class="zarat-btn-outline" href="<?php echo esc_url( (string) $zarat_settings['google_maps_url'] ); ?>" target="_blank" rel="noopener noreferrer">
							<?php echo zarat_svg_icon( 'external' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<span><?php esc_html_e( 'Google Mapy', 'zarat-kebab' ); ?></span>
						</a>
					<?php endif; ?>
				</div>

				<div class="zarat-social-box">
					<h4><?php esc_html_e( 'Sociální sítě & Rozvoz', 'zarat-kebab' ); ?></h4>
					<div class="zarat-social-links">
						<?php if ( ! empty( $zarat_settings['facebook_url'] ) ) : ?>
							<a class="zarat-social-pill" href="<?php echo esc_url( (string) $zarat_settings['facebook_url'] ); ?>" target="_blank" rel="noopener noreferrer">
								<?php echo zarat_svg_icon( 'facebook' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								<span><?php esc_html_e( 'Facebook', 'zarat-kebab' ); ?></span>
							</a>
						<?php endif; ?>
						<?php if ( ! empty( $zarat_settings['instagram_url'] ) ) : ?>
							<a class="zarat-social-pill" href="<?php echo esc_url( (string) $zarat_settings['instagram_url'] ); ?>" target="_blank" rel="noopener noreferrer">
								<?php echo zarat_svg_icon( 'instagram' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								<span><?php esc_html_e( 'Instagram', 'zarat-kebab' ); ?></span>
							</a>
						<?php endif; ?>
						<?php if ( ! empty( $zarat_settings['delivery_url'] ) ) : ?>
							<a class="zarat-social-pill zarat-social-delivery" href="<?php echo esc_url( (string) $zarat_settings['delivery_url'] ); ?>" target="_blank" rel="noopener noreferrer">
								<?php echo zarat_svg_icon( 'delivery' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								<span><?php echo esc_html( (string) $zarat_settings['delivery_name'] ); ?></span>
							</a>
						<?php endif; ?>
					</div>
					<?php if ( ! empty( $zarat_settings['delivery_note'] ) ) : ?>
						<p class="zarat-delivery-note"><?php echo esc_html( (string) $zarat_settings['delivery_note'] ); ?></p>
					<?php endif; ?>
				</div>
			</div>
		</div>

		<div class="zarat-map-card" data-map-facade data-map-src="<?php echo esc_url( $osm_src ); ?>">
			<div class="zarat-map-schematic">
				<div class="zarat-map-pin-marker" aria-hidden="true">
					<?php echo zarat_svg_icon( 'map-pin' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</div>
				<div class="zarat-map-schematic-copy">
					<h3><?php esc_html_e( 'Centrum Jičína · Židovská 69 (vstup z Palackého ulice)', 'zarat-kebab' ); ?></h3>
					<p><?php esc_html_e( 'Provozovna leží jen pár kroků od Valdštejnova náměstí. Na místě můžete platit kartou, stravenkami Pluxee a k dispozici je bezbariérový přístup.', 'zarat-kebab' ); ?></p>
					<?php if ( ! empty( $zarat_settings['enable_osm_embed'] ) ) : ?>
						<p class="zarat-map-privacy-note">
							<?php esc_html_e( 'Z důvodu ochrany soukromí se externí mapa předem nenačítá. Kliknutím na „Načíst interaktivní mapu“ souhlasíte se spojením se serverem openstreetmap.org a předáním IP adresy.', 'zarat-kebab' ); ?>
							<a class="zarat-inline-link" href="<?php echo esc_url( zarat_get_legal_url( 'gdpr' ) ); ?>"><?php esc_html_e( 'Ochrana soukromí', 'zarat-kebab' ); ?></a>
						</p>
					<?php endif; ?>
					<div class="zarat-map-schematic-actions">
						<?php if ( ! empty( $zarat_settings['enable_osm_embed'] ) ) : ?>
							<button type="button" class="zarat-btn-primary" data-map-load>
								<?php esc_html_e( 'Načíst interaktivní mapu', 'zarat-kebab' ); ?>
							</button>
						<?php endif; ?>
						<?php if ( ! empty( $zarat_settings['mapy_url'] ) ) : ?>
							<a class="zarat-btn-outline" href="<?php echo esc_url( (string) $zarat_settings['mapy_url'] ); ?>" target="_blank" rel="noopener noreferrer">
								<?php esc_html_e( 'Trasa na Mapy.com', 'zarat-kebab' ); ?>
							</a>
						<?php endif; ?>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
