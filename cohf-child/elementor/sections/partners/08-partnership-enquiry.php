<?php
/**
 * Partners: Partnership enquiry..
 * Generated from page-templates/page-partners.php by scripts/build-elementor-widgets.py.
 *
 * @package COHF_Child
 */
defined( 'ABSPATH' ) || exit;
?>
<section id="enquire">
		<div class="container">
			<div class="section-head">
				<div>
					<div class="sec-label"><span class="sec-label__rule"></span><span class="sec-label__text"><?php esc_html_e( 'Start a conversation', 'cohf-child' ); ?></span></div>
					<h2><?php esc_html_e( 'Partnership enquiry.', 'cohf-child' ); ?></h2>
				</div>
				<p><?php esc_html_e( 'Tell us about your organisation and the kind of partnership you are considering. A member of the team will respond.', 'cohf-child' ); ?></p>
			</div>
			<?php get_template_part( 'template-parts/enquiry-form', null, array( 'default_type' => 'partnership' ) ); ?>
		</div>
	</section>
