<?php

return [
    // "single": one site, read from the mounted Secret. "shared": many free sites in one pod, picked by host.
    'mode' => env('PIE_SITE_MODE', 'single'),

    // Published document, a key of the app's k8s Secret mounted as a folder, updated in place on publish.
    'document_path' => env('PIE_SITE_DOCUMENT', '/pie/secrets/site-document'),

    // Local fallback when the Secret isn't mounted (development).
    'fallback_path' => storage_path('app/site-document.json'),

    // Shared with Pie.host, signs editor preview requests.
    'render_secret' => env('PIE_RENDER_SECRET'),

    // Pie.host, the on-site editor (/__pie/edit) signs in and loads its files through it.
    'editor_api' => rtrim((string) env('PIE_EDITOR_API', 'https://piehost.com'), '/'),

    'shared' => [
        'source_url' => env('PIE_SITE_SOURCE_URL', 'https://piehost.com/api/internal/piesite/document'),
        'source_secret' => env('PIE_SITE_SOURCE_SECRET'),
        'cache_path' => storage_path('app/pie-sites'),
        // Seconds before a cached document is checked again, about as long as a Secret update takes.
        'ttl' => (int) env('PIE_SITE_CACHE_TTL', 60),
        'timeout' => 3,
    ],
];
