<?php
/**
 * WP-CLI commands for Pokedex operations.
 *
 * @package Understrap
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

const POKEDEX_CLI_IMPORT_COMMAND  = 'pokedex import-pokemon';
const POKEDEX_CLI_CLEANUP_COMMAND = 'pokedex cleanup-pokemon';

/**
 * Calls a WP-CLI static method when available.
 *
 * @param string $method Method name.
 * @param mixed  ...$arguments Method arguments.
 * @return void
 */
function pokedex_wp_cli_call( string $method, ...$arguments ): void {
	if ( false === class_exists( 'WP_CLI' ) ) {
		return;
	}

	call_user_func_array(
		array( 'WP_CLI', $method ),
		$arguments
	);
}

if ( true === ( defined( 'WP_CLI' ) && WP_CLI ) ) {
	pokedex_wp_cli_call(
		'add_command',
		POKEDEX_CLI_IMPORT_COMMAND,
		static function ( array $args, array $assoc_args ): void {
			unset( $args );

			$limit  = 20;
			$offset = 0;
			if ( true === isset( $assoc_args['limit'] ) ) {
				$limit = (int) $assoc_args['limit'];
			}
			if ( true === isset( $assoc_args['offset'] ) ) {
				$offset = (int) $assoc_args['offset'];
			}

			$summary = pokedex_import_pokemon_from_api( $limit, $offset, true );

			if ( false === empty( $summary['errors'] ) ) {
				foreach ( $summary['errors'] as $error_message ) {
					pokedex_wp_cli_call( 'warning', $error_message );
				}
			}

			pokedex_wp_cli_call(
				'success',
				sprintf(
					'Processed: %1$d | Created: %2$d | Updated: %3$d | Errors: %4$d',
					(int) $summary['processed'],
					(int) $summary['created'],
					(int) $summary['updated'],
					count( $summary['errors'] )
				)
			);
		}
	);

	pokedex_wp_cli_call(
		'add_command',
		POKEDEX_CLI_CLEANUP_COMMAND,
		static function ( array $args, array $assoc_args ): void {
			unset( $args, $assoc_args );

			$summary = pokedex_delete_all_pokemon_content();

			if ( false === empty( $summary['errors'] ) ) {
				foreach ( $summary['errors'] as $error_message ) {
					pokedex_wp_cli_call( 'warning', $error_message );
				}
			}

			pokedex_wp_cli_call(
				'success',
				sprintf(
					'Deleted posts: %1$d | Deleted attachments: %2$d | Errors: %3$d',
					(int) $summary['deleted_posts'],
					(int) $summary['deleted_attachments'],
					count( $summary['errors'] )
				)
			);
		}
	);
}
