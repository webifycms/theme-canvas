# The Canvas UI contract

Canvas is the default theme, so its stylesheet is the one piece of UI every
extension can depend on. This document is that contract: how the stylesheet is
built, which custom properties and class names are **public and versioned**, and
how an extension that wants its own design steps out of the way.

Undocumented class names are internal. They may change in any release.

## The two supported paths

| Path                     | You do                                                                                         | Canvas provides                                                           |
| ------------------------ | ---------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------- |
| **Use Canvas defaults**  | Use the documented tokens and `canvas-*` classes. Ship no CSS.                                 | A stable, versioned vocabulary and design tokens.                         |
| **Ship your own design** | Ship your CSS under your package's `assets/`, load it after Canvas, and scope it to your view. | The asset pipeline — publishing, URLs, and an import map if you need one. |

Mixing both in a single view is allowed but unsupported: it is not a shape the
contract guarantees. Pick a path per view.

## How the stylesheet is built

`assets/css/main.css` is the only stylesheet the layouts link. It fixes the layer
order once, before any rule:

```css
@layer tokens, base, layout, components, utilities;

@import url('base/tokens.css') layer(tokens);
@import url('base/themes.css') layer(base);
...
@import url('utilities.css') layer(utilities);
```

Everything Canvas writes lives in one of those five layers:

1. **`tokens`** — the raw design values (`--canvas-*` custom properties) in
   `base/tokens.css`.
2. **`base`** — light/dark values, the reset, shared typography helpers and
   named accents.
3. **`layout`** — the page frames: the admin shell, top bar, dashboard and
   public page.
4. **`components`** — the reusable `canvas-*` vocabulary.
5. **`utilities`** — the two utilities at the end of the cascade.

### Consequences you can rely on

- **Unlayered CSS always wins.** Every Canvas rule is inside a layer. Your
  extension's stylesheet, loaded without `@layer`, overrides anything Canvas
  declares with no specificity fight and no `!important`.
- **Layer order is fixed by `main.css`.** `utilities` beats `components` beats
  `layout` beats `base` beats `tokens`, no matter where a file is written.
- **Tokens cascade into your view.** Custom properties are inherited, so you may
  read `--canvas-*` from your own CSS. The contract does not require it.
- **The reset is short.** Canvas does not restyle headings, links, lists or
  tables into a full classless design; it only removes browser defaults that
  fight the layout. Add a documented class when you want Canvas's look.

## Rule: restyle with custom properties

Restyling Canvas — including as a _theme_ — is a matter of overriding the
`--canvas-*` properties. No config file, no build step:

```css
/* A site's own stylesheet, loaded after Canvas. */
:root {
    --canvas-accent: #7c3aed;
    --canvas-accent-strong: #6d28d9;
    --canvas-radius-sm: 0.25rem;
}
```

Because these are inheritable custom properties, overriding them on `:root`,
`body` or any ancestor restyles everything below it.

### Colour scheme

Canvas follows the operating system by default and can be forced explicitly:

| Trigger                                                   | Effect                                   |
| --------------------------------------------------------- | ---------------------------------------- |
| `prefers-color-scheme: dark`, no `data-theme` on `<html>` | Dark tokens apply.                       |
| `<html data-theme="dark">`                                | Dark tokens apply regardless of the OS.  |
| `<html data-theme="light">`                               | Light tokens apply regardless of the OS. |

`data-theme` is the only switch. The admin layout writes it before first paint
from `localStorage` (falling back to the OS) and `assets/js/components/theme.js`
keeps it in sync. The public layout does not load the script, so it follows the
OS.

## Rule: scope your own design

Canvas has no element base that switches itself off, so an own-design view scopes
its CSS the ordinary way — under a wrapper that belongs to it:

```html
<div data-ext="webifycms-admin">
    <!-- your markup, your CSS -->
</div>
```

```css
[data-ext='webifycms-admin'] .panel {
    padding: 2rem;
    border-radius: 1rem;
}
```

