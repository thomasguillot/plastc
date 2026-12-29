<?php
/**
 * Title: Shop: shipping and returns
 * Slug: plastc/shop-shipping
 * Categories: plastc
 * Keywords: shipping, returns, shop
 * Description: Three short columns divided by fine lines: shipping, returns and repairs. The text in brackets is a placeholder: put your own terms there before you publish.
 *
 * @package Plastc
 * @since Plastc 1.0.0
 */

?>
<!-- wp:group {"align":"wide","className":"plastc-shop-section","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide plastc-shop-section" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:columns {"className":"is-style-seams"} -->
<div class="wp-block-columns is-style-seams"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Shipping', 'plastc' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"ink-2"} -->
<p class="has-ink-2-color has-text-color"><?php esc_html_e( 'Orders ship within [number] days. You see the cost in the cart before you pay.', 'plastc' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Returns', 'plastc' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"ink-2"} -->
<p class="has-ink-2-color has-text-color"><?php esc_html_e( 'You have [number] days to change your mind. Send it back as it was and we refund [amount].', 'plastc' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Repairs', 'plastc' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"ink-2"} -->
<p class="has-ink-2-color has-text-color"><?php esc_html_e( 'Tell us what broke and we [repair it or send the part].', 'plastc' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
