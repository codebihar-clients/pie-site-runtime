<?php

namespace Piehost\SiteRuntime;

use DOMDocument;
use DOMElement;
use DOMNode;

// Rules for custom section types (HTML template with pie-* directives, CSS, element styles).
// Framework-free: the website keeps a copy as App\Http\Helpers\SiteTemplate, change both together.
final class Template
{
    public const MAX_HTML = 30000;

    public const MAX_CSS = 20000;

    public const MAX_ELEMENTS = 400;

    public const TAGS = [
        'div', 'section', 'article', 'header', 'footer', 'nav', 'aside', 'main', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6',
        'p', 'span', 'strong', 'em', 'b', 'i', 'u', 's', 'small', 'mark', 'sup', 'sub', 'br', 'hr', 'ul', 'ol', 'li',
        'dl', 'dt', 'dd', 'blockquote', 'figure', 'figcaption', 'img', 'a', 'button', 'details', 'summary', 'table',
        'thead', 'tbody', 'tfoot', 'tr', 'th', 'td', 'caption', 'time', 'address', 'picture', 'abbr', 'cite', 'q',
    ];

    public const SVG_TAGS = ['svg', 'path', 'circle', 'rect', 'line', 'polyline', 'polygon', 'g', 'ellipse'];

    // Removed with a clear error rather than unwrapped, they can run code, load pages or send data.
    public const BLOCKED_TAGS = ['script', 'style', 'iframe', 'object', 'embed', 'form', 'input', 'textarea', 'select', 'option', 'link', 'meta', 'base', 'frame', 'frameset', 'noscript', 'template', 'video', 'audio', 'source', 'canvas', 'math', 'foreignobject', 'use', 'image', 'animate', 'set'];

    public const GLOBAL_ATTRS = ['class', 'role', 'title', 'lang', 'dir', 'hidden', 'data-el'];

    public const TAG_ATTRS = [
        'a' => ['href', 'target', 'rel'],
        'img' => ['alt', 'width', 'height', 'loading'],
        'details' => ['open'],
        'td' => ['colspan', 'rowspan'],
        'th' => ['colspan', 'rowspan', 'scope'],
        'ol' => ['start', 'reversed'],
        'li' => ['value'],
        'time' => ['datetime'],
        'button' => ['type'],
    ];

    public const SVG_ATTRS = [
        'viewbox', 'fill', 'stroke', 'stroke-width', 'stroke-linecap', 'stroke-linejoin', 'stroke-dasharray', 'stroke-opacity',
        'fill-opacity', 'fill-rule', 'clip-rule', 'd', 'cx', 'cy', 'r', 'rx', 'ry', 'x', 'y', 'x1', 'y1', 'x2', 'y2',
        'width', 'height', 'points', 'transform', 'opacity', 'xmlns', 'preserveaspectratio', 'aria-hidden', 'focusable',
    ];

    // Directive => field kinds it accepts, keys are props or, inside pie-each, item fields.
    public const DIRECTIVES = [
        'pie-text' => ['text', 'textarea', 'email', 'url', 'select'],
        'pie-link' => ['link'],
        'pie-href' => ['url', 'email'],
        'pie-src' => ['image'],
        'pie-bg' => ['image'],
        'pie-if' => null,
        'pie-if-not' => null,
        'pie-each' => null,
    ];

    // Element styles set from the editor's style panel, rendered by styleCss(), never free-form.
    public const COLORS = [
        'primary' => 'var(--t-accent)', 'on-primary' => 'var(--t-on-accent)', 'text' => 'var(--t-fg)', 'muted' => 'var(--t-muted)',
        'background' => 'var(--t-bg)', 'surface' => 'var(--t-card)', 'line' => 'var(--t-line)', 'soft' => 'var(--t-soft)',
        'transparent' => 'transparent',
    ];

    public const FONT_SIZES = [
        'xs' => '12px', 'sm' => '14px', 'base' => '16px', 'lg' => '18px', 'xl' => '20px', '2xl' => '24px', '3xl' => '30px',
        '4xl' => 'clamp(30px,3.6vw,40px)', '5xl' => 'clamp(34px,4.8vw,52px)', '6xl' => 'clamp(40px,6.5vw,72px)', '7xl' => 'clamp(46px,8.5vw,96px)',
    ];

