<?php
/**
 * SEO metadata, Open Graph, robots.txt, XML sitemap a Schema.org/Restaurant JSON-LD.
 *
 * @package ZaratKebab
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Nastaví vlastní titulek úvodní stránky pro lokální SEO v Jičíně.
 *
 * @param array<string, string> $parts Části titulku dokumentu.
 * @return array<string, string>
 */
function zarat_filter_document_title_parts( array $parts ): array {
	if ( is_front_page() ) {
		$settings = zarat_get_settings();
		if ( ! empty( $settings['seo_title'] ) ) {
			return array( 'title' => (string) $settings['seo_title'] );
		}
	}
	return $parts;
}
add_filter( 'document_title_parts', 'zarat_filter_document_title_parts' );

/**
 * Vypíše meta popis, canonical a Open Graph tagy do <head>.
 */
function zarat_render_seo_head_tags(): void {
	if ( is_admin() ) {
		return;
	}

	$settings = zarat_get_settings();
	$title    = is_front_page() && ! empty( $settings['seo_title'] )
		? (string) $settings['seo_title']
		: wp_get_document_title();

	$desc = ! empty( $settings['seo_description'] )
		? (string) $settings['seo_description']
		: get_bloginfo( 'description' );

	$url = is_front_page() ? home_url( '/' ) : get_permalink();
	if ( ! $url ) {
		$url = home_url( '/' );
	}

	$og_image_url = '';
	if ( ! empty( $settings['og_image_id'] ) ) {
		$og_image_url = (string) wp_get_attachment_image_url( (int) $settings['og_image_id'], 'full' );
	} elseif ( ! empty( $settings['hero_image_id'] ) ) {
		$og_image_url = (string) wp_get_attachment_image_url( (int) $settings['hero_image_id'], 'full' );
	}
	?>
	<meta name="description" content="<?php echo esc_attr( $desc ); ?>" />
	<meta name="geo.region" content="CZ-52" />
	<meta name="geo.placename" content="Jičín" />
	<meta name="geo.position" content="<?php echo esc_attr( $settings['gps_lat'] . ';' . $settings['gps_lng'] ); ?>" />
	<meta name="ICBM" content="<?php echo esc_attr( $settings['gps_lat'] . ', ' . $settings['gps_lng'] ); ?>" />
	<meta property="og:locale" content="cs_CZ" />
	<meta property="og:type" content="restaurant.restaurant" />
	<meta property="og:title" content="<?php echo esc_attr( $title ); ?>" />
	<meta property="og:description" content="<?php echo esc_attr( $desc ); ?>" />
	<meta property="og:url" content="<?php echo esc_url( $url ); ?>" />
	<meta property="og:site_name" content="<?php echo esc_attr( (string) $settings['brand_name'] ); ?>" />
	<?php if ( $og_image_url ) : ?>
		<meta property="og:image" content="<?php echo esc_url( $og_image_url ); ?>" />
	<?php endif; ?>
	<meta name="twitter:card" content="summary_large_image" />
	<meta name="twitter:title" content="<?php echo esc_attr( $title ); ?>" />
	<meta name="twitter:description" content="<?php echo esc_attr( $desc ); ?>" />
	<?php
}
add_action( 'wp_head', 'zarat_render_seo_head_tags', 5 );

/**
 * Vypíše strukturovaná data Schema.org typu Restaurant s dynamickým menu a otevírací dobou.
 */
