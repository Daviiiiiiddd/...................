<?php
/**
 * Přehledná administrační stránka nastavení webu Zarat Kebab (Settings API).
 *
 * @package ZaratKebab
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registruje položky menu v levém panelu administrace.
 */
function zarat_register_admin_menus(): void {
	add_menu_page(
		__( 'Zarat Kebab – Nastavení webu', 'zarat-kebab' ),
		__( 'Zarat Kebab', 'zarat-kebab' ),
		'manage_options',
		'zarat-kebab-settings',
		'zarat_render_settings_page',
		'dashicons-store',
		25
	);

	add_submenu_page(
		'zarat-kebab-settings',
		__( 'Nastavení obsahu webu', 'zarat-kebab' ),
		__( 'Nastavení webu', 'zarat-kebab' ),
		'manage_options',
		'zarat-kebab-settings',
		'zarat_render_settings_page'
	);

	add_submenu_page(
		'zarat-kebab-settings',
		__( 'Návod pro správu webu', 'zarat-kebab' ),
		__( 'Návod pro majitele', 'zarat-kebab' ),
		'edit_posts',
		'zarat-kebab-guide',
		'zarat_render_guide_page'
	);
}
add_action( 'admin_menu', 'zarat_register_admin_menus' );

/**
 * Registruje nastavení a jeho bezpečnou sanitizaci.
 */
function zarat_register_settings(): void {
	register_setting(
		'zarat_kebab_settings_group',
		ZARAT_OPTION_KEY,
		array(
			'type'              => 'array',
			'sanitize_callback' => 'zarat_sanitize_settings',
			'default'           => zarat_get_default_settings(),
		)
	);
}
add_action( 'admin_init', 'zarat_register_settings' );

/**
 * Ověří, že předané ID je platný obrázek z Knihovny médií.
 *
 * @param mixed $raw_id Hodnota z formuláře.
 */
function zarat_sanitize_image_id( $raw_id ): int {
	$id = absint( $raw_id );
	if ( $id > 0 && ( ! function_exists( 'wp_attachment_is_image' ) || wp_attachment_is_image( $id ) ) ) {
		return $id;
	}
	return 0;
}

/**
 * Sanitizuje externí URL s omezením pouze na protokoly http a https.
 *
 * @param mixed $raw_url URL z formuláře.
 */
function zarat_sanitize_http_url( $raw_url ): string {
	return esc_url_raw( (string) $raw_url, array( 'http', 'https' ) );
}

/**
 * Sanitizuje data z aktivní záložky a bezpečně je sloučí s uloženými hodnotami ostatních záložek.
 *
 * @param mixed $input Vstup z formuláře.
 * @return array<string, mixed>
 */
