<?php

declare(strict_types=1);

use dokuwiki\plugin\bootstrap6\Attributes;
use dokuwiki\plugin\bootstrap6\BaseSyntax;

require_once dirname(__DIR__) . '/src/BaseSyntax.php';

/**
 * Bootstrap 6 Badge: `<badge theme="primary" variant="subtle" pill>New</badge>`
 *
 * @license Apache-2.0
 */
class syntax_plugin_bootstrap6_badge extends BaseSyntax
{
    protected string $tagName = 'badge';
    protected bool $isInline = true;

    protected function renderOpen(array $attrs): string
    {
        $theme = Attributes::theme($attrs, 'secondary');
        $variant = Attributes::variant($attrs, ['solid', 'subtle', 'outline'], 'subtle');

        $classes = ['badge', 'theme-' . $theme, 'bs6-badge'];
        if ($variant === 'subtle') {
            $classes[] = 'badge-subtle';
        } elseif ($variant === 'outline') {
            $classes[] = 'badge-outline';
        }
        if (Attributes::flag($attrs, 'pill')) {
            $classes[] = 'rounded-pill';
        }

        return '<span class="' . implode(' ', $classes) . '">';
    }

    protected function renderClose(array $attrs = []): string
    {
        return '</span>';
    }
}
