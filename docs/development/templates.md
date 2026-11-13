# Templates

Canvas uses **plain PHP templates** — no Twig, Blade or other engines. They are
rendered with `PhpTemplateRenderer` and receive a `$view` variable. How a template is
found is covered in [overriding](../usage/overriding.md).

## Template kinds

There are three kinds of template, and they are resolved differently:

- A **layout** wraps one document. The active theme supplies one by default (its
  declared `layout`), or a controller names one when it calls `render()`.
- A **view** is a whole page. Controllers render views with `render()`.
- A **fragment** is a piece of markup composed into a view or layout with
  `$view->partial()`. Fragments are always relative and never overridden.

## Directory layout

```
templates/
├── home.php                 # The public landing page (a content view)
├── layouts/
│   └── main.php             # The public document shell
└── admin/
    └── layouts/
        ├── main.php         # The admin shell
        └── _sidebar.php     # The admin shell's sidebar fragment
```

The theme owns the public page and all chrome: public chrome lives in
`layouts/`, the admin shell in `admin/layouts/`. A view supplied by another
source (for example the admin extension's `dashboard/index`) names the admin
shell explicitly as `'admin/layouts/main'`, and it resolves here.

## Resolution

A view path is resolved through a **single ordered set of sources** — the
kernel's standard (`Contract\Template\ResolverInterface`, which this theme's `PhpTemplateRenderer`
consumes, passing its own `.php` suffix). From lowest to highest priority the
sources are:

1. the configured extensions, in configuration order,
2. the effective themes — the active theme first, then the default theme as its
   fallback,
3. the application.

Resolution takes the first source that has the file, so the application overrides
every theme and every theme overrides the extensions. A leading `/` is noise and
is stripped: `'/home'` and `'home'` resolve identically. Assets do **not**
follow the template — `asset()` / `assetEntrypoint()` resolve against the
**asset ladder** (application → active theme → default theme → extensions),
first owner publishing the file wins, and `owner:path` pins one owner (see
[assets](assets.md)).

## Layouts

The layout is a render argument (the third argument to `render()`), not a
property of the view:

- **`Contract\Template\Layout::Theme`** (the default) wraps the view in the active theme's declared
  layout — the `layout` key from `theme.json` (Canvas uses `main` →
  `templates/layouts/main.php`). It resolves **inside the active theme only**, so
  no same-path file can shadow the theme's own chrome; a theme that declares no
  layout renders the view bare.
- **`Contract\Template\Layout::None`** renders the view bare; the caller owns the whole document.
- **A `string`** names a layout in the fixed `layouts/` folder, in mixed form: a
  top-level name is bare (`'error'` → `layouts/error.php`), while namespaced
  chrome is explicit (`'admin/layouts/main'` → `admin/layouts/main.php`). A named
  layout resolves against the view's **owner first**, then the active theme, then
  the default theme — and throws `TemplateNotFoundException` when none ship it.

## Convention

Every template is a PHP file that begins with:

- a PHPDoc header (`@see`, `@copyright`, `@license`, `@author`)
- `declare(strict_types=1);`

and uses short echo tags (`<?=`) instead of `<?php echo`.

## The `$view` object

Each rendered view receives `$view` — a
`Webify\Base\Infrastructure\Service\View\View` instance. It exposes helpers such as:

```php
<?= $view->url('admin.articles'); ?>  // generate a route URL
<?= $view->asset('css/style.css'); ?> // resolve a built asset
<?= $view->partial('_sidebar'); ?>    // compose a fragment from beside this file
```

## Composing markup

A layout is built from fragments rather than one enormous file. `partial()`
resolves a fragment relative to the directory of the file that asks for it:

```php
<?= $view->partial('_sidebar', ['currentPage' => $currentPage ?? 'dashboard']); ?>
```

`admin/layouts/main.php` asking for `_sidebar` gets `admin/layouts/_sidebar.php`.
There is no ladder and no root to fall back to, and a leading `/` or a `..`
segment is refused. A fragment sees only `$view` and the data handed to it, and
its asset calls resolve against the asset ladder like every other one.

## Rendering a view

```php
// Wrap in the active theme's declared layout (Canvas' public shell):
$html = $renderer->render('home', ['title' => 'Home']);

// Name a layout explicitly — here the application's own error shell:
$html = $renderer->render('error', ['message' => $message], 'error');
```

Data passed to `render()` is `extract()`-ed into scope, so templates access
variables directly (in addition to `$view`). The rendered view is available to
the layout as `$content`.

Calling `render()` from inside a template is a programming error and raises
`NestedRenderException`. `PhpTemplateRenderer::render()` throws
`Webify\Base\Infrastructure\Exception\TemplateNotFoundException` when no source
supplies the view or layout.

## Styling

- Public styles and runtime: `css/style.css` and `js/app.js`, emitted by
  `layouts/main.php` through `assetEntrypoint()`.
- Admin-specific styles: `css/admin.css` — the admin entry, importing the global
  styles and scanning the admin extension's markup. `admin/layouts/main.php`
  emits it.
- Icons use the SVG sprite, inlined by the admin shell and referenced by fragment
  (`<use href="#id"/>`) — see [icons](icons.md).
