# Plastc

A WordPress block theme with a soft, molded plastic look for blogs and WooCommerce shops. Buttons are raised and go down when pressed, fields and readouts are set into the page, and fine molded lines divide the sections. Light by default, with a Dark style. No build step: the folder is the theme.

The look comes from [Plastc](https://github.com/thomasguillot/plastc-tailwind), a CSS library. The search panel in the header is its command menu. The other parts that need JavaScript or have no block to sit on are left out: menus, dialogs, tabs, comboboxes, the calendar, toasts, and the light and dark switch.

## Install

Needs WordPress 7.2 and PHP 8.3, or later. Upload `plastc.zip` under Appearance > Themes, or copy or symlink this folder into `wp-content/themes/plastc`, and activate **Plastc**. No plugins are needed. With WooCommerce active the theme also brings shop templates and patterns.

## Documentation

[The documentation](docs/README.md) is in `docs/`:

- [Getting started](docs/getting-started/install.md), with a link to try the theme and its shop in WordPress Playground
- [Patterns](docs/patterns/page-sections.md), [styles](docs/styles/light-and-dark.md) and [the shop](docs/shop/open-your-shop.md)
- [Common problems](docs/guides/troubleshooting.md)
- For developers: [how the theme is built](docs/developers/structure.md), [add a style](docs/developers/add-a-style.md), [make a child theme](docs/developers/child-theme.md) and [add a pattern to the theme](docs/developers/new-pattern.md)

## Demo site

`demo/` seeds a fictional web studio site for trying changes and taking screenshots. See [demo/README.md](demo/README.md).

## Generated files

`theme.json`, `styles/` and most patterns are written by the scripts in `bin/`. Edit the script and run `npm run build`. [How the theme is built](docs/developers/structure.md) says which files, and where the token values come from.

`accessibility.txt` says what was tested for accessibility, with which tools, and what still needs a person with a screen reader. Update it when a template, a pattern or a color changes.

`bin/`, `demo/`, `docs/`, `tests/`, the settings of the tools and this file are for development; `.distignore` lists what to leave out of a release zip.

`screenshot.png` (1200×900) is the picture WordPress and the WordPress.org theme directory show for the theme. It shows the theme's patterns with the text and logo of the demo site, signed out. The screenshot must show the name of the theme as the site title, and the theme's default style as it is right after activation. Here that is Plastc. Retake it when the design changes, with `node bin/screenshot.mjs`, and compress it losslessly.

## Development

[AGENTS.md](AGENTS.md) has the rules for a change and how to open a pull request.

The theme runs without a build step. The tools in this repository write some of its files and check it, and none of them ship. [Install, build and check](AGENTS.md#install-build-and-check) says what they need, how to set them up and what every command does.

CI runs the same commands on every pull request and on `main`. The versions of WordPress, WooCommerce and Theme Check are at the top of `bin/install-wordpress.sh`.

Rules that differ from the standards, and why:

- Stylelint: `no-descending-specificity` is off, because the stylesheets are ordered by component and the rule compares selectors that never meet. `selector-id-pattern` is off and `selector-class-pattern` looks at classes of the theme only, because the others belong to WordPress and WooCommerce. Line heights may be in `rem`, like the text sizes they belong to. `comment-pattern` allows no comment but the theme header.
- PHPCS: the checks for global variables, slow queries and file functions skip `demo/`, whose scripts run once on a throwaway site.

## Releasing

The Playground links in [the install page](docs/getting-started/install.md) work only while this repository is public.

Work lands on `main`. Merging `main` into `release` runs the CI checks and, when they pass, publishes a version:

```sh
git switch release && git pull
git merge origin/main
git push
```

1. [semantic-release](https://semantic-release.gitbook.io/) picks the version from the commit messages since the last tag: `fix:` is a patch, `feat:` a minor, and `feat!:` a major. Commits scoped `demo` or `site` do not ship with the theme, so they release nothing and stay out of the changelog in `readme.txt`. Commits follow [Conventional Commits](https://www.conventionalcommits.org/).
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
