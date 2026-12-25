<?php
/**
 * Title: Feature rows
 * Slug: plastc/feature-rows
 * Categories: plastc
 * Keywords: features, timeline, check list
 * Description: A display heading, then rows parted by seams: a claim on the left, a panel that shows it on the right.
 *
 * @package Plastc
 * @since Plastc 0.1.0
 */

?>
<!-- wp:group {"align":"wide","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"},"blockGap":"0"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:heading {"className":"is-style-display","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|60"}}},"fontSize":"headline"} -->
<h2 class="wp-block-heading is-style-display has-headline-font-size" style="margin-bottom:var(--wp--preset--spacing--60)"><?php esc_html_e( 'Three things, done properly.', 'plastc' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:group {"className":"plastc-seam-top","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group plastc-seam-top" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:columns {"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|60","left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3,"fontSize":"subhead"} -->
<h3 class="wp-block-heading has-subhead-font-size"><?php esc_html_e( 'Every firing leaves a log', 'plastc' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"spacing":{"margin":{"top":"16px"}}},"textColor":"ink-2","fontSize":"lead"} -->
<p class="has-ink-2-color has-text-color has-lead-font-size" style="margin-top:16px"><?php esc_html_e( 'Each stage is written down as it happens, so you know when your work went in and when it is cool enough to collect.', 'plastc' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"is-style-panel","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-panel"><!-- wp:list {"className":"is-style-timeline"} -->
<ul class="wp-block-list is-style-timeline"><!-- wp:list-item -->
<li><?php echo wp_kses_post( __( '<strong>Unloaded</strong>, ready to collect <em>Thu, 09:10</em>', 'plastc' ) ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php echo wp_kses_post( __( '<strong>Cooling</strong> below 200 °C <em>Wed, 22:40</em>', 'plastc' ) ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php echo wp_kses_post( __( '<strong>Peak reached</strong> at 1,222 °C <em>Wed, 14:05</em>', 'plastc' ) ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php echo wp_kses_post( __( '<strong>Loaded</strong> by Hana <em>Tue, 17:30</em>', 'plastc' ) ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"plastc-seam-top","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group plastc-seam-top" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:columns {"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|60","left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3,"fontSize":"subhead"} -->
<h3 class="wp-block-heading has-subhead-font-size"><?php esc_html_e( 'A shelf comes with the work around it', 'plastc' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"spacing":{"margin":{"top":"16px"}}},"textColor":"ink-2","fontSize":"lead"} -->
<p class="has-ink-2-color has-text-color has-lead-font-size" style="margin-top:16px"><?php esc_html_e( 'The price of a shelf covers what a firing needs. Nothing is added at the counter.', 'plastc' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"is-style-panel","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-panel"><!-- wp:list {"className":"is-style-check-list"} -->
<ul class="wp-block-list is-style-check-list"><!-- wp:list-item -->
<li><?php esc_html_e( 'Kiln wash and shelf furniture', 'plastc' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Loading and unloading by the studio', 'plastc' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Cone packs on every level', 'plastc' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'A photo of your shelf before the door closes', 'plastc' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"plastc-seam-top","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group plastc-seam-top" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:columns {"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|60","left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3,"fontSize":"subhead"} -->
<h3 class="wp-block-heading has-subhead-font-size"><?php esc_html_e( 'You know what you booked', 'plastc' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"spacing":{"margin":{"top":"16px"}}},"textColor":"ink-2","fontSize":"lead"} -->
<p class="has-ink-2-color has-text-color has-lead-font-size" style="margin-top:16px"><?php esc_html_e( 'The booking says what will happen to your pieces, in the words you would use yourself.', 'plastc' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"is-style-panel","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-panel"><!-- wp:list {"className":"is-style-desc-list"} -->
<ul class="wp-block-list is-style-desc-list"><!-- wp:list-item -->
<li><?php echo wp_kses_post( __( 'Kiln <strong>Kiln 2, front loader</strong>', 'plastc' ) ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php echo wp_kses_post( __( 'Programme <strong>Cone 6, slow cool</strong>', 'plastc' ) ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php echo wp_kses_post( __( 'Shelf <strong>B2, 40 × 40 cm</strong>', 'plastc' ) ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php echo wp_kses_post( __( 'Collect from <strong>Thursday, 09:00</strong>', 'plastc' ) ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
