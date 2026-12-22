<?php
/**
 * Support Our Work: What your support makes possible..
 * Generated from page-templates/page-support.php by scripts/build-elementor-widgets.py.
 *
 * @package COHF_Child
 */
defined( 'ABSPATH' ) || exit;
?>
<section>
		<div class="container">
			<div class="section-head">
				<div>
					<div class="sec-label">
						<span class="sec-label__rule"></span>
						<span class="sec-label__text"><?php esc_html_e( 'Where support goes', 'cohf-child' ); ?></span>
					</div>
					<h2 class="sec-statement sec-statement--wide"><?php esc_html_e( 'What your support makes possible.', 'cohf-child' ); ?></h2>
				</div>
				<p class="sec-lede"><?php esc_html_e( 'These are the areas where additional resources have the most direct effect today. We publish no cost-per-beneficiary figures, because we will not present an estimate as if it were a verified number.', 'cohf-child' ); ?></p>
			</div>

			<div class="grid">
				<?php
				$areas = array(
					array( '01', 'programme-01', __( 'Keep a child in school', 'cohf-child' ),            __( 'School fees, exercise books, stationery, textbooks, uniforms, learning materials and school-related food support for vulnerable children.', 'cohf-child' ) ),
					array( '02', 'programme-06', __( 'Protect menstrual dignity', 'cohf-child' ),        __( 'Sanitary pads and menstrual-health education, supporting the monthly distribution that currently reaches more than 200 girls.', 'cohf-child' ) ),
					array( '03', 'programme-03', __( 'Start or strengthen an enterprise', 'cohf-child' ), __( 'Start-up support, business-management and financial-literacy training, mentorship and market linkages for women and young people.', 'cohf-child' ) ),
				);
				foreach ( $areas as $area ) :
					?>
					<article class="card">
						<?php cohf_the_image( $area[1], array( 'sizes' => '(max-width: 60em) 100vw, 33vw' ) ); ?>
						<div class="card-body">
							<div class="kicker"><?php echo esc_html( $area[0] ); ?></div>
							<h3><?php echo esc_html( $area[2] ); ?></h3>
							<p><?php echo esc_html( $area[3] ); ?></p>
						</div>
					</article>
					<?php
				endforeach;
				?>
			</div>
		</div>
	</section>
