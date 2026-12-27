# Instructions for contributors and their tools

Read this before you change Plastc, also when a coding agent does the work. [Contribute](docs/CONTRIBUTING.md) is the short version for people. The [README](README.md) has the tools and the releases in depth, and [How the theme is built](docs/developers/structure.md) the code.

## What it is

Plastc is a WordPress block theme with a soft, molded plastic look, for blogs and WooCommerce shops. It has no build step: this folder is the theme. WooCommerce is optional.

| Word on the screen | In code | What it is |
| --- | --- | --- |
| Style: Default, Dark | `theme.json`, `styles/dark.json` | Light or dark |
| Fill, Signal, Go, Quiet, Danger | `styles/blocks/button-*.json` | The styles of a button. Signal is the orange one, for the one thing to do on a page |
| Panel, Well, LCD | `panel`, `well`, `lcd` | Block styles of a Group or Column: raised, set in, and a green readout |
| Seams, Bays | `seams`, `bays` | Block styles of Columns: molded lines between them, or separate trays |
| Engraved, Badge, Name strip and others | `plastc_register_block_styles()` | Block styles for text and lists |

- The look comes from the CSS library [Plastc](https://github.com/thomasguillot/plastc-tailwind). Its parts keep their names here.
- Say journal for the blog of the demo, and shop for WooCommerce.

## Where things live

| Path | What it holds |
| --- | --- |
| `bin/build-theme-json.py` | Writes `theme.json`, `styles/dark.json` and `styles/blocks/` |
| `bin/build-patterns.py` | Writes the page sections and the `shop-*` patterns in `patterns/` |
| `bin/block_markup.py` | The blocks that the patterns are made of |
| `style.css`, `assets/`, `functions.php`, `inc/`, `templates/`, `parts/` | By hand |
| `patterns/header.php`, `checkout-header.php`, `mini-cart.php`, `footer.php`, `navigation-overlay.php`, `hidden-*.php` | By hand |
| `docs/` | The documentation, which the website shows |
| `demo/` | A demo site, with an optional shop. See [its README](demo/README.md) |
| `tests/` | The tests. `plastc-buttons.json` holds the looks of the buttons in the library |
| `readme.txt`, `accessibility.txt` | For WordPress.org. They ship with the theme |

**Never edit a file by hand that a script writes.** The next build overwrites it. Change the script, run `npm run build`, and commit both.

`.distignore` lists what stays out of the zip. A new file for development belongs in it. `npm run release:archive` stops when a file that would ship is not in Git, so commit or remove it first.

## Install, build and check

Needs Node 22.22 or later (CI has the version in `.nvmrc`), PHP 8.3 or later with Composer, Python 3.10 or later, ShellCheck, WP-CLI, rsync and zip.

Keep the checkout in a folder called `plastc`. WordPress and the PHP tests use the name of the folder.

```sh
npm ci && composer install
python3 -m venv ~/.venvs/plastc && . ~/.venvs/plastc/bin/activate   # a place for Ruff
pip install -r requirements-dev.txt
npx playwright install chromium
```

| Command | What it does |
| --- | --- |
| `npm run build` | Writes the generated files again. Needs Python only |
| `npm run lint` | CSS, JavaScript, PHP, Python and shell scripts. `lint:css`, `lint:js`, `lint:php`, `lint:py` and `lint:sh` run one |
| `composer lint:fix` | Corrects what it can in PHP. It ends with an error when it has corrected something |
| `npm run test:js` | The scripts in `bin/` for releases and checks |
| `npm run test:generated` | Fails when a generated file is not what the scripts write |
| `npm run test:schemas` | `theme.json`, styles and blueprints are valid |
| `npm run test:contrast` | Contrast of text and focus in every style |
| `npm run release:archive` | `release/plastc.zip`, with a list of its files |

Those need no WordPress. The others need an empty database and a site, which `bin/install-wordpress.sh` makes:

```sh
docker run -d --name plastc-db -p 3306:3306 -e MARIADB_ROOT_PASSWORD=root -e MARIADB_DATABASE=wordpress_tests mariadb:11.8
npm run release:archive && bin/install-wordpress.sh
```

| Command | What it checks |
| --- | --- |
| `npm run test:php` | PHPUnit, without and with WooCommerce |
| `npm run test:theme-check` | The rules of the WordPress.org theme directory |
| `npm run test:blocks` | Every pattern and template opens in the editor without an invalid block |
| `npm run test:buttons` | Buttons look like those of the library, and a color chosen for one shows |
| `npm run test:layout` | Long names, words and prices fit, from 320 to 1280 pixels. Takes two minutes |
| `npm test` | All tests, also those above |

- The tests empty the tables of that database. Never point them at one that matters.
- For another database, set `DB_HOST` (`127.0.0.1:3307` works), `DB_NAME`, `DB_USER` and `DB_PASSWORD`.
- Set `PLASTC_TESTS_DIR` to use another folder than `/tmp/plastc-tests`, and `PLASTC_TESTS_PORT` to use another port than 8889, for the script and for the tests.
- The site runs the theme from `release/`. After a change, run `npm run release:archive` again before a test that uses the site.

When you are done: `docker rm -f plastc-db`.

A site to look at, with the demo content and your checkout. It needs Node only:

```sh
npx @wp-playground/cli@latest server --port=9483 --blueprint=demo/blueprint-local.json --mount=.:/wordpress/wp-content/themes/plastc
```

The start says "WordPress latest", but the blueprint picks 7.2. For the shop, use `--blueprint=demo/blueprint-shop-local.json`. Changes to files show after a reload. For patterns, start it again. Look at the change at 320, 390, 782 and 1280 pixels, in light and in dark.

## Rules for a change

- **Versions.** WordPress 7.2 and PHP 8.3 are the lowest. Newer functions need a check that they exist.
- **Blocks.** Patterns and templates use blocks of WordPress only, and of WooCommerce in the shop. The theme never needs a plugin.
- **Where a value goes.** What `theme.json` can say goes into `bin/build-theme-json.py`. Only the rest goes into the stylesheets.
- **CSS.** No comments in stylesheets: the linter refuses them. Write a reason that is not obvious into [How the theme is built](docs/developers/structure.md). Use logical properties, such as `margin-inline-start`, because sites are also read from right to left.
- **Colors.** Name a preset, such as `var(--wp--preset--color--ink)`, never a value. Then every style follows.
- **Accessibility.** WCAG 2.2 AA. Text has a contrast of 4.5:1 in every style. Everything works with the keyboard, shows its focus, fits at 320 pixels, and keeps still for people who ask for less motion.
- **PHP.** Every function starts with `plastc_` and is only defined if it does not exist yet, because a child theme may replace it. Escape everything that is printed, and clean everything that comes from a request.
- **Text.** Every text that a visitor or an editor reads can be translated, with the text domain `plastc`. That includes the texts in patterns.
- **Privacy.** No request to another server, no tracking and no cookies. Typefaces are in `assets/fonts/`.
- **Comments.** Only where a line needs a reason that the code does not show.
- **Depth.** Use the shadows and gradients that are there. [How the theme is built](docs/developers/structure.md) names the depths.
- **The library.** A value that comes from the library changes there first.
- **The shop.** `inc/woocommerce.php` runs only with WooCommerce. Try every change with it and without it.

These names are saved in the posts and settings of sites. Add new ones, and never rename or remove an old one:

- the slugs of patterns, `plastc/hero-readout`, and of templates and parts
- the slugs of colors, sizes, typefaces and shadows
- the names of block styles, which are classes in posts: `is-style-panel`

## What changes together

In one pull request:

| When you change | Also change |
| --- | --- |
| What people see or do | Its page in `docs/`, and the pictures it makes untrue |
| A pattern | [Page sections](docs/patterns/page-sections.md) or [Shop sections](docs/patterns/shop-sections.md), and the lists in `readme.txt` when they name what you changed |
| A button or a block style | [Buttons](docs/styles/buttons.md) or [Block styles](docs/styles/block-styles.md), and `patterns/parts.php`, which shows them all |
| A template, a pattern, a color or anything with the keyboard | `accessibility.txt`, when you have tested the change: axe-core at 1280 and 390 pixels, the keyboard, and 320 pixels, in the default style and one other. Say what you tested, with which tool, and what fails. Without a test leave the file alone, and say so in the pull request |
| What the theme is or offers | The description in `style.css`, and `readme.txt` above its changelog |
| The steps in a blueprint | The same steps in the others: `blueprint*.json` and `demo/` |
| The markup of a pattern | Its copies in `demo/`. Search there for a class or a word of the pattern. Change their markup, and keep their own text |
| A typeface, picture or library | Its credit and license in `readme.txt` |
| The look of the front page | `screenshot.png`, see [below](#the-screenshot-of-the-theme) |
| A tool or a command | `README.md`, and this file |

- Every fact has one home. Link to it instead of writing it again.
- Docs say how things are now, not what changed.
- Docs are in US English, in short and plain sentences, with labels exactly as they are on the screen. No em dashes and no praise.
- The website is https://plastc-wp.space.fast. It shows `docs/` of the latest release, with pictures of its own. It is a repository of its own, which the maintainers keep, together with the scripts that take its pictures. It follows after a release, so the docs of your change go live with your change.

## Pictures

### Rules for every picture

These are the same for Gunnr, Gaffr and its extensions, Base Layr, Plastc and Simple Logo Gallery.

- Show the product as it is on your branch, in WordPress 7.2, in US English.
- Use light mode and the default style, unless the page is about another one.
- One size for all: a window of 1280 x 900, and 390 x 844 for a phone, both at density 2. When something is higher than the window, make the window higher, never wider. When something is small, crop closer.
- PNG for the editor and WP Admin. JPEG, quality 86, for public pages with photos or drawings, and PNG for the others.
- Many pictures are older than these two rules. When you retake one, use the size and format above, whatever it had.
- Take public pages signed out. Take the editor and WP Admin signed in, without the admin bar.
- When the admin bar has to show, the user is James Smith, with a plain blue dot (`#003da5`) as avatar. Only the listing on WordPress.org shows it, because those pictures are of a whole window.
- When an author shows, it is one of the demo. Never your own name or face.
- Show no address of a local site. Use `https://example.com` for a link that somebody types, and a name under `yourgroovydomain.com` for the address of the site.
- Use only names from the demo. A new one is made up, and you have searched the web for it first.
- Crop to what the step is about. Leave 24 pixels around a block with its toolbar and menus. Take a window, a panel or a part of a public page to its own edges. Pixels are those of the page, before the density.
- Cut no word, button or field at an edge. A page may run on at the bottom.
- Point something out with WordPress itself: select the block, open the menu or hover over the choice. Draw no arrow, circle, number or highlight, and blur nothing.
- Leave out the browser window, the cursor, notices, welcome guides, plugin offers and the messages at the bottom of the editor. A message shows only when the page is about it.
- Add no border, shadow, background or rounded corner. The website adds its own frame.
- Do not scale a picture after you took it.
- Wait for typefaces and images, and ask for reduced motion.
- Retake only the pictures that your change makes untrue.
- The page has to make sense without the picture. A picture shows no fact that the text leaves out.

Alternative text:

- Say in one sentence what the picture shows, with labels as they are on the screen.
- Do not start with "Screenshot of" or "Image of". The name of a pattern or block alone is not enough: say what is in it.
- When you retake a picture, read its alternative text again.
- US English, no double quotes inside it.

### Pictures of Plastc

- **Site:** the demo, a made-up studio in Port Halden, with the title Plastc. `demo/seed.php` makes it, and `demo/seed-shop.php` adds the shop.
- **A page of a new site** (install, home page, first menu) shows a site without the demo, called Harbor Works.
- **Style:** Default, which is light. `light-and-dark-*` shows Dark, and `colors-*` other colors.
- **People:** Nora Quist is signed in where the editor shows an author. A customer of the shop is Marin Holt.
- **Shop:** only in pictures of `docs/shop/`, of shop sections, and of the header with its cart.
- **Format:** all public pages are JPEG, because the soft shadows are like a drawing, and a PNG of them is very large.

| Shows | Window | Crop |
| --- | --- | --- |
| A public page | 1280 x 900 | All of the width, from the top to the end of what the step is about |
| A pattern | 1280 x 900 | The pattern. Hide the header, or its shadows reach into the picture |
| A header | 1280 x 900 | The header |
| The editor and WP Admin | 1280 x 900 | The window, or the part that the step is about |
| A phone | 390 x 844 | The window |

The docs name a picture in a comment that GitHub hides, on a line of its own, below the step it belongs to and indented like that step:

```html
<!-- site: Shot name="list-of-posts-1" alt="The posts page: its title, a row of categories, a search field and the newest post in a large panel above two rows" -->
```

- The name is the file name of the page and a number: the first picture of `guides/list-of-posts.md` is `list-of-posts-1`.
- A new picture takes the next number. Never give an old number to another picture, because the website finds the file by its name.
- The comment and its alternative text are all that you commit. The file belongs to the website.

### Take one picture

Start the demo, and leave it running:

```sh
npx playwright install chromium    # once
npx @wp-playground/cli@latest server --port=9483 --blueprint=demo/blueprint-local.json --mount=.:/wordpress/wp-content/themes/plastc
```

Then run this in a second terminal, in the root of the repository. The values at the top are for `list-of-posts-1`. Change them for yours. When it fails on a site that has just started, run it again:

```sh
node --input-type=module - <<'JS'
import { chromium } from 'playwright';

const site = 'http://127.0.0.1:9483';
const path = '/journal/';
const file = 'release/list-of-posts-1.jpg';
const [ width, height, scale ] = [ 1280, 900, 2 ];
const show = [ 'header', 'main .wp-block-post-template > li:nth-child(3)' ]; // What to crop to. Empty for the whole window.
const [ edge, least ] = [ 0, 0 ]; // Room around it, and the least width of the crop.
const pattern = ''; // A pattern to show on a page of its own, instead of the path.
const insert = ''; // Editor: blocks to add.
const select = ''; // Editor: the block to select: its name, and after a space a word it holds.
const click = []; // Editor: buttons to press, in order.
const sidebar = false; // Editor: whether the settings are open.
const css = ''; // What must not show.

const admin = path.startsWith( '/wp-admin/' );
const browser = await chromium.launch();
const context = await browser.newContext( { viewport: { width, height }, deviceScaleFactor: scale, reducedMotion: 'reduce' } );
if ( ! admin ) {
	await context.addCookies( [ { name: 'playground_auto_login_already_happened', value: '1', url: site } ] );
}
const page = await context.newPage();
let address = site + path;
if ( pattern ) {
	const writer = await ( await browser.newContext() ).newPage();
	await writer.goto( site + '/wp-admin/post-new.php' );
	await writer.waitForFunction( () => window.wp?.apiFetch );
	const content = '<!-- wp:group {"anchor":"shot","align":"full","layout":{"type":"constrained"}} --><div class="wp-block-group alignfull" id="shot"><!-- wp:pattern {"slug":"' + pattern + '"} /--></div><!-- /wp:group -->';
	address = await writer.evaluate( ( text ) => window.wp.apiFetch( { path: '/wp/v2/pages', method: 'POST', data: { title: 'Sample', status: 'publish', template: 'page-no-title', content: text } } ).then( ( { link } ) => link ), content );
}
await page.goto( address );
await page.waitForLoadState( 'networkidle' );
await page.addStyleTag( { content: '#wpadminbar,.notice,.components-snackbar-list{display:none!important}html,html.wp-toolbar{margin-top:0!important;padding-top:0!important}.interface-interface-skeleton,.edit-site-layout{top:0!important}' + css } );
if ( await page.evaluate( () => !! window.wp?.data?.select( 'core/block-editor' ) ) ) {
	await page.waitForTimeout( 3000 );
	await page.evaluate( ( [ text, name, isOpen ] ) => {
		const { dispatch, select: read } = window.wp.data;
		for ( const guide of [ 'welcomeGuide', 'welcomeGuideStyles', 'welcomeGuidePage', 'welcomeGuideTemplate' ] ) {
			dispatch( 'core/preferences' ).set( 'core/edit-post', guide, false );
			dispatch( 'core/preferences' ).set( 'core/edit-site', guide, false );
		}
		dispatch( 'core/interface' )[ isOpen ? 'enableComplementaryArea' : 'disableComplementaryArea' ]( 'core', 'edit-post/block' );
		if ( text ) {
			dispatch( 'core/block-editor' ).insertBlocks( window.wp.blocks.parse( text ) );
		}
		const blocks = read( 'core/block-editor' );
		const [ type, word = '' ] = name.split( ' ' );
		const id = type && blocks.getClientIdsWithDescendants().find( ( item ) => blocks.getBlockName( item ) === type && JSON.stringify( blocks.getBlockAttributes( item ) ).includes( word ) );
		dispatch( 'core/block-editor' )[ id ? 'selectBlock' : 'clearSelectedBlock' ]( id );
	}, [ insert, select, sidebar ] );
	await page.waitForTimeout( 3000 );
	await page.mouse.move( 100, 300 );
	await page.mouse.move( width / 2, height - 2 );
	for ( const name of click ) {
		await page.getByRole( 'button', { name, exact: true } ).or( page.getByRole( 'menuitem', { name, exact: true } ) ).first().click();
		await page.waitForTimeout( 1000 );
	}
}
await page.evaluate( async () => {
	for ( let y = 0; y < document.body.scrollHeight; y += 500 ) {
		window.scrollTo( 0, y );
		await new Promise( ( done ) => setTimeout( done, 100 ) );
	}
	window.scrollTo( 0, 0 );
	await document.fonts.ready;
	await Promise.all( [ ...document.images ].map( ( image ) => {
		image.loading = 'eager';
		return image.decode().catch( () => {} );
	} ) );
} );
const canvas = page.frame( 'editor-canvas' ) ?? page.mainFrame();
await canvas.addStyleTag( { content: '.editor-visual-editor__post-title-wrapper{visibility:' + ( show.length ? 'hidden' : 'visible' ) + '}' + css } );
await page.waitForTimeout( 1000 );
const boxes = [];
for ( const selector of show ) {
	const part = canvas.locator( selector ).first();
	boxes.push( await ( ( await part.count() ) ? part : page.locator( selector ).first() ).boundingBox() );
}
let clip;
if ( boxes.length ) {
	const y = Math.max( 0, Math.min( ...boxes.map( ( box ) => box.y ) ) - edge );
	let left = Math.min( ...boxes.map( ( box ) => box.x ) ) - edge;
	let right = Math.max( ...boxes.map( ( box ) => box.x + box.width ) ) + edge;
	const more = Math.max( 0, least - right + left ) / 2;
	[ left, right ] = [ Math.max( 0, left - more ), Math.min( width, right + more ) ];
	clip = { x: left, y, width: right - left, height: Math.max( ...boxes.map( ( box ) => box.y + box.height ) ) + edge - y };
}
await page.screenshot( { path: file, ...( file.endsWith( '.jpg' ) && { type: 'jpeg', quality: 86 } ), ...( clip && { clip, fullPage: ! admin } ) } );
await browser.close();
JS
```

For a pattern, change these. This is `page-sections-3`:

```js
const file = 'release/page-sections-3.jpg';
const show = [ '#shot' ];
const [ edge, least ] = [ 0, 0 ];
const pattern = 'plastc/stats';
const css = 'header,footer{display:none!important}';
```

Attach the picture to the pull request. `release/` is not in Git. A maintainer takes it again for the website after the release.

### Check a picture

1. Look at it at full size, and at 700 pixels wide, which is how wide a page shows it. The labels that the step names can be read.
2. Compare every label with the text of the page and with the alternative text.
3. Go through the rules above, from the first to the last.
4. Compare the size: `file release/list-of-posts-1.jpg` says how many pixels it has. The width of the window times the density is the most it can be.
5. Put it beside its neighbors on the same page of the website. Same style, same site, same people.

### For maintainers

The scripts for the pictures are in the repository of the website. After the release, raise the version there first. For a branch that is not released, fetch it from a checkout. Then name one picture or several, by the start of their names:

```sh
PLASTC_FROM=/path/to/plastc PLASTC_REF=my-branch npm run sources -- plastc
npm run pictures -- page-sections-3
npm run build    # fails on a picture that is missing
```

The script says which pictures it could not take. It does not see an ugly crop, so check each one as above.

### The screenshot of the theme

`screenshot.png` is what WordPress shows under Appearance, Themes, and on WordPress.org.

- It shows the front page of the demo, signed out, 1200 x 900, density 1. That is the size WordPress.org asks for, and the only exception to the size above.
- The title of the site is the name of the theme, Plastc, in the default style, as it is right after activation.
- Take it with a script, never by hand. It needs port 9473:

  ```sh
  node bin/screenshot.mjs
  ```

- Compress it without loss, with `oxipng -o 4 --strip safe screenshot.png` for example.

No picture of Plastc is taken by hand. WordPress.org shows no other picture of a theme.

## Commits

[Conventional Commits](https://www.conventionalcommits.org/): `fix: keep the menu button round in the editor`. The version and the changelog come from them.

| Type | Releases |
| --- | --- |
| `fix:`, `perf:` | A patch |
| `feat:` | A minor version |
| `feat!:`, or `BREAKING CHANGE:` in the footer | A major version |
| `docs:`, `test:`, `refactor:`, `style:`, `build:`, `ci:`, `chore:` | Nothing |
| Any type with the scope `demo` or `site` | Nothing |

- The subject has at most 72 characters, starts with a small letter and has no period at the end.
- The subject of a `fix` or `feat` is a line in the public changelog. Write it for the people who use the theme: what they notice, not what you did.
- One change in one commit, with its tests and docs.
- Open the pull request against `main`. Say what changes for people, and list what you did not test. The branch can have any name.
- When people can see the change, attach a picture from before and one from after to the pull request. Take the first on `main` with the same values. These are for the review, so do not commit them.

[Releasing](README.md#releasing) is for the maintainers.

## Do not

- Raise a version, or write one into a file. The release does it.
- Edit `CHANGELOG.md`, or the changelog in `readme.txt`. The release writes both.
- Push to `release` or `alpha`, or create a tag. Each publishes a version.
- Edit a generated file by hand.
- Name or hint at a real club, league, player, brand, company, band or person, in code, tests, demo, docs or pictures.
- Raise the lowest version of WordPress or PHP. Open an issue instead.
- Commit secrets, addresses of your own sites or folders of your tools.