    public const SPACING = ['0' => '0', '1' => '4px', '2' => '8px', '3' => '12px', '4' => '16px', '6' => '24px', '8' => '32px', '12' => '48px', '16' => '64px', '24' => '96px'];

    public const RADII = ['none' => '0', 'sm' => '6px', 'md' => '12px', 'lg' => '22px', 'full' => '999px', 'theme' => 'var(--pie-radius)'];

    public const STYLE_KEYS = [
        'color' => 'color', 'background' => 'color', 'font_size' => 'font_size', 'font_weight' => ['400', '500', '600', '700', '800'],
        'text_align' => ['left', 'center', 'right'], 'padding_x' => 'spacing', 'padding_y' => 'spacing', 'margin_top' => 'spacing',
        'margin_bottom' => 'spacing', 'gap' => 'spacing', 'radius' => 'radius', 'border' => ['none', 'line', 'accent'],
        'hide_mobile' => 'bool', 'hide_desktop' => 'bool',
    ];

    private const CSS_BANNED = ['<', '\\', '@import', 'url(', 'expression(', 'javascript:', 'behavior', '-moz-binding', '@font-face', '@charset', '@namespace', '@page', '@layer', '@property', '@container', 'image-set', 'image('];

    private const ELEMENT_ID = '/^e[0-9]{1,4}$/';

    /**
     * Cleans a template against the allowlist and gives every element a stable data-el id.
     *
     * @param  array{props: array<string, string>, items: ?array<string, string>}  $fields  key => kind
     * @return array{0: string, 1: list<string>, 2: list<string>} html, errors, element ids
     */
    public static function html(string $html, array $fields): array
    {
        $errors = [];
        if (strlen($html) > self::MAX_HTML) {
            return ['', ['The HTML is over '.self::MAX_HTML.' characters, split it into smaller sections.'], []];
        }

        [$dom, $root] = self::parse($html);
        $state = (object) ['errors' => [], 'ids' => [], 'count' => 0, 'next' => 1, 'eachUsed' => false];
        self::collectIds($root, $state);
        self::cleanChildren($root, $fields, false, false, $state);

        if ($state->count > self::MAX_ELEMENTS) {
            $state->errors[] = 'The HTML has more than '.self::MAX_ELEMENTS.' elements, split it into smaller sections.';
        }
        if (! empty($fields['items']) && ! $state->eachUsed) {
            $state->errors[] = 'This section has repeated items, mark the element to repeat with pie-each="items".';
        }

        $ids = [];
        foreach ($root->getElementsByTagName('*') as $el) {
            $ids[] = $el->getAttribute('data-el');
        }

        return [self::inner($dom, $root), array_values(array_unique($state->errors)), array_values(array_filter($ids))];
    }

    // Validates CSS, returns [css, errors]. The CSS is stored as written and scoped at render.
    public static function css(string $css): array
    {
        if (strlen($css) > self::MAX_CSS) {
            return ['', ['The CSS is over '.self::MAX_CSS.' characters.']];
        }

        $errors = [];
        self::cssTree($css, $errors);

        return [$errors ? '' : trim($css), $errors];
    }

    // CSS for one custom type, every selector inside .pie-<type>, keyframes renamed. Empty when invalid.
    public static function scopedCss(string $css, string $type): string
    {
        $errors = [];
        $tree = self::cssTree($css, $errors);
        if ($errors || ! preg_match('/^c-[a-z0-9]{4,12}$/', $type)) {
            return '';
        }

        $frames = [];
        array_walk_recursive($tree, function ($value, $key) use (&$frames) {
            if ($key === 'keyframes') {
                $frames[] = $value;
            }
        });

        return self::serialize($tree, '.pie-'.$type, $type, $frames);
    }

