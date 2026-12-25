<?php
/**
 * Title: Cart
 * Slug: plastc/hidden-shop-cart
 * Template Types: page-cart
 * Inserter: no
 * Description: The cart page: a display title, then the cart from the page itself.
 *
 * @package Plastc
 * @since Plastc 1.0.0
 */

?>
<!-- wp:template-part {"slug":"header","tagName":"header"} /-->

<!-- wp:woocommerce/page-content-wrapper {"page":"cart"} -->
<!-- wp:group {"tagName":"main","style":{"spacing":{"margin":{"top":"0"},"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<main class="wp-block-group" style="margin-top:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">
<!-- wp:woocommerce/store-notices /-->

<!-- wp:post-title {"level":1,"align":"wide","className":"is-style-display","fontSize":"headline"} /-->

<!-- wp:post-content {"align":"wide","className":"plastc-shop-page","layout":{"type":"constrained"}} /-->
</main>
<!-- /wp:group -->
<!-- /wp:woocommerce/page-content-wrapper -->

<!-- wp:template-part {"slug":"footer","tagName":"footer"} /-->
