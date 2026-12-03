# pie-site-runtime

Renders a Pie.host site document (theme, navigation, pages made of sections) inside a Laravel app. Every Pie.host website requires it.

- Pages come from the published document at `/pie/secrets/site-document` (falls back to `storage/app/site-document.json` locally).
- Built-in sections live in `resources/sections/<type>/` (`section.json` schema plus `view.blade.php`). Add your own in your app's `resources/sections/<type>/`, a type with the same name overrides the built-in one.
- Your app's own routes always take priority over pages.
- `POST /__pie/render` renders an editor preview, signed with `PIE_RENDER_SECRET`.
- Shared mode (`PIE_SITE_MODE=shared`, Pie.host's free sites): one app serves many sites, each request's document is fetched by host from `PIE_SITE_SOURCE_URL` with `PIE_SITE_SOURCE_SECRET`, cached in `storage/app/pie-sites` for `PIE_SITE_CACHE_TTL` seconds (default 60) and served from cache while Pie.host is unreachable.

Licensed for use with Pie.host websites only.
