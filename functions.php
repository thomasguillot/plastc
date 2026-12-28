<?php
/**
 * Plastc functions and definitions.
 *
 * @package Plastc
 * @since Plastc 1.0.0
 */

if ( ! function_exists( 'plastc_setup' ) ) :
	/**
	 * Loads the theme stylesheets in the editors too.
	 *
	 * @since Plastc 1.0.0
	 *
	 * @return void
	 */
	function plastc_setup() {
		add_editor_style( array( 'style.css', 'assets/css/search.css' ) );
	}
endif;
add_action( 'after_setup_theme', 'plastc_setup' );

if ( ! function_exists( 'plastc_asset_version' ) ) :
	/**
	 * Returns a version for a stylesheet that changes when the file does.
	 *
	 * With the theme version alone, browsers keep an edited file from their
	 * cache until the next release.
	 *
	 * @since Plastc 1.0.0
	 *
	 * @param string $file Path of the file, from the theme folder.
	 * @return string The theme version, followed by when the file last changed.
	 */
	function plastc_asset_version( $file ) {
		$version = wp_get_theme( get_template() )->get( 'Version' );
		$path    = get_parent_theme_file_path( $file );

		return is_readable( $path ) ? $version . '-' . filemtime( $path ) : $version;
	}
endif;

if ( ! function_exists( 'plastc_enqueue_styles' ) ) :
	/**
	 * Enqueues the theme stylesheet.
	 *
	 * @since Plastc 1.0.0
	 *
	 * @return void
	 */
	function plastc_enqueue_styles() {
		wp_enqueue_style(
			'plastc-style',
			get_parent_theme_file_uri( 'style.css' ),
			array(),
			plastc_asset_version( 'style.css' )
		);
	}
endif;
add_action( 'wp_enqueue_scripts', 'plastc_enqueue_styles' );

if ( ! function_exists( 'plastc_enqueue_button_colors' ) ) :
	/**
	 * Gives buttons with a color of their own translucent light and shade.
	 *
	 * The theme's buttons are opaque gradients, which would cover such a color. It
	 * can be on the button, on a block around it, in Styles, in a style variation or
	 * in the theme.json of a child theme, and CSS cannot see the last three. The
	 * shop's main buttons and the comment form also get the colors of Signal here.
	 *
	 * The editors show every button this way, so that a color picked in Styles
	 * shows before it is saved.
	 *
	 * @since Plastc 1.0.0
	 *
	 * @return void
	 */
	function plastc_enqueue_button_colors() {
		$styles  = wp_get_global_styles();
		$block   = $styles['blocks']['core/button'] ?? array();
		$every   = ':is(.wp-element-button, .wp-block-button__link)';
		$plain   = ':not(.is-style-signal > *, .is-style-go > *, .is-style-quiet > *, .is-style-danger > *)';
		$buttons = array(
			"$every$plain"                 => $styles['elements']['button'] ?? array(),
			".wp-block-button__link$plain" => $block,
		);
		foreach ( $block['variations'] ?? array() as $variation => $variation_styles ) {
			$buttons[ ".is-style-$variation > .wp-block-button__link" ] = $variation_styles;
		}

		$colored = array( "$every.has-background", ".has-button-color $every", ".has-plain-button-color $every$plain" );
		$css     = '';
		foreach ( $buttons as $selector => $button ) {
			foreach ( array( '', ':hover', ':focus', ':focus-visible' ) as $state ) {
				$color = ( '' === $state ? $button : $button[ $state ] ?? array() )['color'] ?? array();
				if ( ! plastc_is_chosen_color( $color['background'] ?? '' ) ) {
					continue;
				}

				$colored[] = "$selector$state";
				$text      = plastc_is_chosen_color( $color['text'] ?? '' ) ? "--k-button-text:{$color['text']};" : '';
				$css      .= ":where($selector$state){--k-button-color:{$color['background']};$text}";
			}
		}

		// The editors put a class in front of the selectors of style.css, so these need more than one.
		$css .= is_admin() ? ":root body :where($every){--btn-cast:var(--k-shade);}" : '';
		$css .= ':root body :where(' . implode( ',', $colored ) . '){--btn-cast:var(--k-shade);--btn-shadow:var(--wp--custom--shadow--color-raised);--btn-shadow-hover:var(--k-color-raised-hover);--btn-shadow-pressed:var(--wp--custom--shadow--color-pressed);}';

		$signal = $block['variations']['signal'] ?? array();
		$filled = plastc_is_chosen_color( $signal['color']['background'] ?? '' );
		$body   = $filled || is_admin() ? '--k-signal-cast:var(--k-shade);' : '';
		$body  .= $filled ? "--k-signal-color:{$signal['color']['background']};--k-signal-hover:var(--k-color-raised-hover);" : '';
		// A text color made for a gradient would not fit the fill of the shop's buttons.
		$gradient = $signal['color']['gradient'] ?? $signal['background']['gradient'] ?? '';
		if ( ( $filled || ! $gradient ) && plastc_is_chosen_color( $signal['color']['text'] ?? '' ) ) {
			$body .= "--k-signal-text:{$signal['color']['text']};";
		}
		$css .= $body ? ":root body{{$body}}" : '';

		wp_register_style( 'plastc-button-colors', false, is_admin() ? array() : array( 'plastc-style' ), wp_get_theme( get_template() )->get( 'Version' ) );
		wp_add_inline_style( 'plastc-button-colors', $css );
		wp_enqueue_style( 'plastc-button-colors' );
	}
