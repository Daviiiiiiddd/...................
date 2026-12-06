<?php
/**
 * Custom Post Type Fotogalerie pro správu fotografií jídel a provozovny.
 *
 * @package ZaratKebab
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registruje CPT Fotogalerie a skupiny fotografií.
 */
function zarat_register_gallery_cpt(): void {
	$labels = array(
		'name'                  => __( 'Fotogalerie', 'zarat-kebab' ),
		'singular_name'         => __( 'Fotografie', 'zarat-kebab' ),
		'menu_name'             => __( 'Fotogalerie', 'zarat-kebab' ),
		'add_new'               => __( 'Nahrát fotografii', 'zarat-kebab' ),
		'add_new_item'          => __( 'Přidat fotografii do galerie', 'zarat-kebab' ),
		'edit_item'             => __( 'Upravit fotografii', 'zarat-kebab' ),
		'new_item'              => __( 'Nová fotografie', 'zarat-kebab' ),
		'featured_image'        => __( 'Obrázek v galerii', 'zarat-kebab' ),
		'set_featured_image'    => __( 'Vybrat nebo nahrát fotografii', 'zarat-kebab' ),
		'remove_featured_image' => __( 'Odebrat fotografii', 'zarat-kebab' ),
		'all_items'             => __( 'Všechny fotografie', 'zarat-kebab' ),
	);

	register_post_type(
		'zarat_gallery_item',
		array(
			'labels'              => $labels,
			'public'              => false,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'menu_position'       => 27,
			'menu_icon'           => 'dashicons-format-gallery',
			'capability_type'     => 'post',
			'map_meta_cap'        => true,
			'supports'            => array( 'title', 'thumbnail' ),
			'show_in_rest'        => false,
			'exclude_from_search' => true,
			'publicly_queryable'  => false,
		)
	);

	register_taxonomy(
		'zarat_gallery_group',
		'zarat_gallery_item',
		array(
			'labels'            => array(
				'name'          => __( 'Skupiny galerie', 'zarat-kebab' ),
				'singular_name' => __( 'Skupina galerie', 'zarat-kebab' ),
				'add_new_item'  => __( 'Přidat skupinu', 'zarat-kebab' ),
				'menu_name'     => __( 'Skupiny galerie', 'zarat-kebab' ),
			),
			'hierarchical'      => true,
			'public'            => false,
			'show_ui'           => true,
			'show_admin_column' => true,
			'show_in_rest'      => false,
		)
	);
}
add_action( 'init', 'zarat_register_gallery_cpt' );

/**
 * Meta box pro detaily fotografie v galerii.
 */