function zarat_sanitize_settings( $input ): array {
	if ( ! is_array( $input ) ) {
		return zarat_get_settings();
	}

	$current = zarat_get_settings();
	$tab     = isset( $input['_active_tab'] ) ? sanitize_key( $input['_active_tab'] ) : 'general';

	if ( 'general' === $tab ) {
		$text_fields = array(
			'brand_name',
			'hero_headline',
			'hero_cta_text',
			'hero_badge_rating',
			'hero_badge_card',
			'hero_badge_fries',
			'hero_plaque_hours',
		);
		foreach ( $text_fields as $field ) {
			if ( isset( $input[ $field ] ) ) {
				$current[ $field ] = sanitize_text_field( $input[ $field ] );
			}
		}
		if ( isset( $input['hero_lead'] ) ) {
			$current['hero_lead'] = sanitize_textarea_field( $input['hero_lead'] );
		}
		$current['hero_image_id'] = isset( $input['hero_image_id'] ) ? zarat_sanitize_image_id( $input['hero_image_id'] ) : 0;
	} elseif ( 'about' === $tab ) {
		$fields = array( 'about_heading', 'rating_score', 'rating_source', 'rating_highlight_1', 'rating_highlight_2', 'rating_highlight_3' );
		foreach ( $fields as $field ) {
			if ( isset( $input[ $field ] ) ) {
				$current[ $field ] = sanitize_text_field( $input[ $field ] );
			}
		}
		if ( isset( $input['about_story'] ) ) {
			$current['about_story'] = sanitize_textarea_field( $input['about_story'] );
		}
		$current['about_image_id']       = isset( $input['about_image_id'] ) ? zarat_sanitize_image_id( $input['about_image_id'] ) : 0;
		$current['about_story_verified'] = ! empty( $input['about_story_verified'] ) ? 1 : 0;
		$current['amenity_cards']        = ! empty( $input['amenity_cards'] ) ? 1 : 0;
		$current['amenity_pluxee']       = ! empty( $input['amenity_pluxee'] ) ? 1 : 0;
		$current['amenity_wifi']         = ! empty( $input['amenity_wifi'] ) ? 1 : 0;
		$current['amenity_wheelchair']   = ! empty( $input['amenity_wheelchair'] ) ? 1 : 0;
		$current['amenity_takeaway']     = ! empty( $input['amenity_takeaway'] ) ? 1 : 0;
	} elseif ( 'hours' === $tab ) {
		$days       = array_keys( zarat_get_weekdays_map() );
		$time_regex = '/^(?:[01]\d|2[0-3]):[0-5]\d$/';
		foreach ( $days as $day ) {
			$open  = isset( $input['hours'][ $day ]['open'] ) ? sanitize_text_field( $input['hours'][ $day ]['open'] ) : '11:00';
			$close = isset( $input['hours'][ $day ]['close'] ) ? sanitize_text_field( $input['hours'][ $day ]['close'] ) : '22:00';

			$current['hours'][ $day ] = array(
				'open'   => preg_match( $time_regex, $open ) ? $open : '11:00',
				'close'  => preg_match( $time_regex, $close ) ? $close : '22:00',
				'closed' => ! empty( $input['hours'][ $day ]['closed'] ) ? 1 : 0,
			);
		}
		$current['hours_note']     = isset( $input['hours_note'] ) ? sanitize_text_field( $input['hours_note'] ) : '';
		$current['hours_verified'] = ! empty( $input['hours_verified'] ) ? 1 : 0;
	} elseif ( 'contact' === $tab ) {
		$fields = array( 'street', 'city_zip', 'entrance_note', 'phone', 'operator_name', 'operator_seat', 'ico', 'dic', 'trade_register' );
		foreach ( $fields as $field ) {
			if ( isset( $input[ $field ] ) ) {
				$current[ $field ] = sanitize_text_field( $input[ $field ] );
			}
		}
		$current['email']            = isset( $input['email'] ) ? sanitize_email( $input['email'] ) : '';
		$lat                         = isset( $input['gps_lat'] ) && is_numeric( $input['gps_lat'] ) ? (float) $input['gps_lat'] : 50.4378481;
		$lng                         = isset( $input['gps_lng'] ) && is_numeric( $input['gps_lng'] ) ? (float) $input['gps_lng'] : 15.3519061;
		$current['gps_lat']          = ( $lat >= -90.0 && $lat <= 90.0 ) ? (string) $lat : '50.4378481';
		$current['gps_lng']          = ( $lng >= -180.0 && $lng <= 180.0 ) ? (string) $lng : '15.3519061';
		$current['mapy_url']         = isset( $input['mapy_url'] ) ? zarat_sanitize_http_url( $input['mapy_url'] ) : '';
		$current['google_maps_url']  = isset( $input['google_maps_url'] ) ? zarat_sanitize_http_url( $input['google_maps_url'] ) : '';
		$current['enable_osm_embed'] = ! empty( $input['enable_osm_embed'] ) ? 1 : 0;
	} elseif ( 'social' === $tab ) {
		$current['facebook_url']  = isset( $input['facebook_url'] ) ? zarat_sanitize_http_url( $input['facebook_url'] ) : '';
		$current['instagram_url'] = isset( $input['instagram_url'] ) ? zarat_sanitize_http_url( $input['instagram_url'] ) : '';
		$current['delivery_name'] = isset( $input['delivery_name'] ) ? sanitize_text_field( $input['delivery_name'] ) : '';
		$current['delivery_url']  = isset( $input['delivery_url'] ) ? zarat_sanitize_http_url( $input['delivery_url'] ) : '';
		$current['delivery_note'] = isset( $input['delivery_note'] ) ? sanitize_text_field( $input['delivery_note'] ) : '';
	} elseif ( 'legal' === $tab ) {
		$legal_text = array( 'operator_name', 'operator_seat', 'ico', 'dic', 'trade_register' );
		foreach ( $legal_text as $field ) {
			if ( isset( $input[ $field ] ) ) {
				$current[ $field ] = sanitize_text_field( $input[ $field ] );
			}
		}
		$current['privacy_email']      = isset( $input['privacy_email'] ) ? sanitize_email( $input['privacy_email'] ) : '';
		$banner_mode                   = isset( $input['cookie_banner_mode'] ) ? sanitize_key( $input['cookie_banner_mode'] ) : 'technical_only';
		$current['cookie_banner_mode'] = in_array( $banner_mode, array( 'technical_only', 'consent_banner' ), true ) ? $banner_mode : 'technical_only';
		$current['custom_legal_note']  = isset( $input['custom_legal_note'] ) ? sanitize_textarea_field( $input['custom_legal_note'] ) : '';
	} elseif ( 'seo' === $tab ) {
		$current['seo_title']       = isset( $input['seo_title'] ) ? sanitize_text_field( $input['seo_title'] ) : '';
		$current['seo_description'] = isset( $input['seo_description'] ) ? sanitize_textarea_field( $input['seo_description'] ) : '';
		$current['og_image_id']     = isset( $input['og_image_id'] ) ? zarat_sanitize_image_id( $input['og_image_id'] ) : 0;
	}

	return $current;
}

/**
 * Pomocný prvek pro výběr obrázku z WordPress Knihovny médií.
 *
 * @param string $field_name Název pole ve formuláři.
 * @param int    $image_id   Aktuální ID přílohy.
 * @param string $label      Popisek pole.
 * @param string $hint       Nápověda pod prvkem.
 */
