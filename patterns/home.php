<?php
/**
 * Title: Full home page
 * Slug: tilly/home
 * Categories: tilly-store
 * Keywords: home, store, landing
 * Viewport Width: 1280
 *
 * @package tilly
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- wp:pattern {"slug":"tilly/hero"} /-->
<!-- wp:pattern {"slug":"tilly/trust-badges"} /-->
<!-- wp:pattern {"slug":"tilly/category-cards"} /-->
<!-- wp:pattern {"slug":"tilly/featured-products"} /-->
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:pattern {"slug":"tilly/sale-banner"} /--></div>
<!-- /wp:group -->

<!-- wp:pattern {"slug":"tilly/testimonials"} /-->

<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:pattern {"slug":"tilly/faq"} /--></div>
<!-- /wp:group -->

<!-- wp:pattern {"slug":"tilly/newsletter"} /-->
