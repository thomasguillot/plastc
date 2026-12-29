<?php
/**
 * Tests what the theme adds to the markup of core blocks, and its patterns in translation.
 *
 * @package Plastc
 */

/**
 * Block tests.
 */
class Plastc_Blocks_Test extends WP_UnitTestCase {

	/**
	 * Read an attribute of the first tag of a kind.
	 *
	 * @param string $html Markup.
	 * @param string $tag  Tag name.
	 * @param string $name Attribute name.
	 * @return string|true|null
	 */
	private function attribute( $html, $tag, $name ) {
		$tags = new WP_HTML_Tag_Processor( $html );
		$this->assertTrue( $tags->next_tag( $tag ), "No $tag in the markup" );
		return $tags->get_attribute( $name );
	}

	/**
	 * The script comes only with a footer that has a link to the top.
	 */
	public function test_back_to_top_brings_its_script_from_the_footer_only() {
		$module = 'plastc-back-to-top';

		plastc_enqueue_back_to_top( '<header><a href="#">Back to top</a></header>' );
		plastc_enqueue_back_to_top( '<footer><a href="#notes">Notes</a></footer>' );
		$this->assertStringNotContainsString( $module, get_echo( array( wp_script_modules(), 'print_enqueued_script_modules' ) ) );

		plastc_enqueue_back_to_top( '<footer><p><a class="mine" href="#top">Back to top</a></p></footer>' );
		$this->assertStringContainsString( $module, get_echo( array( wp_script_modules(), 'print_enqueued_script_modules' ) ) );
	}

	/**
	 * Patterns escape a label before it goes into the block, so it arrives with entities in it.
	 */
	public function test_search_landmark_is_named_after_its_label_without_entities() {
		$html = render_block(
			array(
				'blockName' => 'core/search',
				'attrs'     => array( 'label' => 'Search &amp; browse' ),
			)
		);

		$this->assertSame( 'Search & browse', $this->attribute( $html, 'form', 'aria-label' ) );
	}

	/**
	 * A landmark needs a name even when nobody wrote a label.
	 */
	public function test_search_landmark_without_a_label_is_still_named() {
		$html = do_blocks( '<!-- wp:search {"label":""} /-->' );

		$this->assertSame( 'Search', $this->attribute( $html, 'form', 'aria-label' ) );
	}

	/**
	 * The Icon style prints a button for a dialog. Without the script the button sends an empty search.
	 */
	public function test_search_icon_is_a_button_that_leads_to_the_search_page() {
		$html = do_blocks( '<!-- wp:search {"label":"Library","className":"mine is-style-icon","placeholder":"Title or author","buttonPosition":"no-button","width":220,"widthUnit":"px"} /-->' );

		$this->assertSame( 'hidden', $this->attribute( $html, 'input', 'type' ) );
		$this->assertSame( '', $this->attribute( $html, 'input', 'value' ) );
		$this->assertSame( 'Search', $this->attribute( $html, 'button', 'aria-label' ) );
		$this->assertStringNotContainsString( '<label', $html );
		$this->assertStringNotContainsString( '220px', $html );
		$this->assertTrue( wp_style_is( 'plastc-search' ) );

		$id     = $this->attribute( $html, 'button', 'data-plastc-search' );
		$footer = get_echo( 'plastc_print_search_dialogs' );
		$this->assertStringContainsString( 'id="' . $id . '" aria-label="Library"', $footer );
		$this->assertStringContainsString( 'placeholder="Title or author"', $footer );
		$this->assertStringContainsString( 'role="search" aria-label="Library"', $footer );
	}

	/**
	 * A header can be on a page twice, and a theme can have a second search with other words.
	 */
	public function test_search_icons_share_a_dialog_when_they_search_the_same() {
		$markup = '<!-- wp:search {"label":"%s","className":"is-style-icon","query":{"post_type":"%s"}} /-->';
		$first  = do_blocks( sprintf( $markup, 'Shared', 'page' ) );

		$this->assertSame( $this->attribute( $first, 'button', 'data-plastc-search' ), $this->attribute( do_blocks( sprintf( $markup, 'Shared', 'page' ) ), 'button', 'data-plastc-search' ) );
		$this->assertNotSame( $this->attribute( $first, 'button', 'data-plastc-search' ), $this->attribute( do_blocks( sprintf( $markup, 'Shared', 'post' ) ), 'button', 'data-plastc-search' ) );
	}

	/**
	 * Any other Search block is as WordPress prints it.
	 */
	public function test_other_searches_keep_their_field() {
		$html = do_blocks( '<!-- wp:search {"label":"Library","className":"is-style-icon-like","width":220,"widthUnit":"px"} /-->' );

		$this->assertSame( 'search', $this->attribute( $html, 'input', 'type' ) );
		$this->assertStringContainsString( '220px', $html );
		$this->assertNull( $this->attribute( $html, 'button', 'data-plastc-search' ) );
	}

	/**
	 * The dialog leaves out what a search of the site leaves out.
	 */
	public function test_search_covers_the_public_types_of_the_site() {
		register_post_type(
			'secret_thing',
			array(
				'public'              => true,
				'show_in_rest'        => true,
				'exclude_from_search' => true,
			)
		);
		register_post_type(
			'recipe',
			array(
				'public'       => true,
				'show_in_rest' => true,
				'label'        => 'Recipes',
			)
		);
		$shop = class_exists( 'WooCommerce' ) ? array( 'product' => 'Products' ) : array();
		$site = array(
			'page'   => 'Pages',
			'post'   => 'Posts',
			'recipe' => 'Recipes',
		);

		update_option( 'woocommerce_coming_soon', 'no' );
		$this->assertSame( $shop + $site, plastc_search_types() );
		update_option( 'woocommerce_coming_soon', 'yes' );
		$this->assertSame( $site, plastc_search_types() );

		unregister_post_type( 'secret_thing' );
		unregister_post_type( 'recipe' );
	}

