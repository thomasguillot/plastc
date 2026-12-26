<?php
/**
 * Title: Checkout Header
 * Slug: plastc/checkout-header
 * Inserter: no
 * Description: The header of the checkout: the site title and a link back to the cart, and nothing else to press.
 *
 * @package Plastc
 * @since Plastc 1.0.0
 */

?>
<!-- wp:group {"align":"full","className":"plastc-header","style":{"spacing":{"padding":{"top":"24px","bottom":"8px"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull plastc-header" style="padding-top:24px;padding-bottom:8px"><!-- wp:group {"align":"wide","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group"><!-- wp:site-logo {"width":28} /-->

<!-- wp:site-title {"level":0} /--></div>
<!-- /wp:group -->

<!-- wp:woocommerce/cart-link {"cartIcon":"bag","content":<?php echo serialize_block_attributes( __( 'Back to cart', 'plastc' ) ); ?>} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
