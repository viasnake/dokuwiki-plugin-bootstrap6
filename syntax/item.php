<?php

declare(strict_types=1);

use dokuwiki\plugin\bootstrap6\Attributes;
use dokuwiki\plugin\bootstrap6\BaseSyntax;
use dokuwiki\plugin\bootstrap6\IconLoader;

require_once dirname(__DIR__) . '/src/BaseSyntax.php';

/**
 * Native `<details>` Accordion Item inside `<accordion>`: `<item title="Question" open>...</item>`
 *
 * @license Apache-2.0
 */
class syntax_plugin_bootstrap6_item extends BaseSyntax
{
    protected string $tagName = 'item';

    protected function renderOpen(array $attrs): string
    {
        $title = Attributes::str($attrs, 'title', 'Details');
        $openAttr = Attributes::flag($attrs, 'open') ? ' open' : '';
        $chevron = IconLoader::render('chevron-down');

        return '<details class="accordion-item bs6-accordion-item"' . $openAttr . '>'
            . '<summary class="accordion-header bs6-accordion-header">'
            . '<span>' . self::esc($title) . '</span>'
            . '<span class="accordion-icon" aria-hidden="true">' . $chevron . '</span>'
            . '</summary>'
            . '<div class="accordion-body bs6-accordion-body">';
    }

    protected function renderClose(array $attrs = []): string
    {
        return '</div></details>';
    }
}
