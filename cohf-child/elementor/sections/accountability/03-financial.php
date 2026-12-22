<?php
/**
 * Accountability: Financial.
 * Generated from page-templates/page-accountability.php by scripts/build-elementor-widgets.py.
 *
 * @package COHF_Child
 */
defined( 'ABSPATH' ) || exit;
?>
<section class="cream anchor-offset" id="financial">
		<div class="container">
			<div class="section-head">
				<div>
					<div class="sec-label">
						<span class="sec-label__rule"></span>
						<span class="sec-label__text"><?php esc_html_e( 'Financial accountability', 'cohf-child' ); ?></span>
					</div>
					<h2 class="sec-statement sec-statement--wide"><?php esc_html_e( 'Responsible stewardship.', 'cohf-child' ); ?></h2>
				</div>
				<p class="sec-lede"><?php esc_html_e( 'Our Constitution provides for annual budgeting, financial oversight, annual audit by a certified auditor and financial reporting to donors, stakeholders and the public.', 'cohf-child' ); ?></p>
			</div>

			<ul class="list-check list-check--2col">
				<?php
				foreach ( array(
					__( 'We prepare and work from approved budgets.', 'cohf-child' ),
					__( 'We maintain appropriate financial records and supporting documentation.', 'cohf-child' ),
					__( 'We separate authorisation and accountability responsibilities as our systems develop.', 'cohf-child' ),
					__( 'We monitor expenditure against approved programme budgets.', 'cohf-child' ),
					__( 'We maintain appropriate records for donor-funded activities.', 'cohf-child' ),
					__( 'We support transparent reporting and independent audit or review.', 'cohf-child' ),
				) as $item ) {
					printf( '<li>%s</li>', esc_html( $item ) );
				}
				?>
			</ul>
		</div>
	</section>