function zarat_render_media_picker( string $field_name, int $image_id, string $label, string $hint = '' ): void {
	$preview_url = $image_id ? wp_get_attachment_image_url( $image_id, 'medium' ) : '';
	?>
	<div class="zarat-media-picker" data-target="<?php echo esc_attr( $field_name ); ?>">
		<p><strong><?php echo esc_html( $label ); ?></strong></p>
		<input type="hidden" id="zarat_field_<?php echo esc_attr( $field_name ); ?>" name="<?php echo esc_attr( ZARAT_OPTION_KEY . '[' . $field_name . ']' ); ?>" value="<?php echo esc_attr( (string) $image_id ); ?>" class="zarat-media-id" />
		<div class="zarat-media-preview">
			<?php if ( $preview_url ) : ?>
				<img src="<?php echo esc_url( $preview_url ); ?>" alt="" style="max-width:240px;height:auto;border-radius:6px;border:1px solid #dcdcde;" />
			<?php else : ?>
				<span class="zarat-media-empty"><?php esc_html_e( 'Zatím není vybrána vlastní fotografie (zobrazuje se výchozí ilustrace šablony).', 'zarat-kebab' ); ?></span>
			<?php endif; ?>
		</div>
		<p>
			<button type="button" class="button button-secondary zarat-media-select"><?php esc_html_e( 'Vybrat / nahrát fotografii', 'zarat-kebab' ); ?></button>
			<button type="button" class="button-link-delete zarat-media-remove" <?php echo $image_id ? '' : 'style="display:none;"'; ?>><?php esc_html_e( 'Odebrat fotografii', 'zarat-kebab' ); ?></button>
		</p>
		<?php if ( $hint ) : ?>
			<p class="description"><?php echo esc_html( $hint ); ?></p>
		<?php endif; ?>
	</div>
	<?php
}

/**
 * Vykreslí hlavní stránku nastavení Zarat Kebab s přehlednými záložkami.
 */
