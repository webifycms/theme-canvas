# Guide: use the Canvas defaults

The shortest path to a working admin or public view. You write HTML with the
documented `canvas-*` classes, ship **no CSS at all**, and get the theme's
look — including dark mode — for free.

This guide is for an extension view rendered under one of Canvas's layouts. The
vocabulary itself lives in [the UI contract](../ui-contract.md); read that for
the full list of classes and tokens. The short version: Canvas gives you a
minimal reset, design tokens and a set of components — not a classless framework.
Plain `<a>` and `<h1>` are reset, so reach for a class when you want Canvas's
look.

## 1. Start from the reset

The reset removes browser defaults that fight the layout: zero margins on
headings and paragraphs, no list markers, block images, collapsed tables,
unstyled links. It does not impose a typographic design.

```html
<h1 class="canvas-heading">Recent articles</h1>
<p class="canvas-muted">Everything published in the last week.</p>

<table class="canvas-table">
    <thead>
        <tr>
            <th>Title</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td><a class="canvas-table__title" href="#">Getting started</a></td>
            <td><span class="canvas-badge canvas-badge--success">Published</span></td>
        </tr>
    </tbody>
</table>
```

## 2. Compose components

HTML has no equivalent of a card, a badge or an icon button. Those are what the
`canvas-*` classes are for:

```html
<section class="canvas-card canvas-glass">
    <header class="canvas-card__head">
        <div>
            <h2 class="canvas-card__title">Your site</h2>
            <p class="canvas-card__sub">Updated a moment ago</p>
        </div>
        <a class="canvas-card__link" href="#">View site</a>
    </header>

    <p class="canvas-muted">
        Canvas supplies the tokens and components; your view supplies the content.
    </p>

    <a class="canvas-btn canvas-btn--primary" href="/administration">Open administration</a>
</section>
```

Useful starting points:

- **Text**: `.canvas-heading`, `.canvas-title`, `.canvas-eyebrow`,
  `.canvas-muted`, `.canvas-subtle`, `.canvas-numeric`.
- **Actions**: `.canvas-btn` with `--primary`, `--ghost` or `--soft`; an
  icon-only action uses `.canvas-icon-btn`.
- **Surfaces**: `.canvas-card` plus `.canvas-glass`; `--solid` when the panel
  must stay opaque.
- **Data**: `.canvas-table`, `.canvas-badge`, `.canvas-avatar`.
- **Lists**: `.canvas-actions` and `.canvas-timeline`.

## 3. Use Alpine under the admin layout

The admin layout loads `assets/js/main.js`, so a view rendered under it can rely
on Alpine. No import, no script tag:

```html
<div x-data="{ open: false }">
    <button type="button" class="canvas-btn" @click="open = !open">Toggle</button>
    <p x-show="open" class="canvas-muted">Now you see me.</p>
</div>
```

The public layout does **not** load JavaScript, so a public view that needs
behaviour ships its own module instead.

If you need a reusable Alpine component, register it with Alpine as usual — it
is the same instance the shell started:

```js
Alpine.data('articleList', () => ({
    articles: [],
    init() {
        /* ... */
    },
}));
```

## 4. Test both colour schemes

Canvas follows the operating system on public pages, and the admin shell can
force a scheme with `data-theme="light|dark"`. Check your view in both modes, and
check it with the theme's tokens overridden — you should not need to change
anything, because you are consuming tokens rather than colours.

## 5. Do not do this

- **Do not ship a stylesheet for a view that uses Canvas defaults.** If you need
  one, you are on the other path: see
  [Ship your own design](ship-your-own-design.md).
- **Do not hard-code colours, radii or spacing.** Use the tokens if you must
  write CSS at all, so a theme override still reaches you.
- **Do not rely on an undocumented `canvas-*` class.** Only what
  [the contract](../ui-contract.md) lists is public. The admin shell and
  dashboard classes are internal.

## Where to go next

- [The Canvas UI contract](../ui-contract.md) — every class and token.
- [Ship your own design](ship-your-own-design.md) — the other path.
- [Templates](../development/templates.md) — how a page fills a layout.