endif;
// On the front end enqueue_block_assets runs before the global styles are enqueued, and
// this stylesheet would bring style.css along, so that WordPress wins over the theme.
if ( is_admin() ) {
	add_action( 'enqueue_block_assets', 'plastc_enqueue_button_colors' );
} else {
	add_action( 'wp_enqueue_scripts', 'plastc_enqueue_button_colors', 11 );
}

if ( ! function_exists( 'plastc_is_chosen_color' ) ) :
	/**
	 * Tells a chosen button color from the theme's own, which contains a custom property of style.css.
	 *
	 * @since Plastc 1.0.0
	 *
	 * @param mixed $color Color of a button in global styles or in a block.
	 * @return bool Whether someone chose the color.
	 */
	function plastc_is_chosen_color( $color ) {
		return is_string( $color ) && '' !== $color && ! preg_match( '/var\(--(?:btn|k)-/', $color );
	}
endif;

if ( ! function_exists( 'plastc_mark_button_color' ) ) :
	/**
	 * Marks blocks that color the buttons inside them, such as a Group.
	 *
	 * A color set on the block itself applies to every button in it. One set in
	 * Styles, for the block or its style, leaves Signal, Go, Quiet and Danger alone.
	 *
	 * @since Plastc 1.0.0
	 *
	 * @param string $block_content Markup of the block.
	 * @param array  $block         The parsed block.
	 * @return string Markup, with a class when the block colors its buttons.
	 */
	function plastc_mark_button_color( $block_content, $block ) {
		static $styles = null;
		$styles        = $styles ?? wp_get_global_styles( array( 'blocks' ) );
		$node          = $styles[ $block['blockName'] ?? '' ] ?? array();
		$color         = $block['attrs']['style']['elements']['button']['color']['background'] ?? '';
		$class         = plastc_is_chosen_color( $color ) ? 'has-button-color' : '';
		$class_name    = $block['attrs']['className'] ?? '';

		preg_match_all( '/(?<!\S)is-style-(\S+)/', is_string( $class_name ) ? $class_name : '', $variations );
		foreach ( array( $node, ...array_values( array_intersect_key( $node['variations'] ?? array(), array_flip( $variations[1] ) ) ) ) as $look ) {
			$button = $look['blocks']['core/button']['color'] ?? $look['elements']['button']['color'] ?? array();
			if ( ! $class && plastc_is_chosen_color( $button['background'] ?? '' ) ) {
				$class = 'has-plain-button-color';
			}
		}

		$tags = new WP_HTML_Tag_Processor( $class ? $block_content : '' );
		if ( ! $tags->next_tag() ) {
			return $block_content;
		}

		$tags->add_class( $class );
		return $tags->get_updated_html();
	}
endif;
add_filter( 'render_block', 'plastc_mark_button_color', 10, 2 );

