<?php
/**
 * Gallery: Page banner.
 * Generated from page-templates/page-gallery.php by scripts/build-elementor-widgets.py.
 *
 * @package COHF_Child
 */
defined( 'ABSPATH' ) || exit;
?>
<?php
	get_template_part( 'template-parts/page-hero', null, array(
		'image'   => 'story-02-fellowship-tshirts',
		'eyebrow' => __( 'Photo gallery', 'cohf-child' ),
		// Editable: set an Excerpt on the Gallery page to change this line.
		'title'   => __( 'Hope, captured in the moment.', 'cohf-child' ),
		'text'    => has_excerpt() ? get_the_excerpt() : __( 'Real people, real places, real change. A look at the work of Cistern of Hope Foundation across our communities in Kenya.', 'cohf-child' ),
	) );
	?>
