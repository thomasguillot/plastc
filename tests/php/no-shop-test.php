<?php
/**
 * Tests what is left of a store in saved pages when WooCommerce is off.
 *
 * @package Plastc
 */

/**
 * Tests without a store.
 *
 * @group no-shop
 */
class Plastc_No_Shop_Test extends WP_UnitTestCase {

	/**
	 * Leave the tests out on a site with a store.
	 */
	public function set_up() {
		parent::set_up();
		if ( class_exists( 'WooCommerce' ) ) {
			$this->markTestSkipped( 'Needs a site without WooCommerce.' );
		}
		require_once __DIR__ . '/shop-page-link.php';
	}

	/**
	 * Read the markup that a pattern had when it was inserted.
	 *
	 * @param string $slug Slug of the pattern, without the name of the theme.
	 * @return string
	 */
	private function saved_pattern( $slug ) {
		ob_start();
		include get_theme_file_path( "patterns/$slug.php" );
		return ob_get_clean();
	}

	/**
	 * Show a page the way a visitor sees its content.
	 *
	 * @param string $content  Content.
	 * @param string $template Template of the page.
	 * @param bool   $is_front Whether it is the front page.
	 * @return string
	 */
	private function shown( $content, $template = '', $is_front = false ) {
		$page = self::factory()->post->create(
			array(
				'post_type'    => 'page',
				'post_title'   => 'Our page',
				'post_content' => wp_slash( $content ),
			)
		);
		update_post_meta( $page, '_wp_page_template', $template );
		if ( $is_front ) {
			update_option( 'show_on_front', 'page' );
			update_option( 'page_on_front', $page );
		}
		$this->go_to( $is_front ? home_url( '/' ) : get_permalink( $page ) );
		the_post();

		return trim( do_blocks( get_the_content() ) );
	}

	/**
	 * Data for test_a_saved_shop_pattern_shows_nothing().
	 *
	 * @return array[]
	 */
	public function data_shop_patterns() {
		$slugs = array();
		foreach ( glob( dirname( __DIR__, 2 ) . '/patterns/shop-*.php' ) as $file ) {
			$slugs[ basename( $file, '.php' ) ] = array( basename( $file, '.php' ) );
		}

		return $slugs;
	}

	/**
	 * WordPress prints the title of the page in the place of the product. This also
	 * finds a text of a pattern that is missing in plastc_shop_words().
	 *
	 * @dataProvider data_shop_patterns
	 *
	 * @param string $slug Slug of the pattern, without the name of the theme.
	 */
	public function test_a_saved_shop_pattern_shows_nothing( $slug ) {
		$this->assertSame( '', $this->shown( $this->saved_pattern( $slug ) ) );
	}

	/**
	 * These pages show their title nowhere else, and a page needs a main heading.
	 */
	public function test_a_page_without_its_product_keeps_a_main_heading() {
		foreach ( array( 'shop-hero', 'shop-home' ) as $slug ) {
			foreach ( array( $this->shown( $this->saved_pattern( $slug ), 'page-no-title' ), $this->shown( $this->saved_pattern( $slug ), '', true ) ) as $html ) {
				$this->assertSame( 1, substr_count( $html, '<h1' ) );
				$this->assertSame( 'Our page', trim( wp_strip_all_tags( $html ) ) );
				$this->assertStringNotContainsString( '<a ', $html );
			}
		}
	}

