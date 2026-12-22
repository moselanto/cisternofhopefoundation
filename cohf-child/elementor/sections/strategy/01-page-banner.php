<?php
/**
 * Strategic Journey: Page banner.
 * Generated from page-templates/page-strategy.php by scripts/build-elementor-widgets.py.
 *
 * @package COHF_Child
 */
defined( 'ABSPATH' ) || exit;
?>
<?php
	get_template_part( 'template-parts/page-hero', null, array(
		'image'   => 'programme-09',
		'eyebrow' => __( 'Strategic framework', 'cohf-child' ),
		'title'   => __( 'Our Strategic Journey, 2026-2030', 'cohf-child' ),
		'text'    => __( 'Our five-year direction: what we will build, in what order, and what success means to us.', 'cohf-child' ),
	) );

	get_template_part( 'template-parts/section-nav', null, array(
		'sections' => array(
			'#journey'     => __( 'Five-year journey', 'cohf-child' ),
			'#objectives'  => __( 'Objectives', 'cohf-child' ),
			'#aspirations' => __( 'Aspirations', 'cohf-child' ),
		),
	) );
	?>
