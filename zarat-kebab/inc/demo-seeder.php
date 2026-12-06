<?php
/**
 * Naplnění ověřeným jídelním lístkem dle reálné nabídky provozovny Zarat Kebab a ukázkovou galerií.
 *
 * @package ZaratKebab
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Vrátí definici kategorií jídelního lístku dle oficiální tabule provozovny.
 *
 * @return array<int, array{slug:string, name:string, order:int, subtitle:string, icon:string}>
 */
function zarat_get_seed_categories(): array {
	return array(
		array(
			'slug'     => 'durum',
			'name'     => 'Dürüm',
			'order'    => 10,
			'subtitle' => 'Grilovaný kebab zavinutý v tenké tortille.',
			'icon'     => 'durum',
		),
		array(
			'slug'     => 'doner',
			'name'     => 'Döner',
			'order'    => 20,
			'subtitle' => 'Křehké maso v pita chlebu se zeleninou a omáčkou.',
			'icon'     => 'doner',
		),
		array(
			'slug'     => 'kebab-box',
			'name'     => 'Kebab Box',
			'order'    => 30,
			'subtitle' => 'Příloha na výběr: hranolky, nudle nebo rýže.',
			'icon'     => 'box',
		),
		array(
			'slug'     => 'kebab-talir',
			'name'     => 'Talíř',
			'order'    => 40,
			'subtitle' => 'Příloha na výběr: hranolky, nudle, rýže nebo chleba.',
			'icon'     => 'plate',
		),
		array(
			'slug'     => 'vege-falafel',
			'name'     => 'Vegetarian',
			'order'    => 50,
			'subtitle' => 'Falafel, sýr halumy i smažený sýr bez masa.',
			'icon'     => 'vege',
		),
		array(
			'slug'     => 'navic',
			'name'     => 'Navíc',
			'order'    => 60,
			'subtitle' => 'Extra přísady, pečivo a omáčky navíc.',
			'icon'     => 'extra',
		),
		array(
			'slug'     => 'vyhodna-menu',
			'name'     => 'Menu',
			'order'    => 70,
			'subtitle' => 'Výhodné menu s hranolky a nápojem 0,33 l.',
			'icon'     => 'combo',
		),
	);
}

/**
 * Kompletní ověřený jídelní lístek Zarat Kebab dle ceníku provozovny.
 *
 * @return array<int, array<string, mixed>>
 */
