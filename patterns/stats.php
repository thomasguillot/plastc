<?php
/**
 * Title: Readout panel
 * Slug: plastc/stats
 * Categories: plastc
 * Keywords: stats, readout, dashboard
 * Description: A panel of key figures as LCD readouts, with the table they summarise.
 *
 * @package Plastc
 * @since Plastc 1.0.0
 */

?>
<!-- wp:group {"align":"wide","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:group {"className":"is-style-panel","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"default"}} -->
<div class="wp-block-group is-style-panel"><!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group"><!-- wp:heading {"fontSize":"lead"} -->
<h2 class="wp-block-heading has-lead-font-size"><?php esc_html_e( 'This month in the kiln room', 'plastc' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"is-style-badge-ok"} -->
<p class="is-style-badge-ok"><?php esc_html_e( 'All kilns running', 'plastc' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:columns {"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|30","left":"var:preset|spacing|30"}}}} -->
<div class="wp-block-columns"><!-- wp:column {"className":"is-style-lcd"} -->
<div class="wp-block-column is-style-lcd"><!-- wp:paragraph {"className":"is-style-engraved"} -->
<p class="is-style-engraved"><?php esc_html_e( 'Firings', 'plastc' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"fontSize":"readout"} -->
<p class="has-readout-font-size"><?php esc_html_e( '38', 'plastc' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"className":"is-style-lcd"} -->
<div class="wp-block-column is-style-lcd"><!-- wp:paragraph {"className":"is-style-engraved"} -->
<p class="is-style-engraved"><?php esc_html_e( 'Shelves', 'plastc' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"fontSize":"readout"} -->
<p class="has-readout-font-size"><?php esc_html_e( '196', 'plastc' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"className":"is-style-lcd"} -->
<div class="wp-block-column is-style-lcd"><!-- wp:paragraph {"className":"is-style-engraved"} -->
<p class="is-style-engraved"><?php esc_html_e( 'Peak', 'plastc' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"fontSize":"readout"} -->
<p class="has-readout-font-size"><?php esc_html_e( '1,240 °C', 'plastc' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"className":"is-style-lcd"} -->
<div class="wp-block-column is-style-lcd"><!-- wp:paragraph {"className":"is-style-engraved"} -->
<p class="is-style-engraved"><?php esc_html_e( 'Losses', 'plastc' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"fontSize":"readout"} -->
<p class="has-readout-font-size"><?php esc_html_e( '0.8 %', 'plastc' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:table -->
<figure class="wp-block-table"><table class="has-fixed-layout"><thead><tr><th><?php esc_html_e( 'Kiln', 'plastc' ); ?></th><th><?php esc_html_e( 'Programme', 'plastc' ); ?></th><th><?php esc_html_e( 'Firings', 'plastc' ); ?></th><th><?php esc_html_e( 'Next free', 'plastc' ); ?></th></tr></thead><tbody><tr><td><?php esc_html_e( 'Kiln 1', 'plastc' ); ?></td><td><?php esc_html_e( 'Bisque, cone 04', 'plastc' ); ?></td><td><?php esc_html_e( '14', 'plastc' ); ?></td><td><?php esc_html_e( 'Monday', 'plastc' ); ?></td></tr><tr><td><?php esc_html_e( 'Kiln 2', 'plastc' ); ?></td><td><?php esc_html_e( 'Glaze, cone 6', 'plastc' ); ?></td><td><?php esc_html_e( '17', 'plastc' ); ?></td><td><?php esc_html_e( 'Thursday', 'plastc' ); ?></td></tr><tr><td><?php esc_html_e( 'Kiln 3', 'plastc' ); ?></td><td><?php esc_html_e( 'Glaze, cone 10', 'plastc' ); ?></td><td><?php esc_html_e( '7', 'plastc' ); ?></td><td><?php esc_html_e( 'In two weeks', 'plastc' ); ?></td></tr></tbody><tfoot><tr><td><?php esc_html_e( 'All kilns', 'plastc' ); ?></td><td><?php esc_html_e( '', 'plastc' ); ?></td><td><?php esc_html_e( '38', 'plastc' ); ?></td><td><?php esc_html_e( '', 'plastc' ); ?></td></tr></tfoot></table></figure>
<!-- /wp:table --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
