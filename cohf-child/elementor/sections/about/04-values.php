<?php
/**
 * About: Values.
 * Generated from page-templates/page-about.php by scripts/build-elementor-widgets.py.
 *
 * @package COHF_Child
 */
defined( 'ABSPATH' ) || exit;
?>
<section class="cream">
		<div class="container">
			<div class="section-head">
				<div>
					<div class="kicker"><?php esc_html_e( 'Our values', 'cohf-child' ); ?></div>
					<h2><?php esc_html_e( 'How we want to work.', 'cohf-child' ); ?></h2>
				</div>
			</div>
			<div class="grid">
				<?php
				$values = array(
					array( __( 'Empathy', 'cohf-child' ),        __( 'Understanding people\'s circumstances and responding with compassion, dignity and humanity.', 'cohf-child' ) ),
					array( __( 'Integrity', 'cohf-child' ),      __( 'Honesty, transparency, responsible use of resources and accountability.', 'cohf-child' ) ),
					array( __( 'Sustainability', 'cohf-child' ), __( 'Solutions that build capacity, self-reliance and long-term community development.', 'cohf-child' ) ),
					array( __( 'Collaboration', 'cohf-child' ),  __( 'Working with communities, government, donors and partners to increase impact.', 'cohf-child' ) ),
					array( __( 'Respect', 'cohf-child' ),        __( 'Upholding dignity, rights, inclusion and the equal worth of every person.', 'cohf-child' ) ),
					array( __( 'Innovation', 'cohf-child' ),     __( 'Remaining open to practical and creative ways of addressing changing community challenges.', 'cohf-child' ) ),
				);
				foreach ( $values as $value ) {
					printf(
						'<article class="card"><div class="card-body"><h3>%1$s</h3><p>%2$s</p></div></article>',
						esc_html( $value[0] ),
						esc_html( $value[1] )
					);
				}
				?>
			</div>
		</div>
	</section>
