<?php
/**
 * Title: Post Row
 * Slug: plastc/hidden-post-row
 * Inserter: no
 * Description: What a log of posts repeats: the date in a readout, the category, the title, the excerpt, who wrote it and how long it takes to read, and the picture in a well.
 *
 * @package Plastc
 * @since Plastc 1.0.0
 */

?>
<!-- wp:group {"className":"plastc-log-row","layout":{"type":"default"}} -->
<div class="wp-block-group plastc-log-row"><!-- wp:group {"className":"is-style-lcd plastc-log-date","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-lcd plastc-log-date"><!-- wp:post-date <?php /* translators: PHP date format. */ echo serialize_block_attributes( array( 'format' => _x( 'M j', 'Date format of the day in a log of posts', 'plastc' ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escapes its JSON for a block comment. ?> /-->

<!-- wp:post-date <?php /* translators: PHP date format. */ echo serialize_block_attributes( array( 'format' => _x( 'Y', 'Date format of the year in a log of posts', 'plastc' ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escapes its JSON for a block comment. ?> /--></div>
<!-- /wp:group -->

<!-- wp:group {"className":"plastc-log-entry","layout":{"type":"default"}} -->
<div class="wp-block-group plastc-log-entry"><!-- wp:post-terms {"term":"category","className":"is-style-tags"} /-->

<!-- wp:post-title {"level":2,"isLink":true} /-->

<!-- wp:post-excerpt {"excerptLength":24} /-->

<!-- wp:group {"className":"plastc-byline","layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group plastc-byline"><!-- wp:avatar {"size":24} /-->

<!-- wp:post-author-name /-->

<!-- wp:post-time-to-read /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:post-featured-image {"aspectRatio":"16/10"} /--></div>
<!-- /wp:group -->
