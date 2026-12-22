<?php
/**
 * Partners: The questions partners ask us..
 * Generated from page-templates/page-partners.php by scripts/build-elementor-widgets.py.
 *
 * @package COHF_Child
 */
defined( 'ABSPATH' ) || exit;
?>
<section class="sage" id="snapshot">
		<div class="container">
			<div class="section-head">
				<div>
					<div class="sec-label"><span class="sec-label__rule"></span><span class="sec-label__text"><?php esc_html_e( 'Partnership snapshot', 'cohf-child' ); ?></span></div>
					<h2><?php esc_html_e( 'The questions partners ask us.', 'cohf-child' ); ?></h2>
				</div>
			</div>
			<div class="table-wrap">
				<table class="cohf-table">
					<thead><tr><th scope="col"><?php esc_html_e( 'Question', 'cohf-child' ); ?></th><th scope="col"><?php esc_html_e( 'Our answer', 'cohf-child' ); ?></th></tr></thead>
					<tbody>
					<?php
					$snapshot = array(
						__( 'Who are you?', 'cohf-child' )                         => __( 'Cistern of Hope Foundation (COHF), a Kenyan organisation focused on poverty eradication through community empowerment.', 'cohf-child' ),
						__( 'What is your mission?', 'cohf-child' )                => cohf_org_get( 'mission' ),
						__( 'Who do you serve?', 'cohf-child' )                    => __( 'Vulnerable children, adolescents, youth, women, people with disabilities, households and communities in Kenya.', 'cohf-child' ),
						__( 'What are your key programme areas?', 'cohf-child' )   => __( 'Education, youth empowerment, women\'s economic empowerment, health and wellbeing, livelihoods, agriculture and food security, environment, WASH, digital inclusion and community development.', 'cohf-child' ),
						__( 'What experience do you have?', 'cohf-child' )         => __( 'Women and youth enterprise support, monthly sanitary-pad support, education support, feeding programmes, youth counselling and mentorship, and community outreach.', 'cohf-child' ),
						__( 'What do you seek from partners?', 'cohf-child' )      => __( 'Funding, technical expertise, training, equipment, market linkages, mentorship, research and evaluation, co-funding and institutional strengthening.', 'cohf-child' ),
						__( 'What makes your approach distinctive?', 'cohf-child' ) => __( 'We connect immediate support with empowerment, opportunity, resilience and self-reliance under one poverty-eradication mission.', 'cohf-child' ),
					);
					foreach ( $snapshot as $question => $answer ) {
						printf( '<tr><th scope="row">%s</th><td>%s</td></tr>', esc_html( $question ), esc_html( $answer ) );
					}
					?>
					</tbody>
				</table>
			</div>
		</div>
	</section>
