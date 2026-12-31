<?php

declare(strict_types=1);

use dokuwiki\plugin\bootstrap6\Attributes;
use dokuwiki\plugin\bootstrap6\BaseSyntax;
use dokuwiki\plugin\bootstrap6\IconLoader;

require_once dirname(__DIR__) . '/src/BaseSyntax.php';

/**
 * Bootstrap 6 Callout: `<callout theme="warning" title="Heads up">...</callout>`
 *
 * @license Apache-2.0
 */
class syntax_plugin_bootstrap6_callout extends BaseSyntax
{
    protected string $tagName = 'callout';

    protected function renderOpen(array $attrs): string
    {
        $theme = Attributes::theme($attrs, 'primary');
        $title = Attributes::str($attrs, 'title');
        $icon  = Attributes::str($attrs, 'icon');

        $classes = ['bs6-callout', 'bs6-callout-' . $theme];
        $iconHtml = $icon !== '' ? IconLoader::render($icon, $title === '' ? $theme : '') : '';
        if ($title === '' && $iconHtml !== '') {
            $classes[] = 'bs6-callout-has-icon';
        }

        $html = '<div class="' . implode(' ', $classes) . '">';
        if ($title !== '') {
            $html .= '<div class="bs6-callout-title">' . $iconHtml . '<span>' . self::esc($title) . '</span></div>';
        } elseif ($iconHtml !== '') {
            $html .= '<span class="bs6-callout-icon" aria-hidden="true">' . $iconHtml . '</span>';
        }
        $html .= '<div class="bs6-callout-body">';
        return $html;
    }

    protected function renderClose(array $attrs = []): string
    {
        return '</div></div>';
    }
}
