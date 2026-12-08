<?php

namespace Piehost\SiteRuntime;

// Marks editable elements with their document path, only while the editor renders a page.
class Edit
{
    private static bool $on = false;

    public static function during(bool $on, callable $render): mixed
    {
        $previous = self::$on;
        self::$on = $on;
        try {
            return $render();
        } finally {
            self::$on = $previous;
        }
    }

    public static function on(): bool
    {
        return self::$on;
    }

    // Paths inside a section are relative to it (props.heading, items.2.title), others start at the document root.
    public static function field(string $path): string
    {
        return self::$on && preg_match('/^[A-Za-z0-9_.-]{1,120}$/', $path) ? ' data-pie-field="'.$path.'"' : '';
    }
}
