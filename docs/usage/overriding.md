# Overriding Canvas

The application or an extension can supply a template in place of one of
Canvas'. Resolution is a single ordered ladder.

## The resolution ladder

A view or partial is resolved against the template directories in this order,
highest priority first:

1. the application (`app/templates/`),
2. the active theme,
3. the default theme (Canvas),
4. the configured extensions, in configuration order.

The first file that exists wins. A leading `/` is noise and is stripped, so
`/home` and `home` resolve the same way.

## Overriding a template

Place a file at the same relative path in a source above the one that supplies
it today:

- to override from the **application**, put it in `app/templates/` (always wins);
- to override from the **active theme**, ship the same relative path in that
  theme.

Assets do not follow templates. `assets/...` references in a template are
rewritten against the package that owns that template file, and publishing
follows the asset ladder (application → active theme → default theme →
extensions, first owner wins).

## Layouts

Layouts are owned by the active theme and declared in its `theme.json`. A page
selects a layout by identifier (or uses the theme default). Layouts are not
resolved through the application/extension template ladder.
