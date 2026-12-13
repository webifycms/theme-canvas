# Canvas Theme Documentation

Documentation for **theme-canvas**, the official default and base theme of
WebifyCMS. It covers both the **usage** of the theme inside an application and
the **development workflow** for changing the theme itself.

> This is not a standalone application — it is a theme of WebifyCMS.

## Getting started

- **[The Canvas UI contract](ui-contract.md)** — the public UI surface: the
  tokens, the layer order, every shared `canvas-*` component and the versioning
  policy. Start here if you are styling anything.
- **[Use Canvas defaults](guides/use-canvas-defaults.md)** — the short path to a
  styled view with no CSS of your own.
- **[Ship your own design](guides/ship-your-own-design.md)** — your own assets,
  loaded after Canvas so they win the cascade.

## Usage

- **[Usage](usage/index.md)** — how the theme is consumed by a WebifyCMS
  application.
- **[Configuration](usage/configuration.md)** — the `theme.json` descriptor and
  how the theme is selected.
- **[Overriding](usage/overriding.md)** — replacing Canvas templates from another
  theme or extension.

## Development

- **[Assets](development/assets.md)** — the plain-file asset directory, the
  publish step, the layer files and the import map.
- **[Icons](development/icons.md)** — the inline SVG sprite and how to add an
  icon.
- **[Templates](development/templates.md)** — plain HTML templates, layouts,
  regions and partials.

## Commands

| Command                          | Purpose                                        |
| -------------------------------- | ---------------------------------------------- |
| `php bin/console assets:publish` | Publish assets (run from `app/`).              |
| `npm install`                    | Install the dev-only formatting/linting tools. |
| `npm run format`                 | Format HTML, CSS, JS, JSON and Markdown.       |
| `npm run lint`                   | Lint CSS, JavaScript and HTML.                 |
| `npm run check`                  | Check formatting and run every linter (CI).    |

`npm` is **development-only**. The theme ships plain CSS, plain ES modules and a
vendored Alpine build; there is no bundler and nothing to build before assets
can be published. A consumer of the theme never runs npm.
