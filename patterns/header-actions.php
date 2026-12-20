<?php
/**
 * Title: Header actions
 * Slug: tilly/header-actions
 * Categories: tilly-sections
 * Keywords: header
 * Viewport Width: 400
 * Inserter: no
 *
 * @package tilly
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group"><!-- wp:search {"label":"<?php echo esc_attr__( 'Search', 'tilly' ); ?>","showLabel":false,"buttonText":"<?php echo esc_attr__( 'Search', 'tilly' ); ?>","buttonPosition":"button-only","buttonUseIcon":true} /-->
<?php if ( class_exists( 'WooCommerce' ) ) : ?>

<!-- wp:woocommerce/customer-account {"displayStyle":"icon_only","iconClass":"wc-block-customer-account__account-icon"} /-->

<!-- wp:woocommerce/mini-cart /-->
<?php endif; ?>
</div>
<!-- /wp:group -->
