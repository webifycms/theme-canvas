# WebifyCMS Theme Canvas (Base & Default theme)

[![License](https://img.shields.io/badge/license-MIT-green)](LICENSE.md)
[![Version](https://img.shields.io/badge/version-0.1.0--alpha-orange)](https://github.com/webifycms/theme-canvas)
[![Type](https://img.shields.io/badge/type-theme-purple)](https://webifycms.com)

The official WebifyCMS base and default theme, a clean foundation for building anything.

> This is not a standalone application, it is a theme of WebifyCMS.

## Usage

Canvas is the **default theme** of WebifyCMS. A stock install works with no
configuration. The theme is data and files only: `theme.json` declares its
identity and layouts, templates are plain HTML, and assets are plain CSS/JS.

- [Usage overview](docs/usage/index.md)
- [Configuration](docs/usage/configuration.md)
- [Overriding Canvas](docs/usage/overriding.md)

### The UI contract

Canvas's stylesheet is the stable UI surface extensions build on.

- [The Canvas UI contract](docs/ui-contract.md) — the design tokens, the reset,
  every shared `canvas-*` component and the versioning policy
- [Use Canvas defaults](docs/guides/use-canvas-defaults.md)
- [Ship your own design](docs/guides/ship-your-own-design.md)

### Development

- [Assets](docs/development/assets.md) — plain files, the publish step, the import map
- [Icons (SVG sprite subset)](docs/development/icons.md)
- [Templates](docs/development/templates.md)

## Installation

```bash
composer require webifycms/theme-canvas
```

Installed into the application's themes directory via composer
`installer-paths` and discovered from its `theme.json` manifest.

## Author

Mohammed Shifreen (Project Lead)

## License

WebifyCMS is licensed under the MIT license, see the [LICENSE.md](LICENSE.md)
file for details.
