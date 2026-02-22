<?php
/**
 * Pokemon attacks table partial.
 *
 * @package Understrap
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

$attacks = $args['attacks'] ?? array();
if ( false === is_array( $attacks ) ) {
	$attacks = array();
}
?>

<section class="card border-0 shadow-sm rounded-2 mt-3 text-dark">
	<div class="card-header bg-body-tertiary border-0 py-3">
		<h2 class="h5 mb-0">
			<?php esc_html_e( 'Attacks', 'pokedex' ); ?>
		</h2>
	</div>
	<div class="card-body p-0">
		<div class="table-responsive rounded-bottom-2">
			<table class="table table-striped align-middle mb-0 text-dark">
				<thead class="table-light text-dark">
					<tr>
						<th scope="col" class="px-4 py-3"><?php esc_html_e( 'Attack', 'pokedex' ); ?></th>
						<th scope="col" class="px-4 py-3"><?php esc_html_e( 'Version', 'pokedex' ); ?></th>
						<th scope="col" class="px-4 py-3"><?php esc_html_e( 'Description', 'pokedex' ); ?></th>
					</tr>
				</thead>
				<tbody>
					<?php if ( true === empty( $attacks ) ) : ?>
						<tr>
							<td colspan="3" class="text-center px-4 py-4 text-dark">
								<?php esc_html_e( 'No attacks available.', 'pokedex' ); ?>
							</td>
						</tr>
					<?php else : ?>
						<?php foreach ( $attacks as $attack_term ) : ?>
							<?php
							if ( false === ( $attack_term instanceof WP_Term ) ) {
								continue;
							}

							$version_name = (string) get_term_meta( $attack_term->term_id, POKEDEX_ATTACK_META_VERSION, true );
							$description  = (string) $attack_term->description;
							?>
							<tr>
								<td class="fw-semibold px-4 py-3 text-dark"><?php echo esc_html( $attack_term->name ); ?></td>
								<td class="px-4 py-3 text-dark">
									<?php if ( '' !== $version_name ) : ?>
										<span class="badge text-bg-secondary rounded-2"><?php echo esc_html( $version_name ); ?></span>
									<?php else : ?>
										<span class="text-dark"><?php esc_html_e( 'N/A', 'pokedex' ); ?></span>
									<?php endif; ?>
								</td>
								<td class="px-4 py-3 text-dark">
									<?php if ( '' !== $description ) : ?>
										<?php echo esc_html( $description ); ?>
									<?php else : ?>
										<span class="text-dark"><?php esc_html_e( 'No description available.', 'pokedex' ); ?></span>
									<?php endif; ?>
								</td>
							</tr>
						<?php endforeach; ?>
					<?php endif; ?>
				</tbody>
			</table>
		</div>
	</div>
</section>
