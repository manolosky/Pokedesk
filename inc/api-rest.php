<?php
/**
 * Pokemon API integration.
 *
 * @package Understrap
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

const POKEDEX_API_POKEMON_ENDPOINT = 'https://pokeapi.co/api/v2/pokemon/';

add_action( 'rest_api_init', 'pokedex_register_rest_routes' );

/**
 * Registers custom REST routes for Pokedex.
 */
function pokedex_register_rest_routes() {
	register_rest_route(
		'pokedex/v1',
		'/pokemon/(?P<id>\d+)/oldest-version',
		array(
			'methods'             => WP_REST_Server::READABLE,
			'callback'            => 'pokedex_rest_get_pokemon_oldest_version',
			'permission_callback' => '__return_true',
			'args'                => array(
				'id' => array(
					'validate_callback' => static fn( $param ) => 0 < absint( (int) $param ),
				),
			),
		)
	);

	register_rest_route(
		'pokedex/v1',
		'/pokemon/random',
		array(
			'methods'             => WP_REST_Server::READABLE,
			'callback'            => 'pokedex_rest_get_random_pokemon',
			'permission_callback' => '__return_true',
		)
	);

	register_rest_route(
		'pokedex/v1',
		'/pokemon/create-from-pokeapi-random',
		array(
			'methods'             => WP_REST_Server::CREATABLE,
			'callback'            => 'pokedex_rest_create_pokemon_from_pokeapi_random',
			'permission_callback' => 'pokedex_rest_can_import_random_pokemon_from_api',
			'args'                => array(
				'pokemon_name' => array(
					'required'          => true,
					'sanitize_callback' => 'sanitize_text_field',
				),
				'pokemon_url'  => array(
					'required'          => true,
					'sanitize_callback' => 'esc_url_raw',
				),
			),
		)
	);

	register_rest_route(
		'pokedex/v1',
		'/pokemon/stored',
		array(
			'methods'             => WP_REST_Server::READABLE,
			'callback'            => 'pokedex_rest_list_stored_pokemon_by_recent_pokedex',
			'permission_callback' => '__return_true',
		)
	);

	register_rest_route(
		'pokedex/v1',
		'/pokemon/stored/(?P<id>\d+)',
		array(
			'methods'             => WP_REST_Server::READABLE,
			'callback'            => 'pokedex_rest_get_stored_pokemon_by_recent_pokedex',
			'permission_callback' => '__return_true',
			'args'                => array(
				'id' => array(
					'validate_callback' => static fn( $param ) => 0 < absint( (int) $param ),
				),
			),
		)
	);
}

/**
 * Checks whether current user can import Pokemon content.
 *
 * @return bool
 */
function pokedex_current_user_can_import_pokemon(): bool {
	if ( true === current_user_can( 'manage_options' ) ) {
		return true;
	}

	$post_type_object = get_post_type_object( POKEDEX_POST_TYPE );
	if ( false === ( $post_type_object instanceof WP_Post_Type ) ) {
		return current_user_can( 'edit_posts' );
	}

	$create_posts_capability = (string) $post_type_object->cap->create_posts;
	if ( '' === $create_posts_capability ) {
		return current_user_can( 'edit_posts' );
	}

	return current_user_can( $create_posts_capability );
}

/**
 * Permission callback for random Pokemon import endpoint.
 *
 * @return bool|WP_Error
 */
function pokedex_rest_can_import_random_pokemon_from_api(): bool|WP_Error {
	if ( true === pokedex_current_user_can_import_pokemon() ) {
		return true;
	}

	return new WP_Error(
		'pokedex_forbidden_import_random',
		'You are not allowed to import random Pokemon.',
		array( 'status' => 403 )
	);
}

/**
 * Helper function to fetch and decode a JSON response from PokeAPI.
 *
 * @param string $url Request URL.
 * @return array|WP_Error
 */
