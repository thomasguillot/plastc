<?php
/**
 * Title: Coming Soon
 * Slug: plastc/hidden-shop-coming-soon
 * Template Types: coming-soon
 * Inserter: no
 * Description: The page WooCommerce shows while a store is not open yet: one panel with a lamp, a headline and a readout.
 *
 * @package Plastc
 * @since Plastc 1.0.0
 */

?>
<!-- wp:woocommerce/coming-soon {"className":"plastc-coming-soon"} -->
<div class="wp-block-woocommerce-coming-soon plastc-coming-soon"><!-- wp:group {"tagName":"main","className":"plastc-coming-soon-page","layout":{"type":"constrained"}} -->
<main class="wp-block-group plastc-coming-soon-page"><!-- wp:group {"align":"wide","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide"><!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group"><!-- wp:site-logo {"width":28} /-->

<!-- wp:site-title {"level":0} /--></div>
<!-- /wp:group -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-quiet"} -->
<div class="wp-block-button is-style-quiet"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( wp_login_url() ); ?>"><?php esc_html_e( 'Log in', 'plastc' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"wide","className":"plastc-coming-soon-body","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide plastc-coming-soon-body"><!-- wp:paragraph {"className":"is-style-badge-warn"} -->
<p class="is-style-badge-warn"><?php esc_html_e( 'Not open yet', 'plastc' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"className":"is-style-display","fontSize":"display"} -->
<h1 class="wp-block-heading is-style-display has-display-font-size"><?php esc_html_e( 'The shop is being put together.', 'plastc' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"ink-2","fontSize":"lead"} -->
<p class="has-ink-2-color has-text-color has-lead-font-size"><?php esc_html_e( 'Come back soon. The shelves are up and the prices are on their way.', 'plastc' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></main>
<!-- /wp:group --></div>
<!-- /wp:woocommerce/coming-soon -->
