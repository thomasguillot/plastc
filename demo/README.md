# Demo site

The demo site is Plastc, a fictional web and product studio in the fictional city of Port Halden. Seed it into a fresh WordPress 7.2 or later site to check the theme after a change and to retake screenshots. This folder is listed in `.distignore` and is not part of a release.

## Seed a site

The theme must be in `wp-content/themes/plastc`. With a Docker environment, replace `<container>` with the container name:

```sh
docker exec <container> sh -c "cd /var/www/html && wp eval-file wp-content/themes/plastc/demo/seed.php reset-plugins --allow-root"
```

The seed activates the theme, so no other step is needed. It also puts two files in `wp-content/mu-plugins/`: [`static-export-switch.php`](static-export-switch.php), for the [static copy](#static-copy), and [`demo-site.php`](demo-site.php). The second shows a drawing in place of every Gravatar, so that no page of the site asks Gravatar for one. It also keeps WooCommerce from scaling images: the demo images have one size each, because scaling them is the slowest part of a start in Playground. `reset-plugins` switches off every plugin except Simple Local Avatars, and WooCommerce once the shop has been seeded; leave it out to keep your plugins. Running it again updates the same content without creating duplicates, and puts back any demo page or post edited in wp-admin.

Use it on a throwaway site only. It changes the site title, reading, discussion and permalink settings, and permanently deletes the default WordPress post, pages and menu, and the Uncategorized category.

## Add the shop

The studio also sells twelve molded desk objects. [`seed-shop.php`](seed-shop.php) adds them, and needs WooCommerce:

```sh
docker exec <container> sh -c "cd /var/www/html && wp plugin install woocommerce --allow-root && wp eval-file wp-content/themes/plastc/demo/seed-shop.php --allow-root"
```

The two seeds share `helpers.php`. They can run in either order, and more than once, without creating duplicates. The shop seed switches WooCommerce on. After it has run, `seed.php` keeps WooCommerce on, keeps Shop in the menu and gives the shop pages their demo author.

It changes the WooCommerce settings of the site: address, currency, shipping, payments, reviews and account options. The two payment methods, pay on delivery and bank transfer, take no money, so an order can be placed from start to finish. The coupon is `WORKBENCH10`.

## Try it locally in Playground

[`blueprint-shop-local.json`](blueprint-shop-local.json) does what `../blueprint.json` does, with the shop, but uses your checkout in place of GitHub. [`blueprint-local.json`](blueprint-local.json) leaves out the shop, so it starts faster. It needs Node.js. From the repository root, run:

```sh
npx @wp-playground/cli@latest server --port=9483 --blueprint=demo/blueprint-shop-local.json --mount=.:/wordpress/wp-content/themes/plastc
```

Open the address it prints. The mount is writable, so changes made to theme files inside Playground change your checkout. A change to the steps in `../blueprint.json` needs the same change here. The blueprints with the shop run `seed.php` before they install WooCommerce, which starts faster.

`../blueprint-shop.json` has the same steps as `../blueprint.json` and opens on the shop. It stays because published pages link to it.

## Static copy

[`export-static.py`](export-static.py) saves the running demo, as a signed-out visitor sees it, as plain files for a static host. It needs Python 3 only. From the repository root, run:

```sh
demo/export-static.py https://plastc.test https://plastc-wp.space.fast
```

The first address is the demo site, the second the address the copy will be served from. The files go to `demo/.export/`, which Git ignores. To use another folder, give it as a third argument. The folder is emptied first, except for a `.spacefast/` folder, and the script refuses to empty one it did not make. It prints a summary and exits with an error if a URL fails or the demo's address is still in the output.

The copy shows the style the site has saved, and leaves out the shop. Two options change that:

- `--style light` exports the theme's default Light style, whatever style the site has saved
- `--shop` includes the shop

```sh
demo/export-static.py https://plastc.test https://plastc-wp.space.fast --style light
```

Without the shop, the copy has no shop, cart, checkout, account or product pages, no Shop menu item, no cart or account icons and no WooCommerce files. The summary lists any link to the shop that is left, for example one written into a post, and the script exits with an error.

Both work through [`static-export-switch.php`](static-export-switch.php), a must-use plugin that the seed installs. It only acts on requests that carry the script's cookie, and saves nothing, so visitors see the site as before. Anyone who sends the cookie gets the same view, so keep it to demo sites. On a site seeded before it existed, or after changing it, copy it by hand:

```sh
docker exec <container> sh -c "cd /var/www/html && mkdir -p wp-content/mu-plugins && cp wp-content/themes/plastc/demo/static-export-switch.php wp-content/mu-plugins/plastc-static-export-switch.php"
```

These are also left out or changed:

- Feeds, the REST API, oEmbed, RSD, shortlink and pingback links, the generator tag and prefetch rules
- The author archive of any account with no posts
- Comments: the form is shown, but its button is disabled
- Search: the search button and every search field open one sample results page, `/search/`, with posts matching "site". Choose another word with `--search`. Only the first page of results is kept

Every page asks search engines not to index it, and `robots.txt` disallows everything. The host must serve `404.html` for missing pages.

The script only writes files. Publishing them is a separate step, done by hand.

## Author photos

The authors' photos come from the [Simple Local Avatars](https://wordpress.org/plugins/simple-local-avatars/) plugin. Install it before seeding:

```sh
docker exec <container> sh -c "cd /var/www/html && wp plugin install simple-local-avatars --allow-root"
```

The seed activates it, imports the photos and assigns them. Without the plugin, the seed warns and carries on without photos.

## What it contains

- Pages: Home (static front page), Work, Services, Pricing, Journal (posts page), About and Contact
- 10 journal posts in 4 categories, with tags, excerpts and featured images, with dates that follow the day of the seed
- 3 authors with photos, who get random passwords
- Comments with replies on "Rebuilding a ferry timetable for people in a hurry" and "Our launch checklist, all of it"
- One navigation menu, a site logo and site icon
- 7 posts per page, so the journal has 2 pages

With the shop:

- 12 products in 4 categories, with 37 pictures, two attributes, tags, sizes and weights. Two are on sale, one is out of stock, and Tuner Radio comes in three colors
- 14 reviews, one coupon, two shipping methods for the United States and one for everywhere else
- The Shop, Cart, Checkout and My account pages, owned by a demo author, and Shop in the menu
- 8 products per page, so the shop has 2 pages

## Change it

| File | Holds |
| --- | --- |
| `content/pages/*.html`, `content/posts/*.html` | Block markup, one file for each page or post |
| `content/site.json` | Titles, dates, authors, categories, tags, excerpts, comments, menu and settings |
| `content/shop/shop.json` | Products, categories, attributes, reviews, coupon, shipping, payments and shop settings |
| `media/` | Images. Product pictures start with `shop-` |
| `media/avatars/` | Author photos, one for each login. These are photographs, not rendered from `media-src/` |
| `media-src/*.html` | Source of each image, one HTML file named after the image |
| `media-src/plastc-parts.css` | Colors, shadows and parts the images share, taken from the Plastc library |
| `media-src/plastc-shop.css` | The square stage of the product pictures and the parts only they use |
| `render-media.sh` | Renders `media-src/` to `media/` |

In page and post markup, `{{url:name}}` and `{{id:name}}` stand for the URL and attachment ID of `media/name`. The image must be listed under `media` in `content/site.json`. `{{month:2}}` is the month two months after the day of the seed, `{{month:-2}}` the month two months before it, with its year, and `{{day:17}}` the date 17 days after the seed.

The dates in the content files are of 2026. The seed moves those of posts, comments, products and reviews forward by whole weeks, so that the newest is recent and every weekday stays.

The images are HTML and CSS rendered at 1600 x 1000, and the product pictures at 1600 x 1600. After changing a source, render the images again from the theme folder on your computer, then run the seed. Rendering needs Google Chrome or Chromium; seeding does not.

```sh
demo/render-media.sh
demo/render-media.sh work-radio studio
```

The first line renders every image, the second only the ones named. Set `CHROME` to the browser binary if the script does not find it. `media/mark.png` is the site logo and the site icon: a p cut into a raised cap, the mark of the Plastc library. It is 512 pixels wide and transparent, with a shadow that suits both the Light and the Dark style. The theme shows post images at 16:10, the shape they are drawn in, so nothing is cropped.

The seed replaces an image in the media library when its file has changed. If an image shows something else after a change, update its alternative text in `content/site.json`, and in the page that uses it.

The pages are written out as blocks, not inserted as patterns, so a change to a pattern does not reach them.

## Credits

The author photos in `media/avatars/` are from Pexels and are used under the [Pexels License](https://www.pexels.com/license/). They are part of the demo only, not of the shipped theme. They show real people who have no connection with the fictional ones named here.

| Used for | Photographer | Photo |
| --- | --- | --- |
| Nora Quist | Andrea Piacquadio | https://www.pexels.com/photo/smiling-young-woman-looking-at-camera-3945756/ |
| Ellis Marden | Christoph Sixt | https://www.pexels.com/photo/professional-portrait-of-a-smiling-man-in-business-attire-29856511/ |
| Priya Sandhu | Jeff Denlea | https://www.pexels.com/photo/close-up-shot-of-a-woman-smiling-8095706/ |
