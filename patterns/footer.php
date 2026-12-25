<?php
/**
 * Title: Footer
 * Slug: plastc/footer
 * Categories: footer
 * Block Types: core/template-part/footer
 * Description: A seam, then the site name and tagline beside link columns under engraved headings, then a second seam and a closing line.
 *
 * @package Plastc
 * @since Plastc 0.1.0
 */

?>
<!-- wp:group {"align":"full","className":"plastc-footer","style":{"spacing":{"margin":{"top":"var:preset|spacing|70"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull plastc-footer" style="margin-top:var(--wp--preset--spacing--70)"><!-- wp:group {"align":"wide","className":"plastc-seam-top","style":{"spacing":{"padding":{"top":"48px","bottom":"40px"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide plastc-seam-top" style="padding-top:48px;padding-bottom:40px"><!-- wp:columns {"style":{"spacing":{"blockGap":{"top":"40px","left":"40px"}}}} -->
<div class="wp-block-columns"><!-- wp:column {"width":"40%"} -->
<div class="wp-block-column" style="flex-basis:40%"><!-- wp:group {"style":{"spacing":{"blockGap":"12px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:site-title {"level":0} /-->

<!-- wp:site-tagline /--></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"tagName":"nav","style":{"spacing":{"blockGap":"14px"}},"layout":{"type":"default"},"ariaLabel":"<?php esc_attr_e( 'Pages', 'plastc' ); ?>"} -->
<nav class="wp-block-group" aria-label="<?php esc_attr_e( 'Pages', 'plastc' ); ?>"><!-- wp:heading {"level":2,"className":"is-style-engraved"} -->
<h2 class="wp-block-heading is-style-engraved"><?php esc_html_e( 'Pages', 'plastc' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:page-list /--></nav>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"tagName":"nav","style":{"spacing":{"blockGap":"14px"}},"layout":{"type":"default"},"ariaLabel":"<?php esc_attr_e( 'Latest posts', 'plastc' ); ?>"} -->
<nav class="wp-block-group" aria-label="<?php esc_attr_e( 'Latest posts', 'plastc' ); ?>"><!-- wp:heading {"level":2,"className":"is-style-engraved"} -->
<h2 class="wp-block-heading is-style-engraved"><?php esc_html_e( 'Latest', 'plastc' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:latest-posts {"postsToShow":4} /--></nav>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:group {"className":"plastc-seam-top","style":{"spacing":{"margin":{"top":"48px"},"padding":{"top":"24px"}}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group plastc-seam-top" style="margin-top:48px;padding-top:24px"><!-- wp:paragraph {"textColor":"ink-2","fontSize":"control"} -->
<p class="has-ink-2-color has-text-color has-control-font-size">
<?php
printf(
	/* translators: %s: WordPress link. */
	esc_html__( 'Built with %s', 'plastc' ),
	'<a href="' . esc_url( __( 'https://wordpress.org', 'plastc' ) ) . '" rel="nofollow">WordPress</a>'
);
?>
</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"textColor":"ink-2","fontSize":"control"} -->
<p class="has-ink-2-color has-text-color has-control-font-size"><a href="#"><?php esc_html_e( 'Back to top', 'plastc' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
