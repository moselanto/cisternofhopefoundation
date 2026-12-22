<?php
/**
 * Programmes: All programmes.
 * Generated from page-templates/page-programmes.php by scripts/build-elementor-widgets.py.
 *
 * @package COHF_Child
 */
defined( 'ABSPATH' ) || exit;
?>
<section>
		<div class="container">
			<?php if ( ! empty( $audiences ) && ! is_wp_error( $audiences ) ) : ?>
				<div class="filter-bar" data-filter-group data-filter-target="#programme-list" data-filter-status="#programme-filter-status" role="group" aria-label="<?php esc_attr_e( 'Filter programmes by audience', 'cohf-child' ); ?>">
					<button type="button" data-filter="all" aria-pressed="true"><?php esc_html_e( 'All programmes', 'cohf-child' ); ?></button>
					<?php foreach ( $audiences as $audience ) : ?>
						<button type="button" data-filter="<?php echo esc_attr( $audience->slug ); ?>" aria-pressed="false"><?php echo esc_html( $audience->name ); ?></button>
					<?php endforeach; ?>
				</div>
				<p id="programme-filter-status" class="screen-reader-text" role="status"></p>
			<?php endif; ?>

			<div class="grid" id="programme-list">
				<?php
				$programmes = new WP_Query( array(
					'post_type'      => 'cohf_programme',
					'posts_per_page' => 24,
					'orderby'        => array( 'menu_order' => 'ASC', 'title' => 'ASC' ),
					'no_found_rows'  => true,
				) );
				if ( $programmes->have_posts() ) {
					while ( $programmes->have_posts() ) {
						$programmes->the_post();
						get_template_part( 'template-parts/programme-card' );
					}
					wp_reset_postdata();
				} else {
					printf(
						'<p class="partner-empty">%s</p>',
						esc_html__( 'Programme pages are created from the Programmes menu in the WordPress admin. Run the one-time setup to add all the programme areas automatically.', 'cohf-child' )
					);
				}
				?>
			</div>
		</div>
	</section>
