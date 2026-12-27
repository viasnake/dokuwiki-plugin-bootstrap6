<?php

declare(strict_types=1);

use dokuwiki\plugin\bootstrap6\Attributes;
use dokuwiki\plugin\bootstrap6\BaseSyntax;
use dokuwiki\plugin\bootstrap6\IconLoader;

require_once dirname(__DIR__) . '/src/BaseSyntax.php';

/**
 * Bootstrap 6 Toast:
 * - Static visible toast: `<toast title="Notice" subtitle="Just now" theme="info">Body</toast>`
 * - Triggered toast: `<toast title="Saved" button="Show Toast" theme="success">Changes saved!</toast>`
 *
 * @license Apache-2.0
 */
class syntax_plugin_bootstrap6_toast extends BaseSyntax
{
    protected string $tagName = 'toast';

    protected function renderOpen(array $attrs): string
    {
        $id       = Attributes::nextId('toast');
        $title    = Attributes::str($attrs, 'title', 'Notice');
        $subtitle = Attributes::str($attrs, 'subtitle');
        $button   = Attributes::str($attrs, 'button');
        $theme    = Attributes::theme($attrs);
        $variant  = Attributes::variant($attrs, ['solid', 'outline', 'subtle'], 'subtle');
        $icon     = Attributes::str($attrs, 'icon');

        $isTriggered = $button !== '';
        $toastClasses = ['toast', 'bs6-toast'];
        if (!$isTriggered) {
            $toastClasses[] = 'show';
        }
        if ($theme !== '') {
            $toastClasses[] = 'bs6-toast-' . $theme;
        }

        $html = '';
        if ($isTriggered) {
            $btnClass = 'btn-' . $variant . ' theme-' . ($theme !== '' ? $theme : 'primary');
            $html .= '<span class="bs6-toast-trigger">'
                . '<button type="button" class="' . $btnClass . '" data-bs6-toast-target="#' . $id . '">'
                . self::esc($button)
                . '</button>'
                . '</span>';
        }

        $html .= '<div class="' . implode(' ', $toastClasses) . '" id="' . $id . '" role="status" aria-live="polite" aria-atomic="true"'
            . ($isTriggered ? ' data-bs6-toast-floating="1"' : '') . '>';
        $html .= '<div class="toast-header bs6-toast-header">';
        if ($icon !== '') {
            $svg = IconLoader::render($icon, $theme);
            if ($svg !== '') {
                $html .= '<span class="bs6-toast-icon" aria-hidden="true">' . $svg . '</span>';
            }
        } elseif ($theme !== '') {
            $html .= '<span class="bs6-toast-dot bs6-toast-dot-' . $theme . '" aria-hidden="true"></span>';
        }
        $html .= '<strong class="me-auto">' . self::esc($title) . '</strong>';
        if ($subtitle !== '') {
            $html .= '<small class="bs6-toast-subtitle">' . self::esc($subtitle) . '</small>';
        }
        $html .= '<button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>';
        $html .= '</div>';
        $html .= '<div class="toast-body bs6-toast-body">';

        return $html;
    }

    protected function renderClose(array $attrs = []): string
    {
        return '</div></div>';
    }
}
