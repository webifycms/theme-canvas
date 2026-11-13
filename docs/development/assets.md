# Assets

Canvas ships its front-end as **plain files**: hand-written CSS, plain ES modules
and one vendored library. There is no bundler, no `package.json` and no build
step, and the framework requires no Node toolchain at any point.

Everything lives under `assets/` in the theme package:

```
assets/
├── assets.php                 # the import map (never published)
├── css/
│   ├── style.css              # the base layer: tokens, element base, components
│   └── admin.css              # the admin shell, joining the same layer
├── js/
│   └── app.js                 # Alpine + the admin shell's behaviour
├── static/
│   └── icons/sprite.svg       # the icon sprite, committed as-is
└── vendor/
    └── alpine.esm.js          # vendored Alpine ESM build
```

`assets.php` is executable PHP and is never mirrored into the web root. Every
other file is published as-is.

## How a file reaches the browser

1. **Publish.** `php bin/console assets:publish` copies each owner's source
   directory to `public/assets/<hash>/`. `<hash>` is derived from the owner id —
   for Canvas, `canvas` — so the directory is stable across asset edits and
   version bumps.
2. **Reference.** A template calls `$view->asset()` (a URL) or
   `$view->assetEntrypoint()` (a complete `<link>` or `<script>` tag).
3. **Revalidate.** Entry-point URLs carry a content hash as `?v=…`, so a changed
   file gets a new URL.

Publishing is **not** on the request path: the application does zero filesystem
work at bootstrap by design. A deployment that skips `assets:publish` serves only
what an earlier publish left behind.

## The asset ladder

`asset()` and `assetEntrypoint()` take an asset name, never a provider. Unpinned,
a name walks the ladder and commits to the first owner that actually publishes
the file:

> application → active theme → default theme → configured extensions

So the application overrides the theme, and the theme overrides every extension.
Pinned, `owner:path` names one owner and resolves there only:

```php
<?= $view->assetEntrypoint('css/style.css'); ?>            // any owner on the ladder
<?= $view->assetEntrypoint('canvas:css/style.css'); ?>     // Canvas only
<?= $view->assetEntrypoint('webifycms-admin:js/dashboard.js'); ?>
```

An unknown owner id raises `AssetProviderNotFoundException`; a missing file in a
known owner raises `AssetNotFoundException`. Neither falls back to another owner
shipping the same path.

Canvas's own layouts use **unpinned** names, so the application can replace the
theme's chrome by shipping the same logical path.

## The import map

Bare specifiers do not exist in a browser; something has to map them to URLs.
Canvas declares its own in `assets/assets.php`:

```php
return [
    'imports' => [
        'alpinejs' => 'vendor/alpine.esm.js',
    ],
];
```

The kernel reads each owner's file from its **source** directory, resolves every
target through the same pipeline as `asset()`, and merges the maps in ladder
order — first declaration wins, so the application can remap what the theme
declared.

The layout emits the merged map:

```php
<?= $view->importMap(); ?>
```

which renders a single `<script type="importmap">` (or nothing, when no owner
declares one). It must be parsed before any module that needs it, so the layout
puts it in `<head>`, ahead of the module script at the end of `<body>`.

That is what lets `app.js` — a file no bundler has ever seen — begin with:

```js
import Alpine from 'alpinejs';
```

## Vendoring a dependency

Vendoring is deliberate file placement, not a toolchain:

1. Download the library's ESM build into `assets/vendor/`.
2. Add a bare specifier for it in `assets/assets.php`.
3. `import` it by that specifier.

The Alpine build in `assets/vendor/alpine.esm.js` is exactly this: upstream's
`module.esm.js`, committed as-is. Its licence and origin are worth recording
alongside it when you add another.

**Limitation.** Modules imported *by* a vendored module are not individually
versioned; only the entry point URI carries the content hash. Browsers resolve
nested imports against the module's own URL, which is stable, so a changed nested
file can be served from cache until it is revalidated. This is accepted — it is
the same trade a bundler makes silently — and is revisited only on evidence.

## Entry points Canvas loads

| Entry | File | Emitted as |
| --- | --- | --- |
| Public stylesheet | `css/style.css` | `<link rel="stylesheet">` |
| Admin shell stylesheet | `css/admin.css` | `<link rel="stylesheet">` |
| Behaviour | `js/app.js` | `<script type="module">` |

`NativeModulePipeline` renders `.css` and `.js`; any other extension is a
`RuntimeException`, because an entry point is a stylesheet or a module by
definition.

## Styling

See [the Canvas UI contract](../ui-contract.md) for the layer structure, the
component vocabulary, the custom properties and the `data-ext` exclusion. In
short: Canvas's CSS sits in `@layer canvas`, unlayered extension CSS beats it
automatically, and own-design views are wrapped in `data-ext="<id>"` to start
from a clean slate.

## Verifying a change

```bash
composer test                 # PHPUnit
composer analyse              # PHPStan
composer code-check           # PHPStan + PHP-CS-Fixer (dry-run)
php bin/console assets:publish   # run from app/ after changing assets
```

With `APP_ENV=development`, the application serves the theme's reference page at
`/ui`, which renders every element, component and token in the contract.
