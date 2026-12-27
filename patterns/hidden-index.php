<?php
/**
 * Title: Blog
 * Slug: plastc/hidden-index
 * Template Types: index, home
 * Inserter: no
 * Description: The posts page: its title, a row of the most used categories and a search field, then the newest post in a large panel and the others as a log.
 *
 * @package Plastc
 * @since Plastc 1.0.0
 */

?>
<!-- wp:template-part {"slug":"header","tagName":"header"} /-->

<!-- wp:group {"tagName":"main","style":{"spacing":{"margin":{"top":"0"},"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<main class="wp-block-group" style="margin-top:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">
<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|40","margin":{"bottom":"var:preset|spacing|50"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide" style="margin-bottom:var(--wp--preset--spacing--50)"><!-- wp:heading {"level":1,"metadata":{"bindings":{"content":{"source":"plastc/posts-page-title"}}},"className":"is-style-display","fontSize":"headline"} -->
<h1 class="wp-block-heading is-style-display has-headline-font-size"><?php echo esc_html_x( 'Blog', 'Title of the posts page', 'plastc' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:group {"className":"plastc-log-controls","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group plastc-log-controls"><!-- wp:group {"tagName":"nav","className":"plastc-channels","layout":{"type":"flex","flexWrap":"wrap"},"ariaLabel":<?php echo serialize_block_attributes( __( 'Categories', 'plastc' ) ); ?>} -->
<nav class="wp-block-group plastc-channels" aria-label="<?php esc_attr_e( 'Categories', 'plastc' ); ?>"><!-- wp:paragraph {"className":"plastc-all-posts"} -->
<p class="plastc-all-posts"><a href="<?php echo esc_url( get_post_type_archive_link( 'post' ) ); ?>" aria-current="page"><?php echo esc_html_x( 'All', 'Link to every post, first in the row of categories', 'plastc' ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:terms-query {"termQuery":{"perPage":10,"taxonomy":"category","order":"desc","orderBy":"count","include":[],"hideEmpty":true,"showNested":true,"inherit":false}} -->
<div class="wp-block-terms-query"><!-- wp:term-template -->
<!-- wp:term-name {"isLink":true} /-->
<!-- /wp:term-template --></div>
<!-- /wp:terms-query --></nav>
<!-- /wp:group -->

<!-- wp:search {"label":<?php echo serialize_block_attributes( __( 'Search', 'plastc' ) ); ?>,"showLabel":false,"placeholder":<?php echo serialize_block_attributes( __( 'Search', 'plastc' ) ); ?>,"width":288,"widthUnit":"px","buttonText":<?php echo serialize_block_attributes( __( 'Search', 'plastc' ) ); ?>,"buttonPosition":"button-inside"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:pattern {"slug":"plastc/hidden-post-log"} /-->
</main>
<!-- /wp:group -->

<!-- wp:template-part {"slug":"footer","tagName":"footer"} /-->
