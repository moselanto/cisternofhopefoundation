<?php
/**
 * Support Our Work: Call to action band.
 * Generated from page-templates/page-support.php by scripts/build-elementor-widgets.py.
 *
 * @package COHF_Child
 */
defined( 'ABSPATH' ) || exit;
?>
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
