<?php
/**
 * Title: Shop: sale band
 * Slug: plastc/shop-sale-band
 * Categories: plastc
 * Keywords: sale, banner, notice, shop
 * Description: A band between two fine lines: a sale label, one line about the sale and a button to the shop. Shows only while something is on sale.
 *
 * @package Plastc
 * @since Plastc 1.0.0
 */

?>
<!-- wp:group {"align":"wide","className":"plastc-shop-section plastc-shop-sale plastc-seam-block","style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide plastc-shop-section plastc-shop-sale plastc-seam-block" style="padding-top:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40)"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-badge-signal"} -->
<p class="is-style-badge-signal"><?php esc_html_e( 'Sale', 'plastc' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><strong><?php esc_html_e( 'Some prices are down.', 'plastc' ); ?></strong> <?php esc_html_e( 'The price you see is already the lower one.', 'plastc' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-signal"} -->
<div class="wp-block-button is-style-signal"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php esc_html_e( 'Go to the shop', 'plastc' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
