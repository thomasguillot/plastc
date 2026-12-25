<?php
/**
 * Title: Post Cards
 * Slug: plastc/hidden-post-cards
 * Inserter: no
 * Description: The posts of the current query as post cards, three to a row, with a pager. On the first page of the blog the newest post leads at full width.
 *
 * @package Plastc
 * @since Plastc 1.0.0
 */

?>
<!-- wp:query {"query":{"perPage":10,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":true},"align":"wide","layout":{"type":"default"}} -->
<div class="wp-block-query alignwide"><!-- wp:post-template {"className":"plastc-posts","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"17rem"}} -->
<!-- wp:group {"className":"plastc-post-card","layout":{"type":"default"}} -->
<div class="wp-block-group plastc-post-card"><!-- wp:post-featured-image {"aspectRatio":"16/9"} /-->

<!-- wp:group {"className":"plastc-post-meta","layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group plastc-post-meta"><!-- wp:post-terms {"term":"category"} /-->

<!-- wp:post-date /-->

<!-- wp:post-time-to-read /--></div>
<!-- /wp:group -->

<!-- wp:post-title {"level":2,"isLink":true} /-->

<!-- wp:post-excerpt {"excerptLength":24} /-->

<!-- wp:group {"className":"plastc-byline","layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group plastc-byline"><!-- wp:avatar {"size":36} /-->

<!-- wp:post-author-name /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- /wp:post-template -->

<!-- wp:query-pagination {"paginationArrow":"arrow","style":{"spacing":{"margin":{"top":"var:preset|spacing|60"}}},"layout":{"type":"flex","justifyContent":"center"}} -->
<!-- wp:query-pagination-previous /-->

<!-- wp:query-pagination-numbers /-->

<!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination -->

<!-- wp:query-no-results -->
<!-- wp:group {"className":"is-style-alert","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-alert"><!-- wp:paragraph -->
<p><strong><?php esc_html_e( 'Nothing to show', 'plastc' ); ?></strong></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'No post matched. Try other words, or come back later.', 'plastc' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query -->
