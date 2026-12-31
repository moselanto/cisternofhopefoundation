<?php
/**
 * Support Our Work: What we owe anyone who gives..
 * Generated from page-templates/page-support.php by scripts/build-elementor-widgets.py.
 *
 * @package COHF_Child
 */
defined( 'ABSPATH' ) || exit;
?>
<section class="impact on-dark">
		<div class="container">
			<div class="section-head">
				<div>
					<div class="sec-label">
						<span class="sec-label__rule"></span>
						<span class="sec-label__text"><?php esc_html_e( 'Our promise', 'cohf-child' ); ?></span>
					</div>
					<h2 class="sec-statement sec-statement--wide"><?php esc_html_e( 'What we owe anyone who gives.', 'cohf-child' ); ?></h2>
				</div>
				<p class="sec-lede"><?php esc_html_e( 'Trust is one of our most important institutional assets. These are the commitments we hold ourselves to.', 'cohf-child' ); ?></p>
			</div>

			<ul class="list-check list-check--2col">
				<?php
				foreach ( array(
					__( 'We prepare and work from approved budgets.', 'cohf-child' ),
					__( 'We maintain appropriate financial records and supporting documentation.', 'cohf-child' ),
					__( 'We monitor expenditure against approved programme budgets.', 'cohf-child' ),
					__( 'We maintain appropriate records for donor-funded activities.', 'cohf-child' ),
					__( 'We support transparent reporting and independent audit or review.', 'cohf-child' ),
					__( 'We protect the dignity and confidentiality of beneficiaries when documenting our work.', 'cohf-child' ),
				) as $promise ) {
					printf( '<li>%s</li>', esc_html( $promise ) );
				}
				?>
			</ul>

			<p class="promise-more">
				<a class="btn light" href="<?php echo esc_url( cohf_page_url( 'page-templates/page-accountability.php' ) ); ?>"><?php esc_html_e( 'Read Our Accountability Commitments', 'cohf-child' ); ?></a>
			</p>
		</div>
	</section>
