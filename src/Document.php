<?php

namespace Piehost\SiteRuntime;

// A site document: theme, nav, footer and pages made of sections.
class Document
{
    private static ?array $cache = null;

    private static ?string $cacheKey = null;

    public function __construct(public readonly array $data) {}

    // The document this request should render: by host in shared mode, the mounted one otherwise.
    public static function forHost(string $host): ?self
    {
        return config('site-runtime.mode') === 'shared' ? SharedSource::document($host) : self::published();
    }

    // Published document, re-read only when the mounted file changes.
    public static function published(): ?self
    {
        $path = self::path();
        if (! $path) {
            return null;
        }

        clearstatcache(true, $path);
        $key = $path.':'.filemtime($path).':'.filesize($path);
        if ($key !== self::$cacheKey) {
            $data = json_decode((string) file_get_contents($path), true);
            self::$cache = is_array($data) ? $data : null;
            self::$cacheKey = $key;
        }

        return self::$cache ? new self(self::$cache) : null;
    }

    private static function path(): ?string
    {
        foreach ([config('site-runtime.document_path'), config('site-runtime.fallback_path')] as $path) {
            if ($path && is_file($path) && is_readable($path)) {
                return $path;
            }
        }

        return null;
    }

    public function page(string $slug): ?array
    {
        $slug = '/'.trim($slug, '/');
        foreach ($this->data['pages'] ?? [] as $page) {
            if ('/'.trim((string) ($page['slug'] ?? ''), '/') === $slug) {
                return $page;
            }
        }

        return null;
    }

    public function version(): ?int
    {
        return isset($this->data['meta']['version']) ? (int) $this->data['meta']['version'] : null;
    }

    public function get(string $key, mixed $default = null): mixed
    {
        return data_get($this->data, $key, $default);
    }
}