	/**
	 * With a search element around the form, that element is the landmark.
	 */
	public function test_search_element_gets_the_name_instead_of_the_form_inside() {
		$html = do_blocks( '<!-- wp:search {"label":"Stories","tagName":"search"} /-->' );

		$this->assertSame( 'Stories', $this->attribute( $html, 'search', 'aria-label' ) );
		$this->assertNull( $this->attribute( $html, 'form', 'aria-label' ) );
	}

	/**
	 * A tab stop without a name says nothing to a screen reader, and Chrome does not
	 * name a figure after its caption.
	 */
	public function test_tables_are_tab_stops_named_after_their_caption() {
		$table  = '<table><tbody><tr><td>1</td></tr></tbody></table>';
		$plain  = do_blocks( '<!-- wp:table --><figure class="wp-block-table">' . $table . '</figure><!-- /wp:table -->' );
		$titled = do_blocks( '<!-- wp:table --><figure class="wp-block-table">' . $table . '<figcaption>Food &amp; <em>drink</em></figcaption></figure><!-- /wp:table -->' );

		$this->assertSame( '0', $this->attribute( $plain, 'figure', 'tabindex' ) );
		$this->assertSame( 'Table', $this->attribute( $plain, 'figure', 'aria-label' ) );
		$this->assertSame( 'Food & drink', $this->attribute( $titled, 'figure', 'aria-label' ) );
	}

	/**
	 * A quote or a backslash in a translation, such as the one in many date formats,
	 * ends the JSON of a block early when the pattern does not encode it.
	 */
	public function test_patterns_survive_quotes_and_backslashes_in_translations() {
		if ( ! class_exists( 'WooCommerce' ) ) {
			$this->markTestSkipped( 'The shop patterns need WooCommerce.' );
		}

		$translate = static function ( $text ) {
			return $text . ' \\d "x" & \'y\'';
		};
		add_filter( 'gettext_plastc', $translate );
		add_filter( 'gettext_with_context_plastc', $translate );

		$broken  = array();
		$inspect = static function ( $blocks, $file ) use ( &$inspect, &$broken ) {
			foreach ( $blocks as $block ) {
				if ( ! is_array( $block['attrs'] ) ) {
					$broken[] = $file . ': ' . $block['blockName'];
				}
				$inspect( $block['innerBlocks'], $file );
			}
		};
		foreach ( glob( get_theme_file_path( 'patterns/*.php' ) ) as $file ) {
			ob_start();
			include $file;
			$inspect( parse_blocks( ob_get_clean() ), basename( $file ) );
		}

		$this->assertSame( array(), $broken );
	}

	/**
	 * Data for test_attributes_of_the_wrong_type_do_not_break_a_block().
	 *
	 * @return array[]
	 */
	public function data_attributes_the_theme_reads() {
		return array(
			'the label of a search'            => array( '<!-- wp:search {"label":%s} /-->', 'aria-label="Search"' ),
			'the class of a search'            => array( '<!-- wp:search {"className":%s} /-->', 'aria-label="Search"' ),
			'the hint of a search icon'        => array( '<!-- wp:search {"className":"is-style-icon","placeholder":%s} /-->', 'data-plastc-search' ),
			'the query of a search icon'       => array( '<!-- wp:search {"className":"is-style-icon","query":%s} /-->', 'data-plastc-search' ),
			'the class of a block'             => array( '<!-- wp:group {"className":%s} --><div class="wp-block-group">Text</div><!-- /wp:group -->', 'Text' ),
			'the style of a block'             => array( '<!-- wp:group {"style":%s} --><div class="wp-block-group">Text</div><!-- /wp:group -->', 'Text' ),
			'the elements of a block'          => array( '<!-- wp:group {"style":{"elements":%s}} --><div class="wp-block-group">Text</div><!-- /wp:group -->', 'Text' ),
			'the button of a block'            => array( '<!-- wp:group {"style":{"elements":{"button":%s}}} --><div class="wp-block-group">Text</div><!-- /wp:group -->', 'Text' ),
			'the button color of a block'      => array( '<!-- wp:group {"style":{"elements":{"button":{"color":%s}}}} --><div class="wp-block-group">Text</div><!-- /wp:group -->', 'Text' ),
			'the button background of a block' => array( '<!-- wp:group {"style":{"elements":{"button":{"color":{"background":%s}}}}} --><div class="wp-block-group">Text</div><!-- /wp:group -->', 'Text' ),
		);
	}

	/**
	 * Post content can hold any JSON, and WordPress passes it to block filters as it is.
	 *
	 * @dataProvider data_attributes_the_theme_reads
	 *
	 * @param string $markup   Block markup, with %s for the value.
	 * @param string $expected Part of the block that has to show.
	 */
	public function test_attributes_of_the_wrong_type_do_not_break_a_block( $markup, $expected ) {
		foreach ( array( '["a","b"]', '{"a":"b"}', '7', 'null' ) as $value ) {
			$this->assertStringContainsString( $expected, do_blocks( sprintf( $markup, $value ) ), "With $value" );
		}
	}

	/**
	 * A button of the theme is raised or quiet, and the styles of the theme cover both.
	 */
	public function test_buttons_have_no_outline_style() {
		$styles = wp_list_pluck( WP_Block_Type_Registry::get_instance()->get_registered( 'core/button' )->styles, 'name' );

		$this->assertContains( 'fill', $styles );
		$this->assertNotContains( 'outline', $styles );
	}
}
