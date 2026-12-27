<?php

declare(strict_types=1);

use dokuwiki\plugin\bootstrap6\Attributes;
use dokuwiki\plugin\bootstrap6\BaseSyntax;

require_once dirname(__DIR__) . '/src/BaseSyntax.php';

/**
 * Bootstrap 6 Column with prefix responsive classes: `<col md="6" lg="4">...</col>`
 *
 * @license Apache-2.0
 */
class syntax_plugin_bootstrap6_col extends BaseSyntax
{
    protected string $tagName = 'col';

    protected function renderOpen(array $attrs): string
    {
        $classes = array_merge(Attributes::colClasses($attrs), ['bs6-col']);
        return '<div class="' . implode(' ', $classes) . '">';
    }

    protected function renderClose(array $attrs = []): string
    {
        return '</div>';
    }
}
