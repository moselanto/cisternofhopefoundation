<?php
/**
 * Privacy Policy: Section 2.
 * Generated from page-templates/page-privacy.php by scripts/build-elementor-widgets.py.
 *
 * @package COHF_Child
 */
defined( 'ABSPATH' ) || exit;
?>
<section>
		<div class="container prose privacy">
			<?php
			$cohf_priv = trim( (string) get_post_field( 'post_content', get_the_ID() ) );
			// 14.4.0: WordPress's unedited sample policy ("Suggested text:") is replaced by the Foundation's own policy.
			if ( '' !== $cohf_priv && false === strpos( $cohf_priv, 'Suggested text:' ) ) {
				while ( have_posts() ) {
					the_post();
					the_content();
				}
			} else {
				get_template_part( 'template-parts/legal-privacy' );
			}
			?>
		</div>
	</section>