function zarat_render_settings_page(): void {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Nemáte oprávnění ke správě nastavení webu.', 'zarat-kebab' ) );
	}

	// phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$active_tab = isset( $_GET['tab'] ) ? sanitize_key( wp_unslash( $_GET['tab'] ) ) : 'general';
	$tabs       = array(
		'general' => __( 'Úvodní sekce', 'zarat-kebab' ),
		'about'   => __( 'O nás & Služby', 'zarat-kebab' ),
		'hours'   => __( 'Otevírací doba', 'zarat-kebab' ),
		'contact' => __( 'Kontakty & Mapa', 'zarat-kebab' ),
		'social'  => __( 'Sociální sítě & Rozvoz', 'zarat-kebab' ),
		'legal'   => __( 'Právní údaje & Cookies', 'zarat-kebab' ),
		'seo'     => __( 'SEO & Kontrola', 'zarat-kebab' ),
	);

	if ( ! array_key_exists( $active_tab, $tabs ) ) {
		$active_tab = 'general';
	}

	$settings = zarat_get_settings();
	?>
	<div class="wrap zarat-admin-wrap">
		<h1><?php esc_html_e( 'Zarat Kebab – Správa obsahu webu', 'zarat-kebab' ); ?></h1>
		<p class="zarat-admin-intro">
			<?php esc_html_e( 'Zde bezpečně upravíte texty, otevírací dobu, kontakty, mapu i sociální sítě. Vzhled a rozvržení webu zůstávají vždy chráněné.', 'zarat-kebab' ); ?>
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" target="_blank" rel="noopener noreferrer" class="button button-small"><?php esc_html_e( 'Zobrazit živý web', 'zarat-kebab' ); ?></a>
		</p>

		<?php settings_errors(); ?>

		<?php
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended
		if ( isset( $_GET['zarat_reseeded'] ) && '1' === $_GET['zarat_reseeded'] ) :
			?>
			<div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Výchozí ověřená data a ukázkový jídelní lístek byly bezpečně doplněny.', 'zarat-kebab' ); ?></p></div>
		<?php endif; ?>

		<nav class="nav-tab-wrapper" aria-label="<?php esc_attr_e( 'Sekce nastavení', 'zarat-kebab' ); ?>">
			<?php foreach ( $tabs as $tab_key => $tab_label ) : ?>
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=zarat-kebab-settings&tab=' . $tab_key ) ); ?>"
					class="nav-tab <?php echo $active_tab === $tab_key ? 'nav-tab-active' : ''; ?>">
					<?php echo esc_html( $tab_label ); ?>
				</a>
			<?php endforeach; ?>
		</nav>

		<form method="post" action="options.php" class="zarat-settings-form">
			<?php settings_fields( 'zarat_kebab_settings_group' ); ?>
			<input type="hidden" name="<?php echo esc_attr( ZARAT_OPTION_KEY . '[_active_tab]' ); ?>" value="<?php echo esc_attr( $active_tab ); ?>" />

			<?php if ( 'general' === $active_tab ) : ?>
					<table class="form-table" role="presentation">
						<tr>
							<th scope="row"><label for="brand_name"><?php esc_html_e( 'Název podniku', 'zarat-kebab' ); ?></label></th>
							<td><input type="text" id="brand_name" name="<?php echo esc_attr( ZARAT_OPTION_KEY . '[brand_name]' ); ?>" value="<?php echo esc_attr( (string) $settings['brand_name'] ); ?>" class="regular-text" /></td>
						</tr>
						<tr>
							<th scope="row"><label for="hero_headline"><?php esc_html_e( 'Hlavní nadpis úvodní sekce', 'zarat-kebab' ); ?></label></th>
							<td><input type="text" id="hero_headline" name="<?php echo esc_attr( ZARAT_OPTION_KEY . '[hero_headline]' ); ?>" value="<?php echo esc_attr( (string) $settings['hero_headline'] ); ?>" class="large-text" /></td>
						</tr>
						<tr>
							<th scope="row"><label for="hero_lead"><?php esc_html_e( 'Krátké představení pod nadpisem', 'zarat-kebab' ); ?></label></th>
							<td><textarea id="hero_lead" name="<?php echo esc_attr( ZARAT_OPTION_KEY . '[hero_lead]' ); ?>" rows="3" class="large-text"><?php echo esc_textarea( (string) $settings['hero_lead'] ); ?></textarea></td>
						</tr>
						<tr>
							<th scope="row"><label for="hero_cta_text"><?php esc_html_e( 'Text hlavního tlačítka', 'zarat-kebab' ); ?></label></th>
							<td><input type="text" id="hero_cta_text" name="<?php echo esc_attr( ZARAT_OPTION_KEY . '[hero_cta_text]' ); ?>" value="<?php echo esc_attr( (string) $settings['hero_cta_text'] ); ?>" class="regular-text" /></td>
						</tr>
						<tr>
							<th scope="row"><?php esc_html_e( 'Rychlé informační štítky', 'zarat-kebab' ); ?></th>
							<td>
								<input type="text" name="<?php echo esc_attr( ZARAT_OPTION_KEY . '[hero_badge_rating]' ); ?>" value="<?php echo esc_attr( (string) $settings['hero_badge_rating'] ); ?>" class="regular-text" />
								<input type="text" name="<?php echo esc_attr( ZARAT_OPTION_KEY . '[hero_badge_card]' ); ?>" value="<?php echo esc_attr( (string) $settings['hero_badge_card'] ); ?>" class="regular-text" />
								<input type="text" name="<?php echo esc_attr( ZARAT_OPTION_KEY . '[hero_badge_fries]' ); ?>" value="<?php echo esc_attr( (string) $settings['hero_badge_fries'] ); ?>" class="regular-text" />
							</td>
						</tr>
						<tr>
							<th scope="row"><label for="hero_plaque_hours"><?php esc_html_e( 'Řádek hodin na štítku vpravo', 'zarat-kebab' ); ?></label></th>
							<td><input type="text" id="hero_plaque_hours" name="<?php echo esc_attr( ZARAT_OPTION_KEY . '[hero_plaque_hours]' ); ?>" value="<?php echo esc_attr( (string) $settings['hero_plaque_hours'] ); ?>" class="regular-text" /></td>
						</tr>
						<tr>
							<th scope="row"><?php esc_html_e( 'Volitelná fotografie do úvodu', 'zarat-kebab' ); ?></th>
							<td><?php zarat_render_media_picker( 'hero_image_id', (int) $settings['hero_image_id'], __( 'Fotografie pokrmu nebo provozovny', 'zarat-kebab' ), __( 'Pokud zůstane prázdné, zobrazí se originální ilustrace Push Pin Plakát.', 'zarat-kebab' ) ); ?></td>
						</tr>
					</table>
			<?php endif; ?>

			<?php if ( 'about' === $active_tab ) : ?>
				<table class="form-table" role="presentation">
					<tr>
						<th scope="row"><label for="about_heading"><?php esc_html_e( 'Nadpis sekce O nás', 'zarat-kebab' ); ?></label></th>
						<td><input type="text" id="about_heading" name="<?php echo esc_attr( ZARAT_OPTION_KEY . '[about_heading]' ); ?>" value="<?php echo esc_attr( (string) $settings['about_heading'] ); ?>" class="regular-text" /></td>
					</tr>
					<tr>
						<th scope="row"><label for="about_story"><?php esc_html_e( 'Příběh a představení podniku', 'zarat-kebab' ); ?></label></th>
						<td>
							<textarea id="about_story" name="<?php echo esc_attr( ZARAT_OPTION_KEY . '[about_story]' ); ?>" rows="5" class="large-text"><?php echo esc_textarea( (string) $settings['about_story'] ); ?></textarea>
							<label style="display:block;margin-top:8px;">
								<input type="checkbox" name="<?php echo esc_attr( ZARAT_OPTION_KEY . '[about_story_verified]' ); ?>" value="1" <?php checked( ! empty( $settings['about_story_verified'] ) ); ?> />
								<strong><?php esc_html_e( 'Text sekce O nás je zkontrolován a schválen majitelem', 'zarat-kebab' ); ?></strong>
							</label>
						</td>
					</tr>
					<tr>
						<th scope="row"><?php esc_html_e( 'Fotografie provozovny (O nás)', 'zarat-kebab' ); ?></th>
						<td><?php zarat_render_media_picker( 'about_image_id', (int) $settings['about_image_id'], __( 'Foto interiéru nebo týmu', 'zarat-kebab' ), __( 'Doporučeno nahrát reálnou fotku provozovny z Palackého ulice.', 'zarat-kebab' ) ); ?></td>
					</tr>
					<tr>
						<th scope="row"><?php esc_html_e( 'Hodnocení a zpětná vazba hostů', 'zarat-kebab' ); ?></th>
						<td>
							<p><label><?php esc_html_e( 'Skóre:', 'zarat-kebab' ); ?> <input type="text" name="<?php echo esc_attr( ZARAT_OPTION_KEY . '[rating_score]' ); ?>" value="<?php echo esc_attr( (string) $settings['rating_score'] ); ?>" class="small-text" /></label>
							<label style="margin-left:12px;"><?php esc_html_e( 'Zdroj:', 'zarat-kebab' ); ?> <input type="text" name="<?php echo esc_attr( ZARAT_OPTION_KEY . '[rating_source]' ); ?>" value="<?php echo esc_attr( (string) $settings['rating_source'] ); ?>" class="regular-text" /></label></p>
							<p><input type="text" name="<?php echo esc_attr( ZARAT_OPTION_KEY . '[rating_highlight_1]' ); ?>" value="<?php echo esc_attr( (string) $settings['rating_highlight_1'] ); ?>" class="large-text" /></p>
							<p><input type="text" name="<?php echo esc_attr( ZARAT_OPTION_KEY . '[rating_highlight_2]' ); ?>" value="<?php echo esc_attr( (string) $settings['rating_highlight_2'] ); ?>" class="large-text" /></p>
							<p><input type="text" name="<?php echo esc_attr( ZARAT_OPTION_KEY . '[rating_highlight_3]' ); ?>" value="<?php echo esc_attr( (string) $settings['rating_highlight_3'] ); ?>" class="large-text" /></p>
						</td>
					</tr>
					<tr>
						<th scope="row"><?php esc_html_e( 'Zázemí a možnosti platby', 'zarat-kebab' ); ?></th>
						<td>
							<label style="display:block;margin-bottom:6px;"><input type="checkbox" name="<?php echo esc_attr( ZARAT_OPTION_KEY . '[amenity_cards]' ); ?>" value="1" <?php checked( ! empty( $settings['amenity_cards'] ) ); ?> /> <?php esc_html_e( 'Platba kartou', 'zarat-kebab' ); ?></label>
							<label style="display:block;margin-bottom:6px;"><input type="checkbox" name="<?php echo esc_attr( ZARAT_OPTION_KEY . '[amenity_pluxee]' ); ?>" value="1" <?php checked( ! empty( $settings['amenity_pluxee'] ) ); ?> /> <?php esc_html_e( 'Stravenkové karty Pluxee / Sodexo', 'zarat-kebab' ); ?></label>
							<label style="display:block;margin-bottom:6px;"><input type="checkbox" name="<?php echo esc_attr( ZARAT_OPTION_KEY . '[amenity_wifi]' ); ?>" value="1" <?php checked( ! empty( $settings['amenity_wifi'] ) ); ?> /> <?php esc_html_e( 'Wi-Fi zdarma', 'zarat-kebab' ); ?></label>
							<label style="display:block;margin-bottom:6px;"><input type="checkbox" name="<?php echo esc_attr( ZARAT_OPTION_KEY . '[amenity_wheelchair]' ); ?>" value="1" <?php checked( ! empty( $settings['amenity_wheelchair'] ) ); ?> /> <?php esc_html_e( 'Bezbariérový přístup', 'zarat-kebab' ); ?></label>
							<label style="display:block;"><input type="checkbox" name="<?php echo esc_attr( ZARAT_OPTION_KEY . '[amenity_takeaway]' ); ?>" value="1" <?php checked( ! empty( $settings['amenity_takeaway'] ) ); ?> /> <?php esc_html_e( 'Jídlo s sebou i posezení na místě', 'zarat-kebab' ); ?></label>
						</td>
					</tr>
				</table>
			<?php elseif ( 'hours' === $active_tab ) : ?>
				<table class="widefat striped" style="max-width:640px;margin-top:16px;">
					<thead>
						<tr>
							<th><?php esc_html_e( 'Den', 'zarat-kebab' ); ?></th>
							<th><?php esc_html_e( 'Otevřeno od', 'zarat-kebab' ); ?></th>
							<th><?php esc_html_e( 'Do', 'zarat-kebab' ); ?></th>
							<th><?php esc_html_e( 'Zavřeno', 'zarat-kebab' ); ?></th>
						</tr>
					</thead>
					<tbody>
						<?php
						$weekdays = zarat_get_weekdays_map();
						foreach ( $weekdays as $day_key => $day_info ) :
							$row = $settings['hours'][ $day_key ] ?? array( 'open' => '11:00', 'close' => '22:00', 'closed' => 0 );
							?>
							<tr>
								<td><strong><?php echo esc_html( $day_info['label'] ); ?></strong></td>
								<td><input type="time" name="<?php echo esc_attr( ZARAT_OPTION_KEY . '[hours][' . $day_key . '][open]' ); ?>" value="<?php echo esc_attr( (string) $row['open'] ); ?>" /></td>
								<td><input type="time" name="<?php echo esc_attr( ZARAT_OPTION_KEY . '[hours][' . $day_key . '][close]' ); ?>" value="<?php echo esc_attr( (string) $row['close'] ); ?>" /></td>
								<td><label><input type="checkbox" name="<?php echo esc_attr( ZARAT_OPTION_KEY . '[hours][' . $day_key . '][closed]' ); ?>" value="1" <?php checked( ! empty( $row['closed'] ) ); ?> /> <?php esc_html_e( 'Zavřeno', 'zarat-kebab' ); ?></label></td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
				<table class="form-table" role="presentation">
					<tr>
						<th scope="row"><label for="hours_note"><?php esc_html_e( 'Poznámka k otevírací době', 'zarat-kebab' ); ?></label></th>
						<td>
							<input type="text" id="hours_note" name="<?php echo esc_attr( ZARAT_OPTION_KEY . '[hours_note]' ); ?>" value="<?php echo esc_attr( (string) $settings['hours_note'] ); ?>" class="large-text" />
							<label style="display:block;margin-top:8px;">
								<input type="checkbox" name="<?php echo esc_attr( ZARAT_OPTION_KEY . '[hours_verified]' ); ?>" value="1" <?php checked( ! empty( $settings['hours_verified'] ) ); ?> />
								<strong><?php esc_html_e( 'Otevírací doba (vč. času pro rozvoz) je ověřena majitelem', 'zarat-kebab' ); ?></strong>
							</label>
						</td>
					</tr>
				</table>
			<?php elseif ( 'contact' === $active_tab ) : ?>
				<table class="form-table" role="presentation">
					<tr>
						<th scope="row"><label for="street"><?php esc_html_e( 'Ulice a číslo popisné', 'zarat-kebab' ); ?></label></th>
						<td><input type="text" id="street" name="<?php echo esc_attr( ZARAT_OPTION_KEY . '[street]' ); ?>" value="<?php echo esc_attr( (string) $settings['street'] ); ?>" class="regular-text" /></td>
					</tr>
					<tr>
						<th scope="row"><label for="city_zip"><?php esc_html_e( 'PSČ a město', 'zarat-kebab' ); ?></label></th>
						<td><input type="text" id="city_zip" name="<?php echo esc_attr( ZARAT_OPTION_KEY . '[city_zip]' ); ?>" value="<?php echo esc_attr( (string) $settings['city_zip'] ); ?>" class="regular-text" /></td>
					</tr>
					<tr>
						<th scope="row"><label for="entrance_note"><?php esc_html_e( 'Upřesnění vchodu', 'zarat-kebab' ); ?></label></th>
						<td><input type="text" id="entrance_note" name="<?php echo esc_attr( ZARAT_OPTION_KEY . '[entrance_note]' ); ?>" value="<?php echo esc_attr( (string) $settings['entrance_note'] ); ?>" class="large-text" /></td>
					</tr>
					<tr>
						<th scope="row"><label for="phone"><?php esc_html_e( 'Telefon', 'zarat-kebab' ); ?></label></th>
						<td><input type="text" id="phone" name="<?php echo esc_attr( ZARAT_OPTION_KEY . '[phone]' ); ?>" value="<?php echo esc_attr( (string) $settings['phone'] ); ?>" class="regular-text" /></td>
					</tr>
					<tr>
						<th scope="row"><label for="email"><?php esc_html_e( 'E-mail (vyžaduje doplnění)', 'zarat-kebab' ); ?></label></th>
						<td><input type="email" id="email" name="<?php echo esc_attr( ZARAT_OPTION_KEY . '[email]' ); ?>" value="<?php echo esc_attr( (string) $settings['email'] ); ?>" class="regular-text" placeholder="např. info@zaratkebab.cz" /></td>
					</tr>
					<tr>
						<th scope="row"><?php esc_html_e( 'Provozovatel a IČO', 'zarat-kebab' ); ?></th>
						<td>
							<input type="text" name="<?php echo esc_attr( ZARAT_OPTION_KEY . '[operator_name]' ); ?>" value="<?php echo esc_attr( (string) $settings['operator_name'] ); ?>" class="regular-text" placeholder="Jméno provozovatele" />
							<input type="text" name="<?php echo esc_attr( ZARAT_OPTION_KEY . '[ico]' ); ?>" value="<?php echo esc_attr( (string) $settings['ico'] ); ?>" class="small-text" placeholder="IČO" />
						</td>
					</tr>
					<tr>
						<th scope="row"><?php esc_html_e( 'GPS souřadnice (Mapy)', 'zarat-kebab' ); ?></th>
						<td>
							<input type="text" name="<?php echo esc_attr( ZARAT_OPTION_KEY . '[gps_lat]' ); ?>" value="<?php echo esc_attr( (string) $settings['gps_lat'] ); ?>" class="regular-text" placeholder="50.4378481" />
							<input type="text" name="<?php echo esc_attr( ZARAT_OPTION_KEY . '[gps_lng]' ); ?>" value="<?php echo esc_attr( (string) $settings['gps_lng'] ); ?>" class="regular-text" placeholder="15.3519061" />
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="mapy_url"><?php esc_html_e( 'Odkaz na Mapy.com', 'zarat-kebab' ); ?></label></th>
						<td><input type="url" id="mapy_url" name="<?php echo esc_attr( ZARAT_OPTION_KEY . '[mapy_url]' ); ?>" value="<?php echo esc_url( (string) $settings['mapy_url'] ); ?>" class="large-text" /></td>
					</tr>
					<tr>
						<th scope="row"><label for="google_maps_url"><?php esc_html_e( 'Odkaz na Google Mapy', 'zarat-kebab' ); ?></label></th>
						<td>
							<input type="url" id="google_maps_url" name="<?php echo esc_attr( ZARAT_OPTION_KEY . '[google_maps_url]' ); ?>" value="<?php echo esc_url( (string) $settings['google_maps_url'] ); ?>" class="large-text" />
							<label style="display:block;margin-top:8px;">
								<input type="checkbox" name="<?php echo esc_attr( ZARAT_OPTION_KEY . '[enable_osm_embed]' ); ?>" value="1" <?php checked( ! empty( $settings['enable_osm_embed'] ) ); ?> />
								<?php esc_html_e( 'Povolit tlačítko pro zobrazení interaktivní mapy OpenStreetMap přímo na stránce', 'zarat-kebab' ); ?>
							</label>
						</td>
					</tr>
				</table>
			<?php elseif ( 'social' === $active_tab ) : ?>
				<table class="form-table" role="presentation">
					<tr>
						<th scope="row"><label for="facebook_url"><?php esc_html_e( 'Facebook URL', 'zarat-kebab' ); ?></label></th>
						<td><input type="url" id="facebook_url" name="<?php echo esc_attr( ZARAT_OPTION_KEY . '[facebook_url]' ); ?>" value="<?php echo esc_url( (string) $settings['facebook_url'] ); ?>" class="large-text" /></td>
					</tr>
					<tr>
						<th scope="row"><label for="instagram_url"><?php esc_html_e( 'Instagram URL (vyžaduje doplnění)', 'zarat-kebab' ); ?></label></th>
						<td><input type="url" id="instagram_url" name="<?php echo esc_attr( ZARAT_OPTION_KEY . '[instagram_url]' ); ?>" value="<?php echo esc_url( (string) $settings['instagram_url'] ); ?>" class="large-text" placeholder="https://www.instagram.com/..." /></td>
					</tr>
					<tr>
						<th scope="row"><label for="delivery_name"><?php esc_html_e( 'Rozvozový partner', 'zarat-kebab' ); ?></label></th>
						<td><input type="text" id="delivery_name" name="<?php echo esc_attr( ZARAT_OPTION_KEY . '[delivery_name]' ); ?>" value="<?php echo esc_attr( (string) $settings['delivery_name'] ); ?>" class="regular-text" /></td>
					</tr>
					<tr>
						<th scope="row"><label for="delivery_url"><?php esc_html_e( 'Odkaz na rozvoz', 'zarat-kebab' ); ?></label></th>
						<td><input type="url" id="delivery_url" name="<?php echo esc_attr( ZARAT_OPTION_KEY . '[delivery_url]' ); ?>" value="<?php echo esc_url( (string) $settings['delivery_url'] ); ?>" class="large-text" /></td>
					</tr>
					<tr>
						<th scope="row"><label for="delivery_note"><?php esc_html_e( 'Informace k rozvozu', 'zarat-kebab' ); ?></label></th>
						<td><input type="text" id="delivery_note" name="<?php echo esc_attr( ZARAT_OPTION_KEY . '[delivery_note]' ); ?>" value="<?php echo esc_attr( (string) $settings['delivery_note'] ); ?>" class="large-text" /></td>
					</tr>
				</table>
			<?php elseif ( 'legal' === $active_tab ) : ?>
				<table class="form-table" role="presentation">
					<tr>
						<th scope="row"><label for="legal_operator_name"><?php esc_html_e( 'Podnikatel (§ 435 OZ)', 'zarat-kebab' ); ?></label></th>
						<td><input type="text" id="legal_operator_name" name="<?php echo esc_attr( ZARAT_OPTION_KEY . '[operator_name]' ); ?>" value="<?php echo esc_attr( (string) $settings['operator_name'] ); ?>" class="regular-text" /></td>
					</tr>
					<tr>
						<th scope="row"><label for="operator_seat"><?php esc_html_e( 'Sídlo / místo podnikání', 'zarat-kebab' ); ?></label></th>
						<td>
							<input type="text" id="operator_seat" name="<?php echo esc_attr( ZARAT_OPTION_KEY . '[operator_seat]' ); ?>" value="<?php echo esc_attr( (string) ( $settings['operator_seat'] ?? '' ) ); ?>" class="large-text" />
							<p class="description"><?php esc_html_e( 'Povinný údaj dle § 435 občanského zákoníku (zobrazí se v patičce a právních informacích).', 'zarat-kebab' ); ?></p>
						</td>
					</tr>
					<tr>
						<th scope="row"><?php esc_html_e( 'IČO a DIČ', 'zarat-kebab' ); ?></th>
						<td>
							<input type="text" name="<?php echo esc_attr( ZARAT_OPTION_KEY . '[ico]' ); ?>" value="<?php echo esc_attr( (string) $settings['ico'] ); ?>" class="small-text" placeholder="IČO" />
							<input type="text" name="<?php echo esc_attr( ZARAT_OPTION_KEY . '[dic]' ); ?>" value="<?php echo esc_attr( (string) ( $settings['dic'] ?? '' ) ); ?>" class="regular-text" placeholder="<?php esc_attr_e( 'DIČ (vyplňte jen pokud jste plátcem DPH)', 'zarat-kebab' ); ?>" />
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="trade_register"><?php esc_html_e( 'Údaj o zápisu v evidenci', 'zarat-kebab' ); ?></label></th>
						<td><input type="text" id="trade_register" name="<?php echo esc_attr( ZARAT_OPTION_KEY . '[trade_register]' ); ?>" value="<?php echo esc_attr( (string) ( $settings['trade_register'] ?? '' ) ); ?>" class="large-text" /></td>
					</tr>
					<tr>
						<th scope="row"><label for="privacy_email"><?php esc_html_e( 'Kontaktní e-mail pro GDPR (volitelný)', 'zarat-kebab' ); ?></label></th>
						<td>
							<input type="email" id="privacy_email" name="<?php echo esc_attr( ZARAT_OPTION_KEY . '[privacy_email]' ); ?>" value="<?php echo esc_attr( (string) ( $settings['privacy_email'] ?? '' ) ); ?>" class="regular-text" placeholder="např. info@zaratkebab.cz" />
							<p class="description"><?php esc_html_e( 'Pokud zůstane prázdné, použije se hlavní e-mail ze záložky Kontakty.', 'zarat-kebab' ); ?></p>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="cookie_banner_mode"><?php esc_html_e( 'Režim cookie lišty (ÚOOÚ)', 'zarat-kebab' ); ?></label></th>
						<td>
							<?php $cookie_mode = (string) ( $settings['cookie_banner_mode'] ?? 'technical_only' ); ?>
							<select id="cookie_banner_mode" name="<?php echo esc_attr( ZARAT_OPTION_KEY . '[cookie_banner_mode]' ); ?>">
								<option value="technical_only" <?php selected( $cookie_mode, 'technical_only' ); ?>><?php esc_html_e( 'Pouze technický režim (bez analytiky — bez vyskakovací lišty, odkaz v patičce + dvoukroková mapa)', 'zarat-kebab' ); ?></option>
								<option value="consent_banner" <?php selected( $cookie_mode, 'consent_banner' ); ?>><?php esc_html_e( 'Zobrazit souhlasovou cookie lištu ÚOOÚ (Přijmout vše / Odmítnout vše)', 'zarat-kebab' ); ?></option>
							</select>
							<p class="description"><?php esc_html_e( 'Tento web ve výchozím stavu nepoužívá analytické ani reklamní cookies a fonty jsou uloženy lokálně. Pokud přidáte měřicí skripty (např. GA4 nebo Meta Pixel), přepněte na souhlasovou lištu.', 'zarat-kebab' ); ?></p>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="custom_legal_note"><?php esc_html_e( 'Doplňková právní poznámka (volitelná)', 'zarat-kebab' ); ?></label></th>
						<td><textarea id="custom_legal_note" name="<?php echo esc_attr( ZARAT_OPTION_KEY . '[custom_legal_note]' ); ?>" rows="3" class="large-text"><?php echo esc_textarea( (string) ( $settings['custom_legal_note'] ?? '' ) ); ?></textarea></td>
					</tr>
				</table>
				<p>
					<a href="<?php echo esc_url( zarat_get_legal_url( 'gdpr' ) ); ?>" target="_blank" rel="noopener noreferrer" class="button"><?php esc_html_e( 'Náhled: Ochrana soukromí & Cookies', 'zarat-kebab' ); ?></a>
					<a href="<?php echo esc_url( zarat_get_legal_url( 'podminky' ) ); ?>" target="_blank" rel="noopener noreferrer" class="button"><?php esc_html_e( 'Náhled: Povinné údaje & ČOI ADR', 'zarat-kebab' ); ?></a>
				</p>
			<?php elseif ( 'seo' === $active_tab ) : ?>
				<table class="form-table" role="presentation">
					<tr>
						<th scope="row"><label for="seo_title"><?php esc_html_e( 'SEO Titulek stránky', 'zarat-kebab' ); ?></label></th>
						<td><input type="text" id="seo_title" name="<?php echo esc_attr( ZARAT_OPTION_KEY . '[seo_title]' ); ?>" value="<?php echo esc_attr( (string) $settings['seo_title'] ); ?>" class="large-text" /></td>
					</tr>
					<tr>
						<th scope="row"><label for="seo_description"><?php esc_html_e( 'SEO Meta popis (pro vyhledávače a Facebook)', 'zarat-kebab' ); ?></label></th>
						<td><textarea id="seo_description" name="<?php echo esc_attr( ZARAT_OPTION_KEY . '[seo_description]' ); ?>" rows="3" class="large-text"><?php echo esc_textarea( (string) $settings['seo_description'] ); ?></textarea></td>
					</tr>
					<tr>
						<th scope="row"><?php esc_html_e( 'Open Graph obrázek (sdílení na sítích)', 'zarat-kebab' ); ?></th>
						<td><?php zarat_render_media_picker( 'og_image_id', (int) $settings['og_image_id'], __( 'Náhledový obrázek pro Facebook / WhatsApp', 'zarat-kebab' ), __( 'Ideální poměr 1200 × 630 px.', 'zarat-kebab' ) ); ?></td>
					</tr>
				</table>
			<?php endif; ?>

			<?php submit_button( __( 'Uložit změny', 'zarat-kebab' ) ); ?>
		</form>

		<?php if ( 'seo' === $active_tab ) : ?>
			<hr />
			<div class="zarat-checklist-card">
				<h2><?php esc_html_e( 'Kontrolní seznam údajů k ověření majitelem', 'zarat-kebab' ); ?></h2>
				<?php
				$checklist = zarat_get_verification_checklist();
				if ( empty( $checklist ) ) :
					?>
					<p class="zarat-all-ok"><?php esc_html_e( 'Skvělé! Všechny údaje a položky jídelního lístku jsou potvrzené.', 'zarat-kebab' ); ?></p>
				<?php else : ?>
					<ul>
						<?php foreach ( $checklist as $item ) : ?>
							<li>
								<span class="zarat-badge-admin zarat-badge-warn"><?php esc_html_e( 'K ověření', 'zarat-kebab' ); ?></span>
								<a href="<?php echo esc_url( $item['url'] ); ?>"><?php echo esc_html( $item['title'] ); ?></a>
							</li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>

				<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="margin-top:20px;">
					<?php wp_nonce_field( 'zarat_reseed_action', 'zarat_reseed_nonce' ); ?>
					<input type="hidden" name="action" value="zarat_reseed_demo" />
					<button type="submit" class="button button-secondary" data-zarat-confirm="<?php echo esc_attr__( 'Doplnit chybějící výchozí kategorie, položky menu a ukázkovou galerii? Existující ručně upravené položky zůstanou zachovány.', 'zarat-kebab' ); ?>">
						<?php esc_html_e( 'Doplnit chybějící výchozí položky menu a galerie', 'zarat-kebab' ); ?>
					</button>
				</form>
			</div>
		<?php endif; ?>
	</div>
	<?php
}
