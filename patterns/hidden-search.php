<?php
/**
 * Title: Search Results
 * Slug: plastc/hidden-search
 * Template Types: search
 * Inserter: no
 * Description: Search results: the query as a display title, a search field, then what matched as a log.
 *
 * @package Plastc
 * @since Plastc 1.0.0
 */

?>
<!-- wp:template-part {"slug":"header","tagName":"header"} /-->

<!-- wp:group {"tagName":"main","style":{"spacing":{"margin":{"top":"0"},"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<main class="wp-block-group" style="margin-top:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">
<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|40","margin":{"bottom":"var:preset|spacing|50"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide" style="margin-bottom:var(--wp--preset--spacing--50)"><!-- wp:paragraph {"className":"is-style-engraved"} -->
<p class="is-style-engraved"><?php esc_html_e( 'Search', 'plastc' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:query-title {"type":"search","className":"is-style-display","fontSize":"headline"} /-->

<!-- wp:search {"label":<?php echo serialize_block_attributes( __( 'Search again', 'plastc' ) ); ?>,"placeholder":<?php echo serialize_block_attributes( __( 'Search posts', 'plastc' ) ); ?>,"width":420,"widthUnit":"px","buttonText":<?php echo serialize_block_attributes( __( 'Search', 'plastc' ) ); ?>,"buttonPosition":"button-inside"} /--></div>
<!-- /wp:group -->

<!-- wp:pattern {"slug":"plastc/hidden-post-log"} /-->
</main>
<!-- /wp:group -->

<!-- wp:template-part {"slug":"footer","tagName":"footer"} /-->
