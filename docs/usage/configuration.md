# Configuration

A Canvas theme is its `theme.json` — the manifest is the single source of
theme truth. The kernel reads it once when the application resolves the
theme, and exposes it to PHP as a read-only
`Webify\Base\Infrastructure\Service\Theme\Config`: a key-value reader with
dot-notation support.

## `theme.json`

The full Canvas manifest:

```json
{
    "id": "canvas",
    "name": "Canvas",
    "version": "0.1.0-alpha",
    "description": "The default WebifyCMS theme.",
    "layout": "main",
    "serviceProvider": "Webify\\Canvas\\Provider\\Service"
}
```

| Key | Type | Description |
| --- | --- | --- |
| `id` | `string` | **Required.** The theme identifier, e.g. `canvas` — the value the application config names, and the id that names the theme's published assets directory. |
| `name` | `string` | **Required.** Display name. |
| `version` | `string` | Semantic version of the theme — and of the [UI contract](../ui-contract.md) it publishes. |
| `description` | `string` | Short human-readable description. |
| `layout` | `string` | The theme's declared layout, resolved from the fixed `layouts/` folder inside the theme (`main` → `layouts/main.php`). |
| `serviceProvider` | `string` | Optional FQCN of a `Contract\Provider\ServiceInterface` class the theme contributes to the container, constructed with no arguments. An unresolvable class fails loudly at boot. |

There is **no `vite` section** and no other build declaration. A theme's assets
are simply its `assets/` directory, discovered at the conventional path; a theme
that ships none declares none. See [assets](../development/assets.md).

## Configuring the theme

The application names the theme by its manifest `id` (Canvas is the default):

```php
// config/config.php
'themes' => [
    'default' => 'canvas',
],
```

The kernel locates the id under the application's themes directory by reading
each `theme.json` and matching its `id`, so a theme directory's name need not
match the id. A directory path works as a configured value too.

## Reading the manifest

Within PHP, the manifest is available through the theme contract:

```php
$layout = $theme->getConfig()->get('layout', 'main');
```

Values support dot-notation.

## Assets

Canvas ships its front-end under `assets/`, discovered at the conventional path
and published by `php bin/console assets:publish` into
`public/assets/<hash>/`, where `<hash>` derives from the theme id alone. Entry
points are referenced from templates by **name**, never by a hard-coded path:

- `css/style.css` — the base layer: tokens, the classless element base and the
  component vocabulary.
- `css/admin.css` — the admin shell's layout, joining the same `@layer canvas`.
- `js/app.js` — Alpine, loaded as a native ES module.
- `vendor/alpine.esm.js` — the vendored Alpine build, mapped to the bare
  specifier `alpinejs` by `assets/assets.php`.

See [assets](../development/assets.md) for the pipeline and the import map, and
[the UI contract](../ui-contract.md) for what the stylesheets actually declare.
