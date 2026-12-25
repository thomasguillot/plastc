<?php
/**
 * Seeds the Plastc demo shop. Run it after seed.php. Safe to run more than once.
 *
 * Usage: wp eval-file wp-content/themes/plastc/demo/seed-shop.php
 *
 * @package Plastc
 */

if ( ! defined( 'WP_CLI' ) || ! WP_CLI ) {
	exit;
}

require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/media.php';
require_once ABSPATH . 'wp-admin/includes/image.php';
require_once ABSPATH . 'wp-admin/includes/plugin.php';

if ( ! class_exists( 'WooCommerce' ) ) {
	if ( ! file_exists( WP_PLUGIN_DIR . '/woocommerce/woocommerce.php' ) ) {
		WP_CLI::error( 'WooCommerce is not installed. Run: wp plugin install woocommerce' );
	}
	$activated = activate_plugin( 'woocommerce/woocommerce.php' );
	if ( is_wp_error( $activated ) ) {
		WP_CLI::error( $activated->get_error_message() );
	}
	WP_CLI::runcommand( 'eval-file ' . escapeshellarg( __FILE__ ) );
	return;
}

const PLASTC_DEMO_KEY = '_plastc_demo_key';

/**
 * Stops the script when a WordPress call returns an error.
 *
 * @param mixed $result Result of the call.
 * @return mixed The result.
 */
function plastc_shop_check( $result ) {
	if ( is_wp_error( $result ) ) {
		WP_CLI::error( $result->get_error_message() );
	}
	return $result;
}

/**
 * Finds a post that an earlier run created.
 *
 * @param string $key  Demo key.
 * @param string $type Post type.
 * @return int Post ID, or 0.
 */
function plastc_shop_find( $key, $type ) {
	$ids = get_posts(
		array(
			'post_type'   => $type,
			'post_status' => 'any',
			'meta_key'    => PLASTC_DEMO_KEY, // phpcs:ignore WordPress.DB.SlowDBQuery
			'meta_value'  => $key, // phpcs:ignore WordPress.DB.SlowDBQuery
			'numberposts' => 1,
			'fields'      => 'ids',
		)
	);
	return $ids ? (int) $ids[0] : 0;
}

/**
 * Imports a file from media/, replacing the attachment when the file has changed.
 *
 * @param string $file File name.
 * @param string $alt  Alternative text.
 * @return int Attachment ID.
 */
function plastc_shop_media( $file, $alt ) {
	$source = __DIR__ . '/media/' . $file;
	if ( ! is_readable( $source ) ) {
		WP_CLI::error( 'Missing image: media/' . $file );
	}
	$hash = md5_file( $source );
	$key  = 'media:' . $file;
	$id   = plastc_shop_find( $key, 'attachment' );

	if ( $id && ( get_post_meta( $id, '_plastc_demo_hash', true ) !== $hash || ! file_exists( get_attached_file( $id ) ) ) ) {
		wp_delete_attachment( $id, true );
		$id = 0;
	}

	if ( ! $id ) {
		$temp = wp_tempnam( $file );
		copy( $source, $temp );
		$id = plastc_shop_check(
			media_handle_sideload(
				array(
					'name'     => $file,
					'tmp_name' => $temp,
				),
				0,
				pathinfo( $file, PATHINFO_FILENAME )
			)
		);
		update_post_meta( $id, PLASTC_DEMO_KEY, $key );
		update_post_meta( $id, '_plastc_demo_hash', $hash );
	}

	update_post_meta( $id, '_wp_attachment_image_alt', $alt );
	return $id;
}

/**
 * Creates or updates a term.
 *
 * @param string $taxonomy Taxonomy.
 * @param string $name     Term name.
 * @param array  $args     Slug and description.
 * @return int Term ID.
 */
function plastc_shop_term( $taxonomy, $name, array $args = array() ) {
	$args += array( 'slug' => sanitize_title( $name ) );
	$term  = get_term_by( 'slug', $args['slug'], $taxonomy );
	if ( ! $term ) {
		$new = plastc_shop_check( wp_insert_term( $name, $taxonomy, $args ) );
		return (int) $new['term_id'];
	}
	wp_update_term( $term->term_id, $taxonomy, $args + array( 'name' => $name ) );
	return (int) $term->term_id;
}

/**
 * Writes a product description as blocks: paragraphs, then a check list.
 *
 * @param string[] $paragraphs Paragraphs.
 * @param string[] $points     List items.
 * @return string Block markup.
 */
