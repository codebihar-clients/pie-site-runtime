<?php

return [
    // Published document, a key of the app's k8s Secret mounted as a folder, updated in place on publish.
    'document_path' => env('PIE_SITE_DOCUMENT', '/pie/secrets/site-document'),

    // Local fallback when the Secret isn't mounted (development).
    'fallback_path' => storage_path('app/site-document.json'),

    // Shared with Pie.host, signs editor preview requests.
    'render_secret' => env('PIE_RENDER_SECRET'),
];
