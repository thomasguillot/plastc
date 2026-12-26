<?php
/**
 * Title: Single Post
 * Slug: plastc/hidden-single
 * Template Types: single
 * Inserter: no
 * Description: A post: a wide panel with a label strip, the title and the picture in a well, then a narrow column to read, the comments, two keys to the posts next to it and more posts as a log.
 *
 * @package Plastc
 * @since Plastc 1.0.0
 */

?>
<!-- wp:template-part {"slug":"header","tagName":"header"} /-->

<!-- wp:group {"tagName":"main","style":{"spacing":{"margin":{"top":"0"},"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<main class="wp-block-group" style="margin-top:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">
<!-- wp:group {"align":"wide","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide"><!-- wp:breadcrumbs {"prefersTaxonomy":true,"showCurrentItem":false} /--></div>
<!-- /wp:group -->

<!-- wp:group {"align":"wide","className":"is-style-panel plastc-cover","style":{"spacing":{"margin":{"top":"var:preset|spacing|40"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide is-style-panel plastc-cover" style="margin-top:var(--wp--preset--spacing--40)"><!-- wp:group {"className":"plastc-label-strip","layout":{"type":"default"}} -->
<div class="wp-block-group plastc-label-strip"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|10"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-engraved"} -->
<p class="is-style-engraved"><?php esc_html_e( 'Published', 'plastc' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:post-date /--></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|10"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-engraved"} -->
<p class="is-style-engraved"><?php esc_html_e( 'Written by', 'plastc' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"plastc-byline","layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group plastc-byline"><!-- wp:avatar {"size":24} /-->

<!-- wp:post-author-name /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|10"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-engraved"} -->
<p class="is-style-engraved"><?php esc_html_e( 'Reading time', 'plastc' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:post-time-to-read /--></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|10"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-engraved"} -->
<p class="is-style-engraved"><?php esc_html_e( 'Filed under', 'plastc' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:post-terms {"term":"category","className":"is-style-tags"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"plastc-cover-face","layout":{"type":"default"}} -->
<div class="wp-block-group plastc-cover-face"><!-- wp:group {"className":"plastc-cover-title","layout":{"type":"default"}} -->
<div class="wp-block-group plastc-cover-title"><!-- wp:post-title {"level":1,"className":"is-style-display","fontSize":"headline"} /-->

<!-- wp:post-excerpt {"excerptLength":40,"showMoreOnNewLine":false,"className":"plastc-lead","textColor":"ink-2","fontSize":"lead"} /--></div>
<!-- /wp:group -->

<!-- wp:post-featured-image {"aspectRatio":"16/10"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:post-content {"align":"full","style":{"spacing":{"margin":{"top":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} /-->

<!-- wp:post-terms {"term":"post_tag","className":"is-style-tags","style":{"spacing":{"margin":{"top":"var:preset|spacing|60"}}}} /-->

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

<!-- wp:group {"tagName":"nav","align":"wide","className":"plastc-post-nav","style":{"spacing":{"margin":{"top":"var:preset|spacing|70"}}},"layout":{"type":"default"},"ariaLabel":<?php echo serialize_block_attributes( __( 'Adjacent posts', 'plastc' ) ); ?>} -->
<nav class="wp-block-group alignwide plastc-post-nav" style="margin-top:var(--wp--preset--spacing--70)" aria-label="<?php esc_attr_e( 'Adjacent posts', 'plastc' ); ?>"><!-- wp:post-navigation-link {"type":"previous","label":<?php echo serialize_block_attributes( __( 'Previous post', 'plastc' ) ); ?>,"showTitle":true,"linkLabel":true,"arrow":"arrow"} /-->

<!-- wp:post-navigation-link {"label":<?php echo serialize_block_attributes( __( 'Next post', 'plastc' ) ); ?>,"showTitle":true,"linkLabel":true,"arrow":"arrow"} /--></nav>
<!-- /wp:group -->

<!-- wp:group {"align":"wide","style":{"spacing":{"margin":{"top":"var:preset|spacing|60"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide" style="margin-top:var(--wp--preset--spacing--60)"><!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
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
<div class="wp-block-query"><!-- wp:post-template {"className":"plastc-log","layout":{"type":"default"}} -->
<!-- wp:pattern {"slug":"plastc/hidden-post-row"} /-->
<!-- /wp:post-template --></div>
<!-- /wp:query --></div>
<!-- /wp:group -->
</main>
<!-- /wp:group -->

<!-- wp:template-part {"slug":"footer","tagName":"footer"} /-->
