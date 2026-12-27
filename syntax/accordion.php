<?php

declare(strict_types=1);

use dokuwiki\plugin\bootstrap6\Attributes;
use dokuwiki\plugin\bootstrap6\BaseSyntax;

require_once dirname(__DIR__) . '/src/BaseSyntax.php';

/**
 * Bootstrap 6 Accordion container (native `<details>` items): `<accordion><item title="Q1" open>...</item></accordion>`
 *
 * @license Apache-2.0
 */
class syntax_plugin_bootstrap6_accordion extends BaseSyntax
{
    protected string $tagName = 'accordion';

    protected function renderOpen(array $attrs): string
    {
        $classes = ['accordion', 'bs6-accordion'];
        if (Attributes::flag($attrs, 'flush')) {
            $classes[] = 'accordion-flush';
        }
        return '<div class="' . implode(' ', $classes) . '">';
    }

    protected function renderClose(array $attrs = []): string
    {
        return '</div>';
    }
}
