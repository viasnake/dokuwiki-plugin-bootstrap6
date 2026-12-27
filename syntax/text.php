<?php

declare(strict_types=1);

use dokuwiki\plugin\bootstrap6\Attributes;
use dokuwiki\plugin\bootstrap6\BaseSyntax;

require_once dirname(__DIR__) . '/src/BaseSyntax.php';

/**
 * Semantic text styling: `<text theme="warning" size="lead">Highlighted text</text>`
 *
 * @license Apache-2.0
 */
class syntax_plugin_bootstrap6_text extends BaseSyntax
{
    protected string $tagName = 'text';
    protected bool $isInline = true;

    protected function renderOpen(array $attrs): string
    {
        $rawTheme = strtolower(Attributes::str($attrs, 'theme', Attributes::str($attrs, 'type')));
        $theme = $rawTheme === 'muted' ? 'muted' : Attributes::theme($attrs);
        $size = strtolower(Attributes::str($attrs, 'size'));

        $classes = ['bs6-text'];
        if ($theme !== '') {
            $classes[] = 'bs6-text-' . $theme;
        }
        if (in_array($size, ['sm', 'lg', 'lead'], true)) {
            $classes[] = 'bs6-text-' . $size;
        }

        return '<span class="' . implode(' ', $classes) . '">';
    }

    protected function renderClose(array $attrs = []): string
    {
        return '</span>';
    }
}
