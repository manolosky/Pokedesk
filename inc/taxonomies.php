<?php
/**
 * Register custom taxonomies.
 *
 * @package Understrap
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

add_action( 'init', 'pokedex_register_taxonomies' );
add_action( 'add_meta_boxes', 'pokedex_replace_pokemon_type_metabox', 100 );
add_action( 'admin_menu', 'pokedex_remove_default_pokemon_type_metabox', 100 );

if ( false === function_exists( 'pokedex_register_taxonomies' ) ) {
	/**
	 * Registers all custom taxonomies for the Pokemon post type.
	 */
	function pokedex_register_taxonomies() {
		$type_labels = array(
			'name'              => _x( 'Type of Pokemon', 'taxonomy general name', 'pokedex' ),
			'singular_name'     => _x( 'Type of Pokemon', 'taxonomy singular name', 'pokedex' ),
			'search_items'      => __( 'Search Types of Pokemon', 'pokedex' ),
			'all_items'         => __( 'All Types of Pokemon', 'pokedex' ),
			'parent_item'       => __( 'Parent Type of Pokemon', 'pokedex' ),
			'parent_item_colon' => __( 'Parent Type of Pokemon:', 'pokedex' ),
			'edit_item'         => __( 'Edit Type of Pokemon', 'pokedex' ),
			'update_item'       => __( 'Update Type of Pokemon', 'pokedex' ),
			'add_new_item'      => __( 'Add New Type of Pokemon', 'pokedex' ),
			'new_item_name'     => __( 'New Type of Pokemon Name', 'pokedex' ),
			'menu_name'         => __( 'Type of Pokemon', 'pokedex' ),
		);

		$type_args = array(
			'labels'            => $type_labels,
			'public'            => true,
			'show_ui'           => true,
			'show_admin_column' => true,
			'show_in_nav_menus' => false,
			'show_tagcloud'     => false,
			'show_in_rest'      => false,
			'hierarchical'      => true,
			'meta_box_cb'       => false,
			'rewrite'           => array(
				'slug'       => 'pokemon-type',
				'with_front' => false,
			),
		);

		register_taxonomy( 'pokemon-type', array( 'pokemon' ), $type_args );

		$attacks_labels = array(
			'name'              => _x( 'Attacks', 'taxonomy general name', 'pokedex' ),
			'singular_name'     => _x( 'Attack', 'taxonomy singular name', 'pokedex' ),
			'search_items'      => __( 'Search Attacks', 'pokedex' ),
			'all_items'         => __( 'All Attacks', 'pokedex' ),
			'parent_item'       => __( 'Parent Attack', 'pokedex' ),
			'parent_item_colon' => __( 'Parent Attack:', 'pokedex' ),
			'edit_item'         => __( 'Edit Attack', 'pokedex' ),
			'update_item'       => __( 'Update Attack', 'pokedex' ),
			'add_new_item'      => __( 'Add New Attack', 'pokedex' ),
			'new_item_name'     => __( 'New Attack Name', 'pokedex' ),
			'menu_name'         => __( 'Attacks', 'pokedex' ),
		);

		$attacks_args = array(
			'labels'            => $attacks_labels,
			'public'            => true,
			'show_ui'           => true,
			'show_admin_column' => true,
			'show_in_nav_menus' => false,
			'show_tagcloud'     => false,
			'show_in_rest'      => true,
			'hierarchical'      => true,
			'rewrite'           => array(
				'slug'       => 'pokemon-attack',
				'with_front' => false,
			),
		);

		register_taxonomy( 'pokemon-attack', array( 'pokemon' ), $attacks_args );
	}
}

if ( false === function_exists( 'pokedex_replace_pokemon_type_metabox' ) ) {
	/**
	 * Replaces the default metabox with a single-select UI.
	 */
	function pokedex_replace_pokemon_type_metabox() {
		pokedex_remove_default_pokemon_type_metabox();

		add_meta_box(
			'pokedex-pokemon-type',
			__( 'Type of Pokemon', 'pokedex' ),
			'pokedex_render_pokemon_type_metabox',
			'pokemon',
			'side',
			'default'
		);
	}
}

if ( false === function_exists( 'pokedex_remove_default_pokemon_type_metabox' ) ) {
	/**
	 * Removes the default metabox for pokemon type taxonomy.
	 */
	function pokedex_remove_default_pokemon_type_metabox() {
		$metabox_ids = array(
			'tagsdiv-pokemon-type',
			'pokemon-typediv',
		);
		$contexts    = array( 'side', 'normal', 'advanced' );

		foreach ( $metabox_ids as $metabox_id ) {
			foreach ( $contexts as $context ) {
				remove_meta_box( $metabox_id, 'pokemon', $context );
			}
		}
	}
}

if ( false === function_exists( 'pokedex_render_pokemon_type_metabox' ) ) {
	/**
	 * Renders single-select control for pokemon type taxonomy.
	 *
	 * @param WP_Post $post Current post object.
	 */
	function pokedex_render_pokemon_type_metabox( $post ) {
		$taxonomy = 'pokemon-type';
		$terms    = get_terms(
			array(
				'taxonomy'   => $taxonomy,
				'hide_empty' => false,
			)
		);
		$selected = wp_get_post_terms(
			$post->ID,
			$taxonomy,
			array(
				'fields' => 'ids',
			)
		);
		$current  = 0;

		if ( false === is_wp_error( $selected ) && ! empty( $selected ) ) {
			$current = (int) $selected[0];
		}

		?>
		<div class="pokedex-pokemon-type-metabox" style="width: 100%;">
			<label for="pokedex-pokemon-type-select" class="screen-reader-text">
				<?php esc_html_e( 'Type of Pokemon', 'pokedex' ); ?>
			</label>
			<select id="pokedex-pokemon-type-select" name="tax_input[<?php echo esc_attr( $taxonomy ); ?>][]" class="w-auto">
				<option value="0"><?php esc_html_e( 'Select a type', 'pokedex' ); ?></option>
				<?php
				if ( false === is_wp_error( $terms ) ) :
					foreach ( $terms as $term ) :
						$term_id = (int) $term->term_id;
						$term_id = $term_id > 0 ? $term_id : 0;
						$term_name = $term_id > 0 ? $term->name : '';
						?>
						<option value="<?php echo esc_attr( (string) $term_id ); ?>" <?php selected( $current, (int) $term_id ); ?>>
							<?php echo esc_html( $term_name ); ?>
						</option>
						<?php
					endforeach;
				endif;
				?>
			</select>
		</div>
		<?php
	}
}
