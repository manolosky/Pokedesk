<?php
/**
 * Pokemon archive template.
 *
 * @package Understrap
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

get_header();

$container = get_theme_mod( 'understrap_container_type' );
?>

<div class="wrapper" id="pokemon-archive-wrapper">
	<div class="<?php echo esc_attr( $container ); ?>" id="content" tabindex="-1">
		<main class="site-main pb-4 pb-lg-5" id="main">
			<div class="row">
				<header class="page-header col-12 col-md-6 mb-4 mt-2">
					<?php the_archive_title( '<h1 class="page-title h3 mb-2">', '</h1>' ); ?>
				</header>

				<section class="col-12 col-md-6 mb-4 mt-2" aria-label="<?php esc_attr_e( 'Pokemon type filter', 'pokedex' ); ?>">
					<div class="d-flex align-items-center gap-3 flex-nowrap justify-content-end">
						<label for="pokemon-type-filter-select" class="form-label fw-semibold mb-0">
							<?php esc_html_e( 'Filter by type', 'pokedex' ); ?>
						</label>
						<select id="pokemon-type-filter-select" class="form-select w-auto" data-role="pokemon-type-filter">
							<option value=""><?php esc_html_e( 'All types', 'pokedex' ); ?></option>
						</select>
					</div>
				</section>
			</div>

			<?php if ( have_posts() ) : ?>
				<div class="row row-cols-1 row-cols-md-3 g-4">
					<?php
					while ( have_posts() ) :
						the_post();
						?>
						<div class="col">
							<?php get_template_part( 'partial-template/pokemon', 'archive-card' ); ?>
						</div>
					<?php endwhile; ?>
				</div>

				<div class="mt-4 text-dark">
					<?php understrap_pagination(); ?>
				</div>
			<?php else : ?>
				<?php get_template_part( 'loop-templates/content', 'none' ); ?>
			<?php endif; ?>
		</main>
	</div>
</div>

<?php
get_footer();
