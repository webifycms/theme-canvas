# AGENTS.md

Instructions for AI coding agents working in this repository.

## Project Overview

This is **theme-canvas**, the default and base theme for WebifyCMS. It provides:

- The public layout (`templates/layouts/default.html`) and the admin shell
  (`templates/layouts/admin.html`)
- Plain HTML pages and partials (`templates/`)
- The **Canvas UI contract** — design tokens, a short reset, shared typography
  helpers and a `canvas-*` component vocabulary in hand-written CSS
- Native ES modules with an import map and a vendored Alpine ESM build

**Tech stack:** hand-written CSS in ordered cascade layers, plain HTML, native
ES modules. **No PHP, no bundler, no framework, no runtime build step.** The
repository does carry a dev-only npm toolchain for formatting and linting; the
theme itself ships no `node_modules` and needs no Node to install or run.https://uts.kiloapps.io/authorize?response_type=code&client_id=kilo-web&redirect_uri=https%3A%2F%2Fapp.kilo.ai%2Fapi%2Fauth%2Futs%2Fcallback&scope=uts%3Abrowser-session.read&resource=https%3A%2F%2Futs.kiloapps.io&state=PxpcIsh70lzRJbkFNrm_WadsEplpkmL0X2japLtYC18&code_challenge=k2wFFKMAmixz63aJX-M26eWluFlxZIMZ7u5sWvxoC4Y&code_challenge_method=S256

## Manifest & configuration

The theme is its `theme.json` — there is no theme class. The kernel's generic
`Theme` (ext-base) reads the manifest, and the application configures the theme
by its manifest `id`:

```php
// app config/config.php
'themes' => ['default' => 'canvas'],
```

The manifest declares the theme identity and the layouts it offers (`identifier`,
`label`, `file`, `regions`, `default`, optional `templateTypes`/`requiredData`).
There is **no `serviceProvider` and no renderer class** in the theme — templates
are plain HTML rendered by the kernel.

`assets/` is the theme's source: the kernel discovers `<package-root>/assets/`
conventionally and publishes it verbatim. The import map is declared in
`assets/imports.json` (source only, never published). See
[configuration](docs/usage/configuration.md).

## The Canvas UI contract

`assets/css/main.css` is the only stylesheet. It declares the layer order once,
up front, and then imports every partial into its layer:

```css
@layer tokens, base, layout, components, utilities;

@import url('base/tokens.css') layer(tokens);
...
@import url('utilities.css') layer(utilities);
```

The layer order is the contract: a `utilities` rule beats a `components` rule,
and unlayered author CSS beats every layer. Inside the layers:

1. `tokens` — `--canvas-*` custom properties (colour primitives, type, spacing,
   radius, motion, stacking, layout) in `base/tokens.css`.
2. `base` — light/dark values in `base/themes.css`, the reset in `base/reset.css`,
   shared text classes in `base/typography.css`, and named accents in
   `base/accents.css`.
3. `layout` — the page frames (`shell.css`, `topbar.css`, `dashboard.css`,
   `public.css`).
4. `components` — the `canvas-*` vocabulary (`buttons`, `cards`, `badge`,
   `avatar`, `glass`, `icon`, `table`, `actions`, `timeline`, `stats`, `chart`,
   `segmented`, `search`, `switch`, `dropdown`, `drawer`, `app-tile`, `error`).
5. `utilities` — `.canvas-visually-hidden` and the sprite helper.

There is no classless element base and no `data-ext` exclusion: the reset is
deliberately short, and restyling is done by overriding tokens or by loading
unlayered CSS after Canvas. The vocabulary, the tokens and the versioning policy
are the theme's public API and are documented in
[`docs/ui-contract.md`](docs/ui-contract.md). **Changing a documented class,
custom property or layer order is a major version bump.** Undocumented
`canvas-*` names and the admin shell's classes are internal.

Colour mode is the `data-theme` attribute on `<html>` (`light` or `dark`). The
admin layout writes it from `localStorage` before first paint and
`assets/js/components/theme.js` keeps it in sync. `base/themes.css` also carries
a `prefers-color-scheme` fallback for when no attribute is present.

## Templates

Templates are plain HTML rendered by the kernel (`HtmlRenderer`, ext-base).
Values come from the controller as data and are bound with `data-webify-*`
attributes (`text`, `html`, `attr-*`, `each`, `if`, `unless`, `include`,
`region`, `fill`, `preview`). See `app/docs/theme-authoring.md` and
`app/docs/theme-attributes.md` for the full rules.

- Layouts live under `templates/layouts/` and are declared in `theme.json`.
- Page fragments fill layout regions; a complete-document page can render with no
  layout (`LayoutSelection::None`).
- Partials live under `templates/partials/` and are included by name with
  `<template data-webify-include="name">`.
- Static `assets/...` references are rewritten to the published URL for the
  owning package. The kernel injects the import map into the finished document.
- Icons are an inline SVG sprite in `templates/partials/icons.html`, included by
  both layouts. There is no external sprite file.

## Assets

- `assets/css/` — `main.css` plus the layered partials.
- `assets/js/` — native ES modules: `main.js` entry, `components/` (Alpine
  stores/behaviours), `core/` (helpers), `vendor/alpine.esm.js`.
- `assets/img/` — images.
- `assets/imports.json` — bare-specifier map (read from source, never published).

The public layout loads no JavaScript. The admin layout loads
`assets/js/main.js` as a module; it imports Alpine by the bare specifier
`alpinejs`, which `assets/imports.json` maps to the vendored build. Only the
admin layout needs Alpine.

Publish from the app: `php bin/console assets:publish`.

## Development tooling

The npm packages are **dev-only** and are not part of the published theme.
There is no bundler and no build step: they format and lint source files in
place.

| Command                | Purpose                                         |
| ---------------------- | ----------------------------------------------- |
| `npm install`          | Install the dev toolchain (once).               |
| `npm run format`       | Prettier over HTML, CSS, JS, JSON and Markdown. |
| `npm run format:check` | Fail if formatting drifted (CI uses this).      |
| `npm run lint`         | Stylelint + ESLint + html-validate.             |
| `npm run check`        | `format:check` followed by `lint`.              |

Config files: `.editorconfig`, `.prettierrc.json`, `.stylelintrc.json`,
`eslint.config.js`, `.htmlvalidate.json`. `assets/js/vendor/` is excluded from
Prettier and ESLint. Keep `package-lock.json` committed; CI installs with
`npm ci`.

### CI guarantees

`.github/workflows/pull-request-checks.yml` runs the shared PR checks, the dev
toolchain (`npm ci && npm run check`), and an "assets are source" job. That job
fails if a bundler configuration (`vite.config.*`, `webpack.config.*`, `dist/`)
reappears or if a shipped asset is missing. `package.json` is allowed because
it exists only for the dev toolchain; do not add a build script that writes into
`assets/`.
