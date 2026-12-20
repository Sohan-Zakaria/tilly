<?php
/**
 * Title: Footer columns
 * Slug: tilly/footer-columns
 * Categories: tilly-sections
 * Keywords: footer, links
 * Viewport Width: 1280
 *
 * @package tilly
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|50"},"margin":{"top":"0","bottom":"0"}},"elements":{"heading":{"color":{"text":"var:preset|color|contrast-text"}}}},"backgroundColor":"contrast-bg","textColor":"contrast-muted","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-contrast-muted-color has-contrast-bg-background-color has-text-color has-background" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--50)"><!-- wp:columns -->
<div class="wp-block-columns"><!-- wp:column {"width":"40%"} -->
<div class="wp-block-column" style="flex-basis:40%"><!-- wp:site-title {"level":0,"style":{"color":{"text":"var:preset|color|contrast-text"}}} /-->

<!-- wp:paragraph -->
<p><?php echo esc_html__( 'A short line about your store.', 'tilly' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"fontSize":"base"} -->
<h2 class="wp-block-heading has-base-font-size"><?php echo esc_html__( 'Shop', 'tilly' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:navigation {"overlayMenu":"never","ariaLabel":"<?php echo esc_attr__( 'Shop', 'tilly' ); ?>","layout":{"type":"flex","orientation":"vertical"}} -->
<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'All products', 'tilly' ); ?>","url":"#"} /-->
<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'New in', 'tilly' ); ?>","url":"#"} /-->
<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'Sale', 'tilly' ); ?>","url":"#"} /-->
<!-- /wp:navigation --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"fontSize":"base"} -->
<h2 class="wp-block-heading has-base-font-size"><?php echo esc_html__( 'Help', 'tilly' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:navigation {"overlayMenu":"never","ariaLabel":"<?php echo esc_attr__( 'Help', 'tilly' ); ?>","layout":{"type":"flex","orientation":"vertical"}} -->
<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'Shipping', 'tilly' ); ?>","url":"#"} /-->
<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'Returns', 'tilly' ); ?>","url":"#"} /-->
<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'Contact', 'tilly' ); ?>","url":"#"} /-->
<!-- /wp:navigation --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"fontSize":"base"} -->
<h2 class="wp-block-heading has-base-font-size"><?php echo esc_html__( 'Company', 'tilly' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:navigation {"overlayMenu":"never","ariaLabel":"<?php echo esc_attr__( 'Company', 'tilly' ); ?>","layout":{"type":"flex","orientation":"vertical"}} -->
<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'About', 'tilly' ); ?>","url":"#"} /-->
<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'Journal', 'tilly' ); ?>","url":"#"} /-->
<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'Privacy', 'tilly' ); ?>","url":"#"} /-->
<!-- /wp:navigation --></div>
<!-- /wp:column -->
</div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
