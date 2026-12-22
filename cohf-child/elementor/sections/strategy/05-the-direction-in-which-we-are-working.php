<?php
/**
 * Strategic Journey: The direction in which we are working..
 * Generated from page-templates/page-strategy.php by scripts/build-elementor-widgets.py.
 *
 * @package COHF_Child
 */
defined( 'ABSPATH' ) || exit;
?>
<section class="sage" id="aspirations">
		<div class="container">
			<div class="section-head">
				<div>
					<div class="kicker"><?php esc_html_e( '2030 aspirations', 'cohf-child' ); ?></div>
					<h2><?php esc_html_e( 'The direction in which we are working.', 'cohf-child' ); ?></h2>
				</div>
				<p><?php esc_html_e( 'These aspirations guide our annual plans and project-specific targets. They are directions of travel, not numerical promises.', 'cohf-child' ); ?></p>
			</div>
			<div class="table-wrap">
				<table class="cohf-table">
					<thead><tr><th scope="col"><?php esc_html_e( 'Area', 'cohf-child' ); ?></th><th scope="col"><?php esc_html_e( '2030 aspiration', 'cohf-child' ); ?></th></tr></thead>
					<tbody>
					<?php
					$aspirations = array(
						__( 'Education', 'cohf-child' )                  => __( 'Expand structured support for vulnerable learners and strengthen retention, mentorship and holistic support.', 'cohf-child' ),
						__( 'Youth', 'cohf-child' )                      => __( 'Support a growing number of young people through skills, enterprise, employability, mentorship and opportunity pathways.', 'cohf-child' ),
						__( 'Women', 'cohf-child' )                      => __( 'Expand women\'s enterprise support and strengthen the number and sustainability of women-led businesses.', 'cohf-child' ),
						__( 'Counselling and mentorship', 'cohf-child' ) => __( 'Increase structured counselling, mentorship and life-skills engagement for children, adolescents and youth.', 'cohf-child' ),
						__( 'Menstrual dignity', 'cohf-child' )          => __( 'Expand reliable access to sanitary products and menstrual-health information.', 'cohf-child' ),
						__( 'Health and wellbeing', 'cohf-child' )       => __( 'Develop stronger community-health and referral partnerships.', 'cohf-child' ),
						__( 'Environment', 'cohf-child' )                => __( 'Establish practical community and youth-led environmental initiatives.', 'cohf-child' ),
						__( 'WASH', 'cohf-child' )                       => __( 'Expand hygiene, sanitation, safe-water and menstrual-dignity programming.', 'cohf-child' ),
						__( 'Partnerships', 'cohf-child' )               => __( 'Build a diversified network of strategic programme, technical and funding partners.', 'cohf-child' ),
						__( 'Institution', 'cohf-child' )                => __( 'Become a credible, accountable, well-governed and evidence-driven Kenyan organisation capable of managing larger partnerships responsibly.', 'cohf-child' ),
					);
					foreach ( $aspirations as $area => $aspiration ) {
						printf( '<tr><th scope="row">%s</th><td>%s</td></tr>', esc_html( $area ), esc_html( $aspiration ) );
					}
					?>
					</tbody>
				</table>
			</div>
		</div>
	</section>
