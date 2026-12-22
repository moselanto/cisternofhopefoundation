<?php
/**
 * Partners: What we invite partners to contribute..
 * Generated from page-templates/page-partners.php by scripts/build-elementor-widgets.py.
 *
 * @package COHF_Child
 */
defined( 'ABSPATH' ) || exit;
?>
<section class="cream" id="opportunities">
		<div class="container">
			<div class="section-head">
				<div>
					<div class="sec-label"><span class="sec-label__rule"></span><span class="sec-label__text"><?php esc_html_e( 'Partnership opportunities', 'cohf-child' ); ?></span></div>
					<h2><?php esc_html_e( 'What we invite partners to contribute.', 'cohf-child' ); ?></h2>
				</div>
				<p><?php esc_html_e( 'Partnership is rarely only about funding. These are the contributions that move our work furthest.', 'cohf-child' ); ?></p>
			</div>
			<ul class="offer-grid">
				<?php
				$cohf_offer_n = 0;
				foreach ( cohf_partnership_offers() as $cohf_offer ) {
					++$cohf_offer_n;
					printf(
						'<li class="offer"><span class="offer__n" aria-hidden="true">%1$s</span><span class="offer__t">%2$s</span></li>',
						esc_html( sprintf( '%02d', $cohf_offer_n ) ),
						esc_html( $cohf_offer )
					);
				}
				?>
			</ul>
		</div>
	</section>
