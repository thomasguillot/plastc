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
			'their own terms'       => array( 'shop-shipping', '#Orders ship within[^<]*#', 'Owner', array( 'Shipping' ), array( 'Returns', '[number]' ) ),
			'another heading'       => array( 'shop-best-sellers', '#Best sellers#', 'Owner', array(), array( 'All products', 'Our page' ) ),
			'a text beside a list'  => array( 'shop-categories', '#(?=<!-- wp:woocommerce/product-categories)#', $own, array(), array( 'Browse' ) ),
			'their own sale'        => array( 'shop-sale-band', '#<strong>.*?</strong>.*?(?=</p>)#', 'Owner', array( 'Sale' ), array( 'Go to the shop' ) ),
			'another button'        => array( 'shop-new-arrivals', '#All products#', 'Owner', array(), array( 'New arrivals', 'Our page' ) ),
			'a picture for a list'  => array( 'shop-featured', '#<!-- wp:woocommerce/product-collection.*<!-- /wp:woocommerce/product-collection -->#s', '<!-- wp:image --><figure class="wp-block-image"><img src="oak.jpg" alt="Owner"/></figure><!-- /wp:image -->', array(), array( 'Our page' ) ),
			'text outside a block'  => array( 'shop-reviews', '#</div>\s*<!-- /wp:group -->\s*$#', '<p>Owner</p>$0', array(), array( 'What people say' ) ),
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
}
