<?php
/**
 * Custom Post Type Jídelní lístek a taxonomie Kategorie jídel.
 *
 * @package ZaratKebab
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registruje CPT pro položky jídelního lístku a taxonomii kategorií.
 */
function zarat_register_menu_cpt(): void {
	$labels = array(
		'name'                  => __( 'Jídelní lístek', 'zarat-kebab' ),
		'singular_name'         => __( 'Položka menu', 'zarat-kebab' ),
		'menu_name'             => __( 'Jídelní lístek', 'zarat-kebab' ),
		'add_new'               => __( 'Přidat jídlo', 'zarat-kebab' ),
		'add_new_item'          => __( 'Přidat nové jídlo do menu', 'zarat-kebab' ),
		'edit_item'             => __( 'Upravit jídlo', 'zarat-kebab' ),
		'new_item'              => __( 'Nové jídlo', 'zarat-kebab' ),
		'view_item'             => __( 'Zobrazit jídlo', 'zarat-kebab' ),
		'search_items'          => __( 'Hledat v jídelním lístku', 'zarat-kebab' ),
		'not_found'             => __( 'Žádná jídla zatím nejsou přidána.', 'zarat-kebab' ),
		'not_found_in_trash'    => __( 'V koši nejsou žádná jídla.', 'zarat-kebab' ),
		'featured_image'        => __( 'Fotografie jídla', 'zarat-kebab' ),
		'set_featured_image'    => __( 'Vybrat fotografii jídla', 'zarat-kebab' ),
		'remove_featured_image' => __( 'Odebrat fotografii', 'zarat-kebab' ),
		'all_items'             => __( 'Všechna jídla', 'zarat-kebab' ),
	);

	register_post_type(
		'zarat_menu_item',
		array(
			'labels'              => $labels,
			'public'              => false,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'menu_position'       => 26,
			'menu_icon'           => 'dashicons-food',
			'capability_type'     => 'post',
			'map_meta_cap'        => true,
			'supports'            => array( 'title', 'thumbnail' ),
			'show_in_rest'        => false,
			'exclude_from_search' => true,
			'publicly_queryable'  => false,
		)
	);

	$cat_labels = array(
		'name'              => __( 'Kategorie jídel', 'zarat-kebab' ),
		'singular_name'     => __( 'Kategorie jídel', 'zarat-kebab' ),
		'search_items'      => __( 'Hledat kategorie', 'zarat-kebab' ),
		'all_items'         => __( 'Všechny kategorie', 'zarat-kebab' ),
		'edit_item'         => __( 'Upravit kategorii', 'zarat-kebab' ),
		'update_item'       => __( 'Aktualizovat kategorii', 'zarat-kebab' ),
		'add_new_item'      => __( 'Přidat novou kategorii', 'zarat-kebab' ),
		'new_item_name'     => __( 'Název nové kategorie', 'zarat-kebab' ),
		'menu_name'         => __( 'Kategorie jídel', 'zarat-kebab' ),
	);

	register_taxonomy(
		'zarat_menu_category',
		'zarat_menu_item',
		array(
			'labels'            => $cat_labels,
			'hierarchical'      => true,
			'public'            => false,
			'show_ui'           => true,
			'show_admin_column' => true,
			'show_in_rest'      => false,
		)
	);
}
add_action( 'init', 'zarat_register_menu_cpt' );

/**
 * Přidá meta box s parametry pokrmu.
 */