Nothing in Canvas keys off `data-ext`; the attribute is a convention that keeps
two designs from reaching each other's markup. Because your stylesheet is
unlayered, it already wins over every Canvas layer; scoping is what stops it
from also restyling the theme's own chrome.

Use your extension's id (`webifycms-admin`, `webifycms-user`, …). It matches the
owner id that names your published asset directory, so the wrapper value and a
pinned asset name are the same string.

## Rule: Alpine belongs to the admin layout

The **admin layout** loads `assets/js/main.js`, which registers the shared
stores and starts Alpine. An extension view rendered under the admin layout may
use `x-data`, `x-show`, `x-model`, `@click` and the rest without loading
anything itself.

The **public layout** does not load JavaScript. A public page that needs
behaviour ships its own module and links it; do not assume Alpine is present.

The admin module imports Alpine by the bare specifier `alpinejs`, which
`assets/imports.json` maps to a vendored ESM build. If you ship your own modules,
the same import map is available to them. Canvas also sets `window.Alpine`.

Admin-wide state is exposed as `$store.theme` (`mode`, `isDark`, `toggle()`,
`setPreference()`) and `$store.appDrawer` (`isOpen`, `open()`, `close()`).
These are internal to the shell; build your own stores rather than depending on
them.

## Versioning

The theme's `version` in `theme.json` is the version of this contract.

- **Adding** a class, modifier or custom property is a **minor** change.
- **Removing or renaming** one, or changing what an existing one means, is a
  **major** change.
- Changing the layer order or moving a documented rule to a different layer is a
  **major** change.

Documented here means public. Anything `canvas-*` not listed below is internal
and may change in a patch release.

## Reference: custom properties

Defined on `:root` in `assets/css/base/tokens.css`, with light values in
`base/themes.css` and dark overrides beside them.

### Typography

| Property                    | Default                               |
| --------------------------- | ------------------------------------- |
| `--canvas-font-sans`        | System UI stack                       |
| `--canvas-font-mono`        | System monospace stack                |
| `--canvas-text-xs` … `-3xl` | `0.75rem` … `clamp(2rem, …, 2.85rem)` |
| `--canvas-weight-regular`   | `400`                                 |
| `--canvas-weight-medium`    | `500`                                 |
| `--canvas-weight-semibold`  | `600`                                 |
| `--canvas-weight-bold`      | `700`                                 |
| `--canvas-leading-tight`    | `1.2`                                 |
| `--canvas-leading-snug`     | `1.4`                                 |
| `--canvas-leading-normal`   | `1.6`                                 |
| `--canvas-tracking-wide`    | `0.08em`                              |

### Spacing

`--canvas-space-1` … `--canvas-space-12` — twelve steps in rem:
`0.25`, `0.5`, `0.75`, `1`, `1.25`, `1.5`, `2`, `2.5`, `3`, `4`, `5`, `6`.

### Radius

| Property               | Default    |
| ---------------------- | ---------- |
| `--canvas-radius-sm`   | `0.375rem` |
| `--canvas-radius-md`   | `0.5rem`   |
| `--canvas-radius-lg`   | `0.75rem`  |
| `--canvas-radius-xl`   | `1rem`     |
| `--canvas-radius-2xl`  | `1.25rem`  |
| `--canvas-radius-full` | `999px`    |

### Motion and stacking

| Property                 | Default                             |
| ------------------------ | ----------------------------------- |
| `--canvas-duration-fast` | `140ms`                             |
| `--canvas-duration`      | `220ms`                             |
| `--canvas-duration-slow` | `360ms`                             |
| `--canvas-ease`          | `cubic-bezier(0.22, 0.61, 0.36, 1)` |
| `--canvas-ease-spring`   | `cubic-bezier(0.34, 1.56, 0.64, 1)` |
| `--canvas-z-topbar`      | `40`                                |
| `--canvas-z-popover`     | `60`                                |
| `--canvas-z-drawer`      | `80`                                |

### Layout

