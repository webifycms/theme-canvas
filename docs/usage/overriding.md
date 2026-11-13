# Overriding Canvas

Canvas is the default theme, but the application, an active theme, or an
extension can supply a template in place of one of Canvas'. Resolution is a
single ordered ladder — there is no separate template map to keep in sync.

## The resolution ladder

A view path is resolved against the **extension / theme / application**
template directories. From lowest to highest priority:

1. the configured extensions, in configuration order,
2. the effective themes — the active theme first, then the default theme as its
   fallback,
3. the application.

Resolution walks that list and renders the **first source that has the file**, so
the application overrides every theme and every theme overrides the extensions.
A leading `/` is noise and is stripped: `'/home'` and `'home'` resolve
identically.

## Overriding a Canvas template

Place the file at the same relative path in a source that sits above the one
supplying it today:

- to override from an **application**, drop the file in `app/templates/` — the
  application always wins;
- to override from an **active theme**, ship the same relative path; the active
  theme wins over the default theme, so an active theme only needs the
  templates it actually changes;
- an **extension** can override only what the sources above it do not supply, and
  a same-path collision between two extensions is won by the one listed first in
  the configuration.

Assets do not follow the template: `asset()` / `assetEntrypoint()` resolve
against the **asset ladder** (application → active theme → default theme →
extensions) — first owner publishing the file wins, `owner:path` pins one owner —
so overriding a template changes which file renders, never which provider its
asset calls resolve against.

## Layouts

The layout is a render argument, not a property of the view. `render()` wraps the
view in:

- the active theme's **declared layout** when the argument is left at its default
  (`Contract\Template\Layout::Theme`) — the `layout` key from `theme.json` (Canvas declares
  `main`, i.e. `layouts/main.php`). It resolves inside the active theme only,
  so nothing shadows the theme's own chrome; a theme that declares no layout
  renders the view bare.
- **nothing** when the argument is `Contract\Template\Layout::None` — the caller owns the document.
- the layout named by a `string`, in mixed form: a top-level name is bare
  (`'error'` → `layouts/error.php`), while namespaced chrome is explicit
  (`'admin/layouts/main'` → `admin/layouts/main.php`). A named layout resolves
  against the view's **owner first**, then the active theme, then the default
  theme.

There is no per-source default-layout mechanism: the active theme produces the
default chrome for every render, and an owner overrides it by naming a layout.

## Renderer fallback

`PhpTemplateRenderer::render()` throws
`Webify\Base\Infrastructure\Exception\TemplateNotFoundException` when no source
in the ladder supplies the view, when the active theme declares a layout it does
not ship, or when no source supplies a named layout — including Canvas itself.

## Rendering contract

Regardless of who provides the template, every rendered view receives a `$view`
variable (a `Webify\Base\Infrastructure\Service\View\View` instance) and any data
passed to `render()`. Layouts compose other markup with `$view->partial()` (for
example the dashboard inside the admin layout), never with `render()`.

## Fragments cannot be overridden

`$view->partial()` does **not** go through the ladder, and this is not an
oversight to be worked around. A fragment resolves purely relative to the
directory of the template that asks for it — no ladder, no fallback to a
template root:

```php
// templates/admin/layouts/main.php
<?= $view->partial('_sidebar', ['currentPage' => $currentPage ?? 'dashboard']); ?>
```

gets `templates/admin/layouts/_sidebar.php`, and only that. So an extension
cannot supply its own `_sidebar.php` for the admin shell. What it *can* do is
override `admin/layouts/main.php` itself — the template that owns the fragment —
and compose a different one. The `_` prefix on a fragment is a naming convention
for the reader; it is not an isolation boundary, and it does not imply the
fragment is protected from being rendered as a whole document.

> Keep the `declare(strict_types=1);` and the PHPDoc header when authoring
> override templates so they conform to the project's code style.
