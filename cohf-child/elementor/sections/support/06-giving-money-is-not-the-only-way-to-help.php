<?php
/**
 * Support Our Work: Giving money is not the only way to help..
 * Generated from page-templates/page-support.php by scripts/build-elementor-widgets.py.
 *
 * @package COHF_Child
 */
defined( 'ABSPATH' ) || exit;
?>
<section class="cream">
		<div class="container">
			<div class="section-head">
				<div>
					<div class="sec-label">
						<span class="sec-label__rule"></span>
						<span class="sec-label__text"><?php esc_html_e( 'Other ways', 'cohf-child' ); ?></span>
					</div>
					<h2 class="sec-statement sec-statement--wide"><?php esc_html_e( 'Giving money is not the only way to help.', 'cohf-child' ); ?></h2>
				</div>
			</div>

			<div class="purpose">
				<article>
					<h3><?php esc_html_e( 'Partner with us', 'cohf-child' ); ?></h3>
					<p><?php esc_html_e( 'Programme grants, multi-year partnerships, technical assistance, equipment, market linkages and co-funding.', 'cohf-child' ); ?></p>
					<a class="arrow" href="<?php echo esc_url( cohf_page_url( 'page-templates/page-partners.php' ) ); ?>"><?php esc_html_e( 'Partnership options', 'cohf-child' ); ?> &rarr;</a>
				</article>
				<article>
					<h3><?php esc_html_e( 'Volunteer your skills', 'cohf-child' ); ?></h3>
					<p><?php esc_html_e( 'Mentorship, training, professional expertise and time given to programmes and to the young people in them.', 'cohf-child' ); ?></p>
					<a class="arrow" href="<?php echo esc_url( cohf_page_url( 'page-templates/page-get-involved.php' ) ); ?>"><?php esc_html_e( 'Ways to get involved', 'cohf-child' ); ?> &rarr;</a>
				</article>
				<article>
					<h3><?php esc_html_e( 'Buy from Hope Market', 'cohf-child' ); ?></h3>
					<p><?php esc_html_e( 'Crafts made by the people in our enterprise programmes. Buying supports the maker and the mission at once.', 'cohf-child' ); ?></p>
					<?php if ( function_exists( 'wc_get_page_permalink' ) ) : ?>
						<a class="arrow" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php esc_html_e( 'Visit Hope Market', 'cohf-child' ); ?> &rarr;</a>
					<?php endif; ?>
				</article>
			</div>
		</div>
	</section>
