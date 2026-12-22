<?php
/**
 * Layout for pages built with Elementor (15.0.0).
 *
 * The theme header and footer (or the Elementor header and footer chosen in
 * Foundation > Elementor) around the page's Elementor layout. Used instead of
 * the page's design template whenever the page is built in Elementor; switch
 * a page back in Foundation > Elementor to return to its classic layout.
 *
 * @package COHF_Child
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="main-content" tabindex="-1" class="cohf-el-main">
	<?php
	while ( have_posts() ) {
		the_post();
		the_content();
	}
	?>
</main>
<?php
get_footer();
