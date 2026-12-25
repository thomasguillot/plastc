# Demo site

The demo site is Plastc, a fictional web and product studio in the fictional city of Port Halden. Seed it into a fresh WordPress 7.2 or later site to check the theme after a change and to retake screenshots. This folder is listed in `.distignore` and is not part of a release.

## Seed a site

The theme must be in `wp-content/themes/plastc`. With a Docker environment, replace `<container>` with the container name:

```sh
docker exec <container> sh -c "cd /var/www/html && wp plugin deactivate --all --allow-root && wp eval-file wp-content/themes/plastc/demo/seed.php --allow-root"
```

The seed activates the theme, so no other step is needed. Running it again updates the same content without creating duplicates, and puts back any demo page or post edited in wp-admin.

Use it on a throwaway site only. It changes the site title, reading, discussion and permalink settings, and permanently deletes the default WordPress post, pages and menu, and the Uncategorized category.

## Try it locally in Playground

[`blueprint-local.json`](blueprint-local.json) does what `../blueprint.json` does, but uses your checkout in place of GitHub. It needs Node.js. From the repository root, run:

```sh
npx @wp-playground/cli@latest server --blueprint=demo/blueprint-local.json --mount=.:/wordpress/wp-content/themes/plastc
```

Open the address it prints. The mount is writable, so changes made to theme files inside Playground change your checkout. A change to the steps in `../blueprint.json` needs the same change here.

## Static copy

[`export-static.py`](export-static.py) saves the running demo, as a signed-out visitor sees it, as plain files for a static host. It needs Python 3 only. From the repository root, run:

```sh
demo/export-static.py https://plastc.test https://plastc-wp.space.fast
```

The first address is the demo site, the second the address the copy will be served from. The files go to `demo/.export/`, which Git ignores. To use another folder, give it as a third argument. The folder is emptied first, and the script refuses to empty one it did not make. It prints a summary and exits with an error if a URL fails or the demo's address is still in the output.

The copy shows the style the site has saved. These are left out or changed:

- Feeds, the REST API, oEmbed, RSD, shortlink and pingback links, the generator tag and prefetch rules
- The author archive of any account with no posts
- Comments: the form is shown, but its button is disabled
- Search: every search opens one sample results page, `/search/`, with posts matching "site". Choose another word with `--search`. Only the first page of results is kept
- Commenters' Gravatar images are saved with the site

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
- 10 journal posts in 4 categories, with tags, excerpts and featured images, dated April to December 2026
- 3 authors with photos, who get random passwords
- Comments with replies on "Rebuilding a ferry timetable for people in a hurry" and "Our launch checklist, all of it"
- One navigation menu, a site logo and site icon
- 7 posts per page, so the journal has 2 pages

## Change it

| File | Holds |
| --- | --- |
| `content/pages/*.html`, `content/posts/*.html` | Block markup, one file for each page or post |
| `content/site.json` | Titles, dates, authors, categories, tags, excerpts, comments, menu and settings |
| `media/` | Images |
| `media/avatars/` | Author photos, one for each login. These are photographs, not rendered from `media-src/` |
| `media-src/*.html` | Source of each image, one HTML file named after the image |
| `media-src/plastc-parts.css` | Colors, shadows and parts the images share, taken from the Plastc library |
| `render-media.sh` | Renders `media-src/` to `media/` |

In page and post markup, `{{url:name}}` and `{{id:name}}` stand for the URL and attachment ID of `media/name`. The image must be listed under `media` in `content/site.json`.

The images are HTML and CSS rendered at 1600 x 1000. After changing a source, render the images again from the theme folder on your computer, then run the seed. Rendering needs Google Chrome or Chromium; seeding does not.

```sh
demo/render-media.sh
demo/render-media.sh work-radio studio
```

The first line renders every image, the second only the ones named. Set `CHROME` to the browser binary if the script does not find it. Post cards crop images to 16:9, so keep 25 pixels clear at the top and bottom of the 800 x 500 page.

The seed replaces an image in the media library when its file has changed. If an image shows something else after a change, update its alternative text in `content/site.json`, and in the page that uses it.

The pages are written out as blocks, not inserted as patterns, so a change to a pattern does not reach them.

## Credits

The author photos in `media/avatars/` are from Pexels and are used under the [Pexels License](https://www.pexels.com/license/). They are part of the demo only, not of the shipped theme. They show real people who have no connection with the fictional ones named here.

| Used for | Photographer | Photo |
| --- | --- | --- |
| Nora Quist | Andrea Piacquadio | https://www.pexels.com/photo/smiling-young-woman-looking-at-camera-3945756/ |
| Ellis Marden | Christoph Sixt | https://www.pexels.com/photo/professional-portrait-of-a-smiling-man-in-business-attire-29856511/ |
| Priya Sandhu | Jeff Denlea | https://www.pexels.com/photo/close-up-shot-of-a-woman-smiling-8095706/ |
