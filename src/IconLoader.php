<?php

declare(strict_types=1);

namespace dokuwiki\plugin\bootstrap6;

/**
 * On-demand loader for bundled MIT Bootstrap Icons SVGs (`assets/icons/<name>.svg`).
 *
 * @license Apache-2.0
 */
final class IconLoader
{
    /** @var array<string, string|null> */
    private static array $cache = [];

    public static function exists(string $name): bool
    {
        return self::loadRaw($name) !== null;
    }

    public static function render(string $name, string $theme = '', string $size = '', string $label = ''): string
    {
        $raw = self::loadRaw($name);
        if ($raw === null) {
            return '';
        }

        $classes = ['bs6-icon', 'dw-icon'];
        if ($theme !== '' && in_array($theme, Attributes::THEMES, true)) {
            $classes[] = 'bs6-icon-' . $theme;
        }

        $style = '';
        $safeSize = Attributes::cssLength($size);
        if ($safeSize !== '') {
            $style = ' style="width:' . $safeSize . ';height:' . $safeSize . ';"';
        }

        $a11y = $label !== ''
            ? ' role="img" aria-label="' . htmlspecialchars($label, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '"'
            : ' aria-hidden="true"';

        $svg = preg_replace(
            '/<svg\b([^>]*)>/i',
            '<svg class="' . implode(' ', $classes) . '" viewBox="0 0 16 16" fill="currentColor"' . $style . $a11y . '>',
            $raw,
            1
        );

        return is_string($svg) ? trim($svg) : '';
    }

    private static function loadRaw(string $name): ?string
    {
        $clean = strtolower(trim($name));
        if (!preg_match('/^[a-z0-9-]+$/', $clean)) {
            return null;
        }

        if (array_key_exists($clean, self::$cache)) {
            return self::$cache[$clean];
        }

        $path = dirname(__DIR__) . '/assets/icons/' . $clean . '.svg';
        if (!is_file($path)) {
            self::$cache[$clean] = null;
            return null;
        }

        $content = file_get_contents($path);
        self::$cache[$clean] = is_string($content) ? $content : null;
        return self::$cache[$clean];
    }
}
