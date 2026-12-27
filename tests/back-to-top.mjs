/**
 * Checks the Back to top link of the footer in a browser: it scrolls, or jumps
 * with reduced motion, and leaves alone a link that another script cancels.
 *
 * Run bin/install-wordpress.sh first.
 *
 * Usage: node tests/back-to-top.mjs [chromium] [firefox] [webkit]
 */

import assert from 'node:assert/strict';
import { after, before, describe, it } from 'node:test';
import * as playwright from 'playwright';
import { SITE, serve } from './site.mjs';

const ENGINES = process.argv.slice( 2 );
const isMac = process.platform === 'darwin';

let stop;

// Opens a long page at its end, follows a link of the footer and returns the positions of the page.
const follow = async ( page, link ) => {
	await page.goto( SITE );
	await page.evaluate( () => {
		document.querySelector( 'main' ).style.minHeight = '10000px';
		const other = document.createElement( 'a' );
		other.href = '#';
		other.textContent = 'Cookie settings';
		document.querySelector( 'footer p' ).append( other );
		document.addEventListener( 'click', ( event ) => {
			if ( event.target === other ) {
				event.preventDefault();
			}
		} );
		window.scrollTo( 0, document.body.scrollHeight );
		window.positions = [];
		const note = () => {
			window.positions.push( window.scrollY );
			window.requestAnimationFrame( note );
		};
		note();
	} );
	await page.locator( 'footer' ).getByText( link, { exact: true } ).click();
	await page.waitForTimeout( 1000 );
	return page.evaluate( () =>
		window.positions.filter( ( y, i, all ) => y !== all[ i - 1 ] )
	);
};

before( async () => {
	stop = await serve();
} );

after( () => stop() );

for ( const engine of ENGINES.length ? ENGINES : [ 'chromium' ] ) {
	describe( `The link back to the top, in ${ engine }`, () => {
		let browser;

		before( async () => {
			browser = await playwright[ engine ].launch();
		} );

		after( () => browser.close() );

		// Safari goes through links with the Option key held.
		const assertTabStartsAtTheTop = async ( page ) => {
			await page.keyboard.press(
				engine === 'webkit' && isMac ? 'Alt+Tab' : 'Tab'
			);
			const first = page.locator( 'a' ).first();
			assert.ok(
				await first.evaluate( ( node ) => node.matches( ':focus' ) )
			);
		};

		it( 'scrolls, and the Tab key goes on from the top', async () => {
			const page = await browser.newPage();
			const positions = await follow( page, 'Back to top' );
			assert.equal( positions.at( -1 ), 0 );
			assert.ok( positions.length > 4, 'there are steps on the way' );
			await assertTabStartsAtTheTop( page );
			await page.close();
		} );

		it( 'jumps with reduced motion', async () => {
			const page = await browser.newPage( { reducedMotion: 'reduce' } );
			const positions = await follow( page, 'Back to top' );
			assert.equal( positions.length, 2 );
			assert.equal( positions.at( -1 ), 0 );
			await assertTabStartsAtTheTop( page );
			await page.close();
		} );

		it( 'leaves alone a link that a later listener cancels', async () => {
			const page = await browser.newPage();
			const positions = await follow( page, 'Cookie settings' );
			assert.equal( positions.length, 1 );
			assert.ok( positions[ 0 ] > 5000 );
			await page.close();
		} );
	} );
}