if ( ! function_exists( 'plastc_register_block_styles' ) ) :
	/**
	 * Registers the block styles, named after the parts of the Plastc library they bring.
	 *
	 * Their CSS is in style.css, which is loaded on the front end and in the editors. The
	 * one of the Search block is in assets/css/search.css, which loads with the block.
	 * The button styles are not here: they are theme.json partials in styles/blocks/.
	 *
	 * @since Plastc 1.0.0
	 *
	 * @return void
	 */
	function plastc_register_block_styles() {
		$styles = array(
			'core/group'       => array(
				'panel'          => __( 'Panel', 'plastc' ),
				'panel-featured' => __( 'Panel, featured', 'plastc' ),
				'well'           => __( 'Well', 'plastc' ),
				'lcd'            => __( 'LCD', 'plastc' ),
				'alert'          => __( 'Alert', 'plastc' ),
				'alert-danger'   => __( 'Alert, danger', 'plastc' ),
			),
			'core/column'      => array(
				'panel'          => __( 'Panel', 'plastc' ),
				'panel-featured' => __( 'Panel, featured', 'plastc' ),
				'well'           => __( 'Well', 'plastc' ),
				'lcd'            => __( 'LCD', 'plastc' ),
			),
			'core/columns'     => array(
				'seams' => __( 'Seams', 'plastc' ),
				'bays'  => __( 'Bays', 'plastc' ),
			),
			'core/paragraph'   => array(
				'badge'        => __( 'Badge', 'plastc' ),
				'badge-ok'     => __( 'Badge, OK lamp', 'plastc' ),
				'badge-warn'   => __( 'Badge, warn lamp', 'plastc' ),
				'badge-danger' => __( 'Badge, danger lamp', 'plastc' ),
				'badge-signal' => __( 'Badge, signal lamp', 'plastc' ),
				'tag'          => __( 'Tag', 'plastc' ),
				'engraved'     => __( 'Engraved', 'plastc' ),
				'hint'         => __( 'Hint', 'plastc' ),
			),
			'core/heading'     => array(
				'display'  => __( 'Display', 'plastc' ),
				'engraved' => __( 'Engraved', 'plastc' ),
			),
			'core/post-title'  => array(
				'display' => __( 'Display', 'plastc' ),
			),
			'core/query-title' => array(
				'display' => __( 'Display', 'plastc' ),
			),
			'core/list'        => array(
				'check-list' => __( 'Check list', 'plastc' ),
				'timeline'   => __( 'Timeline', 'plastc' ),
				'desc-list'  => __( 'Description list', 'plastc' ),
				'logo-strip' => __( 'Name strip', 'plastc' ),
			),
			'core/quote'       => array(
				'testimonial' => __( 'Testimonial', 'plastc' ),
			),
			'core/search'      => array(
				'icon' => __( 'Icon', 'plastc' ),
			),
			'core/table'       => array(
				'compare' => __( 'Compare', 'plastc' ),
			),
			'core/post-terms'  => array(
				'tags' => __( 'Tags', 'plastc' ),
			),
		);

		foreach ( $styles as $block => $block_styles ) {
			foreach ( $block_styles as $name => $label ) {
				register_block_style(
					$block,
					array(
						'name'  => $name,
						'label' => $label,
					)
				);
			}
		}
	}
endif;
add_action( 'init', 'plastc_register_block_styles' );

if ( ! function_exists( 'plastc_block_type_metadata' ) ) :
	/**
	 * Drops the core Outline button style: in Plastc a button is a raised part or a quiet one.
	 *
	 * @since Plastc 1.0.0
	 *
	 * @param array $metadata Metadata of a block type being registered.
	 * @return array Metadata, without the Outline style for buttons.
	 */
	function plastc_block_type_metadata( $metadata ) {
		if ( isset( $metadata['name'], $metadata['styles'] ) && 'core/button' === $metadata['name'] ) {
			$metadata['styles'] = array_values(
				array_filter(
					$metadata['styles'],
					static function ( $style ) {
						return 'outline' !== $style['name'];
					}
				)
			);
		}

		return $metadata;
	}
endif;
add_filter( 'block_type_metadata', 'plastc_block_type_metadata' );

if ( ! function_exists( 'plastc_register_pattern_categories' ) ) :
	/**
	 * Registers the pattern category the theme's patterns share.
	 *
	 * @since Plastc 1.0.0
	 *
	 * @return void
	 */
	function plastc_register_pattern_categories() {
		register_block_pattern_category(
			'plastc',
			array(
				'label'       => _x( 'Plastc', 'Block pattern category', 'plastc' ),
				'description' => __( 'Page sections with the molded plastic look of the theme.', 'plastc' ),
			)
		);
	}