function pokedex_get_pokeapi_json( string $url ): array|WP_Error {
	$response = wp_remote_get(
		esc_url_raw( $url ),
		array(
			'timeout' => 30,
		)
	);

	if ( true === is_wp_error( $response ) ) {
		return $response;
	}

	$status_code = (int) wp_remote_retrieve_response_code( $response );
	if ( 200 !== $status_code ) {
		return new WP_Error( 'pokedex_pokeapi_http_error', 'Unexpected PokeAPI status code.' );
	}

	$body = wp_remote_retrieve_body( $response );
	$data = json_decode( $body, true );

	if ( JSON_ERROR_NONE !== json_last_error() || false === is_array( $data ) ) {
		return new WP_Error( 'pokedex_pokeapi_invalid_json', 'Invalid JSON response from PokeAPI.' );
	}

	return $data;
}

/**
 * Extracts a numeric version ID from a PokeAPI version URL.
 *
 * @param string $url Version URL.
 * @return int
 */
function pokedex_extract_version_id_from_url( string $url ): int {
	$matches = array();
	if ( 1 === preg_match( '#/version/(\d+)/#', $url, $matches ) ) {
		return (int) $matches[1];
	}

	return 0;
}

/**
 * Resolves oldest version details from game indices payload.
 *
 * @param array $game_indices Game indices from PokeAPI.
 * @return array{version_id:int,version_name:string}
 */
function pokedex_get_oldest_version_details_from_game_indices( array $game_indices ): array {
	$mapped = array();

	foreach ( $game_indices as $item ) {
		if ( false === isset( $item['version']['url'] ) ) {
			continue;
		}

		$version_url = esc_url_raw( (string) $item['version']['url'] );
		$version_id  = pokedex_extract_version_id_from_url( $version_url );
		if ( 0 >= $version_id ) {
			continue;
		}

		$mapped[] = array(
			'version_id'  => $version_id,
			'version_url' => $version_url,
		);
	}

	if ( true === empty( $mapped ) ) {
		return array(
			'version_id'   => 0,
			'version_name' => '',
		);
	}

	usort(
		$mapped,
		static fn( $a, $b ) => $a['version_id'] <=> $b['version_id']
	);

	$oldest_version_id   = (int) $mapped[0]['version_id'];
	$oldest_version_url  = (string) $mapped[0]['version_url'];
	$oldest_version_name = '';

	if ( '' !== $oldest_version_url ) {
		$version_data = pokedex_get_pokeapi_json( $oldest_version_url );
		if (
			false === is_wp_error( $version_data ) &&
			true === isset( $version_data['name'] )
		) {
			$oldest_version_name = sanitize_text_field( (string) $version_data['name'] );
		}
	}

	return array(
		'version_id'   => $oldest_version_id,
		'version_name' => $oldest_version_name,
	);
}

/**
 * Returns oldest version details for a Pokemon post.
 *
 * @param WP_REST_Request $request REST request object.
 * @return WP_REST_Response|WP_Error
 */
function pokedex_rest_get_pokemon_oldest_version( WP_REST_Request $request ): WP_REST_Response|WP_Error {
	$post_id = absint( (int) $request->get_param( 'id' ) );
	if ( 1 > $post_id ) {
		return new WP_Error( 'pokedex_invalid_post_id', 'Invalid Pokemon post ID.', array( 'status' => 400 ) );
	}

	$post = get_post( $post_id );
	if ( false === ( $post instanceof WP_Post ) || POKEDEX_POST_TYPE !== $post->post_type ) {
		return new WP_Error( 'pokedex_pokemon_not_found', 'Pokemon post not found.', array( 'status' => 404 ) );
	}

	$oldest_pokedex_number = (int) get_post_meta( $post_id, POKEDEX_META_POKEDEX_OLDER, true );
	$pokemon_slug          = (string) get_post_field( 'post_name', $post_id );
	$oldest_version_id     = 0;
	$oldest_version_name   = '';

	if ( '' !== $pokemon_slug ) {
		$pokemon_data = pokedex_get_pokeapi_json( POKEDEX_API_POKEMON_ENDPOINT . rawurlencode( $pokemon_slug ) . '/' );
		if (
			false === is_wp_error( $pokemon_data ) &&
			true === isset( $pokemon_data['game_indices'] ) &&
			true === is_array( $pokemon_data['game_indices'] )
		) {
			$oldest_version      = pokedex_get_oldest_version_details_from_game_indices( $pokemon_data['game_indices'] );
			$oldest_version_id   = (int) $oldest_version['version_id'];
			$oldest_version_name = (string) $oldest_version['version_name'];
		}
	}

	return rest_ensure_response(
		array(
			'post_id'               => $post_id,
			'oldest_pokedex_number' => $oldest_pokedex_number,
			'oldest_version_id'     => $oldest_version_id,
			'oldest_version_name'   => $oldest_version_name,
		)
	);
}

