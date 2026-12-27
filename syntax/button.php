<?php

declare(strict_types=1);

use dokuwiki\plugin\bootstrap6\Attributes;
use dokuwiki\plugin\bootstrap6\BaseSyntax;

require_once dirname(__DIR__) . '/src/BaseSyntax.php';

/**
 * Bootstrap 6 Button wrapper for wiki links: `<button theme="primary" variant="outline" size="sm">[[start|Home]]</button>`
 *
 * @license Apache-2.0
 */
class syntax_plugin_bootstrap6_button extends BaseSyntax
{
    protected string $tagName = 'button';
    protected bool $isInline = true;

    protected function renderOpen(array $attrs): string
    {
        $theme = Attributes::theme($attrs, 'primary');
        $variant = Attributes::variant($attrs, ['solid', 'outline', 'subtle'], 'solid');
        $size = strtolower(Attributes::str($attrs, 'size'));

        $classes = ['bs6-btn-wrap', 'bs6-btn-' . $variant, 'theme-' . $theme];
        if (in_array($size, ['xs', 'sm', 'lg'], true)) {
            $classes[] = 'bs6-btn-' . $size;
        }

        return '<span class="' . implode(' ', $classes) . '">';
    }

    protected function renderClose(array $attrs = []): string
    {
        return '</span>';
    }
}
