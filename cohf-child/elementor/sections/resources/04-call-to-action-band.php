<?php
/**
 * Resources: Call to action band.
 * Generated from page-templates/page-resources.php by scripts/build-elementor-widgets.py.
 *
 * @package COHF_Child
 */
defined( 'ABSPATH' ) || exit;
?>
<?php
	get_template_part( 'template-parts/cta', null, array(
		'title'         => __( 'Need a document we have not published?', 'cohf-child' ),
		'text'          => __( 'Partners and institutions can request our Constitution, strategic framework, policies and programme documentation directly from the Foundation.', 'cohf-child' ),
		'primary_label' => __( 'Contact Us', 'cohf-child' ),
		'primary_url'   => cohf_page_url( 'page-templates/page-contact.php' ),
	) );
	?>
