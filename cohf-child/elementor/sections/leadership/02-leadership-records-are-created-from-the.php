<?php
/**
 * Leadership: Leadership records are created from the....
 * Generated from page-templates/page-leadership.php by scripts/build-elementor-widgets.py.
 *
 * @package COHF_Child
 */
defined( 'ABSPATH' ) || exit;
?>
<section class="leadership">
		<div class="container">

			<?php if ( $has_leaders ) : ?>

				<?php
				get_template_part(
					'template-parts/leadership-tier',
					null,
					array(
						'group'     => 'executive',
						'number'    => '01',
						'title'     => __( 'Executive Leadership', 'cohf-child' ),
						'statement' => __( 'Direction and stewardship.', 'cohf-child' ),
						'intro'    => __( 'Overall direction, strategy and day-to-day leadership of the Foundation.', 'cohf-child' ),
						'modifier' => 'feature',
					)
				);

				get_template_part(
					'template-parts/leadership-tier',
					null,
					array(
						'group'     => 'board',
						'number'    => '02',
						'title'     => __( 'Board of Directors', 'cohf-child' ),
						'statement' => __( 'Governance and oversight.', 'cohf-child' ),
						'intro'    => __( 'Independent governance, oversight and accountability, meeting quarterly.', 'cohf-child' ),
						'modifier' => 'board',
					)
				);

				get_template_part(
					'template-parts/leadership-tier',
					null,
					array(
						'group'     => 'management',
						'number'    => '03',
						'title'     => __( 'Management and Operations', 'cohf-child' ),
						'statement' => __( 'The people moving the work forward.', 'cohf-child' ),
						'intro'    => __( 'The team delivering programmes and running the Foundation day to day.', 'cohf-child' ),
						'modifier' => '',
					)
				);
				?>

			<?php else : ?>
				<p class="partner-empty">
					<?php esc_html_e( 'Leadership records are created from the Leadership menu in the WordPress admin. Run the one-time setup to add the current team.', 'cohf-child' ); ?>
				</p>
			<?php endif; ?>

		</div>
	</section>
