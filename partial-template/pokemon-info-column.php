<?php
/**
 * Pokemon single info column partial.
 *
 * @package Understrap
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

$post_title          = (string) ( $args['post_title'] ?? '' );
$description         = (string) ( $args['description'] ?? '' );
$primary_type_name   = (string) ( $args['primary_type_name'] ?? '' );
$secondary_type_name = (string) ( $args['secondary_type_name'] ?? '' );
$pokedex_recent      = (int) ( $args['pokedex_recent'] ?? 0 );
?>

<div class="col-12 col-lg-7">
	<header class="mb-3">
		<h1 class="h2 fw-bold mb-0 d-flex align-items-center gap-2">
			<i class="fa-solid fa-dragon text-primary" aria-hidden="true"></i>
			<?php echo esc_html( $post_title ); ?>
		</h1>
	</header>

	<section class="mb-4">
		<h2 class="h6 text-uppercase text-body-secondary fw-semibold mb-2 d-flex align-items-center gap-2">
			<i class="fa-solid fa-align-left" aria-hidden="true"></i>
			<?php esc_html_e( 'Description', 'pokedex' ); ?>
		</h2>
		<div class="mb-0 text-body"><?php echo wp_kses_post( wpautop( $description ) ); ?></div>
	</section>

	<section class="mb-4">
		<h2 class="h6 text-uppercase text-body-secondary fw-semibold mb-2 d-flex align-items-center gap-2">
			<i class="fa-solid fa-layer-group" aria-hidden="true"></i>
			<?php esc_html_e( 'Types', 'pokedex' ); ?>
		</h2>
		<div class="d-flex flex-wrap gap-2">
			<?php if ( '' !== $primary_type_name ) : ?>
				<span class="badge text-bg-primary px-3 py-2 rounded-pill">
					<?php echo esc_html( sprintf( 'Primary: %s', $primary_type_name ) ); ?>
				</span>
			<?php endif; ?>
			<?php if ( '' !== $secondary_type_name ) : ?>
				<span class="badge text-bg-info px-3 py-2 rounded-pill">
					<?php echo esc_html( sprintf( 'Secondary: %s', $secondary_type_name ) ); ?>
				</span>
			<?php endif; ?>
			<?php if ( '' === $primary_type_name && '' === $secondary_type_name ) : ?>
				<span class="text-body-secondary"><?php esc_html_e( 'No types available.', 'pokedex' ); ?></span>
			<?php endif; ?>
		</div>
	</section>

	<section class="d-flex flex-column flex-sm-row align-items-start align-items-sm-center gap-3">
		<div class="badge text-bg-dark fs-6 fw-medium px-3 py-2 rounded-pill d-inline-flex align-items-center gap-2">
			<i class="fa-solid fa-hashtag" aria-hidden="true"></i>
			<?php
			echo esc_html(
				sprintf(
					/* translators: %d: Pokedex number from most recent version. */
					__( 'Most recent Pokedex: %d', 'pokedex' ),
					$pokedex_recent
				)
			);
			?>
		</div>
		<button type="button" class="btn btn-outline-primary btn-sm d-inline-flex align-items-center gap-2">
			<i class="fa-solid fa-clock-rotate-left" aria-hidden="true"></i>
			<?php esc_html_e( 'Get oldest version', 'pokedex' ); ?>
		</button>
	</section>
</div>
