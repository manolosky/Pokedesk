<?php
/**
 * Register custom fields for Pokemon post type.
 *
 * @package Understrap
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

const POKEDEX_META_WEIGHT           = 'pokemon_weight';
const POKEDEX_META_POKEDEX_OLDER    = 'pokemon_pokedex_number_older_version';
const POKEDEX_META_POKEDEX_RECENT   = 'pokemon_pokedex_number_most_recent_version';
const POKEDEX_META_PRIMARY_TYPE     = 'pokemon_primary_type_term_id';
const POKEDEX_META_SECONDARY_TYPE   = 'pokemon_secondary_type_term_id';
const POKEDEX_META_REMOTE_IMAGE_URL = 'pokemon_image_url';
const POKEDEX_ATTACK_META_VERSION   = 'pokemon_attack_version_name';

add_action( 'init', 'pokedex_register_pokemon_fields' );
add_action( 'add_meta_boxes', 'pokedex_add_pokemon_fields_metabox' );

if ( false === function_exists( 'pokedex_register_pokemon_fields' ) ) {
	/**
	 * Registers Pokemon meta fields for REST API.
	 */
	function pokedex_register_pokemon_fields() {
		register_post_meta(
			POKEDEX_POST_TYPE,
			POKEDEX_META_WEIGHT,
			array(
				'type'              => 'string',
				'single'            => true,
				'show_in_rest'      => true,
				'sanitize_callback' => 'sanitize_text_field',
				'auth_callback'     => static fn() => current_user_can( 'edit_posts' ),
			)
		);

		register_post_meta(
			POKEDEX_POST_TYPE,
			POKEDEX_META_POKEDEX_OLDER,
			array(
				'type'              => 'integer',
				'single'            => true,
				'show_in_rest'      => true,
				'sanitize_callback' => 'absint',
				'auth_callback'     => static fn() => current_user_can( 'edit_posts' ),
			)
		);

		register_post_meta(
			POKEDEX_POST_TYPE,
			POKEDEX_META_POKEDEX_RECENT,
			array(
				'type'              => 'integer',
				'single'            => true,
				'show_in_rest'      => true,
				'sanitize_callback' => 'absint',
				'auth_callback'     => static fn() => current_user_can( 'edit_posts' ),
			)
		);

		register_post_meta(
			POKEDEX_POST_TYPE,
			POKEDEX_META_PRIMARY_TYPE,
			array(
				'type'              => 'integer',
				'single'            => true,
				'show_in_rest'      => true,
				'sanitize_callback' => 'absint',
				'auth_callback'     => static fn() => current_user_can( 'edit_posts' ),
			)
		);

		register_post_meta(
			POKEDEX_POST_TYPE,
			POKEDEX_META_SECONDARY_TYPE,
			array(
				'type'              => 'integer',
				'single'            => true,
				'show_in_rest'      => true,
				'sanitize_callback' => 'absint',
				'auth_callback'     => static fn() => current_user_can( 'edit_posts' ),
			)
		);

		register_post_meta(
			POKEDEX_POST_TYPE,
			POKEDEX_META_REMOTE_IMAGE_URL,
			array(
				'type'              => 'string',
				'single'            => true,
				'show_in_rest'      => true,
				'sanitize_callback' => 'esc_url_raw',
				'auth_callback'     => static fn() => current_user_can( 'edit_posts' ),
			)
		);

		register_term_meta(
			POKEDEX_TAXONOMY_ATTACK,
			POKEDEX_ATTACK_META_VERSION,
			array(
				'type'              => 'string',
				'single'            => true,
				'show_in_rest'      => true,
				'sanitize_callback' => 'sanitize_text_field',
				'auth_callback'     => static fn() => current_user_can( 'edit_posts' ),
			)
		);
	}
}

if ( false === function_exists( 'pokedex_add_pokemon_fields_metabox' ) ) {
	/**
	 * Adds Pokemon custom fields metabox.
	 */
	function pokedex_add_pokemon_fields_metabox() {
		add_meta_box(
			'pokedex-pokemon-fields',
			__( 'Attributes', 'pokedex' ),
			'pokedex_render_pokemon_fields_metabox',
			POKEDEX_POST_TYPE,
			'side',
			'default'
		);
	}
}