/**
 * Returns one random Pokemon post card payload.
 *
 * @return WP_REST_Response|WP_Error
 */
function pokedex_rest_get_random_pokemon(): WP_REST_Response|WP_Error {
	$pokemon_posts = get_posts(
		array(
			'post_type'      => POKEDEX_POST_TYPE,
			'post_status'    => 'publish',
			'posts_per_page' => 1,
			'orderby'        => 'rand',
			'fields'         => 'ids',
			'no_found_rows'  => true,
		)
	);

	if ( true === empty( $pokemon_posts ) ) {
		return new WP_Error( 'pokedex_random_not_found', 'No Pokemon posts found.', array( 'status' => 404 ) );
	}

	$post_id = (int) $pokemon_posts[0];
	if ( 1 > $post_id ) {
		return new WP_Error( 'pokedex_random_invalid_id', 'Invalid random Pokemon post ID.', array( 'status' => 500 ) );
	}

	$post = get_post( $post_id );
	if ( false === ( $post instanceof WP_Post ) || POKEDEX_POST_TYPE !== $post->post_type ) {
		return new WP_Error( 'pokedex_random_invalid_post', 'Random Pokemon post is invalid.', array( 'status' => 500 ) );
	}

	$remote_image_url = (string) get_post_meta( $post_id, POKEDEX_META_REMOTE_IMAGE_URL, true );
	$primary_type_id  = (int) get_post_meta( $post_id, POKEDEX_META_PRIMARY_TYPE, true );
	$pokedex_recent   = (int) get_post_meta( $post_id, POKEDEX_META_POKEDEX_RECENT, true );

	$primary_type_name = '';
	if ( 0 < $primary_type_id ) {
		$primary_term = get_term( $primary_type_id, POKEDEX_TAXONOMY_TYPE );
		if ( $primary_term instanceof WP_Term ) {
			$primary_type_name = sanitize_text_field( (string) $primary_term->name );
		}
	}

	$card_image_url = '';
	if ( '' !== $remote_image_url ) {
		$card_image_url = esc_url_raw( $remote_image_url );
	} elseif ( true === has_post_thumbnail( $post_id ) ) {
		$card_image_url = esc_url_raw( (string) get_the_post_thumbnail_url( $post_id, 'medium_large' ) );
	}

	return rest_ensure_response(
		array(
			'post_id'           => $post_id,
			'title'             => sanitize_text_field( (string) get_the_title( $post_id ) ),
			'permalink'         => esc_url_raw( (string) get_permalink( $post_id ) ),
			'card_image_url'    => $card_image_url,
			'primary_type_name' => $primary_type_name,
			'pokedex_recent'    => $pokedex_recent,
		)
	);
}

/**
 * Creates one Pokemon in WordPress from a random Pokemon selected in PokeAPI.
 *
 * @param WP_REST_Request $request REST request object.
 * @return WP_REST_Response|WP_Error
 */
