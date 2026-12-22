<?php
/**
 * Leadership: Profile panel.
 * Generated from page-templates/page-leadership.php by scripts/build-elementor-widgets.py.
 *
 * @package COHF_Child
 */
defined( 'ABSPATH' ) || exit;
?>
<div class="leader-panel" id="cohf-leader-panel" hidden>
		<div class="leader-panel__scrim" data-leader-close></div>
		<div class="leader-panel__dialog" role="dialog" aria-modal="true" aria-labelledby="cohf-leader-panel-name">
			<button type="button" class="leader-panel__close" data-leader-close>
				<span aria-hidden="true">&times;</span>
				<span class="screen-reader-text"><?php esc_html_e( 'Close profile', 'cohf-child' ); ?></span>
			</button>
			<div class="leader-panel__grid">
				<div class="leader-panel__media">
					<img class="leader-panel__img" src="" alt="" hidden>
					<span class="leader-panel__monogram" aria-hidden="true"></span>
				</div>
				<div class="leader-panel__body">
					<h2 class="leader-panel__name" id="cohf-leader-panel-name"></h2>
					<p class="leader-panel__role"></p>
					<div class="leader-panel__bio"></div>
				</div>
			</div>
		</div>
	</div>