if ( false === function_exists( 'pokedex_render_pokemon_fields_metabox' ) ) {
	/**
	 * Renders Pokemon custom fields metabox.
	 *
	 * @param WP_Post $post Current post object.
	 */
	function pokedex_render_pokemon_fields_metabox( $post ) {
		$weight                     = (string) get_post_meta( $post->ID, POKEDEX_META_WEIGHT, true );
		$older_version_number       = (int) get_post_meta( $post->ID, POKEDEX_META_POKEDEX_OLDER, true );
		$most_recent_version_number = (int) get_post_meta( $post->ID, POKEDEX_META_POKEDEX_RECENT, true );
		$primary_type_term_id       = (int) get_post_meta( $post->ID, POKEDEX_META_PRIMARY_TYPE, true );
		$secondary_type_term_id     = (int) get_post_meta( $post->ID, POKEDEX_META_SECONDARY_TYPE, true );
		$remote_image_url           = (string) get_post_meta( $post->ID, POKEDEX_META_REMOTE_IMAGE_URL, true );
		?>
		<div style="margin-bottom: 15px;">
			<label for="pokedex-pokemon-weight" style="margin-bottom: 10px; display: block;"><strong><?php esc_html_e( 'Weight', 'pokedex' ); ?></strong></label>
			<input
				type="text"
				id="pokedex-pokemon-weight"
				value="<?php echo esc_attr( $weight ); ?>"
				class="w-auto"
				readonly
			/>
		</div>

		<div style="margin-bottom: 15px;">
			<label for="pokedex-pokemon-number-older" style="margin-bottom: 10px; display: block;"><strong><?php esc_html_e( 'Pokedex number - Older Version', 'pokedex' ); ?></strong></label>
			<input
				type="number"
				id="pokedex-pokemon-number-older"
				value="<?php echo esc_attr( (string) $older_version_number ); ?>"
				class="w-auto"
				readonly
			/>
			<small><?php esc_html_e( 'Pokedex number in the most recent version of the game', 'pokedex' ); ?></small>
		</div>

		<div style="margin-bottom: 15px;">
			<label for="pokedex-pokemon-number-most-recent" style="margin-bottom: 10px; display: block;"><strong><?php esc_html_e( 'Pokedex number - Most Recent Version', 'pokedex' ); ?></strong></label>
			<input
				type="number"
				id="pokedex-pokemon-number-most-recent"
				value="<?php echo esc_attr( (string) $most_recent_version_number ); ?>"
				class="w-auto"
				readonly
			/>
			<small><?php esc_html_e( 'Pokedex number in the most recent version of the game', 'pokedex' ); ?></small>
		</div>

		<div style="margin-bottom: 15px;">
			<label for="pokedex-pokemon-primary-type-term-id" style="margin-bottom: 10px; display: block;"><strong><?php esc_html_e( 'Primary Type Term ID', 'pokedex' ); ?></strong></label>
			<input
				type="number"
				id="pokedex-pokemon-primary-type-term-id"
				value="<?php echo esc_attr( (string) $primary_type_term_id ); ?>"
				class="w-auto"
				readonly
			/>
		</div>

		<div style="margin-bottom: 15px;">
			<label for="pokedex-pokemon-secondary-type-term-id" style="margin-bottom: 10px; display: block;"><strong><?php esc_html_e( 'Secondary Type Term ID', 'pokedex' ); ?></strong></label>
			<input
				type="number"
				id="pokedex-pokemon-secondary-type-term-id"
				value="<?php echo esc_attr( (string) $secondary_type_term_id ); ?>"
				class="w-auto"
				readonly
			/>
		</div>

		<div style="margin-bottom: 15px;">
			<label for="pokedex-pokemon-image-url" style="margin-bottom: 10px; display: block;"><strong><?php esc_html_e( 'Pokemon Image URL', 'pokedex' ); ?></strong></label>
			<input
				type="url"
				id="pokedex-pokemon-image-url"
				value="<?php echo esc_attr( $remote_image_url ); ?>"
				class="w-100"
				readonly
			/>
		</div>
		<?php
	}
}
