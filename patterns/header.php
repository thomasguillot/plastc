<?php
/**
 * Title: Header
 * Slug: plastc/header
 * Categories: header
 * Block Types: core/template-part/header
 * Description: Site title and a row of quiet navigation buttons on the left, a recessed search field on the right. It scrolls with the page.
 *
 * @package Plastc
 * @since Plastc 1.0.0
 */

?>
<!-- wp:group {"align":"full","className":"plastc-header","style":{"spacing":{"padding":{"top":"24px","bottom":"8px"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull plastc-header" style="padding-top:24px;padding-bottom:8px"><!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide"><!-- wp:group {"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|20","left":"var:preset|spacing|50"}}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group"><!-- wp:site-logo {"width":28} /-->

<!-- wp:site-title {"level":0} /-->

<!-- wp:navigation {"overlay":"navigation-overlay","icon":"menu","layout":{"type":"flex","justifyContent":"left"},"style":{"spacing":{"blockGap":"var:preset|spacing|10"}},"ariaLabel":<?php echo serialize_block_attributes( _x( 'Primary', 'Accessible name of the main site navigation', 'plastc' ) ); ?>} /--></div>
<!-- /wp:group -->

<?php if ( class_exists( 'WooCommerce' ) ) : ?>
<!-- wp:group {"className":"plastc-header-tools","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group plastc-header-tools"><!-- wp:search {"label":<?php echo serialize_block_attributes( __( 'Site search', 'plastc' ) ); ?>,"showLabel":false,"placeholder":<?php echo serialize_block_attributes( __( 'Search', 'plastc' ) ); ?>,"buttonText":<?php echo serialize_block_attributes( __( 'Search', 'plastc' ) ); ?>,"buttonPosition":"no-button","metadata":{"blockVisibility":{"viewport":{"mobile":false}}}} /-->

<!-- wp:woocommerce/customer-account {"displayStyle":"icon_only","iconStyle":"line","iconClass":"wc-block-customer-account__account-icon"} /-->

<!-- wp:woocommerce/mini-cart {"miniCartIcon":"bag"} /--></div>
<!-- /wp:group -->
<?php else : ?>
<!-- wp:search {"label":<?php echo serialize_block_attributes( __( 'Site search', 'plastc' ) ); ?>,"showLabel":false,"placeholder":<?php echo serialize_block_attributes( __( 'Search', 'plastc' ) ); ?>,"buttonText":<?php echo serialize_block_attributes( __( 'Search', 'plastc' ) ); ?>,"buttonPosition":"no-button","metadata":{"blockVisibility":{"viewport":{"mobile":false}}}} /-->
<?php endif; ?></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