    /**
     * @param  array<string, array<string, mixed>>  $styles  element id => style keys
     * @return array{0: array, 1: list<string>}
     */
    public static function styles(mixed $styles, array $elementIds): array
    {
        $clean = [];
        $errors = [];
        foreach (is_array($styles) ? $styles : [] as $el => $values) {
            if (! is_string($el) || ! preg_match(self::ELEMENT_ID, $el) || ! in_array($el, $elementIds, true) || ! is_array($values)) {
                continue;
            }
            foreach ($values as $key => $value) {
                $rule = self::STYLE_KEYS[$key] ?? null;
                $ok = match (true) {
                    $rule === null, $value === null, $value === '' => false,
                    $rule === 'color' => is_string($value) && (isset(self::COLORS[$value]) || preg_match('/^#[0-9a-f]{6}$/i', $value)),
                    $rule === 'font_size' => isset(self::FONT_SIZES[$value]),
                    $rule === 'spacing' => isset(self::SPACING[(string) $value]),
                    $rule === 'radius' => isset(self::RADII[$value]),
                    $rule === 'bool' => is_bool($value),
                    default => in_array((string) $value, $rule, true),
                };
                if ($ok) {
                    $clean[$el][$key] = is_string($value) && str_starts_with($value, '#') ? strtolower($value) : ($rule === 'bool' ? $value : (string) $value);
                } elseif ($rule !== null && $value !== null && $value !== '') {
                    $errors[] = "Style {$key} has an unknown value.";
                }
            }
        }

        return [$clean, array_values(array_unique($errors))];
    }

    public static function styleCss(array $styles, string $type): string
    {
        if (! preg_match('/^c-[a-z0-9]{4,12}$/', $type)) {
            return '';
        }

        [$styles] = self::styles($styles, array_keys($styles));
        $css = '';
        foreach ($styles as $el => $values) {
            $sel = '.pie-'.$type.' [data-el="'.$el.'"][data-el="'.$el.'"]';
            $decls = [];
            foreach ($values as $key => $value) {
                $color = fn ($v) => self::COLORS[$v] ?? $v;
                $space = fn ($v) => self::SPACING[$v];
                array_push($decls, ...match ($key) {
                    'color' => ['color:'.$color($value)],
                    'background' => ['background:'.$color($value)],
                    'font_size' => ['font-size:'.self::FONT_SIZES[$value]],
                    'font_weight' => ['font-weight:'.$value],
                    'text_align' => ['text-align:'.$value],
                    'padding_x' => ['padding-left:'.$space($value), 'padding-right:'.$space($value)],
                    'padding_y' => ['padding-top:'.$space($value), 'padding-bottom:'.$space($value)],
                    'margin_top' => ['margin-top:'.$space($value)],
                    'margin_bottom' => ['margin-bottom:'.$space($value)],
                    'gap' => ['gap:'.$space($value)],
                    'radius' => ['border-radius:'.self::RADII[$value]],
                    'border' => [$value === 'none' ? 'border:0' : 'border:1px solid '.($value === 'accent' ? 'var(--t-accent)' : 'var(--t-line)')],
                    default => [],
                });
            }
            if ($decls) {
                $css .= $sel.'{'.implode(';', $decls).'}';
            }
            if (! empty($values['hide_mobile'])) {
                $css .= '@media (max-width:767px){'.$sel.'{display:none}}';
            }
            if (! empty($values['hide_desktop'])) {
                $css .= '@media (min-width:768px){'.$sel.'{display:none}}';
            }
        }

        return $css;
    }

    public static function safeHref(string $href): bool
    {
        if ($href === '' || strlen($href) > 500) {
            return false;
        }

        return (bool) preg_match('#^https?://[^\s"\'<>]+$#i', $href)
            || (bool) preg_match('#^/(?!/)[A-Za-z0-9/_\-.\#?=&%]*$#', $href)
            || (bool) preg_match('/^#[A-Za-z0-9_-]{1,60}$/', $href)
            || (str_starts_with($href, 'mailto:') && filter_var(substr($href, 7), FILTER_VALIDATE_EMAIL))
            || (bool) preg_match('/^tel:\+?[0-9 ()-]{3,30}$/', $href);
    }

    /** @return array{0: DOMDocument, 1: DOMElement} */
    public static function parse(string $html): array
    {
        $dom = new DOMDocument;
        $previous = libxml_use_internal_errors(true);
        $dom->loadHTML('<!DOCTYPE html><html><head><meta charset="utf-8"></head><body><div id="pie-template-root">'.$html.'</div></body></html>', LIBXML_NONET | LIBXML_COMPACT);
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        return [$dom, $dom->getElementById('pie-template-root')];
    }

