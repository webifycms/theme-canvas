# Assets

Canvas ships its front-end as **plain files**: hand-written CSS, plain ES
modules and one vendored library. There is no bundler and no build step, and
nothing is generated before publishing.

Everything lives under `assets/`:

```
assets/
├── imports.json               # the import map (read from source, never published)
├── css/
│   ├── main.css               # the one stylesheet entry; declares the layers
│   ├── base/                  # tokens, themes, reset, typography, accents
│   ├── layout/                # shell, topbar, dashboard, public
│   ├── components/            # the canvas-* vocabulary
│   └── utilities.css
├── js/
│   ├── main.js                # the module entry
│   ├── components/            # Alpine stores and behaviours
│   ├── core/                  # helpers (apps list, chart, focus, keyboard, scroll)
│   └── vendor/alpine.esm.js
└── img/
```

`imports.json` is read from the source folder and is never copied into
`public/assets/`.

## The stylesheet

The HTML links `assets/css/main.css` and nothing else. That file owns the layer
order and imports each partial into its layer:

```css
@layer tokens, base, layout, components, utilities;

@import url('base/tokens.css') layer(tokens);
@import url('base/reset.css') layer(base);
...
@import url('utilities.css') layer(utilities);
```

The order is fixed once, so a rule in `utilities` always beats a rule in
`components`, no matter which file it lives in. Adding a component means adding
a file and one `@import` line under the right layer — see
[the UI contract](../ui-contract.md#how-the-stylesheet-is-built).

`@import` is a real browser import, not a build step. Every imported file is
fetched separately, in development and production alike.

## How a file reaches the browser

1. **Publish.** From the app run `php bin/console assets:publish`. Each owner's
   `assets/` directory is copied to `public/assets/<owner-directory>/...`.
2. **Reference.** In HTML templates, write normal static references such as
   `assets/css/main.css` or `assets/js/main.js`. The kernel rewrites each
   `assets/...` reference to the published URL for the package that owns the
   template.
3. **Revalidate.** Each rewritten URL carries `?v=<content hash>`, so a changed
   file is fetched again. The published directory itself is named from the
   **owner id alone** (`crc32` of the id), so an upgrade updates the same
   directory instead of leaving an orphan behind.

Publishing is an explicit step, not request-time work. If assets were never
published, the browser will not find them.

## The import map

Bare module names need a map in the browser. Canvas declares its map in
`assets/imports.json`:

```json
{
    "imports": {
        "alpinejs": "js/vendor/alpine.esm.js"
    }
}
```

The kernel reads every owner's `imports.json` from source, resolves targets
through the normal asset pipeline, merges them (application first, then active
theme, default theme, extensions), and injects one `<script type="importmap">`
into the finished document. Templates do not print the map.

This is what lets `assets/js/main.js` do:

```js
import Alpine from 'alpinejs';
```

## Vendoring a dependency

1. Put the library's ESM file in `assets/` (for example `js/vendor/`).
2. Add a bare specifier in `assets/imports.json`.
3. Import it by that specifier from a module.

Only the mapped entry points need to be declared. Nested imports resolve
relative to the module file.

## Entry points Canvas loads

| Entry           | File                      | Used by                             |
| --------------- | ------------------------- | ----------------------------------- |
| Stylesheet      | `css/main.css`            | default layout, admin layout, error |
| Admin script    | `js/main.js`              | admin layout (`type="module"`)      |
| Vendored Alpine | `js/vendor/alpine.esm.js` | imported by `js/main.js`            |

The public layout and the error page load no JavaScript. The admin layout is the
only page that needs Alpine; `js/main.js` registers the `theme` and `appDrawer`
stores plus the `drawerPanel`, `userMenu`, `searchBox` and `dashboardPage`
components, then starts Alpine.

## Dev-only tooling

`package.json` and the config files next to it exist to format and lint the
source. They are **not shipped** and are not needed to use the theme:

```bash
npm install
npm run format   # Prettier
npm run lint     # Stylelint + ESLint + html-validate
npm run check    # both, as CI runs them
```

`assets/js/vendor/` is excluded from formatting and linting. `node_modules/` is
ignored by git; `package-lock.json` is committed for reproducible CI installs.
