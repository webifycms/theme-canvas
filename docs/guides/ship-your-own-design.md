# Guide: ship your own design

The other supported path. Your extension brings its own CSS (and, if you like,
its own modules) and loads it after Canvas. Because every Canvas rule lives in a
cascade layer, your unlayered stylesheet wins without a specificity fight.

Read [the UI contract](../ui-contract.md) first: it explains the layer order.
This guide is the how.

## 1. Put your files under your package's `assets/`

Any owner on the asset ladder — an extension, a theme, the application — is
discovered at a conventional directory: `<package-root>/assets/`. There is
nothing to register in PHP.

```
extensions/ext-admin/
├── assets/
│   ├── imports.json        # optional: an import map (see step 4)
│   ├── css/
│   │   └── admin.css
│   └── js/
│       └── dashboard.js
└── src/
```

Files with an executable extension (`.php`, `.sh`, …) and dotfiles are **never
published** into the web root. Everything else is copied verbatim.

You do not need a build step. Hand-written CSS and plain ES modules are the
expected case; if you prefer a bundler, build elsewhere and commit or release its
output under `assets/` — the pipeline only copies files.

## 2. Publish them

Publishing is an explicit step, run once after install and after every asset
change:

```bash
php bin/console assets:publish
```

It walks the asset ladder — application, active theme, default theme, configured
extensions — and copies each owner's source directory to
`public/assets/<owner-directory>/`. The directory is named from your **owner id
alone**, so repeated publishes reconcile the same directory. The command skips
unchanged files. A deployment that skips it serves no assets.

## 3. Reference the files from a view

In a plain HTML template, reference the file with a normal `assets/...` path.
The kernel rewrites it to the published URL for the package that owns the
template:

```html
<link rel="stylesheet" href="assets/css/admin.css" />
<script type="module" src="assets/js/dashboard.js"></script>
```

Pin your own files with `owner:path` — `webifycms-admin:` is the extension id —
so another owner shipping the same path can never quietly take your stylesheet.
An unpinned `css/admin.css` walks the ladder instead, which is the right choice
for a _theme_ that wants to be overridable and the wrong one for an extension's
own chrome.

Every rewritten asset URL carries `?v=<content hash>`, so a browser cache cannot
survive a change.

## 4. Load your CSS after Canvas

This is what buys you the clean slate:

```html
<link rel="stylesheet" href="assets/css/main.css" />
<link rel="stylesheet" href="assets/css/admin.css" />
```

Canvas declares `@layer tokens, base, layout, components, utilities` in
`main.css`. Your stylesheet has no `@layer`, and unlayered author CSS has higher
priority than any layer, so it overrides Canvas regardless of order. Keeping it
after Canvas in the document is still the clearest way to read the page.

Then scope your CSS to a wrapper that belongs to you:

```html
<div data-ext="webifycms-admin">
    <section class="admin-panel">
        <h2>Settings</h2>
        <p>Your markup, your classes.</p>
    </section>
</div>
```

```css
[data-ext='webifycms-admin'] .admin-panel {
    padding: 2rem;
    border-radius: 1rem;
    background: #4c1d95;
    color: #ede9fe;
}
```

Nothing in Canvas keys off `data-ext`; it is your own scoping convention. Without
it, a global `h2 { … }` rule in your stylesheet would also restyle Canvas's
headings. Scoping keeps two designs from reaching each other's markup.

Use your extension id. It matches the owner id that names your published asset
directory, so the wrapper value and a pinned asset name are the same string.

## 5. Bring your own modules, and an import map if you need one

A plain `<script type="module">` runs as-is. If you want to use a **bare
specifier** — `import Alpine from 'alpinejs'`, or a library you vendored — declare
it in `assets/imports.json` beside your assets:

```json
{
    "imports": {
        "alpinejs": "js/vendor/alpine.esm.js",
        "my-library": "js/vendor/my-library.esm.js"
    }
}
```

Targets are relative to your assets directory, and the kernel merges your map
with every other owner's in ladder order — first declaration wins. If the
application or the theme has already mapped `alpinejs`, theirs is used; you get
the same Alpine the rest of the page has, which is almost always what you want.

`imports.json` is read from source and is never published. The kernel injects the
finished `<script type="importmap">` into `<head>`; templates do not write it.

## 6. Override nothing you do not mean to

Unlayered CSS wins over every Canvas layer, so your stylesheet overrides the
theme by default. Scope your CSS to your `data-ext` wrapper and you never touch
anything you do not own. Do not redeclare Canvas's layer names with a different
order: layer order is global, and a stray `@layer base, components` would reorder
Canvas's own cascade.

## Worked example

`webifycms-admin` follows this path for its page asset: it ships
`assets/js/dashboard.js`, loads it with a pinned name
(`webifycms-admin:js/dashboard.js`), and the file is discovered and published
with no PHP in the theme. See `extensions/ext-admin/`.

## Where to go next

- [The Canvas UI contract](../ui-contract.md) — the layer order and the
  vocabulary in full.
- [Assets](../development/assets.md) — the pipeline, the ladder and the import
  map.
- [Use Canvas defaults](use-canvas-defaults.md) — the other path.
