<?php
/**
 * Title: Compare table
 * Slug: plastc/compare
 * Categories: plastc
 * Keywords: compare, table, pricing
 * Description: A large heading over a table that sets the choices side by side. What is in the table is made up: replace it with your own.
 *
 * @package Plastc
 * @since Plastc 1.0.0
 */

?>
<!-- wp:group {"align":"wide","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:heading {"className":"is-style-display","fontSize":"headline"} -->
<h2 class="wp-block-heading is-style-display has-headline-font-size"><?php esc_html_e( 'Compare the shelves', 'plastc' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"ink-2","fontSize":"lead"} -->
<p class="has-ink-2-color has-text-color has-lead-font-size"><?php esc_html_e( 'All three include loading, firing and unloading. The table shows what changes with the size.', 'plastc' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"margin":{"top":"var:preset|spacing|60"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group" style="margin-top:var(--wp--preset--spacing--60)"><!-- wp:table {"className":"is-style-compare"} -->
<figure class="wp-block-table is-style-compare"><table class="has-fixed-layout"><thead><tr><th><?php esc_html_e( 'Feature', 'plastc' ); ?></th><th><?php esc_html_e( 'Half shelf', 'plastc' ); ?></th><th><?php esc_html_e( 'Shelf', 'plastc' ); ?></th><th><?php esc_html_e( 'Whole kiln', 'plastc' ); ?></th></tr></thead><tbody><tr><td><?php esc_html_e( 'Footprint', 'plastc' ); ?></td><td><?php esc_html_e( '20 × 40 cm', 'plastc' ); ?></td><td><?php esc_html_e( '40 × 40 cm', 'plastc' ); ?></td><td><?php esc_html_e( 'Six shelves', 'plastc' ); ?></td></tr><tr><td><?php esc_html_e( 'Tallest piece', 'plastc' ); ?></td><td><?php esc_html_e( '15 cm', 'plastc' ); ?></td><td><?php esc_html_e( '25 cm', 'plastc' ); ?></td><td><?php esc_html_e( '60 cm', 'plastc' ); ?></td></tr><tr><td><?php esc_html_e( 'Loading and unloading', 'plastc' ); ?></td><td><?php esc_html_e( 'Yes', 'plastc' ); ?></td><td><?php esc_html_e( 'Yes', 'plastc' ); ?></td><td><?php esc_html_e( 'Yes', 'plastc' ); ?></td></tr><tr><td><?php esc_html_e( 'Photo before firing', 'plastc' ); ?></td><td><?php esc_html_e( 'No', 'plastc' ); ?></td><td><?php esc_html_e( 'Yes', 'plastc' ); ?></td><td><?php esc_html_e( 'Yes', 'plastc' ); ?></td></tr><tr><td><?php esc_html_e( 'Your own program', 'plastc' ); ?></td><td><?php esc_html_e( 'No', 'plastc' ); ?></td><td><?php esc_html_e( 'No', 'plastc' ); ?></td><td><?php esc_html_e( 'Yes', 'plastc' ); ?></td></tr><tr><td><?php esc_html_e( 'Storage after firing', 'plastc' ); ?></td><td><?php esc_html_e( 'One week', 'plastc' ); ?></td><td><?php esc_html_e( 'Two weeks', 'plastc' ); ?></td><td><?php esc_html_e( 'Two weeks', 'plastc' ); ?></td></tr></tbody></table></figure>
<!-- /wp:table --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
