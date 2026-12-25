<?php
/**
 * Title: Checkout
 * Slug: plastc/hidden-shop-checkout
 * Template Types: page-checkout
 * Inserter: no
 * Description: The checkout page under a short header with only the site title and the way back to the cart.
 *
 * @package Plastc
 * @since Plastc 1.0.0
 */

?>
<!-- wp:template-part {"slug":"checkout-header","tagName":"header"} /-->

<!-- wp:woocommerce/page-content-wrapper {"page":"checkout"} -->
<!-- wp:group {"tagName":"main","style":{"spacing":{"margin":{"top":"0"},"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<main class="wp-block-group" style="margin-top:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">
<!-- wp:woocommerce/store-notices /-->

<!-- wp:post-title {"level":1,"align":"wide","className":"is-style-display","fontSize":"headline"} /-->

<!-- wp:post-content {"align":"wide","className":"plastc-shop-page","layout":{"type":"constrained"}} /-->
</main>
<!-- /wp:group -->
<!-- /wp:woocommerce/page-content-wrapper -->
