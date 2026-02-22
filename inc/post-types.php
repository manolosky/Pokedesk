<?php
/**
 * Register custom post types.
 *
 * @package Understrap
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

const POKEDEX_POST_TYPE = 'pokemon';

add_action( 'init', 'pokedex_register_pokemon_post_type' );

if ( false === function_exists( 'pokedex_register_pokemon_post_type' ) ) {
	/**
	 * Registers the Pokemon custom post type.
	 */
	function pokedex_register_pokemon_post_type() {
		$labels = array(
			'name'                  => _x( 'Pokemon', 'Post type general name', 'pokedex' ),
			'singular_name'         => _x( 'Pokemon', 'Post type singular name', 'pokedex' ),
			'menu_name'             => _x( 'Pokemon', 'Admin Menu text', 'pokedex' ),
			'name_admin_bar'        => _x( 'Pokemon', 'Add New on Toolbar', 'pokedex' ),
			'add_new'               => __( 'Add New', 'pokedex' ),
			'add_new_item'          => __( 'Add New Pokemon', 'pokedex' ),
			'new_item'              => __( 'New Pokemon', 'pokedex' ),
			'edit_item'             => __( 'Edit Pokemon', 'pokedex' ),
			'view_item'             => __( 'View Pokemon', 'pokedex' ),
			'all_items'             => __( 'All Pokemon', 'pokedex' ),
			'search_items'          => __( 'Search Pokemon', 'pokedex' ),
			'parent_item_colon'     => __( 'Parent Pokemon:', 'pokedex' ),
			'not_found'             => __( 'No Pokemon found.', 'pokedex' ),
			'not_found_in_trash'    => __( 'No Pokemon found in Trash.', 'pokedex' ),
			'featured_image'        => _x( 'Pokemon cover image', 'Overrides the "Featured Image" phrase', 'pokedex' ),
			'set_featured_image'    => _x( 'Set cover image', 'Overrides the "Set featured image" phrase', 'pokedex' ),
			'remove_featured_image' => _x( 'Remove cover image', 'Overrides the "Remove featured image" phrase', 'pokedex' ),
			'use_featured_image'    => _x( 'Use as cover image', 'Overrides the "Use as featured image" phrase', 'pokedex' ),
			'archives'              => _x( 'Pokemon archives', 'The post type archive label', 'pokedex' ),
			'insert_into_item'      => _x( 'Insert into Pokemon', 'Overrides the "Insert into post" phrase', 'pokedex' ),
			'uploaded_to_this_item' => _x( 'Uploaded to this Pokemon', 'Overrides the "Uploaded to this post" phrase', 'pokedex' ),
			'filter_items_list'     => _x( 'Filter Pokemon list', 'Screen reader text for the filter links heading', 'pokedex' ),
			'items_list_navigation' => _x( 'Pokemon list navigation', 'Screen reader text for the pagination heading', 'pokedex' ),
			'items_list'            => _x( 'Pokemon list', 'Screen reader text for the items list heading', 'pokedex' ),
		);

		$args = array(
			'labels'             => $labels,
			'public'             => true,
			'publicly_queryable' => true,
			'show_ui'            => true,
			'show_in_menu'       => true,
			'show_in_nav_menus'  => true,
			'show_in_admin_bar'  => true,
			'show_in_rest'       => true,
			'query_var'          => true,
			'rewrite'            => array(
				'slug' => 'pokemon',
			),
			'capability_type'    => 'post',
			'has_archive'        => true,
			'hierarchical'       => false,
			'menu_position'      => 20,
			'menu_icon'          => 'dashicons-pets',
			'taxonomies'         => array(
				'pokemon-type',
				'pokemon-attack',
			),
			'supports'           => array(
				'title',
				'editor',
				'thumbnail',
				'excerpt',
			),
		);

		register_post_type( POKEDEX_POST_TYPE, $args );
	}
}
