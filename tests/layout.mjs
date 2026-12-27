/**
 * Checks in a browser that content of any length fits on the screen: the header
 * stays in reach of a long site name, long words and price ranges stay in their
 * panels, a wide or square logo stays readable, no page scrolls sideways, and headings, labels, lines and frames do
 * not show with nothing to go with them. The posts and the header are checked
 * with and without WooCommerce.
 *
 * Run bin/install-wordpress.sh first.
 *
 * Usage: node tests/layout.mjs
 */

/* eslint-disable no-console -- command-line script. */
import { chromium } from 'playwright';
import { SITE, serve, signIn, wp } from './site.mjs';

// 640 pixels is a window of 1280 at 200% zoom, 320 the same window at 400%.
const WIDTHS = [ 320, 390, 599, 600, 640, 700, 768, 782, 1023, 1024, 1280 ];
const LONG_WORD = 'Rechtsschutzversicherungsgesellschaften';
const NAMES = [
	'Plastc',
	'The Millfield and Lower Marlow Community Gazette and Herald',
];

const POST = `
<!-- wp:heading --><h2 class="wp-block-heading">${ LONG_WORD }</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>https://example.test/${ LONG_WORD.repeat( 2 ) }</p><!-- /wp:paragraph -->
<!-- wp:details --><details class="wp-block-details"><summary>https://example.test/${ LONG_WORD.repeat(
	2
) }</summary></details><!-- /wp:details -->
<!-- wp:paragraph {"className":"is-style-badge"} --><p class="is-style-badge">${ LONG_WORD }</p><!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"is-style-tag"} --><p class="is-style-tag">${ LONG_WORD }</p><!-- /wp:paragraph -->`;

// Runs in WordPress. Prints the IDs of a wordmark and a square mark.
const LOGOS = `
require_once ABSPATH . 'wp-admin/includes/image.php';
$ids = array();
foreach ( array( 'wide' => array( 600, 150 ), 'square' => array( 400, 400 ) ) as $shape => list( $width, $height ) ) {
	$image = imagecreatetruecolor( $width, $height );
	ob_start();
	imagepng( $image );
	$file = wp_upload_bits( "plastc-$shape.png", null, ob_get_clean() )['file'];
	$ids[ $shape ] = wp_insert_attachment( array( 'post_mime_type' => 'image/png', 'post_title' => $shape ), $file );
	wp_update_attachment_metadata( $ids[ $shape ], wp_generate_attachment_metadata( $ids[ $shape ], $file ) );
}
echo wp_json_encode( $ids );`;

// Runs in WordPress. Prints the addresses to check.
const CONTENT = `
$word = '${ LONG_WORD }';
$category = wp_insert_term( $word, 'category' )['term_id'];
$urls = array();
foreach ( array( 1, 2, 3 ) as $day ) {
	$post = wp_insert_post( array( 'post_title' => "$word $day", 'post_status' => 'publish', 'post_date' => "2026-01-0$day 12:00:00", 'post_content' => '${ POST }', 'post_category' => array( $category ), 'tags_input' => array( $word ), 'post_author' => 1 ) );
	$urls["Post $day"] = get_permalink( $post );
}
$comment = array( 'comment_post_ID' => $post, 'comment_author' => $word, 'comment_content' => $word, 'comment_approved' => 1 );
wp_insert_comment( $comment );
wp_insert_comment( array( 'comment_parent' => wp_insert_comment( $comment ) ) + $comment );
$urls['Page'] = get_permalink( wp_insert_post( array( 'post_type' => 'page', 'post_title' => $word, 'post_status' => 'publish', 'post_content' => '${ POST }' ) ) );
$protected = wp_insert_post( array( 'post_title' => 'Protected', 'post_status' => 'publish', 'post_password' => 'secret', 'post_date' => '2026-01-04 12:00:00' ) );
wp_set_object_terms( $protected, array(), 'category' );
$urls['Protected post'] = get_permalink( $protected );
$urls['Archive'] = get_category_link( $category );
$urls['Blog'] = home_url( '/' );
echo wp_json_encode( $urls );`;

