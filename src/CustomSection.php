<?php

namespace Piehost\SiteRuntime;

use DOMDocument;
use DOMElement;

// Renders a custom section type: its template is re-cleaned by Template, then pie-* directives are filled from the section.
final class CustomSection
{
    private static array $cleaned = [];

    public static function fields(array $type): array
    {
        $kinds = fn ($props) => array_column(array_filter((array) $props, 'is_array'), 'kind', 'key');

        return [
            'props' => $kinds($type['props'] ?? []),
            'items' => isset($type['items']) ? $kinds($type['items']['props'] ?? []) : null,
        ];
    }

    // [html, css, style attribute for the wrapper]
    public static function render(array $type, array $section): array
    {
        $id = (string) ($type['type'] ?? '');
        $fields = self::fields($type);
        $key = md5($id."\0".($type['html'] ?? '')."\0".json_encode($fields));
        self::$cleaned[$key] ??= Template::html((string) ($type['html'] ?? ''), $fields);
        [$clean, , $elementIds] = self::$cleaned[$key];
        if (count(self::$cleaned) > 200) {
            self::$cleaned = [];
        }

        [$dom, $root] = Template::parse($clean);
        $props = is_array($section['props'] ?? null) ? $section['props'] : [];
        $items = array_values(array_filter($section['items'] ?? [], 'is_array'));
        self::fill($root, $props, $fields['props'], 'props.', $items, $fields['items'] ?? []);

        [$styles] = Template::styles($type['styles'] ?? [], $elementIds);
        $css = Template::scopedCss((string) ($type['css'] ?? ''), $id).Template::styleCss($styles, $id);

        return [Template::inner($dom, $root), $css, self::colorVars($props, $fields['props'])];
    }

    public static function colorVars(array $values, array $kinds): string
    {
        $vars = [];
        foreach ($kinds as $key => $kind) {
            $color = $kind === 'color' ? Safe::color($values[$key] ?? null) : null;
            if ($color && preg_match('/^[a-z0-9_]{1,40}$/', (string) $key)) {
                $vars[] = '--p-'.str_replace('_', '-', $key).':'.$color;
            }
        }

        return implode(';', $vars);
    }

    private static function fill(DOMElement $node, array $values, array $kinds, string $prefix, array $items = [], array $itemKinds = []): void
    {
        foreach (iterator_to_array($node->childNodes) as $el) {
            if (! $el instanceof DOMElement) {
                continue;
            }

            if ($el->hasAttribute('pie-each')) {
                $el->removeAttribute('pie-each');
                foreach ($items as $i => $item) {
                    $copy = $el->cloneNode(true);
                    $vars = self::colorVars($item, $itemKinds);
                    if ($vars) {
                        $copy->setAttribute('style', $vars);
                    }
                    if (Edit::on()) {
                        $copy->setAttribute('data-pie-item', (string) $i);
                    }
                    $node->insertBefore($copy, $el);
                    if (self::apply($copy, $item, $itemKinds, "items.{$i}.")) {
                        self::fill($copy, $item, $itemKinds, "items.{$i}.");
                    }
                }
                $node->removeChild($el);

                continue;
            }

            if (self::apply($el, $values, $kinds, $prefix)) {
                self::fill($el, $values, $kinds, $prefix, $items, $itemKinds);
            }
        }
    }

