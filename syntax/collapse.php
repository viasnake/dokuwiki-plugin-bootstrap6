<?php

declare(strict_types=1);

use dokuwiki\plugin\bootstrap6\Attributes;
use dokuwiki\plugin\bootstrap6\BaseSyntax;
use dokuwiki\plugin\bootstrap6\IconLoader;

require_once dirname(__DIR__) . '/src/BaseSyntax.php';

/**
 * Standalone native `<details>` collapsible panel: `<collapse title="Show details" open>...</collapse>`
 *
 * @license Apache-2.0
 */
class syntax_plugin_bootstrap6_collapse extends BaseSyntax
{
    protected string $tagName = 'collapse';

    protected function renderOpen(array $attrs): string
    {
        $title = Attributes::str($attrs, 'title', 'Details');
        $openAttr = Attributes::flag($attrs, 'open') ? ' open' : '';
        $chevron = IconLoader::render('chevron-down');

        return '<details class="bs6-collapse"' . $openAttr . '>'
            . '<summary class="bs6-collapse-summary">'
            . '<span>' . self::esc($title) . '</span>'
            . '<span class="bs6-collapse-chevron" aria-hidden="true">' . $chevron . '</span>'
            . '</summary>'
            . '<div class="bs6-collapse-body">';
    }

    protected function renderClose(array $attrs = []): string
    {
        return '</div></details>';
    }
}
