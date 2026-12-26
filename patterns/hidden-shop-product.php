<?php
/**
 * Title: Single Product
 * Slug: plastc/hidden-shop-product
 * Template Types: single-product
 * Inserter: no
 * Description: A product: one wide panel with the name, the picture and its keys, and a deck with the price readout, the options and the button, then the description beside a specification plate, the reviews and related products.
 *
 * @package Plastc
 * @since Plastc 1.0.0
 */

?>
<!-- wp:template-part {"slug":"header","tagName":"header"} /-->

<!-- wp:group {"tagName":"main","style":{"spacing":{"margin":{"top":"0"},"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<main class="wp-block-group" style="margin-top:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">
<!-- wp:group {"align":"wide","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide"><!-- wp:woocommerce/breadcrumbs /--></div>
<!-- /wp:group -->

<!-- wp:woocommerce/store-notices /-->

<!-- wp:group {"align":"wide","className":"is-style-panel plastc-device","style":{"spacing":{"margin":{"top":"var:preset|spacing|40"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide is-style-panel plastc-device" style="margin-top:var(--wp--preset--spacing--40)"><!-- wp:group {"className":"plastc-device-face","layout":{"type":"default"}} -->
<div class="wp-block-group plastc-device-face"><!-- wp:group {"className":"plastc-device-name","layout":{"type":"default"}} -->
<div class="wp-block-group plastc-device-name"><!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:post-terms {"term":"product_cat","className":"is-style-engraved"} /-->

<!-- wp:post-title {"level":1,"className":"is-style-display","__woocommerceNamespace":"woocommerce/product-title"} /-->

<!-- wp:woocommerce/product-rating /--></div>
<!-- /wp:group -->

<!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:post-excerpt {"excerptLength":100,"className":"plastc-lead","textColor":"ink-2","fontSize":"lead","__woocommerceNamespace":"woocommerce/product-summary"} /-->

<!-- wp:woocommerce/product-meta -->
<div class="wp-block-woocommerce-product-meta"><!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group"><!-- wp:woocommerce/product-sku /-->

<!-- wp:post-terms {"term":"product_tag","className":"is-style-tags"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:woocommerce/product-meta --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:woocommerce/product-gallery -->
<div class="wp-block-woocommerce-product-gallery wc-block-product-gallery"><!-- wp:woocommerce/product-gallery-thumbnails {"thumbnailSize":"20%"} /-->

<!-- wp:woocommerce/product-gallery-large-image -->
<div class="wp-block-woocommerce-product-gallery-large-image wc-block-product-gallery-large-image__inner-blocks"><!-- wp:woocommerce/product-image {"showProductLink":false,"showSaleBadge":false,"aspectRatio":"1"} /-->

<!-- wp:woocommerce/product-sale-badge {"align":"left"} /-->

<!-- wp:woocommerce/product-gallery-large-image-next-previous -->
<div class="wp-block-woocommerce-product-gallery-large-image-next-previous"></div>
<!-- /wp:woocommerce/product-gallery-large-image-next-previous --></div>
<!-- /wp:woocommerce/product-gallery-large-image --></div>
<!-- /wp:woocommerce/product-gallery --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"plastc-device-deck","layout":{"type":"default"}} -->
<div class="wp-block-group plastc-device-deck"><!-- wp:group {"className":"is-style-lcd","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-lcd"><!-- wp:paragraph {"className":"is-style-engraved"} -->
<p class="is-style-engraved"><?php esc_html_e( 'Price', 'plastc' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:woocommerce/product-price {"fontSize":"readout"} /--></div>
<!-- /wp:group -->

<!-- wp:woocommerce/add-to-cart-with-options /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"wide","className":"plastc-sheet","style":{"spacing":{"margin":{"top":"var:preset|spacing|60"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide plastc-sheet" style="margin-top:var(--wp--preset--spacing--60)"><!-- wp:group {"className":"plastc-sheet-text","layout":{"type":"default"}} -->
<div class="wp-block-group plastc-sheet-text"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Description', 'plastc' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:woocommerce/product-description /--></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-panel plastc-plate","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-panel plastc-plate"><!-- wp:heading {"className":"is-style-engraved"} -->
<h2 class="wp-block-heading is-style-engraved"><?php esc_html_e( 'Specifications', 'plastc' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:woocommerce/product-specifications /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:woocommerce/product-details {"align":"wide","metadata":{"name":<?php echo serialize_block_attributes( __( 'Tabs added by plugins', 'plastc' ) ); ?>}} -->
<div class="wp-block-woocommerce-product-details alignwide"><!-- wp:accordion -->
<div role="group" class="wp-block-accordion"><!-- wp:accordion-item -->
<div class="wp-block-accordion-item"><!-- wp:accordion-heading {"level":2} -->
<h2 class="wp-block-accordion-heading has-icon has-icon-right"><button type="button" class="wp-block-accordion-heading__toggle"><span class="wp-block-accordion-heading__toggle-title"><?php esc_html_e( 'More details', 'plastc' ); ?></span><span class="wp-block-accordion-heading__toggle-icon" aria-hidden="true">+</span></button></h2>
<!-- /wp:accordion-heading -->

<!-- wp:accordion-panel -->
<div role="region" class="wp-block-accordion-panel"></div>
<!-- /wp:accordion-panel --></div>
<!-- /wp:accordion-item --></div>
<!-- /wp:accordion --></div>
<!-- /wp:woocommerce/product-details -->

<!-- wp:woocommerce/product-reviews {"align":"wide"} -->
<div class="wp-block-woocommerce-product-reviews alignwide"><!-- wp:woocommerce/product-reviews-title {"level":2} /-->

<!-- wp:woocommerce/product-review-template -->
<!-- wp:group {"className":"plastc-review-head","layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group plastc-review-head"><!-- wp:woocommerce/product-review-author-name /-->

<!-- wp:woocommerce/product-review-rating /-->

<!-- wp:woocommerce/product-review-date /--></div>
<!-- /wp:group -->

<!-- wp:woocommerce/product-review-content /-->
<!-- /wp:woocommerce/product-review-template -->

<!-- wp:woocommerce/product-reviews-pagination -->
<!-- wp:woocommerce/product-reviews-pagination-previous /-->

<!-- wp:woocommerce/product-reviews-pagination-numbers /-->

<!-- wp:woocommerce/product-reviews-pagination-next /-->
<!-- /wp:woocommerce/product-reviews-pagination -->

<!-- wp:woocommerce/product-review-form /--></div>
<!-- /wp:woocommerce/product-reviews -->

<!-- wp:woocommerce/product-collection {"queryId":2,"query":{"perPage":4,"pages":1,"offset":0,"postType":"product","order":"asc","orderBy":"title","search":"","exclude":[],"inherit":false,"taxQuery":{},"isProductCollectionBlock":true,"featured":false,"woocommerceOnSale":false,"woocommerceStockStatus":["instock","onbackorder"],"woocommerceAttributes":[],"woocommerceHandPickedProducts":[],"filterable":false,"relatedBy":{"categories":true,"tags":true}},"tagName":"div","displayLayout":{"type":"flex","columns":2,"shrinkColumns":true},"dimensions":{"widthType":"fill"},"collection":"woocommerce/product-collection/upsells","hideControls":["inherit","filterable"],"queryContextIncludes":["collection"],"align":"wide","className":"plastc-rack"} -->
<div class="wp-block-woocommerce-product-collection alignwide plastc-rack"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Goes well with this', 'plastc' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:woocommerce/product-template -->
<!-- wp:pattern {"slug":"plastc/hidden-shop-row"} /-->
<!-- /wp:woocommerce/product-template --></div>
<!-- /wp:woocommerce/product-collection -->

<!-- wp:woocommerce/product-collection {"queryId":1,"query":{"perPage":4,"pages":1,"offset":0,"postType":"product","order":"asc","orderBy":"title","search":"","exclude":[],"inherit":false,"taxQuery":{},"isProductCollectionBlock":true,"featured":false,"woocommerceOnSale":false,"woocommerceStockStatus":["instock","onbackorder"],"woocommerceAttributes":[],"woocommerceHandPickedProducts":[],"filterable":false,"relatedBy":{"categories":true,"tags":true}},"tagName":"div","displayLayout":{"type":"flex","columns":2,"shrinkColumns":true},"dimensions":{"widthType":"fill"},"collection":"woocommerce/product-collection/related","hideControls":["inherit","filterable"],"queryContextIncludes":["collection"],"align":"wide","className":"plastc-rack"} -->
<div class="wp-block-woocommerce-product-collection alignwide plastc-rack"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'You may also like', 'plastc' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:woocommerce/product-template -->
<!-- wp:pattern {"slug":"plastc/hidden-shop-row"} /-->
<!-- /wp:woocommerce/product-template --></div>
<!-- /wp:woocommerce/product-collection -->
</main>
<!-- /wp:group -->

<!-- wp:template-part {"slug":"footer","tagName":"footer"} /-->
