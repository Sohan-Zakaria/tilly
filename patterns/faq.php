<?php
/**
 * Title: FAQ
 * Slug: tilly/faq
 * Categories: tilly-sections
 * Keywords: faq, questions
 * Viewport Width: 800
 *
 * @package tilly
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- wp:group {"layout":{"type":"constrained","contentSize":"720px"}} -->
<div class="wp-block-group"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'Frequently asked questions', 'tilly' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:details -->
<details class="wp-block-details"><summary><?php echo esc_html__( 'How long does delivery take?', 'tilly' ); ?></summary><!-- wp:paragraph -->
<p><?php echo esc_html__( 'Add your delivery times here.', 'tilly' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details"><summary><?php echo esc_html__( 'Can I return an item?', 'tilly' ); ?></summary><!-- wp:paragraph -->
<p><?php echo esc_html__( 'Explain your returns policy here.', 'tilly' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details"><summary><?php echo esc_html__( 'How can I pay?', 'tilly' ); ?></summary><!-- wp:paragraph -->
<p><?php echo esc_html__( 'List the payment methods you accept here.', 'tilly' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->
</div>
<!-- /wp:group -->
