<?php

declare(strict_types=1);

use dokuwiki\plugin\bootstrap6\Attributes;
use dokuwiki\plugin\bootstrap6\BaseSyntax;

require_once dirname(__DIR__) . '/src/BaseSyntax.php';

/**
 * Bootstrap 6 Card: `<card title="Title" subtitle="..." footer="..." theme="primary">...</card>`
 *
 * @license Apache-2.0
 */
class syntax_plugin_bootstrap6_card extends BaseSyntax
{
    protected string $tagName = 'card';

    protected function renderOpen(array $attrs): string
    {
        $theme    = Attributes::theme($attrs);
        $title    = Attributes::str($attrs, 'title');
        $subtitle = Attributes::str($attrs, 'subtitle');

        $classes = ['card', 'bs6-card'];
        if ($theme !== '') {
            $classes[] = 'bs6-card-' . $theme;
        }

        $html = '<div class="' . implode(' ', $classes) . '">';
        if ($title !== '' || $subtitle !== '') {
            $html .= '<div class="card-header bs6-card-header">';
            if ($title !== '') {
                $html .= '<div class="bs6-card-title">' . self::esc($title) . '</div>';
            }
            if ($subtitle !== '') {
                $html .= '<div class="bs6-card-subtitle">' . self::esc($subtitle) . '</div>';
            }
            $html .= '</div>';
        }
        $html .= '<div class="card-body bs6-card-body">';
        return $html;
    }

    protected function renderClose(array $attrs = []): string
    {
        $footer = Attributes::str($attrs, 'footer');
        $html = '</div>';
        if ($footer !== '') {
            $html .= '<div class="card-footer bs6-card-footer">' . self::esc($footer) . '</div>';
        }
        $html .= '</div>';
        return $html;
    }
}
