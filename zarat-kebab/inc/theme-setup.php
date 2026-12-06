<?php
/**
 * Základní nastavení šablony, výchozí hodnoty a pomocné funkce.
 *
 * @package ZaratKebab
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Nastavení podpory funkcí WordPressu.
 */
function zarat_theme_setup(): void {
	load_theme_textdomain( 'zarat-kebab', ZARAT_THEME_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support(
		'html5',
		array(
			'search-form',
			'gallery',
			'caption',
			'style',
			'script',
			'navigation-widgets',
		)
	);
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 120,
			'width'       => 320,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	add_image_size( 'zarat-dish-thumb', 480, 360, true );
	add_image_size( 'zarat-gallery-card', 800, 600, true );
	add_image_size( 'zarat-hero-photo', 1200, 900, false );

	register_nav_menus(
		array(
			'primary' => __( 'Hlavní navigace', 'zarat-kebab' ),
			'footer'  => __( 'Navigace v patičce', 'zarat-kebab' ),
		)
	);
}
add_action( 'after_setup_theme', 'zarat_theme_setup' );

/**
 * Výchozí struktura a ověřená data nastavení webu.
 * Neověřené nebo volitelné údaje jsou v administraci zřetelně označené k doplnění.
 *
 * @return array<string, mixed>
 */
function zarat_get_default_settings(): array {
	return array(
		// Úvodní sekce (Hero).
		'brand_name'           => 'Zarat Kebab',
		'hero_headline'        => 'Poctivý kebab v Jičíně',
		'hero_lead'            => 'Čerstvé maso, křupavá zelenina, domácí hranolky a přátelská obsluha přímo v historickém centru Jičína.',
		'hero_cta_text'        => 'Zobrazit jídelní lístek',
		'hero_badge_rating'    => '4,7 / 5 hodnocení',
		'hero_badge_card'      => 'Platba kartou i Pluxee',
		'hero_badge_fries'     => 'Domácí hranolky',
		'hero_plaque_hours'    => 'Otevřeno Po–So 11–22',
		'hero_image_id'        => 0,

		// O nás & Hodnocení.
		'about_heading'        => 'O našem bistru',
		'about_story'          => 'Zarat Kebab přináší do centra Jičína poctivé porce kebabu, křupavý falafel i domácí hranolky. Na adrese Židovská 69 (se vstupem z Palackého ulice) působíme od září 2025 pod vedením provozovatele Akrama Karouiho, který stojí také za oblíbeným třebíčským podnikem Mazarat Kebab.',
		'about_story_verified' => 0,
		'about_image_id'       => 0,
		'rating_score'         => '4,7',
		'rating_source'        => 'Mapy.com & Firmy.cz (cca 4,6–4,8 z 5)',
		'rating_highlight_1'   => 'Velké a syté porce kebabu i talířů',
		'rating_highlight_2'   => 'Čerstvá zelenina, maso a domácí hranolky',
		'rating_highlight_3'   => 'Přátelský majitel, čistota a milá obsluha',

		// Služby / Zázemí (ověřeno na Mapy.com & Pluxee).
		'amenity_cards'        => 1,
		'amenity_pluxee'       => 1,
		'amenity_wifi'         => 1,
		'amenity_wheelchair'   => 1,
		'amenity_takeaway'     => 1,

		// Otevírací doba (Po-So 11:00-22:00, Ne zavřeno).
		'hours'                => array(
			'mon' => array( 'open' => '11:00', 'close' => '22:00', 'closed' => 0 ),
			'tue' => array( 'open' => '11:00', 'close' => '22:00', 'closed' => 0 ),
			'wed' => array( 'open' => '11:00', 'close' => '22:00', 'closed' => 0 ),
			'thu' => array( 'open' => '11:00', 'close' => '22:00', 'closed' => 0 ),
			'fri' => array( 'open' => '11:00', 'close' => '22:00', 'closed' => 0 ),
			'sat' => array( 'open' => '11:00', 'close' => '22:00', 'closed' => 0 ),
			'sun' => array( 'open' => '11:00', 'close' => '22:00', 'closed' => 1 ),
		),
		'hours_note'           => 'Rozvoz přes Jídlo pod nos je obvykle dostupný do 21:30.',
		'hours_verified'       => 0,

		// Kontakty, provozovatel a navigace.
		'street'               => 'Židovská 69',
		'city_zip'             => '506 01 Jičín – Staré Město',
		'entrance_note'        => 'Vchod do provozovny je z Palackého ulice',
		'phone'                => '+420 721 830 303',
		'email'                => '', // Vyžaduje doplnění majitelem.
		'operator_name'        => 'Akram Karoui',
		'operator_seat'        => 'Karlovo nám. 51/40, Vnitřní Město, 674 01 Třebíč',
		'ico'                  => '07252781',
		'dic'                  => '', // Doplní majitel, pokud je plátcem DPH.
		'trade_register'       => 'Podnikatel je zapsán v živnostenském rejstříku (RŽP).',
		'gps_lat'              => '50.4378481',
		'gps_lng'              => '15.3519061',
		'mapy_url'             => 'https://en.mapy.com/s/celozucuba',
		'google_maps_url'      => 'https://www.google.com/maps/search/?api=1&query=50.4378481,15.3519061',
		'enable_osm_embed'     => 1,

		// Právní údaje, ochrana soukromí a cookies.
		'cookie_banner_mode'   => 'technical_only',
		'privacy_email'        => '',
		'custom_legal_note'    => '',

		// Sociální sítě & rozvoz.
		'facebook_url'         => 'https://www.facebook.com/profile.php?id=61579712503492',
		'instagram_url'        => '', // Vyžaduje doplnění majitelem.
		'delivery_name'        => 'Jídlo pod nos',
		'delivery_url'         => 'https://www.jidlopodnos.cz/',
		'delivery_note'        => 'Rozvoz po Jičíně a okolí (min. objednávka od 149 Kč, doručení od 55 Kč dle portálu).',

		// SEO & Open Graph.
		'seo_title'            => 'Zarat Kebab Jičín | Poctivý kebab, dürüm, falafel – Židovská 69 (vchod z Palackého)',
		'seo_description'      => 'Oblíbené rychlé občerstvení Zarat Kebab v centru Jičína (Židovská 69, vchod z Palackého ulice). Velké porce kebabu, domácí hranolky, falafel i nápoje. Otevřeno Po–So 11:00–22:00.',
		'og_image_id'          => 0,
	);
}

/**
 * Vrátí sloučená aktuální nastavení s bezpečnými výchozími hodnotami.
 *
 * @return array<string, mixed>
 */
function zarat_get_settings(): array {
	$defaults = zarat_get_default_settings();
	$saved    = get_option( ZARAT_OPTION_KEY, array() );

	if ( ! is_array( $saved ) ) {
		return $defaults;
	}

	$merged = wp_parse_args( $saved, $defaults );

	if ( isset( $saved['hours'] ) && is_array( $saved['hours'] ) ) {
		foreach ( $defaults['hours'] as $day => $day_default ) {
			if ( isset( $saved['hours'][ $day ] ) && is_array( $saved['hours'][ $day ] ) ) {
				$merged['hours'][ $day ] = wp_parse_args( $saved['hours'][ $day ], $day_default );
			} else {
				$merged['hours'][ $day ] = $day_default;
			}
		}
	}

	return $merged;
}

/**
 * České názvy dnů v týdnu pro tabulku i Schema.org.
 *
 * @return array<string, array{label:string, short:string, schema:string, iso:int}>
 */
function zarat_get_weekdays_map(): array {
	return array(
		'mon' => array( 'label' => 'Pondělí', 'short' => 'Po', 'schema' => 'Monday', 'iso' => 1 ),
		'tue' => array( 'label' => 'Úterý', 'short' => 'Út', 'schema' => 'Tuesday', 'iso' => 2 ),
		'wed' => array( 'label' => 'Středa', 'short' => 'St', 'schema' => 'Wednesday', 'iso' => 3 ),
		'thu' => array( 'label' => 'Čtvrtek', 'short' => 'Čt', 'schema' => 'Thursday', 'iso' => 4 ),
		'fri' => array( 'label' => 'Pátek', 'short' => 'Pá', 'schema' => 'Friday', 'iso' => 5 ),
		'sat' => array( 'label' => 'Sobota', 'short' => 'So', 'schema' => 'Saturday', 'iso' => 6 ),
		'sun' => array( 'label' => 'Neděle', 'short' => 'Ne', 'schema' => 'Sunday', 'iso' => 7 ),
	);
}

/**
 * Vypočítá aktuální stav otevřeno/zavřeno podle časové zóny Europe/Prague.
 *
 * @param array<string, mixed> $settings Nastavení webu.
 * @return array{is_open:bool, label:string, detail:string}
 */
function zarat_get_live_open_status( array $settings ): array {
	$hours = isset( $settings['hours'] ) && is_array( $settings['hours'] ) ? $settings['hours'] : array();
	$days  = zarat_get_weekdays_map();
	$keys  = array_keys( $days );

	try {
		$tz  = new DateTimeZone( 'Europe/Prague' );
		$now = new DateTimeImmutable( 'now', $tz );
	} catch ( Exception $e ) {
		return array(
			'is_open' => false,
			'label'   => 'Otevírací doba',
			'detail'  => 'Po–So 11:00–22:00',
		);
	}

	$iso_today = (int) $now->format( 'N' ); // 1..7
	$today_key = $keys[ $iso_today - 1 ] ?? 'mon';
	$now_hm    = $now->format( 'H:i' );
	$today_row = $hours[ $today_key ] ?? array( 'closed' => 1 );

	if ( empty( $today_row['closed'] ) && ! empty( $today_row['open'] ) && ! empty( $today_row['close'] ) ) {
		if ( $now_hm >= $today_row['open'] && $now_hm < $today_row['close'] ) {
			return array(
				'is_open' => true,
				'label'   => 'Právě otevřeno',
				'detail'  => 'Dnes do ' . $today_row['close'],
			);
		}

		if ( $now_hm < $today_row['open'] ) {
			return array(
				'is_open' => false,
				'label'   => 'Momentálně zavřeno',
				'detail'  => 'Otevíráme dnes v ' . $today_row['open'],
			);
		}
	}

	for ( $offset = 1; $offset <= 7; $offset++ ) {
		$next_index = ( ( $iso_today - 1 + $offset ) % 7 );
		$next_key   = $keys[ $next_index ];
		$next_row   = $hours[ $next_key ] ?? array( 'closed' => 1 );

		if ( empty( $next_row['closed'] ) && ! empty( $next_row['open'] ) ) {
			$day_short = $days[ $next_key ]['short'];
			$when      = 1 === $offset ? 'zítra' : $day_short;
			return array(
				'is_open' => false,
				'label'   => 'Momentálně zavřeno',
				'detail'  => sprintf( 'Otevíráme %s v %s', $when, $next_row['open'] ),
			);
		}
	}

	return array(
		'is_open' => false,
		'label'   => 'Dočasně zavřeno',
		'detail'  => '',
	);
}

/**
 * Bezpečné formátování telefonního čísla pro odkaz tel:.
 *
 * @param string $phone Telefonní číslo.
 */
function zarat_phone_href( string $phone ): string {
	$cleaned = preg_replace( '/[^0-9+]/', '', $phone );
	return $cleaned ? 'tel:' . $cleaned : '';
}

/**
 * Formátuje cenu v Kč.
 *
 * @param int|string $price Cena jako číslo nebo 0 pokud vyžaduje doplnění.
 */
function zarat_format_price( $price ): string {
	$num = absint( $price );
	if ( $num <= 0 ) {
		return __( 'Cena dle nabídky', 'zarat-kebab' );
	}
	return number_format_i18n( $num ) . ' Kč';
}

/**
 * Vrátí seznam zjištěných oblastí vyžadujících kontrolu či doplnění majitelem.
 *
 * @return array<int, array{title:string, status:string, url:string}>
 */
function zarat_get_verification_checklist(): array {
	$settings = zarat_get_settings();
	$items    = array();

	$unverified_dishes = new WP_Query(
		array(
			'post_type'      => 'zarat_menu_item',
			'post_status'    => 'publish',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'no_found_rows'  => false,
			'meta_query'     => array(
				array(
					'key'   => '_zarat_needs_verification',
					'value' => '1',
				),
			),
		)
	);

	if ( $unverified_dishes->found_posts > 0 ) {
		$items[] = array(
			'title'  => sprintf(
				/* translators: %d: počet položek */
				__( 'Zkontrolovat ceny a složení jídel v jídelním lístku (%d položek k ověření)', 'zarat-kebab' ),
				(int) $unverified_dishes->found_posts
			),
			'status' => 'pending',
			'url'    => admin_url( 'edit.php?post_type=zarat_menu_item' ),
		);
	}

	if ( empty( $settings['hours_verified'] ) ) {
		$items[] = array(
			'title'  => __( 'Potvrdit přesnou zavírací dobu (22:00 v provozovně vs. 21:30 u rozvozu Jídlo pod nos)', 'zarat-kebab' ),
			'status' => 'pending',
			'url'    => admin_url( 'admin.php?page=zarat-kebab-settings&tab=hours' ),
		);
	}

	if ( empty( $settings['about_story_verified'] ) ) {
		$items[] = array(
			'title'  => __( 'Upravit a schválit vlastní text příběhu v sekci O nás', 'zarat-kebab' ),
			'status' => 'pending',
			'url'    => admin_url( 'admin.php?page=zarat-kebab-settings&tab=about' ),
		);
	}

	if ( empty( $settings['email'] ) ) {
		$items[] = array(
			'title'  => __( 'Doplnit oficiální e-mailový kontakt (volitelné)', 'zarat-kebab' ),
			'status' => 'pending',
			'url'    => admin_url( 'admin.php?page=zarat-kebab-settings&tab=contact' ),
		);
	}

	if ( empty( $settings['instagram_url'] ) ) {
		$items[] = array(
			'title'  => __( 'Doplnit odkaz na Instagram nebo další sítě (pokud existují)', 'zarat-kebab' ),
			'status' => 'pending',
			'url'    => admin_url( 'admin.php?page=zarat-kebab-settings&tab=social' ),
		);
	}

	$sample_gallery = new WP_Query(
		array(
			'post_type'      => 'zarat_gallery_item',
			'post_status'    => 'publish',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'no_found_rows'  => false,
			'meta_query'     => array(
				array(
					'key'   => '_zarat_gallery_sample',
					'value' => '1',
				),
			),
		)
	);

	if ( $sample_gallery->found_posts > 0 || empty( $settings['about_image_id'] ) ) {
		$items[] = array(
			'title'  => __( 'Nahrát vlastní autentické fotografie jídel, provozovny a vstupu z Palackého ulice', 'zarat-kebab' ),
			'status' => 'pending',
			'url'    => admin_url( 'edit.php?post_type=zarat_gallery_item' ),
		);
	}

	wp_reset_postdata();

	return $items;
}