    public static function inner(DOMDocument $dom, DOMNode $node): string
    {
        $html = '';
        foreach ($node->childNodes as $child) {
            $html .= $dom->saveHTML($child);
        }

        return $html;
    }

    private static function collectIds(DOMNode $node, object $state): void
    {
        foreach ($node->childNodes as $child) {
            if ($child instanceof DOMElement) {
                $id = $child->getAttribute('data-el');
                if ($id !== '' && preg_match(self::ELEMENT_ID, $id) && ! isset($state->ids[$id])) {
                    $state->ids[$id] = true;
                    $state->next = max($state->next, (int) substr($id, 1) + 1);
                } else {
                    $child->removeAttribute('data-el');
                }
                self::collectIds($child, $state);
            }
        }
    }

    private static function cleanChildren(DOMNode $node, array $fields, bool $inEach, bool $inSvg, object $state): void
    {
        foreach (iterator_to_array($node->childNodes) as $child) {
            if ($child instanceof DOMElement) {
                self::cleanElement($child, $fields, $inEach, $inSvg, $state);
            } elseif ($child->nodeType !== XML_TEXT_NODE) {
                $node->removeChild($child);
            }
        }
    }

    private static function cleanElement(DOMElement $el, array $fields, bool $inEach, bool $inSvg, object $state): void
    {
        $tag = strtolower($el->localName ?? $el->nodeName);
        $svg = $inSvg || $tag === 'svg';
        $allowed = $svg ? in_array($tag, self::SVG_TAGS, true) : in_array($tag, self::TAGS, true);

        if (! $allowed) {
            $state->errors[] = in_array($tag, self::BLOCKED_TAGS, true)
                ? "<{$tag}> isn't allowed in a section."
                : "<{$tag}> isn't supported, use a common HTML tag instead.";
            $el->parentNode->removeChild($el);

            return;
        }

        $state->count++;
        // Directives on the repeated element itself read the item, like the ones inside it.
        $repeats = ! $inEach && ! empty($fields['items']) && trim($el->getAttribute('pie-each')) === 'items';
        $scope = $inEach || $repeats ? ($fields['items'] ?? []) : ($fields['props'] ?? []);
        $each = false;

        foreach (iterator_to_array($el->attributes) as $attr) {
            $name = strtolower($attr->name);
            $value = trim($attr->value);

            if (str_starts_with($name, 'on') || $name === 'style' || $name === 'id' || $name === 'src' || $name === 'srcset') {
                $state->errors[] = match ($name) {
                    'style' => 'Inline style attributes aren\'t allowed, put the styles in the CSS.',
                    'id' => 'id attributes aren\'t allowed, use classes.',
                    'src', 'srcset' => 'Images take their address from an image field: <img pie-src="image">.',
                    default => "{$name} attributes aren't allowed, sections can't run scripts.",
                };
                $el->removeAttribute($attr->name);

                continue;
            }

            if (array_key_exists($name, self::DIRECTIVES)) {
                $error = self::checkDirective($name, $value, $tag, $scope, $fields, $inEach);
                if ($error) {
                    $state->errors[] = $error;
                    $el->removeAttribute($attr->name);
                } elseif ($name === 'pie-each') {
                    $each = true;
                    $state->eachUsed = true;
                }

                continue;
            }

            $ok = in_array($name, self::GLOBAL_ATTRS, true)
                || str_starts_with($name, 'aria-')
                || in_array($name, self::TAG_ATTRS[$tag] ?? [], true)
                || ($svg && in_array($name, self::SVG_ATTRS, true));

            $ok = $ok && match ($name) {
                'href' => self::safeHref($value),
                'target' => $value === '_blank',
                'rel' => $value === 'noopener noreferrer',
                'type' => $value === 'button',
                default => ! preg_match('/url\s*\(|javascript:|expression\s*\(/i', $value),
            };

            if (! $ok) {
                if (! in_array($name, ['data-el', 'rel'], true)) {
                    $state->errors[] = "The {$name} attribute isn't allowed on <{$tag}>.";
                }
                $el->removeAttribute($attr->name);
            }
        }

        if ($tag === 'img' && ! $el->hasAttribute('pie-src')) {
            $state->errors[] = 'Every <img> needs an image field: <img pie-src="image">.';
        }
        if ($tag === 'a' && $el->getAttribute('target') === '_blank') {
            $el->setAttribute('rel', 'noopener noreferrer');
        }

        if (! $el->hasAttribute('data-el')) {
            while (isset($state->ids['e'.$state->next])) {
                $state->next++;
            }
            $el->setAttribute('data-el', 'e'.$state->next);
            $state->ids['e'.$state->next] = true;
        }

        self::cleanChildren($el, $fields, $inEach || $each, $svg, $state);
    }

