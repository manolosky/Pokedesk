<?php
/**
 * Pokemon single image column partial.
 *
 * @package Understrap
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

$pokemon_post_id  = (int) ( $args['post_id'] ?? 0 );
$post_title       = (string) ( $args['post_title'] ?? '' );
$remote_image_url = (string) ( $args['remote_image_url'] ?? '' );

$image_url = '';
if ( '' !== $remote_image_url ) {
	$image_url = $remote_image_url;
} elseif ( true === has_post_thumbnail( $pokemon_post_id ) ) {
	$image_url = (string) get_the_post_thumbnail_url( $pokemon_post_id, 'large' );
}
?>

<div class="col-12 col-lg-5 text-dark">
	<div class="bg-body-tertiary rounded-2 p-3 p-md-4 h-100 d-flex align-items-center justify-content-center">
		<?php if ( '' !== $image_url ) : ?>
			<img
				src="<?php echo esc_url( $image_url ); ?>"
				alt="<?php echo esc_attr( $post_title ); ?>"
				class="pokemon-single__image img-fluid rounded-2 object-fit-contain"
				loading="lazy"
			/>
		<?php else : ?>
			<div class="text-center text-dark">
				<p class="mb-0"><?php esc_html_e( 'Image not available.', 'pokedex' ); ?></p>
			</div>
		<?php endif; ?>
	</div>
</div>
