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
}
