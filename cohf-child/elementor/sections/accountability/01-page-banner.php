<?php
/**
 * Accountability: Page banner.
 * Generated from page-templates/page-accountability.php by scripts/build-elementor-widgets.py.
 *
 * @package COHF_Child
 */
defined( 'ABSPATH' ) || exit;
?>
<?php
	get_template_part( 'template-parts/page-hero', null, array(
		'image'   => 'hero-accountability',
		'eyebrow' => __( 'Accountability &amp; safeguarding', 'cohf-child' ),
		'title'   => __( 'Trust is one of our most important institutional assets.', 'cohf-child' ),
		'text'    => __( 'We accept responsibility for the resources entrusted to us, the people we serve, and the way we document, communicate and learn from our work.', 'cohf-child' ),
	) );

	/*
	 * Someone arriving to raise a safeguarding concern or read the complaints
	 * procedure should not have to scroll through four sections to find it.
	 */
	get_template_part( 'template-parts/section-nav', null, array(
		'sections' => array(
			'#financial'       => __( 'Financial', 'cohf-child' ),
			'#safeguarding'    => __( 'Safeguarding', 'cohf-child' ),
			'#data-protection' => __( 'Data protection', 'cohf-child' ),
			'#complaints'      => __( 'Complaints', 'cohf-child' ),
			'#policies'        => __( 'Policies', 'cohf-child' ),
		),
	) );
	?>
