<?php
/**
 * Register custom taxonomies.
 *
 * @package Understrap
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

const POKEDEX_TAXONOMY_TYPE   = 'pokemon-type';
const POKEDEX_TAXONOMY_ATTACK = 'pokemon-attack';

add_action( 'init', 'pokedex_register_taxonomies' );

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
			'show_in_rest'      => true,
			'hierarchical'      => true,
			'meta_box_cb'       => false,
			'rewrite'           => array(
				'slug'       => 'pokemon-type',
				'with_front' => false,
			),
		);

		register_taxonomy( POKEDEX_TAXONOMY_TYPE, array( POKEDEX_POST_TYPE ), $type_args );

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

		register_taxonomy( POKEDEX_TAXONOMY_ATTACK, array( POKEDEX_POST_TYPE ), $attacks_args );
	}
}