const STORE = `
$word = '${ LONG_WORD }';
update_option( 'woocommerce_coming_soon', 'no' );
wp_update_user( array( 'ID' => 1, 'display_name' => $word ) );
$category = wp_insert_term( $word, 'product_cat' )['term_id'];
$ranges = array();
foreach ( array( 'Lamp', 'Shelf' ) as $name ) {
	$color = new WC_Product_Attribute();
	$color->set_name( 'Color' );
	$color->set_options( array( 'Red', 'Blue' ) );
	$color->set_variation( true );
	$range = new WC_Product_Variable();
	$range->set_name( $name );
	$range->set_category_ids( array( $category ) );
	$range->set_attributes( array( $color ) );
	$range->save();
	foreach ( array( 'Red' => '1299', 'Blue' => '2499' ) as $option => $price ) {
		$variation = new WC_Product_Variation();
		$variation->set_parent_id( $range->get_id() );
		$variation->set_attributes( array( 'color' => $option ) );
		$variation->set_regular_price( $price );
		$variation->save();
	}
	WC_Product_Variable::sync( $range->get_id() );
}
$bare = new WC_Product_Simple();
$bare->set_name( $word );
$bare->set_regular_price( '5' );
$bare->set_category_ids( array( $category ) );
$bare->save();
$mug = new WC_Product_Simple();
$mug->set_name( 'Hand-thrown stoneware coffee mug with walnut lid, large, speckled white glaze' );
$mug->set_regular_price( '2498' );
$mug->save();
$order = wc_create_order( array( 'customer_id' => 1 ) );
$order->add_product( $bare );
$order->add_product( $mug );
$order->calculate_totals();
$order->update_status( 'processing' );
echo wp_json_encode( array(
	'Product' => get_permalink( $bare->get_id() ),
	'Order confirmation' => $order->get_checkout_order_received_url(),
	'Order in the account' => $order->get_view_order_url(),
	'Cart shortcode' => add_query_arg( 'add-to-cart', $mug->get_id(), get_permalink( wp_insert_post( array( 'post_type' => 'page', 'post_title' => 'Basket', 'post_status' => 'publish', 'post_content' => '[woocommerce_cart]' ) ) ) ),
	'Account' => wc_get_page_permalink( 'myaccount' ),
	'Categories' => get_permalink( wp_insert_post( array( 'post_type' => 'page', 'post_title' => 'Categories', 'post_status' => 'publish', 'post_content' => '<!-- wp:pattern {"slug":"plastc/shop-categories"} /-->' ) ) ),
	'Shop' => wc_get_page_permalink( 'shop' ),
) );`;

// Deletes what the two above made.
const CLEAN = `
global $wpdb;
foreach ( wc_get_orders( array( 'limit' => -1 ) ) as $order ) {
	$order->delete( true );
}
foreach ( $wpdb->get_col( $wpdb->prepare( "SELECT ID FROM $wpdb->posts WHERE ID > %d", LAST ) ) as $post ) {
	wp_delete_post( $post, true );
}
foreach ( get_terms( array( 'name' => '${ LONG_WORD }', 'hide_empty' => false ) ) as $term ) {
	wp_delete_term( $term->term_id, $term->taxonomy );
}
delete_option( 'site_logo' );
wp_update_user( array( 'ID' => 1, 'display_name' => 'admin' ) );`;