	/**
	 * Data for test_words_of_the_owner_stay().
	 *
	 * @return array[]
	 */
	public function data_changes() {
		$own = '<!-- wp:paragraph --><p>Owner</p><!-- /wp:paragraph -->';

		return array(
			'their own terms'       => array( 'shop-shipping', '#Orders ship within[^<]*#', 'Owner', array( 'Shipping', 'Returns' ), array() ),
			'another heading'       => array( 'shop-best-sellers', '#Best sellers#', 'Owner', array(), array( 'All products', 'Our page' ) ),
			'a text beside a list'  => array( 'shop-categories', '#(?=<!-- wp:woocommerce/product-categories)#', $own, array( 'Browse' ), array() ),
			'their own sale'        => array( 'shop-sale-band', '#<strong>.*?</strong>.*?(?=</p>)#', 'Owner', array( 'Sale' ), array( 'Go to the shop' ) ),
			'another button'        => array( 'shop-new-arrivals', '#All products#', 'Owner', array( 'New arrivals' ), array( 'Our page' ) ),
			'a picture for a list'  => array( 'shop-featured', '#<!-- wp:woocommerce/product-collection.*<!-- /wp:woocommerce/product-collection -->#s', '<!-- wp:image --><figure class="wp-block-image"><img src="oak.jpg" alt="Owner"/></figure><!-- /wp:image -->', array(), array( 'Our page' ) ),
			'text outside a block'  => array( 'shop-reviews', '#</div>\s*<!-- /wp:group -->\s*$#', '<p>Owner</p>$0', array( 'What people say' ), array() ),
			'a picture as a badge'  => array( 'shop-hero', '#In the shop#', '<img src="oak.jpg" alt="Owner"/>', array( 'Price' ), array( 'Our page' ) ),
			'a text after the hero' => array( 'shop-hero', '#</div>\s*<!-- /wp:group -->\s*$#', $own . '$0', array(), array( 'Our page', 'In the shop' ) ),
		);
	}

	/**
	 * Only what the theme says about the shop goes with the shop.
	 *
	 * @dataProvider data_changes
	 *
	 * @param string   $slug   Slug of the pattern, without the name of the theme.
	 * @param string   $place  What the owner replaced.
	 * @param string   $change What is there now.
	 * @param string[] $stays  Words of the theme that stay.
	 * @param string[] $goes   Words that do not show.
	 */
	public function test_words_of_the_owner_stay( $slug, $place, $change, $stays, $goes ) {
		$saved = preg_replace( $place, $change, $this->saved_pattern( $slug ), 1, $count );
		$this->assertSame( 1, $count );

		$html = $this->shown( $saved );
		foreach ( array( 'Owner', ...$stays ) as $words ) {
			$this->assertStringContainsString( $words, $html );
		}
		foreach ( $goes as $words ) {
			$this->assertStringNotContainsString( $words, $html );
		}
	}

	/**
	 * Products that the owner put in themselves show the title of the page too.
	 */
	public function test_products_in_other_blocks_go_alone() {
		preg_match( '#<!-- wp:woocommerce/product-collection.*<!-- /wp:woocommerce/product-collection -->#s', $this->saved_pattern( 'shop-new-arrivals' ), $list );
		$group  = '<!-- wp:group --><div class="wp-block-group"><!-- wp:heading --><h2 class="wp-block-heading">New arrivals</h2><!-- /wp:heading -->' . $list[0] . '</div><!-- /wp:group -->';
		$synced = self::factory()->post->create(
			array(
				'post_type'    => 'wp_block',
				'post_content' => wp_slash( $group ),
			)
		);

		foreach ( array( $group, '<!-- wp:block {"ref":' . $synced . '} /-->' ) as $saved ) {
			$this->assertSame( 'New arrivals', trim( wp_strip_all_tags( $this->shown( $saved ) ) ) );
		}
		$this->assertSame( '', $this->shown( $list[0] ) );
	}

	/**
	 * Put blocks into a list of products or a product.
	 *
	 * @param string $name  Name of the block, without woocommerce/.
	 * @param string $inner Blocks.
	 * @return string
	 */
	private function shop_block( $name, $inner ) {
		if ( 'product-collection' === $name ) {
			$inner = "<!-- wp:woocommerce/product-template -->\n$inner\n<!-- /wp:woocommerce/product-template -->";
		}

		return "<!-- wp:woocommerce/$name --><div class=\"wp-block-woocommerce-$name\">$inner</div><!-- /wp:woocommerce/$name -->";
	}