function zarat_get_seed_menu_items(): array {
	return array(
		// DÜRÜM.
		array(
			'title'       => 'Dürüm malý',
			'category'    => 'durum',
			'price'       => 120,
			'portion'     => 'Malý',
			'description' => 'Maso, zelenina, omáčka.',
			'allergens'   => '1, 7',
			'featured'    => 0,
			'veg'         => 0,
			'spicy'       => 0,
			'order'       => 10,
			'verify'      => 0,
		),
		array(
			'title'       => 'Dürüm klasik',
			'category'    => 'durum',
			'price'       => 150,
			'portion'     => 'Klasik',
			'description' => 'Maso, zelenina, omáčka.',
			'allergens'   => '1, 7',
			'featured'    => 1,
			'veg'         => 0,
			'spicy'       => 0,
			'order'       => 20,
			'verify'      => 0,
		),
		array(
			'title'       => 'Dürüm sýr',
			'category'    => 'durum',
			'price'       => 160,
			'portion'     => 'Se sýrem',
			'description' => 'Maso, zelenina, sýr, omáčka.',
			'allergens'   => '1, 7',
			'featured'    => 0,
			'veg'         => 0,
			'spicy'       => 0,
			'order'       => 30,
			'verify'      => 0,
		),
		array(
			'title'       => 'Dürüm olivy',
			'category'    => 'durum',
			'price'       => 160,
			'portion'     => 'S olivami',
			'description' => 'Maso, zelenina, olivy, omáčka.',
			'allergens'   => '1, 7',
			'featured'    => 0,
			'veg'         => 0,
			'spicy'       => 0,
			'order'       => 40,
			'verify'      => 0,
		),
		array(
			'title'       => 'Dürüm Hawai',
			'category'    => 'durum',
			'price'       => 160,
			'portion'     => 'S ananasem',
			'description' => 'Maso, zelenina, ananas, omáčka.',
			'allergens'   => '1, 7',
			'featured'    => 0,
			'veg'         => 0,
			'spicy'       => 0,
			'order'       => 50,
			'verify'      => 0,
		),
		array(
			'title'       => 'Dürüm Jalapeños',
			'category'    => 'durum',
			'price'       => 160,
			'portion'     => 'S jalapeños',
			'description' => 'Maso, zelenina, jalapeños, omáčka.',
			'allergens'   => '1, 7',
			'featured'    => 0,
			'veg'         => 0,
			'spicy'       => 1,
			'order'       => 60,
			'verify'      => 0,
		),
		array(
			'title'       => 'Dürüm Zarat',
			'category'    => 'durum',
			'price'       => 170,
			'portion'     => 'Speciál podniku',
			'description' => 'Maso, zelenina, olivy, jalapeños, omáčka.',
			'allergens'   => '1, 7',
			'featured'    => 1,
			'veg'         => 0,
			'spicy'       => 1,
			'order'       => 70,
			'verify'      => 0,
		),
		array(
			'title'       => 'Dürüm speciál',
			'category'    => 'durum',
			'price'       => 190,
			'portion'     => 'Jen maso',
			'description' => 'Jen maso, omáčka.',
			'allergens'   => '1, 7',
			'featured'    => 0,
			'veg'         => 0,
			'spicy'       => 0,
			'order'       => 80,
			'verify'      => 0,
		),

		// DÖNER.
		array(
			'title'       => 'Döner klasik',
			'category'    => 'doner',
			'price'       => 140,
			'portion'     => 'Klasik',
			'description' => 'Maso, zelenina, omáčka.',
			'allergens'   => '1, 7',
			'featured'    => 1,
			'veg'         => 0,
			'spicy'       => 0,
			'order'       => 10,
			'verify'      => 0,
		),
		array(
			'title'       => 'Döner olivy',
			'category'    => 'doner',
			'price'       => 150,
			'portion'     => 'S olivami',
			'description' => 'Maso, zelenina, olivy, omáčka.',
			'allergens'   => '1, 7',
			'featured'    => 0,
			'veg'         => 0,
			'spicy'       => 0,
			'order'       => 20,
			'verify'      => 0,
		),
		array(
			'title'       => 'Döner Jalapeños',
			'category'    => 'doner',
			'price'       => 140,
			'portion'     => 'S jalapeños',
			'description' => 'Maso, zelenina, jalapeños, omáčka.',
			'allergens'   => '1, 7',
			'featured'    => 0,
			'veg'         => 0,
			'spicy'       => 1,
			'order'       => 30,
			'verify'      => 0,
		),
		array(
			'title'       => 'Döner Hawai',
			'category'    => 'doner',
			'price'       => 150,
			'portion'     => 'S ananasem',
			'description' => 'Maso, zelenina, ananas, omáčka.',
			'allergens'   => '1, 7',
			'featured'    => 0,
			'veg'         => 0,
			'spicy'       => 0,
			'order'       => 40,
			'verify'      => 0,
		),
		array(
			'title'       => 'Kapsalon',
			'category'    => 'doner',
			'price'       => 150,
			'portion'     => 'Se sýrem',
			'description' => 'Maso, hranolky, sýr, omáčka.',
			'allergens'   => '7',
			'featured'    => 0,
			'veg'         => 0,
			'spicy'       => 0,
			'order'       => 50,
			'verify'      => 0,
		),
		array(
			'title'       => 'Döner Zarat',
			'category'    => 'doner',
			'price'       => 160,
			'portion'     => 'Speciál podniku',
			'description' => 'Maso, zelenina, olivy, jalapeños, omáčka.',
			'allergens'   => '1, 7',
			'featured'    => 1,
			'veg'         => 0,
			'spicy'       => 1,
			'order'       => 60,
			'verify'      => 0,
		),
		array(
			'title'       => 'Döner speciál',
			'category'    => 'doner',
			'price'       => 180,
			'portion'     => 'Jen maso',
			'description' => 'Jen maso, omáčka.',
			'allergens'   => '1, 7',
			'featured'    => 0,
			'veg'         => 0,
			'spicy'       => 0,
			'order'       => 70,
			'verify'      => 0,
		),

		// BOX.
		array(
			'title'       => 'Box hranolky malý',
			'category'    => 'kebab-box',
			'price'       => 55,
			'portion'     => 'Malý',
			'description' => 'Křupavé hranolky v boxu.',
			'allergens'   => '',
			'featured'    => 0,
			'veg'         => 1,
			'spicy'       => 0,
			'order'       => 10,
			'verify'      => 0,
		),
		array(
			'title'       => 'Box hranolky velký',
			'category'    => 'kebab-box',
			'price'       => 75,
			'portion'     => 'Velký',
			'description' => 'Velká porce hranolek v boxu.',
			'allergens'   => '',
			'featured'    => 0,
			'veg'         => 1,
			'spicy'       => 0,
			'order'       => 20,
			'verify'      => 0,
		),
		array(
			'title'       => 'Box kebab malý',
			'category'    => 'kebab-box',
			'price'       => 125,
			'portion'     => 'Malý',
			'description' => 'Maso, příloha (hranolky, nudle nebo rýže), zelenina, omáčka.',
			'allergens'   => '7',
			'featured'    => 0,
			'veg'         => 0,
			'spicy'       => 0,
			'order'       => 30,
			'verify'      => 0,
		),
		array(
			'title'       => 'Box kebab velký',
			'category'    => 'kebab-box',
			'price'       => 140,
			'portion'     => 'Velký',
			'description' => 'Maso, příloha (hranolky, nudle nebo rýže), zelenina, omáčka.',
			'allergens'   => '7',
			'featured'    => 1,
			'veg'         => 0,
			'spicy'       => 0,
			'order'       => 40,
			'verify'      => 0,
		),
		array(
			'title'       => 'Box kebab speciál malý',
			'category'    => 'kebab-box',
			'price'       => 140,
			'portion'     => 'Jen maso',
			'description' => 'Jen maso, omáčka.',
			'allergens'   => '7',
			'featured'    => 0,
			'veg'         => 0,
			'spicy'       => 0,
			'order'       => 50,
			'verify'      => 0,
		),
		array(
			'title'       => 'Box kebab speciál velký',
			'category'    => 'kebab-box',
			'price'       => 160,
			'portion'     => 'Jen maso',
			'description' => 'Jen maso, omáčka.',
			'allergens'   => '7',
			'featured'    => 0,
			'veg'         => 0,
			'spicy'       => 0,
			'order'       => 60,
			'verify'      => 0,
		),

		// TALÍŘ.
		array(
			'title'       => 'Talíř kebab',
			'category'    => 'kebab-talir',
			'price'       => 190,
			'portion'     => 'Klasik',
			'description' => 'Maso, příloha (hranolky, nudle, rýže nebo chleba), zelenina, omáčka.',
			'allergens'   => '1, 7',
			'featured'    => 1,
			'veg'         => 0,
			'spicy'       => 0,
			'order'       => 10,
			'verify'      => 0,
		),
		array(
			'title'       => 'Talíř kebab speciál',
			'category'    => 'kebab-talir',
			'price'       => 190,
			'portion'     => 'Jen maso + hranolky',
			'description' => 'Jen maso, omáčka + hranolky.',
			'allergens'   => '7',
			'featured'    => 0,
			'veg'         => 0,
			'spicy'       => 0,
			'order'       => 20,
			'verify'      => 0,
		),
		array(
			'title'       => 'Talíř kebab Mazarat',
			'category'    => 'kebab-talir',
			'price'       => 200,
			'portion'     => 'Speciál',
			'description' => 'Maso, zelenina, sýr, olivy, jalapeños, omáčka, příloha (hranolky, nudle, rýže nebo chleba).',
			'allergens'   => '1, 7',
			'featured'    => 1,
			'veg'         => 0,
			'spicy'       => 1,
			'order'       => 30,
			'verify'      => 0,
		),
		array(
			'title'       => 'Salát s masem',
			'category'    => 'kebab-talir',
			'price'       => 150,
			'portion'     => 'Salát',
			'description' => 'Maso, mix zelenina, omáčka.',
			'allergens'   => '7',
			'featured'    => 0,
			'veg'         => 0,
			'spicy'       => 0,
			'order'       => 40,
			'verify'      => 0,
		),
		array(
			'title'       => 'Kapsalon',
			'category'    => 'kebab-talir',
			'price'       => 135,
			'portion'     => 'Talíř',
			'description' => 'Maso, hranolky, sýr, omáčka.',
			'allergens'   => '7',
			'featured'    => 0,
			'veg'         => 0,
			'spicy'       => 0,
			'order'       => 50,
			'verify'      => 0,
		),

		// VEGETARIAN.
		array(
			'title'       => 'Döner falafel',
			'category'    => 'vege-falafel',
			'price'       => 130,
			'portion'     => 'Vegetarian',
			'description' => 'Falafel, zelenina, omáčka.',
			'allergens'   => '1, 7, 11',
			'featured'    => 0,
			'veg'         => 1,
			'spicy'       => 0,
			'order'       => 10,
			'verify'      => 0,
		),
		array(
			'title'       => 'Dürüm falafel',
			'category'    => 'vege-falafel',
			'price'       => 140,
			'portion'     => 'Vegetarian',
			'description' => 'Falafel, zelenina, omáčka.',
			'allergens'   => '1, 7, 11',
			'featured'    => 1,
			'veg'         => 1,
			'spicy'       => 0,
			'order'       => 20,
			'verify'      => 0,
		),
		array(
			'title'       => 'Dürüm Halumy',
			'category'    => 'vege-falafel',
			'price'       => 140,
			'portion'     => 'Vegetarian',
			'description' => 'Halumy, zelenina, omáčka.',
			'allergens'   => '1, 7',
			'featured'    => 0,
			'veg'         => 1,
			'spicy'       => 0,
			'order'       => 30,
			'verify'      => 0,
		),
		array(
			'title'       => 'Smažený sýr',
			'category'    => 'vege-falafel',
			'price'       => 170,
			'portion'     => 'Talíř',
			'description' => 'Sýr, hranolky, zelenina, omáčka.',
			'allergens'   => '1, 3, 7',
			'featured'    => 0,
			'veg'         => 1,
			'spicy'       => 0,
			'order'       => 40,
			'verify'      => 0,
		),
		array(
			'title'       => 'Döner smažený sýr',
			'category'    => 'vege-falafel',
			'price'       => 130,
			'portion'     => 'Vegetarian',
			'description' => 'Smažený sýr v pita chlebu.',
			'allergens'   => '1, 3, 7',
			'featured'    => 0,
			'veg'         => 1,
			'spicy'       => 0,
			'order'       => 50,
			'verify'      => 0,
		),

		// NAVÍC.
		array(
			'title'       => 'Olivy',
			'category'    => 'navic',
			'price'       => 10,
			'portion'     => 'Přísada',
			'description' => '',
			'allergens'   => '',
			'featured'    => 0,
			'veg'         => 1,
			'spicy'       => 0,
			'order'       => 10,
			'verify'      => 0,
		),
		array(
			'title'       => 'Jalapeños',
			'category'    => 'navic',
			'price'       => 10,
			'portion'     => 'Přísada',
			'description' => '',
			'allergens'   => '',
			'featured'    => 0,
			'veg'         => 1,
			'spicy'       => 1,
			'order'       => 20,
			'verify'      => 0,
		),
		array(
			'title'       => 'Chleba',
			'category'    => 'navic',
			'price'       => 15,
			'portion'     => 'Pečivo',
			'description' => '',
			'allergens'   => '1',
			'featured'    => 0,
			'veg'         => 1,
			'spicy'       => 0,
			'order'       => 30,
			'verify'      => 0,
		),
		array(
			'title'       => 'Omáčka',
			'category'    => 'navic',
			'price'       => 10,
			'portion'     => 'Extra',
			'description' => '',
			'allergens'   => '7',
			'featured'    => 0,
			'veg'         => 1,
			'spicy'       => 0,
			'order'       => 40,
			'verify'      => 0,
		),

		// MENU.
		array(
			'title'       => 'Döner + hranolky + nápoj 0,33',
			'category'    => 'vyhodna-menu',
			'price'       => 180,
			'portion'     => 'Menu',
			'description' => 'Döner kebab, hranolky a chlazený nápoj 0,33 l.',
			'allergens'   => '1, 7',
			'featured'    => 1,
			'veg'         => 0,
			'spicy'       => 0,
			'order'       => 10,
			'verify'      => 0,
		),
		array(
			'title'       => 'Dürüm + hranolky + nápoj 0,33',
			'category'    => 'vyhodna-menu',
			'price'       => 190,
			'portion'     => 'Menu',
			'description' => 'Dürüm kebab, hranolky a chlazený nápoj 0,33 l.',
			'allergens'   => '1, 7',
			'featured'    => 1,
			'veg'         => 0,
			'spicy'       => 0,
			'order'       => 20,
			'verify'      => 0,
		),
	);
}

