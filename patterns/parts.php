<?php
/**
 * Title: Style guide
 * Slug: plastc/parts
 * Categories: plastc
 * Keywords: styles, components, kitchen sink
 * Description: Most block styles of the theme on one page: buttons, labels, headings, panels, columns, fields, lists, quotes and tables.
 *
 * @package Plastc
 * @since Plastc 1.0.0
 */

?>
<!-- wp:group {"align":"wide","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"blockGap":"0"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:heading {"className":"is-style-display","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|60"}}},"fontSize":"headline"} -->
<h2 class="wp-block-heading is-style-display has-headline-font-size" style="margin-bottom:var(--wp--preset--spacing--60)"><?php esc_html_e( 'Style guide', 'plastc' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:group {"className":"plastc-seam-top","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"blockGap":"var:preset|spacing|40"}},"layout":{"type":"default"}} -->
<div class="wp-block-group plastc-seam-top" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:paragraph {"className":"is-style-engraved"} -->
<p class="is-style-engraved"><?php esc_html_e( 'Buttons: default, signal, go, quiet, danger', 'plastc' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#"><?php esc_html_e( 'Default', 'plastc' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-signal"} -->
<div class="wp-block-button is-style-signal"><a class="wp-block-button__link wp-element-button" href="#"><?php esc_html_e( 'Signal', 'plastc' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-go"} -->
<div class="wp-block-button is-style-go"><a class="wp-block-button__link wp-element-button" href="#"><?php esc_html_e( 'Go', 'plastc' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-quiet"} -->
<div class="wp-block-button is-style-quiet"><a class="wp-block-button__link wp-element-button" href="#"><?php esc_html_e( 'Quiet', 'plastc' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-danger"} -->
<div class="wp-block-button is-style-danger"><a class="wp-block-button__link wp-element-button" href="#"><?php esc_html_e( 'Danger', 'plastc' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

<!-- wp:paragraph {"className":"is-style-hint"} -->
<p class="is-style-hint"><?php esc_html_e( 'The default is for most buttons. Signal is for the one main action on a page, Go for confirming, Quiet for secondary links and Danger for deleting.', 'plastc' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-hint"} -->
<p class="is-style-hint"><?php echo wp_kses_post( __( 'Keyboard keys are raised too: <kbd>⌘</kbd> <kbd>K</kbd>.', 'plastc' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"plastc-seam-top","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"blockGap":"var:preset|spacing|40"}},"layout":{"type":"default"}} -->
<div class="wp-block-group plastc-seam-top" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:paragraph {"className":"is-style-engraved"} -->
<p class="is-style-engraved"><?php esc_html_e( 'Labels: badges, tag, engraved, hint', 'plastc' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-badge"} -->
<p class="is-style-badge"><?php esc_html_e( 'Draft', 'plastc' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-badge-ok"} -->
<p class="is-style-badge-ok"><?php esc_html_e( 'Fired', 'plastc' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-badge-warn"} -->
<p class="is-style-badge-warn"><?php esc_html_e( 'Cooling', 'plastc' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-badge-danger"} -->
<p class="is-style-badge-danger"><?php esc_html_e( 'Stopped', 'plastc' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-badge-signal"} -->
<p class="is-style-badge-signal"><?php esc_html_e( 'New', 'plastc' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-tag"} -->
<p class="is-style-tag"><?php esc_html_e( 'Stoneware', 'plastc' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-tag"} -->
<p class="is-style-tag"><?php esc_html_e( 'Cone 6', 'plastc' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"is-style-engraved"} -->
<p class="is-style-engraved"><?php esc_html_e( 'Engraved label', 'plastc' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-hint"} -->
<p class="is-style-hint"><?php esc_html_e( 'A hint sits under a field or a figure and explains it.', 'plastc' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"plastc-seam-top","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"blockGap":"var:preset|spacing|40"}},"layout":{"type":"default"}} -->
<div class="wp-block-group plastc-seam-top" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:paragraph {"className":"is-style-engraved"} -->
<p class="is-style-engraved"><?php esc_html_e( 'Headings: display, engraved', 'plastc' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"className":"is-style-display","fontSize":"headline"} -->
<h3 class="wp-block-heading is-style-display has-headline-font-size"><?php esc_html_e( 'A display heading is tight and heavy.', 'plastc' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:heading {"level":3,"className":"is-style-engraved"} -->
<h3 class="wp-block-heading is-style-engraved"><?php esc_html_e( 'An engraved heading', 'plastc' ); ?></h3>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"plastc-seam-top","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"blockGap":"var:preset|spacing|40"}},"layout":{"type":"default"}} -->
<div class="wp-block-group plastc-seam-top" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:paragraph {"className":"is-style-engraved"} -->
<p class="is-style-engraved"><?php esc_html_e( 'Panels: panel, featured panel, well, LCD', 'plastc' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:columns {"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|40","left":"var:preset|spacing|40"}}}} -->
<div class="wp-block-columns"><!-- wp:column {"className":"is-style-panel"} -->
<div class="wp-block-column is-style-panel"><!-- wp:paragraph -->
<p><strong><?php esc_html_e( 'Panel', 'plastc' ); ?></strong></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"textColor":"ink-2","fontSize":"control"} -->
<p class="has-ink-2-color has-text-color has-control-font-size"><?php esc_html_e( 'An outlined box for text or other blocks.', 'plastc' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"className":"is-style-panel-featured"} -->
<div class="wp-block-column is-style-panel-featured"><!-- wp:paragraph -->
<p><strong><?php esc_html_e( 'Panel, featured', 'plastc' ); ?></strong></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"textColor":"ink-2","fontSize":"control"} -->
<p class="has-ink-2-color has-text-color has-control-font-size"><?php esc_html_e( 'The same box with a stronger outline, for the one to pick.', 'plastc' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"className":"is-style-well"} -->
<div class="wp-block-column is-style-well"><!-- wp:paragraph -->
<p><strong><?php esc_html_e( 'Well', 'plastc' ); ?></strong></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"textColor":"ink-2","fontSize":"control"} -->
<p class="has-ink-2-color has-text-color has-control-font-size"><?php esc_html_e( 'A recessed tray that holds other blocks.', 'plastc' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"className":"is-style-lcd"} -->
<div class="wp-block-column is-style-lcd"><!-- wp:paragraph {"className":"is-style-engraved"} -->
<p class="is-style-engraved"><?php esc_html_e( 'LCD', 'plastc' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"fontSize":"readout"} -->
<p class="has-readout-font-size"><?php esc_html_e( '1,184 °C', 'plastc' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:columns {"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|40","left":"var:preset|spacing|40"}}}} -->
<div class="wp-block-columns"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"is-style-alert","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-alert"><!-- wp:paragraph -->
<p><strong><?php esc_html_e( 'Alert', 'plastc' ); ?></strong></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'A box with a green dot, for good news.', 'plastc' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"is-style-alert-danger","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-alert-danger"><!-- wp:paragraph -->
<p><strong><?php esc_html_e( 'Alert, danger', 'plastc' ); ?></strong></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'The dot is red, for something that went wrong.', 'plastc' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"plastc-seam-top","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"blockGap":"var:preset|spacing|40"}},"layout":{"type":"default"}} -->
<div class="wp-block-group plastc-seam-top" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:paragraph {"className":"is-style-engraved"} -->
<p class="is-style-engraved"><?php esc_html_e( 'Columns: seams, bays', 'plastc' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:columns {"className":"is-style-seams"} -->
<div class="wp-block-columns is-style-seams"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Seams', 'plastc' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"ink-2"} -->
<p class="has-ink-2-color has-text-color"><?php esc_html_e( 'A fine line between the columns.', 'plastc' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Loading', 'plastc' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"ink-2"} -->
<p class="has-ink-2-color has-text-color"><?php esc_html_e( 'Tuesday and Friday, from 08:00.', 'plastc' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Collecting', 'plastc' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"ink-2"} -->
<p class="has-ink-2-color has-text-color"><?php esc_html_e( 'Any day the studio is open.', 'plastc' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:columns {"className":"is-style-bays"} -->
<div class="wp-block-columns is-style-bays"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Bays', 'plastc' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"ink-2"} -->
<p class="has-ink-2-color has-text-color"><?php esc_html_e( 'The same lines, with a frame around them.', 'plastc' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Kiln 1', 'plastc' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"ink-2"} -->
<p class="has-ink-2-color has-text-color"><?php esc_html_e( 'Bisque, cone 04.', 'plastc' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Kiln 2', 'plastc' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"ink-2"} -->
<p class="has-ink-2-color has-text-color"><?php esc_html_e( 'Glaze, cone 6.', 'plastc' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"plastc-seam-top","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"blockGap":"var:preset|spacing|40"}},"layout":{"type":"default"}} -->
<div class="wp-block-group plastc-seam-top" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:paragraph {"className":"is-style-engraved"} -->
<p class="is-style-engraved"><?php esc_html_e( 'Fields and code', 'plastc' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:columns {"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|40","left":"var:preset|spacing|40"}}}} -->
<div class="wp-block-columns"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:search {"label":<?php echo serialize_block_attributes( __( 'Search, button outside', 'plastc' ) ); ?>,"placeholder":<?php echo serialize_block_attributes( __( 'Type a word', 'plastc' ) ); ?>,"buttonText":<?php echo serialize_block_attributes( __( 'Search', 'plastc' ) ); ?>} /--></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:search {"label":<?php echo serialize_block_attributes( __( 'Search, button inside', 'plastc' ) ); ?>,"placeholder":<?php echo serialize_block_attributes( __( 'Type a word', 'plastc' ) ); ?>,"buttonText":<?php echo serialize_block_attributes( __( 'Search', 'plastc' ) ); ?>,"buttonPosition":"button-inside"} /--></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:code -->
<pre class="wp-block-code"><code>wp theme activate plastc</code></pre>
<!-- /wp:code -->

<!-- wp:paragraph -->
<p><?php echo wp_kses_post( __( 'Inline code such as <code>is-style-lcd</code> sits in a small recess.', 'plastc' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"plastc-seam-top","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"blockGap":"var:preset|spacing|40"}},"layout":{"type":"default"}} -->
<div class="wp-block-group plastc-seam-top" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:paragraph {"className":"is-style-engraved"} -->
<p class="is-style-engraved"><?php esc_html_e( 'Lists: check list, timeline, description list, name strip', 'plastc' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:columns {"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|60","left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:list {"className":"is-style-check-list"} -->
<ul class="wp-block-list is-style-check-list"><!-- wp:list-item -->
<li><?php esc_html_e( 'Raised means you can press it', 'plastc' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Recessed means it holds something', 'plastc' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'A fine line divides two sections', 'plastc' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:list {"className":"is-style-timeline"} -->
<ul class="wp-block-list is-style-timeline"><!-- wp:list-item -->
<li><?php echo wp_kses_post( __( '<strong>Unloaded</strong> <em>Thu, 09:10</em>', 'plastc' ) ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php echo wp_kses_post( __( '<strong>Cooling</strong> <em>Wed, 22:40</em>', 'plastc' ) ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php echo wp_kses_post( __( '<strong>Loaded</strong> <em>Tue, 17:30</em>', 'plastc' ) ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:list {"className":"is-style-desc-list"} -->
<ul class="wp-block-list is-style-desc-list"><!-- wp:list-item -->
<li><?php echo wp_kses_post( __( 'Kiln <strong>Kiln 2</strong>', 'plastc' ) ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php echo wp_kses_post( __( 'Cone <strong>6</strong>', 'plastc' ) ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php echo wp_kses_post( __( 'Shelf <strong>B2</strong>', 'plastc' ) ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:list {"className":"is-style-logo-strip"} -->
<ul class="wp-block-list is-style-logo-strip"><!-- wp:list-item -->
<li><?php esc_html_e( 'Northlight Clay', 'plastc' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Studio Fenn', 'plastc' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Low Tide Pottery', 'plastc' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Maru Works', 'plastc' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"plastc-seam-top","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"blockGap":"var:preset|spacing|40"}},"layout":{"type":"default"}} -->
<div class="wp-block-group plastc-seam-top" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:paragraph {"className":"is-style-engraved"} -->
<p class="is-style-engraved"><?php esc_html_e( 'Quotes: default, testimonial', 'plastc' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:columns {"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|60","left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:quote -->
<blockquote class="wp-block-quote"><!-- wp:paragraph -->
<p><?php esc_html_e( 'A quote in running text sits beside a fine line, a little larger than the words around it.', 'plastc' ); ?></p>
<!-- /wp:paragraph --><cite><?php esc_html_e( 'Default quote', 'plastc' ); ?></cite></blockquote>
<!-- /wp:quote --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:quote {"className":"is-style-testimonial"} -->
<blockquote class="wp-block-quote is-style-testimonial"><!-- wp:paragraph -->
<p><?php esc_html_e( 'A testimonial drops the line and lets the words carry it.', 'plastc' ); ?></p>
<!-- /wp:paragraph --><cite><?php esc_html_e( 'Testimonial quote', 'plastc' ); ?></cite></blockquote>
<!-- /wp:quote --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"plastc-seam-top","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"blockGap":"var:preset|spacing|40"}},"layout":{"type":"default"}} -->
<div class="wp-block-group plastc-seam-top" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:paragraph {"className":"is-style-engraved"} -->
<p class="is-style-engraved"><?php esc_html_e( 'Tables: default, stripes, compare', 'plastc' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:table -->
<figure class="wp-block-table"><table class="has-fixed-layout"><thead><tr><th><?php esc_html_e( 'Shelf', 'plastc' ); ?></th><th><?php esc_html_e( 'Maker', 'plastc' ); ?></th><th><?php esc_html_e( 'State', 'plastc' ); ?></th><th><?php esc_html_e( 'Collect', 'plastc' ); ?></th></tr></thead><tbody><tr><td><?php esc_html_e( 'A1', 'plastc' ); ?></td><td><?php esc_html_e( 'Ines Marlowe', 'plastc' ); ?></td><td><?php esc_html_e( 'Glaze fired', 'plastc' ); ?></td><td><?php esc_html_e( 'Thursday', 'plastc' ); ?></td></tr><tr><td><?php esc_html_e( 'A2', 'plastc' ); ?></td><td><?php esc_html_e( 'Studio Fenn', 'plastc' ); ?></td><td><?php esc_html_e( 'Cooling', 'plastc' ); ?></td><td><?php esc_html_e( 'Friday', 'plastc' ); ?></td></tr><tr><td><?php esc_html_e( 'B1', 'plastc' ); ?></td><td><?php esc_html_e( 'Tobias Reed', 'plastc' ); ?></td><td><?php esc_html_e( 'Cooling', 'plastc' ); ?></td><td><?php esc_html_e( 'Friday', 'plastc' ); ?></td></tr></tbody></table></figure>
<!-- /wp:table -->

<!-- wp:table {"className":"is-style-stripes"} -->
<figure class="wp-block-table is-style-stripes"><table class="has-fixed-layout"><thead><tr><th><?php esc_html_e( 'Shelf', 'plastc' ); ?></th><th><?php esc_html_e( 'Maker', 'plastc' ); ?></th><th><?php esc_html_e( 'State', 'plastc' ); ?></th><th><?php esc_html_e( 'Collect', 'plastc' ); ?></th></tr></thead><tbody><tr><td><?php esc_html_e( 'A1', 'plastc' ); ?></td><td><?php esc_html_e( 'Ines Marlowe', 'plastc' ); ?></td><td><?php esc_html_e( 'Glaze fired', 'plastc' ); ?></td><td><?php esc_html_e( 'Thursday', 'plastc' ); ?></td></tr><tr><td><?php esc_html_e( 'A2', 'plastc' ); ?></td><td><?php esc_html_e( 'Studio Fenn', 'plastc' ); ?></td><td><?php esc_html_e( 'Cooling', 'plastc' ); ?></td><td><?php esc_html_e( 'Friday', 'plastc' ); ?></td></tr><tr><td><?php esc_html_e( 'B1', 'plastc' ); ?></td><td><?php esc_html_e( 'Tobias Reed', 'plastc' ); ?></td><td><?php esc_html_e( 'Cooling', 'plastc' ); ?></td><td><?php esc_html_e( 'Friday', 'plastc' ); ?></td></tr></tbody></table></figure>
<!-- /wp:table -->

<!-- wp:table {"className":"is-style-compare"} -->
<figure class="wp-block-table is-style-compare"><table class="has-fixed-layout"><thead><tr><th><?php esc_html_e( 'Feature', 'plastc' ); ?></th><th><?php esc_html_e( 'Half shelf', 'plastc' ); ?></th><th><?php esc_html_e( 'Shelf', 'plastc' ); ?></th><th><?php esc_html_e( 'Whole kiln', 'plastc' ); ?></th></tr></thead><tbody><tr><td><?php esc_html_e( 'Tallest piece', 'plastc' ); ?></td><td><?php esc_html_e( '15 cm', 'plastc' ); ?></td><td><?php esc_html_e( '25 cm', 'plastc' ); ?></td><td><?php esc_html_e( '60 cm', 'plastc' ); ?></td></tr><tr><td><?php esc_html_e( 'Photo before firing', 'plastc' ); ?></td><td><?php esc_html_e( 'No', 'plastc' ); ?></td><td><?php esc_html_e( 'Yes', 'plastc' ); ?></td><td><?php esc_html_e( 'Yes', 'plastc' ); ?></td></tr></tbody></table></figure>
<!-- /wp:table --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"plastc-seam-top","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"blockGap":"var:preset|spacing|40"}},"layout":{"type":"default"}} -->
<div class="wp-block-group plastc-seam-top" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:paragraph {"className":"is-style-engraved"} -->
<p class="is-style-engraved"><?php esc_html_e( 'Details, as an accordion', 'plastc' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":"0"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:details -->
<details class="wp-block-details"><summary><?php esc_html_e( 'Does it need a script?', 'plastc' ); ?></summary><!-- wp:paragraph -->
<p><?php esc_html_e( 'No. It is the native details element, so it opens with a click, a tap or the keyboard.', 'plastc' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details"><summary><?php esc_html_e( 'Does the arrow turn?', 'plastc' ); ?></summary><!-- wp:paragraph -->
<p><?php esc_html_e( 'Yes, and it stays still for readers who ask for less motion.', 'plastc' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"plastc-seam-top","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"blockGap":"var:preset|spacing|40"}},"layout":{"type":"default"}} -->
<div class="wp-block-group plastc-seam-top" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:paragraph {"className":"is-style-engraved"} -->
<p class="is-style-engraved"><?php esc_html_e( 'Separator', 'plastc' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:separator -->
<hr class="wp-block-separator has-alpha-channel-opacity"/>
<!-- /wp:separator --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