	/**
	 * Data for tests of what somebody typed in a list.
	 *
	 * @return array[]
	 */
	public function data_typed_blocks() {
		$typed = array(
			'a paragraph'            => array( '<!-- wp:paragraph --><p>Owner</p><!-- /wp:paragraph -->', 'Owner</p>' ),
			'a heading'              => array( '<!-- wp:heading --><h2 class="wp-block-heading">Owner</h2><!-- /wp:heading -->', 'Owner</h2>' ),
			'a list'                 => array( '<!-- wp:list --><ul class="wp-block-list"><!-- wp:list-item --><li>Owner</li><!-- /wp:list-item --></ul><!-- /wp:list -->', '<li>Owner</li>' ),
			'a picture'              => array( '<!-- wp:image --><figure class="wp-block-image"><img src="oak.jpg" alt="Oak"/></figure><!-- /wp:image -->', 'oak.jpg' ),
			'a button'               => array( '<!-- wp:buttons --><div class="wp-block-buttons"><!-- wp:button --><div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/visit/">Owner</a></div><!-- /wp:button --></div><!-- /wp:buttons -->', 'href="/visit/"' ),
			'a picture in a text'    => array( '<!-- wp:paragraph --><p><img class="wp-image-7" src="oak.jpg" alt=""/></p><!-- /wp:paragraph -->', 'oak.jpg' ),
			'a picture in a heading' => array( '<!-- wp:heading --><h2 class="wp-block-heading"><img src="oak.jpg" alt="Oak"/></h2><!-- /wp:heading -->', 'oak.jpg' ),
			'a picture in a button'  => array( '<!-- wp:buttons --><div class="wp-block-buttons"><!-- wp:button --><div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/visit/"><img src="oak.jpg" alt="Oak"/></a></div><!-- /wp:button --></div><!-- /wp:buttons -->', 'oak.jpg' ),
			'a quote'                => array( '<!-- wp:quote --><blockquote class="wp-block-quote"><!-- wp:paragraph --><p>Owner</p><!-- /wp:paragraph --></blockquote><!-- /wp:quote -->', 'Owner</p>' ),
		);
		$cases = array();
		foreach ( array( 'single-product', 'product-collection' ) as $block ) {
			foreach ( $typed as $name => $case ) {
				$cases[ "$name in $block" ] = array( $block, ...$case );
			}
		}

		return $cases;
	}

	/**
	 * What the site owner typed beside a product is theirs, on any page.
	 *
	 * @dataProvider data_typed_blocks
	 *
	 * @param string $name  Name of the block, without woocommerce/.
	 * @param string $typed Block of the owner.
	 * @param string $stays Markup that has to show.
	 */
	public function test_what_somebody_typed_in_a_list_stays( $name, $typed, $stays ) {
		$product = '<!-- wp:post-title {"level":3,"isLink":true} /--><!-- wp:post-excerpt /--><!-- wp:post-featured-image /--><!-- wp:post-terms {"term":"category"} /--><!-- wp:post-date /--><!-- wp:woocommerce/product-price /--><!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"core/post-data","args":{"field":"date"}}}}} --><p>A bound text</p><!-- /wp:paragraph -->';
		$group   = '<!-- wp:group {"className":"box"} --><div class="wp-block-group box">%s</div><!-- /wp:group -->';
		$column  = '<!-- wp:column --><div class="wp-block-column">%s</div><!-- /wp:column -->';
		$columns = '<!-- wp:columns --><div class="wp-block-columns">' . sprintf( $column, sprintf( $group, $product ) . '<!-- wp:separator --><hr class="wp-block-separator"/><!-- /wp:separator -->' ) . sprintf( $column, sprintf( $group, $product . $typed ) ) . '</div><!-- /wp:columns -->';
		$before  = '<!-- wp:paragraph --><p>Before</p><!-- /wp:paragraph -->';

		$html = $this->shown( $before . $this->shop_block( $name, $product . $typed ) );
		$this->assertStringContainsString( 'Before', $html );
		$this->assertStringContainsString( $stays, $html );
		$this->assert_nothing_of_the_page( $html );

		$html = $this->shown( $before . $this->shop_block( $name, $columns ) );
		$this->assertStringContainsString( $stays, $html );
		$this->assertSame( 1, substr_count( $html, 'wp-block-column ' ), 'A column is empty.' );
		$this->assertSame( 1, preg_match_all( '#class="wp-block-group box#', $html ), 'A group is empty.' );
		$this->assert_nothing_of_the_page( $html );

		$this->assertSame( 'Before', trim( wp_strip_all_tags( $this->shown( $before . $this->shop_block( $name, sprintf( $group, $product ) ) ) ) ) );
		$this->assertSame( '', $this->shown( $this->shop_block( $name, sprintf( $group, $product ) ) ) );

		$html = $this->shown( $this->shop_block( $name, '<!-- wp:post-title {"level":1} /-->' . $typed ), 'page-no-title' );
		$this->assertSame( 1, substr_count( $html, '<h1' ) );
		$this->assertStringContainsString( $stays, $html );
	}