function zarat_add_gallery_metaboxes(): void {
	add_meta_box(
		'zarat_gallery_details',
		__( 'Popisek a nastavení fotografie', 'zarat-kebab' ),
		'zarat_render_gallery_metabox',
		'zarat_gallery_item',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'zarat_add_gallery_metaboxes' );

/**
 * Vykreslí formulář v metaboxu galerie.
 *
 * @param WP_Post $post Aktuální položka galerie.
 */
function zarat_render_gallery_metabox( WP_Post $post ): void {
	wp_nonce_field( 'zarat_save_gallery_meta', 'zarat_gallery_meta_nonce' );

	$caption   = (string) get_post_meta( $post->ID, '_zarat_gallery_caption', true );
	$alt       = (string) get_post_meta( $post->ID, '_zarat_gallery_alt', true );
	$order     = (int) get_post_meta( $post->ID, '_zarat_gallery_order', true );
	$is_sample = (string) get_post_meta( $post->ID, '_zarat_gallery_sample', true );
	$fallback  = (string) get_post_meta( $post->ID, '_zarat_gallery_fallback', true );
	?>
	<div class="zarat-metabox-grid">
		<div class="zarat-field zarat-field-full">
			<label for="zarat_gallery_caption"><strong><?php esc_html_e( 'Popisek pod fotografií', 'zarat-kebab' ); ?></strong></label>
			<input type="text" id="zarat_gallery_caption" name="zarat_gallery_caption" value="<?php echo esc_attr( $caption ); ?>" class="large-text" placeholder="např. Čerstvě krájené maso a domácí hranolky" />
		</div>
		<div class="zarat-field">
			<label for="zarat_gallery_alt"><strong><?php esc_html_e( 'Alternativní text (SEO a čtečky)', 'zarat-kebab' ); ?></strong></label>
			<input type="text" id="zarat_gallery_alt" name="zarat_gallery_alt" value="<?php echo esc_attr( $alt ); ?>" class="regular-text" placeholder="Popište, co je na fotce" />
		</div>
		<div class="zarat-field">
			<label for="zarat_gallery_order"><strong><?php esc_html_e( 'Pořadí v galerii', 'zarat-kebab' ); ?></strong></label>
			<input type="number" id="zarat_gallery_order" name="zarat_gallery_order" value="<?php echo esc_attr( (string) $order ); ?>" min="0" max="999" class="small-text" />
		</div>
		<div class="zarat-field zarat-field-full">
			<label class="zarat-verify-check">
				<input type="checkbox" name="zarat_gallery_sample" value="1" <?php checked( $is_sample, '1' ); ?> />
				<?php esc_html_e( 'Ukázkový náhled (po nahrání vlastní fotky přes „Náhledový obrázek“ vpravo toto pole odškrtněte)', 'zarat-kebab' ); ?>
			</label>
			<?php if ( $fallback ) : ?>
				<p class="description"><?php esc_html_e( 'Výchozí ukázková grafika je aktivní, dokud nenahrajete vlastní fotku v pravém sloupci.', 'zarat-kebab' ); ?></p>
			<?php endif; ?>
		</div>
	</div>
	<?php
}

/**
 * Uloží metadata položky galerie.
 *
 * @param int $post_id ID položky.
 */
function zarat_save_gallery_meta( int $post_id ): void {
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( wp_is_post_revision( $post_id ) || 'zarat_gallery_item' !== get_post_type( $post_id ) ) {
		return;
	}
	if ( ! isset( $_POST['zarat_gallery_meta_nonce'] ) ) {
		return;
	}

	$nonce = sanitize_text_field( wp_unslash( $_POST['zarat_gallery_meta_nonce'] ) );
	if ( ! wp_verify_nonce( $nonce, 'zarat_save_gallery_meta' ) ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	update_post_meta( $post_id, '_zarat_gallery_caption', isset( $_POST['zarat_gallery_caption'] ) ? sanitize_text_field( wp_unslash( $_POST['zarat_gallery_caption'] ) ) : '' );
	update_post_meta( $post_id, '_zarat_gallery_alt', isset( $_POST['zarat_gallery_alt'] ) ? sanitize_text_field( wp_unslash( $_POST['zarat_gallery_alt'] ) ) : '' );
	update_post_meta( $post_id, '_zarat_gallery_order', isset( $_POST['zarat_gallery_order'] ) ? min( 999, absint( wp_unslash( $_POST['zarat_gallery_order'] ) ) ) : 0 );
	update_post_meta( $post_id, '_zarat_gallery_sample', isset( $_POST['zarat_gallery_sample'] ) ? '1' : '0' );
}
add_action( 'save_post_zarat_gallery_item', 'zarat_save_gallery_meta' );

/**
 * Sloupce v seznamu fotogalerie.
 *
 * @param array<string, string> $columns Výchozí sloupce.
 * @return array<string, string>
 */
function zarat_gallery_admin_columns( array $columns ): array {
	return array(
		'cb'                             => $columns['cb'] ?? '<input type="checkbox" />',
		'zarat_gthumb'                   => __( 'Náhled', 'zarat-kebab' ),
		'title'                          => __( 'Název', 'zarat-kebab' ),
		'taxonomy-zarat_gallery_group'   => __( 'Skupina', 'zarat-kebab' ),
		'zarat_gstatus'                  => __( 'Typ obrázku', 'zarat-kebab' ),
		'zarat_gorder'                   => __( 'Pořadí', 'zarat-kebab' ),
	);
}
add_filter( 'manage_zarat_gallery_item_posts_columns', 'zarat_gallery_admin_columns' );

/**
 * Vykreslí vlastní sloupce galerie.
 *
 * @param string $column  Název sloupce.
 * @param int    $post_id ID příspěvku.
 */
function zarat_gallery_admin_column_content( string $column, int $post_id ): void {
	switch ( $column ) {
		case 'zarat_gthumb':
			if ( has_post_thumbnail( $post_id ) ) {
				echo get_the_post_thumbnail( $post_id, array( 56, 42 ), array( 'style' => 'border-radius:4px;object-fit:cover;' ) );
			} else {
				echo '<span class="zarat-admin-noimg">' . esc_html__( 'Ilustrace', 'zarat-kebab' ) . '</span>';
			}
			break;

		case 'zarat_gstatus':
			if ( '1' === get_post_meta( $post_id, '_zarat_gallery_sample', true ) && ! has_post_thumbnail( $post_id ) ) {
				echo '<span class="zarat-badge-admin zarat-badge-warn">' . esc_html__( 'Ukázka k výměně', 'zarat-kebab' ) . '</span>';
			} else {
				echo '<span class="zarat-badge-admin zarat-badge-ok">' . esc_html__( 'Vlastní foto', 'zarat-kebab' ) . '</span>';
			}
			break;

		case 'zarat_gorder':
			echo esc_html( (string) (int) get_post_meta( $post_id, '_zarat_gallery_order', true ) );
			break;
	}
}
add_action( 'manage_zarat_gallery_item_posts_custom_column', 'zarat_gallery_admin_column_content', 10, 2 );

/**
 * Načte položky fotogalerie pro frontend.
 *
 * @return array<int, array<string, mixed>>
 */
function zarat_get_gallery_items_data(): array {
	$query = new WP_Query(
		array(
			'post_type'      => 'zarat_gallery_item',
			'post_status'    => 'publish',
			'posts_per_page' => 60,
			'orderby'        => array(
				'meta_value_num' => 'ASC',
				'date'           => 'DESC',
			),
			'meta_key'       => '_zarat_gallery_order',
		)
	);

	$items = array();
	if ( $query->have_posts() ) {
		foreach ( $query->posts as $post ) {
			$terms       = get_the_terms( $post->ID, 'zarat_gallery_group' );
			$group_slugs = array();
			$group_names = array();
			if ( is_array( $terms ) ) {
				foreach ( $terms as $term ) {
					$group_slugs[] = $term->slug;
					$group_names[] = $term->name;
				}
			}

			$items[] = array(
				'id'         => $post->ID,
				'title'      => get_the_title( $post->ID ),
				'caption'    => (string) get_post_meta( $post->ID, '_zarat_gallery_caption', true ),
				'alt'        => (string) get_post_meta( $post->ID, '_zarat_gallery_alt', true ),
				'is_sample'  => '1' === get_post_meta( $post->ID, '_zarat_gallery_sample', true ),
				'fallback'   => (string) get_post_meta( $post->ID, '_zarat_gallery_fallback', true ),
				'thumb_id'   => get_post_thumbnail_id( $post->ID ),
				'groups'     => $group_slugs,
				'group_name' => $group_names[0] ?? __( 'Provozovna', 'zarat-kebab' ),
			);
		}
	}
	wp_reset_postdata();

	return $items;
}
