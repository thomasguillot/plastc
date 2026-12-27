<?php
/**
 * Title: Navigation Overlay
 * Slug: plastc/navigation-overlay
 * Categories: navigation
 * Block Types: core/template-part/navigation-overlay
 * Description: The small-screen menu as a floating panel: the site title and a close button, the menu in rows divided by fine lines, and a search field, which shows when the header has no search icon.
 *
 * @package Plastc
 * @since Plastc 1.0.0
 */

?>
<!-- wp:group {"metadata":{"name":<?php echo serialize_block_attributes( _x( 'Navigation Overlay', 'Name of the navigation overlay group', 'plastc' ) ); ?>},"className":"plastc-overlay","style":{"spacing":{"blockGap":"16px"}},"backgroundColor":"housing-up","textColor":"ink","layout":{"type":"default"}} -->
<div class="wp-block-group plastc-overlay has-ink-color has-housing-up-background-color has-text-color has-background"><!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group"><!-- wp:site-title {"level":0} /-->

<!-- wp:navigation-overlay-close /--></div>
<!-- /wp:group -->

<!-- wp:navigation {"overlayMenu":"never","showSubmenuIcon":false,"submenuVisibility":"always","layout":{"type":"flex","orientation":"vertical"},"style":{"spacing":{"blockGap":"0"}},"ariaLabel":<?php echo serialize_block_attributes( _x( 'Menu', 'Accessible name of the navigation inside the small-screen menu', 'plastc' ) ); ?>} /-->

<?php if ( class_exists( 'WooCommerce' ) ) : ?>
<!-- wp:group {"className":"plastc-overlay-shop","layout":{"type":"default"}} -->
<div class="wp-block-group plastc-overlay-shop"><!-- wp:woocommerce/customer-account {"displayStyle":"icon_and_text","iconStyle":"line","iconClass":"wc-block-customer-account__account-icon"} /-->

<!-- wp:woocommerce/cart-link {"cartIcon":"bag"} /--></div>
<!-- /wp:group -->
<?php endif; ?>

<!-- wp:search {"label":<?php echo serialize_block_attributes( __( 'Site search', 'plastc' ) ); ?>,"showLabel":false,"placeholder":<?php echo serialize_block_attributes( __( 'Search', 'plastc' ) ); ?>,"buttonText":<?php echo serialize_block_attributes( __( 'Search', 'plastc' ) ); ?>,"buttonPosition":"button-inside","className":"plastc-overlay-search"} /--></div>
<!-- /wp:group -->
