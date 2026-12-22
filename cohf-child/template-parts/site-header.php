<?php
/**
 * Site header bar: logo, main menu, Support Our Work button and cart.
 *
 * Used by header.php, and by the "Site header" Elementor widget when the
 * Foundation builds its header in Elementor (Foundation > Elementor).
 *
 * @package COHF_Child
 */
defined( 'ABSPATH' ) || exit;

$org     = cohf_org();
$home    = home_url( '/' );
$support = cohf_page_url( 'page-templates/page-support.php' );
?>
<header>
	<div class="container nav">
		<a class="brand" href="<?php echo esc_url( $home ); ?>">
			<?php
			$cohf_lockup = has_custom_logo() && cohf_custom_logo_has_wordmark();
			if ( has_custom_logo() ) {
				cohf_custom_logo_image();
			} else {
				cohf_logo_mark( 40 );
			}
			?>
			<?php if ( $cohf_lockup ) : ?>
				<span class="brand-mark-mobile" aria-hidden="true"><?php cohf_logo_mark( 40 ); ?></span>
				<span class="screen-reader-text"><?php echo esc_html( $org['name'] ); ?></span>
			<?php else : ?>
				<span><?php echo esc_html( strtoupper( $org['name'] ) ); ?><small><?php echo esc_html( strtoupper( rtrim( $org['motto'], '.' ) ) ); ?></small></span>
			<?php endif; ?>
		</a>

		<button class="nav-toggle" type="button" data-nav-toggle
			aria-expanded="false"
			aria-controls="cohf-primary-nav"
			aria-label="<?php esc_attr_e( 'Menu', 'cohf-child' ); ?>">
			<span class="nav-toggle__bars" aria-hidden="true"></span>
		</button>

		<?php get_template_part( 'template-parts/site-nav' ); ?>

		<a class="cta" href="<?php echo esc_url( $support ); ?>"><?php esc_html_e( 'Support Our Work', 'cohf-child' ); ?></a>

		<?php if ( function_exists( 'cohf_shop_header_cart' ) ) { cohf_shop_header_cart(); } ?>
	</div>
</header>
