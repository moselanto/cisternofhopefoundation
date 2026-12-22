<?php
/**
 * Accountability: Safeguarding.
 * Generated from page-templates/page-accountability.php by scripts/build-elementor-widgets.py.
 *
 * @package COHF_Child
 */
defined( 'ABSPATH' ) || exit;
?>
<section class="anchor-offset" id="safeguarding">
		<div class="container feature">
			<div>
				<div class="sec-label">
					<span class="sec-label__rule"></span>
					<span class="sec-label__text"><?php esc_html_e( 'Safeguarding &amp; child protection', 'cohf-child' ); ?></span>
				</div>
				<h2><?php esc_html_e( 'People deserve to feel safe, respected and protected.', 'cohf-child' ); ?></h2>
				<p><?php esc_html_e( 'Because we work with children, women, youth and vulnerable communities, safeguarding is central to who we are.', 'cohf-child' ); ?></p>
				<div class="purpose purpose--2col stack-md">
					<article>
						<h3><?php esc_html_e( 'Protect', 'cohf-child' ); ?></h3>
						<p><?php esc_html_e( 'Protect children and vulnerable people from abuse, exploitation, discrimination and avoidable harm.', 'cohf-child' ); ?></p>
					</article>
					<article>
						<h3><?php esc_html_e( 'Respond', 'cohf-child' ); ?></h3>
						<p><?php esc_html_e( 'Maintain appropriate reporting and referral mechanisms and respond appropriately to concerns and allegations.', 'cohf-child' ); ?></p>
					</article>
				</div>
			</div>
			<div class="card">
				<div class="card-body">
					<h3><?php esc_html_e( 'Our safeguarding commitments', 'cohf-child' ); ?></h3>
					<ul class="list-check stack-xs">
						<?php
						foreach ( array(
							__( 'Safe and respectful programme environments', 'cohf-child' ),
							__( 'Confidential beneficiary information', 'cohf-child' ),
							__( 'Responsible photography and storytelling', 'cohf-child' ),
							__( 'Qualified professionals for specialist services', 'cohf-child' ),
							__( 'Safeguarding expectations for staff and volunteers', 'cohf-child' ),
						) as $item ) {
							printf( '<li>%s</li>', esc_html( $item ) );
						}
						?>
					</ul>
				</div>
			</div>
		</div>
	</section>