function zarat_add_menu_metaboxes(): void {
	add_meta_box(
		'zarat_menu_details',
		__( 'Parametry pokrmu (cena, popis, alergeny)', 'zarat-kebab' ),
		'zarat_render_menu_metabox',
		'zarat_menu_item',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'zarat_add_menu_metaboxes' );

/**
 * Vykreslí meta box pro úpravu pokrmu.
 *
 * @param WP_Post $post Objekt aktuálního příspěvku.
 */
function zarat_render_menu_metabox( WP_Post $post ): void {
	wp_nonce_field( 'zarat_save_menu_meta', 'zarat_menu_meta_nonce' );

	$price              = get_post_meta( $post->ID, '_zarat_price', true );
	$portion            = (string) get_post_meta( $post->ID, '_zarat_portion', true );
	$description        = (string) get_post_meta( $post->ID, '_zarat_description', true );
	$allergens          = (string) get_post_meta( $post->ID, '_zarat_allergens', true );
	$sort_order         = (int) get_post_meta( $post->ID, '_zarat_sort_order', true );
	$is_veg             = (string) get_post_meta( $post->ID, '_zarat_is_vegetarian', true );
	$is_spicy           = (string) get_post_meta( $post->ID, '_zarat_is_spicy', true );
	$is_featured        = (string) get_post_meta( $post->ID, '_zarat_is_featured', true );
	$is_available       = get_post_meta( $post->ID, '_zarat_is_available', true );
	$needs_verification = (string) get_post_meta( $post->ID, '_zarat_needs_verification', true );

	if ( '' === $is_available ) {
		$is_available = '1';
	}
	?>
	<div class="zarat-metabox-grid">
		<div class="zarat-field">
			<label for="zarat_price"><strong><?php esc_html_e( 'Cena v Kč', 'zarat-kebab' ); ?></strong></label>
			<input type="number" id="zarat_price" name="zarat_price" min="0" max="9999" step="1" value="<?php echo esc_attr( (string) $price ); ?>" class="regular-text" placeholder="např. 200" />
			<p class="description"><?php esc_html_e( 'Zadejte celé číslo v Kč (0 = zobrazí se „Cena dle nabídky“).', 'zarat-kebab' ); ?></p>
		</div>

		<div class="zarat-field">
			<label for="zarat_portion"><strong><?php esc_html_e( 'Velikost / Porce (volitelné)', 'zarat-kebab' ); ?></strong></label>
			<input type="text" id="zarat_portion" name="zarat_portion" value="<?php echo esc_attr( $portion ); ?>" class="regular-text" placeholder="např. Klasik / Velký / 0,33 l" />
		</div>

		<div class="zarat-field zarat-field-full">
			<label for="zarat_description"><strong><?php esc_html_e( 'Krátký popis surovin a omáčky', 'zarat-kebab' ); ?></strong></label>
			<textarea id="zarat_description" name="zarat_description" rows="3" class="large-text" placeholder="např. Maso dle výběru, čerstvá zelenina, omáčka v tortille."><?php echo esc_textarea( $description ); ?></textarea>
		</div>

		<div class="zarat-field">
			<label for="zarat_allergens"><strong><?php esc_html_e( 'Alergeny (čísla dle EU)', 'zarat-kebab' ); ?></strong></label>
			<input type="text" id="zarat_allergens" name="zarat_allergens" value="<?php echo esc_attr( $allergens ); ?>" class="regular-text" placeholder="např. 1, 7 (k ověření dle dodávky)" />
		</div>

		<div class="zarat-field">
			<label for="zarat_sort_order"><strong><?php esc_html_e( 'Pořadí v kategorii', 'zarat-kebab' ); ?></strong></label>
			<input type="number" id="zarat_sort_order" name="zarat_sort_order" min="0" max="999" step="1" value="<?php echo esc_attr( (string) $sort_order ); ?>" class="small-text" />
			<p class="description"><?php esc_html_e( 'Menší číslo se zobrazí výše (0, 10, 20…).', 'zarat-kebab' ); ?></p>
		</div>

		<div class="zarat-field zarat-field-full zarat-checkbox-group">
			<label>
				<input type="checkbox" name="zarat_is_featured" value="1" <?php checked( $is_featured, '1' ); ?> />
				<?php esc_html_e( 'Doporučujeme / Oblíbené jídlo', 'zarat-kebab' ); ?>
			</label>
			<label>
				<input type="checkbox" name="zarat_is_vegetarian" value="1" <?php checked( $is_veg, '1' ); ?> />
				<?php esc_html_e( 'Vegetariánská položka', 'zarat-kebab' ); ?>
			</label>
			<label>
				<input type="checkbox" name="zarat_is_spicy" value="1" <?php checked( $is_spicy, '1' ); ?> />
				<?php esc_html_e( 'Pikantní varianta', 'zarat-kebab' ); ?>
			</label>
			<label>
				<input type="checkbox" name="zarat_is_available" value="1" <?php checked( $is_available, '1' ); ?> />
				<?php esc_html_e( 'Aktivní na webu (odškrtnutím dočasně skryjete)', 'zarat-kebab' ); ?>
			</label>
			<label class="zarat-verify-check">
				<input type="checkbox" name="zarat_needs_verification" value="1" <?php checked( $needs_verification, '1' ); ?> />
				<?php esc_html_e( 'Vyžaduje kontrolu majitele (odškrtněte po ověření ceny a popisu)', 'zarat-kebab' ); ?>
			</label>
		</div>
	</div>
	<?php
}

/**
 * Uloží metadata pokrmu s kontrolou nonce, oprávnění a sanitizací.
 *
 * @param int $post_id ID ukládaného příspěvku.
 */
function zarat_save_menu_meta( int $post_id ): void {
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( wp_is_post_revision( $post_id ) ) {
		return;
	}
	if ( 'zarat_menu_item' !== get_post_type( $post_id ) ) {
		return;
	}
	if ( ! isset( $_POST['zarat_menu_meta_nonce'] ) ) {
		return;
	}

	$nonce = sanitize_text_field( wp_unslash( $_POST['zarat_menu_meta_nonce'] ) );
	if ( ! wp_verify_nonce( $nonce, 'zarat_save_menu_meta' ) ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$price       = isset( $_POST['zarat_price'] ) ? min( 9999, absint( wp_unslash( $_POST['zarat_price'] ) ) ) : 0;
	$portion     = isset( $_POST['zarat_portion'] ) ? sanitize_text_field( wp_unslash( $_POST['zarat_portion'] ) ) : '';
	$description = isset( $_POST['zarat_description'] ) ? sanitize_textarea_field( wp_unslash( $_POST['zarat_description'] ) ) : '';
	$allergens   = isset( $_POST['zarat_allergens'] ) ? sanitize_text_field( wp_unslash( $_POST['zarat_allergens'] ) ) : '';
	$sort_order  = isset( $_POST['zarat_sort_order'] ) ? min( 999, absint( wp_unslash( $_POST['zarat_sort_order'] ) ) ) : 0;

	update_post_meta( $post_id, '_zarat_price', $price );
	update_post_meta( $post_id, '_zarat_portion', $portion );
	update_post_meta( $post_id, '_zarat_description', $description );
	update_post_meta( $post_id, '_zarat_allergens', $allergens );
	update_post_meta( $post_id, '_zarat_sort_order', $sort_order );
	update_post_meta( $post_id, '_zarat_is_vegetarian', isset( $_POST['zarat_is_vegetarian'] ) ? '1' : '0' );
	update_post_meta( $post_id, '_zarat_is_spicy', isset( $_POST['zarat_is_spicy'] ) ? '1' : '0' );
	update_post_meta( $post_id, '_zarat_is_featured', isset( $_POST['zarat_is_featured'] ) ? '1' : '0' );
	update_post_meta( $post_id, '_zarat_is_available', isset( $_POST['zarat_is_available'] ) ? '1' : '0' );
	update_post_meta( $post_id, '_zarat_needs_verification', isset( $_POST['zarat_needs_verification'] ) ? '1' : '0' );
}
add_action( 'save_post_zarat_menu_item', 'zarat_save_menu_meta' );

/**
 * Přidá pole pro pořadí kategorie jídel v taxonomii.
 *
 * @param WP_Term|string $term Objekt kategorie při editaci nebo název taxonomie.
 */
function zarat_render_category_order_field( $term ): void {
	$order    = 10;
	$subtitle = '';
	$icon     = 'doner';

	if ( $term instanceof WP_Term ) {
		$saved_order = get_term_meta( $term->term_id, '_zarat_cat_order', true );
		$order       = '' !== $saved_order ? (int) $saved_order : 10;
		$subtitle    = (string) get_term_meta( $term->term_id, '_zarat_cat_subtitle', true );
		$icon        = (string) get_term_meta( $term->term_id, '_zarat_cat_icon', true );
		if ( '' === $icon ) {
			$icon = 'doner';
		}
		?>
		<tr class="form-field">
			<th scope="row"><label for="zarat_cat_order"><?php esc_html_e( 'Pořadí zobrazení', 'zarat-kebab' ); ?></label></th>
			<td>
				<input type="number" name="zarat_cat_order" id="zarat_cat_order" value="<?php echo esc_attr( (string) $order ); ?>" min="0" max="999" />
				<p class="description"><?php esc_html_e( 'Menší číslo se zobrazí jako první záložka v menu.', 'zarat-kebab' ); ?></p>
			</td>
		</tr>
		<tr class="form-field">
			<th scope="row"><label for="zarat_cat_subtitle"><?php esc_html_e( 'Krátký popis kategorie', 'zarat-kebab' ); ?></label></th>
			<td>
				<input type="text" name="zarat_cat_subtitle" id="zarat_cat_subtitle" value="<?php echo esc_attr( $subtitle ); ?>" class="regular-text" />
			</td>
		</tr>
		<tr class="form-field">
			<th scope="row"><label for="zarat_cat_icon"><?php esc_html_e( 'Ikona plakátu', 'zarat-kebab' ); ?></label></th>
			<td>
				<select name="zarat_cat_icon" id="zarat_cat_icon">
					<option value="doner" <?php selected( $icon, 'doner' ); ?>><?php esc_html_e( 'Döner / Pita', 'zarat-kebab' ); ?></option>
					<option value="durum" <?php selected( $icon, 'durum' ); ?>><?php esc_html_e( 'Dürüm / Tortilla', 'zarat-kebab' ); ?></option>
					<option value="box" <?php selected( $icon, 'box' ); ?>><?php esc_html_e( 'Kebab Box', 'zarat-kebab' ); ?></option>
					<option value="plate" <?php selected( $icon, 'plate' ); ?>><?php esc_html_e( 'Kebab Talíř', 'zarat-kebab' ); ?></option>
					<option value="vege" <?php selected( $icon, 'vege' ); ?>><?php esc_html_e( 'Falafel & Vege', 'zarat-kebab' ); ?></option>
					<option value="extra" <?php selected( $icon, 'extra' ); ?>><?php esc_html_e( 'Přídavky / Navíc', 'zarat-kebab' ); ?></option>
					<option value="combo" <?php selected( $icon, 'combo' ); ?>><?php esc_html_e( 'Výhodná menu', 'zarat-kebab' ); ?></option>
					<option value="drink" <?php selected( $icon, 'drink' ); ?>><?php esc_html_e( 'Nápoje', 'zarat-kebab' ); ?></option>
				</select>
			</td>
		</tr>
		<?php
		wp_nonce_field( 'zarat_save_cat_meta', 'zarat_cat_meta_nonce' );
		return;
	}
	?>
	<div class="form-field">
		<label for="zarat_cat_order"><?php esc_html_e( 'Pořadí zobrazení', 'zarat-kebab' ); ?></label>
		<input type="number" name="zarat_cat_order" id="zarat_cat_order" value="10" min="0" max="999" />
	</div>
	<div class="form-field">
		<label for="zarat_cat_subtitle"><?php esc_html_e( 'Krátký popis kategorie', 'zarat-kebab' ); ?></label>
		<input type="text" name="zarat_cat_subtitle" id="zarat_cat_subtitle" value="" />
	</div>
	<?php
	wp_nonce_field( 'zarat_save_cat_meta', 'zarat_cat_meta_nonce' );
}
add_action( 'zarat_menu_category_add_form_fields', 'zarat_render_category_order_field' );
add_action( 'zarat_menu_category_edit_form_fields', 'zarat_render_category_order_field' );

/**
 * Uloží metadata kategorie jídel.
 *
 * @param int $term_id ID termu.
 */
function zarat_save_category_meta( int $term_id ): void {
	if ( ! current_user_can( 'manage_categories' ) ) {
		return;
	}
	if ( ! isset( $_POST['zarat_cat_meta_nonce'] ) ) {
		return;
	}

	$nonce = sanitize_text_field( wp_unslash( $_POST['zarat_cat_meta_nonce'] ) );
	if ( ! wp_verify_nonce( $nonce, 'zarat_save_cat_meta' ) ) {
		return;
	}

	if ( isset( $_POST['zarat_cat_order'] ) ) {
		update_term_meta( $term_id, '_zarat_cat_order', min( 999, absint( wp_unslash( $_POST['zarat_cat_order'] ) ) ) );
	}
	if ( isset( $_POST['zarat_cat_subtitle'] ) ) {
		update_term_meta( $term_id, '_zarat_cat_subtitle', sanitize_text_field( wp_unslash( $_POST['zarat_cat_subtitle'] ) ) );
	}
	if ( isset( $_POST['zarat_cat_icon'] ) ) {
		$allowed = array( 'doner', 'durum', 'box', 'plate', 'vege', 'extra', 'combo', 'drink' );
		$icon    = sanitize_key( wp_unslash( $_POST['zarat_cat_icon'] ) );
		update_term_meta( $term_id, '_zarat_cat_icon', in_array( $icon, $allowed, true ) ? $icon : 'doner' );
	}
}
add_action( 'created_zarat_menu_category', 'zarat_save_category_meta' );
add_action( 'edited_zarat_menu_category', 'zarat_save_category_meta' );

/**
 * Přehledné sloupce v tabulce Jídelní lístek (vč. ceny a stavu ověření).
 *
 * @param array<string, string> $columns Výchozí sloupce.
 * @return array<string, string>
 */
function zarat_menu_admin_columns( array $columns ): array {
	$new = array(
		'cb'                            => $columns['cb'] ?? '<input type="checkbox" />',
		'zarat_thumb'                   => __( 'Foto', 'zarat-kebab' ),
		'title'                         => __( 'Název jídla', 'zarat-kebab' ),
		'taxonomy-zarat_menu_category'  => __( 'Kategorie', 'zarat-kebab' ),
		'zarat_price'                   => __( 'Cena', 'zarat-kebab' ),
		'zarat_order'                   => __( 'Pořadí', 'zarat-kebab' ),
		'zarat_status'                  => __( 'Stav', 'zarat-kebab' ),
	);
	return $new;
}
add_filter( 'manage_zarat_menu_item_posts_columns', 'zarat_menu_admin_columns' );

/**
 * Vykreslí obsah vlastních sloupců v seznamu jídel.
 *
 * @param string $column  Název sloupce.
 * @param int    $post_id ID položky.
 */
function zarat_menu_admin_column_content( string $column, int $post_id ): void {
	switch ( $column ) {
		case 'zarat_thumb':
			if ( has_post_thumbnail( $post_id ) ) {
				echo get_the_post_thumbnail( $post_id, array( 48, 48 ), array( 'style' => 'border-radius:4px;object-fit:cover;' ) );
			} else {
				echo '<span class="zarat-admin-noimg">—</span>';
			}
			break;

		case 'zarat_price':
			$price = get_post_meta( $post_id, '_zarat_price', true );
			echo '<strong class="zarat-col-price" data-price="' . esc_attr( (string) absint( $price ) ) . '">' . esc_html( zarat_format_price( $price ) ) . '</strong>';
			break;

		case 'zarat_order':
			$order = (int) get_post_meta( $post_id, '_zarat_sort_order', true );
			echo '<span class="zarat-col-order" data-order="' . esc_attr( (string) $order ) . '">' . esc_html( (string) $order ) . '</span>';
			break;

		case 'zarat_status':
			$avail  = get_post_meta( $post_id, '_zarat_is_available', true );
			$verify = get_post_meta( $post_id, '_zarat_needs_verification', true );
			if ( '0' === $avail ) {
				echo '<span class="zarat-badge-admin zarat-badge-muted">' . esc_html__( 'Skryto', 'zarat-kebab' ) . '</span> ';
			}
			if ( '1' === $verify ) {
				echo '<span class="zarat-badge-admin zarat-badge-warn">' . esc_html__( 'K ověření', 'zarat-kebab' ) . '</span>';
			} else {
				echo '<span class="zarat-badge-admin zarat-badge-ok">' . esc_html__( 'Ověřeno', 'zarat-kebab' ) . '</span>';
			}
			break;
	}
}
add_action( 'manage_zarat_menu_item_posts_custom_column', 'zarat_menu_admin_column_content', 10, 2 );

/**
 * Rychlá úprava ceny přímo z přehledu jídelního lístku (Quick Edit).
 *
 * @param string $column_name Název sloupce.
 * @param string $post_type   Typ příspěvku.
 */
function zarat_menu_quick_edit_box( string $column_name, string $post_type ): void {
	if ( 'zarat_menu_item' !== $post_type || 'zarat_price' !== $column_name ) {
		return;
	}
	wp_nonce_field( 'zarat_quick_edit_menu', 'zarat_quick_edit_nonce' );
	?>
	<fieldset class="inline-edit-col-right">
		<div class="inline-edit-col">
			<label>
				<span class="title"><?php esc_html_e( 'Cena (Kč)', 'zarat-kebab' ); ?></span>
				<span class="input-text-wrap"><input type="number" name="zarat_quick_price" class="zarat-quick-price" min="0" max="9999" value="" /></span>
			</label>
			<label>
				<input type="checkbox" name="zarat_quick_verified" value="1" />
				<span class="checkbox-title"><?php esc_html_e( 'Označit cenu jako ověřenou', 'zarat-kebab' ); ?></span>
			</label>
		</div>
	</fieldset>
	<?php
}
add_action( 'quick_edit_custom_box', 'zarat_menu_quick_edit_box', 10, 2 );

/**
 * Uloží rychlou úpravu ceny z Quick Editu.
 *
 * @param int $post_id ID položky.
 */
function zarat_save_menu_quick_edit( int $post_id ): void {
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( 'zarat_menu_item' !== get_post_type( $post_id ) ) {
		return;
	}
	if ( ! isset( $_POST['zarat_quick_edit_nonce'] ) ) {
		return;
	}

	$nonce = sanitize_text_field( wp_unslash( $_POST['zarat_quick_edit_nonce'] ) );
	if ( ! wp_verify_nonce( $nonce, 'zarat_quick_edit_menu' ) ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	if ( isset( $_POST['zarat_quick_price'] ) ) {
		update_post_meta( $post_id, '_zarat_price', min( 9999, absint( wp_unslash( $_POST['zarat_quick_price'] ) ) ) );
	}
	if ( isset( $_POST['zarat_quick_verified'] ) ) {
		update_post_meta( $post_id, '_zarat_needs_verification', '0' );
	}
}
add_action( 'save_post_zarat_menu_item', 'zarat_save_menu_quick_edit' );

/**
 * Vrátí seřazené kategorie jídelního lístku.
 *
 * @return array<int, WP_Term>
 */
function zarat_get_ordered_menu_categories(): array {
	$terms = get_terms(
		array(
			'taxonomy'   => 'zarat_menu_category',
			'hide_empty' => true,
		)
	);

	if ( is_wp_error( $terms ) || empty( $terms ) ) {
		return array();
	}

	usort(
		$terms,
		static function ( WP_Term $a, WP_Term $b ): int {
			$order_a = (int) get_term_meta( $a->term_id, '_zarat_cat_order', true );
			$order_b = (int) get_term_meta( $b->term_id, '_zarat_cat_order', true );
			if ( $order_a === $order_b ) {
				return strcmp( $a->name, $b->name );
			}
			return $order_a <=> $order_b;
		}
	);

	return $terms;
}

/**
 * Načte aktivní položky jídelního lístku seřazené podle pořadí.
 *
 * @return array<int, array<string, mixed>>
 */
function zarat_get_menu_items_data(): array {
	$query = new WP_Query(
		array(
			'post_type'      => 'zarat_menu_item',
			'post_status'    => 'publish',
			'posts_per_page' => 200,
			'orderby'        => array(
				'meta_value_num' => 'ASC',
				'title'          => 'ASC',
			),
			'meta_key'       => '_zarat_sort_order',
			'meta_query'     => array(
				'relation' => 'OR',
				array(
					'key'     => '_zarat_is_available',
					'value'   => '0',
					'compare' => '!=',
				),
				array(
					'key'     => '_zarat_is_available',
					'compare' => 'NOT EXISTS',
				),
			),
		)
	);

	$items = array();
	if ( $query->have_posts() ) {
		foreach ( $query->posts as $post ) {
			$terms      = get_the_terms( $post->ID, 'zarat_menu_category' );
			$cat_slugs  = array();
			$cat_names  = array();
			if ( is_array( $terms ) ) {
				foreach ( $terms as $term ) {
					$cat_slugs[] = $term->slug;
					$cat_names[] = $term->name;
				}
			}

			$items[] = array(
				'id'                 => $post->ID,
				'title'              => get_the_title( $post->ID ),
				'price'              => (int) get_post_meta( $post->ID, '_zarat_price', true ),
				'portion'            => (string) get_post_meta( $post->ID, '_zarat_portion', true ),
				'description'        => (string) get_post_meta( $post->ID, '_zarat_description', true ),
				'allergens'          => (string) get_post_meta( $post->ID, '_zarat_allergens', true ),
				'is_vegetarian'      => '1' === get_post_meta( $post->ID, '_zarat_is_vegetarian', true ),
				'is_spicy'           => '1' === get_post_meta( $post->ID, '_zarat_is_spicy', true ),
				'is_featured'        => '1' === get_post_meta( $post->ID, '_zarat_is_featured', true ),
				'needs_verification' => '1' === get_post_meta( $post->ID, '_zarat_needs_verification', true ),
				'categories'         => $cat_slugs,
				'category_names'     => $cat_names,
				'thumb_id'           => get_post_thumbnail_id( $post->ID ),
			);
		}
	}
	wp_reset_postdata();

	return $items;
}