    private static function checkDirective(string $name, string $key, string $tag, array $scope, array $fields, bool $inEach): ?string
    {
        if ($name === 'pie-each') {
            return match (true) {
                $key !== 'items' => 'pie-each only takes "items".',
                empty($fields['items']) => 'pie-each needs the section type to have repeated items.',
                $inEach => 'pie-each can\'t be inside another pie-each.',
                default => null,
            };
        }

        $kind = $scope[$key] ?? null;
        if ($kind === null) {
            return "{$name}=\"{$key}\" doesn't match a field".($inEach ? ' of the repeated items.' : ' of this section.');
        }

        $kinds = self::DIRECTIVES[$name];
        if ($kinds !== null && ! in_array($kind, $kinds, true)) {
            return "{$name} can't use the {$kind} field {$key}.";
        }
        if ($name === 'pie-src' && $tag !== 'img') {
            return 'pie-src only goes on <img>, use pie-bg for background images.';
        }
        if (in_array($name, ['pie-link', 'pie-href'], true) && $tag !== 'a') {
            return "{$name} only goes on <a>.";
        }

        return null;
    }

    // [['rule', selectors, decls] | ['at', name, prelude, children] | ['keyframes' => name, 'frames' => [...]]]
    private static function cssTree(string $css, array &$errors): array
    {
        $css = preg_replace('#/\*.*?\*/#s', '', $css) ?? '';
        foreach (self::CSS_BANNED as $banned) {
            if (stripos($css, $banned) !== false) {
                $errors[] = match ($banned) {
                    'url(', 'image-set', 'image(' => 'CSS can\'t load images, use an image field with pie-src or pie-bg.',
                    '<' => 'The CSS can\'t contain <.',
                    '\\' => 'Backslash escapes aren\'t allowed in CSS.',
                    default => "{$banned} isn't allowed in CSS.",
                };
            }
        }
        if ($errors) {
            return [];
        }

        $i = 0;
        $tree = self::cssBlock($css, $i, 0, false, $errors);
        if ($i < strlen($css)) {
            $errors[] = 'The CSS has an extra }.';
        }

        return $errors ? [] : $tree;
    }