/**
 * Zajistí všechny kategorie menu a vrátí mapu slug => term_id.
 *
 * @return array<string, int>
 */
function zarat_ensure_seed_categories(): array {
	$term_ids = array();
	foreach ( zarat_get_seed_categories() as $cat ) {
		$existing = term_exists( $cat['slug'], 'zarat_menu_category' );
		if ( ! $existing ) {
			$created = wp_insert_term( $cat['name'], 'zarat_menu_category', array( 'slug' => $cat['slug'] ) );
			if ( ! is_wp_error( $created ) ) {
				$term_id = (int) $created['term_id'];
			} else {
				continue;
			}
		} else {
			$term_id = (int) ( is_array( $existing ) ? $existing['term_id'] : $existing );
			if ( function_exists( 'wp_update_term' ) ) {
				wp_update_term( $term_id, 'zarat_menu_category', array( 'name' => $cat['name'] ) );
			}
		}

		$term_ids[ $cat['slug'] ] = $term_id;
		update_term_meta( $term_id, '_zarat_cat_order', $cat['order'] );
		update_term_meta( $term_id, '_zarat_cat_subtitle', $cat['subtitle'] );
		update_term_meta( $term_id, '_zarat_cat_icon', $cat['icon'] );
	}

	return $term_ids;
}

