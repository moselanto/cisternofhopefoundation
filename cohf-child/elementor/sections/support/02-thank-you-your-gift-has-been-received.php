<?php
/**
 * Support Our Work: Thank you. Your gift has been received..
 * Generated from page-templates/page-support.php by scripts/build-elementor-widgets.py.
 *
 * @package COHF_Child
 */
defined( 'ABSPATH' ) || exit;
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
