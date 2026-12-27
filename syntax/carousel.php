<?php

declare(strict_types=1);

use dokuwiki\plugin\bootstrap6\Attributes;
use dokuwiki\plugin\bootstrap6\BaseSyntax;

require_once dirname(__DIR__) . '/src/BaseSyntax.php';

/**
 * Bootstrap 6 Carousel container:
 * `<carousel indicators controls>` ... slides separated by `----` (or direct images/blocks) ... `</carousel>`
 *
 * @license Apache-2.0
 */
class syntax_plugin_bootstrap6_carousel extends BaseSyntax
{
    protected string $tagName = 'carousel';

    protected function renderOpen(array $attrs): string
    {
        $id = Attributes::nextId('carousel');
        $indicators = Attributes::flag($attrs, 'indicators') ? '1' : '0';
        $controls = array_key_exists('controls', $attrs)
            ? (Attributes::flag($attrs, 'controls') ? '1' : '0')
            : '1';

        return '<div class="bs6-carousel carousel slide" id="' . $id
            . '" data-bs6-indicators="' . $indicators
            . '" data-bs6-controls="' . $controls . '">';
    }

    protected function renderClose(array $attrs = []): string
    {
        return '</div>';
    }
}
