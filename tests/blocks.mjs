/**
 * Opens the Site Editor and checks that every pattern, template and template
 * part of the theme is made of blocks the editor knows, in the markup those
 * blocks save today. Runs with and without WooCommerce.
 *
 * Run bin/install-wordpress.sh first, and pass the same folder.
 *
 * Usage: node tests/blocks.mjs [folder]
 */

/* eslint-disable no-console -- command-line script. */
import path from 'node:path';
import { execFileSync, spawn } from 'node:child_process';
import { chromium } from 'playwright';

const SLUG = 'plastc';
const SITE = 'http://127.0.0.1:8889';

const site = path.join(
	process.argv[ 2 ] ?? `/tmp/${ SLUG }-tests`,
	'wordpress'
);
const wp = ( ...args ) =>
	execFileSync( 'wp', [ `--path=${ site }`, ...args ], { stdio: 'inherit' } );

// Runs in the editor. Returns how many items were checked and what is wrong.
// Without a store, the hidden patterns of the shop templates are not in use.
async function check( { slug, store } ) {
	const { apiFetch, blocks } = window.wp;
	const [ patterns, templates, parts ] = await Promise.all( [
		apiFetch( { path: '/wp/v2/block-patterns/patterns' } ),
		apiFetch( { path: '/wp/v2/templates?per_page=-1' } ),
		apiFetch( { path: '/wp/v2/template-parts?per_page=-1' } ),
	] );
	const items = [
		...patterns
			.filter(
				( { name, inserter } ) =>
					name.startsWith( `${ slug }/` ) &&
					( store || inserter !== false )
			)
			.map( ( { name, content } ) => [ `Pattern ${ name }`, content ] ),
		...[ ...templates, ...parts ]
			.filter(
				( { theme, source } ) => theme === slug && source === 'theme'
			)
			.map( ( { type, id, content } ) => [
				`${ type } ${ id }`,
				content.raw,
			] ),
	];

	// The parser repairs markup of an older version of a block, and only says so in the console.
	let problems = [];
	const { groupCollapsed } = window.console;
	window.console.groupCollapsed = ( message, name ) => {
		if ( message.startsWith( 'Updated Block' ) ) {
			problems.push( `outdated markup in ${ name }` );
		}
	};

	const inspect = ( list ) => {
		for ( const block of list ) {
			if ( block.name === 'core/missing' ) {
				problems.push(
					`unknown block ${ block.attributes.originalName }`
				);
			} else if ( block.name === 'core/freeform' ) {
				problems.push( 'markup outside a block' );
			} else if ( ! block.isValid ) {
				problems.push( `invalid ${ block.name }` );
			}
			inspect( block.innerBlocks );
		}
	};

	const report = [];
	for ( const [ name, content ] of items ) {
		problems = [];
		const parsed = blocks.parse( content );
		inspect( parsed );
		inspect( blocks.parse( blocks.serialize( parsed ) ) );
		if ( problems.length ) {
			report.push(
				`${ name }: ${ [ ...new Set( problems ) ].join( ', ' ) }`
			);
		}
	}
	window.console.groupCollapsed = groupCollapsed;
	return { count: items.length, report };
}

const server = spawn( 'php', [ '-S', new URL( SITE ).host, '-t', site ], {
	env: { ...process.env, PHP_CLI_SERVER_WORKERS: '4' },
	stdio: 'ignore',
} );
const browser = await chromium.launch();
try {
	const page = await browser.newPage();
	await page.goto( `${ SITE }/wp-login.php` );
	await page.fill( '#user_login', 'admin' );
	await page.fill( '#user_pass', 'password' );
	await page.click( '#wp-submit' );
	await page.waitForURL( /wp-admin/ );

	for ( const store of [ false, true ] ) {
		wp( 'plugin', store ? 'activate' : 'deactivate', 'woocommerce' );
		await page.goto( `${ SITE }/wp-admin/site-editor.php?canvas=edit` );
		await page.waitForFunction(
			() => window.wp?.blocks?.getBlockTypes().length > 50
		);
		const { count, report } = await page.evaluate( check, {
			slug: SLUG,
			store,
		} );
		console.log( `${ count } patterns, templates and parts checked` );
		if ( ! count || report.length ) {
			console.error( report.join( '\n' ) );
			process.exitCode = 1;
		}
	}
} finally {
	await browser.close();
	server.kill();
}
