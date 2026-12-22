<?php
/**
 * About: Page banner.
 * Generated from page-templates/page-about.php by scripts/build-elementor-widgets.py.
 *
 * @package COHF_Child
 */
defined( 'ABSPATH' ) || exit;
?>
<?php
	get_template_part( 'template-parts/page-hero', null, array(
		'image'   => 'hero-about',
		'eyebrow' => __( 'Our story', 'cohf-child' ),
		'title'   => __( 'About Cistern of Hope Foundation', 'cohf-child' ),
		'text'    => __( 'From a heart for people to a growing movement of hope.', 'cohf-child' ),
	) );
	?>