| Property               | Default                           |
| ---------------------- | --------------------------------- |
| `--canvas-content-max` | `none` (full window, gutter only) |
| `--canvas-gutter`      | `clamp(1rem, 2.4vw, 2rem)`        |
| `--canvas-topbar-gap`  | `0.625rem`                        |
| `--canvas-tile-size`   | `6.5rem`                          |
| `--canvas-tile-gap`    | `clamp(0.75rem, 1.2vw, 1.15rem)`  |
| `--canvas-blur`        | `22px`                            |
| `--canvas-blur-strong` | `34px`                            |
| `--canvas-saturate`    | `165%`                            |

### Colour

Semantic values. Each has a light value in `:root` and a dark override; the
table shows the light value and the purpose.

| Property                   | Light                                                                       | Purpose              |
| -------------------------- | --------------------------------------------------------------------------- | -------------------- |
| `--canvas-bg`              | `#f4f6f9`                                                                   | Page background.     |
| `--canvas-bg-deep`         | `#eceff4`                                                                   | Recessed background. |
| `--canvas-text`            | `#111827`                                                                   | Body text.           |
| `--canvas-text-muted`      | `#5f6b7c`                                                                   | Secondary text.      |
| `--canvas-text-soft`       | `#7b8796`                                                                   | Tertiary text.       |
| `--canvas-accent`          | `#4f5fd9`                                                                   | Primary accent.      |
| `--canvas-accent-strong`   | `#4453bf`                                                                   | Accent, hovered.     |
| `--canvas-accent-soft`     | `rgb(79, 95, 217, 0.1)`                                                     | Accent tint.         |
| `--canvas-accent-contrast` | `#fff`                                                                      | Text on the accent.  |
| `--canvas-ring`            | `rgb(79, 95, 217, 0.45)`                                                    | Focus ring.          |
| `--canvas-border`          | `rgb(17, 24, 39, 0.1)`                                                      | Hairlines.           |
| `--canvas-border-strong`   | `rgb(17, 24, 39, 0.18)`                                                     | Stronger edges.      |
| `--canvas-hover`           | `rgb(17, 24, 39, 0.045)`                                                    | Hover wash.          |
| `--canvas-press`           | `rgb(17, 24, 39, 0.08)`                                                     | Pressed wash.        |
| `--canvas-surface-solid`   | `#fcfcfd`                                                                   | Opaque surface.      |
| `--canvas-input-bg`        | `rgb(255, 255, 255, 0.72)`                                                  | Field fill.          |
| `--canvas-glass-bg`        | `rgb(255, 255, 255, 0.72)`                                                  | Panel fill.          |
| `--canvas-glass-bg-soft`   | `rgb(255, 255, 255, 0.56)`                                                  | Lighter panel.       |
| `--canvas-glass-bg-strong` | `rgb(255, 255, 255, 0.88)`                                                  | Stronger panel.      |
| `--canvas-popover-bg`      | `rgb(255, 255, 255, 0.97)`                                                  | Menus and results.   |
| `--canvas-glass-border`    | `rgb(255, 255, 255, 0.82)`                                                  | Glass edge.          |
| `--canvas-glass-inner`     | `inset 0 1px 0 rgb(255, 255, 255, 0.9)`                                     | Inner highlight.     |
| `--canvas-glass-sheen`     | `rgb(255, 255, 255, 0.35)`                                                  | Card sheen.          |
| `--canvas-scrim`           | `rgb(15, 23, 42, 0.3)`                                                      | Overlay backdrop.    |
| `--canvas-shadow-card`     | `0 1px 2px rgb(17, 24, 39, 0.04), 0 12px 28px -20px rgb(17, 24, 39, 0.28)`  | Raised panels.       |
| `--canvas-shadow-pop`      | `0 4px 12px rgb(17, 24, 39, 0.08), 0 24px 56px -28px rgb(17, 24, 39, 0.35)` | Menus and overlays.  |
| `--canvas-success`         | `#047857`                                                                   | Success text.        |
| `--canvas-success-soft`    | `rgb(5, 150, 105, 0.1)`                                                     | Success tint.        |
| `--canvas-warning`         | `#b45309`                                                                   | Warning text.        |
| `--canvas-warning-soft`    | `rgb(217, 119, 6, 0.1)`                                                     | Warning tint.        |
| `--canvas-danger`          | `#dc2626`                                                                   | Danger text.         |
| `--canvas-danger-soft`     | `rgb(220, 38, 38, 0.1)`                                                     | Danger tint.         |
| `--canvas-gradient-brand`  | indigo gradient                                                             | Brand fill.          |
| `--canvas-gradient-sheen`  | white sheen                                                                 | Card overlay.        |
| `--canvas-chart-line`      | `#5563d8`                                                                   | Chart stroke.        |
| `--canvas-chart-from`      | accent tint                                                                 | Chart area, top.     |
| `--canvas-chart-to`        | transparent accent                                                          | Chart area, bottom.  |
| `--canvas-chart-grid`      | `rgb(17, 24, 39, 0.07)`                                                     | Chart grid line.     |