function plastc_shop_description( array $paragraphs, array $points ) {
	$blocks = '';
	foreach ( $paragraphs as $paragraph ) {
		$blocks .= "<!-- wp:paragraph -->\n<p>" . esc_html( $paragraph ) . "</p>\n<!-- /wp:paragraph -->\n\n";
	}
	$items = '';
	foreach ( $points as $point ) {
		$items .= "<!-- wp:list-item -->\n<li>" . esc_html( $point ) . "</li>\n<!-- /wp:list-item -->\n";
	}
	return $blocks . "<!-- wp:list {\"className\":\"is-style-check-list\"} -->\n<ul class=\"wp-block-list is-style-check-list\">" . trim( $items ) . "</ul>\n<!-- /wp:list -->";
}

/**
 * Builds a product attribute from a global one.
 *
 * @param string   $name      Attribute name, without pa_.
 * @param string[] $terms     Term names.
 * @param bool     $variation Whether variations use it.
 * @param int      $position  Position.
 * @return WC_Product_Attribute The attribute.
 */
function plastc_shop_attribute( $name, array $terms, $variation, $position ) {
	$ids = array();
	foreach ( $terms as $term ) {
		$ids[] = (int) get_term_by( 'name', $term, 'pa_' . $name )->term_id;
	}
	$attribute = new WC_Product_Attribute();
	$attribute->set_id( wc_attribute_taxonomy_id_by_name( $name ) );
	$attribute->set_name( 'pa_' . $name );
	$attribute->set_options( $ids );
	$attribute->set_position( $position );
	$attribute->set_visible( true );
	$attribute->set_variation( $variation );
	return $attribute;
}

/**
 * Adds a shipping method to a zone once and sets its options.
 *
 * @param WC_Shipping_Zone $zone     Zone.
 * @param string           $type     Method ID.
 * @param array            $settings Method settings.
 */
function plastc_shop_shipping( $zone, $type, array $settings ) {
	$instance_id = 0;
	foreach ( $zone->get_shipping_methods() as $method ) {
		if ( $method->id === $type ) {
			$instance_id = $method->get_instance_id();
		}
	}
	if ( ! $instance_id ) {
		$instance_id = $zone->add_shipping_method( $type );
	}
	update_option( 'woocommerce_' . $type . '_' . $instance_id . '_settings', $settings );
}

$shop = json_decode( file_get_contents( __DIR__ . '/content/shop/shop.json' ), true );
if ( ! $shop ) {
	WP_CLI::error( 'content/shop/shop.json is missing or not valid JSON.' );
}

$admins = get_users(
	array(
		'role'    => 'administrator',
		'orderby' => 'ID',
		'number'  => 1,
	)
);
wp_set_current_user( $admins[0]->ID );

foreach ( $shop['settings'] as $name => $value ) {
	update_option( $name, $value );
}
update_option( 'woocommerce_onboarding_profile', array( 'skipped' => true ) );
WC_Install::create_pages();

$author = get_user_by( 'login', $shop['page_author'] );
if ( ! $author ) {
	WP_CLI::warning( 'No such author: ' . $shop['page_author'] . '. Run seed.php first to give the shop pages a demo author.' );
}
foreach ( array( 'shop', 'cart', 'checkout', 'myaccount', 'refund_returns' ) as $name ) {
	$page_id = wc_get_page_id( $name );
	if ( $author && $page_id > 0 ) {
		wp_update_post(
			array(
				'ID'          => $page_id,
				'post_author' => $author->ID,
			)
		);
	}
}

foreach ( $shop['attributes'] as $slug => $attribute ) {
	if ( ! wc_attribute_taxonomy_id_by_name( $slug ) ) {
		plastc_shop_check(
			wc_create_attribute(
				array(
					'name'         => $attribute['label'],
					'slug'         => $slug,
					'has_archives' => true,
				)
			)
		);
	}
	if ( ! taxonomy_exists( 'pa_' . $slug ) ) {
		register_taxonomy( 'pa_' . $slug, 'product', array( 'hierarchical' => false ) );
	}
	foreach ( $attribute['terms'] as $order => $term ) {
		update_term_meta( plastc_shop_term( 'pa_' . $slug, $term ), 'order', $order );
	}
}

$categories = array();
foreach ( $shop['categories'] as $order => $category ) {
	$term_id = plastc_shop_term(
		'product_cat',
		$category['name'],
		array(
			'slug'        => $category['slug'],
			'description' => $category['description'],
		)
	);
	update_term_meta( $term_id, 'order', $order );
	$categories[ $category['slug'] ] = $term_id;
}

