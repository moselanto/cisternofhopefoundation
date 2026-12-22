<?php
/**
 * Home: Story.
 * Generated from page-templates/page-home.php by scripts/build-elementor-widgets.py.
 *
 * @package COHF_Child
 */
defined( 'ABSPATH' ) || exit;
?>
<section>
		<div class="container story">
			<?php cohf_the_image( 'story-community', array( 'sizes' => '(max-width: 60em) 100vw, 50vw' ) ); ?>
			<div class="story-copy">
				<div class="sec-label"><span class="sec-label__rule"></span><span class="sec-label__text"><?php esc_html_e( 'Our story', 'cohf-child' ); ?></span></div>
				<h2 class="sec-statement sec-statement--wide"><?php esc_html_e( 'From a local response to a growing movement of hope.', 'cohf-child' ); ?></h2>
				<p><?php esc_html_e( 'Cistern of Hope Foundation began in 2021 in Uthiru, Nairobi, during the COVID-19 pandemic. What began with food and essential supplies has grown into a wider movement focused on dignity, empowerment, opportunity and lasting change.', 'cohf-child' ); ?></p>
				<div class="facts">
					<div class="fact">
						<strong><?php echo esc_html( $org['founded'] ); ?></strong>
						<span><?php esc_html_e( 'Founded in Uthiru, Nairobi', 'cohf-child' ); ?></span>
					</div>
					<div class="fact">
						<strong><?php echo esc_html( $org['registered'] ); ?></strong>
						<span><?php esc_html_e( 'Formally registered in Kenya', 'cohf-child' ); ?></span>
					</div>
					<div class="fact">
						<strong><?php esc_html_e( '2026-30', 'cohf-child' ); ?></strong>
						<span><?php esc_html_e( 'Five-year strategic journey', 'cohf-child' ); ?></span>
					</div>
				</div>
				<a class="btn outline" href="<?php echo esc_url( $about ); ?>"><?php esc_html_e( 'Read Our Story', 'cohf-child' ); ?></a>
			</div>
		</div>
	</section>
