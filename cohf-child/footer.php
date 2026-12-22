<?php
/**
 * Site footer.
 *
 * Markup mirrors the approved prototype exactly: .container.foot with four
 * columns, then .container.copyright.
 *
 * @package COHF_Child
 */
defined( 'ABSPATH' ) || exit;
?>
<?php
if ( ! ( function_exists( 'cohf_el_location' ) && cohf_el_location( 'footer' ) ) ) {
	get_template_part( 'template-parts/site-footer' );
}
?>
<?php wp_footer(); ?>
</body>
</html>
