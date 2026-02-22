<?php
/**
 * Pokemon archive card partial.
 *
 * @package Understrap
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

$pokemon_post_id = (int) get_the_ID();
$post_title      = (string) get_the_title( $pokemon_post_id );
$permalink       = (string) get_permalink( $pokemon_post_id );
$remote_image    = (string) get_post_meta( $pokemon_post_id, POKEDEX_META_REMOTE_IMAGE_URL, true );
$primary_type_id = (int) get_post_meta( $pokemon_post_id, POKEDEX_META_PRIMARY_TYPE, true );
$pokedex_recent  = (int) get_post_meta( $pokemon_post_id, POKEDEX_META_POKEDEX_RECENT, true );

$primary_type_name = '';
if ( 0 < $primary_type_id ) {
	$primary_term = get_term( $primary_type_id, POKEDEX_TAXONOMY_TYPE );
	if ( $primary_term instanceof WP_Term ) {
		$primary_type_name = (string) $primary_term->name;
	}
}

$card_image_url = '';
if ( '' !== $remote_image ) {
	$card_image_url = $remote_image;
} elseif ( true === has_post_thumbnail( $pokemon_post_id ) ) {
	$card_image_url = (string) get_the_post_thumbnail_url( $pokemon_post_id, 'medium_large' );
}

?>

<article class="pokemon-archive-card card border rounded-2 shadow-sm h-100 bg-body-tertiary overflow-hidden text-dark">
	<?php if ( '' !== $card_image_url ) : ?>
		<a href="<?php echo esc_url( $permalink ); ?>" class="pokemon-archive-card__image-link d-block p-3 pb-0">
			<div class="ratio ratio-16x9">
				<img
					src="<?php echo esc_url( $card_image_url ); ?>"
					alt="<?php echo esc_attr( $post_title ); ?>"
					class="pokemon-archive-card__image rounded-2 object-fit-contain w-100 h-100"
					loading="lazy"
				/>
			</div>
		</a>
	<?php endif; ?>

	<div class="card-body d-flex flex-column p-3 text-dark">
		<h2 class="h6 fw-bold mb-2">
			<a href="<?php echo esc_url( $permalink ); ?>" class="stretched-link text-decoration-none text-dark">
				<?php echo esc_html( $post_title ); ?>
			</a>
		</h2>

		<div class="mt-auto d-flex flex-wrap gap-2">
			<?php if ( '' !== $primary_type_name ) : ?>
				<span class="badge text-bg-primary rounded-2 px-2 py-1">
					<?php
					echo esc_html(
						sprintf(
							/* translators: %s: Pokemon primary type name. */
							__( 'Primary: %s', 'pokedex' ),
							$primary_type_name
						)
					);
					?>
				</span>
			<?php endif; ?>

			<?php if ( 0 < $pokedex_recent ) : ?>
				<span class="badge text-bg-dark rounded-2 px-2 py-1">
					<?php
					echo esc_html(
						sprintf(
							'Recent: %d',
							$pokedex_recent
						)
					);
					?>
				</span>
			<?php endif; ?>
		</div>
	</div>
</article>
