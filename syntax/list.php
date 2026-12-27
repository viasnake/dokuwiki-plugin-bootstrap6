<?php

declare(strict_types=1);

use dokuwiki\plugin\bootstrap6\Attributes;
use dokuwiki\plugin\bootstrap6\BaseSyntax;

require_once dirname(__DIR__) . '/src/BaseSyntax.php';

/**
 * Bootstrap 6 List Group wrapper around wiki lists: `<list flush numbered>...</list>`
 *
 * @license Apache-2.0
 */
class syntax_plugin_bootstrap6_list extends BaseSyntax
{
    protected string $tagName = 'list';

    protected function renderOpen(array $attrs): string
    {
        $classes = ['bs6-list-group'];
        if (Attributes::flag($attrs, 'flush')) {
            $classes[] = 'bs6-list-flush';
        }
        if (Attributes::flag($attrs, 'numbered')) {
            $classes[] = 'bs6-list-numbered';
        }
        return '<div class="' . implode(' ', $classes) . '">';
    }

    protected function renderClose(array $attrs = []): string
    {
        return '</div>';
    }
}
