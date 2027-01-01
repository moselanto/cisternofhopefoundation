<?php
/**
 * Site footer: brand, quick links, contact, social icons and copyright.
 *
 * Used by footer.php, and by the "Site footer" Elementor widget when the
 * Foundation builds its footer in Elementor (Foundation > Elementor).
 *
 * @package COHF_Child
 */
defined( 'ABSPATH' ) || exit;

$org  = cohf_org();
$acct = cohf_page_url( 'page-templates/page-accountability.php' );
?>
<footer>
	<div class="container foot">
		<div>
			<div class="brand">
				<?php cohf_logo_mark( 44 ); ?>
				<span><?php echo esc_html( strtoupper( $org['name'] ) ); ?><small><?php echo esc_html( strtoupper( rtrim( $org['motto'], '.' ) ) ); ?></small></span>
			</div>
			<p class="foot-descriptor"><?php echo esc_html( $org['descriptor'] ); ?></p>
			<div class="foot-cta">
				<a class="foot-cta__give" href="<?php echo esc_url( cohf_page_url( 'page-templates/page-support.php' ) ); ?>"><?php esc_html_e( 'Support Our Work', 'cohf-child' ); ?></a>
				<a class="foot-cta__partner" href="<?php echo esc_url( cohf_page_url( 'page-templates/page-partners.php' ) ); ?>"><?php esc_html_e( 'Partner With Us', 'cohf-child' ); ?></a>
			</div>
		</div>

		<div class="foot-col foot-col--explore">
			<h3><?php esc_html_e( 'Explore', 'cohf-child' ); ?></h3>
			<a href="<?php echo esc_url( cohf_page_url( 'page-templates/page-about.php' ) ); ?>"><?php esc_html_e( 'About', 'cohf-child' ); ?></a>
			<a href="<?php echo esc_url( cohf_page_url( 'page-templates/page-programmes.php' ) ); ?>"><?php esc_html_e( 'Programmes', 'cohf-child' ); ?></a>
			<a href="<?php echo esc_url( cohf_page_url( 'page-templates/page-impact.php' ) ); ?>"><?php esc_html_e( 'Impact', 'cohf-child' ); ?></a>
			<?php $cohf_footer_stories = get_post_type_archive_link( 'cohf_story' ); ?>
			<?php if ( $cohf_footer_stories ) : ?>
				<a href="<?php echo esc_url( $cohf_footer_stories ); ?>"><?php esc_html_e( 'Impact Stories', 'cohf-child' ); ?></a>
			<?php endif; ?>
			<a href="<?php echo esc_url( cohf_page_url( 'page-templates/page-approach.php' ) ); ?>"><?php esc_html_e( 'Our Approach', 'cohf-child' ); ?></a>
		</div>

		<div class="foot-col foot-col--involved">
			<h3><?php esc_html_e( 'Get involved', 'cohf-child' ); ?></h3>
			<a href="<?php echo esc_url( cohf_page_url( 'page-templates/page-support.php' ) ); ?>"><?php esc_html_e( 'Support Our Work', 'cohf-child' ); ?></a>
			<a href="<?php echo esc_url( cohf_page_url( 'page-templates/page-partners.php' ) ); ?>"><?php esc_html_e( 'Partner With Us', 'cohf-child' ); ?></a>
			<a href="<?php echo esc_url( cohf_page_url( 'page-templates/page-get-involved.php' ) ); ?>"><?php esc_html_e( 'Volunteer', 'cohf-child' ); ?></a>
			<a href="<?php echo esc_url( cohf_page_url( 'page-templates/page-resources.php' ) ); ?>"><?php esc_html_e( 'Resources', 'cohf-child' ); ?></a>
		</div>

		<div class="foot-col foot-col--contact">
			<h3><?php esc_html_e( 'Contact', 'cohf-child' ); ?></h3>
			<?php
			$cohf_wa_src    = ! empty( $org['whatsapp'] ) ? $org['whatsapp'] : $org['phone'];
			$cohf_wa_digits = preg_replace( '/[^0-9]/', '', (string) $cohf_wa_src );
			?>
			<ul class="foot-contact">
				<li><a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $org['phone'] ) ); ?>"><span class="foot-contact__icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2Z"/></svg></span><span><small><?php esc_html_e( 'Call us', 'cohf-child' ); ?></small><?php echo esc_html( $org['phone'] ); ?></span></a></li>
				<?php if ( $cohf_wa_digits ) : ?>
				<li><a href="<?php echo esc_url( 'https://wa.me/' . $cohf_wa_digits ); ?>" target="_blank" rel="noopener"><span class="foot-contact__icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M21 12a9 9 0 0 1-13.4 7.8L3 21l1.2-4.4A9 9 0 1 1 21 12Z"/></svg></span><span><small><?php esc_html_e( 'WhatsApp', 'cohf-child' ); ?></small><?php esc_html_e( 'Chat with us', 'cohf-child' ); ?></span></a></li>
				<?php endif; ?>
				<li><a href="mailto:<?php echo esc_attr( $org['email'] ); ?>"><span class="foot-contact__icon" aria-hidden="true"><svg viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg></span><span><small><?php esc_html_e( 'Email', 'cohf-child' ); ?></small><?php echo esc_html( $org['email'] ); ?></span></a></li>
				<li><a href="<?php echo esc_url( 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode( 'Deliverance Church Kabete N Market' ) ); ?>" target="_blank" rel="noopener"><span class="foot-contact__icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M3 21h18"/><path d="M5 21V8l7-5 7 5v13"/><path d="M10 21v-6h4v6"/></svg></span><span><small><?php esc_html_e( 'Visit our office', 'cohf-child' ); ?></small><?php esc_html_e( 'Kabete, behind N Market', 'cohf-child' ); ?></span></a></li>
				<li><a href="<?php echo esc_url( cohf_page_url( 'page-templates/page-contact.php' ) ); ?>"><span class="foot-contact__icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M12 21s-7-6.2-7-11.5A7 7 0 0 1 19 9.5C19 14.8 12 21 12 21Z"/><circle cx="12" cy="9.5" r="2.5"/></svg></span><span><small><?php esc_html_e( 'Postal address', 'cohf-child' ); ?></small><?php echo esc_html( $org['address'] ); ?></span></a></li>
			</ul>
			<?php
			// Social links appear only once a URL is saved under
			// Foundation > Organisation details > Social media.
			$cohf_social = function_exists( 'cohf_social_links' ) ? cohf_social_links() : array();
			if ( $cohf_social ) :
				$cohf_icons = array(
					'facebook' => '<path d="M14 8h3V4h-3a4 4 0 0 0-4 4v2H8v4h2v6h4v-6h3l1-4h-4V8Z"/>',
					'instagram' => '<rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1"/>',
					'x' => '<path d="M4 4l16 16M20 4 4 20"/>',
					'linkedin' => '<rect x="3" y="3" width="18" height="18" rx="2"/><path d="M8 10v7M8 7v.01M12 17v-4a2 2 0 0 1 4 0v4M12 10v7"/>',
					'youtube' => '<rect x="2" y="5" width="20" height="14" rx="4"/><path d="m10 9 5 3-5 3V9Z"/>',
					'tiktok' => '<path d="M14 3v11a3 3 0 1 1-3-3M14 3c0 3 2 5 5 5"/>',
				);
				?>
				<ul class="foot-social" aria-label="<?php esc_attr_e( 'Follow the Foundation', 'cohf-child' ); ?>">
					<?php foreach ( $cohf_social as $cohf_key => $cohf_link ) : ?>
						<li>
							<a href="<?php echo esc_url( $cohf_link['url'] ); ?>" target="_blank" rel="noopener noreferrer me">
								<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><?php echo isset( $cohf_icons[ $cohf_key ] ) ? $cohf_icons[ $cohf_key ] : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG paths defined above. ?></svg>
								<span class="screen-reader-text"><?php echo esc_html( $cohf_link['label'] ); ?></span>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
		</div>
	</div>

	<div class="container copyright">
		<ul class="foot-legal">
			<li><a href="<?php echo esc_url( function_exists( 'cohf_privacy_url' ) ? cohf_privacy_url() : $acct . '#data-protection' ); ?>"><?php esc_html_e( 'Privacy Policy', 'cohf-child' ); ?></a></li>
			<?php foreach ( array( 'terms-of-use' => __( 'Terms and Conditions', 'cohf-child' ), 'refund-returns' => __( 'Refunds and Returns', 'cohf-child' ), 'delivery' => __( 'Delivery', 'cohf-child' ), 'donation-policy' => __( 'Donation and Fundraising', 'cohf-child' ) ) as $cohf_slug => $cohf_label ) : ?>
				<?php $cohf_url = function_exists( 'cohf_legal_url' ) ? cohf_legal_url( $cohf_slug ) : ''; ?>
				<?php if ( $cohf_url ) : ?>
					<li><a href="<?php echo esc_url( $cohf_url ); ?>"><?php echo esc_html( $cohf_label ); ?></a></li>
				<?php endif; ?>
			<?php endforeach; ?>
			<li><a href="<?php echo esc_url( $acct ); ?>#safeguarding"><?php esc_html_e( 'Safeguarding', 'cohf-child' ); ?></a></li>
			<li><a href="<?php echo esc_url( $acct ); ?>#complaints"><?php esc_html_e( 'Complaints &amp; Feedback', 'cohf-child' ); ?></a></li>
		</ul>
		<p class="copyright__line">
			<?php
			printf(
				/* translators: 1: year, 2: organisation name. */
				esc_html__( '%1$s %2$s. Together for a lasting change.', 'cohf-child' ),
				esc_html( html_entity_decode( '&copy;', ENT_QUOTES, 'UTF-8' ) . ' ' . wp_date( 'Y' ) ),
				esc_html( $org['name'] )
			);
			if ( ! empty( $org['reg_no'] ) ) {
				echo ' <span class="copyright__reg">';
				/* translators: %s: registration certificate number. */
				printf( esc_html__( 'Reg. No. %s', 'cohf-child' ), esc_html( $org['reg_no'] ) );
				echo '</span>';
			}
			?>
		</p>
	</div>
</footer>
