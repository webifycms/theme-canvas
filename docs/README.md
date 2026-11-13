# Canvas Theme Documentation

Documentation for **theme-canvas**, the official default and base theme of
WebifyCMS. It covers both the **usage** of the theme inside an application and
the **development workflow** for building and extending the theme itself.

> This is not a standalone application — it is a theme of WebifyCMS.

## Getting started

- **[The Canvas UI contract](ui-contract.md)** — the public UI surface: the
  element base, every `canvas-*` component, the custom properties, and the rules
  for own-design views. Start here if you are styling anything.
- **[Use Canvas defaults](guides/use-canvas-defaults.md)** — the short path to a
  styled view with no CSS of your own.
- **[Ship your own design](guides/ship-your-own-design.md)** — your own assets,
  scoped so they cannot collide.

## Usage

- **[Usage](usage/index.md)** — how the theme is consumed by a WebifyCMS
  application.
- **[Configuration](usage/configuration.md)** — the `theme.json` descriptor and
  how the theme reads it.
- **[Overriding](usage/overriding.md)** — replacing Canvas templates from another
  theme or extension.

## Development

- **[Assets](development/assets.md)** — the plain-file asset directory, the
  publish step, the asset ladder and the import map.
- **[Icons](development/icons.md)** — the SVG sprite subset and how to add an
  icon.
- **[Templates](development/templates.md)** — the PHP template system, layouts
  and the `$view` object.

## Commands

| Command | Purpose |
| --- | --- |
| `composer test` | Run the PHPUnit test suite. |
| `composer analyse` | Run PHPStan (level 10). |
| `composer code-check` | Run PHPStan + PHP-CS-Fixer (dry-run). |
| `php bin/console assets:publish` | Publish assets (run from `app/`). |

There is no `npm` command: Canvas ships plain CSS, plain ES modules and a
vendored Alpine build. The bundler pipeline was removed — see
[assets](development/assets.md).