/**
 * Vloží ověřené položky menu podle pole.
 *
 * @param array<string, int> $term_ids Mapa kategorií.
 */
function zarat_insert_seed_menu_items( array $term_ids ): void {
	foreach ( zarat_get_seed_menu_items() as $item ) {
		$post_id = wp_insert_post(
			array(
				'post_type'   => 'zarat_menu_item',
				'post_status' => 'publish',
				'post_title'  => $item['title'],
			)
		);

		if ( is_wp_error( $post_id ) || ! $post_id ) {
			continue;
		}

		if ( isset( $term_ids[ $item['category'] ] ) ) {
			wp_set_object_terms( $post_id, array( $term_ids[ $item['category'] ] ), 'zarat_menu_category' );
		}

		update_post_meta( $post_id, '_zarat_price', (int) $item['price'] );
		update_post_meta( $post_id, '_zarat_portion', (string) $item['portion'] );
		update_post_meta( $post_id, '_zarat_description', (string) $item['description'] );
		update_post_meta( $post_id, '_zarat_allergens', (string) $item['allergens'] );
		update_post_meta( $post_id, '_zarat_is_featured', (string) $item['featured'] );
		update_post_meta( $post_id, '_zarat_is_vegetarian', (string) $item['veg'] );
		update_post_meta( $post_id, '_zarat_is_spicy', (string) $item['spicy'] );
		update_post_meta( $post_id, '_zarat_is_available', '1' );
		update_post_meta( $post_id, '_zarat_needs_verification', (string) $item['verify'] );
		update_post_meta( $post_id, '_zarat_sort_order', (int) $item['order'] );
	}
}

