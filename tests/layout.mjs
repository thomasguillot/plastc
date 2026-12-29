/**
 * Checks in a browser that content of any length fits on the screen: the header
 * stays in reach of a long site name, long words and price ranges stay in their
 * panels, no page scrolls sideways, and headings, labels, lines and frames do
 * not show with nothing to go with them. A logo of any shape stays readable in
 * the headers, on the coming soon page and in the editor, where a drag saves the
 * width on the screen. The posts and the header are checked with and without
 * WooCommerce.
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

// The shapes of logos people have, with their width for a height of one.
const SHAPES = { square: 1, x3: 3, x5: 5, x6: 6, tall: 0.25 };
const LOGO_WIDTHS = [ 320, 360, 390, 768, 1023, 1024, 1440 ];

// Runs in WordPress. Prints the logos, a product and the checkout.
const LOGOS = `
require_once ABSPATH . 'wp-admin/includes/image.php';
$logos = array();
$shapes = array( 'square' => array( 400, 400 ), 'x3' => array( 600, 200 ), 'x5' => array( 600, 120 ), 'x6' => array( 600, 100 ), 'tall' => array( 100, 400 ) );
foreach ( $shapes as $shape => list( $width, $height ) ) {
	$image = imagecreatetruecolor( $width, $height );
	ob_start();
	imagepng( $image );
	$files = array(
		'png' => ob_get_clean(),
		// Without a width and a height, as SVG files often come.
		'svg' => "<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 $width $height'><rect width='$width' height='$height'/></svg>",
	);
	foreach ( $files as $type => $bytes ) {
		$file = wp_upload_dir()['path'] . "/plastc-$shape.$type";
		file_put_contents( $file, $bytes );
		$id = wp_insert_attachment( array( 'post_mime_type' => 'png' === $type ? 'image/png' : 'image/svg+xml', 'post_title' => "$shape $type" ), $file );
		if ( 'png' === $type ) {
			wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $file ) );
		}
		$logos[] = array( 'id' => $id, 'shape' => $shape, 'type' => $type );
	}
}
$product = new WC_Product_Simple();
$product->set_name( 'Mug' );
$product->set_regular_price( '5' );
echo wp_json_encode( array( 'logos' => $logos, 'product' => $product->save(), 'checkout' => wc_get_checkout_url() ) );`;

// Runs in the page. Measures the header, or the top of the coming soon page.
const logoAndKeys = () => {
	const root =
		document.querySelector( '.plastc-coming-soon' ) ||
		document.querySelector( 'header' );
	const box = ( selector ) => {
		const element = root.querySelector( selector );
		return element?.checkVisibility()
			? element.getBoundingClientRect()
			: null;
	};
	const logo = box( '.wp-block-site-logo img' );
	const menu = box( '.wp-block-navigation__responsive-container-open' );
	const cart = box( '.wc-block-mini-cart__button' );
	const login = box( '.wp-block-button__link' );
	const { clientWidth, scrollWidth } = document.documentElement;
	return {
		width: logo?.width ?? 0,
		height: logo?.height ?? 0,
		stagger: menu && cart ? Math.abs( menu.top - cart.top ) : 0,
		login: login?.height ?? 0,
		overflow: scrollWidth - clientWidth,
	};
};

// A logo is 28 pixels high. A wide one gives way on a small screen, but stays readable.
const logoProblems = ( { shape }, named, width, found ) => {
	const problems = [];
	const ratio = SHAPES[ shape ];
	const drawn = Math.min( found.height, found.width / ratio );
	let lowest = 28;
	if ( ratio > 1 && width < 768 ) {
		lowest = named ? 16 : 25;
	}
	if ( Math.abs( found.height - 28 ) > 0.5 || drawn < lowest - 0.5 ) {
		problems.push( `a logo of ${ found.width } by ${ found.height }` );
	}
	if ( width < 600 && found.stagger > 2 ) {
		problems.push( 'the menu and cart buttons are not in one row' );
	}
	if ( found.login > 45 ) {
		problems.push( 'Log in is on more than one line' );
	}
	if ( found.overflow > 0 ) {
		problems.push( 'the page scrolls sideways' );
	}
	return problems;
};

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
update_option( 'woocommerce_coming_soon', 'no' );
wp_update_user( array( 'ID' => 1, 'display_name' => 'admin' ) );`;

// Runs in the page. Names what does not fit.
const misfits = () => {
	const { clientWidth, scrollWidth } = document.documentElement;
	const header = document.querySelector( 'header.wp-block-template-part' );
	const found = [
		'.wp-block-site-title a',
		'.wp-block-navigation__responsive-container-open',
		'.wp-block-page-list > li:last-child > a',
		'.wp-block-search__button',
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
	}

	const { logos, product, checkout } = run( LOGOS );
	const context = await browser.newContext();
	const visitor = await context.newPage();
	await visitor.route(
		( url ) => url.origin !== SITE,
		( route ) => route.abort()
	);
	await visitor.goto( `${ SITE }/?add-to-cart=${ product }` );
	for ( const state of [ 'activate', 'deactivate' ] ) {
		wp( 'plugin', state, 'woocommerce' );
		const places =
			state === 'activate'
				? {
						Header: [ content.Page, 'no' ],
						Checkout: [ checkout, 'no' ],
						'Coming soon': [ store.Shop, 'yes' ],
					}
				: { Header: [ content.Page, 'no' ] };
		for ( const logo of logos ) {
			wp( 'option', 'update', 'site_logo', String( logo.id ) );
			for ( const [ place, [ url, comingSoon ] ] of Object.entries(
				places
			) ) {
				wp( 'option', 'update', 'woocommerce_coming_soon', comingSoon );
				// The Site Title block prints nothing for a site without a name.
				for ( const siteName of [ 'Plastc', '' ] ) {
					wp( 'option', 'update', 'blogname', siteName );
					await visitor.goto( url );
					for ( const width of LOGO_WIDTHS ) {
						await visitor.setViewportSize( { width, height: 800 } );
						const found = await visitor.evaluate( logoAndKeys );
						for ( const problem of logoProblems(
							logo,
							siteName !== '',
							width,
							found
						) ) {
							problems.push(
								`${ place }, ${ logo.shape } ${ logo.type } logo, ${
									siteName ? 'with' : 'without'
								} a name, store ${ state }d, at ${ width }: ${ problem }`
							);
						}
					}
				}
			}
		}
	}
	await context.close();

	// The editor shows a logo as visitors see it, with no empty box around it.
	wp( 'plugin', 'activate', 'woocommerce' );
	wp( 'option', 'update', 'blogname', 'Plastc' );
	wp( 'option', 'delete', 'site_logo' );
	await page.setViewportSize( { width: 1440, height: 900 } );
	const editPart = ( part ) =>
		page.goto(
			`${ SITE }/wp-admin/site-editor.php?postType=wp_template_part&postId=plastc%2F%2F${ part }&canvas=edit`
		);
	const logoBlock = page
		.frameLocator( 'iframe[name="editor-canvas"]' )
		.locator( '.wp-block-site-logo' );
	const logoBox = logoBlock.locator( '.components-resizable-box__container' );
	const dragLogo = async () => {
		await logoBox.click();
		const { x, y, width, height } = await logoBox.boundingBox();
		await page.mouse.move( x + width, y + height / 2 );
		await page.mouse.down();
		await page.mouse.move( x + width + 20, y + height / 2, { steps: 4 } );
		await page.mouse.up();
		return page.evaluate( () => {
			const { getBlocksByName, getBlockAttributes } =
				window.wp.data.select( 'core/block-editor' );
			const [ logo ] = getBlocksByName( 'core/site-logo' );
			return getBlockAttributes( logo ).width;
		} );
	};
	// On a new site a welcome guide covers the editor.
	await page.goto( `${ SITE }/wp-admin/site-editor.php` );
	await page.waitForFunction( () =>
		window.wp?.data?.select( 'core/preferences' )
	);
	await page.evaluate( () => {
		for ( const guide of [
			'welcomeGuide',
			'welcomeGuideStyles',
			'welcomeGuidePage',
			'welcomeGuideTemplate',
		] ) {
			window.wp.data
				.dispatch( 'core/preferences' )
				.set( 'core/edit-site', guide, false );
		}
	} );
	await editPart( 'header' );
	const placeholder = await page
		.frameLocator( 'iframe[name="editor-canvas"]' )
		.locator( '.wp-block-site-logo .components-placeholder' )
		.boundingBox();
	if ( placeholder.height > 48.5 ) {
		problems.push(
			`Editor, no logo: a placeholder of ${ placeholder.width } by ${ placeholder.height }`
		);
	}
	for ( const { id, shape, type } of logos.filter( ( logo ) =>
		[ 'square', 'x5', 'tall' ].includes( logo.shape )
	) ) {
		wp( 'option', 'update', 'site_logo', String( id ) );
		for ( const part of [ 'header', 'checkout-header' ] ) {
			const name = `Editor, ${ part }, ${ shape } ${ type } logo`;
			await editPart( part );
			// The editor moves the picture into this box once it knows its size.
			await logoBox
				.locator( 'img' )
				.evaluate( ( image ) => image.decode() );
			const box = await logoBlock.boundingBox();
			const width = Math.max( 28, 28 * SHAPES[ shape ] );
			if (
				Math.abs( box.width - width ) > 0.5 ||
				Math.abs( box.height - 28 ) > 0.5
			) {
				problems.push(
					`${ name }: a box of ${ box.width } by ${ box.height }`
				);
			}
			if ( shape === 'tall' ) {
				continue;
			}
			// Without a width there is nothing to drag: WordPress would count from 120 pixels, whatever the logo measures.
			const unset = await dragLogo();
			if ( unset ) {
				problems.push(
					`${ name }: a drag without a width set saves ${ unset }`
				);
				continue;
			}
			await logoBox.click();
			const field = page.getByRole( 'spinbutton', {
				name: 'Image width',
			} );
			await field.fill( '160' );
			await field.press( 'Enter' );
			const saved = await dragLogo();
			if ( saved !== 180 ) {
				problems.push(
					`${ name }: a drag from 160 to 180 saves ${ saved }`
				);
			}
		}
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
