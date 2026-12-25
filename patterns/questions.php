<?php
/**
 * Title: Questions
 * Slug: plastc/questions
 * Categories: plastc
 * Keywords: faq, questions, accordion
 * Description: A heading and a lead on the left, questions that open in place on the right.
 *
 * @package Plastc
 * @since Plastc 0.1.0
 */

?>
<!-- wp:group {"align":"wide","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:columns {"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|60","left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns"><!-- wp:column {"width":"40%"} -->
<div class="wp-block-column" style="flex-basis:40%"><!-- wp:heading {"className":"is-style-display","fontSize":"headline"} -->
<h2 class="wp-block-heading is-style-display has-headline-font-size"><?php esc_html_e( 'Questions', 'plastc' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"spacing":{"margin":{"top":"16px"}}},"textColor":"ink-2","fontSize":"lead"} -->
<p class="has-ink-2-color has-text-color has-lead-font-size" style="margin-top:16px"><?php esc_html_e( 'About clay, glazes and collecting your work. Anything else, ask at the counter.', 'plastc' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"style":{"spacing":{"blockGap":"0"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:details -->
<details class="wp-block-details"><summary><?php esc_html_e( 'Which clays can you fire?', 'plastc' ); ?></summary><!-- wp:paragraph -->
<p><?php esc_html_e( 'Stoneware and porcelain to cone 6, and earthenware to cone 04. Tell us the clay body when you book, so pieces that need different firings do not share a kiln.', 'plastc' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details"><summary><?php esc_html_e( 'Can I bring my own glazes?', 'plastc' ); ?></summary><!-- wp:paragraph -->
<p><?php esc_html_e( 'Yes, if they are made for the cone you book. Wipe the feet clean; anything glazed underneath stays on the bench.', 'plastc' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details"><summary><?php esc_html_e( 'What if something cracks?', 'plastc' ); ?></summary><!-- wp:paragraph -->
<p><?php esc_html_e( 'It happens, and the firing is still charged. We keep the pieces and the log, so you can see when and where it went wrong.', 'plastc' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details"><summary><?php esc_html_e( 'How long do you keep my work?', 'plastc' ); ?></summary><!-- wp:paragraph -->
<p><?php esc_html_e( 'One or two weeks, depending on the shelf. After that it moves to the open shelf by the door.', 'plastc' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details"><summary><?php esc_html_e( 'Can I watch the kiln being loaded?', 'plastc' ); ?></summary><!-- wp:paragraph -->
<p><?php esc_html_e( 'With a whole kiln booking, yes. For single shelves we load early in the morning, before the studio opens.', 'plastc' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