/**
 * Spustí bezpečné naplnění databáze (pouze pokud položky ještě neexistují).
 */
function zarat_run_demo_seeder(): void {
	if ( ! get_option( ZARAT_OPTION_KEY ) ) {
		update_option( ZARAT_OPTION_KEY, zarat_get_default_settings() );
	}

	$term_ids      = zarat_ensure_seed_categories();
	$existing_menu = wp_count_posts( 'zarat_menu_item' );
	$total_menu    = isset( $existing_menu->publish ) ? (int) $existing_menu->publish : 0;

	if ( 0 === $total_menu ) {
		zarat_insert_seed_menu_items( $term_ids );
	}

	// Skupiny a ukázková galerie.
	$gallery_groups = array(
		'jidlo'      => 'Jídlo',
		'provozovna' => 'Provozovna',
	);
	$group_ids = array();
	foreach ( $gallery_groups as $slug => $name ) {
		$ex = term_exists( $slug, 'zarat_gallery_group' );
		if ( ! $ex ) {
			$cr = wp_insert_term( $name, 'zarat_gallery_group', array( 'slug' => $slug ) );
			if ( ! is_wp_error( $cr ) ) {
				$group_ids[ $slug ] = (int) $cr['term_id'];
			}
		} else {
			$group_ids[ $slug ] = (int) ( is_array( $ex ) ? $ex['term_id'] : $ex );
		}
	}

	$existing_gal = wp_count_posts( 'zarat_gallery_item' );
	$total_gal    = isset( $existing_gal->publish ) ? (int) $existing_gal->publish : 0;

	if ( 0 === $total_gal ) {
		$sample_gallery = array(
			array(
				'title'    => 'Dürüm Zarat a čerstvé hranolky',
				'group'    => 'jidlo',
				'fallback' => 'durum',
				'caption'  => 'Tenká tortilla s grilovaným masem, čerstvou zeleninou a domácími hranolky.',
				'order'    => 10,
			),
			array(
				'title'    => 'Kebab talíř se salátem',
				'group'    => 'jidlo',
				'fallback' => 'plate',
				'caption'  => 'Poctivá porce masa, domácích hranolek a čerstvě krájeného salátu.',
				'order'    => 20,
			),
			array(
				'title'    => 'Vchod z Palackého ulice (Židovská 69)',
				'group'    => 'provozovna',
				'fallback' => 'entrance',
				'caption'  => 'Provozovna v historickém centru Jičína se vstupem přímo z Palackého ulice.',
				'order'    => 30,
			),
			array(
				'title'    => 'Vegetariánský falafel a halloumi',
				'group'    => 'jidlo',
				'fallback' => 'vege',
				'caption'  => 'Křupavý cizrnový falafel, halloumi a bylinkový dresink.',
				'order'    => 40,
			),
		);

		foreach ( $sample_gallery as $g ) {
			$gid = wp_insert_post(
				array(
					'post_type'   => 'zarat_gallery_item',
					'post_status' => 'publish',
					'post_title'  => $g['title'],
				)
			);
			if ( is_wp_error( $gid ) || ! $gid ) {
				continue;
			}
			if ( isset( $group_ids[ $g['group'] ] ) ) {
				wp_set_object_terms( $gid, array( $group_ids[ $g['group'] ] ), 'zarat_gallery_group' );
			}
			update_post_meta( $gid, '_zarat_gallery_caption', $g['caption'] );
			update_post_meta( $gid, '_zarat_gallery_alt', $g['title'] );
			update_post_meta( $gid, '_zarat_gallery_order', $g['order'] );
			update_post_meta( $gid, '_zarat_gallery_sample', '1' );
			update_post_meta( $gid, '_zarat_gallery_fallback', $g['fallback'] );
		}
	}

	update_option( 'zarat_kebab_seeded', '1' );
	update_option( 'zarat_menu_verified_v13', '1' );
}

