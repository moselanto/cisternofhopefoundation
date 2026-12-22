<?php
/**
 * Partners: Page banner.
 * Generated from page-templates/page-partners.php by scripts/build-elementor-widgets.py.
 *
 * @package COHF_Child
 */
defined( 'ABSPATH' ) || exit;
?>
<?php
	get_template_part( 'template-parts/page-hero', null, array(
		'image'   => 'hero-partners',
		'eyebrow' => __( 'Partnership', 'cohf-child' ),
		'title'   => __( 'Together, we can create lasting change.', 'cohf-child' ),
		'text'    => __( 'Cistern of Hope Foundation cannot eradicate poverty alone. We welcome strategic relationships with organisations and individuals who share our commitment to lasting change.', 'cohf-child' ),
	) );

	// This page is a long single scroll; without this the only route to the
	// enquiry form is to read past six sections.
	// 14.9.0: "Our partners" sits straight after the message so visitors see
	// who already walks with the Foundation before the invitation to join.
	$cohf_has_partners = function_exists( 'cohf_confirmed_partners' ) && cohf_confirmed_partners();
	$cohf_nav          = array( '#message' => __( 'Our message', 'cohf-child' ) );
	if ( $cohf_has_partners ) {
		$cohf_nav['#our-partners'] = __( 'Our partners', 'cohf-child' );
	}
	get_template_part( 'template-parts/section-nav', null, array(
		'sections' => $cohf_nav + array(
			'#who-we-partner-with' => __( 'Who we work with', 'cohf-child' ),
			'#opportunities'       => __( 'Opportunities', 'cohf-child' ),
			'#priority-areas'      => __( 'Priority areas', 'cohf-child' ),
			'#snapshot'            => __( 'Snapshot', 'cohf-child' ),
			'#enquire'             => __( 'Enquire', 'cohf-child' ),
		),
	) );
	?>