    // Applies one element's directives, false when the element was removed.
    private static function apply(DOMElement $el, array $values, array $kinds, string $prefix): bool
    {
        $doc = $el->ownerDocument;
        $value = fn (string $attr) => $values[trim($el->getAttribute($attr))] ?? null;
        $empty = fn ($v) => $v === null || $v === '' || $v === false || $v === [] || (is_array($v) && ! array_filter($v, fn ($x) => $x !== '' && $x !== null));

        foreach (['pie-if' => false, 'pie-if-not' => true] as $attr => $negate) {
            if ($el->hasAttribute($attr)) {
                $hide = $empty($value($attr)) !== $negate;
                $el->removeAttribute($attr);
                if ($hide) {
                    $el->parentNode->removeChild($el);

                    return false;
                }
            }
        }

        if ($el->hasAttribute('pie-text')) {
            $key = trim($el->getAttribute('pie-text'));
            $el->removeAttribute('pie-text');
            $text = $values[$key] ?? '';
            if (($kinds[$key] ?? null) === 'select' && is_array($text)) {
                $text = '';
            }
            self::setText($doc, $el, (string) (is_scalar($text) ? $text : ''), ($kinds[$key] ?? null) === 'textarea');
            self::mark($el, $prefix.$key);
        }

        if ($el->hasAttribute('pie-link')) {
            $key = trim($el->getAttribute('pie-link'));
            $el->removeAttribute('pie-link');
            $link = Safe::link($values[$key] ?? null);
            if (! $link) {
                $el->parentNode->removeChild($el);

                return false;
            }
            $el->setAttribute('href', $link['href']);
            if ($link['external']) {
                $el->setAttribute('target', '_blank');
                $el->setAttribute('rel', 'noopener noreferrer');
            }
            $hasElements = false;
            foreach ($el->childNodes as $child) {
                $hasElements = $hasElements || $child instanceof DOMElement;
            }
            if (! $hasElements) {
                self::setText($doc, $el, $link['label'], false);
            }
            self::mark($el, $prefix.$key);
        }

        if ($el->hasAttribute('pie-href')) {
            $key = trim($el->getAttribute('pie-href'));
            $el->removeAttribute('pie-href');
            $raw = trim((string) (is_scalar($values[$key] ?? null) ? $values[$key] : ''));
            $href = ($kinds[$key] ?? null) === 'email' ? (filter_var($raw, FILTER_VALIDATE_EMAIL) ? 'mailto:'.$raw : null) : Safe::href($raw);
            if ($href === null || ! Template::safeHref($href)) {
                $el->removeAttribute('href');
            } else {
                $el->setAttribute('href', $href);
            }
        }

        if ($el->hasAttribute('pie-src')) {
            $key = trim($el->getAttribute('pie-src'));
            $el->removeAttribute('pie-src');
            $image = Safe::image($values[$key] ?? null);
            if (! $image || ! self::cssSafeUrl($image['src'])) {
                if (Edit::on()) {
                    $el->setAttribute('data-pie-empty', '1');
                    self::mark($el, $prefix.$key);

                    return true;
                }
                $el->parentNode->removeChild($el);

                return false;
            }
            $el->setAttribute('src', $image['src']);
            $el->setAttribute('alt', $image['alt']);
            $el->setAttribute('loading', 'lazy');
            foreach (['width', 'height'] as $dim) {
                if ($image[$dim]) {
                    $el->setAttribute($dim, (string) $image[$dim]);
                }
            }
            if ($image['srcset'] !== '') {
                $el->setAttribute('srcset', $image['srcset']);
            }
            self::mark($el, $prefix.$key);
        }

        if ($el->hasAttribute('pie-bg')) {
            $key = trim($el->getAttribute('pie-bg'));
            $el->removeAttribute('pie-bg');
            $image = Safe::image($values[$key] ?? null);
            if ($image && self::cssSafeUrl($image['src'])) {
                $style = trim($el->getAttribute('style'));
                $el->setAttribute('style', ($style !== '' ? $style.';' : '')."background-image:url('{$image['src']}')");
            }
            self::mark($el, $prefix.$key);
        }

        return true;
    }

    private static function cssSafeUrl(string $url): bool
    {
        return (bool) preg_match('#^https://[A-Za-z0-9._~:/?\#\[\]@!$&*+,;=%-]+$#', $url) && ! preg_match('/[\'"()\\\\]/', $url);
    }

    private static function setText(DOMDocument $doc, DOMElement $el, string $text, bool $lines): void
    {
        while ($el->firstChild) {
            $el->removeChild($el->firstChild);
        }
        $parts = $lines ? preg_split('/\r\n|\r|\n/', $text) : [$text];
        foreach ($parts as $i => $part) {
            if ($i > 0) {
                $el->appendChild($doc->createElement('br'));
            }
            $el->appendChild($doc->createTextNode($part));
        }
    }

    private static function mark(DOMElement $el, string $path): void
    {
        if (Edit::on() && preg_match('/^[A-Za-z0-9_.-]{1,120}$/', $path)) {
            $el->setAttribute('data-pie-field', $path);
        }
    }
}
