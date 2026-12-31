<?php
/**
 * Template Name: Support Our Work
 *
 * Giving is deliberately separate from the Hope Market shop. A donation is
 * not a purchase: different flow, different receipt, different accounting
 * line. Payment is handled by Paystack, which offers M-Pesa and card on its
 * own secure step. No account number or key is hard-coded here.
 *
 * @package COHF_Child
 */
defined( 'ABSPATH' ) || exit;
get_header();
$org = cohf_org();
$thanks = isset( $_GET['giving'] ) && 'thank-you' === $_GET['giving'];
?>
<main id="main-content" class="support-page" tabindex="-1">

	<?php
	get_template_part( 'template-parts/page-hero', null, array(
		'image'   => 'hero-support',
		'eyebrow' => __( 'Support our work', 'cohf-child' ),
		'title'   => __( 'Help turn hope into opportunity.', 'cohf-child' ),
		'text'    => __( 'We respond where the need is urgent, and we connect that response to education, skills, resilience and self-reliance.', 'cohf-child' ),
	) );
	?>

	<?php if ( $thanks ) : ?>
		<section class="sage">
			<div class="container">
				<div class="give-thanks" role="status">
					<h2 class="sec-statement"><?php esc_html_e( 'Thank you. Your gift has been received.', 'cohf-child' ); ?></h2>
					<p class="sec-lede"><?php esc_html_e( 'A receipt is on its way to the email address you gave. If anything looks wrong, contact us and we will put it right.', 'cohf-child' ); ?></p>
					<?php if ( isset( $_GET['ref'] ) ) : ?>
						<p class="give-thanks__ref">
							<?php esc_html_e( 'Reference:', 'cohf-child' ); ?>
							<code><?php echo esc_html( sanitize_text_field( wp_unslash( $_GET['ref'] ) ) ); ?></code>
						</p>
					<?php endif; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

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

	<section>
		<div class="container">
			<div class="section-head">
				<div>
					<div class="sec-label">
						<span class="sec-label__rule"></span>
						<span class="sec-label__text"><?php esc_html_e( 'Where support goes', 'cohf-child' ); ?></span>
					</div>
					<h2 class="sec-statement sec-statement--wide"><?php esc_html_e( 'What your support makes possible.', 'cohf-child' ); ?></h2>
				</div>
				<p class="sec-lede"><?php esc_html_e( 'These are the areas where additional resources have the most direct effect today. We publish no cost-per-beneficiary figures, because we will not present an estimate as if it were a verified number.', 'cohf-child' ); ?></p>
			</div>

			<div class="grid">
				<?php
				$areas = array(
					array( '01', 'programme-01', __( 'Keep a child in school', 'cohf-child' ),            __( 'School fees, exercise books, stationery, textbooks, uniforms, learning materials and school-related food support for vulnerable children.', 'cohf-child' ) ),
					array( '02', 'programme-06', __( 'Protect menstrual dignity', 'cohf-child' ),        __( 'Sanitary pads and menstrual-health education, supporting the monthly distribution that currently reaches more than 200 girls.', 'cohf-child' ) ),
					array( '03', 'programme-03', __( 'Start or strengthen an enterprise', 'cohf-child' ), __( 'Start-up support, business-management and financial-literacy training, mentorship and market linkages for women and young people.', 'cohf-child' ) ),
				);
				foreach ( $areas as $area ) :
					?>
					<article class="card">
						<?php cohf_the_image( $area[1], array( 'sizes' => '(max-width: 60em) 100vw, 33vw' ) ); ?>
						<div class="card-body">
							<div class="kicker"><?php echo esc_html( $area[0] ); ?></div>
							<h3><?php echo esc_html( $area[2] ); ?></h3>
							<p><?php echo esc_html( $area[3] ); ?></p>
						</div>
					</article>
					<?php
				endforeach;
				?>
			</div>
		</div>
	</section>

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

	<?php
	get_template_part( 'template-parts/cta', null, array(
		'title'           => __( 'Prefer to partner rather than give?', 'cohf-child' ),
		'text'            => __( 'We welcome programme grants, multi-year partnerships, technical assistance, equipment, market linkages and co-funding.', 'cohf-child' ),
		'primary_label'   => __( 'Partner With Us', 'cohf-child' ),
		'primary_url'     => cohf_page_url( 'page-templates/page-partners.php' ),
		'secondary_label' => __( 'Contact Us', 'cohf-child' ),
		'secondary_url'   => cohf_page_url( 'page-templates/page-contact.php' ),
	) );
	?>

</main>
<?php get_footer();