// Runs in the page. Names what does not fit.
const misfits = () => {
	const { clientWidth, scrollWidth } = document.documentElement;
	const header = document.querySelector( 'header.wp-block-template-part' );
	const found = [
		'.wp-block-site-title a',
		'.wp-block-navigation__responsive-container-open',
		'.wp-block-page-list > li:last-child > a',
		'.wp-block-search__input',
		'.wc-block-customer-account__link',
		'.wc-block-mini-cart__button',
	].filter( ( selector ) => {
		const element = header.querySelector( selector );
		if ( ! element?.checkVisibility() ) {
			return false;
		}
		const { left, right } = element.getBoundingClientRect();
		return left < 0 || right > clientWidth;
	} );

	// A panel can hide or cut off what is too wide for it.
	for ( const [ inner, outer ] of [
		[ '.plastc-module .is-style-lcd', '.wc-block-product' ],
		[
			'.wc-block-order-confirmation-totals__table',
			'.wc-block-order-confirmation-totals',
		],
		[ '.order_details', '.woocommerce-order-details' ],
	] ) {
		for ( const element of document.querySelectorAll( inner ) ) {
			const panel = element.closest( outer );
			if (
				panel &&
				element.getBoundingClientRect().right >
					panel.getBoundingClientRect().right
			) {
				found.push( inner );
			}
		}
	}

	// An amount or the label of a cell on more than one line cannot be read at a glance.
	for ( const amount of document.querySelectorAll(
		'.wp-site-blocks .woocommerce-Price-amount'
	) ) {
		const range = document.createRange();
		range.selectNodeContents( amount );
		const { height } = range.getBoundingClientRect();
		const { fontSize } = window.getComputedStyle( amount );
		if ( amount.checkVisibility() && height > 2 * parseFloat( fontSize ) ) {
			found.push( `${ amount.textContent } on more than one line` );
		}
	}
	for ( const cell of document.querySelectorAll( 'td[data-title]' ) ) {
		const { height, fontSize } = window.getComputedStyle(
			cell,
			'::before'
		);
		if ( parseFloat( height ) > 2 * parseFloat( fontSize ) ) {
			found.push( `${ cell.dataset.title } on more than one line` );
		}
	}

	if ( scrollWidth > clientWidth ) {
		found.push( `the page, ${ scrollWidth }px wide` );
	}
	return [ ...new Set( found ) ];
};

