<?php
/**
 * Home: Section 2.
 * Generated from page-templates/page-home.php by scripts/build-elementor-widgets.py.
 *
 * @package COHF_Child
 */
defined( 'ABSPATH' ) || exit;
?>
<?php
	// 14.0.0: Hope Market and entrepreneur services.
	if ( function_exists( 'cohf_hm_market_section' ) ) {
		cohf_hm_market_section();
		cohf_hm_services_section();
	}
	?>