function pokedex_rest_create_pokemon_from_pokeapi_random( WP_REST_Request $request ): WP_REST_Response|WP_Error {
	// Defense in depth: validate again even with permission_callback.
	if ( false === pokedex_current_user_can_import_pokemon() ) {
		return new WP_Error(
			'pokedex_forbidden_import_random',
			'You are not allowed to import random Pokemon.',
			array( 'status' => 403 )
		);
	}

	$pokemon_name_raw = sanitize_text_field( (string) $request->get_param( 'pokemon_name' ) );
	$pokemon_url      = esc_url_raw( (string) $request->get_param( 'pokemon_url' ) );
	$pokemon_slug     = sanitize_title( $pokemon_name_raw );

	if ( '' === $pokemon_slug || '' === $pokemon_url ) {
		return new WP_Error(
			'pokedex_invalid_random_payload',
			'Pokemon random payload is invalid.',
			array( 'status' => 400 )
		);
	}

	$existing = get_page_by_path( $pokemon_slug, OBJECT, POKEDEX_POST_TYPE );
	if ( $existing instanceof WP_Post ) {
		return rest_ensure_response(
			array(
				'status'       => 'exists',
				'message'      => 'Pokemon already exists.',
				'pokemon_name' => (string) $existing->post_title,
				'pokemon_url'  => esc_url_raw( (string) get_permalink( (int) $existing->ID ) ),
			)
		);
	}

	$pokemon_detail_data = pokedex_get_pokeapi_json( $pokemon_url );
	if ( true === is_wp_error( $pokemon_detail_data ) ) {
		return $pokemon_detail_data;
	}

	$post_id = pokedex_upsert_pokemon_post_from_api_data( $pokemon_detail_data );
	if ( true === is_wp_error( $post_id ) ) {
		return $post_id;
	}

	return rest_ensure_response(
		array(
			'status'       => 'created',
			'message'      => 'Pokemon created successfully.',
			'pokemon_name' => (string) get_the_title( (int) $post_id ),
			'pokemon_url'  => esc_url_raw( (string) get_permalink( (int) $post_id ) ),
		)
	);
}

/**
 * Lists stored Pokemon using recent Pokedex number as public ID.
 *
 * @return WP_REST_Response
 */
function pokedex_rest_list_stored_pokemon_by_recent_pokedex(): WP_REST_Response {

	// TODO: Add pagination would be better, but for now testing is fine while.
	$pokemon_ids = get_posts(
		array(
			'post_type'      => POKEDEX_POST_TYPE,
			'post_status'    => 'publish',
			'posts_per_page' => 100,
			'fields'         => 'ids',
			'orderby'        => 'title',
			'order'          => 'ASC',
			'no_found_rows'  => true,
		)
	);

	$items = array();

	foreach ( $pokemon_ids as $pokemon_id ) {
		$post_id        = (int) $pokemon_id;
		$recent_pokedex = (int) get_post_meta( $post_id, POKEDEX_META_POKEDEX_RECENT, true );

		if ( 1 > $recent_pokedex ) {
			continue;
		}

		$items[] = array(
			'id'        => $recent_pokedex,
			'post_id'   => $post_id,
			'name'      => sanitize_text_field( (string) get_the_title( $post_id ) ),
			'permalink' => esc_url_raw( (string) get_permalink( $post_id ) ),
		);
	}

	usort(
		$items,
		static fn( $a, $b ) => (int) $a['id'] <=> (int) $b['id']
	);

	return rest_ensure_response( $items );
}

/**
 * Returns one stored Pokemon by recent Pokedex number.
 *
 * @param WP_REST_Request $request REST request object.
 * @return WP_REST_Response|WP_Error
 */
