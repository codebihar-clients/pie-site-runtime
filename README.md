# pie-site-runtime

Renders a Pie.host site document (theme, navigation, pages made of sections) inside a Laravel app. Every Pie.host website requires it.

- Pages come from the published document at `/pie/secrets/site-document` (falls back to `storage/app/site-document.json` locally).
- Built-in sections live in `resources/sections/<type>/` (`section.json` schema plus `view.blade.php`). Add your own in your app's `resources/sections/<type>/`, a type with the same name overrides the built-in one.
- Custom section types (1.4.0) live in the document's `custom_types`: an HTML template filled through `pie-text`, `pie-link`, `pie-href`, `pie-src`, `pie-bg`, `pie-if`, `pie-if-not` and `pie-each="items"` attributes, CSS scoped to the section, and element styles keyed by `data-el` id. `src/Template.php` holds the allowlist and is re-applied at render (Pie.host keeps a copy, change both), `src/CustomSection.php` renders them.
- Your app's own routes always take priority over pages.
- `POST /__pie/render` renders an editor preview, signed with `PIE_RENDER_SECRET`.
- `GET /__pie/edit` is the on-site editor shell. It swaps the one-time `#code` from the Pie.host dashboard for an edit session (`PIE_EDITOR_API`, default https://piehost.com) and loads the editor from PieCDN. Previews render with editing markers: mark editable elements in a section view with `@pieField('props.heading')` or `@pieField("items.$i.title")` (paths relative to the section), always with a space or quote before the `@`. Only elements whose content is the plain value are edited inline, the rest open in the side panel.
- `GET /__pie/owner?site=<uuid>` (the dashboard's Visit website link) and opening the editor remember the owner's browser in `localStorage`, pages then show a floating Edit website button there that goes to Pie.host's `/app/v4/piesite/<uuid>/customize`, which checks ownership. Visitors get a few hundred bytes of inline script and no extra request.
- Shared mode (`PIE_SITE_MODE=shared`, Pie.host's free sites): one app serves many sites, each request's document is fetched by host from `PIE_SITE_SOURCE_URL` with `PIE_SITE_SOURCE_SECRET`, cached in `storage/app/pie-sites` for `PIE_SITE_CACHE_TTL` seconds (default 60) and served from cache while Pie.host is unreachable.

Licensed for use with Pie.host websites only.
