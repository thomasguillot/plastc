<?php
/**
 * Title: Product Filters
 * Slug: plastc/hidden-shop-filters
 * Inserter: no
 * Description: The filters of the product catalog as a strip of keys: one key for each category, then keys that open the price, each product attribute, the rating and the stock, then the active filters.
 *
 * @package Plastc
 * @since Plastc 1.0.0
 */

?>
<!-- wp:woocommerce/product-filters {"className":"plastc-filters"} -->
<div class="wp-block-woocommerce-product-filters wc-block-product-filters plastc-filters"><!-- wp:heading {"level":2,"className":"is-style-engraved"} -->
<h2 class="wp-block-heading is-style-engraved"><?php esc_html_e( 'Filters', 'plastc' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:woocommerce/product-filter-taxonomy {"taxonomy":"product_cat","showCounts":true,"displayStyle":"woocommerce/product-filter-chips","sortOrder":"name-asc"} -->
<div class="wp-block-woocommerce-product-filter-taxonomy"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Category', 'plastc' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:woocommerce/product-filter-chips -->
<div class="wp-block-woocommerce-product-filter-chips wc-block-product-filter-chips"></div>
<!-- /wp:woocommerce/product-filter-chips --></div>
<!-- /wp:woocommerce/product-filter-taxonomy -->

<!-- wp:woocommerce/product-filter-price {"className":"is-style-key"} -->
<div class="wp-block-woocommerce-product-filter-price is-style-key"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Price', 'plastc' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:woocommerce/product-filter-price-slider -->
<div class="wp-block-woocommerce-product-filter-price-slider wc-block-product-filter-price-slider"></div>
<!-- /wp:woocommerce/product-filter-price-slider --></div>
<!-- /wp:woocommerce/product-filter-price -->

<?php foreach ( array_slice( wc_get_attribute_taxonomies(), 0, 3 ) as $plastc_attribute ) : ?>
<!-- wp:woocommerce/product-filter-attribute {"attributeId":<?php echo (int) $plastc_attribute->attribute_id; ?>,"showCounts":true,"className":"is-style-key"} -->
<div class="wp-block-woocommerce-product-filter-attribute is-style-key"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php echo esc_html( $plastc_attribute->attribute_label ); ?></h3>
<!-- /wp:heading -->

<!-- wp:woocommerce/product-filter-checkbox-list -->
<div class="wp-block-woocommerce-product-filter-checkbox-list wc-block-product-filter-checkbox-list"></div>
<!-- /wp:woocommerce/product-filter-checkbox-list --></div>
<!-- /wp:woocommerce/product-filter-attribute -->

<?php endforeach; ?>
<!-- wp:woocommerce/product-filter-rating {"showCounts":true,"className":"is-style-key"} -->
<div class="wp-block-woocommerce-product-filter-rating is-style-key"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Rating', 'plastc' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:woocommerce/product-filter-checkbox-list -->
<div class="wp-block-woocommerce-product-filter-checkbox-list wc-block-product-filter-checkbox-list"></div>
<!-- /wp:woocommerce/product-filter-checkbox-list --></div>
<!-- /wp:woocommerce/product-filter-rating -->

<!-- wp:woocommerce/product-filter-status {"showCounts":true,"className":"is-style-key"} -->
<div class="wp-block-woocommerce-product-filter-status is-style-key"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Stock', 'plastc' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:woocommerce/product-filter-checkbox-list -->
<div class="wp-block-woocommerce-product-filter-checkbox-list wc-block-product-filter-checkbox-list"></div>
<!-- /wp:woocommerce/product-filter-checkbox-list --></div>
<!-- /wp:woocommerce/product-filter-status -->

<!-- wp:woocommerce/product-filter-active -->
<div class="wp-block-woocommerce-product-filter-active"><!-- wp:woocommerce/product-filter-removable-chips -->
<div class="wp-block-woocommerce-product-filter-removable-chips wc-block-product-filter-removable-chips"></div>
<!-- /wp:woocommerce/product-filter-removable-chips -->

<!-- wp:woocommerce/product-filter-clear-button -->
<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"wc-block-product-filter-clear-button"} -->
<div class="wp-block-button wc-block-product-filter-clear-button"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Clear filters', 'plastc' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
<!-- /wp:woocommerce/product-filter-clear-button --></div>
<!-- /wp:woocommerce/product-filter-active --></div>
<!-- /wp:woocommerce/product-filters -->
