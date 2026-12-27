<?php

declare(strict_types=1);

use dokuwiki\plugin\bootstrap6\Attributes;
use dokuwiki\plugin\bootstrap6\BaseSyntax;

require_once dirname(__DIR__) . '/src/BaseSyntax.php';

/**
 * Bootstrap 6 Row: `<row gap="3">...</row>`
 *
 * @license Apache-2.0
 */
class syntax_plugin_bootstrap6_row extends BaseSyntax
{
    protected string $tagName = 'row';

    protected function renderOpen(array $attrs): string
    {
        $gap = Attributes::str($attrs, 'gap', '3');
        $classes = ['row', 'bs6-row'];
        if (preg_match('/^[0-5]$/', $gap)) {
            $classes[] = 'g-' . $gap;
        }
        return '<div class="' . implode(' ', $classes) . '">';
    }

    protected function renderClose(array $attrs = []): string
    {
        return '</div>';
    }
}
