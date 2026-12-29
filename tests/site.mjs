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