`--canvas-orb-one`, `--canvas-orb-two` and `--canvas-orb-three` colour the
ambient wash. `--canvas-indigo-400` … `--canvas-slate-500` are raw palette
primitives: they exist to build the semantic values and are not part of the
stable contract.

### Accents

Add `data-accent="indigo|violet|cyan|sky|emerald|amber|orange|rose|slate"` to an
element and it sets three inheritable properties for that subtree:

| Property               | Purpose                        |
| ---------------------- | ------------------------------ |
| `--canvas-tint`        | The accent itself.             |
| `--canvas-tint-soft`   | Tinted background.             |
| `--canvas-tint-strong` | Stronger tint (borders, dots). |

The theme's app tiles, statistics and timeline dots read these.

## Reference: the reset

`assets/css/base/reset.css` is a short reset, not a full element design. It
applies globally (there is no exclusion mechanism):

| Elements                                           | What the reset does                                                        |
| -------------------------------------------------- | -------------------------------------------------------------------------- |
| `*`, `*::before`, `*::after`                       | `box-sizing: border-box`.                                                  |
| `html`                                             | `text-size-adjust: 100%`, smooth scrolling (disabled by reduced-motion).   |
| `body`                                             | Zero margin, `min-height: 100svh`, typography and colours from the tokens. |
| `h1`–`h4`, `p`, `figure`, `blockquote`, `dl`, `dd` | Zero margin.                                                               |
| `ul`, `ol`                                         | Zero margin and padding, no list markers.                                  |
| `img`, `svg`, `video`, `canvas`                    | `display: block; max-width: 100%`.                                         |
| `button`, `input`, `select`, `textarea`            | Inherit font and colour.                                                   |
| `button`                                           | No padding, border or background; pointer cursor.                          |
| `a`                                                | Inherits colour; no underline.                                             |
| `table`                                            | Collapsed borders.                                                         |
| `[x-cloak]`                                        | Hidden until Alpine is ready.                                              |

Because links and headings are reset rather than designed, use the classes below
for Canvas's look. The `prefers-reduced-motion` block disables transitions and
smooth scrolling for users who ask for it.

## Reference: components

Every class below lives in the `components` layer (or `base/typography.css` for
the text helpers) and is **not** scoped to a layout. All are public unless the
section says otherwise.

### Typography helpers

| Class             | Effect                               |
| ----------------- | ------------------------------------ |
| `.canvas-heading` | A large section heading.             |
| `.canvas-title`   | The main heading of a block.         |
| `.canvas-eyebrow` | A small uppercase label.             |
| `.canvas-muted`   | Secondary text colour.               |
| `.canvas-subtle`  | Tertiary text colour.                |
| `.canvas-numeric` | Tabular figures for aligned numbers. |

### Buttons

| Class                  | Effect                          |
| ---------------------- | ------------------------------- |
| `.canvas-btn`          | The neutral glass button.       |
| `.canvas-btn--primary` | Filled with the accent colour.  |
| `.canvas-btn--ghost`   | Muted text, lighter glass fill. |
| `.canvas-btn--soft`    | Accent-tinted button.           |
| `.canvas-icon-btn`     | A square icon-only button.      |
| `.canvas-icon-btn--sm` | The compact size.               |
| `.canvas-icon-btn--lg` | The large size.                 |

