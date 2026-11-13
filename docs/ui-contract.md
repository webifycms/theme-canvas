# The Canvas UI contract

Canvas is the default theme, so its stylesheet is the one piece of UI every
extension can depend on. This document is that contract: what Canvas styles,
which class names and custom properties are **public and versioned**, and how an
extension that wants its own design steps out of the way.

Undocumented class names are internal. They may change in any release.

## The two supported paths

| Path | You do | Canvas provides |
| --- | --- | --- |
| **Use Canvas defaults** | Write semantic HTML and the documented `canvas-*` classes. Ship no CSS. May use Alpine for behaviour. | A stable, versioned UI vocabulary. |
| **Ship your own design** | Ship your CSS under your package's `assets/`, reference it with `$view->asset()`, and wrap your views in `data-ext="<your-id>"`. | The asset pipeline — publishing, URLs, and an import map if you need one. |

Mixing both in a single view is allowed but unsupported: it is not a shape the
contract guarantees. Pick a path per view.

## How the stylesheet is built

`assets/css/style.css` is the whole base. It opens by declaring the one layer it
owns, before any rule:

```css
@layer canvas;
```

That line declares the **one** layer Canvas owns. Layer order is fixed by first
encounter in document order, so declaring it in the stylesheet — rather than
inline in a layout — means the order never depends on where a `<link>` lands in
`<head>`. There is deliberately no `extensions` layer to declare: unlayered
author CSS has the highest priority in the author origin and beats every layer,
which is exactly the behaviour own-design extensions want and one fewer thing to
get wrong.

Everything Canvas writes lives inside `@layer canvas`, in three parts:

1. **Custom properties** on `:root` — the tokens.
2. **A classless element base** — plain HTML styled without classes. Every rule
   in it is excluded from own-design subtrees (below).
3. **A component vocabulary** — the documented `canvas-*` classes. These are
   opt-in and are *not* excluded.

`assets/css/admin.css` adds the admin shell's layout to the same layer. The admin
layout links `style.css` first, so the layer is declared once.

### Consequences you can rely on

- **Unlayered CSS always wins.** Your extension's stylesheet, loaded without
  `@layer`, overrides anything Canvas declares, with no specificity fight.
- **`!important` is not needed** to override Canvas.
- **Tokens cascade into your subtree.** Custom properties are not removed inside
  `data-ext`, so you may read `--canvas-*` if it is convenient — the contract
  does not require it.

## Rule: own-design views are wrapped in `data-ext`

A classless element base restyles plain HTML (`h1`, `table`, `button`, …). That
is a gift to most extensions and an obstacle to one that ships its own design, so
an own-design view is rendered inside a wrapper carrying your extension id:

```html
<div data-ext="webifycms-admin">
    <!-- your markup, your CSS -->
</div>
```

Then write your CSS nested under that selector, exactly as if it were the only
page on the internet:

```css
[data-ext="webifycms-admin"] .panel {
    padding: 2rem;
    border-radius: 1rem;
}
```

### What "excluded" means, precisely

- **The element base does not apply inside the wrapper.** Every base rule is
  guarded with `:where(:not([data-ext], [data-ext] *))`, so it simply does not
  match an element inside a `data-ext` subtree.
- **Inherited typography is reset on the wrapper.** The base sets
  `font-family`, `font-size`, `line-height`, `font-weight` and `color` on `body`;
  a rule on `:where([data-ext])` resets those five to their initial values, so
  they cannot leak in through inheritance. That is why the base does not put its
  typography on inner elements — an element-level reset would break
  `<h1><span>`.
- **Component classes are not excluded.** `.canvas-btn` inside a `data-ext`
  subtree still styles the element, because components are opt-in. If you use
  one, you asked for it.
- **You do not need to reset anything.** There is no inherited Canvas styling to
  undo, and no global `reset` to fight.

The wrapper is nested under your own view only. Do not wrap the theme's chrome —
the layout, the sidebar — in `data-ext`, or it loses the base it was written
against.

### `data-ext` must be an id, not free text

Use your extension's id (`webifycms-admin`, `webifycms-user`, …). It matches the
owner id that names your published asset directory, so the value on the wrapper
and the value in a pinned asset name are the same string.

## Rule: theming is done with custom properties

Restyling Canvas — including as a *theme* — is a matter of overriding the
`--canvas-*` properties. No config file, no build step:

```css
/* A site's own stylesheet, loaded after Canvas. */
:root {
    --canvas-accent: #7c3aed;
    --canvas-accent-hover: #6d28d9;
    --canvas-radius: 0.25rem;
}
```

Because these are inheritable custom properties, overriding them on `:root`,
`body` or any ancestor restyles everything below it, including
`data-ext` subtrees.

### Colour scheme

Canvas follows the operating system by default and can be forced explicitly:

| Trigger | Effect |
| --- | --- |
| `prefers-color-scheme: dark` | Dark tokens apply, unless the root sets `data-canvas-theme="light"`. |
| `<html data-canvas-theme="dark">` or `<html class="dark">` | Dark tokens apply regardless of the OS. |
| `<html data-canvas-theme="light">` | Light tokens apply regardless of the OS. |

