<?php
/**
 * Support Our Work: Every contribution should have a clear purpose..
 * Generated from page-templates/page-support.php by scripts/build-elementor-widgets.py.
 *
 * @package COHF_Child
 */
defined( 'ABSPATH' ) || exit;
?>
<section class="warm give-section" id="give">
		<div class="container">
			<div class="give-layout give-layout--v2">

				<div class="give-layout__intro">
					<div class="sec-label">
						<span class="sec-label__rule"></span>
						<span class="sec-label__text"><?php esc_html_e( 'Give', 'cohf-child' ); ?></span>
					</div>
					<h2 class="sec-statement"><?php esc_html_e( 'Every contribution should have a clear purpose.', 'cohf-child' ); ?></h2>
					<p class="sec-lede"><?php esc_html_e( 'Choose an amount and the area of work you want it to strengthen. Every gift, large or small, goes to the work you choose.', 'cohf-child' ); ?></p>
				</div>

				<div class="give-layout__form" id="give-form">
					<?php get_template_part( 'template-parts/giving-form' ); ?>
				</div>

				<div class="give-layout__copy">
					<h3 class="give-sub"><?php esc_html_e( 'How giving works', 'cohf-child' ); ?></h3>
					<ol class="give-steps">
						<li><strong><?php esc_html_e( 'Choose your gift', 'cohf-child' ); ?></strong><span><?php esc_html_e( 'Pick an amount and the work you want it to support.', 'cohf-child' ); ?></span></li>
						<li><strong><?php esc_html_e( 'Pay securely', 'cohf-child' ); ?></strong><span><?php esc_html_e( 'Use M-Pesa or a card on Paystack\'s protected payment page.', 'cohf-child' ); ?></span></li>
						<li><strong><?php esc_html_e( 'Get your receipt', 'cohf-child' ); ?></strong><span><?php esc_html_e( 'A confirmation with your payment reference arrives by email.', 'cohf-child' ); ?></span></li>
					</ol>

					<h3 class="give-sub"><?php esc_html_e( 'Your gift is in safe hands', 'cohf-child' ); ?></h3>
					<?php
					/*
					 * These assurances describe the Paystack checkout. While the
					 * key is not configured that checkout does not exist, and
					 * promising "M-Pesa and card on Paystack's secure step" beside
					 * a panel explaining that card and M-Pesa are being connected
					 * contradicts itself on the same screen. State only what is
					 * true today; the full set returns the moment giving is live.
					 */
					$cohf_give_live = function_exists( 'cohf_giving_is_live' ) && cohf_giving_is_live();
					?>
					<ul class="give-assure">
						<?php if ( $cohf_give_live ) : ?>
							<li><?php esc_html_e( 'M-Pesa and card, handled on Paystack\'s secure step.', 'cohf-child' ); ?></li>
							<li><?php esc_html_e( 'No card or M-Pesa details are stored on this website.', 'cohf-child' ); ?></li>
						<?php else : ?>
							<li><?php esc_html_e( 'Arranged directly with the Foundation while online giving is connected.', 'cohf-child' ); ?></li>
							<li><?php esc_html_e( 'No card or M-Pesa details are ever stored on this website.', 'cohf-child' ); ?></li>
						<?php endif; ?>
						<li><?php esc_html_e( 'Receipted separately from any Hope Market purchase.', 'cohf-child' ); ?></li>
						<li><?php esc_html_e( 'Spent against approved budgets and documented.', 'cohf-child' ); ?></li>
					</ul>

					<div class="give-help">
						<strong><?php esc_html_e( 'Need help giving?', 'cohf-child' ); ?></strong>
						<span>
							<?php esc_html_e( 'Call or WhatsApp', 'cohf-child' ); ?>
							<a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', (string) $org['phone'] ) ); ?>"><?php echo esc_html( $org['phone'] ); ?></a>
							<?php esc_html_e( 'or email', 'cohf-child' ); ?>
							<a href="mailto:<?php echo esc_attr( $org['email'] ); ?>"><?php echo esc_html( $org['email'] ); ?></a>
						</span>
					</div>

					<p class="give-assure__link">
						<a class="arrow" href="<?php echo esc_url( cohf_page_url( 'page-templates/page-accountability.php' ) ); ?>">
							<?php esc_html_e( 'How we account for what we receive', 'cohf-child' ); ?> &rarr;
						</a>
					</p>
				</div>

			</div>
		</div>
	</section>
