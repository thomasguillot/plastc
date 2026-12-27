# Plastc

A WordPress block theme with a soft, molded plastic look for blogs and WooCommerce shops. Buttons are raised and go down when pressed, fields and readouts are set into the page, and fine molded lines divide the sections. Light by default, with a Dark style. No build step: the folder is the theme.

The look comes from [Plastc](https://github.com/thomasguillot/plastc-tailwind), a CSS library. The parts of the library that need JavaScript or have no block to sit on are left out: menus, dialogs, tabs, comboboxes, the calendar, toasts, and the light and dark switch.

## Install

Copy or symlink this folder into `wp-content/themes/plastc` and activate **Plastc**. Needs WordPress 7.2 and PHP 8.3, or later.

## Try it in Playground

[Open Plastc in WordPress Playground](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/thomasguillot/plastc/main/blueprint.json). It runs in your browser with the demo content, and nothing is saved to a server.

The link works once this repository is public and `demo/` and `blueprint.json` are on `main`.

[Open the shop version](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/thomasguillot/plastc/main/blueprint-shop.json) to try it with WooCommerce and twelve products. It takes longer to start.

## WooCommerce

With WooCommerce active the theme brings shop templates, nine shop patterns, a cart key and an account key in the header, and three stylesheets in `assets/css/`. Without it, none of that loads.

- `inc/woocommerce.php` holds the PHP, and `functions.php` loads it only when WooCommerce is active. When it is not, `functions.php` drops the shop patterns and hides the shop templates, so a page called Cart stays an ordinary page.
- `patterns/header.php` and `patterns/navigation-overlay.php` print the shop keys only when WooCommerce is active. A header saved in the Site Editor keeps what it had when it was saved.
- One template, `archive-product`, serves the shop, categories, tags, brands and attributes: WooCommerce falls back to it for each of them.
- Type, colors and borders of the shop blocks are in `bin/build-theme-json.py` (`SHOP`). Shadows, gradients, states and layout, and the pages WooCommerce prints without blocks, such as My account, are in `assets/css/`: `woocommerce.css` loads on every page, `woocommerce-checkout.css` on the cart, checkout and order confirmation, and `woocommerce-account.css` on those, on My account and where an order can be tracked.
- The filters above the catalog are WooCommerce's own blocks. A filter in the **Key** block style sits behind a key: `plastc_render_filter_key()` in `inc/woocommerce.php` turns its heading into a button and the rest into a native popover, so there is no script. Up to 781px wide, WooCommerce lists the same filters in its overlay and the stylesheet hides the keys. The overlay's width comes from `settings.viewport.tablet` in `theme.json`; change both together.
- In `patterns/hidden-shop-product.php` the gallery's thumbnails come before the large picture, and the stylesheet places them after it. Keep that order: WooCommerce 11.4 moves the focus from the thumbnails to the picture on Tab, and in the other order the keyboard cannot leave the gallery.
- WooCommerce scrolls the gallery by the width of the whole picture area, so show one picture at a time there.
- The accordion after the specifications in the same pattern is empty on purpose. WooCommerce adds the tabs of other plugins to it, and the stylesheet hides it when there are none.
- Related products leave out the upsells, which have their own list on the page. See `plastc_related_products_without_upsells()`.

Built and tested with WooCommerce 11.4.1.

## Depth

Every part sits at one of four depths, as in the Plastc library:

- **Plane**: the housing and every layout container. Flush, and separated by a molded seam (a hairline and a highlight lip), never by a shadow.
- **Raised**: only parts you press, such as buttons and keys.
- **Recessed**: only parts that hold input or output, such as fields, wells and readouts.
- **Float**: only overlays, such as submenus.

Shadows are built from a light at the top left. Colors come from the `theme.json` palette and the `--wp--custom--k--*` tokens, so the Dark style only swaps values.

### Button colors

The theme's own buttons are the opaque gradients of the Plastc library. A color chosen on a button, in Styles or in a child theme's `theme.json` gets translucent light and shade on top instead (`--k-shade` in `style.css`). `plastc_enqueue_button_colors()` in `functions.php` finds these buttons and prints the rule that gives it to them. A color for all buttons leaves Signal, Go, Quiet and Danger as they are, because each has a fill of its own; Danger needs it so that its red text stays readable. The main shop buttons follow the background and text colors of the Signal style. In the editors every button gets the translucent light, so a color shows before it is saved. Two choices in Styles do not show: a hover color alone for the buttons in a Group, and a color set only for phones or tablets.

When you change the background color of buttons, check their text color too: it is in the same panel, and the theme does not adjust it for you.

## Layouts

The pages are laid out like the front of a device, not like a web app. The parts are shared, so change them in one place:

| Part | Where it is used | Pattern or style |
| --- | --- | --- |
| Console | Shop, categories, tags, attributes and product search | `hidden-shop-archive`, `hidden-shop-search`, `hidden-shop-filters` |
| Shelves | The products under the console, two to a row | `hidden-shop-shelves`, `hidden-shop-card` |
| Rack | Short lists of products: related products, upsells and the shop patterns | `hidden-shop-row` |
| Device and deck | Single product and the product hero pattern | `.plastc-device` |
| Log | Posts page, archives, search results and the posts under an article | `hidden-post-log`, `hidden-post-row` |
| Cover | The top of an article, with its label strip | `hidden-single` |
| Receipt | Order summary in the cart and checkout, and the totals of an order | `assets/css/woocommerce-checkout.css` |

An article and a product show a lead under the title only when they have an excerpt of their own: `plastc_hide_generated_lead()` leaves out the one WordPress would make from the first words of the text. It looks for the class `plastc-lead` on the Excerpt block.

The front page and the custom template `page-no-title` print no title. The hero patterns (`hero-readout`, `shop-hero` and `shop-home`) bring the h1.

On the first page of the blog, the newest post becomes a large panel. That is CSS only: every post in the log has the same markup.

The menu folds into a key up to 781px wide, or 1023px when the shop's keys are in the header.

## Demo site

`demo/` seeds a fictional web studio site for trying changes and taking screenshots. See [demo/README.md](demo/README.md).

## Generated files

These files are written by scripts, so edit the script and run it again instead of editing them by hand:

- `theme.json`, `styles/dark.json` and the Button style variations in `styles/blocks/`, from `bin/build-theme-json.py`
- The inserter patterns, from `bin/build-patterns.py`: `call-panel`, `compare`, `feature-rows`, `hero-readout`, `logo-strip`, `notice`, `parts`, `plans`, `questions`, `quotes`, `stats` and the nine `shop-*` ones in `patterns/`

```sh
npm run build   # or: python3 bin/build-theme-json.py && python3 bin/build-patterns.py
```

They need Python 3.10 or later and nothing else.

To add a pattern, write a function in `bin/build-patterns.py` with the blocks of `bin/block_markup.py` and add it to `PATTERNS`. To write one by hand instead, start its name with `hidden-`, or add the name to the list in `bin/check-generated.sh`. After removing or renaming one, delete the old file; `npm run test:generated` names it.

The shop patterns copy their product row from `patterns/hidden-shop-row.php`, so run `bin/build-patterns.py` again after editing that file.

Everything else (`style.css`, `functions.php`, `inc/`, `assets/css/`, templates, parts, and the `header`, `checkout-header`, `mini-cart`, `footer`, `navigation-overlay` and `hidden-*` patterns) is written by hand.

The token values come from `plastc.css` in the Plastc library. When the library changes, update the values at the top of `bin/build-theme-json.py`, the matching recipes in `style.css` and the looks in `tests/plastc-buttons.json`.

`accessibility.txt` says what was tested for accessibility, with which tools, and what still needs a person with a screen reader. Update it when a template, a pattern or a color changes.

`bin/`, `demo/`, `tests/`, the settings of the tools and this file are for development; `.distignore` lists what to leave out of a release zip.

`screenshot.png` (1200×900) is the picture WordPress and the WordPress.org theme directory show for the theme. It shows the theme's patterns in the default style, with the text and logo of the demo site; retake it when the design changes.

## Development

The tools below check the theme, and none of them ship. They need Node 26, PHP 8.3 or later with Composer, Python 3.10 or later, ShellCheck, WP-CLI and rsync.

```sh
npm install
composer install
pip install -r requirements-dev.txt   # Ruff
npx playwright install chromium

npm run build                         # write the generated files again
npm run lint                          # CSS, JavaScript, PHP, Python and shell scripts
npm run test:js                       # the scripts for releases and for these checks
npm run test:generated                # generated files match the scripts in bin/, and none is left over
npm run test:schemas                  # theme.json, styles and blueprints are valid
npm run test:contrast                 # text and focus colors, in Light and Dark
npm run release:archive               # release/plastc.zip, from files in git, with a list of them
```

The other tests need WordPress and an empty database. `bin/install-wordpress.sh` puts WordPress, WooCommerce, Theme Check and the WordPress test library in `/tmp/plastc-tests`; set `PLASTC_TESTS_DIR` to use another folder, for the script and for the tests. The site is on port 8889; set `PLASTC_TESTS_PORT` to use another, for both. Run it again after changing a version at its top. The site there runs the theme from `release/`, so build the archive again after a change.

```sh
docker run -d --name plastc-db -p 3306:3306 -e MARIADB_ROOT_PASSWORD=root -e MARIADB_DATABASE=wordpress_tests mariadb:11.8
npm run release:archive && bin/install-wordpress.sh

npm run test:php                      # PHPUnit, without and with WooCommerce
npm run test:theme-check              # the checks of the WordPress.org theme directory
npm run test:blocks                   # every pattern and template opens in the editor without an invalid block
npm run test:buttons                  # buttons look like plastc.css, and a color chosen for them shows
npm run test:layout                   # long names, words and prices fit on the screen, from 320 to 1280 pixels
```

`DB_HOST`, `DB_NAME`, `DB_USER` and `DB_PASSWORD` point the script at another database. The tests empty their tables, so never use one that matters. `npm test` runs all of them.

CI runs the same commands on every pull request and on `main`. The versions of WordPress, WooCommerce and Theme Check are at the top of `bin/install-wordpress.sh`.

Rules that differ from the standards, and why:

- Stylelint: `no-descending-specificity` is off, because the stylesheets are ordered by component and the rule compares selectors that never meet. `selector-id-pattern` is off and `selector-class-pattern` looks at classes of the theme only, because the others belong to WordPress and WooCommerce. Line heights may be in `rem`, like the text sizes they belong to. `comment-pattern` allows no comment but the theme header.
- PHPCS: the checks for global variables, slow queries and file functions skip `demo/`, whose scripts run once on a throwaway site.

## Releasing

Work lands on `main`. Merging `main` into `release` runs the CI checks and, when they pass, publishes a version:

```sh
git switch release && git pull
git merge origin/main
git push
```

1. [semantic-release](https://semantic-release.gitbook.io/) picks the version from the commit messages since the last tag: `fix:` is a patch, `feat:` a minor, and `feat!:` or a `BREAKING CHANGE:` footer a major. Commits scoped `demo` or `site` do not ship with the theme, so they release nothing and stay out of the changelog in `readme.txt`. Commits follow [Conventional Commits](https://www.conventionalcommits.org/).
2. It writes the version into `style.css`, `readme.txt` and `package.json`, updates `CHANGELOG.md` and the changelog in `readme.txt`, tags the commit and attaches the theme zip to a GitHub release.
3. The release is merged back into `main`. Once it is switched on, the deploy to WordPress.org runs as well.

Pushing to `alpha` publishes a pre-release on GitHub only. It works once the `release` branch exists.

For the first release, create the branch: `git push origin origin/main:refs/heads/release`. Without an earlier tag it is always 1.0.0, whatever the commits say. Its notes are the `= 1.0.0 =` entry in `readme.txt`, so edit that entry first.

If a release fails, re-run the workflow: the deploy and the merge into `main` run after every successful run on `release`. If the tag was pushed but the GitHub release is missing, the re-run does not create it, so create it by hand and attach the zip.

### WordPress.org

Upload the first version by hand: run `npm run release:archive` and send `release/plastc.zip` at <https://wordpress.org/themes/upload/>. After it is approved, new versions can go [through SVN](https://developer.wordpress.org/themes/releasing-your-theme/updating-your-theme/), which is what the "Deploy to WordPress.org" workflow does. It is off until, in the repository settings, you:

- add the secrets `WP_ORG_USERNAME` and `WP_ORG_PASSWORD`;
- add the variable `WP_ORG_DEPLOY` with the value `true`.

A version on WordPress.org can never be changed, only followed by a higher one. The workflow can also be run by hand, as a dry run by default, to preview what would be committed.

## Credits

Geist and Geist Mono are bundled under the SIL Open Font License. See `readme.txt`.

## License

GNU General Public License, version 2 or later, the same as WordPress. See `LICENSE`.
