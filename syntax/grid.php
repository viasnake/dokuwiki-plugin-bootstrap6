<?php

declare(strict_types=1);

use dokuwiki\plugin\bootstrap6\BaseSyntax;

require_once dirname(__DIR__) . '/src/BaseSyntax.php';

/**
 * Bootstrap 6 Grid container: `<grid><row><col md="6">...</col></row></grid>`
 *
 * @license Apache-2.0
 */
class syntax_plugin_bootstrap6_grid extends BaseSyntax
{
    protected string $tagName = 'grid';

    protected function renderOpen(array $attrs): string
    {
        return '<div class="bs6-grid">';
    }

    protected function renderClose(array $attrs = []): string
    {
        return '</div>';
    }
}
