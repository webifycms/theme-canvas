# AGENTS.md

Instructions for AI coding agents working in this repository.

## Project Overview

This is **theme-canvas**, the default and base theme for WebifyCMS. It provides:
- Public layout templates (`templates/layouts/`)
- Admin layout templates (`templates/admin/layouts/`) — the theme owns the admin shell
- PHP-based theming infrastructure (renderer, service provider)
- The **Canvas UI contract** — a classless element base, a `canvas-*` component
  vocabulary and `--canvas-*` custom properties, as plain hand-written CSS

**Tech stack:** PHP 8.4+, hand-written CSS in `@layer canvas`, native ES modules
with an import map, a vendored Alpine ESM build, Composer, native PHP templates.
**No bundler, no Node, no npm.**

## Manifest & configuration

The theme is its `theme.json` — there is no theme class. The kernel's generic
`Theme` (ext-base) reads the manifest, and the application configures the theme
by its manifest `id`:

```php
// app config/config.php
'themes' => ['default' => 'canvas'],
```

Two manifest keys carry behaviour:

- `serviceProvider` — FQCN of the class (`Webify\Canvas\Provider\Service`) that
  registers this theme's container definitions; built by the kernel with no
  constructor arguments.
- `layout` — the theme's public chrome name from the fixed `layouts/` folder
  (`main` → `templates/layouts/main.php`).

There is **no `vite` key and no build declaration**. `assets/` is the theme's
source: the kernel discovers `<package-root>/assets/` conventionally for every
owner (theme and extension alike) and publishes it verbatim. The old `vite`
section — and the "declared assets but never built" failure mode it carried — is
gone. See [configuration](docs/usage/configuration.md) for the full key table.

## The Canvas UI contract

`assets/css/style.css` declares `@layer canvas;` before its first rule and then holds
three things, all inside that one layer:

1. `--canvas-*` custom properties on `:root` (colours, radius, spacing,
   typography, layout).
2. A **classless element base**, every rule guarded with
   `:where(:not([data-ext], [data-ext] *))`, so it does not reach into an
   own-design subtree. `body` carries the inherited typography; `:where([data-ext])`
   resets those five inherited properties so nothing leaks in through
   inheritance. That is why the typography is *not* on inner elements — an
   element-level reset would break `<h1><span>`.
3. The **`canvas-*` component vocabulary**, deliberately *not* guarded: a
   component is opt-in and survives inside `[data-ext]`.

There is exactly **one** layer. An `extensions` layer was considered and
rejected: unlayered author CSS already has the highest priority, so declaring a
named layer only invites a third, overriding path. `assets/css/admin.css` joins
the same `@layer canvas` (it does not `@import` — the admin layout links both
sheets, so each keeps its own `?v=` content hash).

The vocabulary, the exclusion rules and the versioning policy are the theme's
public API and are documented in [`docs/ui-contract.md`](docs/ui-contract.md).
**Changing a documented class, custom property or element-base rule is a major
version bump.** Undocumented `canvas-*` names are internal.

`templates/ui.php` renders every element, component and token; the application
serves it at `/ui` outside production.


## Commands

### Code Quality
```bash
composer code-check          # Run PHPStan + PHP-CS-Fixer (dry-run)
composer analyse             # PHPStan only (level 10)
composer sniff               # PHP-CS-Fixer only (dry-run)
composer code-format         # Auto-fix code style with PHP-CS-Fixer
```

### Testing
```bash
composer test                # Run PHPUnit tests
```

`tools/phpunit.dist.xml` defines the `unit` suite (`test/Unit`) with the same strict flags the other
packages set (`requireCoverageMetadata`, `failOnRisky`, `failOnWarning`), so
`vendor/bin/phpunit -c tools/phpunit.dist.xml` and `composer test` both run the suite identically.

### Static Analysis
```bash
vendor/bin/phpstan analyse -c tools/phpstan.dist.neon   # PHPStan at level 10 (maximum strictness)
```

## Template Rendering

Templates are rendered by this theme's `PhpTemplateRenderer` (a
`Contract\Template\RendererInterface` implementation) — the **engine** only.
*Which* file wins is the kernel's standard: `Contract\Template\ResolverInterface`
(bound in ext-base) walks one ordered set of sources, highest priority first:

