<?php

namespace Piehost\SiteRuntime;

// Theme tokens to CSS variables, only known fonts and #rrggbb colours ever reach the page.
class Theme
{
    // weight/tracking tune display faces: serif display fonts read best at regular weight with no negative tracking.
    public const FONTS = [
        'system' => ['stack' => 'ui-sans-serif, system-ui, -apple-system, "Segoe UI", sans-serif', 'google' => null, 'weight' => 700, 'tracking' => '-0.02em'],
        'inter' => ['stack' => '"Inter", ui-sans-serif, system-ui, sans-serif', 'google' => 'Inter:wght@400;500;600;700', 'weight' => 650, 'tracking' => '-0.025em'],
        'dm-sans' => ['stack' => '"DM Sans", ui-sans-serif, system-ui, sans-serif', 'google' => 'DM+Sans:opsz,wght@9..40,400;9..40,500;9..40,700', 'weight' => 700, 'tracking' => '-0.025em'],
        'manrope' => ['stack' => '"Manrope", ui-sans-serif, system-ui, sans-serif', 'google' => 'Manrope:wght@400;500;600;700;800', 'weight' => 750, 'tracking' => '-0.03em'],
        'plus-jakarta' => ['stack' => '"Plus Jakarta Sans", ui-sans-serif, system-ui, sans-serif', 'google' => 'Plus+Jakarta+Sans:wght@400;500;600;700;800', 'weight' => 700, 'tracking' => '-0.025em'],
        'outfit' => ['stack' => '"Outfit", ui-sans-serif, system-ui, sans-serif', 'google' => 'Outfit:wght@300;400;500;600;700', 'weight' => 600, 'tracking' => '-0.02em'],
        'space-grotesk' => ['stack' => '"Space Grotesk", ui-sans-serif, system-ui, sans-serif', 'google' => 'Space+Grotesk:wght@400;500;600;700', 'weight' => 600, 'tracking' => '-0.03em'],
        'syne' => ['stack' => '"Syne", ui-sans-serif, system-ui, sans-serif', 'google' => 'Syne:wght@500;600;700;800', 'weight' => 700, 'tracking' => '-0.02em'],
        'fraunces' => ['stack' => '"Fraunces", Georgia, serif', 'google' => 'Fraunces:opsz,wght@9..144,400;9..144,500;9..144,600', 'weight' => 500, 'tracking' => '-0.02em'],
        'playfair' => ['stack' => '"Playfair Display", Georgia, serif', 'google' => 'Playfair+Display:wght@400;500;600;700', 'weight' => 500, 'tracking' => '-0.01em'],
        'cormorant' => ['stack' => '"Cormorant Garamond", Georgia, serif', 'google' => 'Cormorant+Garamond:wght@400;500;600;700', 'weight' => 500, 'tracking' => '0'],
        'dm-serif' => ['stack' => '"DM Serif Display", Georgia, serif', 'google' => 'DM+Serif+Display', 'weight' => 400, 'tracking' => '-0.01em'],
        'instrument-serif' => ['stack' => '"Instrument Serif", Georgia, serif', 'google' => 'Instrument+Serif', 'weight' => 400, 'tracking' => '-0.01em'],
        'serif' => ['stack' => 'Georgia, "Times New Roman", serif', 'google' => null, 'weight' => 400, 'tracking' => '0'],
    ];

    public const RADIUS = ['none' => '0px', 'sm' => '6px', 'md' => '12px', 'lg' => '22px'];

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
        $heading = $this->font('heading');
        $radius = self::RADIUS[$this->theme['radius'] ?? 'md'] ?? self::RADIUS['md'];

        return ':root{'
            .'--pie-primary:'.$primary.';'
            .'--pie-on-primary:'.self::readableOn($primary).';'
            .'--pie-bg:'.$this->color('background').';'
            .'--pie-text:'.$this->color('text').';'
            .'--pie-surface:'.$this->color('surface').';'
            .'--pie-radius:'.$radius.';'
            // Buttons go fully round on the softest corner style.
            .'--pie-radius-btn:'.($radius === self::RADIUS['lg'] ? '999px' : $radius).';'
            .'--pie-font-heading:'.$heading['stack'].';'
            .'--pie-font-body:'.$this->font('body')['stack'].';'
            .'--pie-heading-weight:'.$heading['weight'].';'
            .'--pie-heading-tracking:'.$heading['tracking'].';'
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
