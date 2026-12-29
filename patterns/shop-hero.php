<?php
/**
 * Title: Shop: product hero
 * Slug: plastc/shop-hero
 * Categories: plastc
 * Keywords: product, hero, shop
 * Description: One product as a wide panel, the one that sells most: the name beside its picture, then a bar with the price, the stock and the button.
 *
 * @package Plastc
 * @since Plastc 1.0.0
 */

?>
<!-- wp:group {"align":"wide","className":"plastc-shop-section","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide plastc-shop-section" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:woocommerce/product-collection {"queryId":21,"query":{"perPage":1,"pages":1,"offset":0,"postType":"product","order":"desc","orderBy":"popularity","search":"","exclude":[],"inherit":false,"taxQuery":{},"isProductCollectionBlock":true,"featured":false,"woocommerceOnSale":false,"woocommerceStockStatus":["instock","onbackorder"],"woocommerceAttributes":[],"woocommerceHandPickedProducts":[],"filterable":false},"tagName":"div","displayLayout":{"type":"flex","columns":1,"shrinkColumns":true},"dimensions":{"widthType":"fill"},"collection":"woocommerce/product-collection/best-sellers","hideControls":["inherit"],"queryContextIncludes":["collection"],"className":"plastc-shop-hero"} -->
<div class="wp-block-woocommerce-product-collection plastc-shop-hero"><!-- wp:woocommerce/product-template -->
<!-- wp:group {"className":"is-style-panel plastc-device","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-panel plastc-device"><!-- wp:group {"className":"plastc-device-face","layout":{"type":"default"}} -->
<div class="wp-block-group plastc-device-face"><!-- wp:group {"className":"plastc-device-name","layout":{"type":"default"}} -->
<div class="wp-block-group plastc-device-name"><!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-badge-signal"} -->
<p class="is-style-badge-signal"><?php esc_html_e( 'In the shop', 'plastc' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:post-title {"level":1,"isLink":true,"className":"is-style-display","__woocommerceNamespace":"woocommerce/product-title"} /--></div>
<!-- /wp:group -->

<!-- wp:post-excerpt {"textColor":"ink-2","fontSize":"lead","__woocommerceNamespace":"woocommerce/product-summary"} /--></div>
<!-- /wp:group -->

<!-- wp:woocommerce/product-image {"showSaleBadge":false,"imageSizing":"single","aspectRatio":"1"} /--></div>
<!-- /wp:group -->

<!-- wp:group {"className":"plastc-device-deck","layout":{"type":"default"}} -->
<div class="wp-block-group plastc-device-deck"><!-- wp:group {"className":"is-style-lcd","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-lcd"><!-- wp:paragraph {"className":"is-style-engraved"} -->
<p class="is-style-engraved"><?php esc_html_e( 'Price', 'plastc' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:woocommerce/product-price {"fontSize":"readout"} /--></div>
<!-- /wp:group -->

<!-- wp:woocommerce/product-stock-indicator /-->

<!-- wp:woocommerce/product-button /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- /wp:woocommerce/product-template --></div>
<!-- /wp:woocommerce/product-collection --></div>
<!-- /wp:group -->
