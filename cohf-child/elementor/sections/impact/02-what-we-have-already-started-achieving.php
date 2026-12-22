<?php
/**
 * Impact: What we have already started achieving..
 * Generated from page-templates/page-impact.php by scripts/build-elementor-widgets.py.
 *
 * @package COHF_Child
 */
defined( 'ABSPATH' ) || exit;
?>
<section class="impact" id="reported">
		<div class="container">
			<div class="section-head">
				<div>
					<div class="sec-label">
						<span class="sec-label__rule"></span>
						<span class="sec-label__text"><?php esc_html_e( 'Current reported position', 'cohf-child' ); ?></span>
					</div>
					<h2 class="sec-statement sec-statement--wide"><?php esc_html_e( 'What we have already started achieving.', 'cohf-child' ); ?></h2>
				</div>
				<p class="sec-lede"><?php esc_html_e( 'Our strategic framework grows from work we have already started. These are the figures recorded in our own programme records.', 'cohf-child' ); ?></p>
			</div>

			<?php get_template_part( 'template-parts/numbers' ); ?>

			<p class="impact-disclaimer stack-lg">
				<?php esc_html_e( 'These figures represent the Foundation\'s reported programme experience and current starting point. They are not lifetime totals. Individual projects and donor submissions contain the detailed evidence, dates, locations, budgets and beneficiary records relevant to each intervention.', 'cohf-child' ); ?>
			</p>
		</div>
	</section>
