<?php
/**
 * About: Why we exist.
 * Generated from page-templates/page-about.php by scripts/build-elementor-widgets.py.
 *
 * @package COHF_Child
 */
defined( 'ABSPATH' ) || exit;
?>
<section>
		<div class="container story">
			<?php cohf_the_image( 'gallery-childrens-home-group', array( 'sizes' => '(max-width: 60em) 100vw, 50vw' ) ); ?>
			<div class="story-copy">
				<div class="kicker"><?php esc_html_e( 'Why we exist', 'cohf-child' ); ?></div>
				<h2><?php esc_html_e( 'Poverty should not define a person\'s future.', 'cohf-child' ); ?></h2>
				<p><?php esc_html_e( 'We work with vulnerable children, young people, women and communities, responding to immediate needs while creating pathways toward sustainable livelihoods, education, wellbeing, resilience and self-reliance.', 'cohf-child' ); ?></p>
				<a class="btn dark" href="<?php echo esc_url( $approach ); ?>"><?php esc_html_e( 'See Our Approach', 'cohf-child' ); ?></a>
			</div>
		</div>
	</section>
