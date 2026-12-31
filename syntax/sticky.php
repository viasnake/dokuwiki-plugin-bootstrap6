<?php

declare(strict_types=1);

use dokuwiki\plugin\bootstrap6\Attributes;
use dokuwiki\plugin\bootstrap6\BaseSyntax;

require_once dirname(__DIR__) . '/src/BaseSyntax.php';

/**
 * CSS Sticky / Floating panel (modern replacement for legacy Bootstrap 3 `<affix>`):
 * - In-flow sticky: `<sticky top="5rem">...</sticky>`
 * - Desktop floating corner panel: `<sticky top="6rem" right="1.5rem">...</sticky>`
 *
 * @license Apache-2.0
 */
class syntax_plugin_bootstrap6_sticky extends BaseSyntax
{
    protected string $tagName = 'sticky';

    protected function renderOpen(array $attrs): string
    {
        $top    = Attributes::cssLength(Attributes::str($attrs, 'top'));
        $bottom = Attributes::cssLength(Attributes::str($attrs, 'bottom'));
        $right  = Attributes::cssLength(Attributes::str($attrs, 'right'));
        $left   = Attributes::cssLength(Attributes::str($attrs, 'left'));

        $isFloating = ($right !== '' || $left !== '' || $bottom !== '');
        $isDismissible = $isFloating && (!array_key_exists('dismissible', $attrs) || Attributes::flag($attrs, 'dismissible'));
        $classes = ['bs6-sticky'];
        if ($isFloating) {
            $classes[] = 'bs6-sticky-floating';
        }
        if ($isDismissible) {
            $classes[] = 'bs6-sticky-dismissible';
        }

        $styles = [];
        if ($top !== '') {
            $styles[] = '--bs6-sticky-top:' . $top;
        }
        if ($bottom !== '') {
            $styles[] = '--bs6-sticky-bottom:' . $bottom;
        }
        if ($right !== '') {
            $styles[] = '--bs6-sticky-right:' . $right;
        }
        if ($left !== '') {
            $styles[] = '--bs6-sticky-left:' . $left;
        }

        $styleAttr = !empty($styles) ? ' style="' . implode(';', $styles) . ';"' : '';
        $html = '<div class="' . implode(' ', $classes) . '"' . $styleAttr . '>';
        if ($isDismissible) {
            $html .= '<button type="button" class="btn-close bs6-sticky-close" aria-label="Close"></button>';
        }
        return $html;
    }

    protected function renderClose(array $attrs = []): string
    {
        return '</div>';
    }
}
