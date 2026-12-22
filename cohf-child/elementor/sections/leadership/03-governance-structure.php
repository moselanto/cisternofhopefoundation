<?php
/**
 * Leadership: Governance structure.
 * Generated from page-templates/page-leadership.php by scripts/build-elementor-widgets.py.
 *
 * @package COHF_Child
 */
defined( 'ABSPATH' ) || exit;
?>
<section class="sage">
		<div class="container">
			<div class="section-head">
				<div>
					<div class="kicker"><?php esc_html_e( 'Governance', 'cohf-child' ); ?></div>
					<h2><?php esc_html_e( 'How the Foundation is governed.', 'cohf-child' ); ?></h2>
				</div>
				<p>
					<?php
					printf(
						/* translators: %s: constitution adoption date. */
						esc_html__( 'Our Constitution, adopted on %s, provides for quarterly Board meetings, annual general meetings and monthly staff meetings.', 'cohf-child' ),
						esc_html( $org['constitution'] )
					);
					?>
				</p>
			</div>

			<ol class="gov-chain">
				<li class="gov-chain__item">
					<span class="gov-chain__num">01</span>
					<h3><?php esc_html_e( 'Members', 'cohf-child' ); ?></h3>
					<p><?php esc_html_e( 'Receive reports at the annual general meeting and hold leadership accountable.', 'cohf-child' ); ?></p>
				</li>
				<li class="gov-chain__item">
					<span class="gov-chain__num">02</span>
					<h3><?php esc_html_e( 'Board of Directors', 'cohf-child' ); ?></h3>
					<p><?php esc_html_e( 'Provides oversight and strategic direction, meeting quarterly.', 'cohf-child' ); ?></p>
				</li>
				<li class="gov-chain__item">
					<span class="gov-chain__num">03</span>
					<h3><?php esc_html_e( 'Executive Director', 'cohf-child' ); ?></h3>
					<p><?php esc_html_e( 'Accountable to the Board for operations and programme delivery.', 'cohf-child' ); ?></p>
				</li>
				<li class="gov-chain__item">
					<span class="gov-chain__num">04</span>
					<h3><?php esc_html_e( 'Management &amp; Operations', 'cohf-child' ); ?></h3>
					<p><?php esc_html_e( 'Deliver programmes and meet monthly to review progress.', 'cohf-child' ); ?></p>
				</li>
			</ol>
		</div>
	</section>
