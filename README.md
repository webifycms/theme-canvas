# WebifyCMS Theme Canvas (Base & Default theme)

[![PHP Version](https://img.shields.io/badge/PHP-8.4%2B-blue)](https://www.php.net)
[![License](https://img.shields.io/badge/license-MIT-green)](LICENSE.md)
[![Version](https://img.shields.io/badge/version-0.1.0--alpha-orange)](https://github.com/webifycms/ext-base)
[![Type](https://img.shields.io/badge/type-theme-purple)]()

The official WebifyCMS base and default theme, a clean foundation for building anything.

> This is not a standalone application, it is a theme of WebifyCMS.

## Usage

Canvas is the **default theme** and the **master theme** of WebifyCMS: a stock
install works with no configuration, its `templates/admin/**` files keep the
admin panel working even when a different theme is active, and its PHP
companion (`Canvas`) registers the theming services through the
regular extension mechanisms.

* [Usage overview](docs/usage/index.md)
* [Configuration](docs/usage/configuration.md)
* [Overriding Canvas](docs/usage/overriding.md)

### 🎨 The UI contract

Canvas's stylesheet is the stable UI surface extensions build on.

* [The Canvas UI contract](docs/ui-contract.md) — the element base, every
  `canvas-*` component, the custom properties and the versioning policy
* [Use Canvas defaults](docs/guides/use-canvas-defaults.md)
* [Ship your own design](docs/guides/ship-your-own-design.md)

### 👩‍💻 Development

* [Assets](docs/development/assets.md) — plain files, the publish step, the
  import map
* [Icons (SVG sprite subset)](docs/development/icons.md)
* [Templates](docs/development/templates.md)

## 📦 Installation

```bash
composer require webifycms/theme-canvas
```

Installed into the application's themes directory via composer
`installer-paths` and discovered from its `theme.json` manifest.

## 🤝 Like to contribute?

Contributions, issues, and feature requests are welcome! Feel free to check the following pages:

* [Wiki Page](https://github.com/webifycms/app/wiki)
* [Project](https://github.com/orgs/webifycms/projects/4)
* [Contribution notes](https://github.com/webifycms/app/blob/main/CONTRIBUTING.md).
* [Issues page](https://github.com/webifycms/app/issues).
* [Code of conduct notes](https://github.com/webifycms/app/blob/main/CODE_OF_CONDUCT.md).

## ⭐️ Show your support

If this project interests you, please consider giving it a ⭐️!

## Author

👤 **Mohammed Shifreen** (Project Lead)

* Website: <https://mshifreen.com/>
* Github: [@Shifrin](https://github.com/Shifrin)
* LinkedIn: [@https://www.linkedin.com/in/mshifreen/](https://linkedin.com/in/https://www.linkedin.com/in/mshifreen/)

## License

WebifyCMS is licensed under MIT license, see the [LICENSE.md](https://github.com/webifycms/app/blob/main/LICENSE.md)
file for details.