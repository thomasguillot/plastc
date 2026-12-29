<?php
/**
 * Title: Plans
 * Slug: plastc/plans
 * Categories: plastc
 * Keywords: pricing, plans, price
 * Description: Three plans side by side in one panel, each with its price in a readout. The recommended one has a green dot and an orange button. The prices and terms are made up: replace them with your own.
 *
 * @package Plastc
 * @since Plastc 1.0.0
 */

?>
<!-- wp:group {"align":"wide","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:heading {"className":"is-style-display","fontSize":"headline"} -->
<h2 class="wp-block-heading is-style-display has-headline-font-size"><?php esc_html_e( 'Pay for the shelf you use', 'plastc' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"ink-2","fontSize":"lead"} -->
<p class="has-ink-2-color has-text-color has-lead-font-size"><?php esc_html_e( 'Every shelf is loaded, fired and unloaded for you. Take one, or keep a kiln to yourself for the day.', 'plastc' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:columns {"className":"is-style-bays","style":{"spacing":{"margin":{"top":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns is-style-bays" style="margin-top:var(--wp--preset--spacing--60)"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|10"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":3,"fontSize":"lead"} -->
<h3 class="wp-block-heading has-lead-font-size"><?php esc_html_e( 'Half shelf', 'plastc' ); ?></h3>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"is-style-hint"} -->
<p class="is-style-hint"><?php esc_html_e( 'For a few test pieces.', 'plastc' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-lcd","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-lcd"><!-- wp:paragraph {"className":"plastc-price","fontSize":"price"} -->
<p class="plastc-price has-price-font-size"><?php esc_html_e( '$11', 'plastc' ); ?> <span class="plastc-price-unit"><?php esc_html_e( '/ firing', 'plastc' ); ?></span></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:list {"className":"is-style-check-list"} -->
<ul class="wp-block-list is-style-check-list"><!-- wp:list-item -->
<li><?php esc_html_e( '20 × 40 cm, up to 15 cm tall', 'plastc' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Bisque or glaze', 'plastc' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Collect within a week', 'plastc' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"style":{"dimensions":{"width":"100%"}}} -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#"><?php esc_html_e( 'Book a half shelf', 'plastc' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|10"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":3,"fontSize":"lead"} -->
<h3 class="wp-block-heading has-lead-font-size"><?php esc_html_e( 'Shelf', 'plastc' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"is-style-badge-ok"} -->
<p class="is-style-badge-ok"><?php esc_html_e( 'Most booked', 'plastc' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"is-style-hint"} -->
<p class="is-style-hint"><?php esc_html_e( 'For a regular batch.', 'plastc' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-lcd","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-lcd"><!-- wp:paragraph {"className":"plastc-price","fontSize":"price"} -->
<p class="plastc-price has-price-font-size"><?php esc_html_e( '$18', 'plastc' ); ?> <span class="plastc-price-unit"><?php esc_html_e( '/ firing', 'plastc' ); ?></span></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:list {"className":"is-style-check-list"} -->
<ul class="wp-block-list is-style-check-list"><!-- wp:list-item -->
<li><?php esc_html_e( '40 × 40 cm, up to 25 cm tall', 'plastc' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Bisque or glaze', 'plastc' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'A photo before the door closes', 'plastc' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Collect within two weeks', 'plastc' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"style":{"dimensions":{"width":"100%"}},"className":"is-style-signal"} -->
<div class="wp-block-button is-style-signal"><a class="wp-block-button__link wp-element-button" href="#"><?php esc_html_e( 'Book a shelf', 'plastc' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|10"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":3,"fontSize":"lead"} -->
<h3 class="wp-block-heading has-lead-font-size"><?php esc_html_e( 'Whole kiln', 'plastc' ); ?></h3>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"is-style-hint"} -->
<p class="is-style-hint"><?php esc_html_e( 'For a studio or a class.', 'plastc' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-lcd","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-lcd"><!-- wp:paragraph {"className":"plastc-price","fontSize":"price"} -->
<p class="plastc-price has-price-font-size"><?php esc_html_e( '$140', 'plastc' ); ?> <span class="plastc-price-unit"><?php esc_html_e( '/ firing', 'plastc' ); ?></span></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:list {"className":"is-style-check-list"} -->
<ul class="wp-block-list is-style-check-list"><!-- wp:list-item -->
<li><?php esc_html_e( 'Six shelves, any layout', 'plastc' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Your own program', 'plastc' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Loading with you in the room', 'plastc' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Same-week slots', 'plastc' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"style":{"dimensions":{"width":"100%"}}} -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#"><?php esc_html_e( 'Book the kiln', 'plastc' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:paragraph {"className":"is-style-hint"} -->
<p class="is-style-hint"><?php esc_html_e( 'Prices include the firing and the electricity. Glazes are not supplied.', 'plastc' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
