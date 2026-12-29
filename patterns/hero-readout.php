<?php
/**
 * Title: Hero with a readout panel
 * Slug: plastc/hero-readout
 * Categories: plastc
 * Keywords: hero, banner, intro, readout
 * Description: A large headline, a line of text and two buttons, beside a panel with a small LCD readout and a short table. The news and the readings are made up: replace them with your own.
 *
 * @package Plastc
 * @since Plastc 1.0.0
 */

?>
<!-- wp:group {"align":"wide","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|60","left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center","width":"54%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:54%"><!-- wp:paragraph {"className":"is-style-badge-ok"} -->
<p class="is-style-badge-ok"><?php esc_html_e( 'Kiln 2 is back in service', 'plastc' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"className":"is-style-display","fontSize":"display"} -->
<h1 class="wp-block-heading is-style-display has-display-font-size"><?php esc_html_e( 'Fire your work without owning a kiln.', 'plastc' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"ink-2","fontSize":"lead"} -->
<p class="has-ink-2-color has-text-color has-lead-font-size"><?php esc_html_e( 'Book a shelf, drop your pieces off, and follow the firing from wherever you are. We load, fire and unload.', 'plastc' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"className":"plastc-buttons-xl","style":{"spacing":{"margin":{"top":"var:preset|spacing|60"}}}} -->
<div class="wp-block-buttons plastc-buttons-xl" style="margin-top:var(--wp--preset--spacing--60)"><!-- wp:button {"className":"is-style-signal"} -->
<div class="wp-block-button is-style-signal"><a class="wp-block-button__link wp-element-button" href="#"><?php esc_html_e( 'Book a shelf', 'plastc' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#"><?php esc_html_e( 'See the schedule', 'plastc' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

<!-- wp:paragraph {"className":"is-style-hint"} -->
<p class="is-style-hint"><?php esc_html_e( 'No membership. You pay for the shelf you use.', 'plastc' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:group {"className":"is-style-panel","style":{"spacing":{"padding":{"top":"16px","right":"16px","bottom":"8px","left":"16px"},"blockGap":"var:preset|spacing|40"}},"layout":{"type":"default"}} -->
<div class="wp-block-group is-style-panel" style="padding-top:16px;padding-right:16px;padding-bottom:8px;padding-left:16px"><!-- wp:group {"className":"is-style-lcd","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-lcd"><!-- wp:columns {"isStackedOnMobile":false,"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|30","left":"var:preset|spacing|30"}}}} -->
<div class="wp-block-columns is-not-stacked-on-mobile"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:paragraph {"className":"is-style-engraved"} -->
<p class="is-style-engraved"><?php esc_html_e( 'Kiln 2', 'plastc' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Cone 6', 'plastc' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:paragraph {"className":"is-style-engraved"} -->
<p class="is-style-engraved"><?php esc_html_e( 'Now', 'plastc' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( '1,184 °C', 'plastc' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:paragraph {"className":"is-style-engraved"} -->
<p class="is-style-engraved"><?php esc_html_e( 'Opens', 'plastc' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Thu 09:00', 'plastc' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:table -->
<figure class="wp-block-table"><table class="has-fixed-layout"><thead><tr><th><?php esc_html_e( 'Shelf', 'plastc' ); ?></th><th><?php esc_html_e( 'Maker', 'plastc' ); ?></th><th><?php esc_html_e( 'State', 'plastc' ); ?></th></tr></thead><tbody><tr><td><?php esc_html_e( 'A1', 'plastc' ); ?></td><td><?php esc_html_e( 'Ines Marlowe', 'plastc' ); ?></td><td><?php esc_html_e( 'Glaze fired', 'plastc' ); ?></td></tr><tr><td><?php esc_html_e( 'A2', 'plastc' ); ?></td><td><?php esc_html_e( 'Studio Ulvett', 'plastc' ); ?></td><td><?php esc_html_e( 'Cooling', 'plastc' ); ?></td></tr><tr><td><?php esc_html_e( 'B1', 'plastc' ); ?></td><td><?php esc_html_e( 'Tobias Reed', 'plastc' ); ?></td><td><?php esc_html_e( 'Cooling', 'plastc' ); ?></td></tr><tr><td><?php esc_html_e( 'B2', 'plastc' ); ?></td><td><?php esc_html_e( 'Free', 'plastc' ); ?></td><td><?php esc_html_e( 'Open to book', 'plastc' ); ?></td></tr></tbody></table></figure>
<!-- /wp:table --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