	/**
	 * A Cover is a box with a picture of its own, or with the one of the product.
	 */
	public function test_a_cover_in_a_product_keeps_only_a_picture_of_its_own() {
		$cover = '<!-- wp:cover %s --><div class="wp-block-cover">%s<div class="wp-block-cover__inner-container"><!-- wp:post-title /--></div></div><!-- /wp:cover -->';
		$html  = $this->shown( $this->shop_block( 'single-product', sprintf( $cover, '{"url":"oak.jpg"}', '<img class="wp-block-cover__image-background" src="oak.jpg" alt=""/>' ) ) );
		$this->assertStringContainsString( 'oak.jpg', $html );
		$this->assertStringNotContainsString( 'Our page', $html );

		$this->assertSame( '', $this->shown( $this->shop_block( 'single-product', sprintf( $cover, '{"useFeaturedImage":true}', '<span aria-hidden="true" class="wp-block-cover__background"></span>' ) ) ) );
	}

	/**
	 * Check that no block printed the page in the place of a product.
	 *
	 * @param string $html Markup.
	 */
	private function assert_nothing_of_the_page( $html ) {
		foreach ( array( 'Our page', 'wp-block-post-', '<hr', 'bound', gmdate( 'Y' ) ) as $words ) {
			$this->assertStringNotContainsString( $words, $html );
		}
	}

	/**
	 * A Query Loop shows posts, with or without a shop, also inside a product.
	 */
	public function test_a_query_loop_of_posts_stays_as_it_is() {
		self::factory()->post->create( array( 'post_title' => 'A cold kiln' ) );
		$loop = '<!-- wp:query {"queryId":1,"query":{"perPage":3,"postType":"post","inherit":false}} --><div class="wp-block-query"><!-- wp:post-template --><!-- wp:post-title {"isLink":true} /--><!-- wp:group --><div class="wp-block-group"><!-- wp:post-date /--><!-- wp:paragraph --><p>Price</p><!-- /wp:paragraph --></div><!-- /wp:group --><!-- /wp:post-template --></div><!-- /wp:query -->';

		$show  = function ( $content ) {
			return preg_replace( array( '#-\d+(?=[" ])|wp-container-\S+#', '#\s+#' ), array( '', ' ' ), $this->shown( $content ) );
		};
		$alone = $show( $loop );
		$this->assertStringContainsString( 'A cold kiln', $alone );
		$this->assertStringContainsString( 'wp-block-post-date', $alone );
		$this->assertStringContainsString( 'Price', $alone );

		remove_filter( 'render_block_data', 'plastc_hide_shop_content' );
		$this->assertSame( $show( $loop ), $alone );
		add_filter( 'render_block_data', 'plastc_hide_shop_content' );
		$this->assertStringContainsString( $alone, $show( $this->shop_block( 'single-product', $loop ) ) );

		$first = str_replace( '"isLink":true', '"isLink":true,"level":1', $loop );
		$this->assertStringNotContainsString( 'Our page', $this->shown( $this->shop_block( 'single-product', $first ), 'page-no-title' ) );
	}

