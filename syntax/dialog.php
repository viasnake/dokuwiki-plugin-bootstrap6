<?php

declare(strict_types=1);

use dokuwiki\plugin\bootstrap6\Attributes;
use dokuwiki\plugin\bootstrap6\BaseSyntax;

require_once dirname(__DIR__) . '/src/BaseSyntax.php';

/**
 * Bootstrap 6 Native `<dialog>` Modal: `<dialog title="Details" button="Open" theme="primary">...</dialog>`
 *
 * @license Apache-2.0
 */
class syntax_plugin_bootstrap6_dialog extends BaseSyntax
{
    protected string $tagName = 'dialog';

    protected function renderOpen(array $attrs): string
    {
        $id      = Attributes::nextId('dialog');
        $title   = Attributes::str($attrs, 'title', 'Dialog');
        $button  = Attributes::str($attrs, 'button', $title);
        $theme   = Attributes::theme($attrs, 'primary');
        $variant = Attributes::variant($attrs, ['solid', 'outline', 'subtle'], 'solid');

        $btnClass = 'btn-' . $variant . ' theme-' . $theme;

        return '<span class="bs6-dialog-trigger">'
            . '<button type="button" class="' . $btnClass . '" data-bs-toggle="dialog" data-bs-target="#' . $id . '">'
            . self::esc($button)
            . '</button>'
            . '</span>'
            . '<dialog class="dialog bs6-dialog" id="' . $id . '" aria-labelledby="' . $id . '-label">'
            . '<div class="dialog-header">'
            . '<h5 class="dialog-title" id="' . $id . '-label">' . self::esc($title) . '</h5>'
            . '<button type="button" class="btn-close" data-bs-dismiss="dialog" aria-label="Close"></button>'
            . '</div>'
            . '<div class="dialog-body">';
    }

    protected function renderClose(array $attrs = []): string
    {
        return '</div></dialog>';
    }
}
