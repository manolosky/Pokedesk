<?php
/**
 * Template Name: Pokemon Random From PokeAPI
 *
 * Template for creating one random Pokemon from PokeAPI.
 *
 * @package Understrap
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

get_header();

$container  = get_theme_mod( 'understrap_container_type' );
$rest_nonce = wp_create_nonce( 'wp_rest' );
?>

<div class="wrapper" id="pokemon-random-pokeapi-page-wrapper">
	<div class="<?php echo esc_attr( $container ); ?>" id="content">
		<div class="row">
			<div class="col-md-12 content-area" id="primary">
				<main class="site-main" id="main" role="main">
					<?php
					while ( have_posts() ) {
						the_post();
						?>
						<article <?php post_class(); ?> id="post-<?php the_ID(); ?>">
							<header class="entry-header mb-3">
								<?php the_title( '<h1 class="entry-title h3 mb-0">', '</h1>' ); ?>
							</header>

							<div class="entry-content">
								<?php the_content(); ?>

								<div class="mt-4">
									<button
										type="button"
										class="btn btn-primary"
										data-role="pokemon-random-pokeapi-create-button"
										data-rest-nonce="<?php echo esc_attr( $rest_nonce ); ?>"
									>
										<?php esc_html_e( 'Create random Pokemon', 'pokedex' ); ?>
									</button>
								</div>

								<div class="alert alert-info mt-4 d-none" data-role="pokemon-random-pokeapi-message"></div>
							</div>
						</article>
						<?php
					}
					?>
				</main>
			</div>
		</div>
	</div>
</div>

<?php
get_footer();
