<?php
/**
 * Title: Announcement bar
 * Slug: tilly/announcement-bar
 * Categories: tilly-sections
 * Keywords: announcement, shipping
 * Viewport Width: 1280
 *
 * @package tilly
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|20","bottom":"var:preset|spacing|20"},"margin":{"top":"0","bottom":"0"}}},"backgroundColor":"contrast-bg","textColor":"contrast-text","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-contrast-text-color has-contrast-bg-background-color has-text-color has-background" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--20);padding-bottom:var(--wp--preset--spacing--20)"><!-- wp:paragraph {"align":"center","fontSize":"small"} -->
<p class="has-text-align-center has-small-font-size"><?php echo esc_html__( 'Free shipping and easy returns', 'tilly' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
