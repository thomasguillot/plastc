<?php
/**
 * Title: Front Page
 * Slug: plastc/hidden-front-page
 * Template Types: front-page
 * Inserter: no
 * Description: A static front page: the content alone, without the page title.
 *
 * @package Plastc
 * @since Plastc 1.0.0
 */

?>
<!-- wp:template-part {"slug":"header","tagName":"header"} /-->

<!-- wp:group {"tagName":"main","style":{"spacing":{"margin":{"top":"0"}}},"layout":{"type":"constrained"}} -->
<main class="wp-block-group" style="margin-top:0">
<!-- wp:post-content {"align":"full","className":"plastc-page-content","layout":{"type":"constrained"}} /-->
</main>
<!-- /wp:group -->

<!-- wp:template-part {"slug":"footer","tagName":"footer"} /-->
