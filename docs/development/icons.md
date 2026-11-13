# Icons

Canvas ships a small **SVG sprite** instead of an icon font: only the icons the
theme actually uses, as `<symbol>` definitions in a single file,
`assets/static/icons/sprite.svg`. The file is committed as-is — there is no build
script and nothing to regenerate.

## Why a sprite

- A handful of icons is all that is needed, so a font carrying thousands of
  glyphs would waste bandwidth.
- SVG renders crisply at any size and is styled with `currentColor` and the
  `.canvas-icon` class, not font metrics.

## How it is used

The icons are Bootstrap Icons. Each one is a `<symbol>` with an `id`:

```html
<symbol id="grid" viewBox="0 0 16 16"><path fill="currentColor" …/></symbol>
```

The sprite is referenced by **fragment**, and the shell that uses it inlines the
definitions into the document. The admin shell reads the published sprite and
emits its symbols once, so the rest of the document can reference them with no
request and no cross-source call:

```html
<svg class="canvas-icon" aria-hidden="true"><use href="#grid"/></svg>
```

`.canvas-icon` is a `1.25rem` square that inherits `currentColor`, so an icon
takes the colour of its surrounding text.

> The sprite is **not** referenced as an external file
> (`<use href="/assets/…/sprite.svg#grid">`). Safari does not reliably resolve
> external `<use>` references, which is why the shell inlines the definitions
> instead.

## Adding an icon

The sprite is a static subset. To add one:

1. Find the icon in the Bootstrap Icons collection (the name **without** the
   `bi-` prefix, e.g. `alert-circle`).
2. Add a `<symbol id="alert-circle" viewBox="0 0 16 16">…</symbol>` to
   `assets/static/icons/sprite.svg`, matching the shape and `fill="currentColor"`
   of the existing entries. The paths come from the upstream collection.
3. Reference it with `<use href="#alert-circle"/>`.
4. Run `php bin/console assets:publish` from `app/` so the change reaches the
   published copy.

There is no `npm run build:icons` — that script was part of the removed bundler
pipeline.

## The `window.icon()` helper

`app.js` exposes a small helper for icons used from JavaScript:

```js
window.icon('articles');                 // => <svg class="canvas-icon" …>…</svg>
window.icon('articles', 'canvas-icon');  // override the classes
```

It maps semantic names (`dashboard`, `articles`, `pages`, `media`, `users`,
`settings`) to sprite ids and produces the same `<use>` markup the templates use.
Because it renders a **fragment** reference, it resolves only where the sprite
has been inlined — the admin shell does that; the public layout does not.
