# Plastc

The WordPress block theme of the [Plastc](https://github.com/thomasguillot/plastc-tailwind) library: a warm housing, raised parts you press, recessed parts that hold input, and planes separated by a moulded seam. Light by default, with a Dark style. No build step: the folder is the theme.

## Install

Copy or symlink this folder into `wp-content/themes/plastc` and activate **Plastc**. Needs WordPress 7.2 or later.

## Try it in Playground

[Open Plastc in WordPress Playground](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/thomasguillot/plastc/main/blueprint.json). It runs in your browser with the demo content, and nothing is saved to a server.

The link works once this repository is public and `demo/` and `blueprint.json` are on `main`.

[Open the shop version](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/thomasguillot/plastc/main/blueprint-shop.json) to try it with WooCommerce and twelve products. It takes longer to start.

## WooCommerce

With WooCommerce active the theme brings shop templates, nine shop patterns, a cart key and an account key in the header, and `assets/css/woocommerce.css`. Without it, none of that loads.

- `inc/woocommerce.php` holds the PHP, and `functions.php` loads it only when WooCommerce is active. When it is not, `functions.php` drops the shop patterns and hides the shop templates, so a page called Cart stays an ordinary page.
- `patterns/header.php` and `patterns/navigation-overlay.php` print the shop keys only when WooCommerce is active. A header saved in the Site Editor keeps what it had when it was saved.
- One template, `archive-product`, serves the shop, categories, tags, brands and attributes: WooCommerce falls back to it for each of them.
- Type, colors and borders of the shop blocks are in `bin/build-theme-json.py` (`SHOP`). Shadows, gradients, states and layout, and the pages WooCommerce prints without blocks, such as My account, are in `assets/css/woocommerce.css`.
- In `patterns/hidden-shop-product.php` the gallery's thumbnails come before the large picture. Keep that order: WooCommerce 11.4 moves the focus from the thumbnails to the picture on Tab, and in the other order the keyboard cannot leave the gallery.

Built and tested with WooCommerce 11.4.1.

## Demo site

`demo/` seeds a fictional web studio site for trying changes and taking screenshots. See [demo/README.md](demo/README.md).

## Generated files

These files are written by scripts, so edit the script and run it again instead of editing them by hand:

- `theme.json`, `styles/dark.json` and the Button style variations in `styles/blocks/`, from `bin/build-theme-json.py`
- The inserter patterns, from `bin/build-patterns.py`: `call-panel`, `compare`, `feature-rows`, `hero-readout`, `logo-strip`, `notice`, `parts`, `plans`, `questions`, `quotes`, `stats` and the nine `shop-*` ones in `patterns/`

```sh
python3 bin/build-theme-json.py
python3 bin/build-patterns.py
```

They need Python 3 and nothing else. Everything else (`style.css`, `functions.php`, `assets/css/woocommerce.css`, templates, parts, and the `header`, `checkout-header`, `mini-cart`, `footer`, `navigation-overlay` and `hidden-*` patterns) is written by hand.

The token values come from `plastc.css` in the Plastc library. When the library changes, update the values at the top of `bin/build-theme-json.py` and the matching recipes in `style.css`.

`accessibility.txt` says what was tested for accessibility, with which tools, and what still needs a person with a screen reader. Update it when a template, a pattern or a colour changes.

`bin/`, `demo/` and this file are for development; `.distignore` lists what to leave out of a release zip.

`screenshot.png` (1200×900) is the picture WordPress and the WordPress.org theme directory show for the theme. It is a capture of the theme's own patterns in its default style; retake it when the design changes.

## Credits

Geist and Geist Mono are bundled under the SIL Open Font License. See `readme.txt`.

## Licence

GNU General Public License, version 2 or later, the same as WordPress. See `LICENSE`.
