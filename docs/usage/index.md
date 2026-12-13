# Usage Overview

Canvas is the **default theme** of WebifyCMS. A stock install works with no
configuration. The theme is data and files: `theme.json` declares its identity
and layouts, templates are plain HTML, and assets are plain CSS/JS.

## What Canvas provides

- **Admin panel shell** — `templates/layouts/admin.html` plus
  `templates/partials/admin/*`: the top bar, app drawer, user menu, search and
  footer.
- **Public layout** — `templates/layouts/default.html`, the `home.html` page and
  a complete-document `error.html`.
- **Front-end assets** — the layered stylesheet in `assets/css/`, Alpine
  shipped as a vendored ES module, and an inline icon sprite. All plain files:
  no bundler and no build step.

## Installing

```bash
composer require webifycms/theme-canvas
```

Composer installs it into the application's themes directory via
`installer-paths`; the application configures it by its manifest `id`
(`'default' => 'canvas'`).

There is **no runtime Node or npm step**. Canvas's assets are committed as plain
files and published as they are. The repository uses npm only to format and lint
its own source during development.

## Quick start

1. Install the theme (above).
2. Publish the assets from the application:

    ```bash
    php bin/console assets:publish
    ```

    Publishing is required: the application does not serve assets from source on
    the request path.

See [configuration](configuration.md) for the manifest, and
[overriding](overriding.md) for replacing templates.

## Styling an extension against Canvas

Canvas's stylesheet is the stable UI surface other packages build on. It is
documented in **[the Canvas UI contract](../ui-contract.md)**, with two author
guides:

- [Use Canvas defaults](../guides/use-canvas-defaults.md) — the documented
  classes and tokens, no CSS of your own.
- [Ship your own design](../guides/ship-your-own-design.md) — your own assets,
  loaded after Canvas so they override it without a specificity fight.

## Next steps

- [Configuration](configuration.md)
- [Overriding Canvas](overriding.md)
- [The UI contract](../ui-contract.md)
- [Icons](../development/icons.md)
- [Assets](../development/assets.md)
- [Templates](../development/templates.md)
