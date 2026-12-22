<?php
/**
 * Home: Call to action band.
 * Generated from page-templates/page-home.php by scripts/build-elementor-widgets.py.
 *
 * @package COHF_Child
 */
defined( 'ABSPATH' ) || exit;
?>
<?php
	get_template_part( 'template-parts/cta', null, array(
		'title'         => __( 'Let\'s build lasting change together.', 'cohf-child' ),
		'text'          => __( 'Partner with Cistern of Hope Foundation to strengthen pathways for children, young people, women, families and communities.', 'cohf-child' ),
		'primary_label' => __( 'Partner With Us', 'cohf-child' ),
		// Was $contact. The label promises the partnership page, so sending
		// people to the general contact form was a broken promise and lost
		// the partnership context the enquiry form would otherwise preselect.
		'primary_url'   => $cta['partner'],
		// Was Contact Us. The homepage is where most donors arrive, and the
		// closing band was the only full-width ask on the page, yet it
		// offered no way to give. Contact stays one tap away in the top bar
		// and footer.
		'secondary_label' => __( 'Support Our Work', 'cohf-child' ),
		'secondary_url'   => $cta['support'],
	) );
	?>
