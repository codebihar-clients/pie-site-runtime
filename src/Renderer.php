<?php

namespace Piehost\SiteRuntime;

use Illuminate\Support\Facades\View;

// Renders one page of a document, with editor attributes when $editing.
class Renderer
{
    // Section backgrounds, every section schema offers them as its `tone` prop.
    public const TONES = ['default', 'alt', 'inverse', 'primary'];

    private array $styled = [];

    public function __construct(private Document $document, private bool $editing = false) {}

    public function page(array $page): string
    {
        return Edit::during($this->editing, fn () => $this->render($page));
    }

    private function render(array $page): string
    {
        $sections = [];
        foreach ($page['sections'] ?? [] as $section) {
            $html = $this->section($section);
            if ($html !== null) {
                $sections[] = $html;
            }
        }

        return View::make('pie::layout', [
            'doc' => $this->document,
            'page' => $page,
            'theme' => new Theme($this->document->get('theme', [])),
            'sectionsHtml' => $sections,
            'editing' => $this->editing,
        ])->render();
    }

    // Unknown types render nothing, a typo in a custom section must never take a page down.
    private function section(array $section): ?string
    {
        $type = (string) ($section['type'] ?? '');
        $custom = str_starts_with($type, 'c-') ? $this->customType($type) : null;
        if (! preg_match('/^[a-z][a-z0-9-]{0,39}$/', $type) || (! $custom && ! View::exists("pie-sections::{$type}.view"))) {
            return null;
        }

        $style = '';
        if ($custom) {
            [$html, $css, $vars] = CustomSection::render($custom, $section);
            if ($css !== '' && ! isset($this->styled[$type])) {
                $this->styled[$type] = true;
                $html = '<style>'.$css.'</style>'.$html;
            }
            $style = $vars;
        } else {
            $html = View::make("pie-sections::{$type}.view", [
                'section' => $section,
                'props' => $section['props'] ?? [],
                'items' => array_values(array_filter($section['items'] ?? [], 'is_array')),
                'variant' => (string) ($section['variant'] ?? ''),
                'doc' => $this->document,
            ])->render();
        }

        $id = preg_replace('/[^A-Za-z0-9_-]/', '', (string) ($section['id'] ?? ''));
        $tone = in_array($section['props']['tone'] ?? null, self::TONES, true) ? $section['props']['tone'] : 'default';
        $attrs = 'id="'.e($id).'" class="pie-section pie-'.$type.' pie-tone-'.$tone.($custom ? ' pie-custom' : '').'"';
        if ($style !== '') {
            $attrs .= ' style="'.e($style).'"';
        }
        if ($this->editing) {
            $attrs .= ' data-pie-section="'.e($id).'" data-pie-type="'.e($type).'"';
        }

        return "<section {$attrs}>{$html}</section>";
    }

    private function customType(string $type): ?array
    {
        foreach ((array) $this->document->get('custom_types', []) as $custom) {
            if (is_array($custom) && ($custom['type'] ?? null) === $type) {
                return $custom;
            }
        }

        return null;
    }
}
