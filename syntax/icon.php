<?php

declare(strict_types=1);

use dokuwiki\plugin\bootstrap6\Attributes;
use dokuwiki\plugin\bootstrap6\BaseSyntax;
use dokuwiki\plugin\bootstrap6\IconLoader;

require_once dirname(__DIR__) . '/src/BaseSyntax.php';

/**
 * Inline Bootstrap Icons SVG: `<icon name="star-fill" theme="warning" size="1.25em" />`
 *
 * @license Apache-2.0
 */
class syntax_plugin_bootstrap6_icon extends BaseSyntax
{
    protected string $tagName = 'icon';
    protected bool $isVoid = true;
    protected bool $isInline = true;

    protected function renderSpecial(array $attrs): string
    {
        $name = Attributes::str($attrs, 'name');
        if ($name === '') {
            return '';
        }

        $theme = Attributes::theme($attrs);
        $size  = Attributes::str($attrs, 'size');
        $label = Attributes::str($attrs, 'label', Attributes::str($attrs, 'title'));

        return IconLoader::render($name, $theme, $size, $label);
    }
}
