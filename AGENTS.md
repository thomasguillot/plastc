# Instructions for contributors and their tools

Read this before you change Plastc, also when a coding agent does the work. [Contribute](docs/CONTRIBUTING.md) is the short version for people. The [README](README.md) has the releases and the exceptions to the coding standards, and [How the theme is built](docs/developers/structure.md) the code.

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

The scripts in `assets/js/` are written by hand and load only where something needs them:

| File | What it does | Loads |
| --- | --- | --- |
| `search.js` | Opens the search dialog and shows results | On pages with a Search block in the style **Icon**, with `assets/css/search.css` |
| `back-to-top.js` | Scrolls to the top | On pages whose footer has a link to `#` or `#top` |

[How the theme is built](docs/developers/structure.md) explains them.

`.distignore` lists what stays out of the zip. A new file for development belongs in it. `npm run release:archive` stops when a file that would ship is not in Git, so commit or remove it first.

## Install, build and check

Needs Node 22.23 or later (CI uses the version in `.nvmrc`), PHP 8.3 or later with Composer, Python 3.10 or later, ShellCheck, WP-CLI, rsync and zip.

Keep the checkout in a folder called `plastc`. WordPress and the PHP tests use the name of the folder.

```sh
npm ci && composer install
python3 -m venv .venv && . .venv/bin/activate   # a place for Ruff, which Git ignores
pip install -r requirements-dev.txt
npx playwright install chromium
```

