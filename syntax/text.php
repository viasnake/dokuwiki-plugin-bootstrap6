<?php

declare(strict_types=1);

use dokuwiki\plugin\bootstrap6\Attributes;
use dokuwiki\plugin\bootstrap6\BaseSyntax;

require_once dirname(__DIR__) . '/src/BaseSyntax.php';

/**
 * Semantic text styling: `<text theme="warning" size="lead" background="primary">Highlighted text</text>`
 * Supports preset sizes (`sm`, `lg`, `lead`) as well as safe CSS lengths (`20px`, `1.25rem`).
 *
 * @license Apache-2.0
 */
class syntax_plugin_bootstrap6_text extends BaseSyntax
{
    protected string $tagName = 'text';
    protected bool $isInline = true;

    protected function renderOpen(array $attrs): string
    {
        $rawTheme = strtolower(Attributes::str($attrs, 'theme', Attributes::str($attrs, 'type')));
        $theme = $rawTheme === 'muted' ? 'muted' : Attributes::theme($attrs);
        $rawBg = Attributes::str($attrs, 'background', Attributes::str($attrs, 'bg'));
        $bg = $rawBg !== '' ? Attributes::theme(['theme' => $rawBg]) : '';
        $size = strtolower(Attributes::str($attrs, 'size'));

        $classes = ['bs6-text'];
        if ($bg !== '') {
            $classes[] = 'bs6-text-bg-' . $bg;
        }
        if ($theme !== '' && $theme !== $bg) {
            $classes[] = 'bs6-text-' . $theme;
        }

        $style = '';
        if (in_array($size, ['sm', 'lg', 'lead'], true)) {
            $classes[] = 'bs6-text-' . $size;
        } elseif ($size !== '') {
            $cssLen = Attributes::cssLength($size);
            if ($cssLen !== '') {
                $style = ' style="font-size:' . $cssLen . ';"';
            }
        }

        return '<span class="' . implode(' ', $classes) . '"' . $style . '>';
    }

    protected function renderClose(array $attrs = []): string
    {
        return '</span>';
    }
}
