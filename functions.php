<?php
/**
 * Pokedex functions and definitions
 *
 * @package pokedex
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

// Theme includes directory.
$pokedex_inc_dir = 'inc';

// Array of files to include.
$pokedex_includes = array(
	'/theme-settings.php',                  // Initialize theme default settings.
	'/setup.php',                           // Theme setup and custom theme supports.
	'/widgets.php',                         // Register widget area.
	'/enqueue.php',                         // Enqueue scripts and styles.
	'/template-tags.php',                   // Custom template tags for this theme.
	'/pagination.php',                      // Custom pagination for this theme.
	'/hooks.php',                           // Custom hooks.
	'/extras.php',                          // Custom functions that act independently of the theme templates.
	'/post-types.php',                      // Register custom post types.
	'/taxonomies.php',                      // Register custom taxonomies.
	'/fields.php',                          // Register custom fields.
	'/api-rest.php',                        // Pokemon API integration.
	'/archive.php',                         // Archive customizations.
	'/wp-cli.php',                          // Register WP-CLI commands.
	'/customizer.php',                      // Customizer additions.
	'/custom-comments.php',                 // Custom Comments file.
	'/class-wp-bootstrap-navwalker.php',    // Load custom WordPress nav walker. Trying to get deeper navigation? Check out: https://github.com/understrap/understrap/issues/567.
	'/editor.php',                          // Load Editor functions.
	'/block-editor.php',                    // Load Block Editor functions.
	'/deprecated.php',                      // Load deprecated functions.
);

// Load WooCommerce functions if WooCommerce is activated.
if ( class_exists( 'WooCommerce' ) ) {
	$pokedex_includes[] = '/woocommerce.php';
}

// Load Jetpack compatibility file if Jetpack is activiated.
if ( class_exists( 'Jetpack' ) ) {
	$pokedex_includes[] = '/jetpack.php';
}

// Include files.
foreach ( $pokedex_includes as $file ) {
	require_once get_theme_file_path( $pokedex_inc_dir . $file );
}
