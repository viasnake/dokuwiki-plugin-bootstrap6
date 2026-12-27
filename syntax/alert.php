<?php

declare(strict_types=1);

use dokuwiki\plugin\bootstrap6\Attributes;
use dokuwiki\plugin\bootstrap6\BaseSyntax;
use dokuwiki\plugin\bootstrap6\IconLoader;

require_once dirname(__DIR__) . '/src/BaseSyntax.php';

/**
 * Bootstrap 6 Alert: `<alert theme="info" dismissible>...</alert>`
 *
 * @license Apache-2.0
 */
class syntax_plugin_bootstrap6_alert extends BaseSyntax
{
    protected string $tagName = 'alert';

    protected function renderOpen(array $attrs): string
    {
        $theme = Attributes::theme($attrs, 'info');
        $dismissible = Attributes::flag($attrs, 'dismissible');
        $icon = Attributes::str($attrs, 'icon');

        $classes = ['alert', 'theme-' . $theme, 'bs6-alert'];
        if ($dismissible) {
            $classes[] = 'alert-dismissible';
            $classes[] = 'fade';
            $classes[] = 'show';
        }

        $html = '<div class="' . implode(' ', $classes) . '" role="alert">';
        if ($icon !== '') {
            $svg = IconLoader::render($icon);
            if ($svg !== '') {
                $html .= '<span class="bs6-alert-icon" aria-hidden="true">' . $svg . '</span>';
            }
        }
        $html .= '<div class="bs6-alert-body">';
        return $html;
    }

    protected function renderClose(array $attrs = []): string
    {
        $html = '</div>';
        if (Attributes::flag($attrs, 'dismissible')) {
            $html .= '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>';
        }
        $html .= '</div>';
        return $html;
    }
}
