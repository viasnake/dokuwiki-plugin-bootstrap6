<?php

declare(strict_types=1);

use dokuwiki\plugin\bootstrap6\Attributes;
use dokuwiki\plugin\bootstrap6\BaseSyntax;

require_once dirname(__DIR__) . '/src/BaseSyntax.php';

/**
 * Bootstrap 6 Tooltip: `<tooltip text="Helpful hint" placement="top">Hover me</tooltip>`
 *
 * @license Apache-2.0
 */
class syntax_plugin_bootstrap6_tooltip extends BaseSyntax
{
    protected string $tagName = 'tooltip';
    protected bool $isInline = true;

    protected function renderOpen(array $attrs): string
    {
        $text = Attributes::str($attrs, 'text', Attributes::str($attrs, 'title'));
        $placement = strtolower(Attributes::str($attrs, 'placement', 'top'));
        if (!in_array($placement, ['top', 'bottom', 'start', 'end', 'left', 'right'], true)) {
            $placement = 'top';
        }

        return '<span class="bs6-tooltip-trigger" tabindex="0" data-bs-toggle="tooltip"'
            . ' data-bs-placement="' . $placement . '"'
            . ' data-bs-title="' . self::esc($text) . '">';
    }

    protected function renderClose(array $attrs = []): string
    {
        return '</span>';
    }
}
