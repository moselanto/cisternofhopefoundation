<?php
/**
 * Partners: The partners we welcome..
 * Generated from page-templates/page-partners.php by scripts/build-elementor-widgets.py.
 *
 * @package COHF_Child
 */
defined( 'ABSPATH' ) || exit;
?>
<section id="who-we-partner-with">
		<div class="container">
			<div class="section-head">
				<div>
					<div class="sec-label"><span class="sec-label__rule"></span><span class="sec-label__text"><?php esc_html_e( 'Who we work with', 'cohf-child' ); ?></span></div>
					<h2><?php esc_html_e( 'The partners we welcome.', 'cohf-child' ); ?></h2>
				</div>
				<p><?php esc_html_e( 'We work with organisations and individuals of every size. What matters is a shared commitment to lasting change, not the letterhead it arrives on.', 'cohf-child' ); ?></p>
			</div>
			<ul class="chip-set">
				<?php
				foreach ( cohf_partner_types() as $cohf_type ) {
					printf( '<li class="chip">%s</li>', esc_html( $cohf_type ) );
				}
				?>
			</ul>
		</div>
	</section>
