<?php
/**
 * Impact: How we measure.
 * Generated from page-templates/page-impact.php by scripts/build-elementor-widgets.py.
 *
 * @package COHF_Child
 */
defined( 'ABSPATH' ) || exit;
?>
<section id="how-we-measure">
		<div class="container">
			<div class="section-head">
				<div>
					<div class="sec-label">
						<span class="sec-label__rule"></span>
						<span class="sec-label__text"><?php esc_html_e( 'Monitoring, evaluation and learning', 'cohf-child' ); ?></span>
					</div>
					<h2 class="sec-statement sec-statement--wide"><?php esc_html_e( 'Beyond counting activities.', 'cohf-child' ); ?></h2>
				</div>
				<p class="sec-lede"><?php esc_html_e( 'Our approach moves beyond counting activities to understanding change.', 'cohf-child' ); ?></p>
			</div>

			<div class="table-wrap">
				<table class="cohf-table">
					<thead>
						<tr>
							<th scope="col"><?php esc_html_e( 'What we measure', 'cohf-child' ); ?></th>
							<th scope="col"><?php esc_html_e( 'Examples', 'cohf-child' ); ?></th>
						</tr>
					</thead>
					<tbody>
						<?php
						$measures = array(
							__( 'Reach', 'cohf-child' )          => __( 'Women, youth, children, households and communities reached.', 'cohf-child' ),
							__( 'Activities', 'cohf-child' )     => __( 'Trainings, counselling forums, feeding activities, distributions, enterprise support.', 'cohf-child' ),
							__( 'Outputs', 'cohf-child' )        => __( 'People trained, children supported, businesses established, outreach delivered.', 'cohf-child' ),
							__( 'Outcomes', 'cohf-child' )       => __( 'School participation, enterprise continuation, skills gained, referrals completed.', 'cohf-child' ),
							__( 'Quality', 'cohf-child' )        => __( 'Participant feedback, safeguarding performance, complaints resolution.', 'cohf-child' ),
							__( 'Sustainability', 'cohf-child' ) => __( 'Continued operation of supported enterprises and continuation of benefits after funding.', 'cohf-child' ),
						);
						foreach ( $measures as $what => $example ) {
							printf( '<tr><th scope="row">%s</th><td>%s</td></tr>', esc_html( $what ), esc_html( $example ) );
						}
						?>
					</tbody>
				</table>
			</div>
		</div>
	</section>
