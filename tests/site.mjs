/**
 * The WordPress site that bin/install-wordpress.sh sets up, for the tests that
 * need a browser. PLASTC_TESTS_DIR is the folder it is in.
 */

import net from 'node:net';
import path from 'node:path';
import { execFileSync, spawn } from 'node:child_process';

export const SLUG = 'plastc';
export const PORT = Number( process.env.PLASTC_TESTS_PORT || 8889 );
export const SITE = `http://127.0.0.1:${ PORT }`;

// The tests read what WP-CLI prints, so PHP's notices go to stderr. The leading
// separator keeps PHP's own ini folder.
const env = {
	...process.env,
	PHP_INI_SCAN_DIR: `${ process.env.PHP_INI_SCAN_DIR ?? '' }${
		path.delimiter
	}${ path.join( import.meta.dirname, 'ini' ) }`,
};

const wordpress = path.join(
	process.env.PLASTC_TESTS_DIR ?? `/tmp/${ SLUG }-tests`,
	'wordpress'
);

// Ctrl+C also reaches the commands that a script started. WP-CLI ignores it, so the
// script itself can end what it began.
export const wp = ( ...args ) =>
	execFileSync(
		'sh',
		[
			'-c',
			'trap "" HUP INT TERM; exec wp "$@"',
			'wp',
			`--path=${ wordpress }`,
			...args,
		],
		{
			encoding: 'utf8',
			env,
			stdio: [ 'ignore', 'pipe', 'inherit' ],
		}
	);

const answers = ( port ) =>
	new Promise( ( resolve ) => {
		const socket = net.connect( port, '127.0.0.1' );
		socket.once( 'connect', () => {
			socket.destroy();
			resolve( true );
		} );
		socket.once( 'error', () => resolve( false ) );
	} );

/**
 * Serves a folder with PHP until the returned function is called, or this
 * script ends.
 *
 * PHP leaves its workers running when only the first process is stopped, so the
 * server gets a process group of its own, and the whole group is stopped.
 *
 * @param {string} folder Folder to serve.
 * @param {number} port   Port, which has to be free: a server left there would answer for another folder.
 * @return {Promise<() => void>} Stops the server.
 */
export async function serve( folder = wordpress, port = PORT ) {
	if ( await answers( port ) ) {
		throw new Error(
			`Port ${ port } is in use. Stop what runs there first.`
		);
	}

	const server = spawn(
		'php',
		[ '-S', `127.0.0.1:${ port }`, '-t', folder ],
		{
			detached: true,
			env: { ...env, PHP_CLI_SERVER_WORKERS: '4' },
			stdio: 'ignore',
		}
	);
	let running = true;
	server.once( 'error', () => ( running = false ) );
	server.once( 'exit', () => ( running = false ) );

	const stop = () => {
		if ( running ) {
			running = false;
			process.kill( -server.pid );
		}
	};
	process.once( 'exit', stop );
	// Stays in place after the first signal: without it, a second one would end the
	// script in the middle of what runs on exit.
	for ( const signal of [ 'SIGINT', 'SIGTERM', 'SIGHUP' ] ) {
		process.on( signal, () => process.exit( 1 ) );
	}

	while ( ! ( await answers( port ) ) ) {
		if ( ! running ) {
			throw new Error( `PHP could not serve ${ folder }.` );
		}
		await new Promise( ( resolve ) => setTimeout( resolve, 50 ) );
	}
	return stop;
}

/**
 * Signs in as the administrator of the site.
 *
 * @param {Object} browser Browser.
 * @return {Promise<Object>} A page of the dashboard.
 */
export async function signIn( browser ) {
	const page = await browser.newPage();
	await page.goto( `${ SITE }/wp-login.php` );
	await page.fill( '#user_login', 'admin' );
	await page.fill( '#user_pass', 'password' );
	await page.click( '#wp-submit' );
	await page.waitForURL( /wp-admin/ );
	return page;
}

// What the tests change besides content.
const OPTIONS = [
	'blogname',
	'permalink_structure',
	'site_logo',
	'woocommerce_attribute_lookup_direct_updates',
	'woocommerce_calc_taxes',
	'woocommerce_coming_soon',
	'woocommerce_price_display_suffix',
];

// Notes where the content of the site ends, in the database, so that a later run
// can also clean up after one that was killed.
const NOTE = `
global $wpdb;
$options = array();
foreach ( array( '${ OPTIONS.join( "', '" ) }' ) as $name ) {
	$options[ $name ] = get_option( $name, null );
}
update_option( 'plastc_tests_before', array(
	'post'      => (int) $wpdb->get_var( "SELECT MAX(ID) FROM $wpdb->posts" ),
	'term'      => (int) $wpdb->get_var( "SELECT MAX(term_id) FROM $wpdb->terms" ),
	'attribute' => (int) $wpdb->get_var( "SELECT MAX(attribute_id) FROM {$wpdb->prefix}woocommerce_attribute_taxonomies" ),
	'name'      => get_userdata( 1 )->display_name,
	'options'   => $options,
) );`;

