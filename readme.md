# Workfolio

Workfolio is a starter theme for ClassicPress.

The theme's primary goal is to offer a modern development experience for ClassicPress theme authors while sticking as close to possible to ClassicPress standards as we can.  Sometimes those things don't always mesh well.  This theme aims to balance that.

## Requirements

There's a few requirements in order to develop a new theme or contribute back to the project:

* PHP 7.4+ (preferably 8+).
* [Git](https://git-scm.com/) for version control.
* [Composer](https://getcomposer.org/) for managing PHP dependencies.
* [Node](https://nodejs.org) 20.19 or later, or 22.12 or later.
* [NPM](https://www.npmjs.com/) or [Yarn](https://yarnpkg.com/en/) (your choice) for managing JS dependencies.

You should feel reasonably comfortable using the command line. The theme tries to keep this as simple as possible, but some command line knowledge is necessary in modern development.

## Building

<pre>
composer install --no-dev
npm ci
npm run build
</pre>

Run `composer install` first: the Sass build loads Chassis's tools from `vendor/`. `npm run watch` rebuilds the assets as you work. Assets are built by [Vite](https://vite.dev) into `public/assets`, and the theme loads them by their source path with `Workfolio\Vite\asset()`, for example `asset( 'resources/scss/screen.scss' )`.

## Exporting

To upload the theme to a site, export a copy with only what ClassicPress needs:

<pre>
composer install --no-dev
npm run build
</pre>

`npm run build` builds the assets, then runs `npm run export`, which copies the theme into `dist/workfolio/`. Zip that folder and upload it in *Appearance → Themes → Add New*.

The copy has `style.css`, `functions.php`, `index.php`, `chassis.json`, `readme.txt`, `screenshot.png` if you add one, and the `app`, `config`, `public` and `vendor` folders. It leaves out the sources (`resources`, `bin`), the dev config and `node_modules`. From `vendor`, it removes Composer's tools and any `.git` folders.

The export stops if the assets aren't built, or if `vendor` still has the dev tools from a plain `composer install`. The folder is named after the text domain, so it follows `composer rename`. `bin/export-theme.cjs` lists what's copied.

## Releasing

Publishing a release on GitHub verifies the tagged release builds. `.github/workflows/release.yml`:

1. installs the dependencies and checks the Node tools for known high or critical vulnerabilities;
2. builds the translation template (`npm run pot`), so the release's text has one that matches it;
3. builds and exports the theme (`npm run build`).

No zip is attached: Workfolio is a starter theme, installed with `composer create-project backdrop-dev/workfolio theme`, not a zip upload. To release, update the changelog, merge, then publish a release whose tag is the new version. `Version:` in `style.css` is not used: Workfolio is a starter theme, so it stays at `0.0.1` and the tags carry the version. A theme made from Workfolio can set its own `Version:` and use the same tags.

## Chassis

Workfolio is built on [Chassis](https://github.com/techkodeninja/chassis), the shared structure and UI building blocks used by both ClassicPress themes and Novaris sites. `app/framework.php` registers its service provider, which loads Chassis's CSS, its ClassicPress add-on, the menu script and the theme's `chassis.json`.

What comes from where:

* **Chassis:** the page skeleton (`.app`, `.app-header`, `.app-nav`, `.app-content`, `.app-main`, `.app-sidebar`, `.app-footer`), the mobile Menu button and dropdowns, posts (`.entry__*`), widgets, comments, pagination, buttons, cards and the grid.
* **`chassis.json`:** the design, in Chassis's `settings` and `styles` shape. `settings` holds the `palette`, `font`s and `layout` widths; `styles` applies them to the site, to `elements` (links, headings, buttons) and to each part of the page: `header`, `primary-menu`, `menu-button`, `content`, `post`, `widget`, `comments`, `footer`. Name colors once in the palette and use them as `@name`, for example `"post": { "color": { "background": "@slate" } }`. Every group starts empty, so Workfolio uses Chassis's defaults; fill in only what you change, then refresh. There's nothing to build. See [`settings` and `styles`](https://github.com/techkodeninja/chassis#settings-and-styles).
* **`resources/scss/`:** Workfolio's own styles, for anything Chassis doesn't cover. `screen.scss` is empty, since Workfolio is a starter theme. Load Chassis's tools in a partial with `@use 'techkodeninja/chassis/scss/02.tools' as ui;` to use its breakpoints (`ui.up( medium )`) and values (`ui.space( m )`, `ui.color( content-muted )`).
* **Customize → Theme: Content → Layout:** left sidebar, right sidebar or no sidebar, which sets Chassis's `app-content--sidebar-left` or `--sidebar-right`.

## Renaming

Make Workfolio your own theme in one step. In `themerename.json`, fill in `to` with your theme's details:

```json
"to": {
	"Name": "My Theme",
	"Slug": "my-theme",
	"Namespace": "MyTheme",
	"Description": "My Theme is…",
	"Uri": "https://example.com/my-theme",
	"Author": "Your Name",
	"AuthorEmail": "you@example.com",
	"AuthorUri": "https://example.com",
	"Year": "2026"
}
```

Then preview and run it:

<pre>
composer rename -- --dry-run
composer rename
</pre>

It rewrites:
* the PHP namespace (`Workfolio\…` becomes `MyTheme\…`),
* the theme name,
* the slug: the text domain, hooks (`my-theme/…`), handles (`my-theme-…`) and package names, with underscores where PHP needs them (`my_theme_settings`),
* the author details and URLs,
* the copyright year.

It then rebuilds Composer's autoloader and sets `from` to your new details, so you can run it again later. `Name`, `Slug` and `Namespace` are required; the other fields are optional.

It doesn't touch `vendor`, `node_modules`, built assets, images or `changelog.md`. Two things it leaves for you:
* The package vendor names: `backdrop-dev/` in `composer.json` and `@luthemes/` in `package.json`.
* `package-lock.json`, which `npm install` updates.

Check the result with `git diff`.

## Translations

All of the theme's text, and the Backdrop framework's, is in one translation template, `public/lang/workfolio.pot`. Rebuild it after changing any text:

<pre>
npm run pot
</pre>

It uses [node-wp-i18n](https://github.com/cedaro/node-wp-i18n), which needs PHP on your path. Run `composer install` first so the framework is there to read. It collects the theme's strings (text domain `workfolio`, plus the theme's name and details) and the framework's (text domain `backdrop`, from `vendor/backdrop-dev`). The rest of `vendor` is left out; `bin/make-pot.cjs` lists what's excluded.

Translators make `workfolio-{locale}.po` from it, for example `workfolio-de_DE.po`, and compile it to `.mo` in `public/lang`. The framework's `backdrop` strings use the theme's translations, so that one file covers both. `style.css` points ClassicPress there with `Domain Path: /public/lang`.

`composer rename` rebuilds the template under your new text domain.

## Starting points

Workfolio is a starting point, so some things are switched on but left for you to finish, and some files are samples. Wire them up or delete them:

| What | Where | State |
|---|---|---|
| Your theme's name, author and URIs | `themerename.json` | Workfolio's own. Fill in `to` and run `composer rename` (see [Renaming](#renaming)). `style.css` stays at version `0.0.1` for your first release. |
| Design | `chassis.json` | Every group is there but empty, so Chassis's defaults show. Add a palette in `settings.palette`, then fill in the parts in `styles`. |
| Your own styles and scripts | `resources/scss/screen.scss`, `resources/js/app.js` | Empty. Each loads once it has something in it. |
| Header image | `app/CustomHeader/`, `config/_settings-headers.php` | Header image support is on, with no sample images (add your own to `public/images/headers/` and list them in the config), but no template prints it. Add it to `public/views/header/default.php`, or remove the component. "Display site title and tagline" isn't wired up either. |
| Meta icons | `public/svg/meta-icons/` | Calendar, comment and user icons, not used yet. For post metadata, if you want icons. |
| Custom logo | `app/functions-setup.php` | Not included on purpose. If your theme needs one, add `add_theme_support( 'custom-logo' )` and print it with `get_custom_logo()` in the header branding. |
| Layout picker images | `public/images/layouts/` | Used by Customize → Layout. |
| Menus | `config/_settings-menus.php` | Primary and Social. |
| Widget areas | `config/_settings-sidebars.php` | Primary and Footer. |
| Theme settings page | `app/Settings/` | Appearance → Workfolio, with recommended plugins from `config/plugins.json`. |
| Translations | `public/lang/` | Holds `workfolio.pot`, with the theme's and Backdrop's text. Build it with `npm run pot` ([Translations](#translations)). |

## Checks

Each push and pull request runs `.github/workflows/build.yml`. Publishing a release runs `release.yml` (see [Releasing](#releasing)). It checks every PHP file for syntax errors on PHP 7.4 and 8.3, then installs the dependencies and runs `npm run build`, so a theme copied from Workfolio always builds. `cpcs.yml` checks the ClassicPress coding standards on pushes to `develop`.

## Copyright and License

Workfolio is licensed under the [GNU GPL](https://www.gnu.org/licenses/gpl-2.0.html), version 2 or later.

2026 &copy; Benjamin Lu.
