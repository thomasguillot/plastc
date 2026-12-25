<?php
/**
 * Title: Product Row
 * Slug: plastc/hidden-shop-row
 * Inserter: no
 * Description: What a short list of products repeats: a small picture in a well, then the name, the price in a readout, the stock lamp and the button. The panel around it is drawn by the stylesheet.
 *
 * @package Plastc
 * @since Plastc 1.0.0
 */

?>
<!-- wp:group {"className":"plastc-module is-compact","layout":{"type":"default"}} -->
<div class="wp-block-group plastc-module is-compact"><!-- wp:woocommerce/product-image {"showProductLink":false,"showSaleBadge":false,"imageSizing":"thumbnail","aspectRatio":"1"} -->
<!-- wp:woocommerce/product-sale-badge {"align":"left"} /-->
<!-- /wp:woocommerce/product-image -->

<!-- wp:group {"className":"plastc-module-face","layout":{"type":"default"}} -->
<div class="wp-block-group plastc-module-face"><!-- wp:post-title {"level":3,"isLink":true,"__woocommerceNamespace":"woocommerce/product-title"} /-->

<!-- wp:group {"className":"is-style-lcd","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-lcd"><!-- wp:woocommerce/product-price /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"plastc-module-foot","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group plastc-module-foot"><!-- wp:woocommerce/product-stock-indicator /-->

<!-- wp:woocommerce/product-button /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
