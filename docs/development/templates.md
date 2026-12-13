# Templates

Canvas templates are **plain HTML**. They contain no PHP and no code that runs
on the server. The kernel reads them, fills in values from the controller, and
writes the finished page.

The full attribute and layout rules live in the application docs:
`app/docs/theme-authoring.md` and `app/docs/theme-attributes.md`. This page is
the Canvas-specific view.

## Layouts and pages

```
templates/
├── home.html                  # a page fragment for the home page
├── error.html                 # a complete document, rendered without a layout
├── layouts/
│   ├── default.html           # the public page frame
│   └── admin.html             # the administration page frame
└── partials/
    ├── icons.html             # the inline SVG sprite
    └── admin/
        ├── topbar.html
        ├── drawer.html
        └── footer.html
```

- A **layout** is a complete document with holes marked by
  `data-webify-region`. Layouts are owned by the theme and listed in
  `theme.json`.
- A **page** is usually a fragment. It fills a layout hole with
  `data-webify-fill="..."`. A page rendered on its own (for example
  `error.html`) is a complete document.
- A **partial** is included with `<template data-webify-include="name">` and
  lives at `partials/name.html`.

## Layouts as declared

`theme.json` offers two layouts:

| Identifier | File                   | Template types                | Notes                        |
| ---------- | ---------------------- | ----------------------------- | ---------------------------- |
| `default`  | `layouts/default.html` | `page`, `home`                | The default layout.          |
| `admin`    | `layouts/admin.html`   | `dashboard`, `administration` | Requires `year` in the data. |

Both expose one region, `content`. `admin.html` also exposes a `document-head`
region for the page title and meta.

The admin layout owns the shell: it includes the `icons`, `admin/topbar`,
`admin/footer` and `admin/drawer` partials, links `assets/css/main.css`, and
loads `assets/js/main.js` as a module. It also writes `data-theme` on `<html>`
from `localStorage` before the stylesheet is read, which prevents a light/dark
flash. The public layout includes `icons` as well but loads no JavaScript.

## How values are written

Controllers pass plain data. Templates read it with `data-webify-*` attributes:

```html
<title data-webify-fill="document-head" data-webify-text="page.title">WebifyCMS</title>

<article class="canvas-card" data-webify-each="feature in features">
    <h2 data-webify-text="feature.title">Title</h2>
    <p data-webify-text="feature.body">Body</p>
</article>
```

Values are escaped by default. A page never runs PHP and never calls a helper.

## Assets

Static `assets/...` references in templates are rewritten to the published URL
for the package that owns the file. The import map is injected by the kernel;
templates do not print it themselves. See [assets](assets.md).

## Icons

The sprite is a partial, not a file: `<template data-webify-include="icons">`
inlines its `<symbol>` definitions into the document. Reference one with
`<use href="#icon-name">`. See [icons](icons.md).
