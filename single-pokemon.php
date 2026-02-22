<?php
/**
 * Single Pokemon template.
 *
 * @package Understrap
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

get_header();

$container            = get_theme_mod( 'understrap_container_type' );
$pokemon_archive_link = get_post_type_archive_link( POKEDEX_POST_TYPE );
if ( false === $pokemon_archive_link ) {
	$pokemon_archive_link = '#';
}
?>

<div class="wrapper" id="single-pokemon-wrapper">
	<div class="<?php echo esc_attr( $container ); ?>" id="content" tabindex="-1">
		<main class="site-main pb-4 pb-lg-5 text-dark" id="main">
			<div class="mb-4 mt-2">
				<a class="text-yellow link-underline link-underline-opacity-0 link-underline-opacity-100-hover d-inline-flex align-items-center gap-2 fw-light" href="<?php echo esc_url( $pokemon_archive_link ); ?>">
					<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" width="14" height="14" aria-hidden="true" focusable="false">
						<path d="M7 239c-9.4 9.4-9.4 24.6 0 33.9L175 441c9.4 9.4 24.6 9.4 33.9 0s9.4-24.6 0-33.9L81.9 280 488 280c13.3 0 24-10.7 24-24s-10.7-24-24-24L81.9 232 209 105c9.4-9.4 9.4-24.6 0-33.9s-24.6-9.4-33.9 0L7 239z"/>
					</svg>
					<?php esc_html_e( 'View all Pokemon', 'pokedex' ); ?>
				</a>
			</div>
			<?php
			while ( have_posts() ) {
				the_post();

				$pokemon_post_id = get_the_ID();

				$remote_image_url = (string) get_post_meta( $pokemon_post_id, POKEDEX_META_REMOTE_IMAGE_URL, true );
				$primary_type_id  = (int) get_post_meta( $pokemon_post_id, POKEDEX_META_PRIMARY_TYPE, true );
				$secondary_type   = (int) get_post_meta( $pokemon_post_id, POKEDEX_META_SECONDARY_TYPE, true );
				$pokedex_recent   = (int) get_post_meta( $pokemon_post_id, POKEDEX_META_POKEDEX_RECENT, true );

				$primary_type_name = '';
				if ( 0 < $primary_type_id ) {
					$primary_term = get_term( $primary_type_id, POKEDEX_TAXONOMY_TYPE );
					if ( $primary_term instanceof WP_Term ) {
						$primary_type_name = (string) $primary_term->name;
					}
				}

				$secondary_type_name = '';
				if ( 0 < $secondary_type ) {
					$secondary_term = get_term( $secondary_type, POKEDEX_TAXONOMY_TYPE );
					if ( $secondary_term instanceof WP_Term ) {
						$secondary_type_name = (string) $secondary_term->name;
					}
				}

				$attacks = wp_get_post_terms(
					$pokemon_post_id,
					POKEDEX_TAXONOMY_ATTACK,
					array(
						'orderby' => 'name',
						'order'   => 'ASC',
					)
				);

				if ( true === is_wp_error( $attacks ) ) {
					$attacks = array();
				}

				$template_data = array(
					'post_id'             => $pokemon_post_id,
					'post_title'          => get_the_title(),
					'description'         => get_the_content(),
					'remote_image_url'    => $remote_image_url,
					'primary_type_name'   => $primary_type_name,
					'secondary_type_name' => $secondary_type_name,
					'pokedex_recent'      => $pokedex_recent,
					'attacks'             => $attacks,
				);
				?>
				<article <?php post_class( 'card border-0 rounded-2 overflow-hidden' ); ?> id="post-<?php the_ID(); ?>">
					<div class="card-body p-4 px-md-4 px-xl-5">
						<div class="row g-4 g-xl-5 align-items-center">
							<?php get_template_part( 'partial-template/pokemon', 'image-column', $template_data ); ?>
							<?php get_template_part( 'partial-template/pokemon', 'info-column', $template_data ); ?>
						</div>
					</div>
				</article>

				<?php get_template_part( 'partial-template/pokemon', 'attacks-table', $template_data ); ?>
				<?php
			}
			?>
		</main>
	</div>
</div>

<?php
get_footer();
