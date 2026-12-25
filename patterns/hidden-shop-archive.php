<?php
/**
 * Title: Product Catalog
 * Slug: plastc/hidden-shop-archive
 * Template Types: archive-product, taxonomy-product_cat, taxonomy-product_tag, taxonomy-product_brand, taxonomy-product_attribute
 * Inserter: no
 * Description: The product catalog: a panel across the top with the name, a readout of the results and the filters and sorting as keys, then the products as wide panels.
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

<!-- wp:group {"align":"wide","className":"is-style-panel plastc-console","style":{"spacing":{"margin":{"top":"var:preset|spacing|40"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide is-style-panel plastc-console" style="margin-top:var(--wp--preset--spacing--40)"><!-- wp:group {"className":"plastc-console-face","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group plastc-console-face"><!-- wp:group {"className":"plastc-console-plate","layout":{"type":"default"}} -->
<div class="wp-block-group plastc-console-plate"><!-- wp:query-title {"type":"archive","showPrefix":false,"className":"is-style-display","fontSize":"headline"} /-->

<!-- wp:term-description {"textColor":"ink-2","fontSize":"lead"} /--></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-lcd plastc-console-readout","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-lcd plastc-console-readout"><!-- wp:woocommerce/product-results-count /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"plastc-console-strip","layout":{"type":"default"}} -->
<div class="wp-block-group plastc-console-strip"><!-- wp:pattern {"slug":"plastc/hidden-shop-filters"} /-->

<!-- wp:woocommerce/catalog-sorting /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:pattern {"slug":"plastc/hidden-shop-shelves"} /-->
</main>
<!-- /wp:group -->

<!-- wp:template-part {"slug":"footer","tagName":"footer"} /-->
