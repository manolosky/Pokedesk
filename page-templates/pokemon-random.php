<?php
/**
 * Template Name: Pokemon Random
 *
 * Template for displaying a page with random Pokemon picker.
 *
 * @package Understrap
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

get_header();

$container = get_theme_mod( 'understrap_container_type' );
?>

<div class="wrapper" id="pokemon-random-page-wrapper">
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
									<button type="button" class="btn btn-primary" data-role="pokemon-random-button">
										<?php esc_html_e( 'Get Pokemon', 'pokedex' ); ?>
									</button>
								</div>

								<div class="row row-cols-1 row-cols-md-3 g-4 mt-4 d-none" data-role="pokemon-random-results"></div>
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