endif;
add_action( 'init', 'plastc_register_pattern_categories' );

if ( ! function_exists( 'plastc_name_search_landmark' ) ) :
	/**
	 * Names each search landmark after its own label.
	 *
	 * A page often has more than one search form: the one in the header and
	 * another in the content. Each is a landmark, and landmarks of one kind
	 * need names to be told apart by people who move between them. The landmark
	 * is the search element when the block has one, the form otherwise.
	 *
	 * @since Plastc 1.0.0
	 *
	 * @param string $block_content Markup of the Search block.
	 * @param array  $block         The parsed block.
	 * @return string Markup with the landmark named.
	 */
	function plastc_name_search_landmark( $block_content, $block ) {
		$label = isset( $block['attrs']['label'] ) && is_string( $block['attrs']['label'] ) ? html_entity_decode( wp_strip_all_tags( $block['attrs']['label'] ), ENT_QUOTES | ENT_HTML5, 'UTF-8' ) : '';
		if ( '' === $label ) {
			$label = __( 'Search', 'plastc' );
		}

		$tags = new WP_HTML_Tag_Processor( $block_content );
		while ( $tags->next_tag() ) {
			if ( ! in_array( $tags->get_tag(), array( 'SEARCH', 'FORM' ), true ) ) {
				continue;
			}
			if ( null === $tags->get_attribute( 'aria-label' ) ) {
				$tags->set_attribute( 'aria-label', $label );
			}
			break;
		}

		return $tags->get_updated_html();
	}
endif;
add_filter( 'render_block_core/search', 'plastc_name_search_landmark', 10, 2 );

if ( ! function_exists( 'plastc_hide_generated_lead' ) ) :
	/**
	 * Leaves out the lead of a post or product that has no excerpt of its own.
	 *
	 * WordPress would make one from the first words of the content, which follows
	 * right below. Lists of posts keep it, because they do not show the content.
	 * A protected post has none either: WordPress puts a sentence about the
	 * password there.
	 *
	 * @since Plastc 1.0.0
	 *
	 * @param string   $block_content Markup of the Excerpt block.
	 * @param array    $block         The parsed block.
	 * @param WP_Block $instance      The block instance, which knows its post.
	 * @return string Markup, or nothing for a lead without an excerpt.
	 */
	function plastc_hide_generated_lead( $block_content, $block, $instance ) {
		$class_name = $block['attrs']['className'] ?? '';
		$is_lead    = is_string( $class_name ) && in_array( 'plastc-lead', explode( ' ', $class_name ), true );

		$post_id = $instance->context['postId'] ?? 0;

		return $is_lead && ( ! has_excerpt( $post_id ) || post_password_required( $post_id ) ) ? '' : $block_content;
	}
endif;
add_filter( 'render_block_core/post-excerpt', 'plastc_hide_generated_lead', 10, 3 );

if ( ! function_exists( 'plastc_hide_link_to_missing_posts_page' ) ) :
	/**
	 * Leaves out the links to all posts when the site has no page that lists them.
	 *
	 * With a static front page and no posts page, the address of all posts is the
	 * front page. The check is made here, not in the patterns, so that it also
	 * covers templates saved in the Site Editor. A link pointed elsewhere stays.
	 *
	 * @since Plastc 1.0.0
	 *
	 * @param string $block_content Markup of the Button or Paragraph block.
	 * @param array  $block         The parsed block.
	 * @return string Markup, or nothing for a link that would lead to the front page.
	 */
	function plastc_hide_link_to_missing_posts_page( $block_content, $block ) {
		$class_name = $block['attrs']['className'] ?? '';
		if ( ! is_string( $class_name ) || ! in_array( 'plastc-all-posts', explode( ' ', $class_name ), true ) ) {
			return $block_content;
		}
		if ( 'page' !== get_option( 'show_on_front' ) || ! get_option( 'page_on_front' ) || get_option( 'page_for_posts' ) ) {
			return $block_content;
		}

		$tags = new WP_HTML_Tag_Processor( $block_content );
		$href = $tags->next_tag( 'a' ) ? $tags->get_attribute( 'href' ) : null;

		return is_string( $href ) && untrailingslashit( $href ) === untrailingslashit( home_url() ) ? '' : $block_content;
	}
