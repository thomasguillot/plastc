<?php
/**
 * Title: Product Panel
 * Slug: plastc/hidden-shop-card
 * Inserter: no
 * Description: What the catalog repeats: a picture in a well with its sale label, the name, summary and price readout, then the stock lamp and the button. A wide panel puts the picture beside them. The panel around it is drawn by the stylesheet.
 *
 * @package Plastc
 * @since Plastc 1.0.0
 */

?>
<!-- wp:group {"className":"plastc-module","layout":{"type":"default"}} -->
<div class="wp-block-group plastc-module"><!-- wp:woocommerce/product-image {"showProductLink":false,"showSaleBadge":false,"imageSizing":"single","aspectRatio":"1"} -->
<!-- wp:woocommerce/product-sale-badge {"align":"left"} /-->
<!-- /wp:woocommerce/product-image -->

<!-- wp:group {"className":"plastc-module-face","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"top"}} -->
<div class="wp-block-group plastc-module-face"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|10"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:post-title {"level":3,"isLink":true,"__woocommerceNamespace":"woocommerce/product-title"} /-->

<!-- wp:post-excerpt {"excerptLength":40,"textColor":"ink-2","__woocommerceNamespace":"woocommerce/product-summary"} /--></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-lcd","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-lcd"><!-- wp:woocommerce/product-price /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"plastc-module-foot","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group plastc-module-foot"><!-- wp:woocommerce/product-stock-indicator /-->

<!-- wp:woocommerce/product-button /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
