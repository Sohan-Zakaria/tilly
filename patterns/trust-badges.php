<?php
/**
 * Title: Trust badges row
 * Slug: tilly/trust-badges
 * Categories: tilly-sections
 * Keywords: trust, shipping, returns
 * Viewport Width: 1280
 *
 * @package tilly
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- wp:group {"align":"full","style":{"border":{"top":{"color":"var:preset|color|line","width":"1px"},"bottom":{"color":"var:preset|color|line","width":"1px"}},"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40"},"margin":{"top":"0","bottom":"0"}}},"backgroundColor":"surface","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-surface-background-color has-background" style="border-top-color:var(--wp--preset--color--line);border-top-width:1px;border-bottom-color:var(--wp--preset--color--line);border-bottom-width:1px;margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40)"><!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"className":"tilly-icon tilly-icon-truck","style":{"typography":{"fontWeight":"500"}}} -->
<p class="tilly-icon tilly-icon-truck" style="font-weight:500"><?php echo esc_html__( 'Free shipping', 'tilly' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"tilly-icon tilly-icon-return","style":{"typography":{"fontWeight":"500"}}} -->
<p class="tilly-icon tilly-icon-return" style="font-weight:500"><?php echo esc_html__( '30-day easy returns', 'tilly' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"tilly-icon tilly-icon-shield","style":{"typography":{"fontWeight":"500"}}} -->
<p class="tilly-icon tilly-icon-shield" style="font-weight:500"><?php echo esc_html__( 'Secure checkout', 'tilly' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group --></div>
<!-- /wp:group -->