function pokedex_rest_get_stored_pokemon_by_recent_pokedex( WP_REST_Request $request ): WP_REST_Response|WP_Error {
	$recent_pokedex = absint( (int) $request->get_param( 'id' ) );
	if ( 1 > $recent_pokedex ) {
		return new WP_Error( 'pokedex_invalid_recent_pokedex_id', 'Invalid Pokemon ID.', array( 'status' => 400 ) );
	}

	$pokemon_posts = get_posts(
		array(
			'post_type'      => POKEDEX_POST_TYPE,
			'post_status'    => 'publish',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'meta_query'     => array(
				array(
					'key'   => POKEDEX_META_POKEDEX_RECENT,
					'value' => $recent_pokedex,
				),
			),
		)
	);

	if ( true === empty( $pokemon_posts ) ) {
		return new WP_Error( 'pokedex_stored_pokemon_not_found', 'Pokemon not found.', array( 'status' => 404 ) );
	}

	$post_id = (int) $pokemon_posts[0];

	$primary_type_name = '';
	$primary_type_id   = (int) get_post_meta( $post_id, POKEDEX_META_PRIMARY_TYPE, true );
	if ( 0 < $primary_type_id ) {
		$primary_term = get_term( $primary_type_id, POKEDEX_TAXONOMY_TYPE );
		if ( $primary_term instanceof WP_Term ) {
			$primary_type_name = sanitize_text_field( (string) $primary_term->name );
		}
	}

	$secondary_type_name = '';
	$secondary_type_id   = (int) get_post_meta( $post_id, POKEDEX_META_SECONDARY_TYPE, true );
	if ( 0 < $secondary_type_id ) {
		$secondary_term = get_term( $secondary_type_id, POKEDEX_TAXONOMY_TYPE );
		if ( $secondary_term instanceof WP_Term ) {
			$secondary_type_name = sanitize_text_field( (string) $secondary_term->name );
		}
	}

	return rest_ensure_response(
		array(
			'id'                    => $recent_pokedex,
			'post_id'               => $post_id,
			'name'                  => sanitize_text_field( (string) get_the_title( $post_id ) ),
			'permalink'             => esc_url_raw( (string) get_permalink( $post_id ) ),
			'description'           => wp_strip_all_tags( (string) get_post_field( 'post_content', $post_id ) ),
			'weight'                => (string) get_post_meta( $post_id, POKEDEX_META_WEIGHT, true ),
			'oldest_pokedex_number' => (int) get_post_meta( $post_id, POKEDEX_META_POKEDEX_OLDER, true ),
			'recent_pokedex_number' => (int) get_post_meta( $post_id, POKEDEX_META_POKEDEX_RECENT, true ),
			'primary_type'          => $primary_type_name,
			'secondary_type'        => $secondary_type_name,
			'image_url'             => esc_url_raw( (string) get_post_meta( $post_id, POKEDEX_META_REMOTE_IMAGE_URL, true ) ),
		)
	);
}

/**
 * Resolves older/recent pokedex numbers from game indices.
 *
 * @param array $game_indices Game indices from PokeAPI.
 * @return array{older:int,recent:int}
 */
function pokedex_get_pokedex_numbers_from_game_indices( array $game_indices ): array {
	$mapped = array();

	foreach ( $game_indices as $item ) {
		if ( false === isset( $item['game_index'], $item['version']['url'] ) ) {
			continue;
		}

		$version_id = pokedex_extract_version_id_from_url( (string) $item['version']['url'] );
		if ( 0 >= $version_id ) {
			continue;
		}

		$mapped[] = array(
			'version_id' => $version_id,
			'game_index' => (int) $item['game_index'],
		);
	}

	if ( true === empty( $mapped ) ) {
		return array(
			'older'  => 0,
			'recent' => 0,
		);
	}

	usort(
		$mapped,
		static fn( $a, $b ) => $a['version_id'] <=> $b['version_id']
	);

	return array(
		'older'  => (int) $mapped[0]['game_index'],
		'recent' => (int) $mapped[ count( $mapped ) - 1 ]['game_index'],
	);
}


/**
 * Resolves pokemon description from species endpoint.
 *
 * @param string $species_url Pokemon species endpoint URL.
 * @return string
 */
function pokedex_resolve_pokemon_description( string $species_url ): string {
	if ( '' === $species_url ) {
		return '';
	}

	$species_data = pokedex_get_pokeapi_json( $species_url );
	if ( true === is_wp_error( $species_data ) ) {
		return '';
	}

	$entries = array();
	if ( false === isset( $species_data['flavor_text_entries'] ) || false === is_array( $species_data['flavor_text_entries'] ) ) {
		return '';
	}

	foreach ( $species_data['flavor_text_entries'] as $entry ) {
		if ( false === isset( $entry['language']['name'], $entry['flavor_text'] ) ) {
			continue;
		}

		if ( 'en' !== $entry['language']['name'] ) {
			continue;
		}

		$version_id = 0;
		if ( true === isset( $entry['version']['url'] ) ) {
			$version_id = pokedex_extract_version_id_from_url( (string) $entry['version']['url'] );
		}

		$entries[] = array(
			'version_id' => $version_id,
			'text'       => (string) $entry['flavor_text'],
		);
	}

	if ( true === empty( $entries ) ) {
		return '';
	}

	usort(
		$entries,
		static fn( $a, $b ) => $a['version_id'] <=> $b['version_id']
	);

	$selected = (string) $entries[ count( $entries ) - 1 ]['text'];
	$cleaned  = preg_replace( '/[\r\n\f]+/', ' ', $selected );
	$cleaned  = preg_replace( '/\s+/', ' ', (string) $cleaned );

	return trim( (string) $cleaned );
}