endif;
add_filter( 'render_block_core/button', 'plastc_hide_link_to_missing_posts_page', 10, 2 );
add_filter( 'render_block_core/paragraph', 'plastc_hide_link_to_missing_posts_page', 10, 2 );

if ( ! function_exists( 'plastc_mark_current_term' ) ) :
	/**
	 * Marks the link to the category or tag that the page shows.
	 *
	 * @since Plastc 1.0.0
	 *
	 * @param string   $block_content Markup of the Term Name block.
	 * @param array    $block         The parsed block.
	 * @param WP_Block $instance      The block instance, which knows its term.
	 * @return string Markup, with the link marked when its term is the current one.
	 */
	function plastc_mark_current_term( $block_content, $block, $instance ) {
		$term = get_queried_object();
		if ( ! $term instanceof WP_Term || (int) ( $instance->context['termId'] ?? 0 ) !== $term->term_id ) {
			return $block_content;
		}

		$tags = new WP_HTML_Tag_Processor( $block_content );
		if ( $tags->next_tag( 'a' ) ) {
			$tags->set_attribute( 'aria-current', 'page' );
		}

		return $tags->get_updated_html();
	}
endif;
add_filter( 'render_block_core/term-name', 'plastc_mark_current_term', 10, 3 );

if ( ! function_exists( 'plastc_make_table_scrollable_by_keyboard' ) ) :
	/**
	 * Lets the keyboard reach a table that scrolls sideways.
	 *
	 * On a narrow screen a wide table scrolls inside its figure. Without a
	 * tab stop there, some browsers give keyboard users no way to scroll it.
	 *
	 * @since Plastc 1.0.0
	 *
	 * @param string $block_content Markup of the Table block.
	 * @return string Markup with the figure focusable, and named after its caption.
	 */
	function plastc_make_table_scrollable_by_keyboard( $block_content ) {
		$tags = new WP_HTML_Tag_Processor( $block_content );
		if ( $tags->next_tag( 'figure' ) && null === $tags->get_attribute( 'tabindex' ) ) {
			$tags->set_attribute( 'tabindex', '0' );

			// Chrome does not name a figure after its caption, so the label repeats it.
			$name = preg_match( '#<figcaption[^>]*>(.*?)</figcaption>#s', $block_content, $caption ) ? trim( wp_strip_all_tags( $caption[1] ) ) : '';
			$tags->set_attribute( 'aria-label', '' === $name ? __( 'Table', 'plastc' ) : html_entity_decode( $name, ENT_QUOTES | ENT_HTML5, 'UTF-8' ) );
		}

		return $tags->get_updated_html();
	}
endif;
add_filter( 'render_block_core/table', 'plastc_make_table_scrollable_by_keyboard' );

if ( ! function_exists( 'plastc_front_page_template_hierarchy' ) ) :
	/**
	 * Keeps the front page template to a static front page.
	 *
	 * WordPress also picks it when the front page lists the latest posts,
	 * which belong to the blog templates.
	 *
	 * @since Plastc 1.0.0
	 *
	 * @param string[] $templates Template file names, by priority.
	 * @return string[] Template file names.
	 */
	function plastc_front_page_template_hierarchy( $templates ) {
		return 'page' === get_option( 'show_on_front' ) ? $templates : array_values( array_diff( $templates, array( 'front-page', 'front-page.php' ) ) );
	}
endif;
add_filter( 'frontpage_template_hierarchy', 'plastc_front_page_template_hierarchy' );

if ( ! function_exists( 'plastc_register_block_bindings' ) ) :
	/**
	 * Registers the sources of the blog heading and of the text of an empty log.
	 *
	 * No core block or binding prints the title of the posts page, and the blog,
	 * archives and search share one log. A bound value stays current after the
	 * template is saved in the Site Editor.
	 *
	 * @since Plastc 1.0.0
	 *
	 * @return void
	 */
	function plastc_register_block_bindings() {
		register_block_bindings_source(
			'plastc/posts-page-title',
			array(
				// The editor shows the label in place of the text, so each one reads as visitors see it.
				'label'              => _x( 'Blog', 'Title of the posts page', 'plastc' ),
				'get_value_callback' => 'plastc_get_posts_page_title',
			)
		);
		register_block_bindings_source(
			'plastc/empty-log-text',
			array(
				'label'              => __( 'There are no posts here yet.', 'plastc' ),
				'get_value_callback' => 'plastc_get_empty_log_text',
			)
		);
	}
