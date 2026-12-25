<?php
/**
 * Title: Blog
 * Slug: plastc/hidden-index
 * Template Types: index, home
 * Inserter: no
 * Description: The blog: a display title with the tagline as its lead, a search field, then the post cards.
 *
 * @package Plastc
 * @since Plastc 1.0.0
 */

?>
<!-- wp:template-part {"slug":"header","tagName":"header"} /-->

<!-- wp:group {"tagName":"main","style":{"spacing":{"margin":{"top":"0"},"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<main class="wp-block-group" style="margin-top:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">
<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|40","margin":{"bottom":"var:preset|spacing|60"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide" style="margin-bottom:var(--wp--preset--spacing--60)"><!-- wp:heading {"level":1,"metadata":{"bindings":{"content":{"source":"plastc/posts-page-title"}}},"className":"is-style-display","fontSize":"headline"} -->
<h1 class="wp-block-heading is-style-display has-headline-font-size"><?php echo esc_html_x( 'Blog', 'Title of the posts page', 'plastc' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
<div class="wp-block-group"><!-- wp:site-tagline {"textColor":"ink-2","fontSize":"lead","style":{"layout":{"selfStretch":"fixed","flexSize":"30em"}}} /-->

<!-- wp:search {"label":"<?php esc_attr_e( 'Search posts', 'plastc' ); ?>","showLabel":false,"placeholder":"<?php esc_attr_e( 'Search posts', 'plastc' ); ?>","width":288,"widthUnit":"px","buttonText":"<?php esc_attr_e( 'Search', 'plastc' ); ?>","buttonPosition":"button-inside"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:pattern {"slug":"plastc/hidden-post-cards"} /-->
</main>
<!-- /wp:group -->

<!-- wp:template-part {"slug":"footer","tagName":"footer"} /-->
