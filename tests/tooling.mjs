import assert from 'node:assert/strict';
import fs from 'node:fs';
import os from 'node:os';
import path from 'node:path';
import { spawnSync } from 'node:child_process';
import { after, describe, it } from 'node:test';
import { serve } from './site.mjs';

const root = path.join( import.meta.dirname, '..' );
const temporary = fs.mkdtempSync( path.join( os.tmpdir(), 'plastc-' ) );
after( () => fs.rmSync( temporary, { recursive: true } ) );

const folder = ( name ) => {
	const created = path.join( temporary, name );
	fs.mkdirSync( created, { recursive: true } );
	return created;
};

describe( 'serve', () => {
	it( 'refuses a port that is in use and leaves nothing running', async () => {
		const site = folder( 'site' );
		fs.writeFileSync( path.join( site, 'index.php' ), '<?php echo 1;' );
		const port = 8898;

		const stop = await serve( site, port );
		assert.equal(
			await ( await fetch( `http://127.0.0.1:${ port }` ) ).text(),
			'1'
		);
		await assert.rejects( serve( site, port ), /in use/ );

		stop();
		await new Promise( ( resolve ) => setTimeout( resolve, 500 ) );
		await assert.rejects( fetch( `http://127.0.0.1:${ port }` ) );
	} );
} );

describe( 'bin/check-generated.sh', () => {
	const check = ( copy ) =>
		spawnSync( path.join( copy, 'bin/check-generated.sh' ), {
			encoding: 'utf8',
		} );
	const copyTheme = ( name ) => {
		const copy = folder( name );
		for ( const item of [
			'bin',
			'parts',
			'patterns',
			'styles',
			'templates',
			'theme.json',
		] ) {
			fs.cpSync( path.join( root, item ), path.join( copy, item ), {
				recursive: true,
			} );
		}
		return copy;
	};

	for ( const [ stale, source ] of [
		[ 'patterns/hero-old.php', 'patterns/hero-readout.php' ],
		[ 'styles/old.json', 'styles/dark.json' ],
	] ) {
		it( `finds ${ stale }, which no script writes`, () => {
			const copy = copyTheme( path.basename( stale ) );
			fs.copyFileSync(
				path.join( copy, source ),
				path.join( copy, stale )
			);

			const { status, stdout } = check( copy );
			assert.equal( status, 1 );
			assert.match( stdout, new RegExp( path.basename( stale ) ) );
		} );
	}
} );
