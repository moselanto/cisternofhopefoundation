<?php
/**
 * Support Our Work: Questions about giving..
 * Generated from page-templates/page-support.php by scripts/build-elementor-widgets.py.
 *
 * @package COHF_Child
 */
defined( 'ABSPATH' ) || exit;
?>
<section class="give-faq" id="giving-questions">
		<div class="container">
			<div class="give-faq__head">
				<div class="sec-label">
					<span class="sec-label__rule"></span>
					<span class="sec-label__text"><?php esc_html_e( 'Questions', 'cohf-child' ); ?></span>
				</div>
				<h2 class="sec-statement sec-statement--wide"><?php esc_html_e( 'Questions about giving.', 'cohf-child' ); ?></h2>
				<p class="sec-lede"><?php esc_html_e( 'Short answers to what donors ask us most. Anything else, just ask.', 'cohf-child' ); ?></p>
			</div>
			<div class="give-faq__list">
				<?php
				$cohf_faq = array(
					array( __( 'Is it safe to give online here?', 'cohf-child' ), __( 'Yes. Payments are handled by Paystack, a licensed payment provider. You pay on Paystack\'s secure page, and your card details and M-Pesa PIN never reach this website.', 'cohf-child' ) ),
					array( __( 'Which payment methods can I use?', 'cohf-child' ), __( 'M-Pesa and debit or credit cards (Visa and Mastercard). You choose on the Paystack payment step.', 'cohf-child' ) ),
					array( __( 'How does paying with M-Pesa work?', 'cohf-child' ), __( 'Enter your M-Pesa number on the payment step. A prompt appears on your phone: enter your M-Pesa PIN to approve. Keep your phone unlocked and nearby, and check you have enough balance. If no prompt arrives, simply try again.', 'cohf-child' ) ),
					array( __( 'Will I get a receipt?', 'cohf-child' ), __( 'Yes. A payment confirmation is emailed to the address you give, and the Foundation records every gift against its reference number.', 'cohf-child' ) ),
					array( __( 'Can I give from outside Kenya?', 'cohf-child' ), __( 'Yes, with a Visa or Mastercard card. Gifts are made in Kenyan shillings (KES) and your bank converts the amount at its own rate.', 'cohf-child' ) ),
					array( __( 'Can I choose what my gift supports?', 'cohf-child' ), __( 'Yes. Choose an area of work in the form, or leave it on Where needed most so the Foundation can use it where the need is greatest.', 'cohf-child' ) ),
					array( __( 'Can I give anonymously?', 'cohf-child' ), __( 'Yes. Open Add a message or give anonymously and tick the box. Your name is kept off any public acknowledgement; the Foundation keeps it privately for the receipt.', 'cohf-child' ) ),
					array( __( 'What if something goes wrong with my payment?', 'cohf-child' ), __( 'If money left your account but you did not see a thank-you message, your gift is safe. Contact the Foundation with your payment reference and we will confirm it with you. Refunds follow our Donation Policy.', 'cohf-child' ) ),
				);
				foreach ( $cohf_faq as $cohf_i => $cohf_q ) :
					?>
					<details class="give-faq__item"<?php echo 0 === $cohf_i ? ' open' : ''; ?>>
						<summary><?php echo esc_html( $cohf_q[0] ); ?></summary>
						<p><?php echo esc_html( $cohf_q[1] ); ?></p>
					</details>
					<?php
				endforeach;
				?>
			</div>
			<p class="give-faq__more">
				<a class="arrow" href="<?php echo esc_url( cohf_page_url( 'page-templates/page-donation-policy.php' ) ); ?>"><?php esc_html_e( 'Read our Donation Policy', 'cohf-child' ); ?> &rarr;</a>
			</p>
		</div>
	</section>
