import assert from 'node:assert/strict';
import { describe, it } from 'node:test';
import { readmeEntry } from '../bin/release-notes.js';
import { changelogSection, notesToReadmeLines } from '../bin/set-version.js';

const changelog = `# Changelog

## [2.1.0](https://github.com/o/r/compare/2.0.0...2.1.0) (2027-01-10)

### Features

* **patterns:** add a table ([abc1234](https://github.com/o/r/commit/abc1234)), closes [#12](https://github.com/o/r/issues/12)

### Bug Fixes

* keep [alt text](https://example.com) in sync ([def5678](https://github.com/o/r/commit/def5678))

## 2.0.0

- older entry
`;

describe( 'changelogSection', () => {
	it( 'returns only the requested version', () => {
		const section = changelogSection( changelog, '2.1.0' );
		assert.match( section, /add a table/ );
		assert.doesNotMatch( section, /older entry/ );
	} );

	it( 'does not match a version that merely contains the number', () => {
		assert.equal( changelogSection( changelog, '1.0' ), '' );
	} );
} );

describe( 'notesToReadmeLines', () => {
	it( 'strips links, scopes, headings and issue references', () => {
		assert.deepEqual(
			notesToReadmeLines( changelogSection( changelog, '2.1.0' ) ),
			[ '* Add a table', '* Keep alt text in sync' ]
		);
	} );

	it( 'lists a breaking change once', () => {
		assert.deepEqual(
			notesToReadmeLines(
				'### ⚠ BREAKING CHANGES\n\n* drop the Quiet style\n\n### Features\n\n* drop the Quiet style ([abc1234](https://github.com/o/r/commit/abc1234))'
			),
			[ '* Drop the Quiet style' ]
		);
	} );

	it( 'leaves out changes to the demo site and demo content', () => {
		assert.deepEqual(
			notesToReadmeLines(
				'* **site:** redesign the page\n* **demo:** add a page\n* **patterns:** add a table'
			),
			[ '* Add a table' ]
		);
	} );
} );

describe( 'readmeEntry', () => {
	it( 'returns the text of one version', () => {
		const readme =
			'== Changelog ==\n\n= 1.0.0 =\n* First.\n* Second.\n\n= 0.9.0 =\n* Old.\n\n== Copyright ==\n';
		assert.equal( readmeEntry( readme, '1.0.0' ), '* First.\n* Second.' );
	} );
} );
