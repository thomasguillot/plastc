<?php
/**
 * Title: Logo strip
 * Slug: plastc/logo-strip
 * Categories: plastc
 * Keywords: logos, clients
 * Description: A row of names between two seams, under an engraved line.
 *
 * @package Plastc
 * @since Plastc 0.1.0
 */

?>
<!-- wp:group {"align":"wide","className":"plastc-seam-block","style":{"spacing":{"padding":{"top":"32px","bottom":"32px"},"blockGap":"24px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide plastc-seam-block" style="padding-top:32px;padding-bottom:32px"><!-- wp:paragraph {"className":"is-style-engraved","style":{"typography":{"textAlign":"center"}}} -->
<p class="has-text-align-center is-style-engraved"><?php esc_html_e( 'Studios that fire with us', 'plastc' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"is-style-logo-strip"} -->
<ul class="wp-block-list is-style-logo-strip"><!-- wp:list-item -->
<li>Northlight Clay</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Studio Fenn</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Halden &amp; Rye</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Low Tide Pottery</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Maru Works</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Atelier Ostra</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group -->
