<?php

declare(strict_types=1);

use dokuwiki\plugin\bootstrap6\Attributes;
use dokuwiki\plugin\bootstrap6\BaseSyntax;

require_once dirname(__DIR__) . '/src/BaseSyntax.php';

/**
 * Bootstrap 6 Progress Bar: `<progress value="75" max="100" theme="success" label="75%" />`
 *
 * @license Apache-2.0
 */
class syntax_plugin_bootstrap6_progress extends BaseSyntax
{
    protected string $tagName = 'progress';
    protected bool $isVoid = true;
    protected bool $isInline = false;

    protected function renderSpecial(array $attrs): string
    {
        $max = max(1.0, (float) Attributes::str($attrs, 'max', '100'));
        $val = max(0.0, min($max, (float) Attributes::str($attrs, 'value', '0')));
        $pct = round(($val / $max) * 100, 2);

        $theme = Attributes::theme($attrs, 'primary');
        $label = Attributes::str($attrs, 'label');
        $striped = Attributes::flag($attrs, 'striped');
        $animated = Attributes::flag($attrs, 'animated');

        $barClasses = ['progress-bar', 'theme-' . $theme];
        if ($striped || $animated) {
            $barClasses[] = 'progress-bar-striped';
        }
        if ($animated) {
            $barClasses[] = 'progress-bar-animated';
        }

        $ariaLabel = $label !== '' ? self::esc($label) : ($pct . '%');
        $useOverlayLabel = ($label !== '' && $pct < 15.0);

        return '<div class="progress bs6-progress" role="progressbar" aria-label="' . $ariaLabel
            . '" aria-valuenow="' . $val . '" aria-valuemin="0" aria-valuemax="' . $max . '">'
            . '<div class="' . implode(' ', $barClasses) . '" style="width:' . $pct . '%">'
            . (!$useOverlayLabel && $label !== '' ? self::esc($label) : '')
            . '</div>'
            . ($useOverlayLabel ? '<span class="bs6-progress-label" aria-hidden="true">' . self::esc($label) . '</span>' : '')
            . '</div>';
    }
}
