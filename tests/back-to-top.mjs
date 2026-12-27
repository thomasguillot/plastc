/**
 * Checks the Back to top link of the footer in a browser: it scrolls, or jumps
 * with reduced motion, and leaves alone a link that another script cancels.
 *
 * Run bin/install-wordpress.sh first.
 *
 * Usage: node --test tests/back-to-top.mjs
 */

import assert from 'node:assert/strict';
import { after, before, describe, it } from 'node:test';
import { chromium } from 'playwright';
import { SITE, serve } from './site.mjs';

let stop, browser;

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
	return page.evaluate( () => [ ...new Set( window.positions ) ] );
};

before( async () => {
	stop = await serve();
	browser = await chromium.launch();
} );

after( async () => {
	await browser.close();
	stop();
} );

describe( 'The link back to the top', () => {
	it( 'scrolls, and the Tab key goes on from the top', async () => {
		const page = await browser.newPage();
		const positions = await follow( page, 'Back to top' );
		assert.equal( positions.at( -1 ), 0 );
		assert.ok( positions.length > 4, 'there are steps on the way' );
		await page.keyboard.press( 'Tab' );
		assert.ok(
			await page
				.locator( '#wp-skip-link, .skip-link' )
				.first()
				.evaluate(
					( node ) => node === node.ownerDocument.activeElement
				)
		);
		await page.close();
	} );

	it( 'jumps with reduced motion', async () => {
		const page = await browser.newPage( { reducedMotion: 'reduce' } );
		const positions = await follow( page, 'Back to top' );
		assert.equal( positions.length, 2 );
		assert.equal( positions.at( -1 ), 0 );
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
