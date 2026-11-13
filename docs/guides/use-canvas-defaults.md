# Guide: use the Canvas defaults

The shortest path to a working admin or public view. You write semantic HTML and
the documented `canvas-*` classes, ship **no CSS at all**, and get the theme's
look — including dark mode — for free.

This guide is for an extension view rendered under Canvas's layouts. The
vocabulary itself lives in [the UI contract](../ui-contract.md); read that for
the full list of classes, tokens and rules.

## 1. Write plain, semantic HTML

Start with the elements the base already styles. You do not need a class to get a
sensible heading, paragraph, list, table or form control:

```php
<h1>Recent articles</h1>
<p class="canvas-muted">Everything published in the last week.</p>

<table class="canvas-table">
    <thead>
        <tr><th>Title</th><th>Status</th></tr>
    </thead>
    <tbody>
        <tr><td>Getting started</td><td>Published</td></tr>
    </tbody>
</table>
```

The element base applies **only outside** a `data-ext` wrapper, so a view that
uses this path should not wrap its content in one. That wrapper is the other
path's marker, not a decoration.

## 2. Add components where HTML alone is not enough

Semantic HTML has no equivalent of a card, a badge or a page header. Those are
what the `canvas-*` classes are for. Compose them:

```php
<div class="canvas-stack canvas-stack--lg">
    <header class="canvas-page-header">
        <div>
            <h1 class="canvas-title">Articles</h1>
            <p class="canvas-muted">Manage everything you have published.</p>
        </div>
        <div class="canvas-page-actions">
            <a href="#" class="canvas-btn canvas-btn--primary">New article</a>
        </div>
    </header>

    <section class="canvas-grid">
        <article class="canvas-card">
            <div class="canvas-card__body canvas-stack">
                <p class="canvas-muted">Published</p>
                <p class="canvas-title">24</p>
            </div>
        </article>
    </section>
</div>
```

`canvas-stack` gives vertical rhythm without a single margin. `canvas-grid`
reflows on its own. `canvas-cluster` groups things side by side. Reach for those
before inventing a layout with inline styles.

## 3. Use Alpine for behaviour

Canvas always loads and starts Alpine, so a view using Canvas defaults can rely
on it. No import, no script tag:

```php
<div x-data="{ open: false }">
    <button type="button" class="canvas-btn" @click="open = !open">Toggle</button>
    <p x-show="open" class="canvas-muted">Now you see me.</p>
</div>
```

If you need a reusable component, register it with Alpine as usual — it is the
same `window.Alpine` instance:

```js
// anywhere that runs before Alpine starts
Alpine.data('articleList', () => ({
    articles: [],
    init() { /* ... */ },
}));
```

## 4. Test both colour schemes

Canvas follows the operating system and the admin shell can force a scheme. Check
your view with the OS in dark mode and with the admin's toggle, and check it with
the theme's tokens overridden — you should not need to change anything, because
you are consuming tokens rather than colours.

## 5. Do not do this

- **Do not ship a stylesheet for a view that uses Canvas defaults.** If you need
  one, you are on the other path: see
  [Ship your own design](ship-your-own-design.md).
- **Do not hard-code colours, radii or spacing.** Use the tokens if you must
  write CSS at all, so a theme override still reaches you.
- **Do not wrap your view in `data-ext`.** That switches the element base off in
  your subtree and your view will look unstyled.
- **Do not rely on an undocumented `canvas-*` class.** Only what
  [the contract](../ui-contract.md) lists is public.

## Where to go next

- [The Canvas UI contract](../ui-contract.md) — every class, element and token.
- [Ship your own design](ship-your-own-design.md) — the other path.
- The `/ui` reference page (`APP_ENV=development`) — everything rendered live.