const RESTORE = `
global $wpdb;
$before = get_option( 'plastc_tests_before' );
if ( $before ) {
	foreach ( wc_get_orders( array( 'limit' => -1 ) ) as $order ) {
		$order->delete( true );
	}
	foreach ( $wpdb->get_col( $wpdb->prepare( "SELECT ID FROM $wpdb->posts WHERE ID > %d", $before['post'] ) ) as $id ) {
		wp_delete_post( $id, true );
	}
	foreach ( $wpdb->get_results( $wpdb->prepare( "SELECT term_id, taxonomy FROM $wpdb->term_taxonomy WHERE term_id > %d", $before['term'] ) ) as $term ) {
		wp_delete_term( $term->term_id, $term->taxonomy );
	}
	foreach ( wc_get_attribute_taxonomies() as $attribute ) {
		if ( $attribute->attribute_id > $before['attribute'] ) {
			wc_delete_attribute( $attribute->attribute_id );
		}
	}
	wp_update_user( array( 'ID' => 1, 'display_name' => $before['name'] ) );
	foreach ( $before['options'] as $name => $value ) {
		if ( null === $value ) {
			delete_option( $name );
		} else {
			update_option( $name, $value );
		}
	}
	delete_option( 'rewrite_rules' );
	delete_option( 'plastc_tests_before' );
	wc_delete_product_transients();
}`;

/**
 * Lets a test add content and change settings, and puts the site back as it was
 * when the returned function is called or the script ends, also with Ctrl+C.
 * WooCommerce is active before and after.
 *
 * @return {() => void} Puts the site back.
 */
export function borrow() {
	const restore = () => {
		wp( 'plugin', 'activate', 'woocommerce', '--quiet' );
		wp( 'eval', RESTORE, '--user=admin' );
	};
	restore();
	wp( 'eval', NOTE );

	let borrowed = true;
	const giveBack = () => {
		if ( borrowed ) {
			borrowed = false;
			restore();
		}
	};
	process.once( 'exit', giveBack );
	return giveBack;
}

// A menu, and products that give every pattern and every filter of the shop something to show.
export const SHOP = `
$link = '<!-- wp:navigation-link {"label":"%s","url":"#","kind":"custom"} /-->';
wp_insert_post( wp_slash( array( 'post_type' => 'wp_navigation', 'post_status' => 'publish', 'post_title' => 'Menu', 'post_content' => sprintf( $link, 'Work' ) . sprintf( $link, 'Contact' ) ) ) );
// With plain permalinks, an address such as /sample-page/ opens the front page.
update_option( 'permalink_structure', '/%postname%/' );
delete_option( 'rewrite_rules' );
update_option( 'woocommerce_coming_soon', 'no' );
// Otherwise the filter by color stays empty until a scheduled task has run.
update_option( 'woocommerce_attribute_lookup_direct_updates', 'yes' );
$color = wc_create_attribute( array( 'name' => 'Color', 'slug' => 'color' ) );
register_taxonomy( 'pa_color', 'product' );
$colors = array( wp_insert_term( 'Moss', 'pa_color' )['term_id'], wp_insert_term( 'Rust', 'pa_color' )['term_id'] );
$category = wp_insert_term( 'Tableware', 'product_cat' )['term_id'];
foreach ( array( 'Mug', 'Low bowl', 'Bud vase', 'Oil jug' ) as $i => $name ) {
	$attribute = new WC_Product_Attribute();
	$attribute->set_id( $color );
	$attribute->set_name( 'pa_color' );
	$attribute->set_options( array( $colors[ $i % 2 ] ) );
	$attribute->set_visible( true );
	$product = new WC_Product_Simple();
	$product->set_props( array( 'name' => $name, 'regular_price' => 32 + 10 * $i, 'sale_price' => 0 === $i ? 24 : '', 'featured' => 0 === $i, 'total_sales' => 1 === $i ? 3 : 0, 'stock_status' => 3 === $i ? 'outofstock' : 'instock', 'category_ids' => array( $category ), 'attributes' => array( $attribute ) ) );
	$id = $product->save();
	if ( 0 === $i ) {
		wp_insert_comment( array( 'comment_post_ID' => $id, 'comment_author' => 'A customer', 'comment_content' => 'Keeps tea warm.', 'comment_type' => 'review', 'comment_approved' => 1, 'comment_meta' => array( 'rating' => 5 ) ) );
		WC_Comments::clear_transients( $id );
	}
}
wc_delete_product_transients();`;
