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
		$this->assertStringNotContainsString( 'wp-block-column', $html, 'One column is no column.' );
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
		$id     = parse_blocks( $itself )[0]['attrs']['ref'];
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

	/**
	 * Data for test_a_box_keeps_what_somebody_set_on_it().
	 *
	 * @return array[]
	 */
	public function data_boxes_around_a_product() {
		$group = '<!-- wp:group {"style":{"background":%s}} --><div class="wp-block-group">%%s</div><!-- /wp:group -->';
		$cover = '<!-- wp:cover %s --><div class="wp-block-cover">%s<div class="wp-block-cover__inner-container">%%s</div></div><!-- /wp:cover -->';

		return array(
			'a background picture'    => array( sprintf( $group, '{"backgroundImage":{"url":"https://example.com/oak.jpg","id":7,"source":"file"}}' ), 'oak.jpg' ),
			'a picture as a text'     => array( sprintf( $group, '{"backgroundImage":"url(https://example.com/oak.jpg)"}' ), 'oak.jpg' ),
			'a gradient'              => array( sprintf( $group, '{"gradient":"linear-gradient(red,blue)"}' ), '' ),
			'a gradient as a picture' => array( sprintf( $group, '{"backgroundImage":"linear-gradient(red,blue)"}' ), '' ),
			'a video of a Cover'      => array( sprintf( $cover, '{"url":"https://example.com/oak.mp4","backgroundType":"video"}', '<video class="wp-block-cover__video-background" autoplay muted loop playsinline src="https://example.com/oak.mp4"></video>' ), 'oak.mp4' ),
			'an embed of a Cover'     => array( sprintf( $cover, '{"url":"https://example.com/oak","backgroundType":"embed-video"}', '<figure class="wp-block-embed wp-block-cover__embed-background"><div class="wp-block-embed__wrapper">https://example.com/oak</div></figure>' ), 'example.com/oak' ),
			'a fixed picture'         => array( sprintf( $cover, '{"url":"https://example.com/oak.jpg","hasParallax":true}', '<div class="wp-block-cover__image-background has-parallax" style="background-image:url(https://example.com/oak.jpg)"></div>' ), 'oak.jpg' ),
			'a color of a Cover'      => array( sprintf( $cover, '{"customOverlayColor":"#aa3311"}', '<span aria-hidden="true" class="wp-block-cover__background" style="background-color:#aa3311"></span>' ), '' ),
			'a summary of Details'    => array( '<!-- wp:details --><details class="wp-block-details"><summary>Owner</summary>%s</details><!-- /wp:details -->', 'Owner' ),
			'a menu item'             => array( '<!-- wp:navigation {"overlayMenu":"never"} --><!-- wp:navigation-submenu {"label":"Owner","url":"/visit/"} -->%s<!-- /wp:navigation-submenu --><!-- /wp:navigation -->', 'Owner' ),
			'a box of a plugin'       => array( '<!-- wp:example/box {"words":"Owner"} --><div class="example-box">%s</div><!-- /wp:example/box -->', 'example-box' ),
		);
	}

	/**
	 * WordPress saves some of what a person chooses only in the attributes of a block.
	 *
	 * @dataProvider data_boxes_around_a_product
	 *
	 * @param string $box   Box, with a place for the product.
	 * @param string $stays Markup that has to show, or nothing when the box goes.
	 */
	public function test_a_box_keeps_what_somebody_set_on_it( $box, $stays ) {
		$inside  = $this->shop_block( 'single-product', sprintf( $box, '<!-- wp:post-title /-->' ) );
		$section = '<!-- wp:group {"className":"plastc-shop-section"} --><div class="wp-block-group plastc-shop-section">' . sprintf( $box, $this->shop_block( 'single-product', '<!-- wp:post-title /-->' ) ) . '</div><!-- /wp:group -->';
		foreach ( array( $inside, $section ) as $saved ) {
			$html = $this->shown( $saved );
			$this->assertStringNotContainsString( 'Our page', $html );
			if ( $stays ) {
				$this->assertStringContainsString( $stays, $html );
			} else {
				$this->assertSame( '', $html );
			}
		}
	}

	/**
	 * The picture can also be on the section itself.
	 */
	public function test_a_section_of_the_theme_keeps_its_background_picture() {
		$saved = str_replace( '"style":{"spacing"', '"style":{"background":{"backgroundImage":{"url":"https://example.com/oak.jpg"}},"spacing"', $this->saved_pattern( 'shop-hero' ), $count );
		$this->assertSame( 1, $count );
		$html = $this->shown( $saved );
		$this->assertStringContainsString( 'oak.jpg', $html );
		$this->assertStringNotContainsString( 'Our page', $html );
	}

	/**
	 * Data for test_a_block_without_a_saved_text_stays().
	 *
	 * @return array[]
	 */
	public function data_blocks_without_a_text() {
		return array(
			'an embed'     => array( '<!-- wp:embed {"url":"https://example.com/oak","type":"rich"} --><figure class="wp-block-embed"><div class="wp-block-embed__wrapper">https://example.com/oak</div></figure><!-- /wp:embed -->', 'example.com/oak' ),
			'a file'       => array( '<!-- wp:file {"href":"https://example.com/oak.pdf","showDownloadButton":false} --><div class="wp-block-file"><a href="https://example.com/oak.pdf"></a></div><!-- /wp:file -->', 'oak.pdf' ),
			'social icons' => array( '<!-- wp:social-links --><ul class="wp-block-social-links"><!-- wp:social-link {"url":"https://example.com/oak","service":"chain"} /--></ul><!-- /wp:social-links -->', 'example.com/oak' ),
			'a search'     => array( '<!-- wp:search {"label":"Owner"} /-->', 'Owner' ),
			'a shortcode'  => array( "<!-- wp:shortcode -->\n[owner]\n<!-- /wp:shortcode -->", '[owner]' ),
			'custom HTML'  => array( '<!-- wp:html --><hr class="owner"><!-- /wp:html -->', 'class="owner"' ),
		);
	}

	/**
	 * These show something, although no text of them is saved.
	 *
	 * @dataProvider data_blocks_without_a_text
	 *
	 * @param string $block Block of the owner.
	 * @param string $stays Markup that has to show.
	 */
	public function test_a_block_without_a_saved_text_stays( $block, $stays ) {
		$group = '<!-- wp:group {"className":"%1$s"} --><div class="wp-block-group %1$s">%2$s</div><!-- /wp:group -->';
		$this->assertStringContainsString( $stays, $this->shown( $this->shop_block( 'single-product', sprintf( $group, 'box', $block . '<!-- wp:post-title /-->' ) ) ) );
		$this->assertStringContainsString( $stays, $this->shown( sprintf( $group, 'plastc-shop-section', $block ) ) );
	}

	/**
	 * An Avatar shows the author of the page, or a person that somebody chose.
	 */
	public function test_only_an_avatar_of_a_chosen_person_stays() {
		$user   = self::factory()->user->create( array( 'display_name' => 'Owner' ) );
		$avatar = '<!-- wp:avatar %s/-->';
		$this->assertStringContainsString( 'wp-block-avatar', $this->shown( $this->shop_block( 'single-product', sprintf( $avatar, '{"userId":' . $user . '} ' ) ) ) );
		$this->assertSame( '', $this->shown( $this->shop_block( 'single-product', sprintf( $avatar, '' ) ) ) );
	}

	/**
	 * Data for test_a_synced_pattern_that_is_not_public_shows_nothing().
	 *
	 * @return array[]
	 */
	public function data_patterns_that_are_not_public() {
		return array(
			'a draft'          => array( array( 'post_status' => 'draft' ) ),
			'private'          => array( array( 'post_status' => 'private' ) ),
			'in the trash'     => array( array( 'post_status' => 'trash' ) ),
			'with a password'  => array( array( 'post_password' => 'secret' ) ),
			'an ordinary page' => array( array( 'post_type' => 'page' ) ),
		);
	}

	/**
	 * WordPress shows only a published synced pattern, and a product must not open another way to one.
	 *
	 * @dataProvider data_patterns_that_are_not_public
	 *
	 * @param array $change What is different from a synced pattern that shows.
	 */
	public function test_a_synced_pattern_that_is_not_public_shows_nothing( $change ) {
		$block = $this->synced( '<!-- wp:paragraph --><p>Owner</p><!-- /wp:paragraph -->' );
		$saved = $this->shop_block( 'single-product', $block );
		$this->assertStringContainsString( 'Owner', $this->shown( $saved ) );

		$id = wp_update_post( array( 'ID' => parse_blocks( $block )[0]['attrs']['ref'] ) + $change );
		$this->assertGreaterThan( 0, $id );
		$this->assertSame( '', $this->shown( $saved ) );
	}

	/**
	 * The pages of a product list would be those of the posts of the site.
	 */
	public function test_a_product_list_brings_no_pages_of_posts() {
		self::factory()->post->create_many( 3 );
		update_option( 'posts_per_page', 1 );
		$pages = '<!-- wp:query-pagination --><!-- wp:query-pagination-previous /--><!-- wp:query-pagination-numbers /--><!-- wp:query-pagination-next /--><!-- /wp:query-pagination -->';
		$list  = $this->shop_block( 'product-collection', '<!-- wp:post-title /-->' );
		$typed = '<!-- wp:paragraph --><p>Owner</p><!-- /wp:paragraph -->';
		$this->go_to( home_url( '/' ) );
		$this->assertStringContainsString( 'page-numbers', do_blocks( $pages ) );

		$this->assertSame( '', trim( do_blocks( str_replace( '</div>', $pages . '</div>', $list ) ) ) );
		$this->assertSame( 'Owner', trim( wp_strip_all_tags( do_blocks( str_replace( '</div>', $typed . $pages . '</div>', $list ) ) ) ) );

		$loop = '<!-- wp:query {"queryId":1,"query":{"perPage":1,"postType":"post","inherit":false}} --><div class="wp-block-query"><!-- wp:post-template --><!-- wp:post-title /--><!-- /wp:post-template -->' . $pages . '</div><!-- /wp:query -->';
		$this->assertStringContainsString( 'page-numbers', do_blocks( $this->shop_block( 'single-product', $loop ) ) );
	}

	/**
	 * Data for test_the_last_column_takes_the_whole_width().
	 *
	 * @return array[]
	 */
	public function data_columns_with_a_product() {
		return array(
			'plain columns'             => array( '', '', '', '', '' ),
			'a class on the columns'    => array( ',"className":"mine"', ' mine', '', '', 'mine' ),
			'a class on the column'     => array( '', '', ',"className":"mine"', ' mine', 'mine' ),
			'a color on the column'     => array( '', '', ',"backgroundColor":"well"', ' has-well-background-color has-background', 'has-well-background-color' ),
			'a picture on the columns'  => array( ',"style":{"background":{"backgroundImage":{"url":"https://example.com/oak.jpg"}}}', '', '', '', 'oak.jpg' ),
			'an anchor on the columns'  => array( '', '" id="mine', '', '', 'id="mine"' ),
			'the wide width on columns' => array( ',"align":"wide"', ' alignwide', '', '', 'alignwide' ),
		);
	}

	/**
	 * Beside a product that is gone, words would stand next to an empty half.
	 *
	 * @dataProvider data_columns_with_a_product
	 *
	 * @param string $columns_set   More attributes of the columns.
	 * @param string $columns_class More classes of the columns.
	 * @param string $column_set    More attributes of the column.
	 * @param string $column_class  More classes of the column.
	 * @param string $stays         What a person gave to one of them, or nothing.
	 */
	public function test_the_last_column_takes_the_whole_width( $columns_set, $columns_class, $column_set, $column_class, $stays ) {
		$column  = '<!-- wp:column {"width":"%1$s"%2$s} --><div class="wp-block-column%3$s" style="padding-top:1px;flex-basis:%1$s">%4$s</div><!-- /wp:column -->';
		$typed   = '<!-- wp:heading --><h2 class="wp-block-heading">Owner</h2><!-- /wp:heading --><!-- wp:paragraph --><p>More</p><!-- /wp:paragraph -->';
		$columns = '<!-- wp:columns {"verticalAlignment":"center"' . $columns_set . '} --><div class="wp-block-columns are-vertically-aligned-center' . $columns_class . '">%s</div><!-- /wp:columns -->';
		$mine    = sprintf( $column, '40%', $column_set, $column_class, $typed );
		$product = sprintf( $column, '60%', '', '', '<!-- wp:post-title /-->' );
		foreach ( array( $product . $mine, $mine . $product, $product . $mine . $product ) as $inside ) {
			$html = $this->shown( $this->shop_block( 'single-product', sprintf( $columns, $inside ) ) );
			$this->assertStringContainsString( 'Owner', $html );
			$this->assertStringContainsString( 'More', $html );
			$this->assertStringNotContainsString( 'flex-basis', $html );
			if ( $stays ) {
				$this->assertStringContainsString( $stays, $html );
				$this->assertSame( 1, preg_match_all( '#class="wp-block-column[ "]#', $html ) );
				$this->assertStringContainsString( 'padding-top:1px', $html );
			} else {
				$this->assertStringNotContainsString( 'wp-block-column', $html );
			}
		}

		$two = $this->shown( $this->shop_block( 'single-product', sprintf( $columns, $mine . $product . $mine ) ) );
		$this->assertSame( 2, substr_count( $two, 'flex-basis:40%' ) );
		$one = $this->shown( $this->shop_block( 'single-product', sprintf( $columns, $mine ) ) );
		$this->assertStringContainsString( 'flex-basis:40%', $one );
	}

	/**
	 * Columns without a product have the layout that somebody gave them.
	 */
	public function test_columns_without_a_product_stay_as_they_are() {
		$column  = '<!-- wp:column {"width":"%1$s"} --><div class="wp-block-column" style="flex-basis:%1$s">%2$s</div><!-- /wp:column -->';
		$typed   = sprintf( $column, '40%', '<!-- wp:paragraph --><p>Owner</p><!-- /wp:paragraph -->' );
		$group   = '<!-- wp:group {"className":"%1$s"} --><div class="wp-block-group %1$s">%2$s</div><!-- /wp:group -->';
		$product = '<!-- wp:post-title /-->';
		$show    = function ( $content ) {
			return preg_replace( '#(wp-container-[a-z-]+-layout-)\S+?(?=[ "])#', '$1', $this->shown( $content ) );
		};
		foreach ( array( '<!-- wp:spacer --><div style="height:100px" aria-hidden="true" class="wp-block-spacer"></div><!-- /wp:spacer -->', '<!-- wp:separator --><hr class="wp-block-separator has-alpha-channel-opacity"/><!-- /wp:separator -->' ) as $space ) {
			$columns = '<!-- wp:columns --><div class="wp-block-columns">' . $typed . sprintf( $column, '60%', $space ) . '</div><!-- /wp:columns -->';
			foreach ( array( $this->shop_block( 'single-product', $columns ), sprintf( $group, 'plastc-shop-section', $columns ) ) as $saved ) {
				$html = $show( $saved );
				$this->assertStringContainsString( 'flex-basis:60%', $html );

				remove_filter( 'render_block_data', 'plastc_hide_shop_content' );
				$this->assertSame( $show( $saved ), $html );
				add_filter( 'render_block_data', 'plastc_hide_shop_content' );
			}
			$this->assertStringContainsString( 'flex-basis:60%', $this->shown( $this->shop_block( 'single-product', $columns . $product ) ) );

			$empty = str_replace( '<p>Owner</p>', '<p></p>', $columns );
			$this->assertSame( '', $this->shown( $this->shop_block( 'single-product', sprintf( $group, 'box', $empty . $product ) ) ) );
		}
	}

	/**
	 * A Cover without the picture of the product and without words is an empty gray box.
	 */
	public function test_a_cover_with_only_the_picture_of_the_product_goes() {
		$cover = '<!-- wp:cover {"useFeaturedImage":true,"dimRatio":50} --><div class="wp-block-cover"><span aria-hidden="true" class="wp-block-cover__background has-background-dim"></span><div class="wp-block-cover__inner-container">%s</div></div><!-- /wp:cover -->';
		$text  = '<!-- wp:paragraph --><p>%s</p><!-- /wp:paragraph -->';
		foreach ( array( sprintf( $text, '' ), '' ) as $inside ) {
			$this->assertSame( '', $this->shown( $this->shop_block( 'single-product', '<!-- wp:post-title /-->' . sprintf( $cover, $inside ) ) ) );
		}

		$html = $this->shown( $this->shop_block( 'single-product', '<!-- wp:post-title /-->' . sprintf( $cover, sprintf( $text, 'Owner' ) ) ) );
		$this->assertStringContainsString( 'wp-block-cover', $html );
		$this->assertStringContainsString( 'Owner', $html );
	}
}
