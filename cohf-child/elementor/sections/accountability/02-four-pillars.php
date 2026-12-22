<?php
/**
 * Accountability: Four pillars.
 * Generated from page-templates/page-accountability.php by scripts/build-elementor-widgets.py.
 *
 * @package COHF_Child
 */
defined( 'ABSPATH' ) || exit;
?>
<section>
		<div class="container">
			<div class="purpose pillar-grid">
				<?php
				$pillars = array(
					array( '01', __( 'Financial accountability', 'cohf-child' ), __( 'Budgets, financial oversight, supporting documentation and responsible reporting.', 'cohf-child' ), '#financial' ),
					array( '02', __( 'Safeguarding', 'cohf-child' ),            __( 'Protecting children and vulnerable people and maintaining safe programme environments.', 'cohf-child' ), '#safeguarding' ),
					array( '03', __( 'Data protection', 'cohf-child' ),         __( 'Protecting confidential beneficiary information and using stories and photographs responsibly.', 'cohf-child' ), '#data-protection' ),
					array( '04', __( 'Complaints &amp; feedback', 'cohf-child' ), __( 'A clear route for communities, beneficiaries, partners and the public to raise concerns.', 'cohf-child' ), '#complaints' ),
				);
				foreach ( $pillars as $pillar ) :
					?>
					<a class="card pillar" href="<?php echo esc_attr( $pillar[3] ); ?>">
						<div class="card-body">
							<div class="kicker"><?php echo esc_html( $pillar[0] ); ?></div>
							<h3><?php echo esc_html( wp_strip_all_tags( $pillar[1] ) ); ?></h3>
							<p><?php echo esc_html( $pillar[2] ); ?></p>
						</div>
					</a>
					<?php
				endforeach;
				?>
			</div>
		</div>
	</section>
