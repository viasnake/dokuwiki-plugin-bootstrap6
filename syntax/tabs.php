<?php

declare(strict_types=1);

use dokuwiki\plugin\bootstrap6\Attributes;
use dokuwiki\plugin\bootstrap6\BaseSyntax;

require_once dirname(__DIR__) . '/src/BaseSyntax.php';

/**
 * Bootstrap 6 Tabs container: `<tabs variant="tabs|pills"><tab title="..." active>...</tab></tabs>`
 *
 * @license Apache-2.0
 */
class syntax_plugin_bootstrap6_tabs extends BaseSyntax
{
    protected string $tagName = 'tabs';

    protected function renderOpen(array $attrs): string
    {
        $variant = Attributes::variant($attrs, ['tabs', 'pills'], 'tabs');
        $id = Attributes::nextId('tabs');
        return '<div class="bs6-tabs" id="' . $id . '" data-bs6-tabs-variant="' . $variant . '">';
    }

    protected function renderClose(array $attrs = []): string
    {
        return '</div>';
    }
}
