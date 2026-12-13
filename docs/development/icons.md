# Icons

Canvas ships a small **inline SVG sprite**: only the icons the theme uses, as
`<symbol>` definitions in `templates/partials/icons.html`. The partial is
committed as-is — there is no build script and no external sprite file.

## Why a sprite

- A handful of icons is all that is needed, so an icon font carrying thousands
  of glyphs would waste bandwidth.
- SVG renders crisply at any size and is styled with `currentColor` and the
  `.canvas-icon` class, not font metrics.
- Inlining the symbols avoids a second request and avoids external `<use>`
  references, which Safari does not resolve reliably.

## How it is used

The symbols are Bootstrap Icons, each with an `icon-`-prefixed `id`:

```html
<symbol id="icon-search" viewBox="0 0 24 24">
    <circle cx="11" cy="11" r="7" />
    <path d="M20 20l-3.6-3.6" />
</symbol>
```

Both layouts include the sprite once:

```html
<template data-webify-include="icons"></template>
```

The kernel replaces that template with the partial's symbols, so the rest of the
document can reference them by fragment:

```html
<svg class="canvas-icon" aria-hidden="true"><use href="#icon-search"></use></svg>
```

`.canvas-icon` is a `1.25rem` square that inherits `currentColor`, so an icon
takes the colour of its surrounding text. Size modifiers are
`.canvas-icon--xs`, `--sm`, `--lg` and `--xl`.

## Adding an icon

1. Find the icon in the Bootstrap Icons collection.
2. Add a `<symbol id="icon-your-name" viewBox="0 0 24 24">…</symbol>` to
   `templates/partials/icons.html`, matching the shape of the existing entries.
   Keep the `icon-` prefix so template references stay unambiguous.
3. Reference it with `<use href="#icon-your-name"></use>`.
4. No publish step is needed: the sprite is a template partial, not a published
   asset, so the next render picks it up.

## JavaScript

There is no icon helper any more. The old `window.icon()` function and the
external sprite belonged to the removed `app.js`; icons are markup only. The
`APPS` list in `assets/js/core/apps.js` names an icon per module, and the
templates render it with the same `<use>` markup.