endif;
add_action( 'init', 'plastc_register_block_bindings' );

if ( ! function_exists( 'plastc_enqueue_back_to_top' ) ) :
	/**
	 * Enqueues the script for a Back to top link, on a page whose footer has one.
	 *
	 * @since Plastc 1.0.0
	 *
	 * @param string $block_content Markup of the template part.
	 * @return string The same markup.
	 */
	function plastc_enqueue_back_to_top( $block_content ) {
		if ( preg_match( '/^\s*<footer\b.*?<a\b[^>]*\shref="#(?:top)?"/s', $block_content ) ) {
			wp_enqueue_script_module(
				'plastc-back-to-top',
				get_parent_theme_file_uri( 'assets/js/back-to-top.js' ),
				array(),
				plastc_asset_version( 'assets/js/back-to-top.js' )
			);
		}

		return $block_content;
	}
endif;
add_filter( 'render_block_core/template-part', 'plastc_enqueue_back_to_top' );

require get_parent_theme_file_path( 'inc/search.php' );

if ( class_exists( 'WooCommerce' ) ) {
	require get_parent_theme_file_path( 'inc/woocommerce.php' );
} else {
	add_action( 'init', 'plastc_unregister_shop_patterns', 11 );
	add_filter( 'get_block_templates', 'plastc_hide_shop_templates' );
}

if ( ! function_exists( 'plastc_unregister_shop_patterns' ) ) :
	/**
	 * Drops the shop patterns when WooCommerce is not active.
	 *
	 * WordPress registers every file in patterns/, and these are made of
	 * blocks that only WooCommerce provides.
	 *
	 * @since Plastc 1.0.0
	 *
	 * @return void
	 */
	function plastc_unregister_shop_patterns() {
		// The registry is not read here: listing it runs the PHP of every pattern, and these call WooCommerce.
		foreach ( wp_get_theme( get_template() )->get_block_patterns() as $pattern ) {
			if ( preg_match( '#^plastc/(?:shop-|hidden-shop-|mini-cart$|checkout-header$)#', $pattern['slug'] ) ) {
				unregister_block_pattern( $pattern['slug'] );
			}
		}
	}
endif;

if ( ! function_exists( 'plastc_hide_shop_templates' ) ) :
	/**
	 * Hides the theme's shop templates and parts when WooCommerce is not active.
	 *
	 * Without this, an ordinary page with the slug "cart" would pick the
	 * page-cart template and show nothing. Templates edited by the site owner
	 * are kept.
	 *
	 * @since Plastc 1.0.0
	 *
	 * @param WP_Block_Template[] $templates Templates or template parts found.
	 * @return WP_Block_Template[] The list without the shop ones.
	 */
	function plastc_hide_shop_templates( $templates ) {
		$shop = array(
			'archive-product',
			'product-search-results',
			'single-product',
			'page-cart',
			'page-checkout',
			'order-confirmation',
			'coming-soon',
			'mini-cart',
			'checkout-header',
		);

		return array_values(
			array_filter(
				$templates,
				static function ( $template ) use ( $shop ) {
					return 'theme' !== $template->source || ! in_array( $template->slug, $shop, true );
				}
			)
		);
	}
endif;

if ( ! function_exists( 'plastc_get_empty_log_text' ) ) :
	/**
	 * Returns what to do about a search without results.
	 *
	 * @since Plastc 1.0.0
	 *
	 * @return string|null The text, or null to keep the block's own on other pages.
	 */
	function plastc_get_empty_log_text() {
		return is_search() ? esc_html__( 'Check the spelling, or try a different word.', 'plastc' ) : null;
	}
endif;

if ( ! function_exists( 'plastc_get_posts_page_title' ) ) :
	/**
	 * Returns the title of the page assigned as the posts page.
	 *
	 * @since Plastc 1.0.0
	 *
	 * @return string|null The title, or null to keep the block's own text.
	 */
	function plastc_get_posts_page_title() {
		$posts_page = 'page' === get_option( 'show_on_front' ) ? (int) get_option( 'page_for_posts' ) : 0;
		$title      = $posts_page ? get_the_title( $posts_page ) : '';

		return '' === $title ? null : wp_kses_post( $title );
	}
endif;
