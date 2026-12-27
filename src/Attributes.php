<?php

declare(strict_types=1);

namespace dokuwiki\plugin\bootstrap6;

/**
 * Strict HTML-like attribute parser and allowlist sanitizer for Bootstrap 6 syntax tags.
 *
 * @license Apache-2.0
 */
final class Attributes
{
    public const THEMES = ['primary', 'secondary', 'success', 'danger', 'warning', 'info'];
    public const VARIANTS = ['solid', 'outline', 'subtle', 'text'];

    private static int $counter = 0;

    /**
     * Parse HTML-like attributes from an opening tag string (e.g. `<card title="Hello" open>`).
     *
     * @return array<string, string|bool>
     */
    public static function parse(string $tag): array
    {
        // Strip leading `<tagname` and trailing `/>` or `>`
        $inner = preg_replace('/^<[a-zA-Z0-9_-]+\b/', '', trim($tag)) ?? '';
        $inner = preg_replace('/\/?>$/', '', $inner) ?? '';
        $inner = trim($inner);

        if ($inner === '') {
            return [];
        }

        $attrs = [];
        $pattern = '/([a-zA-Z][a-zA-Z0-9_-]*)(?:\s*=\s*(?:"([^"]*)"|\'([^\']*)\'|([^\s"\'=<>`]+)))?/';
        if (preg_match_all($pattern, $inner, $matches, PREG_SET_ORDER)) {
            foreach ($matches as $m) {
                $key = strtolower($m[1]);
                if (isset($m[2]) && $m[2] !== '') {
                    $attrs[$key] = $m[2];
                } elseif (isset($m[3]) && $m[3] !== '') {
                    $attrs[$key] = $m[3];
                } elseif (isset($m[4]) && $m[4] !== '') {
                    $attrs[$key] = $m[4];
                } elseif (str_contains($m[0], '=')) {
                    $attrs[$key] = '';
                } else {
                    $attrs[$key] = true;
                }
            }
        }

        return $attrs;
    }

    /**
     * @param array<string, string|bool> $attrs
     */
    public static function str(array $attrs, string $key, string $default = ''): string
    {
        $val = $attrs[$key] ?? null;
        return is_string($val) ? trim($val) : $default;
    }

    /**
     * @param array<string, string|bool> $attrs
     */
    public static function flag(array $attrs, string $key): bool
    {
        if (!array_key_exists($key, $attrs)) {
            return false;
        }
        $val = $attrs[$key];
        if (is_bool($val)) {
            return $val;
        }
        return !in_array(strtolower(trim($val)), ['0', 'false', 'no', 'off'], true);
    }

    /**
     * @param array<string, string|bool> $attrs
     */
    public static function theme(array $attrs, string $default = ''): string
    {
        $raw = strtolower(self::str($attrs, 'theme', self::str($attrs, 'type', $default)));
        if ($raw === 'default') {
            $raw = 'secondary';
        }
        return in_array($raw, self::THEMES, true) ? $raw : $default;
    }

    /**
     * @param array<string, string|bool> $attrs
     * @param string[] $allowed
     */
    public static function variant(array $attrs, array $allowed, string $default): string
    {
        $raw = strtolower(self::str($attrs, 'variant', $default));
        return in_array($raw, $allowed, true) ? $raw : $default;
    }

    public static function cssLength(string $raw): string
    {
        $val = trim($raw);
        if ($val === '') {
            return '';
        }
        if (preg_match('/^\d+(\.\d+)?$/', $val)) {
            return $val . 'px';
        }
        if (preg_match('/^\d+(\.\d+)?(px|rem|em|%)$/', $val)) {
            return $val;
        }
        return '';
    }

    /**
     * Build Bootstrap 6 prefix responsive column classes from `<col>` attributes.
     *
     * @param array<string, string|bool> $attrs
     * @return string[]
     */
    public static function colClasses(array $attrs): array
    {
        $classes = [];
        $breakpoints = ['xs' => '', 'sm' => 'sm:', 'md' => 'md:', 'lg' => 'lg:', 'xl' => 'xl:', 'xxl' => 'xxl:'];

        foreach ($breakpoints as $key => $prefix) {
            $val = strtolower(self::str($attrs, $key));
            if ($val === '') {
                continue;
            }
            if ($val === 'auto') {
                $classes[] = $prefix . 'col-auto';
            } elseif (preg_match('/^(1[0-2]|[1-9])$/', $val)) {
                $classes[] = $prefix . 'col-' . $val;
            }
        }

        if (empty($classes)) {
            $classes[] = 'col';
        }

        return $classes;
    }

    public static function nextId(string $prefix): string
    {
        self::$counter++;
        return 'bs6-' . $prefix . '-' . self::$counter;
    }

    public static function resetCounter(): void
    {
        self::$counter = 0;
    }
}
