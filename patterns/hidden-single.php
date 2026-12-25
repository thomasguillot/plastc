<?php
/**
 * Title: Single Post
 * Slug: plastc/hidden-single
 * Template Types: single
 * Inserter: no
 * Description: An article: breadcrumbs, a display title, the excerpt as lead and a byline above a seam, the content as prose, tags, links to the posts either side, then more posts as post cards and the comments.
 *
 * @package Plastc
 * @since Plastc 1.0.0
 */

?>
<!-- wp:template-part {"slug":"header","tagName":"header"} /-->

<!-- wp:group {"tagName":"main","style":{"spacing":{"margin":{"top":"0"},"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<main class="wp-block-group" style="margin-top:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">
<!-- wp:group {"style":{"spacing":{"blockGap":"0"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:breadcrumbs {"prefersTaxonomy":true,"showCurrentItem":false} /-->

<!-- wp:post-title {"level":1,"className":"is-style-display","style":{"spacing":{"margin":{"top":"var:preset|spacing|40"}}},"fontSize":"headline"} /-->

<!-- wp:post-excerpt {"excerptLength":40,"showMoreOnNewLine":false,"style":{"spacing":{"margin":{"top":"var:preset|spacing|40"}}},"textColor":"ink-2","fontSize":"lead"} /-->

<!-- wp:group {"className":"plastc-byline plastc-seam-bottom","style":{"spacing":{"margin":{"top":"var:preset|spacing|50"},"padding":{"bottom":"var:preset|spacing|50"}}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group plastc-byline plastc-seam-bottom" style="margin-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50)"><!-- wp:avatar {"size":36} /-->

<!-- wp:group {"style":{"spacing":{"blockGap":"0"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:post-author-name /-->

<!-- wp:group {"className":"plastc-post-meta","layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group plastc-post-meta"><!-- wp:post-terms {"term":"category"} /-->

<!-- wp:post-date /-->

<!-- wp:post-time-to-read /--></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:post-featured-image {"aspectRatio":"16/9","style":{"spacing":{"margin":{"top":"var:preset|spacing|60"}}}} /-->

<!-- wp:post-content {"align":"full","style":{"spacing":{"margin":{"top":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} /-->

<!-- wp:post-terms {"term":"post_tag","className":"is-style-tags","style":{"spacing":{"margin":{"top":"var:preset|spacing|60"}}}} /-->

<!-- wp:group {"tagName":"nav","className":"plastc-post-nav","style":{"spacing":{"margin":{"top":"var:preset|spacing|60"}}},"layout":{"type":"default"},"ariaLabel":"<?php esc_attr_e( 'Adjacent posts', 'plastc' ); ?>"} -->
<nav class="wp-block-group plastc-post-nav" style="margin-top:var(--wp--preset--spacing--60)" aria-label="<?php esc_attr_e( 'Adjacent posts', 'plastc' ); ?>"><!-- wp:post-navigation-link {"type":"previous","label":"<?php esc_attr_e( 'Previous post', 'plastc' ); ?>","showTitle":true,"linkLabel":true} /-->

<!-- wp:post-navigation-link {"label":"<?php esc_attr_e( 'Next post', 'plastc' ); ?>","showTitle":true,"linkLabel":true} /--></nav>
<!-- /wp:group -->

<!-- wp:group {"align":"wide","className":"plastc-seam-top","style":{"spacing":{"margin":{"top":"var:preset|spacing|60"},"padding":{"top":"var:preset|spacing|60"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide plastc-seam-top" style="margin-top:var(--wp--preset--spacing--60);padding-top:var(--wp--preset--spacing--60)"><!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'More posts', 'plastc' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( get_post_type_archive_link( 'post' ) ); ?>"><?php esc_html_e( 'All posts', 'plastc' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:query {"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"exclude","inherit":false,"excludeCurrent":true},"layout":{"type":"default"}} -->
<div class="wp-block-query"><!-- wp:post-template {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"17rem"}} -->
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
<!-- /wp:post-template --></div>
<!-- /wp:query --></div>
<!-- /wp:group -->

<!-- wp:comments {"style":{"spacing":{"margin":{"top":"var:preset|spacing|70"}}}} -->
<div class="wp-block-comments" style="margin-top:var(--wp--preset--spacing--70)"><!-- wp:comments-title {"level":2} /-->

<!-- wp:comment-template -->
<!-- wp:group {"className":"is-style-panel","style":{"spacing":{"padding":{"top":"16px","bottom":"16px","left":"16px","right":"16px"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group is-style-panel" style="padding-top:16px;padding-right:16px;padding-bottom:16px;padding-left:16px"><!-- wp:group {"className":"plastc-byline","layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group plastc-byline"><!-- wp:avatar {"size":36} /-->

<!-- wp:group {"style":{"spacing":{"blockGap":"0"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:comment-author-name /-->

<!-- wp:comment-date /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:comment-content /-->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group"><!-- wp:comment-reply-link /-->

<!-- wp:comment-edit-link /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- /wp:comment-template -->

<!-- wp:comments-pagination -->
<!-- wp:comments-pagination-previous /-->

<!-- wp:comments-pagination-next /-->
<!-- /wp:comments-pagination -->

<!-- wp:post-comments-form /--></div>
<!-- /wp:comments -->
</main>
<!-- /wp:group -->

<!-- wp:template-part {"slug":"footer","tagName":"footer"} /-->
