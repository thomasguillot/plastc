<?php
/**
 * Title: 404
 * Slug: plastc/hidden-404
 * Template Types: 404
 * Inserter: no
 * Description: Page not found: an LCD readout of the error code, a short explanation, a search field and the ways out.
 *
 * @package Plastc
 * @since Plastc 1.0.0
 */

?>
<!-- wp:template-part {"slug":"header","tagName":"header"} /-->

<!-- wp:group {"tagName":"main","style":{"spacing":{"margin":{"top":"0"},"padding":{"top":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<main class="wp-block-group" style="margin-top:0;padding-top:var(--wp--preset--spacing--60)">
<!-- wp:group {"className":"plastc-empty","style":{"spacing":{"blockGap":"var:preset|spacing|40","padding":{"bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained","contentSize":"560px"}} -->
<div class="wp-block-group plastc-empty" style="padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:group {"className":"is-style-lcd","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-lcd"><!-- wp:paragraph {"className":"plastc-readout-value"} -->
<p class="plastc-readout-value"><?php echo esc_html_x( '404', 'Error code shown on the not-found page', 'plastc' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-engraved"} -->
<p class="is-style-engraved"><?php esc_html_e( 'Page not found', 'plastc' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:heading {"level":1,"style":{"typography":{"textAlign":"center","fontSize":"34px","letterSpacing":"-0.02em"},"spacing":{"margin":{"top":"var:preset|spacing|60"}}}} -->
<h1 class="wp-block-heading has-text-align-center" style="margin-top:var(--wp--preset--spacing--60);font-size:34px;letter-spacing:-0.02em"><?php esc_html_e( 'There is nothing at this address', 'plastc' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"typography":{"textAlign":"center"}},"textColor":"ink-2","fontSize":"lead"} -->
<p class="has-text-align-center has-ink-2-color has-text-color has-lead-font-size"><?php esc_html_e( 'The page may have moved, or the link that brought you here is out of date. Search for it, or start again from the front.', 'plastc' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:search {"label":<?php echo serialize_block_attributes( __( 'Search', 'plastc' ) ); ?>,"showLabel":false,"placeholder":<?php echo serialize_block_attributes( __( 'Search the site', 'plastc' ) ); ?>,"buttonText":<?php echo serialize_block_attributes( __( 'Search', 'plastc' ) ); ?>,"buttonPosition":"button-inside"} /-->

<!-- wp:buttons {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-signal"} -->
<div class="wp-block-button is-style-signal"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'plastc' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"plastc-all-posts"} -->
<div class="wp-block-button plastc-all-posts"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( get_post_type_archive_link( 'post' ) ); ?>"><?php esc_html_e( 'All posts', 'plastc' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->
</main>
<!-- /wp:group -->

<!-- wp:template-part {"slug":"footer","tagName":"footer"} /-->