`.canvas-btn` works on `<button>` and `<a>` alike.

### Badge and avatar

`.canvas-badge` plus `--accent`, `--success`, `--warning`, `--danger`, with an
optional `.canvas-badge__dot`.

`.canvas-avatar` is a round image; `.canvas-avatar--lg` is the larger size.

### Card and glass

| Class                  | Effect                                          |
| ---------------------- | ----------------------------------------------- |
| `.canvas-card`         | Rounded, padded panel with a faint sheen.       |
| `.canvas-card__head`   | A header row spread to the edges.               |
| `.canvas-card__title`  | The heading inside a header.                    |
| `.canvas-card__sub`    | Small muted text under the title.               |
| `.canvas-card__link`   | A small accent link.                            |
| `.canvas-glass`        | The panel surface fill, edge and shadow.        |
| `.canvas-glass--solid` | The more opaque variant for menus and popovers. |

`.canvas-card` supplies the reading surface; pair it with `.canvas-glass` for the
fill, or use the card's sheen over another background.

### Icon

`.canvas-icon` — a `1.25rem` square that inherits `currentColor`. Size modifiers
are `--xs`, `--sm`, `--lg` and `--xl`. Use it on `<svg>` elements that reference
the inline sprite (see [icons](development/icons.md)).

### Table

`.canvas-table` for the table itself, optionally wrapped in
`.canvas-table__wrap` for horizontal scrolling. Inside it: `.canvas-table__title`
(a bold row link), `.canvas-table__meta` (small text under the title),
`.canvas-table__muted` (muted cell text), `.canvas-table__actions` (a right-
aligned action cell) and `.canvas-table__hide-sm` (hide the cell on narrow
screens).

### Actions

`.canvas-actions` is a vertical quick-action list. Each `.canvas-action` contains
`.canvas-action__icon`, `.canvas-action__label` and an optional
`.canvas-action__arrow` that appears on hover/focus.

### Timeline

`.canvas-timeline` is a vertical activity list. Each `.canvas-timeline__item`
contains `.canvas-timeline__dot`, `.canvas-timeline__text` and
`.canvas-timeline__time`.

### Error

`.canvas-error` and `.canvas-error__code` render the large status figure on the
error page.

## Reference: internal classes

The following belong to the theme's own chrome. They are listed so they can be
recognised, but they are **not** a vocabulary for extension markup and may change
in any release:

- Admin shell and layout: `.canvas-shell`, `.canvas-skip-link`, `.canvas-main`,
  `.canvas-footer`, `.canvas-footer__links`, `.canvas-ambient`,
  `.canvas-ambient__orb`, `.canvas-topbar`, `.canvas-topbar__inner`,
  `.canvas-brand`, `.canvas-brand__logo`, `.canvas-topbar__actions`,
  `.canvas-topbar__search`, `.canvas-dashboard`, `.canvas-dashboard__columns`,
  `.canvas-column`, `.canvas-page-head`, `.canvas-page-head__title`,
  `.canvas-page-head__greeting`, `.canvas-page-head__lead`,
  `.canvas-page-head__actions`, `.canvas-stats`.
- Search, switch, user menu and drawer: `.canvas-search*`, `.canvas-switch*`,
  `.canvas-user*`, `.canvas-drawer*`, `.canvas-app*`.
- Dashboard modules: `.canvas-stat*`, `.canvas-chart*`, `.canvas-segmented*`.
- Public page: `.canvas-site*`, `.canvas-hero*`.
- Utilities: `.canvas-sprite` and `.canvas-scroll-locked` (the latter is applied
  by the drawer script).

## See it live

The theme itself is the reference: the admin layout renders the shell, the
dashboard page rendered into it exercises the components, and the public layout
renders the hero. Publish and open the site with `APP_ENV=development` to see
both.

See [Icons](development/icons.md), [Assets](development/assets.md) and the
two author guides, [Use Canvas defaults](guides/use-canvas-defaults.md) and
[Ship your own design](guides/ship-your-own-design.md).