/**
 * Ensures a taxonomy term exists and returns its ID.
 *
 * @param string $taxonomy Taxonomy slug.
 * @param string $name Term name from API.
 * @return int
 */
function pokedex_ensure_term( string $taxonomy, string $name ): int {
	$slug     = sanitize_title( $name );
	$existing = get_term_by( 'slug', $slug, $taxonomy );

	if ( $existing instanceof WP_Term ) {
		return (int) $existing->term_id;
	}

	$result = wp_insert_term(
		ucwords( str_replace( '-', ' ', $name ) ),
		$taxonomy,
		array(
			'slug' => $slug,
		)
	);

	if ( true === is_wp_error( $result ) ) {
		return 0;
	}

	return (int) $result['term_id'];
}

/**
 * Resolves attack extra data from ability endpoint.
 *
 * @param string $ability_url Ability URL from PokeAPI.
 * @return array{version_name:string,description:string}
 */
function pokedex_resolve_attack_term_meta( string $ability_url ): array {
	$defaults = array(
		'version_name' => '',
		'description'  => '',
	);

	if ( '' === $ability_url ) {
		return $defaults;
	}

	$ability_data = pokedex_get_pokeapi_json( $ability_url );
	if ( true === is_wp_error( $ability_data ) ) {
		return $defaults;
	}

	$version_name = '';
	if ( true === isset( $ability_data['flavor_text_entries'] ) && true === is_array( $ability_data['flavor_text_entries'] ) ) {
		foreach ( $ability_data['flavor_text_entries'] as $entry ) {
			if (
				false === isset(
					$entry['language']['name'],
					$entry['version_group']['name']
				)
			) {
				continue;
			}

			if ( 'en' !== (string) $entry['language']['name'] ) {
				continue;
			}

			$version_name = sanitize_text_field( (string) $entry['version_group']['name'] );
		}
	}

	$description = '';
	if ( true === isset( $ability_data['effect_entries'] ) && true === is_array( $ability_data['effect_entries'] ) ) {
		foreach ( $ability_data['effect_entries'] as $entry ) {
			if ( false === isset( $entry['language']['name'], $entry['short_effect'] ) ) {
				continue;
			}

			if ( 'en' !== (string) $entry['language']['name'] ) {
				continue;
			}

			$description = sanitize_text_field( (string) $entry['short_effect'] );
			break;
		}
	}

	return array(
		'version_name' => $version_name,
		'description'  => $description,
	);
}

/**
 * Stores the remote Pokemon image URL in post meta.
 *
 * @param int    $post_id Pokemon post ID.
 * @param string $url Remote image URL from API.
 * @return void
 */
function pokedex_store_pokemon_image_url( int $post_id, string $url ): void {
	if ( '' === $url ) {
		delete_post_meta( $post_id, POKEDEX_META_REMOTE_IMAGE_URL );
		return;
	}

	update_post_meta( $post_id, POKEDEX_META_REMOTE_IMAGE_URL, esc_url_raw( $url ) );
}

/**
 * Upserts one pokemon post from detail payload.
 *
 * @param array $pokemon_data PokeAPI pokemon detail data.
 * @return int|WP_Error
 */