1. the application (`config templates.path`) — the developer's override location,
2. the active theme,
3. the default theme (the active theme's fallback),
4. the configured extensions, in configuration order.

The first source whose file exists wins. A leading `/` is noise and is stripped,
so `'/home'` and `'home'` are the same request. The renderer adds exactly one
thing to that walk: its file suffix — Canvas passes `.php`, another engine
(`.twig`, `.blade.php`) would pass its own. The resolver is kernel-bound, and
rebinding it is a composition-root (app) decision, never a theme's. What
`PhpTemplateRenderer` owns is the engine: `include` over output buffers,
`extract(..., EXTR_SKIP)`, and the include stack a fragment resolves beside.

Assets do **not** follow the template. They resolve against the **asset ladder**
— application → active theme → default theme → extensions, the same order
templates resolve in — and the first owner that publishes the file wins.
`owner:path` (`canvas:css/style.css`) pins one owner instead. No template pushes
an asset owner, and `asset()` / `assetEntrypoint()` take no provider argument.

**Canvas binds no asset pipeline.** It ships plain files and lets the kernel's
default (`NativeModulePipeline`) resolve them; the theme's service provider
contributes only the template renderer, wired against the kernel's
`Contract\Template\ResolverInterface`. The pipeline renders one plain tag with a
`?v=` content hash — `<link rel="stylesheet">` for `.css`, `<script type="module">`
for `.js`, anything else a `RuntimeException`. That serves every owner, so a
theme that bundles its output elsewhere still resolves through the same class.

The public and admin layouts emit `$view->importMap()` in `<head>`, ahead of the
module script, so a bare specifier such as `alpinejs` (declared in
`assets/assets.php`) is mapped before anything imports it.

`render($template, $data, $layout)` wraps the view in a layout:

- `Contract\Template\Layout::Theme` (the default) uses the active theme's declared layout — the
  `layout` key in `theme.json` — resolved **inside
  the theme only**, so no same-path file anywhere can shadow the theme's own
  chrome. A theme that declares no layout renders the view bare.
- `Contract\Template\Layout::None` renders the view bare; the caller owns the whole document.
- A `string` names a layout in the fixed `layouts/` folder. Top-level names are
  bare (`'error'` → `layouts/error.php`); namespaced chrome is explicit
  (`'admin/layouts/main'` → `admin/layouts/main.php`). A named layout resolves
  **owner-first** — the source that supplied the view, then the active theme,
  then the default theme — and throws `TemplateNotFoundException` when none ship
  it.

Canvas ships `templates/layouts/main.php` (the public shell, emitting the theme's
own `css/style.css` and `js/app.js`) and `templates/admin/layouts/main.php` plus
`_sidebar.php` (the admin shell). The admin shell emits `css/style.css` followed
by `css/admin.css` (so the layer is declared once and both files keep their own
content hash) and **inlines the icon sprite**, so the shell, the sidebar and
every admin view reference icons by fragment (`<use href="#id"/>`) with no URL
and no cross-source call.

Templates never call `render()`. They compose other markup with `partial()`,
which resolves relative to the directory of the file asking for it (no sources, no
leading `/`, no `..`), and contribute behaviour with `pushScript()` /
`pushStyle()`, which the layout emits. That is what lets a fragment injected via
`innerHTML` keep working: a `<script>` written into markup that way never runs.
Fragments are not overridable — the `_` prefix is a naming convention, not an
isolation boundary.

## Code Style Rules

### Comments
Every comment in this package follows the project rules in
[`docs/comment-rules.md`](../../../docs/comment-rules.md): a comment says what the
code does and why it exists, in plain words a non-programmer can follow. A
comment that only restates the code is deleted. This applies to templates and
front-end files too — the reader is a person editing the page.

### PHP
- **Strict types**: Every PHP file must start with `declare(strict_types=1);`
- **File header**: Every PHP file must have a PHPDoc header block with `@see`, `@copyright`, `@license`, `@author`
- **Indentation**: Use tabs, not spaces
- **Line endings**: Unix (LF)
- **Classes**: Always `final`; use `readonly` where appropriate for immutability
- **Interfaces**: Named `{ClassName}Interface` (e.g., `PipelineInterface`)
- **Namespace**: `Webify\Canvas\` mapped to `src/` via PSR-4
- **File naming**: PascalCase matching the class name (e.g., `PhpTemplateRenderer.php`)
- **Directory structure**:
  - `src/` — PHP source code
  - `src/Exception/` — Exception classes (static factory methods, no public constructors)
  - `src/Service/` — Service classes
  - `src/Provider/` — DI service providers
  - `templates/` — PHP template files
  - `assets/` — the theme's front-end source, **committed as-is**: `css/`
    (`style.css`, `admin.css`), `js/` (`app.js`), `static/` (the icon sprite),
    `vendor/` (the Alpine ESM build) and `assets.php` (the import map, which the
    publisher never copies to the web root)
- **Comparisons**: Use Yoda style (`'value' === $var`)
- **Short echo tags**: Use `<?=` not `<?php echo`
- **Imports**: Grouped by type (classes, functions, constants)
- **Formatter**: PHP-CS-Fixer with PSR-12 + PhpCsFixer presets + PHP 8.4 migration rules

### Templates
- Plain PHP files (`.php`) — no Twig, Blade, or other engines
- Use `include` with `extract()` and output buffering
- Templates receive a `$view` variable by default
- Layout templates go in `templates/layouts/` (public) and `templates/admin/layouts/` (admin)
- Fragments live beside the template that composes them, prefixed with `_`, and
  are composed with `$view->partial('_<name>', $data)`