	/**
	 * On a page of their own, somebody can write what the theme writes too.
	 */
	public function test_texts_of_the_theme_stay_outside_of_its_sections() {
		$texts = array( 'Shipping', 'Returns', 'Repairs', 'Sale', 'New arrivals', 'All products', 'In the shop', 'Price' );
		$typed = '';
		foreach ( $texts as $text ) {
			$typed .= "<!-- wp:heading --><h2 class=\"wp-block-heading\">$text</h2><!-- /wp:heading -->";
		}
		foreach ( array( 'single-product', 'product-collection' ) as $name ) {
			$this->assertSame( implode( '', $texts ), $this->text( $this->shop_block( $name, $typed . '<!-- wp:post-title /-->' ) ) );
		}
	}

	/**
	 * The hero can stand on a page without the section around it.
	 */
	public function test_the_product_card_of_the_theme_goes_without_its_section() {
		preg_match( '#<!-- wp:woocommerce/product-collection.*<!-- /wp:woocommerce/product-collection -->#s', $this->saved_pattern( 'shop-hero' ), $hero );
		$this->assertSame( '', $this->shown( $hero[0] ) );
		$this->assertSame( 'ShippingPrice', $this->text( str_replace( 'In the shop', 'Shipping', $hero[0] ) ) );
	}

	/**
	 * Show a page without its markup.
	 *
	 * @param string $content  Content.
	 * @param string $template Template of the page.
	 * @return string
	 */
	private function text( $content, $template = '' ) {
		return preg_replace( '#\s*\n\s*#', '', wp_strip_all_tags( $this->shown( $content, $template ) ) );
	}

	/**
	 * These hold blocks of WordPress, and so what somebody put beside the product.
	 */
	public function test_words_in_blocks_of_the_shop_stay() {
		$own = '<!-- wp:group --><div class="wp-block-group"><!-- wp:paragraph --><p>Owner</p><!-- /wp:paragraph --></div><!-- /wp:group --><!-- wp:post-title /-->';
		foreach ( array( 'product-image', 'product-meta', 'add-to-cart-with-options', 'product-gallery-large-image' ) as $name ) {
			$box = "<!-- wp:woocommerce/$name --><div class=\"box\">%s<!-- wp:woocommerce/product-sku /--></div><!-- /wp:woocommerce/$name -->";
			$this->assertSame( 'Owner', $this->text( $this->shop_block( 'single-product', sprintf( $box, $own ) ) ), $name );
			$this->assertSame( '', $this->shown( $this->shop_block( 'single-product', sprintf( $box, '' ) ) ), $name );
		}

		$this->assertSame( '', $this->shown( '<!-- wp:woocommerce/product-collection --><div class="wp-block-woocommerce-product-collection"><!-- wp:woocommerce/product-collection-no-results -->' . $own . '<!-- /wp:woocommerce/product-collection-no-results --></div><!-- /wp:woocommerce/product-collection -->' ) );
	}

	/**
	 * Create a synced pattern.
	 *
	 * @param string $content Content.
	 * @return string The block that shows it.
	 */
	private function synced( $content ) {
		$id = self::factory()->post->create(
			array(
				'post_type'    => 'wp_block',
				'post_content' => wp_slash( $content ),
			)
		);

		return '<!-- wp:block {"ref":' . $id . '} /-->';
	}