In a new shell, run `. .venv/bin/activate` again. Without it, `npm run lint` does not find Ruff.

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
docker run --rm -d --name plastc-db --tmpfs /var/lib/mysql -p 3306:3306 -e MARIADB_ROOT_PASSWORD=root -e MARIADB_DATABASE=wordpress_tests mariadb:11.8
npm run release:archive && bin/install-wordpress.sh
```

| Command | What it checks |
| --- | --- |
| `npm run test:php` | PHPUnit, without and with WooCommerce |
| `npm run test:theme-check` | The rules of the WordPress.org theme directory |
| `npm run test:blocks` | Every pattern and template opens in the editor without an invalid block |
| `npm run test:buttons` | Buttons look like those of the library, and a color chosen for one shows |
| `npm run test:layout` | Long names, words and prices fit, from 320 to 1280 pixels, and a logo saves the width it is dragged to in the editor. Takes two minutes |
| `npm run test:shop` | The shop on a small screen: every filter shows and can be used, no price is cut off, and what moves takes its times from the theme |
| `npm run test:search` | The search dialog: what it finds, its keys, a slow connection, and the page without JavaScript |
| `npm run test:back-to-top` | The link in the footer goes to the top, for the mouse and the keyboard |
| `npm run test:axe` | axe-core and sideways scrolling on every pattern that the inserter offers, in light and in dark, at 1280, 390 and 320 pixels, and on the open menu, search panel, filters and cart drawer. `npm run test:axe -- stats cart-drawer /sample-page/` takes patterns, parts and addresses |
| `npm test` | All tests, also those above |

- `test:search` and `test:back-to-top` take the names of browsers: `npm run test:search -- chromium firefox webkit`. Install them once with `npx playwright install`.
- The tests empty the tables of that database. Never point them at one that matters.
- For another database, set `DB_HOST` (`127.0.0.1:3307` works), `DB_NAME`, `DB_USER` and `DB_PASSWORD`.
- Set `PLASTC_TESTS_DIR` to use another folder than `/tmp/plastc-tests`, and `PLASTC_TESTS_PORT` to use another port than 8889, for the script and for the tests.
- The site runs the theme from `release/`. After a change, run `npm run release:archive` again before a test that uses the site.
- `test:axe` leaves out the patterns that the inserter does not offer, such as `hidden-404`. They need the address of a page that shows them, such as `/missing/`. The checkout and its header show only with something in the cart: add a product to the test site, and use `/checkout/?add-to-cart=12` with its ID. `STATES` in `tests/axe.mjs` lists the parts that it opens: `open-menu`, `search-panel`, `filters`, `open-filter` and `cart-drawer`.
- `test:axe` has to see an address signed out, because the admin bar has reports of its own. The Playground site below signs you in, so use the test site, with an address that starts with `/`.
- `test:layout`, `test:shop`, `test:search` and `test:axe` put the site back as it was, also after Ctrl+C. When one was killed, such as with `kill -9`, stop the PHP server that it left on the port. The next of these tests cleans up first.

With PHP 8.6, WP-CLI 2.12 prints `Deprecated` notices about files in `wp-cli.phar`. They are its own, so look for the results between them.

When you are done: `docker rm -f -v plastc-db`. The database is kept in memory, so it leaves nothing behind.

A site to look at, with the demo content and your checkout. It needs Node only:

```sh
npx @wp-playground/cli@latest server --port=9483 --blueprint=demo/blueprint-local.json --mount=.:/wordpress/wp-content/themes/plastc
```

The start says "WordPress latest", but the blueprint picks 7.2. For the shop, use `--blueprint=demo/blueprint-shop-local.json`. The dashboard is at `/wp-admin/`. When it asks, sign in as `admin` with the password `password`. Changes to files show after a reload. For patterns, start it again. Look at the change at 320, 390, 782 and 1280 pixels, in light and in dark, and [from right to left](docs/developers/new-pattern.md#see-it).

## Rules for a change

- **Versions.** WordPress 7.2 and PHP 8.3 are the lowest, and WooCommerce 11.4 for the shop. Newer functions need a check that they exist. Write no fallback for an older version.
- **Blocks.** Patterns and templates use blocks of WordPress only, and of WooCommerce in the shop. The theme never needs a plugin.
- **Where a value goes.** What `theme.json` can say goes into `bin/build-theme-json.py`. Only the rest goes into the stylesheets.
- **CSS.** No comments in stylesheets: the linter refuses them. Write a reason that is not obvious into [How the theme is built](docs/developers/structure.md). Use logical properties, such as `margin-inline-start`, because sites are also read from right to left.
- **Colors.** Name a preset, such as `var(--wp--preset--color--ink)`, never a value. Then every style follows.
- **Motion.** Everything that moves takes its time and its curve from `settings.custom.motion`, such as `var(--wp--custom--motion--hover)` and `var(--wp--custom--motion--ease-out)`. Write no time and no curve of your own. A new value goes into `MOTION` in `bin/build-theme-json.py`. [Make a child theme](docs/developers/child-theme.md) says what each is for. For people who ask for less motion nothing moves: the times are zero then, apart from `spin`. So an animation with `spin`, or a part that jumps or grows without a time, also needs a `prefers-reduced-motion` rule.
- **JavaScript.** Only the scripts [above](#where-things-live), without a library. What they do also works without them: the search goes to the search page, and the link jumps to the top.
- **Accessibility.** WCAG 2.2 AA. Text has a contrast of 4.5:1 in every style. Everything works with the keyboard, shows its focus, fits at 320 pixels, and keeps still for people who ask for less motion.
- **PHP.** Every function starts with `plastc_` and is only defined if it does not exist yet, because a child theme may replace it. Escape everything that is printed, and clean everything that comes from a request.
- **Text.** Every text that a visitor or an editor reads can be translated, with the text domain `plastc`. That includes the texts in patterns.
- **Privacy.** No request to another server, no tracking and no cookies. Typefaces are in `assets/fonts/`.
- **Comments.** Only where a line needs a reason that the code does not show.
- **Depth.** Use the shadows and gradients that are there. [How the theme is built](docs/developers/structure.md) names the depths.
- **The library.** A value that comes from the library changes there first.
- **Buttons.** The buttons follow the library. Never change them here on their own.
- **Search.** In the header, the search is an icon after the account and the cart. It opens a panel with results.
- **The shop.** It is made for modern versions of WooCommerce, 11.4 or later. `inc/woocommerce.php` runs only with WooCommerce, and `inc/no-woocommerce.php` only without it. Try every change in both.
- **Claims.** A site can publish a pattern as it is. Brackets are only for the terms of a shop, which are shipping, returns, refunds and repairs, for how to cancel, and for ways to reach somebody, such as an address or opening hours. The terms of the made-up studio, such as in Questions and Notices, stay as sample text, and the description of the pattern says that they are made up. Keep them short, such as `You have [number] days to change your mind`, and never put them in a headline or a button. Headlines, names, quotes, figures and prices are good sample text, and the description of the pattern says to replace them. What a shop pattern says about a sale or about sales shows only while it is true. A pattern has to look finished in the inserter.

These names are saved in the posts and settings of sites. Add new ones, and never rename or remove an old one:

- the slugs of patterns, `plastc/hero-readout`, and of templates and parts
- the slugs of colors, sizes, typefaces and shadows
- the names of block styles, which are classes in posts: `is-style-panel`, or `is-style-icon` for the search
- the names in `settings.custom.motion`, which child themes use
- classes that PHP reads, such as `plastc-shop-section`

## What changes together

In one pull request:

| When you change | Also change |
| --- | --- |
| What people see or do | Its page in `docs/`, and the pictures it makes untrue |
| Something that `llms.txt` says: the lowest versions of WordPress and PHP, the version of WordPress it is tested up to, or the title or first sentence of a page in `docs/` | Say in the pull request that `llms.txt` changes. Its other facts change in a pull request on [the website](https://github.com/thomasguillot/plastc-site): the tagline is in `family.json`, and the license, the sentence about WooCommerce, and the groups and order of the pages are in `site.config.mjs` |
| A pattern | [Page sections](docs/patterns/page-sections.md) or [Shop sections](docs/patterns/shop-sections.md), and the lists in `readme.txt` when they name what you changed. For a new one, follow [Add a pattern to the theme](docs/developers/new-pattern.md) |
| A button or a block style | [Buttons](docs/styles/buttons.md) or [Block styles](docs/styles/block-styles.md), and `parts()` in `bin/build-patterns.py`, which shows them all |
| A template, a pattern, a color or anything with the keyboard | `accessibility.txt`, when you have tested the change: `npm run test:axe`, and the keyboard by hand. A template needs the address of a page that uses it, such as `npm run test:axe -- /sample-page/`. Say what you tested, with which tool, and what fails. Without a test leave the file alone, and say so in the pull request |
| What the theme is or offers | The description in `style.css`, and `readme.txt` above its changelog |
| The steps in a blueprint | The same steps in the others: `blueprint*.json` and `demo/` |
| The markup of a pattern | Its copies in `demo/`. Search there for a class or a word of the pattern. Change their markup, and keep their own text |
| A typeface, picture or library | Its credit and license in `readme.txt` |
| The look of the front page | `screenshot.png`, see [below](#the-screenshot-of-the-theme) |
| A page in `docs/` that is new | The list in [its README](docs/README.md). The page also needs an entry in `site.config.mjs` on [the website](https://github.com/thomasguillot/plastc-site), so say so in the pull request |
| A tool or a command | This file |

- Every fact has one home. Link to it instead of writing it again.
- Docs say how things are now, not what changed.
- Docs are in US English, in short and plain sentences, with labels exactly as they are on the screen. No em dashes and no praise.
- The website is https://plastc-wp.space.fast. It shows `docs/` of the latest release, with pictures of its own. It has [a repository of its own](https://github.com/thomasguillot/plastc-site), with the scripts that take its pictures. It follows after a release, so the docs of your change go live with your change.
- The website also writes every page as Markdown, and [llms.txt](https://plastc-wp.space.fast/llms.txt) to find them, for programs that read the docs. Its build makes them after a release, from the pages, `style.css` and the settings of the website, so never edit them.
- The website refuses a page in `docs/` that hides something: tag characters, marks that turn the direction of text, or a link without words. They can carry text that nobody sees in a review. Take them out. To check a page, run `npm run docs` in [the folder of the website](#take-a-picture), after `npm run sources`. It names the page and the line.

## Pictures

### Rules for every picture

These are the same for Gunnr, Gaffr and its extensions, Base Layr, Plastc and Simple Logo Gallery.

- Show the product as it is on your branch, in WordPress 7.2, in US English.
- Use light mode and the default style, unless the page is about another one.
- One size for all: a window of 1280 x 900, and 390 x 844 for a phone, both at density 2. When something is higher than the window, make the window higher. Make it wider only where the table below says so. When something is small, crop closer.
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
- **Name:** the title of the site is Plastc in every picture, also in those of a new site without the demo, such as for the install and the first menu. People see the name of the product.
- **Logo:** `demo/media/mark.png`, a p cut into a raised cap. It is the mark of the [Plastc library](https://github.com/thomasguillot/plastc-tailwind), so do not draw it anew. `demo/media-src/mark.html` is its source here, and `demo/render-media.sh mark` renders it. It belongs to the demo, and not to the theme.
- **Style:** Default, which is light. `light-and-dark-*` shows Dark, and `colors-*` other colors.
- **People:** Nora Quist is signed in where the editor shows an author. A customer of the shop is Marin Holt.
- **Shop:** only in pictures of `docs/shop/`, of shop sections, and of the header with its cart.
- **Format:** all public pages are JPEG, because the soft shadows are like a drawing, and a PNG of them is very large.

| Shows | Window | Crop |
| --- | --- | --- |
| A public page | 1280 x 900 | All of the width, from the top to the end of what the step is about |
| A pattern | 1280 x 900 | The pattern. Hide the header, or its shadows reach into the picture |
| A header | 1280 x 900 | The header |
| A header in the Site Editor | 1440 x 900 | Everything below the top bar. In a narrower window the menu does not fit beside the settings |
| The editor and WP Admin | 1280 x 900 | The window, or the part that the step is about |
| A phone | 390 x 844 | The window |

The docs name a picture in a comment that GitHub hides, on a line of its own, below the step it belongs to and indented like that step:

```html
<!-- site: Shot name="list-of-posts-1" alt="The posts page: its title, a row of categories, a search field and the newest post in a large panel above two rows" -->
```

- The name is the file name of the page and a number: the first picture of `guides/list-of-posts.md` is `list-of-posts-1`.
- A new picture takes the next number. Never give an old number to another picture, because the website finds the file by its name.
- The comment and its alternative text are all that you commit. The file belongs to the website.

### Take a picture

The scripts are in [the repository of the website](https://github.com/thomasguillot/plastc-site). They start a throwaway WordPress with your change, take the picture and stop it. They need no account.

Commit your change first, because the scripts read a commit and not your files. Then, in the folder of this repository:

```sh
git clone https://github.com/thomasguillot/plastc-site.git ../plastc-site
cd ../plastc-site
npm ci
npx playwright-core install chromium
PLASTC_FROM=../plastc PLASTC_REF=my-branch npm run sources
npm run pictures -- page-sections-3
git restore generated
npm run build
```

- Put the name of your branch in place of `my-branch`. After another commit, run it again from `npm run sources`.
- `npm run pictures` takes the start of one name or several. Without a name it takes all of them.
- The picture is in `images/`, such as `images/page-sections-3.jpg`.
- The script says which pictures it could not take, for example because a button has another name now. Correct that in `scripts/pictures.mjs`.
- A new picture gets an entry in `scripts/pictures.mjs`. Copy the one of a picture that is like it.
- When the script still has another size or format than the rules above, change it for your picture.
- `git restore generated` takes back the note of your branch. Without it the build fails.
- The last line of the build has to say 0 problems.
- The package of the website comes from GitHub. npm 12 takes it because of the `.npmrc` there.
- The sites use port 9474. Set `PORT` for another one.

### Check a picture

1. Look at it at full size, and at 700 pixels wide, which is how wide a page shows it. The labels that the step names can be read.
2. Compare every label with the text of the page and with the alternative text.
3. Go through the rules above, from the first to the last.
4. Compare the size: `file images/page-sections-3.jpg` says how many pixels it has. The width of the window times the density is the most it can be.
5. Put it beside its neighbors on the same page of the website. Same style, same site, same people.

### Two pull requests

1. **Here:** the code and the docs, with the comment and the alternative text of the picture. Say which pictures change.
2. **On [the website](https://github.com/thomasguillot/plastc-site):** the picture. Link to the first pull request in its text. Commit `images/`, and `scripts/` when you changed it, and nothing in `generated/`.

They go in this order:

1. The first one is merged.
2. A maintainer releases a version with it.
3. The second one is merged, and a maintainer raises the version in `site.config.mjs` there and writes `generated/` again.
4. A maintainer publishes the website. Nobody else does, and merging does not publish it.

Keep the second one a draft until the release. Merged earlier, the website would show something that nobody can install.

### The screenshot of the theme

`screenshot.png` is what WordPress shows under Appearance, Themes, and on WordPress.org.

- It shows the front page of the demo with its shop, signed out, 1200 x 900, density 1. That is the size WordPress.org asks for, and the only exception to the size above.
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
| `feat!:` | A major version |
| `docs:`, `test:`, `refactor:`, `style:`, `build:`, `ci:`, `chore:` | Nothing |
| Any type with the scope `demo` or `site` | Nothing |

- A commit has a subject line only, without a body or trailers.
- The subject has at most 72 characters, starts with a small letter and has no period at the end.
- The subject of a `fix` or `feat` is a line in the public changelog. Write it for the people who use the theme: what they notice, not what you did.
- One change in one commit, with its tests and docs.
- Before you open the pull request, run `npm run lint`, `npm run release:archive` and `npm test`, in this order. CI runs all of them. `npm test` runs no linter, and it tests the copy of the theme in `release/`.
- Open the pull request against `main` and fill in [its template](.github/PULL_REQUEST_TEMPLATE.md), also when you open it from the command line. The branch can have any name.
- When people can see the change, attach a picture from before and one from after to the pull request. For something new, attach only the one from after. The one from before is in `images/` on the website, or comes from the same script with `main` as the branch.

[Releasing](README.md#releasing) is for the maintainers.

## Do not

- Raise a version, or write one into a file. The release does it.
- Edit `CHANGELOG.md`, or the changelog in `readme.txt`. The release writes both.
- Push to `release` or `alpha`, or create a tag. Each publishes a version.
- Edit a generated file by hand.
- Name or hint at a real club, league, player, brand, company, band or person, in code, tests, demo, docs or pictures.
- Raise the lowest version of WordPress or PHP. Open an issue instead.
- Commit secrets, addresses of your own sites or folders of your tools.