/**
 * Jednorázová aktualizace dřívějších neověřených položek menu při nahrání verze 1.3.0
 * na existující WordPress instalaci (ručně ověřené položky majitelem zůstanou zachovány).
 */
function zarat_maybe_sync_verified_menu_v13(): void {
	if ( '1' === get_option( 'zarat_menu_verified_v13' ) ) {
		return;
	}

	if ( '1' !== get_option( 'zarat_kebab_seeded' ) ) {
		return;
	}

	$term_ids   = zarat_ensure_seed_categories();
	$unverified = new WP_Query(
		array(
			'post_type'      => 'zarat_menu_item',
			'post_status'    => 'any',
			'posts_per_page' => -1,
			'fields'         => 'ids',
			'no_found_rows'  => true,
			'meta_query'     => array(
				array(
					'key'   => '_zarat_needs_verification',
					'value' => '1',
				),
			),
		)
	);

	if ( ! empty( $unverified->posts ) && function_exists( 'wp_delete_post' ) ) {
		foreach ( $unverified->posts as $old_id ) {
			wp_delete_post( (int) $old_id, true );
		}
		zarat_insert_seed_menu_items( $term_ids );
	}

	update_option( 'zarat_menu_verified_v13', '1' );
}
add_action( 'admin_init', 'zarat_maybe_sync_verified_menu_v13', 20 );

/**
 * Spustí seeder automaticky při první aktivaci šablony.
 */
function zarat_on_theme_switch(): void {
	if ( ! get_option( 'zarat_kebab_seeded' ) ) {
		zarat_run_demo_seeder();
	}
}
add_action( 'after_switch_theme', 'zarat_on_theme_switch' );

/**
 * Bezpečný ruční handler v administraci pro doplnění výchozích dat.
 */
function zarat_handle_reseed_request(): void {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Nemáte oprávnění k této akci.', 'zarat-kebab' ) );
	}

	check_admin_referer( 'zarat_reseed_action', 'zarat_reseed_nonce' );
	zarat_run_demo_seeder();

	wp_safe_redirect(
		add_query_arg(
			array(
				'page'           => 'zarat-kebab-settings',
				'tab'            => 'seo',
				'zarat_reseeded' => '1',
			),
			admin_url( 'admin.php' )
		)
	);
	exit;
}
add_action( 'admin_post_zarat_reseed_demo', 'zarat_handle_reseed_request' );