	/**
	 * A pattern in a product shows the page too, and holds words of somebody.
	 */
	public function test_patterns_in_a_product_lose_only_the_product() {
		$own     = '<!-- wp:paragraph --><p>Owner</p><!-- /wp:paragraph -->';
		$product = '<!-- wp:group --><div class="wp-block-group"><!-- wp:post-title /--><!-- wp:woocommerce/product-price /--></div><!-- /wp:group -->';
		$show    = function ( $inner ) {
			return $this->shown( $this->shop_block( 'single-product', $inner ) );
		};
		register_block_pattern(
			'plastc-test/card',
			array(
				'title'   => 'Card',
				'content' => $own . $product,
			)
		);
		register_block_pattern(
			'plastc-test/product',
			array(
				'title'   => 'Product',
				'content' => $product,
			)
		);
		$registered = '<!-- wp:pattern {"slug":"plastc-test/%s"} /-->';
		foreach ( array( $this->synced( $own . $product ), $this->synced( $this->synced( $own . $product ) ), sprintf( $registered, 'card' ), $this->synced( sprintf( $registered, 'card' ) ) ) as $pattern ) {
			$html = $show( $pattern );
			$this->assertSame( 'Owner', trim( wp_strip_all_tags( $html ) ) );
			$this->assertStringNotContainsString( 'wp-block-group', $html );
		}
		foreach ( array( $this->synced( $product ), sprintf( $registered, 'product' ), '<!-- wp:block {"ref":999999} /-->', '<!-- wp:pattern {"slug":"plastc-test/none"} /-->' ) as $pattern ) {
			$this->assertSame( '', $show( '<!-- wp:group --><div class="wp-block-group">' . $pattern . '</div><!-- /wp:group -->' ) );
		}
		$this->assertStringContainsString( 'Our page', $this->shown( $this->synced( $product ) ) );

		$itself = $this->synced( $own );
		$id     = (int) filter_var( $itself, FILTER_SANITIZE_NUMBER_INT );
		wp_update_post(
			array(
				'ID'           => $id,
				'post_content' => wp_slash( $own . $itself ),
			)
		);
		$this->assertSame( 'Owner', trim( wp_strip_all_tags( $show( $itself ) ) ) );

		unregister_block_pattern( 'plastc-test/card' );
		unregister_block_pattern( 'plastc-test/product' );
	}

	/**
	 * What is saved in a block with a bound text is not what it shows.
	 */
	public function test_a_bound_text_is_not_judged_by_what_is_saved() {
		$pattern = $this->synced( '<!-- wp:paragraph {"metadata":{"name":"Line","bindings":{"__default":{"source":"core/pattern-overrides"}}}} --><p>Price</p><!-- /wp:paragraph --><!-- wp:post-title /-->' );
		$changed = str_replace( '} /-->', ',"content":{"Line":{"content":"Owner"}}} /-->', $pattern );
		$this->assertSame( 'Owner', $this->text( $this->shop_block( 'single-product', $changed ) ) );
		$this->assertSame( 'Owner', $this->text( $this->shop_block( 'single-product', '<!-- wp:group {"className":"plastc-device"} --><div class="wp-block-group plastc-device">' . $changed . '</div><!-- /wp:group -->' ) ) );

		register_block_bindings_source(
			'plastc-test/words',
			array(
				'label'              => 'Words',
				'get_value_callback' => static function () {
					return 'Owner';
				},
			)
		);
		$bound = '<!-- wp:heading {"metadata":{"bindings":{"content":{"source":"%s","args":{"key":"x"}}}}} --><h2 class="wp-block-heading">Shipping</h2><!-- /wp:heading -->';
		$mine  = sprintf( $bound, 'plastc-test/words' );
		$this->assertSame( 'Owner', $this->text( $this->shop_block( 'single-product', $mine ) ) );
		$this->assertSame( 'Owner', $this->text( '<!-- wp:group {"className":"plastc-shop-section"} --><div class="wp-block-group plastc-shop-section">' . $mine . '</div><!-- /wp:group -->' ) );
		$this->assertSame( '', $this->shown( $this->shop_block( 'single-product', sprintf( $bound, 'core/post-meta' ) ) ) );
		unregister_block_bindings_source( 'plastc-test/words' );
	}

	/**
	 * A product can hold a list of related ones.
	 */
	public function test_a_list_in_a_list_brings_no_second_main_heading() {
		$title  = '<!-- wp:post-title {"level":1} /-->';
		$typed  = '<!-- wp:paragraph --><p>Owner</p><!-- /wp:paragraph -->';
		$inside = $this->shop_block( 'product-collection', $title . $typed );
		foreach ( array( $title . $inside, $inside, $title . $this->shop_block( 'product-collection', $title ), $this->synced( $title ) . $inside ) as $inner ) {
			$this->assertSame( 1, substr_count( $this->shown( $this->shop_block( 'single-product', $inner ), 'page-no-title' ), '<h1' ) );
		}
	}
}
