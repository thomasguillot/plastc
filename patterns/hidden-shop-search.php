<?php
/**
 * Title: Product Search Results
 * Slug: plastc/hidden-shop-search
 * Template Types: product-search-results
 * Inserter: no
 * Description: Product search results: the same panel as the catalog, with the query as its name and a search field, then the products as wide panels.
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
<div class="wp-block-group plastc-console-plate"><!-- wp:query-title {"type":"search","className":"is-style-display","fontSize":"headline"} /-->

<!-- wp:search {"label":<?php echo serialize_block_attributes( __( 'Search the shop again', 'plastc' ) ); ?>,"placeholder":<?php echo serialize_block_attributes( __( 'Search products…', 'plastc' ) ); ?>,"width":420,"widthUnit":"px","buttonText":<?php echo serialize_block_attributes( __( 'Search', 'plastc' ) ); ?>,"buttonPosition":"button-inside","query":{"post_type":"product"}} /--></div>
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