The admin shell sets `data-canvas-theme` (and `.dark`) from its persisted toggle;
`app.js` is the one place that does it.

## Rule: Alpine is part of the contract

Canvas always loads Alpine and starts it. An extension using Canvas defaults may
rely on Alpine being present — `x-data`, `x-show`, `x-model`, `@click` and the
rest work in a view rendered under Canvas's layout without loading anything.

The theme's module imports Alpine by the bare specifier `alpinejs`, which its
`assets/assets.php` maps to a vendored ESM build. If you ship your own modules,
the same import map is available to them: `import Alpine from 'alpinejs'` works
in any module the page loads.

Canvas also exposes `window.Alpine`, `window.icon(name, classes?)` and
`window.adminApp()` (the admin shell's state). `window.icon()` renders a fragment
reference into the sprite the admin shell inlines, so it is meaningful in an
admin document only.

## Versioning

The theme's `version` in `theme.json` is the version of this contract.

- **Adding** a component class, a modifier or a custom property is a **minor**
  change.
- **Removing or renaming** one, or changing what an existing one means, is a
  **major** change.
- The classless element base follows the same rule: its *coverage* may grow
  additively; a rule that changes how existing HTML looks is a major change.

Documented here means public. Anything `canvas-*` not listed below is internal
and may change in a patch release.

## Reference: custom properties

Defined on `:root` in `assets/css/style.css`.

### Typography

| Property | Default |
| --- | --- |
| `--canvas-font-sans` | System UI stack |
| `--canvas-font-mono` | System monospace stack |
| `--canvas-font-size` | `1rem` |
| `--canvas-line-height` | `1.6` |
| `--canvas-font-weight-normal` | `400` |
| `--canvas-font-weight-bold` | `600` |
| `--canvas-heading-weight` | `700` |

### Spacing

`--canvas-space-1` … `--canvas-space-8` — `0.25rem`, `0.5rem`, `0.75rem`, `1rem`,
`1.5rem`, `2rem`, `3rem`, `4rem`.

### Radius

| Property | Default |
| --- | --- |
| `--canvas-radius-sm` | `0.25rem` |
| `--canvas-radius` | `0.5rem` |
| `--canvas-radius-lg` | `0.75rem` |
| `--canvas-radius-full` | `9999px` |

### Layout

| Property | Default |
| --- | --- |
| `--canvas-container` | `72rem` |
| `--canvas-sidebar-width` | `18rem` |
| `--canvas-topbar-height` | `4rem` |

### Colour

| Property | Light | Purpose |
| --- | --- | --- |
| `--canvas-bg` | `#ffffff` | Page background. |
| `--canvas-surface` | `#f8fafc` | Cards, panels, raised areas. |
| `--canvas-surface-strong` | `#f1f5f9` | Hover states, code blocks. |
| `--canvas-border` | `#e2e8f0` | Hairlines and outlines. |
| `--canvas-text` | `#0f172a` | Body text. |
| `--canvas-text-muted` | `#64748b` | Secondary text. |
| `--canvas-accent` | `#2563eb` | Primary accent. |
| `--canvas-accent-hover` | `#1d4ed8` | Accent, hovered. |
| `--canvas-accent-contrast` | `#ffffff` | Text on the accent. |
| `--canvas-accent-soft` | `#dbeafe` | Accent tint background. |
| `--canvas-success` | `#16a34a` | Success. |
| `--canvas-success-soft` | `#dcfce7` | Success tint. |
| `--canvas-warning` | `#d97706` | Warning. |
| `--canvas-warning-soft` | `#fef3c7` | Warning tint. |
| `--canvas-danger` | `#dc2626` | Danger. |
| `--canvas-danger-soft` | `#fee2e2` | Danger tint. |

Dark values are defined twice — once under `prefers-color-scheme: dark` and once
for the explicit opt-in selectors — so a host that forces a scheme is never
fighting the OS.

## Reference: the element base

These elements are styled without a class, **outside** any `data-ext` subtree.
The rules carry zero specificity (`:where()`), so any class overrides them.

| Elements | What the base gives them |
| --- | --- |
| `*`, `*::before`, `*::after` | `box-sizing: border-box` (applies everywhere, including subtrees). |
| `body` | Zero margin, `min-height: 100vh`, the inherited typography (family, size, line-height, weight, colour) and the page background. |
| `h1`–`h6` | Heading weight, tight line-height, bottom margin; `h1` scales with the viewport. |
| `p` | Bottom margin. |
| `a` | Accent colour, underlined, offset underline; accent-hover on hover. |
| `strong`, `b` | Bold weight. |
| `small` | Smaller, muted. |
| `code`, `kbd`, `samp` | Monospace, small, tinted background. |
| `pre` | Tinted, padded, scrollable block; nested `code` loses its own tint. |
| `blockquote` | Muted, with an inline-start rule. |
| `ul`, `ol`, `li` | Standard indentation and item spacing. |
| `hr` | A hairline. |
| `img`, `svg`, `video`, `canvas` | `max-width: 100%`, `height: auto`. |
| `table`, `th`, `td` | Full-width collapsed table with padded cells and a bottom hairline; `th` bold. |
| `button`, `input`, `select`, `textarea` | Inherit font and colour. |
| Text inputs, `select`, `textarea` | Full-width, bordered, rounded, on the page background. |
| Any focused control | A visible `:focus-visible` ring in the accent colour. |

## Reference: components

Every class below lives in `@layer canvas` and is **not** excluded from
`data-ext` subtrees.

### Layout

| Class | Effect |
| --- | --- |
| `.canvas-container` | Centres content at `--canvas-container` with inline padding. |
| `.canvas-stack` | Vertical flex column with `--canvas-space-4` gaps. |
| `.canvas-stack--lg` | The same, with `--canvas-space-6` gaps. |
| `.canvas-cluster` | Wrapping horizontal flex row, vertically centred. |
| `.canvas-cluster--between` | A cluster pushed apart at the ends. |
| `.canvas-grid` | Responsive auto-fit grid, `16rem` minimum. |
| `.canvas-grid--2` | The same, `20rem` minimum. |
| `.canvas-grid--3` | The same, `14rem` minimum. |
| `.canvas-hero` | Centred, generously padded page opening; centres a nested cluster. |
| `.canvas-divider` | A standalone hairline. |

### Typography helpers

| Class | Effect |
| --- | --- |
| `.canvas-title` | The page's main heading. |
| `.canvas-subtitle` | A lead paragraph under a title. |
| `.canvas-eyebrow` | A small, uppercase label above a title. |
| `.canvas-muted` | Secondary text colour. |

### Page scaffolding

| Class | Effect |
| --- | --- |
| `.canvas-page-header` | A title block and its actions, spread to the edges. |
| `.canvas-page-actions` | The action cluster for a page header. |

### Card

| Class | Effect |
| --- | --- |
| `.canvas-card` | Bordered, rounded surface. |
| `.canvas-card__header` | A card's header row, spread to the edges. |
| `.canvas-card__title` | The heading inside a header. |
| `.canvas-card__body` | The card's padded content area. |
| `.canvas-card__footer` | A tinted, bordered footer. |

### Button

| Class | Effect |
| --- | --- |
| `.canvas-btn` | The neutral button. |
| `.canvas-btn--primary` | Filled with the accent. |
| `.canvas-btn--ghost` | No background until hover. |
| `.canvas-btn--sm` | The compact size. |

`.canvas-btn` works on `<button>` and `<a>` alike: it removes the element base's
link underline, so a linked button looks like a button.

### Badge

`.canvas-badge` plus `--accent`, `--success`, `--warning`, `--danger`.

### Alert

`.canvas-alert` plus `--info`, `--success`, `--warning`, `--danger`. Each variant
tints the inline-start border.

### Table

`.canvas-table` — full width, collapsed, uppercase muted `thead`, row hover.

### Forms

`--canvas-*` tokens are not involved here beyond colour; the classes are:

| Class | Effect |
| --- | --- |
| `.canvas-field` | A vertical field group. |
| `.canvas-label` | A bold field label. |
| `.canvas-help` | Small muted help text. |
| `.canvas-input`, `.canvas-select`, `.canvas-textarea` | Bordered, rounded controls. |
| `.canvas-checkbox` | A sized checkbox using the accent colour. |

### Icon

`.canvas-icon` — a `1.25rem` square that inherits `currentColor`. Use it on
`<svg>` elements that reference the sprite.

## Reference: the admin shell

The admin shell's classes are part of the theme's chrome, not a vocabulary for
extension markup. They are listed here for completeness; treat them as internal.

`.canvas-admin`, `.canvas-admin__sidebar`, `.canvas-admin__brand`,
`.canvas-admin__brand-mark`, `.canvas-admin__brand-text`,
`.canvas-admin__brand-name`, `.canvas-admin__brand-meta`, `.canvas-admin__nav`,
`.canvas-nav-link` (and `.is-active`), `.canvas-admin__user`,
`.canvas-admin__avatar`, `.canvas-admin__user-name`, `.canvas-admin__main`,
`.canvas-admin__topbar`, `.canvas-admin__topbar-title`,
`.canvas-admin__topbar-actions`, `.canvas-admin__icon-btn`,
`.canvas-admin__content`, `.canvas-admin__footer`.

## See it live

With `APP_ENV=development`, the application serves the reference page at `/ui`.
It renders every element, component and token in this document — including the
`data-ext` split — so a change to the stylesheet shows up as a visible diff.

See [Icons](development/icons.md), [Assets](development/assets.md) and the two
author guides, [Use Canvas defaults](guides/use-canvas-defaults.md) and
[Ship your own design](guides/ship-your-own-design.md).
