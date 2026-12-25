<?php
/**
 * Title: Notices
 * Slug: plastc/notice
 * Categories: plastc
 * Keywords: alert, notice, banner
 * Description: Two alerts: something to know, and something that went wrong.
 *
 * @package Plastc
 * @since Plastc 1.0.0
 */

?>
<!-- wp:group {"align":"wide","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group"><!-- wp:group {"className":"is-style-alert","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-alert"><!-- wp:paragraph -->
<p><strong><?php esc_html_e( 'The studio is closed on the first Monday of each month', 'plastc' ); ?></strong></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Shelves booked for that day are fired on the Tuesday.', 'plastc' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-alert-danger","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-alert-danger"><!-- wp:paragraph -->
<p><strong><?php esc_html_e( 'Kiln 3 stopped during its last firing', 'plastc' ); ?></strong></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'The pieces are safe. We will fire them again this week, at no charge.', 'plastc' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
