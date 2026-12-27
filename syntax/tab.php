<?php

declare(strict_types=1);

use dokuwiki\plugin\bootstrap6\Attributes;
use dokuwiki\plugin\bootstrap6\BaseSyntax;

require_once dirname(__DIR__) . '/src/BaseSyntax.php';

/**
 * Bootstrap 6 Tab pane inside `<tabs>`: `<tab title="Overview" active>...</tab>`
 *
 * @license Apache-2.0
 */
class syntax_plugin_bootstrap6_tab extends BaseSyntax
{
    protected string $tagName = 'tab';

    protected function renderOpen(array $attrs): string
    {
        $title = Attributes::str($attrs, 'title', 'Tab');
        $active = Attributes::flag($attrs, 'active') ? '1' : '0';
        $id = Attributes::nextId('tabpane');

        return '<div class="bs6-tab-pane" id="' . $id
            . '" data-bs6-tab-title="' . self::esc($title)
            . '" data-bs6-tab-active="' . $active . '">'
            . '<div class="bs6-tab-fallback-title">' . self::esc($title) . '</div>';
    }

    protected function renderClose(array $attrs = []): string
    {
        return '</div>';
    }
}