$media = array();
foreach ( $shop['products'] as $item ) {
	foreach ( $item['images'] as list( $file, $alt ) ) {
		$media[ $file ] = plastc_shop_media( $file, $alt );
	}
}
foreach ( $shop['categories'] as $category ) {
	update_term_meta( $categories[ $category['slug'] ], 'thumbnail_id', $media[ $category['image'] ] );
}

$products = array();
foreach ( $shop['products'] as $order => $item ) {
	$key      = 'product:' . $item['slug'];
	$variable = isset( $item['variable'] );
	$found    = plastc_shop_find( $key, 'product' );
	$product  = $variable ? new WC_Product_Variable( $found ) : new WC_Product_Simple( $found );
	$images   = array();
	foreach ( $item['images'] as list( $file ) ) {
		$images[] = $media[ $file ];
	}
	$tags = array();
	foreach ( $item['tags'] as $tag ) {
		$tags[] = plastc_shop_term( 'product_tag', $tag );
	}

	$product->set_name( $item['name'] );
	$product->set_slug( $item['slug'] );
	$product->set_status( 'publish' );
	$product->set_sku( $item['sku'] );
	$product->set_short_description( $item['summary'] );
	$product->set_description( plastc_shop_description( $item['text'], $item['points'] ) );
	$product->set_category_ids( array( $categories[ $item['category'] ] ) );
	$product->set_tag_ids( $tags );
	$product->set_image_id( array_shift( $images ) );
	$product->set_gallery_image_ids( $images );
	$product->set_featured( $item['featured'] );
	$product->set_date_created( $item['date'] . ' 09:00:00' );
	$product->set_menu_order( $order );
	$product->set_reviews_allowed( true );
	$product->set_weight( $item['weight'] );
	$product->set_length( $item['size'][0] );
	$product->set_width( $item['size'][1] );
	$product->set_height( $item['size'][2] );
	$product->set_total_sales( $item['sales'] );
	$product->set_attributes(
		array(
			plastc_shop_attribute( 'color', $variable ? array_column( $item['variable'], 'color' ) : $item['color'], $variable, 0 ),
			plastc_shop_attribute( 'power', array( $item['power'] ), false, 1 ),
		)
	);

	if ( $variable ) {
		$product->set_default_attributes( array( 'pa_color' => sanitize_title( $item['variable'][0]['color'] ) ) );
	} else {
		$product->set_regular_price( $item['price'] );
		$product->set_sale_price( isset( $item['sale'] ) ? $item['sale'] : '' );
		$product->set_manage_stock( true );
		$product->set_stock_quantity( $item['stock'] );
	}

	$product->update_meta_data( PLASTC_DEMO_KEY, $key );
	$products[ $item['slug'] ] = $product->save();

	if ( $variable ) {
		foreach ( $item['variable'] as $position => $choice ) {
			$variation_key = 'variation:' . $item['slug'] . ':' . sanitize_title( $choice['color'] );
			$variation     = new WC_Product_Variation( plastc_shop_find( $variation_key, 'product_variation' ) );
			$variation->set_parent_id( $products[ $item['slug'] ] );
			$variation->set_attributes( array( 'pa_color' => sanitize_title( $choice['color'] ) ) );
			$variation->set_sku( $item['sku'] . '-' . strtoupper( substr( $choice['color'], 0, 2 ) ) );
			$variation->set_status( 'publish' );
			$variation->set_menu_order( $position );
			$variation->set_regular_price( $choice['price'] );
			$variation->set_manage_stock( true );
			$variation->set_stock_quantity( $choice['stock'] );
			$variation->set_image_id( $media[ $choice['image'] ] );
			$variation->update_meta_data( PLASTC_DEMO_KEY, $variation_key );
			$variation->save();
		}
		WC_Product_Variable::sync( $products[ $item['slug'] ] );
	}
}

foreach ( $shop['products'] as $item ) {
	$product = wc_get_product( $products[ $item['slug'] ] );
	$product->set_upsell_ids( array_values( array_intersect_key( $products, array_flip( $item['upsells'] ) ) ) );
	$product->set_cross_sell_ids( array_values( array_intersect_key( $products, array_flip( $item['cross'] ) ) ) );
	$product->save();
}