function pokedex_upsert_pokemon_post_from_api_data( array $pokemon_data ): int|WP_Error {
	if ( false === isset( $pokemon_data['name'] ) ) {
		return new WP_Error( 'pokedex_missing_name', 'Pokemon payload does not contain name.' );
	}

	$pokemon_name = sanitize_title( (string) $pokemon_data['name'] );
	$post_title   = ucwords( str_replace( '-', ' ', $pokemon_name ) );
	$existing     = get_page_by_path( $pokemon_name, OBJECT, POKEDEX_POST_TYPE );
	$existing_id  = ( null === $existing ) ? 0 : (int) $existing->ID;
	$description  = '';

	if ( true === isset( $pokemon_data['species']['url'] ) ) {
		$description = pokedex_resolve_pokemon_description( (string) $pokemon_data['species']['url'] );
	}

	$postarr = array(
		'post_type'    => POKEDEX_POST_TYPE,
		'post_title'   => $post_title,
		'post_name'    => $pokemon_name,
		'post_content' => wp_kses_post( $description ),
		'post_status'  => 'publish',
	);

	if ( 0 < $existing_id ) {
		$postarr['ID'] = $existing_id;
		$post_id       = wp_update_post( $postarr, true );
	} else {
		$post_id = wp_insert_post( $postarr, true );
	}

	if ( true === is_wp_error( $post_id ) ) {
		return $post_id;
	}

	if ( true === isset( $pokemon_data['weight'] ) ) {
		update_post_meta( $post_id, POKEDEX_META_WEIGHT, (string) (int) $pokemon_data['weight'] );
	}

	if ( true === isset( $pokemon_data['game_indices'] ) && true === is_array( $pokemon_data['game_indices'] ) ) {
		$pokedex_numbers = pokedex_get_pokedex_numbers_from_game_indices( $pokemon_data['game_indices'] );
		update_post_meta( $post_id, POKEDEX_META_POKEDEX_OLDER, (int) $pokedex_numbers['older'] );
		update_post_meta( $post_id, POKEDEX_META_POKEDEX_RECENT, (int) $pokedex_numbers['recent'] );
	}

	$attack_terms = array();
	if ( true === isset( $pokemon_data['abilities'] ) && true === is_array( $pokemon_data['abilities'] ) ) {
		foreach ( $pokemon_data['abilities'] as $ability_item ) {
			if ( false === isset( $ability_item['ability']['name'] ) ) {
				continue;
			}

			$term_id = pokedex_ensure_term( POKEDEX_TAXONOMY_ATTACK, (string) $ability_item['ability']['name'] );
			if ( 0 < $term_id ) {
				$attack_terms[] = $term_id;

				$ability_url = '';
				if ( true === isset( $ability_item['ability']['url'] ) ) {
					$ability_url = esc_url_raw( (string) $ability_item['ability']['url'] );
				}

				$attack_meta = pokedex_resolve_attack_term_meta( $ability_url );
				if ( '' !== $attack_meta['version_name'] ) {
					update_term_meta( $term_id, POKEDEX_ATTACK_META_VERSION, $attack_meta['version_name'] );
				}

				if ( '' !== $attack_meta['description'] ) {
					wp_update_term(
						$term_id,
						POKEDEX_TAXONOMY_ATTACK,
						array(
							'description' => sanitize_textarea_field( $attack_meta['description'] ),
						)
					);
				}
			}
		}
	}

	if ( false === empty( $attack_terms ) ) {
		wp_set_object_terms( $post_id, array_values( array_unique( $attack_terms ) ), POKEDEX_TAXONOMY_ATTACK, false );
	}

	$type_terms = array();
	if ( true === isset( $pokemon_data['types'] ) && true === is_array( $pokemon_data['types'] ) ) {
		usort(
			$pokemon_data['types'],
			static fn( $a, $b ) => (int) $a['slot'] <=> (int) $b['slot']
		);

		foreach ( $pokemon_data['types'] as $type_item ) {
			if ( false === isset( $type_item['type']['name'] ) ) {
				continue;
			}

			$term_id = pokedex_ensure_term( POKEDEX_TAXONOMY_TYPE, (string) $type_item['type']['name'] );
			if ( 0 < $term_id ) {
				$type_terms[] = $term_id;
			}
		}
	}

	if ( false === empty( $type_terms ) ) {
		$type_terms = array_values( array_unique( $type_terms ) );
		wp_set_object_terms( $post_id, $type_terms, POKEDEX_TAXONOMY_TYPE, false );

		// Keep deterministic order from API for primary/secondary type.
		update_post_meta( $post_id, POKEDEX_META_PRIMARY_TYPE, (int) $type_terms[0] );
		if ( true === isset( $type_terms[1] ) ) {
			update_post_meta( $post_id, POKEDEX_META_SECONDARY_TYPE, (int) $type_terms[1] );
		} else {
			delete_post_meta( $post_id, POKEDEX_META_SECONDARY_TYPE );
		}
	}

	$sprite_url = '';
	if ( true === isset( $pokemon_data['sprites']['other']['dream_world']['front_default'] ) ) {
		$sprite_url = (string) $pokemon_data['sprites']['other']['dream_world']['front_default'];
	}

	if ( '' !== $sprite_url ) {
		pokedex_store_pokemon_image_url( (int) $post_id, $sprite_url );
	} else {
		delete_post_meta( (int) $post_id, POKEDEX_META_REMOTE_IMAGE_URL );
	}

	return (int) $post_id;
}

