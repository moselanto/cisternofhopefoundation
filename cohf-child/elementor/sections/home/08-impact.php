<?php
/**
 * Home: Impact.
 * Generated from page-templates/page-home.php by scripts/build-elementor-widgets.py.
 *
 * @package COHF_Child
 */
defined( 'ABSPATH' ) || exit;
?>
<section class="impact">
		<div class="container">
			<div class="section-head">
				<div>
					<div class="sec-label"><span class="sec-label__rule"></span><span class="sec-label__text"><?php esc_html_e( 'Our impact', 'cohf-child' ); ?></span></div>
					<h2 class="sec-statement sec-statement--wide"><?php esc_html_e( 'Turning hope into meaningful change.', 'cohf-child' ); ?></h2>
				</div>
				<p><?php esc_html_e( 'Impact is measured by the difference our work makes in people\'s lives.', 'cohf-child' ); ?></p>
			</div>
			<?php get_template_part( 'template-parts/numbers' ); ?>
			<?php // Spacing below the figures is set in CSS; a <br> cannot be adjusted per breakpoint. ?>
			<div class="impact__more">
				<a class="btn light" href="<?php echo esc_url( $impact ); ?>"><?php esc_html_e( 'Explore Impact', 'cohf-child' ); ?></a>
			</div>
		</div>
	</section>
