<?php
/**
 * Title: Mini-Cart
 * Slug: plastc/mini-cart
 * Inserter: no
 * Description: The cart as a sheet from the end edge: the items as rows parted by seams, the subtotal, and the two buttons.
 *
 * @package Plastc
 * @since Plastc 1.0.0
 */

?>
<!-- wp:woocommerce/mini-cart-contents -->
<div class="wp-block-woocommerce-mini-cart-contents"><!-- wp:woocommerce/filled-mini-cart-contents-block -->
<div class="wp-block-woocommerce-filled-mini-cart-contents-block"><!-- wp:woocommerce/mini-cart-title-block -->
<div class="wp-block-woocommerce-mini-cart-title-block"><!-- wp:woocommerce/mini-cart-title-label-block -->
<div class="wp-block-woocommerce-mini-cart-title-label-block"></div>
<!-- /wp:woocommerce/mini-cart-title-label-block -->

<!-- wp:woocommerce/mini-cart-title-items-counter-block -->
<div class="wp-block-woocommerce-mini-cart-title-items-counter-block"></div>
<!-- /wp:woocommerce/mini-cart-title-items-counter-block --></div>
<!-- /wp:woocommerce/mini-cart-title-block -->

<!-- wp:woocommerce/mini-cart-items-block -->
<div class="wp-block-woocommerce-mini-cart-items-block"><!-- wp:woocommerce/mini-cart-products-table-block -->
<div class="wp-block-woocommerce-mini-cart-products-table-block"></div>
<!-- /wp:woocommerce/mini-cart-products-table-block --></div>
<!-- /wp:woocommerce/mini-cart-items-block -->

<!-- wp:woocommerce/mini-cart-footer-block -->
<div class="wp-block-woocommerce-mini-cart-footer-block"><!-- wp:woocommerce/mini-cart-cart-button-block -->
<div class="wp-block-woocommerce-mini-cart-cart-button-block"></div>
<!-- /wp:woocommerce/mini-cart-cart-button-block -->

<!-- wp:woocommerce/mini-cart-checkout-button-block -->
<div class="wp-block-woocommerce-mini-cart-checkout-button-block"></div>
<!-- /wp:woocommerce/mini-cart-checkout-button-block --></div>
<!-- /wp:woocommerce/mini-cart-footer-block --></div>
<!-- /wp:woocommerce/filled-mini-cart-contents-block -->

<!-- wp:woocommerce/empty-mini-cart-contents-block -->
<div class="wp-block-woocommerce-empty-mini-cart-contents-block"><!-- wp:paragraph {"className":"is-style-badge"} -->
<p class="is-style-badge"><?php esc_html_e( 'Your cart is empty', 'plastc' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"textColor":"ink-2","fontSize":"control"} -->
<p class="has-ink-2-color has-text-color has-control-font-size"><?php esc_html_e( 'What you add in the shop shows up here.', 'plastc' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:woocommerce/mini-cart-shopping-button-block -->
<div class="wp-block-woocommerce-mini-cart-shopping-button-block"></div>
<!-- /wp:woocommerce/mini-cart-shopping-button-block --></div>
<!-- /wp:woocommerce/empty-mini-cart-contents-block --></div>
<!-- /wp:woocommerce/mini-cart-contents -->
