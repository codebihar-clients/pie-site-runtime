# pie-site-runtime

Renders a Pie.host site document (theme, navigation, pages made of sections) inside a Laravel app. Every Pie.host website requires it.

- Pages come from the published document at `/pie/secrets/site-document` (falls back to `storage/app/site-document.json` locally).
- Built-in sections live in `resources/sections/<type>/` (`section.json` schema plus `view.blade.php`). Add your own in your app's `resources/sections/<type>/`, a type with the same name overrides the built-in one.
- Your app's own routes always take priority over pages.
- `POST /__pie/render` renders an editor preview, signed with `PIE_RENDER_SECRET`.

Licensed for use with Pie.host websites only.
