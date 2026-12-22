<?php
/**
 * Gallery: Section 3.
 * Generated from page-templates/page-gallery.php by scripts/build-elementor-widgets.py.
 *
 * @package COHF_Child
 */
defined( 'ABSPATH' ) || exit;
?>
<div class="lightbox" id="cohf-lightbox" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Photo viewer', 'cohf-child' ); ?>" hidden>
		<div class="lightbox__backdrop" data-close></div>
		<div class="lightbox__top">
			<span class="lightbox__counter" aria-live="polite"></span>
			<button type="button" class="lightbox__btn lightbox__close" data-close aria-label="<?php esc_attr_e( 'Close', 'cohf-child' ); ?>">
				<svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M18 6 6 18M6 6l12 12"/></svg>
			</button>
		</div>
		<button type="button" class="lightbox__btn lightbox__nav lightbox__prev" aria-label="<?php esc_attr_e( 'Previous photo', 'cohf-child' ); ?>">
			<svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
		</button>
		<figure class="lightbox__stage">
			<img class="lightbox__img" src="" alt="">
			<video class="lightbox__video" controls playsinline preload="none" hidden></video>
			<figcaption class="lightbox__caption">
				<span class="lightbox__cat"></span>
				<strong class="lightbox__title"></strong>
				<span class="lightbox__text"></span>
			</figcaption>
		</figure>
		<button type="button" class="lightbox__btn lightbox__nav lightbox__next" aria-label="<?php esc_attr_e( 'Next photo', 'cohf-child' ); ?>">
			<svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
		</button>
	</div>
