<?php

namespace Piehost\SiteRuntime;

// Shared mode: one pod serves many free sites, each document is fetched from Pie.host by host and cached on disk.
class SharedSource
{
    private static array $memory = [];

    public static function document(string $host): ?Document
    {
        $host = strtolower(trim(explode(':', $host)[0]));
        if (! preg_match('/^[a-z0-9.\-]{1,253}$/', $host)) {
            return null;
        }

        $dir = (string) config('site-runtime.shared.cache_path');
        $file = $dir.'/'.sha1($host).'.json';
        clearstatcache(true, $file);

        if (! is_file($file) || time() - filemtime($file) >= (int) config('site-runtime.shared.ttl')) {
            self::refresh($host, $file, $dir);
            clearstatcache(true, $file);
        }

        return is_file($file) ? self::read($file) : null;
    }

    // Keeps the cached copy when Pie.host can't be reached, so sites stay up through an outage.
    private static function refresh(string $host, string $file, string $dir): void
    {
        $url = (string) config('site-runtime.shared.source_url');
        $secret = (string) config('site-runtime.shared.source_secret');
        if ($url === '' || $secret === '') {
            return;
        }

        $cached = is_file($file) ? self::read($file) : null;
        $headers = ['X-Pie-Site-Secret: '.$secret, 'Accept: application/json'];
        if ($cached?->version() !== null) {
            $headers[] = 'If-None-Match: "v'.$cached->version().'"';
        }

        $context = stream_context_create(['http' => [
            'method' => 'GET',
            'header' => implode("\r\n", $headers),
            'timeout' => (float) config('site-runtime.shared.timeout'),
            'ignore_errors' => true,
        ]]);

        $body = @file_get_contents($url.'?host='.rawurlencode($host), false, $context);
        $status = isset($http_response_header[0]) && preg_match('/\s(\d{3})\s?/', $http_response_header[0], $m) ? (int) $m[1] : 0;

        if (! is_dir($dir)) {
            @mkdir($dir, 0775, true);
        }

        if ($status === 200 && is_array(json_decode((string) $body, true))) {
            $tmp = $file.'.'.getmypid().'.tmp';
            if (@file_put_contents($tmp, $body) !== false) {
                @rename($tmp, $file);
            }
        } elseif ($status === 404 || $status === 410) {
            @unlink($file);
        } elseif (is_file($file)) {
            // 304, or an error with a copy to fall back on: check again after the next ttl.
            @touch($file);
        }
    }

    private static function read(string $file): ?Document
    {
        $key = $file.':'.filemtime($file).':'.filesize($file);
        if (! array_key_exists($key, self::$memory)) {
            $data = json_decode((string) file_get_contents($file), true);
            self::$memory = [$key => is_array($data) ? new Document($data) : null] + array_slice(self::$memory, 0, 200, true);
        }

        return self::$memory[$key];
    }
}
