<?php

namespace Piehost\SiteRuntime;

// Theme tokens to CSS variables, only known fonts and #rrggbb colours ever reach the page.
class Theme
{
    public const FONTS = [
        'system' => ['stack' => 'ui-sans-serif, system-ui, -apple-system, "Segoe UI", sans-serif', 'google' => null],
        'inter' => ['stack' => '"Inter", ui-sans-serif, system-ui, sans-serif', 'google' => 'Inter:wght@400;600;700'],
        'dm-sans' => ['stack' => '"DM Sans", ui-sans-serif, system-ui, sans-serif', 'google' => 'DM+Sans:wght@400;600;700'],
        'space-grotesk' => ['stack' => '"Space Grotesk", ui-sans-serif, system-ui, sans-serif', 'google' => 'Space+Grotesk:wght@400;600;700'],
        'playfair' => ['stack' => '"Playfair Display", Georgia, serif', 'google' => 'Playfair+Display:wght@400;600;700'],
        'serif' => ['stack' => 'Georgia, "Times New Roman", serif', 'google' => null],
    ];

    public const RADIUS = ['none' => '0', 'sm' => '6px', 'md' => '12px', 'lg' => '20px'];

    private const DEFAULTS = ['primary' => '#d9541e', 'background' => '#fbfaf7', 'text' => '#16181d', 'surface' => '#ffffff'];

    public function __construct(private array $theme) {}

    public function color(string $key): string
    {
        $value = $this->theme['colors'][$key] ?? null;

        return Safe::color($value) ?? self::DEFAULTS[$key];
    }

    public function font(string $key): array
    {
        return self::FONTS[$this->theme['fonts'][$key] ?? 'system'] ?? self::FONTS['system'];
    }

    public function googleFontsUrl(): ?string
    {
        $families = array_unique(array_filter([$this->font('heading')['google'], $this->font('body')['google']]));

        return $families ? 'https://fonts.googleapis.com/css2?family='.implode('&family=', $families).'&display=swap' : null;
    }

    public function css(): string
    {
        $primary = $this->color('primary');

        return ':root{'
            .'--pie-primary:'.$primary.';'
            .'--pie-on-primary:'.self::readableOn($primary).';'
            .'--pie-bg:'.$this->color('background').';'
            .'--pie-text:'.$this->color('text').';'
            .'--pie-surface:'.$this->color('surface').';'
            .'--pie-radius:'.(self::RADIUS[$this->theme['radius'] ?? 'md'] ?? self::RADIUS['md']).';'
            .'--pie-font-heading:'.$this->font('heading')['stack'].';'
            .'--pie-font-body:'.$this->font('body')['stack'].';'
            .'}';
    }

    public static function baseCss(): string
    {
        static $css = null;

        return $css ??= (string) file_get_contents(dirname(__DIR__).'/resources/css/site.css');
    }

    // Black or white text, whichever has more contrast on $hex.
    public static function readableOn(string $hex): string
    {
        [$r, $g, $b] = array_map(fn ($c) => hexdec($c) / 255, str_split(ltrim($hex, '#'), 2));
        $lin = fn ($c) => $c <= 0.03928 ? $c / 12.92 : (($c + 0.055) / 1.055) ** 2.4;
        $l = 0.2126 * $lin($r) + 0.7152 * $lin($g) + 0.0722 * $lin($b);

        return ($l + 0.05) / 0.05 > 1.05 / ($l + 0.05) ? '#111111' : '#ffffff';
    }
}
