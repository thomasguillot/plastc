<?php
/**
 * Title: Shop: reviews
 * Slug: plastc/shop-reviews
 * Categories: plastc
 * Keywords: reviews, ratings, shop
 * Description: The latest product reviews, in two columns.
 *
 * @package Plastc
 * @since Plastc 1.0.0
 */

?>
<!-- wp:group {"align":"wide","className":"plastc-shop-section","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"blockGap":"var:preset|spacing|50"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide plastc-shop-section" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:heading {"fontSize":"subhead"} -->
<h2 class="wp-block-heading has-subhead-font-size"><?php esc_html_e( 'What people say', 'plastc' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:woocommerce/all-reviews {"reviewsOnLoadMore":4,"reviewsOnPageLoad":4,"showLoadMore":false,"showOrderby":false,"showReviewImage":false,"className":"plastc-shop-reviews"} -->
<div class="wp-block-woocommerce-all-reviews wc-block-all-reviews plastc-shop-reviews has-name has-date has-rating has-content has-product-name" data-image-type="reviewer" data-orderby="most-recent" data-reviews-on-page-load="4" data-reviews-on-load-more="4" data-show-load-more="false" data-show-orderby="false"></div>
<!-- /wp:woocommerce/all-reviews --></div>
<!-- /wp:group -->
