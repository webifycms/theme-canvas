# Guide: ship your own design

The other supported path. Your extension brings its own CSS (and, if you like,
its own modules), wraps its views in `data-ext`, and starts from a clean slate —
no element base, no inherited Canvas typography, no fight about specificity.

Read [the UI contract](../ui-contract.md) first: it explains why the exclusion
works the way it does. This guide is the how.

## 1. Put your files under your package's `assets/`

Any owner on the asset ladder — an extension, a theme, the application — is
discovered at a conventional directory: `<package-root>/assets/`. There is
nothing to register in PHP.

```
extensions/ext-admin/
├── assets/
│   ├── assets.php          # optional: an import map (see step 4)
│   ├── css/
│   │   └── admin.css
│   └── js/
│       └── dashboard.js
└── src/
```

Two files are treated specially and are **never published** into the web root:
`assets.php` (executable PHP) and dotfiles. Everything else is copied verbatim.

You do not need a build step. Hand-written CSS and plain ES modules are the
expected case; if you prefer a bundler, build elsewhere and commit or release its
output under `assets/` — the pipeline only copies files, it does not care what is
inside them.

## 2. Publish them

Publishing is an explicit step, run once after install and after every asset
change:

```bash
php bin/console assets:publish
```

It walks the asset ladder — application, active theme, default theme, configured
extensions — and copies each owner's source directory to
`public/assets/<hash>/`, where `<hash>` is derived from your **extension id**
alone. The command is idempotent and skips unchanged files, so running it again
is cheap. A deployment that skips it serves no assets.

## 3. Reference the files from a view

Inside a template, `$view->asset()` returns a URL and
`$view->assetEntrypoint()` returns a complete tag for an entry point:

```php
<?= $view->assetEntrypoint('webifycms-admin:css/admin.css'); ?>
<?= $view->assetEntrypoint('webifycms-admin:js/dashboard.js'); ?>
```

Pin your own files with `owner:path` — `webifycms-admin:` is the extension id —
so another owner shipping the same path can never quietly take your stylesheet.
An unpinned `css/admin.css` walks the ladder instead, which is the right choice
for a *theme* that wants to be overridable and the wrong one for an extension's
own chrome.

`assetEntrypoint()` picks the tag from the extension: `<link rel="stylesheet">`
for `.css`, `<script type="module">` for `.js`. It appends a content hash as a
query string, so a browser cache cannot survive a change.

## 4. Wrap your views in `data-ext`

This is the step that buys you the clean slate:

```php
<div data-ext="webifycms-admin">
    <section class="admin-panel">
        <h2>Settings</h2>
        <p>Your markup, your classes.</p>
    </section>
</div>
```

Use your extension id. Inside that wrapper:

- the classless element base does not apply;
- the typography Canvas puts on `body` is reset, so nothing inherits in;
- your classes are yours — `.admin-panel` cannot collide with anything Canvas
  styles.

Style it under the same selector:

```css
[data-ext="webifycms-admin"] .admin-panel {
    padding: 2rem;
    border-radius: 1rem;
    background: #4c1d95;
    color: #ede9fe;
}
```

Nesting under `[data-ext="…"]` is the contract's own advice, not a requirement of
the cascade — but it is what keeps two extensions' designs from reaching each
other's markup.

## 5. Bring your own modules, and an import map if you need one

A plain `<script type="module">` runs as-is. If you want to use a **bare
specifier** — `import Alpine from 'alpinejs'`, or a library you vendored — declare
it in `assets/assets.php` beside your assets:

```php
<?php
declare(strict_types=1);

return [
    'imports' => [
        'alpinejs'   => 'vendor/alpine.esm.js',
        'my-library' => 'vendor/my-library.esm.js',
    ],
];
```

Targets are relative to **your published directory**, and the kernel merges your
map with every other owner's in ladder order — first declaration wins. If the
application or the theme has already mapped `alpinejs`, theirs is used; you get
the same Alpine the rest of the page has, which is almost always what you want.

The import map is emitted by the layout (`$view->importMap()`), so you do not
write it yourself. It must be parsed before any module that needs it, which the
layout guarantees by emitting it in `<head>`.

## 6. Override nothing you do not mean to

Unlayered CSS wins over Canvas's `@layer canvas`, so your stylesheet overrides the
theme by default. That is intended — but it also means a selector like `h2 { … }`
in your global stylesheet would restyle the theme's own headings. Scope your CSS
to your `data-ext` wrapper and you never touch anything you do not own.

## Worked example

`webifycms-admin` follows this path for its page asset: it ships
`assets/js/dashboard.js`, loads it with a pinned name
(`webifycms-admin:js/dashboard.js`), and the file is discovered and published
with no PHP at all. See `extensions/ext-admin/`.

## Where to go next

- [The Canvas UI contract](../ui-contract.md) — the exclusion rules in full.
- [Assets](development/assets.md) — the pipeline, the ladder and the import map.
- [Use Canvas defaults](use-canvas-defaults.md) — the other path.
