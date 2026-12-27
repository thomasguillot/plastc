/**
 * Takes screenshot.png on a new WordPress Playground site with this checkout as
 * the theme. Needs `npm install` and `npx playwright install chromium`.
 *
 * Usage: node bin/screenshot.mjs
 */

import { spawn } from 'node:child_process';
import fs from 'node:fs';
import os from 'node:os';
import path from 'node:path';
import { chromium } from 'playwright';

const root = path.join( import.meta.dirname, '..' );
const temporary = fs.mkdtempSync( path.join( os.tmpdir(), 'plastc-shot-' ) );
const blueprint = path.join( temporary, 'blueprint.json' );
const theme = root;

const steps = [
	{
		step: 'installPlugin',
		pluginData: {
			resource: 'wordpress.org/plugins',
			slug: 'simple-local-avatars',
		},
		options: { activate: true },
	},
	{
		step: 'wp-cli',
		command:
			'wp eval-file /wordpress/wp-content/themes/plastc/demo/seed.php',
	},
];

fs.writeFileSync(
	blueprint,
	JSON.stringify( {
		preferredVersions: { php: '8.3', wp: '7.2' },
		steps: [
			{ step: 'activateTheme', themeFolderName: 'plastc' },
			...steps,
		],
	} )
);

const server = spawn(
	'npx',
	[
		'-y',
		'@wp-playground/cli@latest',
		'server',
		'--port=9473',
		`--blueprint=${ blueprint }`,
		`--mount=${ theme }:/wordpress/wp-content/themes/plastc`,
	],
	{ detached: true, stdio: [ 'ignore', 'pipe', 'inherit' ] }
);

try {
	await new Promise( ( resolve, reject ) => {
		server.stdout.on( 'data', ( chunk ) => {
			process.stdout.write( chunk );
			if ( chunk.includes( 'Ready!' ) ) {
				resolve();
			}
		} );
		server.once( 'exit', () =>
			reject( new Error( 'Playground did not start.' ) )
		);
	} );

	const browser = await chromium.launch();
	const page = await browser.newPage( {
		viewport: { width: 1200, height: 900 },
	} );
	await page.goto( 'http://127.0.0.1:9473/', { waitUntil: 'networkidle' } );
	await page.evaluate( async () => {
		const { document } = window;
		await document.fonts.ready;
		await Promise.all(
			[ ...document.images ].map( ( image ) => {
				image.loading = 'eager';
				return image.decode().catch( () => {} );
			} )
		);
	} );
	await page.screenshot( { path: path.join( root, 'screenshot.png' ) } );
	await browser.close();
} finally {
	if ( server.exitCode === null ) {
		process.kill( -server.pid );
	}
	fs.rmSync( temporary, { recursive: true, force: true } );
}
