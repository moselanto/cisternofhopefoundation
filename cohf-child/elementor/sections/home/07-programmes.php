<?php
/**
 * Home: Programmes.
 * Generated from page-templates/page-home.php by scripts/build-elementor-widgets.py.
 *
 * @package COHF_Child
 */
defined( 'ABSPATH' ) || exit;
?>
<section>
		<div class="container">
			<div class="section-head">
				<div>
					<div class="sec-label"><span class="sec-label__rule"></span><span class="sec-label__text"><?php esc_html_e( 'Programmes', 'cohf-child' ); ?></span></div>
					<h2 class="sec-statement sec-statement--wide"><?php esc_html_e( 'Built around real community needs.', 'cohf-child' ); ?></h2>
				</div>
				<a class="arrow" href="<?php echo esc_url( $progs ); ?>"><?php esc_html_e( 'Explore all', 'cohf-child' ); ?></a>
			</div>
			<div class="grid">
				<?php
				$featured = new WP_Query( array(
					'post_type'      => 'cohf_programme',
					'posts_per_page' => 3,
					'orderby'        => array( 'menu_order' => 'ASC', 'title' => 'ASC' ),
					'no_found_rows'  => true,
				) );
				if ( $featured->have_posts() ) {
					while ( $featured->have_posts() ) {
						$featured->the_post();
						get_template_part( 'template-parts/programme-card' );
					}
					wp_reset_postdata();
				} else {
					printf(
						'<p class="partner-empty">%s</p>',
						esc_html__( 'Run the one-time setup to add all the programme areas.', 'cohf-child' )
					);
				}
				?>
			</div>
		</div>
	</section>
