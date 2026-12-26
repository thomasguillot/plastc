# Plastc

The WordPress block theme of the [Plastc](https://github.com/thomasguillot/plastc-tailwind) library: a warm housing, raised parts you press, recessed parts that hold input, and planes separated by a molded seam. Light by default, with a Dark style. No build step: the folder is the theme.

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

The theme's own buttons are the opaque gradients of the Plastc library. A color chosen on a button, in Styles or in a child theme's `theme.json` gets translucent light and shade on top instead (`--k-shade` in `style.css`). `plastc_enqueue_button_colors()` in `functions.php` tells the stylesheets which button styles have such a color. The main shop buttons follow the background and text colors of the Signal style. In the editors every button gets the translucent light, so a color shows before it is saved. Two choices in Styles do not show: a hover color alone for the buttons in a Group, and a color set only for phones or tablets.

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
| Receipt | Order summary in the cart and checkout, and the totals of an order | `assets/css/woocommerce.css` |

On the first page of the blog, the newest post becomes a large panel. That is CSS only: every post in the log has the same markup.

The menu folds into a key up to 781px wide, or 1023px when the shop's keys are in the header.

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

They need Python 3 and nothing else. The shop patterns copy their product row from `patterns/hidden-shop-row.php`, so run `bin/build-patterns.py` again after editing that file.

Everything else (`style.css`, `functions.php`, `assets/css/woocommerce.css`, templates, parts, and the `header`, `checkout-header`, `mini-cart`, `footer`, `navigation-overlay` and `hidden-*` patterns) is written by hand.

The token values come from `plastc.css` in the Plastc library. When the library changes, update the values at the top of `bin/build-theme-json.py` and the matching recipes in `style.css`.

`accessibility.txt` says what was tested for accessibility, with which tools, and what still needs a person with a screen reader. Update it when a template, a pattern or a color changes.

`bin/`, `demo/` and this file are for development; `.distignore` lists what to leave out of a release zip.

`screenshot.png` (1200×900) is the picture WordPress and the WordPress.org theme directory show for the theme. It is a capture of the theme's own patterns in its default style; retake it when the design changes.

## Credits

Geist and Geist Mono are bundled under the SIL Open Font License. See `readme.txt`.

## License

GNU General Public License, version 2 or later, the same as WordPress. See `LICENSE`.
