<?php
/**
 * Title: Page
 * Slug: plastc/hidden-page
 * Template Types: page
 * Inserter: no
 * Description: A page: a display title at the wide width, then the content.
 *
 * @package Plastc
 * @since Plastc 1.0.0
 */

?>
<!-- wp:template-part {"slug":"header","tagName":"header"} /-->

<!-- wp:group {"tagName":"main","style":{"spacing":{"margin":{"top":"0"},"padding":{"top":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<main class="wp-block-group" style="margin-top:0;padding-top:var(--wp--preset--spacing--60)">
<!-- wp:post-title {"level":1,"align":"wide","className":"is-style-display","fontSize":"headline"} /-->

<!-- wp:post-content {"align":"full","className":"plastc-page-content","layout":{"type":"constrained"}} /-->
</main>
<!-- /wp:group -->

<!-- wp:template-part {"slug":"footer","tagName":"footer"} /-->
