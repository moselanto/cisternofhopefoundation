<?php
/**
 * About: Journey facts.
 * Generated from page-templates/page-about.php by scripts/build-elementor-widgets.py.
 *
 * @package COHF_Child
 */
defined( 'ABSPATH' ) || exit;
?>
<section>
		<div class="container feature">
			<div>
				<div class="kicker"><?php esc_html_e( 'Our journey', 'cohf-child' ); ?></div>
				<h2><?php esc_html_e( 'A young organisation with a clear direction.', 'cohf-child' ); ?></h2>
				<p><?php esc_html_e( 'Our Constitution gives us an institutional foundation, and our 2026-2030 strategy gives us direction. We are building the systems and partnerships required to increase our impact responsibly.', 'cohf-child' ); ?></p>
				<div class="facts">
					<div class="fact">
						<strong><?php echo esc_html( $org['founded'] ); ?></strong>
						<span><?php esc_html_e( 'Founded in Uthiru, Nairobi', 'cohf-child' ); ?></span>
					</div>
					<div class="fact">
						<strong><?php echo esc_html( $org['registered'] ); ?></strong>
						<span><?php esc_html_e( 'Registered under the Registrar of Societies', 'cohf-child' ); ?></span>
					</div>
					<div class="fact">
						<strong><?php $cohf_pc = wp_count_posts( 'cohf_programme' ); echo esc_html( (string) ( isset( $cohf_pc->publish ) && $cohf_pc->publish ? (int) $cohf_pc->publish : 13 ) ); ?></strong>
						<span><a href="<?php echo esc_url( home_url( '/programmes-overview/' ) ); ?>"><?php esc_html_e( 'Connected programme areas', 'cohf-child' ); ?> &rarr;</a></span>
					</div>
				</div>
				<a class="btn outline" href="<?php echo esc_url( $leadership ); ?>"><?php esc_html_e( 'Leadership &amp; Governance', 'cohf-child' ); ?></a>
			</div>
			<?php cohf_the_image( 'gallery-womens-seminar', array( 'sizes' => '(max-width: 60em) 100vw, 50vw' ) ); ?>
		</div>
	</section>
