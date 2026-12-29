<?php
/**
 * Title: Shop: categories
 * Slug: plastc/shop-categories
 * Categories: plastc
 * Keywords: categories, shop
 * Description: Every product category as a button, with its picture if it has one and the number of products.
 *
 * @package Plastc
 * @since Plastc 1.0.0
 */

?>
<!-- wp:group {"align":"wide","className":"plastc-shop-section","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"blockGap":"var:preset|spacing|50"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide plastc-shop-section" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:heading {"fontSize":"subhead"} -->
<h2 class="wp-block-heading has-subhead-font-size"><?php esc_html_e( 'Browse by category', 'plastc' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:woocommerce/product-categories {"hasImage":true,"isHierarchical":false,"className":"plastc-shop-categories"} /--></div>
<!-- /wp:group -->