const problems = [];
const stop = await serve();
const browser = await chromium.launch();
const title = wp( 'option', 'get', 'blogname' ).trim();
wp( 'plugin', 'activate', 'woocommerce' );
const last = wp(
	'eval',
	'global $wpdb; echo $wpdb->get_var( "SELECT MAX(ID) FROM $wpdb->posts" );'
).trim();
try {
	const page = await signIn( browser );
	// Pictures of commenters come from another site, which can keep a page waiting.
	await page.route(
		( url ) => url.origin !== SITE,
		( route ) => route.abort()
	);
	const run = ( code ) =>
		JSON.parse(
			wp( 'eval', code, '--user=admin' ).trim().split( '\n' ).pop()
		);
	const check = async ( name, url ) => {
		await page.goto( url );
		for ( const width of WIDTHS ) {
			await page.setViewportSize( { width, height: 800 } );
			for ( const misfit of await page.evaluate( misfits ) ) {
				problems.push( `${ name } at ${ width }: ${ misfit }` );
			}
		}
	};

	// A logo is 28 pixels high, and keeps its shape.
	const logos = run( LOGOS );
	const checkLogo = async ( name, url, shape ) => {
		await check( name, url );
		for ( const width of WIDTHS ) {
			await page.setViewportSize( { width, height: 800 } );
			const box = await page
				.locator( 'header .wp-block-site-logo img' )
				.boundingBox();
			const ratio = shape === 'wide' ? 4 : 1;
			if (
				Math.abs( box.height - 28 ) > 0.5 ||
				Math.abs( box.width / box.height - ratio ) > 0.1
			) {
				problems.push(
					`${ name } at ${ width }: a logo of ${ box.width } by ${ box.height }`
				);
			}
		}
	};

	const reportIfShown = async ( selector, problem ) => {
		if ( await page.locator( selector ).first().isVisible() ) {
			problems.push( problem );
		}
	};

	await page.goto( `${ SITE }/?p=1` );
	await reportIfShown( '.plastc-more', 'More posts shows on the only post' );

	const store = run( STORE );
	const content = run( CONTENT );
	await page.goto( content.Blog );
	await reportIfShown(
		'.plastc-log-row:has-text("Protected") .plastc-log-date',
		'A post without a date shows an empty readout'
	);
	await page.goto( content[ 'Protected post' ] );
	for ( const label of [ 'Published', 'Filed under' ] ) {
		await reportIfShown(
			`.plastc-label-strip > :has-text("${ label }")`,
			`${ label } shows without anything under it`
		);
	}
	await page.goto( content[ 'Post 1' ] );
	if ( ! ( await page.locator( '.plastc-more' ).isVisible() ) ) {
		problems.push( 'More posts is hidden on a blog with other posts' );
	}
	const grouped = await page.evaluate( () => {
		const list = document.querySelector( '.plastc-more > ul' );
		list.classList.remove( 'plastc-log' );
		const box = document.createElement( 'div' );
		list.replaceWith( box );
		box.append( list );
		return list.checkVisibility();
	} );
	if ( ! grouped ) {
		problems.push( 'More posts is hidden when its list is in a Group' );
	}
	for ( const [ name, url ] of Object.entries( store ) ) {
		await check( name, url );
	}

	await page.goto( store.Categories );
	await reportIfShown(
		'.plastc-shop-categories img',
		'A category without a picture shows a placeholder'
	);

	await page.goto( store.Shop );
	await page.click( '.wp-block-woocommerce-product-filter-price button' );
	for ( const cut of await page
		.locator( '.wc-block-product-filter-price-slider input[type="text"]' )
		.evaluateAll( ( fields ) =>
			fields
				.filter(
					( { clientWidth, scrollWidth } ) =>
						! clientWidth || scrollWidth > clientWidth
				)
				.map( ( { value } ) => value )
		) ) {
		problems.push( `The price filter cuts off ${ cut }` );
	}

	await page.goto( store.Product );
	await reportIfShown(
		'.wp-block-woocommerce-product-meta',
		'A product without a summary or a code shows a line under its name'
	);
	for ( const heading of [ 'Description', 'Specifications' ] ) {
		if (
			await page
				.getByRole( 'heading', { name: heading, exact: true } )
				.isVisible()
		) {
			problems.push( `${ heading } shows without anything under it` );
		}
	}
	const shown = await page.evaluate( () => {
		const note = document.createElement( 'p' );
		note.textContent = 'Ships within two days.';
		document.querySelector( '.plastc-sheet' ).append( note );
		return note.checkVisibility();
	} );
	if ( ! shown ) {
		problems.push( 'A paragraph beside the product sections is hidden' );
	}

	for ( const state of [ 'deactivate', 'activate' ] ) {
		wp( 'plugin', state, 'woocommerce' );
		for ( const [ name, url ] of Object.entries( content ) ) {
			await check( `${ name }, store ${ state }d`, url );
		}
		for ( const name of NAMES ) {
			wp( 'option', 'update', 'blogname', name );
			await check( `"${ name }", store ${ state }d`, content.Page );
		}
		for ( const [ shape, id ] of Object.entries( logos ) ) {
			wp( 'option', 'update', 'site_logo', String( id ) );
			await checkLogo(
				`${ shape } logo, store ${ state }d`,
				content.Page,
				shape
			);
		}
		wp( 'option', 'delete', 'site_logo' );
	}
} finally {
	await browser.close();
	stop();
	wp( 'option', 'update', 'blogname', title );
	wp( 'plugin', 'activate', 'woocommerce' );
	wp( 'eval', CLEAN.replace( 'LAST', last ), '--user=admin' );
}

console.log( problems.join( '\n' ) || 'Everything fits' );
process.exitCode = problems.length ? 1 : 0;
