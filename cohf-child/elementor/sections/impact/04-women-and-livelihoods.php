<?php
/**
 * Impact: Women and livelihoods.
 * Generated from page-templates/page-impact.php by scripts/build-elementor-widgets.py.
 *
 * @package COHF_Child
 */
defined( 'ABSPATH' ) || exit;
?>
<section class="cream" id="women">
		<div class="container feature">
			<?php cohf_the_image( 'impact-women-livelihoods', array( 'sizes' => '(max-width: 60em) 100vw, 50vw' ) ); ?>
			<div>
				<div class="sec-label">
					<span class="sec-label__rule"></span>
					<span class="sec-label__text"><?php esc_html_e( 'Women and livelihoods', 'cohf-child' ); ?></span>
				</div>
				<h2><?php esc_html_e( 'Empowerment creates pathways beyond short-term relief.', 'cohf-child' ); ?></h2>
				<p><?php esc_html_e( 'We measure progress not simply by the number of women trained, but by the extent to which supported women are able to sustain and grow viable economic activities.', 'cohf-child' ); ?></p>
				<ul class="list-check stack-sm">
					<?php
					foreach ( array(
						__( 'Small-business start-up and strengthening support', 'cohf-child' ),
						__( 'Entrepreneurship and business-management training', 'cohf-child' ),
						__( 'Financial literacy and savings linkages', 'cohf-child' ),
						__( 'Market access and business linkages', 'cohf-child' ),
					) as $item ) {
						printf( '<li>%s</li>', esc_html( $item ) );
					}
					?>
				</ul>
			</div>
		</div>
	</section>
