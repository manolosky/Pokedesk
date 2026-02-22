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
$pokemon_post_id     = (int) ( $args['post_id'] ?? 0 );
?>

<div class="col-12 col-lg-7">
	<header class="mb-3">
		<h1 class="h2 fw-bold mb-0 d-flex align-items-center gap-2">
			<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 512" width="20" height="20" aria-hidden="true" focusable="false">
				<path d="M352 124.5l-51.9-13c-6.5-1.6-11.3-7.1-12-13.8s2.8-13.1 8.7-16.1l40.8-20.4-43.3-32.5c-5.5-4.1-7.8-11.3-5.6-17.9S297.1 0 304 0L464 0c30.2 0 58.7 14.2 76.8 38.4l57.6 76.8c6.2 8.3 9.6 18.4 9.6 28.8 0 26.5-21.5 48-48 48l-21.5 0c-17 0-33.3-6.7-45.3-18.7l-13.3-13.3-32 0 0 21.5c0 24.8 12.8 47.9 33.8 61.1l106.6 66.6c32.1 20.1 51.6 55.2 51.6 93.1 0 60.6-49.1 109.8-109.8 109.8L32.3 512c-3.3 0-6.6-.4-9.6-1.4-9.2-2.8-16.7-9.6-20.4-18.6-1.3-3.3-2.2-6.9-2.3-10.7-.2-3.7 .3-7.3 1.3-10.7 2.8-9.2 9.6-16.7 18.6-20.4 3-1.2 6.2-2 9.5-2.2L433.3 412c8.3-.7 14.7-7.7 14.7-16.1 0-4.3-1.7-8.4-4.7-11.4l-44.4-44.4c-30-30-46.9-70.7-46.9-113.1l0-102.5zM512 72.3c0-.1 0-.2 0-.3s0-.2 0-.3l0 .6zm-1.3 7.4L464.3 68.1c-.2 1.3-.3 2.6-.3 3.9 0 13.3 10.7 24 24 24 10.6 0 19.5-6.8 22.7-16.3zM130.9 116.5c16.3-14.5 40.4-16.2 58.5-4.1l130.6 87 0 27.5c0 32.8 8.4 64.8 24 93l-232 0c-6.7 0-12.7-4.2-15-10.4s-.5-13.3 4.6-17.7L171 232.3 18.4 255.8c-7 1.1-13.9-2.6-16.9-9S.1 232.8 5.4 228L130.9 116.5z"/>
			</svg>
			<?php echo esc_html( $post_title ); ?>
		</h1>
	</header>

	<section class="mb-4">
		<h2 class="h6 text-uppercase text-body-secondary fw-semibold mb-2 d-flex align-items-center gap-2">
			<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" width="16" height="16" aria-hidden="true" focusable="false">
				<path d="M288 64c0 17.7-14.3 32-32 32L32 96C14.3 96 0 81.7 0 64S14.3 32 32 32l224 0c17.7 0 32 14.3 32 32zm0 256c0 17.7-14.3 32-32 32L32 352c-17.7 0-32-14.3-32-32s14.3-32 32-32l224 0c17.7 0 32 14.3 32 32zM0 192c0-17.7 14.3-32 32-32l384 0c17.7 0 32 14.3 32 32s-14.3 32-32 32L32 224c-17.7 0-32-14.3-32-32zM448 448c0 17.7-14.3 32-32 32L32 480c-17.7 0-32-14.3-32-32s14.3-32 32-32l384 0c17.7 0 32 14.3 32 32z"/>
			</svg>
			<?php esc_html_e( 'Description', 'pokedex' ); ?>
		</h2>
		<div class="mb-0 text-body"><?php echo wp_kses_post( wpautop( $description ) ); ?></div>
	</section>

	<section class="mb-4">
		<h2 class="h6 text-uppercase text-body-secondary fw-semibold mb-2 d-flex align-items-center gap-2">
			<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" width="16" height="16" aria-hidden="true" focusable="false">
				<path d="M232.5 5.2c14.9-6.9 32.1-6.9 47 0l218.6 101c8.5 3.9 13.9 12.4 13.9 21.8s-5.4 17.9-13.9 21.8l-218.6 101c-14.9 6.9-32.1 6.9-47 0L13.9 149.8C5.4 145.8 0 137.3 0 128s5.4-17.9 13.9-21.8L232.5 5.2zM48.1 218.4l164.3 75.9c27.7 12.8 59.6 12.8 87.3 0l164.3-75.9 34.1 15.8c8.5 3.9 13.9 12.4 13.9 21.8s-5.4 17.9-13.9 21.8l-218.6 101c-14.9 6.9-32.1 6.9-47 0L13.9 277.8C5.4 273.8 0 265.3 0 256s5.4-17.9 13.9-21.8l34.1-15.8zM13.9 362.2l34.1-15.8 164.3 75.9c27.7 12.8 59.6 12.8 87.3 0l164.3-75.9 34.1 15.8c8.5 3.9 13.9 12.4 13.9 21.8s-5.4 17.9-13.9 21.8l-218.6 101c-14.9 6.9-32.1 6.9-47 0L13.9 405.8C5.4 401.8 0 393.3 0 384s5.4-17.9 13.9-21.8z"/>
			</svg>
			<?php esc_html_e( 'Types', 'pokedex' ); ?>
		</h2>
		<div class="d-flex flex-wrap gap-2">
			<?php if ( '' !== $primary_type_name ) : ?>
				<span class="badge text-bg-primary px-3 py-2 rounded-2">
					<?php echo esc_html( sprintf( 'Primary: %s', $primary_type_name ) ); ?>
				</span>
			<?php endif; ?>
			<?php if ( '' !== $secondary_type_name ) : ?>
				<span class="badge text-bg-info px-3 py-2 rounded-2">
					<?php echo esc_html( sprintf( 'Secondary: %s', $secondary_type_name ) ); ?>
				</span>
			<?php endif; ?>
			<?php if ( '' === $primary_type_name && '' === $secondary_type_name ) : ?>
				<span class="text-body-secondary"><?php esc_html_e( 'No types available.', 'pokedex' ); ?></span>
			<?php endif; ?>
		</div>
	</section>

	<section class="d-flex flex-column flex-sm-row align-items-start align-items-sm-center gap-3">
		<div class="badge text-bg-secondary fs-6 fw-medium px-3 py-2 rounded-2">
			<?php echo esc_html( sprintf( 'Most recent Pokedex: %d', (string) $pokedex_recent ) ); ?>
		</div>
		<button
			type="button"
			class="btn btn-outline-primary btn-sm d-inline-flex align-items-center gap-2"
			data-role="pokemon-oldest-version-button"
			data-post-id="<?php echo esc_attr( (string) $pokemon_post_id ); ?>"
		>
			<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512" width="14" height="14" aria-hidden="true" focusable="false">
				<path d="M288 64c106 0 192 86 192 192S394 448 288 448c-65.2 0-122.9-32.5-157.6-82.3-10.1-14.5-30.1-18-44.6-7.9s-18 30.1-7.9 44.6C124.1 468.6 201 512 288 512 429.4 512 544 397.4 544 256S429.4 0 288 0C202.3 0 126.5 42.1 80 106.7L80 80c0-17.7-14.3-32-32-32S16 62.3 16 80l0 112c0 17.7 14.3 32 32 32l24.6 0c.5 0 1 0 1.5 0l86 0c17.7 0 32-14.3 32-32s-14.3-32-32-32l-38.3 0C154.9 102.6 217 64 288 64zm24 88c0-13.3-10.7-24-24-24s-24 10.7-24 24l0 104c0 6.4 2.5 12.5 7 17l72 72c9.4 9.4 24.6 9.4 33.9 0s9.4-24.6 0-33.9l-65-65 0-94.1z"/>
			</svg>
			<?php esc_html_e( 'Get oldest version', 'pokedex' ); ?>
		</button>
		<span class="small text-body-secondary d-none" data-role="pokemon-oldest-version-result" aria-live="polite"></span>
	</section>
</div>