function zarat_render_schema_jsonld(): void {
	if ( is_admin() || ! is_front_page() ) {
		return;
	}

	$settings = zarat_get_settings();
	$weekdays = zarat_get_weekdays_map();
	$hours    = is_array( $settings['hours'] ?? null ) ? $settings['hours'] : array();

	$opening_specs = array();
	foreach ( $weekdays as $day_key => $day_info ) {
		$row = $hours[ $day_key ] ?? null;
		if ( ! is_array( $row ) || ! empty( $row['closed'] ) ) {
			continue;
		}
		if ( ! empty( $row['open'] ) && ! empty( $row['close'] ) ) {
			$opening_specs[] = array(
				'@type'     => 'OpeningHoursSpecification',
				'dayOfWeek' => $day_info['schema'],
				'opens'     => (string) $row['open'],
				'closes'    => (string) $row['close'],
			);
		}
	}

	$payment_accepted = array( 'Hotovost' );
	if ( ! empty( $settings['amenity_cards'] ) ) {
		$payment_accepted[] = 'Platební karta';
	}
	if ( ! empty( $settings['amenity_pluxee'] ) ) {
		$payment_accepted[] = 'Pluxee';
	}

	$amenities = array();
	if ( ! empty( $settings['amenity_wifi'] ) ) {
		$amenities[] = array(
			'@type' => 'LocationFeatureSpecification',
			'name'  => 'Wi-Fi',
			'value' => true,
		);
	}
	if ( ! empty( $settings['amenity_wheelchair'] ) ) {
		$amenities[] = array(
			'@type' => 'LocationFeatureSpecification',
			'name'  => 'Bezbariérový přístup',
			'value' => true,
		);
	}

	$same_as = array_values(
		array_filter(
			array(
				(string) ( $settings['facebook_url'] ?? '' ),
				(string) ( $settings['instagram_url'] ?? '' ),
				(string) ( $settings['mapy_url'] ?? '' ),
			)
		)
	);

	// Dynamické sekce menu z WP databáze.
	$categories    = zarat_get_ordered_menu_categories();
	$menu_items    = zarat_get_menu_items_data();
	$menu_sections = array();

	foreach ( $categories as $cat ) {
		$section_items = array();
		foreach ( $menu_items as $item ) {
			if ( in_array( $cat->slug, $item['categories'], true ) ) {
				$menu_item = array(
					'@type' => 'MenuItem',
					'name'  => $item['title'],
				);
				if ( '' !== $item['description'] ) {
					$menu_item['description'] = $item['description'];
				}
				if ( $item['price'] > 0 && empty( $item['needs_verification'] ) ) {
					$menu_item['offers'] = array(
						'@type'         => 'Offer',
						'price'         => (string) $item['price'],
						'priceCurrency' => 'CZK',
					);
				}
				$section_items[] = $menu_item;
			}
		}

		if ( ! empty( $section_items ) ) {
			$menu_sections[] = array(
				'@type'       => 'MenuSection',
				'name'        => $cat->name,
				'hasMenuItem' => $section_items,
			);
		}
	}

	$schema = array(
		'@context'                  => 'https://schema.org',
		'@type'                     => 'Restaurant',
		'@id'                       => home_url( '/#restaurant' ),
		'name'                      => (string) $settings['brand_name'],
		'description'               => (string) $settings['seo_description'],
		'url'                       => home_url( '/' ),
		'telephone'                 => (string) $settings['phone'],
		'servesCuisine'             => array( 'Kebab', 'Turecká kuchyně', 'Vegetariánská jídla' ),
		'priceRange'                => '$$',
		'acceptsReservations'       => false,
		'paymentAccepted'           => implode( ', ', $payment_accepted ),
		'currenciesAccepted'        => 'CZK',
		'address'                   => array(
			'@type'           => 'PostalAddress',
			'streetAddress'   => trim( (string) $settings['street'] . ' (' . (string) $settings['entrance_note'] . ')' ),
			'addressLocality' => 'Jičín',
			'postalCode'      => '506 01',
			'addressCountry'  => 'CZ',
		),
		'geo'                       => array(
			'@type'     => 'GeoCoordinates',
			'latitude'  => (float) $settings['gps_lat'],
			'longitude' => (float) $settings['gps_lng'],
		),
		'openingHoursSpecification' => $opening_specs,
	);

	if ( ! empty( $settings['email'] ) ) {
		$schema['email'] = (string) $settings['email'];
	}
	if ( ! empty( $amenities ) ) {
		$schema['amenityFeature'] = $amenities;
	}
	if ( ! empty( $same_as ) ) {
		$schema['sameAs'] = $same_as;
	}
	if ( ! empty( $menu_sections ) ) {
		$schema['hasMenu'] = array(
			'@type'          => 'Menu',
			'name'           => 'Jídelní lístek Zarat Kebab Jičín',
			'hasMenuSection' => $menu_sections,
		);
	}
	if ( ! empty( $settings['og_image_id'] ) ) {
		$img = wp_get_attachment_image_url( (int) $settings['og_image_id'], 'full' );
		if ( $img ) {
			$schema['image'] = $img;
		}
	}

	echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP ) . '</script>' . "\n";
}
add_action( 'wp_head', 'zarat_render_schema_jsonld', 10 );

/**
 * Nastaví čistý robots.txt s odkazem na nativní WordPress XML sitemapu.
 *
 * @param string $output Výchozí obsah robots.txt.
 * @param bool   $public Zda je web viditelný pro vyhledávače.
 */
function zarat_filter_robots_txt( string $output, bool $public ): string {
	if ( ! $public ) {
		return $output;
	}

	$lines = array(
		'User-agent: *',
		'Disallow: /wp-admin/',
		'Allow: /wp-admin/admin-ajax.php',
		'Sitemap: ' . esc_url_raw( home_url( '/wp-sitemap.xml' ) ),
		'',
	);

	return implode( "\n", $lines );
}
add_filter( 'robots_txt', 'zarat_filter_robots_txt', 10, 2 );

/**
 * Skryje interní CPT (neveřejné archivy) a uživatele ze sitemapy WordPressu.
 *
 * @param array<string, WP_Post_Type> $post_types Typy příspěvků v sitemapě.
 * @return array<string, WP_Post_Type>
 */
function zarat_filter_sitemap_post_types( array $post_types ): array {
	unset( $post_types['zarat_menu_item'], $post_types['zarat_gallery_item'] );
	return $post_types;
}
add_filter( 'wp_sitemaps_post_types', 'zarat_filter_sitemap_post_types' );

/**
 * Odstraní autorské sitemapy kvůli bezpečnosti i čistotě SEO.
 *
 * @param WP_Sitemaps_Provider|false $provider Poskytovatel sitemapy.
 * @param string                     $name     Název poskytovatele.
 * @return WP_Sitemaps_Provider|false
 */
function zarat_disable_users_sitemap( $provider, string $name ) {
	if ( 'users' === $name ) {
		return false;
	}
	return $provider;
}
add_filter( 'wp_sitemaps_add_provider', 'zarat_disable_users_sitemap', 10, 2 );