/**
 * Imports pokemon list and detail data from PokeAPI.
 *
 * @param int  $limit Number of pokemon to process.
 * @param int  $offset Number of pokemon to skip from start.
 * @param bool $log_progress Whether to print progress logs.
 * @return array{processed:int,created:int,updated:int,errors:array}
 */
function pokedex_import_pokemon_from_api( int $limit = 20, int $offset = 0, bool $log_progress = false ): array {
	$limit = (int) $limit;
	if ( 1 > $limit ) {
		$limit = 20;
	}
	$offset = (int) $offset;
	if ( 0 > $offset ) {
		$offset = 0;
	}

	$list_url = add_query_arg(
		array(
			'limit'  => $limit,
			'offset' => $offset,
		),
		POKEDEX_API_POKEMON_ENDPOINT
	);

	$list_data = pokedex_get_pokeapi_json( $list_url );
	if ( true === is_wp_error( $list_data ) ) {
		return array(
			'processed' => 0,
			'created'   => 0,
			'updated'   => 0,
			'errors'    => array( $list_data->get_error_message() ),
		);
	}

	$results = array();
	if ( true === isset( $list_data['results'] ) && true === is_array( $list_data['results'] ) ) {
		$results = $list_data['results'];
	}

	$summary = array(
		'processed' => 0,
		'created'   => 0,
		'updated'   => 0,
		'errors'    => array(),
	);

	foreach ( $results as $item ) {
		if ( false === isset( $item['url'] ) ) {
			continue;
		}

		$detail_data = pokedex_get_pokeapi_json( (string) $item['url'] );
		if ( true === is_wp_error( $detail_data ) ) {
			$summary['errors'][] = $detail_data->get_error_message();
			continue;
		}

		$slug     = '';
		$existing = 0;
		if ( true === isset( $detail_data['name'] ) ) {
			$slug = sanitize_title( (string) $detail_data['name'] );
			$post = get_page_by_path( $slug, OBJECT, POKEDEX_POST_TYPE );
			if ( null !== $post ) {
				$existing = (int) $post->ID;
			}
		}

		$post_id = pokedex_upsert_pokemon_post_from_api_data( $detail_data );
		if ( true === is_wp_error( $post_id ) ) {
			$summary['errors'][] = $post_id->get_error_message();
			continue;
		}

		++$summary['processed'];
		if ( 0 < $existing ) {
			++$summary['updated'];
		} else {
			++$summary['created'];
			if (
				true === $log_progress &&
				true === ( defined( 'WP_CLI' ) && WP_CLI ) &&
				true === isset( $detail_data['name'] )
			) {
				pokedex_wp_cli_call( 'log', sprintf( 'Created Pokemon: %s', (string) $detail_data['name'] ) );
			}
		}
	}

	return $summary;
}

/**
 * Deletes all Pokemon posts.
 *
 * @return array{deleted_posts:int,errors:array}
 */
function pokedex_delete_all_pokemon_content(): array {
	$pokemon_ids = get_posts(
		array(
			'post_type'      => POKEDEX_POST_TYPE,
			'post_status'    => 'any',
			'fields'         => 'ids',
			'posts_per_page' => -1,
		)
	);

	$summary = array(
		'deleted_posts' => 0,
		'errors'        => array(),
	);

	if ( true === empty( $pokemon_ids ) ) {
		return $summary;
	}

	foreach ( $pokemon_ids as $pokemon_id ) {
		$deleted = wp_delete_post( (int) $pokemon_id, true );
		if ( false === $deleted ) {
			$summary['errors'][] = sprintf( 'Could not delete pokemon post ID %d.', (int) $pokemon_id );
			continue;
		}

		++$summary['deleted_posts'];
	}
	return $summary;
}
