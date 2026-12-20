<?php
/**
 * Title: Page not found
 * Slug: tilly/not-found
 * Categories: tilly-sections
 * Keywords: 404
 * Viewport Width: 800
 * Inserter: no
 *
 * @package tilly
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php echo esc_html__( 'Page not found', 'tilly' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html__( 'The page may have moved. Try a search, or go back to the home page.', 'tilly' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:search {"label":"<?php echo esc_attr__( 'Search', 'tilly' ); ?>","showLabel":false,"buttonText":"<?php echo esc_attr__( 'Search', 'tilly' ); ?>"} /-->

<!-- wp:paragraph -->
<p><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html__( 'Go to the home page', 'tilly' ); ?></a></p>
<!-- /wp:paragraph -->