foreach ( $shop['reviews'] as list( $slug, $reviewer, $rating, $date, $text ) ) {
	$key      = 'review:' . $slug . ':' . sanitize_title( $reviewer );
	$existing = get_comments(
		array(
			'meta_key'   => PLASTC_DEMO_KEY, // phpcs:ignore WordPress.DB.SlowDBQuery
			'meta_value' => $key, // phpcs:ignore WordPress.DB.SlowDBQuery
			'type'       => 'review',
			'number'     => 1,
			'status'     => 'all',
		)
	);
	$data     = array(
		'comment_post_ID'      => $products[ $slug ],
		'comment_author'       => $reviewer,
		'comment_author_email' => sanitize_title( $reviewer ) . '@yourgroovydomain.com',
		'comment_content'      => $text,
		'comment_type'         => 'review',
		'comment_date'         => $date,
		'comment_date_gmt'     => get_gmt_from_date( $date ),
		'comment_approved'     => 1,
	);
	if ( $existing ) {
		$comment_id = (int) $existing[0]->comment_ID;
		wp_update_comment( wp_slash( array( 'comment_ID' => $comment_id ) + $data ) );
	} else {
		$comment_id = (int) wp_insert_comment( wp_slash( $data ) );
		add_comment_meta( $comment_id, PLASTC_DEMO_KEY, $key );
	}
	update_comment_meta( $comment_id, 'rating', $rating );
	update_comment_meta( $comment_id, 'verified', 1 );
}
foreach ( array_unique( array_column( $shop['reviews'], 0 ) ) as $slug ) {
	wp_update_comment_count_now( $products[ $slug ] );
}

$coupon = new WC_Coupon( $shop['coupon']['code'] );
$coupon->set_code( $shop['coupon']['code'] );
$coupon->set_discount_type( $shop['coupon']['type'] );
$coupon->set_amount( $shop['coupon']['amount'] );
$coupon->set_description( $shop['coupon']['description'] );
$coupon->save();

$zone = null;
foreach ( WC_Shipping_Zones::get_zones() as $data ) {
	if ( $data['zone_name'] === $shop['shipping']['us']['name'] ) {
		$zone = new WC_Shipping_Zone( $data['id'] );
	}
}
if ( ! $zone ) {
	$zone = new WC_Shipping_Zone();
	$zone->set_zone_name( $shop['shipping']['us']['name'] );
	$zone->add_location( 'US', 'country' );
	$zone->save();
}
plastc_shop_shipping(
	$zone,
	'free_shipping',
	array(
		'title'      => 'Free ground shipping',
		'requires'   => 'min_amount',
		'min_amount' => $shop['shipping']['us']['free_min'],
	)
);
plastc_shop_shipping(
	$zone,
	'flat_rate',
	array(
		'title'      => 'Ground, 3 to 5 days',
		'tax_status' => 'none',
		'cost'       => $shop['shipping']['us']['flat'],
	)
);
plastc_shop_shipping(
	new WC_Shipping_Zone( 0 ),
	'flat_rate',
	array(
		'title'      => 'International, 7 to 14 days',
		'tax_status' => 'none',
		'cost'       => $shop['shipping']['world']['flat'],
	)
);

foreach ( $shop['payments'] as $id => $settings ) {
	$option = 'woocommerce_' . $id . '_settings';
	update_option( $option, array( 'enabled' => 'yes' ) + $settings + (array) get_option( $option, array() ) );
}

update_option( 'woocommerce_gateway_order', array_flip( array_keys( $shop['payments'] ) ) );

$menu = plastc_shop_find( 'navigation:primary', 'wp_navigation' );
$page = wc_get_page_id( 'shop' );
if ( $menu && $page > 0 ) {
	$links = array();
	$shown = array();
	foreach ( parse_blocks( get_post( $menu )->post_content ) as $block ) {
		if ( null !== $block['blockName'] ) {
			$links[] = serialize_block( $block );
			$shown[] = isset( $block['attrs']['id'] ) ? (int) $block['attrs']['id'] : 0;
		}
	}
	if ( ! in_array( $page, $shown, true ) ) {
		$link = array(
			'label' => get_the_title( $page ),
			'type'  => 'page',
			'id'    => $page,
			'url'   => wp_make_link_relative( get_permalink( $page ) ),
			'kind'  => 'post-type',
		);
		array_splice( $links, $shop['menu_position'], 0, '<!-- wp:navigation-link ' . serialize_block_attributes( $link ) . ' /-->' );
		wp_update_post(
			wp_slash(
				array(
					'ID'           => $menu,
					'post_content' => implode( "\n", $links ),
				)
			)
		);
	}
}

wc_delete_product_transients();
WC_Cache_Helper::get_transient_version( 'shipping', true );
flush_rewrite_rules();
wp_cache_flush();

WP_CLI::success(
	sprintf(
		'Seeded %d products, %d categories, %d reviews, 1 coupon, 2 payment methods and shipping at %s',
		count( $products ),
		count( $categories ),
		count( $shop['reviews'] ),
		get_permalink( $page )
	)
);
