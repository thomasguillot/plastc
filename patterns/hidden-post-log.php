<?php
/**
 * Title: Post Log
 * Slug: plastc/hidden-post-log
 * Inserter: no
 * Description: The posts of the current page as rows parted by seams, then a readout of how many there are and the page keys.
 *
 * @package Plastc
 * @since Plastc 1.0.0
 */

?>
<!-- wp:query {"query":{"perPage":10,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":true},"align":"wide","layout":{"type":"default"}} -->
<div class="wp-block-query alignwide"><!-- wp:post-template {"className":"plastc-log","layout":{"type":"default"}} -->
<!-- wp:pattern {"slug":"plastc/hidden-post-row"} /-->
<!-- /wp:post-template -->

<!-- wp:group {"className":"plastc-pager","style":{"spacing":{"margin":{"top":"var:preset|spacing|50"}}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group plastc-pager" style="margin-top:var(--wp--preset--spacing--50)"><!-- wp:group {"className":"is-style-lcd","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-lcd"><!-- wp:query-total {"displayType":"range-display"} /--></div>
<!-- /wp:group -->

<!-- wp:query-pagination {"paginationArrow":"arrow","layout":{"type":"flex","justifyContent":"right"}} -->
<!-- wp:query-pagination-previous /-->

<!-- wp:query-pagination-numbers /-->

<!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination --></div>
<!-- /wp:group -->

<!-- wp:query-no-results -->
<!-- wp:group {"className":"is-style-panel","style":{"spacing":{"blockGap":"var:preset|spacing|10"}},"layout":{"type":"default"}} -->
<div class="wp-block-group is-style-panel"><!-- wp:paragraph -->
<p><strong><?php esc_html_e( 'Nothing to show', 'plastc' ); ?></strong></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"plastc/empty-log-text"}}}} -->
<p><?php esc_html_e( 'There are no posts here yet.', 'plastc' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query -->
