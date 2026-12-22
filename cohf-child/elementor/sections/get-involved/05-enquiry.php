<?php
/**
 * Get Involved: Enquiry.
 * Generated from page-templates/page-get-involved.php by scripts/build-elementor-widgets.py.
 *
 * @package COHF_Child
 */
defined( 'ABSPATH' ) || exit;
?>
<section class="sage" id="enquire">
		<div class="container">
			<div class="section-head">
				<div>
					<div class="kicker"><?php esc_html_e( 'Start a conversation', 'cohf-child' ); ?></div>
					<h2><?php esc_html_e( 'Tell us how you would like to take part.', 'cohf-child' ); ?></h2>
				</div>
			</div>
			<?php get_template_part( 'template-parts/enquiry-form', null, array( 'default_type' => 'volunteer' ) ); ?>
		</div>
	</section>
