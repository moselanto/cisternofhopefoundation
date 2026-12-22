<?php
/**
 * Partners: Areas where we seek partnerships..
 * Generated from page-templates/page-partners.php by scripts/build-elementor-widgets.py.
 *
 * @package COHF_Child
 */
defined( 'ABSPATH' ) || exit;
?>
<section id="priority-areas">
		<div class="container">
			<div class="section-head">
				<div>
					<div class="sec-label"><span class="sec-label__rule"></span><span class="sec-label__text"><?php esc_html_e( 'Priority areas', 'cohf-child' ); ?></span></div>
					<h2><?php esc_html_e( 'Areas where we seek partnerships.', 'cohf-child' ); ?></h2>
				</div>
				<p><?php esc_html_e( 'Our 2026-2030 strategy concentrates on these areas. A partnership does not have to fit neatly into one of them.', 'cohf-child' ); ?></p>
			</div>
			<ul class="area-index">
				<?php
				foreach ( $cohf_priority_areas as $cohf_area ) {
					printf( '<li class="area-index__item">%s</li>', esc_html( $cohf_area ) );
				}
				?>
			</ul>
		</div>
	</section>
