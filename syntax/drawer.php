<?php

declare(strict_types=1);

use dokuwiki\plugin\bootstrap6\Attributes;
use dokuwiki\plugin\bootstrap6\BaseSyntax;

require_once dirname(__DIR__) . '/src/BaseSyntax.php';

/**
 * Bootstrap 6 Native `<dialog class="drawer">` slide-out panel:
 * `<drawer title="Notes" button="Open Drawer" placement="end" theme="primary">...</drawer>`
 *
 * @license Apache-2.0
 */
class syntax_plugin_bootstrap6_drawer extends BaseSyntax
{
    protected string $tagName = 'drawer';

    protected function renderOpen(array $attrs): string
    {
        $id        = Attributes::nextId('drawer');
        $title     = Attributes::str($attrs, 'title', 'Drawer');
        $button    = Attributes::str($attrs, 'button', $title);
        $theme     = Attributes::theme($attrs, 'primary');
        $variant   = Attributes::variant($attrs, ['solid', 'outline', 'subtle'], 'outline');
        $placement = strtolower(Attributes::str($attrs, 'placement', 'end'));
        if (!in_array($placement, ['start', 'end', 'top', 'bottom'], true)) {
            $placement = 'end';
        }

        $btnClass = 'btn-' . $variant . ' theme-' . $theme;

        return '<span class="bs6-drawer-trigger">'
            . '<button type="button" class="' . $btnClass . '" data-bs-toggle="drawer" data-bs-target="#' . $id . '">'
            . self::esc($button)
            . '</button>'
            . '</span>'
            . '<dialog class="drawer drawer-' . $placement . ' bs6-drawer" id="' . $id . '" aria-labelledby="' . $id . '-label">'
            . '<div class="drawer-header">'
            . '<h5 class="drawer-title" id="' . $id . '-label">' . self::esc($title) . '</h5>'
            . '<button type="button" class="btn-close" data-bs-dismiss="drawer" aria-label="Close"></button>'
            . '</div>'
            . '<div class="drawer-body">';
    }

    protected function renderClose(array $attrs = []): string
    {
        return '</div></dialog>';
    }
}
