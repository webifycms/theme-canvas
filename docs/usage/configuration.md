# Configuration

A Canvas theme is its `theme.json` — the manifest is the single source of
theme truth. The kernel reads it once when the application resolves the theme.

## `theme.json`

```json
{
    "id": "canvas",
    "name": "Canvas",
    "version": "0.1.0-alpha",
    "description": "The default WebifyCMS theme.",
    "layouts": [
        {
            "identifier": "default",
            "label": "Default",
            "file": "layouts/default.html",
            "regions": ["content"],
            "templateTypes": ["page", "home"],
            "default": true
        },
        {
            "identifier": "admin",
            "label": "Administration",
            "file": "layouts/admin.html",
            "regions": ["content"],
            "templateTypes": ["dashboard", "administration"],
            "requiredData": ["year"],
            "default": false
        }
    ]
}
```

| Key           | Type     | Description                                                                                                                                               |
| ------------- | -------- | --------------------------------------------------------------------------------------------------------------------------------------------------------- |
| `id`          | `string` | **Required.** The theme identifier. The application selects the theme by this value.                                                                      |
| `name`        | `string` | **Required.** Display name.                                                                                                                               |
| `version`     | `string` | Theme version (and the version of the [UI contract](../ui-contract.md) it publishes).                                                                     |
| `description` | `string` | Short human-readable description.                                                                                                                         |
| `layouts`     | `list`   | The layouts this theme offers. Each entry names an identifier, the layout file under `templates/`, the regions it exposes, and whether it is the default. |

The theme contributes **no PHP**. There is no `serviceProvider` and no
renderer class in the theme. Templates are plain HTML rendered by the kernel.

There is no build declaration. A theme's assets are its `assets/` directory,
discovered at the conventional path. See [assets](../development/assets.md).

## Configuring the theme

The application names the theme by its manifest `id` (Canvas is the default):

```php
// config/config.php
'themes' => [
    'default' => 'canvas',
],
```

The kernel locates the id under the application's themes directory by reading
each `theme.json` and matching its `id`. A directory path also works.

## Assets

Canvas ships its front-end under `assets/`. Publish it with:

```bash
php bin/console assets:publish
```

The import map is declared in `assets/imports.json`. The kernel injects it into
the finished page; templates do not print it.

- `css/main.css` — the one stylesheet entry; it imports the layered partials.
- `js/main.js` — the admin module entry.
- `js/vendor/alpine.esm.js` — the vendored Alpine build, mapped to the bare
  specifier `alpinejs` by `assets/imports.json`.

See [assets](../development/assets.md) and [the UI contract](../ui-contract.md).
