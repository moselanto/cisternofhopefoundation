<?php
/**
 * Gallery: All.
 * Generated from page-templates/page-gallery.php by scripts/build-elementor-widgets.py.
 *
 * @package COHF_Child
 */
defined( 'ABSPATH' ) || exit;
?>
<section class="gallery-section">
		<div class="container">
			<?php if ( '' !== trim( (string) get_post_field( 'post_content', get_the_ID() ) ) ) : ?>
				<div class="prose gallery-intro"><?php echo apply_filters( 'the_content', get_post_field( 'post_content', get_the_ID() ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- the_content filter. ?></div>
			<?php endif; ?>

			<div class="gallery-toolbar-wrap">
			<div class="gallery-toolbar" role="toolbar" aria-label="<?php esc_attr_e( 'Filter photographs', 'cohf-child' ); ?>">
				<button type="button" class="gallery-filter is-active" data-filter="all" aria-pressed="true">
					<?php esc_html_e( 'All', 'cohf-child' ); ?> <span class="gallery-filter__count"><?php echo (int) count( $items ); ?></span>
				</button>
				<?php foreach ( $categories as $slug => $label ) : ?>
					<?php if ( empty( $counts[ $slug ] ) ) { continue; } ?>
					<button type="button" class="gallery-filter" data-filter="<?php echo esc_attr( $slug ); ?>" aria-pressed="false">
						<?php echo esc_html( $label ); ?> <span class="gallery-filter__count"><?php echo (int) $counts[ $slug ]; ?></span>
					</button>
				<?php endforeach; ?>
			</div>
			</div>

			<p class="gallery-status screen-reader-text" aria-live="polite"></p>

			<div class="gallery-grid">
				<?php foreach ( $items as $i => $item ) : ?>
					<?php
					$url   = $item['url'];
					$alt   = $item['alt'];
					$label = isset( $categories[ $item['cat'] ] ) ? $categories[ $item['cat'] ] : '';
					?>
					<?php
					$shape   = isset( $item['shape'] ) ? $item['shape'] : 'square';
					$classes = 'gallery-item gallery-item--' . $shape . ( 0 === $i ? ' gallery-item--featured' : '' );
					?>
					<figure class="<?php echo esc_attr( $classes ); ?>" data-cat="<?php echo esc_attr( $item['cat'] ); ?>">
						<a class="gallery-item__link"
							href="<?php echo esc_url( $url ); ?>"
							data-index="<?php echo (int) $i; ?>"
							data-title="<?php echo esc_attr( $item['title'] ); ?>"
							data-caption="<?php echo esc_attr( $item['caption'] ); ?>"
							data-category="<?php echo esc_attr( $label ); ?>"
							<?php if ( ! empty( $item['video'] ) ) : ?>data-video="<?php echo esc_url( $item['video'] ); ?>"<?php endif; ?>
							aria-label="<?php echo esc_attr( sprintf( empty( $item['video'] ) ? /* translators: %s: photo title. */ __( 'Open photo: %s', 'cohf-child' ) : /* translators: %s: video title. */ __( 'Play video: %s', 'cohf-child' ), $item['title'] ) ); ?>">
							<span class="gallery-item__media">
								<img src="<?php echo esc_url( $url ); ?>" alt="<?php echo esc_attr( $alt ); ?>" loading="<?php echo $i < 4 ? 'eager' : 'lazy'; ?>" decoding="async">
								<?php if ( ! empty( $item['video'] ) ) : ?>
								<span class="gallery-item__play" aria-hidden="true"><svg viewBox="0 0 24 24" width="26" height="26" fill="currentColor"><path d="M8 5.5v13l11-6.5z"/></svg></span>
								<?php endif; ?>
								<span class="gallery-item__zoom" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 3h6v6M9 21H3v-6M21 3l-7 7M3 21l7-7"/></svg>
								</span>
							</span>
							<span class="gallery-item__meta" aria-hidden="true">
								<span class="gallery-item__cat"><?php echo esc_html( $label ); ?></span>
								<span class="gallery-item__title"><?php echo esc_html( $item['title'] ); ?></span>
							</span>
						</a>
					</figure>
				<?php endforeach; ?>
			</div>

			<?php if ( empty( $items ) ) : ?>
				<p class="gallery-empty"><?php esc_html_e( 'Photographs are on their way.', 'cohf-child' ); ?></p>
			<?php endif; ?>
		</div>
	</section>
