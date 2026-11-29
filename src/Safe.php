<?php

namespace Piehost\SiteRuntime;

// Values that end up in attributes or CSS are re-checked here, even though Pie.host validates documents.
class Safe
{
    public static function color(mixed $value): ?string
    {
        return is_string($value) && preg_match('/^#[0-9a-fA-F]{6}$/', $value) ? strtolower($value) : null;
    }

    public static function href(mixed $value): ?string
    {
        if (! is_string($value) || $value === '' || strlen($value) > 500) {
            return null;
        }

        return preg_match('#^(https?://|mailto:|tel:|/(?!/)|\#)#i', $value) ? $value : null;
    }

    public static function link(mixed $link): ?array
    {
        $href = self::href($link['href'] ?? null);
        $label = trim((string) ($link['label'] ?? ''));

        return $href && $label !== '' ? ['href' => $href, 'label' => $label, 'external' => (bool) preg_match('#^https?://#i', $href)] : null;
    }

    // {src, alt, width, height, srcset: {width: url}}, https only.
    public static function image(mixed $image): ?array
    {
        if (! is_array($image) || ! is_string($image['src'] ?? null) || ! str_starts_with($image['src'], 'https://')) {
            return null;
        }

        $srcset = [];
        foreach ((array) ($image['srcset'] ?? []) as $width => $url) {
            if (is_string($url) && str_starts_with($url, 'https://') && (int) $width > 0) {
                $srcset[] = $url.' '.(int) $width.'w';
            }
        }

        return [
            'src' => $image['src'],
            'alt' => (string) ($image['alt'] ?? ''),
            'width' => (int) ($image['width'] ?? 0) ?: null,
            'height' => (int) ($image['height'] ?? 0) ?: null,
            'srcset' => implode(', ', $srcset),
        ];
    }

    // Paragraphs from plain text, blank lines split them.
    public static function paragraphs(mixed $text): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\n\s*\n/', (string) $text))));
    }
}
