# Usage Overview

Canvas is the **default theme** of WebifyCMS. A stock install works with no
configuration: its `templates/admin/**` files keep the admin panel working even
when a different theme is active, and its `theme.json` declares the PHP it
contributes — a service provider registered through the standard extension
mechanisms.

## What Canvas provides

- **Admin panel templates** — `templates/admin/layouts/` (the admin shell and its
  sidebar fragment).
- **Public layout templates** — `templates/layouts/`.
- **Theming infrastructure** — a PHP-native renderer and a service provider wired
  into the WebifyCMS container.
- **Front-end assets** — a classless CSS base plus a component vocabulary, Alpine
  shipped as a vendored ES module, and an icon sprite. All plain files: no
  bundler, no Node toolchain.

## Installing

```bash
composer require webifycms/theme-canvas
```

Composer installs it into the application's themes directory via
`installer-paths`; the application configures it by its manifest `id`
(`'default' => 'canvas'`), and the kernel locates it under the themes
directory by that id.

There is **no Node or npm step**. Canvas's assets — including the vendored Alpine
build — are committed as plain files and published as they are.

## Quick start

1. Install the theme (above).
2. Publish the assets from the application:

   ```bash
   php bin/console assets:publish
   ```

   Publishing is a required step: the application writes nothing on the request
   path, so a deployment that skips it serves no assets.

See [configuration](configuration.md) for the manifest and asset setup, and
[overriding](overriding.md) to learn how other themes/extensions can replace
Canvas templates.

## Styling an extension against Canvas

Canvas's stylesheet is the stable UI surface other packages build on. It is
documented in **[the Canvas UI contract](../ui-contract.md)**, with two author
guides:

- [Use Canvas defaults](../guides/use-canvas-defaults.md) — semantic HTML plus
  documented classes, no CSS of your own.
- [Ship your own design](../guides/ship-your-own-design.md) — your own assets and
  a `data-ext` wrapper that starts from a clean slate.

With `APP_ENV=development`, the application serves the reference page at `/ui`,
rendering every element, component and token in the contract.

## Next steps

- [Configuration](configuration.md)
- [Overriding Canvas](overriding.md)
- [The UI contract](../ui-contract.md)
- [Icons](../development/icons.md)
- [Assets](../development/assets.md)
- [Templates](../development/templates.md)
