<?php
/**
 * Title: Category cards
 * Slug: tilly/category-cards
 * Categories: tilly-store
 * Keywords: categories, shop
 * Viewport Width: 1280
 *
 * @package tilly
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">
<!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'Shop by category', 'tilly' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:columns -->
<div class="wp-block-columns">
<!-- wp:column -->
<div class="wp-block-column"><!-- wp:cover {"overlayColor":"tint-1","isUserOverlayColor":true,"minHeight":240,"contentPosition":"bottom left","isDark":false} -->
<div class="wp-block-cover is-light has-custom-content-position is-position-bottom-left" style="min-height:240px"><span aria-hidden="true" class="wp-block-cover__background has-tint-1-background-color has-background-dim-100 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:heading {"level":3,"textColor":"ink","fontSize":"medium"} -->
<h3 class="wp-block-heading has-ink-color has-text-color has-medium-font-size"><?php echo esc_html__( 'Home and living', 'tilly' ); ?></h3>
<!-- /wp:heading --></div></div>
<!-- /wp:cover --></div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column"><!-- wp:cover {"overlayColor":"tint-2","isUserOverlayColor":true,"minHeight":240,"contentPosition":"bottom left","isDark":false} -->
<div class="wp-block-cover is-light has-custom-content-position is-position-bottom-left" style="min-height:240px"><span aria-hidden="true" class="wp-block-cover__background has-tint-2-background-color has-background-dim-100 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:heading {"level":3,"textColor":"ink","fontSize":"medium"} -->
<h3 class="wp-block-heading has-ink-color has-text-color has-medium-font-size"><?php echo esc_html__( 'Clothing', 'tilly' ); ?></h3>
<!-- /wp:heading --></div></div>
<!-- /wp:cover --></div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column"><!-- wp:cover {"overlayColor":"tint-3","isUserOverlayColor":true,"minHeight":240,"contentPosition":"bottom left","isDark":false} -->
<div class="wp-block-cover is-light has-custom-content-position is-position-bottom-left" style="min-height:240px"><span aria-hidden="true" class="wp-block-cover__background has-tint-3-background-color has-background-dim-100 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:heading {"level":3,"textColor":"ink","fontSize":"medium"} -->
<h3 class="wp-block-heading has-ink-color has-text-color has-medium-font-size"><?php echo esc_html__( 'Accessories', 'tilly' ); ?></h3>
<!-- /wp:heading --></div></div>
<!-- /wp:cover --></div>
<!-- /wp:column -->
</div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
