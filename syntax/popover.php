<?php

declare(strict_types=1);

use dokuwiki\plugin\bootstrap6\Attributes;
use dokuwiki\plugin\bootstrap6\BaseSyntax;

require_once dirname(__DIR__) . '/src/BaseSyntax.php';

/**
 * Bootstrap 6 Popover: `<popover title="Info" content="Detailed explanation" placement="top">Click me</popover>`
 *
 * @license Apache-2.0
 */
class syntax_plugin_bootstrap6_popover extends BaseSyntax
{
    protected string $tagName = 'popover';
    protected bool $isInline = true;

    protected function renderOpen(array $attrs): string
    {
        $title   = Attributes::str($attrs, 'title');
        $content = Attributes::str($attrs, 'content');
        $placement = strtolower(Attributes::str($attrs, 'placement', 'top'));
        if (!in_array($placement, ['top', 'bottom', 'start', 'end', 'left', 'right'], true)) {
            $placement = 'top';
        }

        return '<span class="bs6-popover-trigger" role="button" tabindex="0" data-bs-toggle="popover"'
            . ' data-bs-trigger="click focus"'
            . ' data-bs-placement="' . $placement . '"'
            . ($title !== '' ? ' data-bs-title="' . self::esc($title) . '"' : '')
            . ' data-bs-content="' . self::esc($content) . '">';
    }

    protected function renderClose(array $attrs = []): string
    {
        return '</span>';
    }
}
