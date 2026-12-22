<?php
/**
 * Strategic Journey: Eight interconnected objectives..
 * Generated from page-templates/page-strategy.php by scripts/build-elementor-widgets.py.
 *
 * @package COHF_Child
 */
defined( 'ABSPATH' ) || exit;
?>
<section class="cream" id="objectives">
		<div class="container">
			<div class="section-head">
				<div>
					<div class="kicker"><?php esc_html_e( 'Strategic objectives', 'cohf-child' ); ?></div>
					<h2><?php esc_html_e( 'Eight interconnected objectives.', 'cohf-child' ); ?></h2>
				</div>
			</div>
			<div class="table-wrap">
				<table class="cohf-table">
					<thead>
						<tr>
							<th scope="col"><?php esc_html_e( 'Code', 'cohf-child' ); ?></th>
							<th scope="col"><?php esc_html_e( 'Objective', 'cohf-child' ); ?></th>
							<th scope="col"><?php esc_html_e( 'What success means to us', 'cohf-child' ); ?></th>
						</tr>
					</thead>
					<tbody>
					<?php
					$objectives = array(
						array( 'SO1', __( 'Education and child development', 'cohf-child' ),             __( 'More vulnerable children access, remain in and benefit from education, mentorship, protection and holistic support.', 'cohf-child' ) ),
						array( 'SO2', __( 'Youth empowerment', 'cohf-child' ),                          __( 'Young people gain skills, confidence, employability, entrepreneurship and livelihood pathways.', 'cohf-child' ) ),
						array( 'SO3', __( 'Women\'s economic empowerment', 'cohf-child' ),              __( 'Women strengthen enterprise capacity, income opportunities, financial resilience and market access.', 'cohf-child' ) ),
						array( 'SO4', __( 'Poverty reduction and household resilience', 'cohf-child' ), __( 'Vulnerable households receive appropriate support and develop pathways toward recovery and resilience.', 'cohf-child' ) ),
						array( 'SO5', __( 'Counselling, mentorship and wellbeing', 'cohf-child' ),      __( 'Children, adolescents, youth and adults have improved access to counselling, mentorship and life skills.', 'cohf-child' ) ),
						array( 'SO6', __( 'Health, hygiene and dignity', 'cohf-child' ),                __( 'Communities experience improved awareness and access related to health, nutrition, menstrual dignity and hygiene.', 'cohf-child' ) ),
						array( 'SO7', __( 'Community development and partnerships', 'cohf-child' ),     __( 'Communities participate actively and the Foundation builds meaningful, strategic partnerships.', 'cohf-child' ) ),
						array( 'SO8', __( 'Institutional sustainability', 'cohf-child' ),               __( 'We strengthen governance, finance, safeguarding, monitoring and evaluation, human resources, fundraising and communications.', 'cohf-child' ) ),
					);
					foreach ( $objectives as $objective ) {
						printf(
							'<tr><th scope="row">%s</th><td><strong>%s</strong></td><td>%s</td></tr>',
							esc_html( $objective[0] ),
							esc_html( $objective[1] ),
							esc_html( $objective[2] )
						);
					}
					?>
					</tbody>
				</table>
			</div>
		</div>
	</section>
