<?php
/**
 * Title: Quotes
 * Slug: plastc/quotes
 * Categories: plastc
 * Keywords: testimonials, quotes, reviews
 * Description: Three short quotes in a row, divided by fine lines. The quotes and the people are made up: replace them with your own.
 *
 * @package Plastc
 * @since Plastc 1.0.0
 */

?>
<!-- wp:group {"align":"wide","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:columns {"className":"is-style-seams"} -->
<div class="wp-block-columns is-style-seams"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:quote {"className":"is-style-testimonial"} -->
<blockquote class="wp-block-quote is-style-testimonial"><!-- wp:paragraph -->
<p><?php esc_html_e( 'I stopped planning my week around a kiln I could not afford. I throw, I drop off, I collect.', 'plastc' ); ?></p>
<!-- /wp:paragraph --><cite><?php esc_html_e( 'Ines Marlowe, potter', 'plastc' ); ?></cite></blockquote>
<!-- /wp:quote --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:quote {"className":"is-style-testimonial"} -->
<blockquote class="wp-block-quote is-style-testimonial"><!-- wp:paragraph -->
<p><?php esc_html_e( 'The log is the part I did not know I needed. When a glaze misbehaves, I can see what the kiln did.', 'plastc' ); ?></p>
<!-- /wp:paragraph --><cite><?php esc_html_e( 'Tobias Reed, Studio Ulvett', 'plastc' ); ?></cite></blockquote>
<!-- /wp:quote --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:quote {"className":"is-style-testimonial"} -->
<blockquote class="wp-block-quote is-style-testimonial"><!-- wp:paragraph -->
<p><?php esc_html_e( 'Our evening class fires together now. One booking, six shelves, and everyone gets a photo.', 'plastc' ); ?></p>
<!-- /wp:paragraph --><cite><?php esc_html_e( 'Hana Okafor, teacher', 'plastc' ); ?></cite></blockquote>
<!-- /wp:quote --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
