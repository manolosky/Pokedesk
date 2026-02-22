<?php
/**
 * Archive customizations.
 *
 * @package Understrap
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

add_action( 'pre_get_posts', 'pokedex_set_pokemon_archive_posts_per_page' );

if ( false === function_exists( 'pokedex_set_pokemon_archive_posts_per_page' ) ) {
	/**
	 * Set posts per page for Pokemon archive only.
	 *
	 * @param WP_Query $query Main query instance.
	 */
	function pokedex_set_pokemon_archive_posts_per_page( WP_Query $query ) {
		if ( true === is_admin() || false === $query->is_main_query() ) {
			return;
		}

		if ( false === $query->is_post_type_archive( POKEDEX_POST_TYPE ) ) {
			return;
		}

		$query->set( 'posts_per_page', 6 );

		$type_filter = '';
		if ( true === isset( $_GET['pokemon_type'] ) ) {
			$type_filter = sanitize_title( wp_unslash( (string) $_GET['pokemon_type'] ) );
		}

		if ( '' === $type_filter ) {
			return;
		}

		$query->set(
			'tax_query',
			array(
				array(
					'taxonomy' => POKEDEX_TAXONOMY_TYPE,
					'field'    => 'slug',
					'terms'    => array( $type_filter ),
					'operator' => 'IN',
				),
			)
		);
	}
}