    private static function cssBlock(string $css, int &$i, int $depth, bool $frames, array &$errors): array
    {
        $nodes = [];
        $len = strlen($css);

        while ($i < $len) {
            while ($i < $len && ctype_space($css[$i])) {
                $i++;
            }
            if ($i >= $len || $css[$i] === '}') {
                return $nodes;
            }

            $open = self::nextChar($css, $i, ['{', ';', '}']);
            if ($open === null || $css[$open] !== '{') {
                $errors[] = 'The CSS has a rule without { }.';
                $i = $len;

                return $nodes;
            }

            $prelude = trim(substr($css, $i, $open - $i));
            $i = $open + 1;

            if (! $frames && str_starts_with($prelude, '@')) {
                if (! preg_match('/^@(media|supports|keyframes|-webkit-keyframes)\b\s*(.*)$/is', $prelude, $m)) {
                    $errors[] = 'Only @media, @supports and @keyframes are allowed in CSS.';
                    $i = $len;

                    return $nodes;
                }
                $at = strtolower($m[1]);
                $arg = trim($m[2]);
                if ($depth >= 2) {
                    $errors[] = 'The CSS nests @media or @supports too deeply.';
                }

                if (str_ends_with($at, 'keyframes')) {
                    if (! preg_match('/^[a-z][a-z0-9-]{0,40}$/i', $arg)) {
                        $errors[] = 'Keyframe names use letters, digits and dashes.';
                    }
                    $nodes[] = ['keyframes' => $arg, 'frames' => self::cssBlock($css, $i, $depth + 1, true, $errors)];
                } else {
                    if (! preg_match('/^[a-z0-9 ():,.%\-]{1,200}$/i', $arg)) {
                        $errors[] = "The @{$at} condition has characters that aren't allowed.";
                    }
                    $nodes[] = ['at', $at, $arg, self::cssBlock($css, $i, $depth + 1, false, $errors)];
                }
                if (($css[$i] ?? '') !== '}') {
                    $errors[] = "An @{$at} block is missing its closing }.";

                    return $nodes;
                }
                $i++;

                continue;
            }

            $close = strpos($css, '}', $i);
            $nested = strpos($css, '{', $i);
            if ($close === false || ($nested !== false && $nested < $close)) {
                $errors[] = 'A CSS rule is missing its closing } (nesting rules isn\'t supported).';
                $i = $len;

                return $nodes;
            }

            $selectors = array_values(array_filter(array_map('trim', explode(',', $prelude)), 'strlen'));
            if (! $selectors || strlen($prelude) > 500) {
                $errors[] = 'A CSS rule has no selector.';
            }
            foreach ($selectors as $selector) {
                if (preg_match('/^:scope\s*[~+]/i', $selector)) {
                    $errors[] = 'CSS can only style this section, not the sections next to it.';
                }
            }

            $decls = [];
            foreach (explode(';', substr($css, $i, $close - $i)) as $decl) {
                if (trim($decl) === '') {
                    continue;
                }
                [$prop, $value] = array_pad(explode(':', $decl, 2), 2, null);
                $prop = strtolower(trim((string) $prop));
                $value = trim((string) $value);
                if (! preg_match('/^(--[a-z0-9-]{1,40}|-?[a-z][a-z-]{0,40})$/', $prop) || $value === '' || strlen($value) > 1000 || ! self::quotesClosed($value)) {
                    $errors[] = 'The CSS declaration "'.substr(trim($decl), 0, 60).'" isn\'t valid.';

                    continue;
                }
                $decls[] = [$prop, $value];
            }

            $nodes[] = ['rule', $selectors, $decls];
            $i = $close + 1;
        }

        return $nodes;
    }

    // An unclosed string would swallow the rest of the section's CSS.
    private static function quotesClosed(string $value): bool
    {
        $quote = null;
        foreach (str_split($value) as $c) {
            if ($quote) {
                $quote = $c === $quote ? null : $quote;
            } elseif ($c === '"' || $c === "'") {
                $quote = $c;
            }
        }

        return $quote === null;
    }

    // Position of the first of $chars outside quoted strings.
    private static function nextChar(string $css, int $from, array $chars): ?int
    {
        $quote = null;
        for ($i = $from, $len = strlen($css); $i < $len; $i++) {
            $c = $css[$i];
            if ($quote) {
                if ($c === $quote) {
                    $quote = null;
                }
            } elseif ($c === '"' || $c === "'") {
                $quote = $c;
            } elseif (in_array($c, $chars, true)) {
                return $i;
            }
        }

        return null;
    }

    private static function serialize(array $nodes, string $scope, string $type, array $frames): string
    {
        $out = '';
        foreach ($nodes as $node) {
            if (isset($node['keyframes'])) {
                $out .= '@keyframes '.$type.'-'.$node['keyframes'].'{'.self::serialize($node['frames'], '', $type, $frames).'}';
            } elseif ($node[0] === 'at') {
                $out .= '@'.$node[1].' '.$node[2].'{'.self::serialize($node[3], $scope, $type, $frames).'}';
            } else {
                $selectors = $scope === '' ? $node[1] : array_map(fn ($s) => str_starts_with($s, ':scope') ? $scope.substr($s, 6) : $scope.' '.$s, $node[1]);
                $decls = array_map(function ($d) use ($frames, $type) {
                    [$prop, $value] = $d;
                    if ($frames && in_array($prop, ['animation', 'animation-name'], true)) {
                        $value = preg_replace_callback('/(?<![\w-])('.implode('|', array_map('preg_quote', $frames)).')(?![\w-])/', fn ($m) => $type.'-'.$m[1], $value);
                    }

                    return $prop.':'.$value;
                }, $node[2]);
                $out .= implode(',', $selectors).'{'.implode(';', $decls).'}';
            }
        }

        return $out;
    }
}
