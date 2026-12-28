<?php

declare(strict_types=1);

namespace dokuwiki\plugin\bootstrap6;

require_once __DIR__ . '/Attributes.php';
require_once __DIR__ . '/IconLoader.php';

/**
 * Deterministic migrator from legacy `bootswrapper` and `icons` wiki syntax
 * to clean HTML-like Bootstrap 6 plugin syntax.
 *
 * Preserves <code>, <file>, <nowiki>, and %%...%% blocks verbatim.
 *
 * @license Apache-2.0
 */
final class Migrator
{
    /** Common legacy Font Awesome / Glyphicon / Material icon names -> Bootstrap Icons */
    private const ICON_MAP = [
        'ok'                   => 'check-lg',
        'ok-sign'              => 'check-circle-fill',
        'ok-circle'            => 'check-circle',
        'remove'               => 'x-lg',
        'remove-sign'          => 'x-circle-fill',
        'remove-circle'        => 'x-circle',
        'times'                => 'x-lg',
        'times-circle'         => 'x-circle-fill',
        'warning-sign'         => 'exclamation-triangle-fill',
        'exclamation-sign'     => 'exclamation-circle-fill',
        'info-sign'            => 'info-circle-fill',
        'question-sign'        => 'question-circle-fill',
        'home'                 => 'house',
        'user'                 => 'person',
        'users'                => 'people',
        'cog'                  => 'gear',
        'cogs'                 => 'gear',
        'wrench'               => 'wrench',
        'edit'                 => 'pencil-square',
        'pencil'               => 'pencil',
        'trash'                => 'trash',
        'trash-alt'            => 'trash',
        'plus'                 => 'plus-lg',
        'minus'                => 'dash-lg',
        'download-alt'         => 'download',
        'upload'               => 'upload',
        'external-link'        => 'box-arrow-up-right',
        'external-link-alt'    => 'box-arrow-up-right',
        'link'                 => 'link-45deg',
        'file'                 => 'file-earmark-text',
        'file-alt'             => 'file-earmark-text',
        'folder'               => 'folder',
        'folder-open'          => 'folder2-open',
        'calendar'             => 'calendar3',
        'clock'                => 'clock',
        'history'              => 'clock-history',
        'comment'              => 'chat-left-text',
        'comments'             => 'chat-dots',
        'envelope'             => 'envelope',
        'bell'                 => 'bell',
        'lock'                 => 'lock',
        'unlock'               => 'unlock',
        'key'                  => 'key',
        'shield'               => 'shield-check',
        'shield-alt'           => 'shield-check',
        'star'                 => 'star-fill',
        'heart'                => 'heart-fill',
        'bookmark'             => 'bookmark',
        'tag'                  => 'tag',
        'tags'                 => 'tags',
        'list'                 => 'list-ul',
        'th-list'              => 'list-ul',
        'table'                => 'table',
        'code'                 => 'code-slash',
        'terminal'             => 'terminal',
        'server'               => 'server',
        'database'             => 'database',
        'globe'                => 'globe',
        'map-marker'           => 'geo-alt',
        'map-marker-alt'       => 'geo-alt',
        'play'                 => 'play-fill',
        'pause'                => 'pause-fill',
        'stop'                 => 'stop-fill',
        'sync'                 => 'arrow-repeat',
        'refresh'              => 'arrow-clockwise',
        'print'                => 'printer',
        'image'                => 'image',
        'picture'              => 'image',
        'camera'               => 'camera',
        'video'                => 'camera-video',
        'music'                => 'music-note',
        'volume-up'            => 'volume-up',
        'gamepad'              => 'controller',
        'trophy'               => 'trophy',
        'gift'                 => 'gift',
        'shopping-cart'        => 'cart',
        'lightbulb'            => 'lightbulb',
        'fire'                 => 'fire',
        'bolt'                 => 'lightning-fill',
        'rocket'               => 'rocket-takeoff',
        'discord'              => 'discord',
        'github'               => 'github',
        'twitter'              => 'twitter-x',
        'youtube'              => 'youtube',
    ];

    /** Legacy tags that require manual review */
    private const MANUAL_REVIEW_TAGS = ['thumbnail', 'nav', 'pills'];

    /**
     * Convert legacy `bootswrapper` and `icons` syntax in a single wiki page.
     *
     * @return array{text: string, changes: int, warnings: string[]}
     */
    public static function migrate(string $source): array
    {
        $warnings = [];
        $changes = 0;

        // 1. Protect code/file/nowiki/%% blocks from modification
        $protected = [];
        $work = preg_replace_callback(
            '/<(code|file|nowiki)\b[^>]*>.*?<\/\1>|%%.*?%%/is',
            static function (array $m) use (&$protected): string {
                $token = "\x00BS6_PROTECT_" . count($protected) . "\x00";
                $protected[$token] = $m[0];
                return $token;
            },
            $source
        ) ?? $source;

        // 1b. Convert legacy <panel> children inside <accordion>...</accordion> -> <item>
        // Also strip empty `<panel ...></panel>` hacks used in BS3 to force open state.
        $work = preg_replace_callback(
            '/<accordion\b[^>]*>.*?<\/accordion>/is',
            static function (array $m) use (&$changes): string {
                $emptyCount = 0;
                $inner = preg_replace('/<panel\b[^>]*>\s*<\/panel\s*>/i', '', $m[0], -1, $emptyCount) ?? $m[0];
                $changes += $emptyCount;

                $inner = preg_replace_callback(
                    '/<panel(\b[^>]*)>/i',
                    static function (array $pm) use (&$changes): string {
                        $attrs = Attributes::parse('<panel' . $pm[1] . '>');
                        $normalized = self::normalizeTagAttributes('panel', 'item', $attrs);
                        $changes++;
                        return '<item' . ($normalized !== '' ? ' ' . $normalized : '') . '>';
                    },
                    $inner
                ) ?? $inner;
                $closeCount = 0;
                $inner = preg_replace('/<\/panel\s*>/i', '</item>', $inner, -1, $closeCount) ?? $inner;
                $changes += $closeCount;
                return $inner;
            },
            $work
        ) ?? $work;

        // 1c. Trim accidental blank lines right inside inline <badge> tags (prevents DokuWiki paragraph split)
        $badgeTrimCount = 0;
        $work = preg_replace('/<badge(\b[^>]*)>\s*\n\s*/i', '<badge$1>', $work, -1, $badgeTrimCount) ?? $work;
        $changes += $badgeTrimCount;

        // 2. Rename simple container tags + normalize attributes (`type=` -> `theme=`, `dismiss="true"` -> `dismissible`)
        $tagRenames = [
            'alert'     => 'alert',
            'callout'   => 'callout',
            'panel'     => 'card',
            'well'      => 'callout',
            'jumbotron' => 'card',
            'label'     => 'badge',
            'badge'     => 'badge',
            'btn'       => 'button',
            'button'    => 'button',
            'modal'     => 'dialog',
            'column'    => 'col',
            'pane'      => 'tab',
            'collapse'  => 'collapse',
            'text'      => 'text',
            'lead'      => 'text',
            'list'      => 'list',
            'tooltip'   => 'tooltip',
            'popover'   => 'popover',
            'carousel'  => 'carousel',
            'affix'     => 'sticky',
        ];

        foreach ($tagRenames as $old => $new) {
            $oldQ = preg_quote($old, '/');

            // Opening tags
            $work = preg_replace_callback(
                '/<' . $oldQ . '(\b[^>]*)>/i',
                static function (array $m) use ($old, $new, &$changes): string {
                    $attrs = Attributes::parse('<' . $old . $m[1] . '>');
                    $normalized = self::normalizeTagAttributes($old, $new, $attrs);
                    $rebuilt = '<' . $new . ($normalized !== '' ? ' ' . $normalized : '') . '>';
                    if ($rebuilt !== $m[0]) {
                        $changes++;
                    }
                    return $rebuilt;
                },
                $work
            ) ?? $work;

            // Closing tags (only when tag name changed)
            if ($old !== $new) {
                $count = 0;
                $work = preg_replace('/<\/' . $oldQ . '\s*>/i', '</' . $new . '>', $work, -1, $count) ?? $work;
                $changes += $count;
            }
        }

        // 3. Remove legacy <panelbody> / </panelbody> wrappers (BS6 <card> renders card-body automatically)
        $pbCount = 0;
        $work = preg_replace('/<\/?panelbody\b[^>]*>/i', '', $work, -1, $pbCount) ?? $work;
        $changes += $pbCount;

        // 3b. Flatten legacy <slide> wrappers inside <carousel> into `----` separators
        $slideSepCount = 0;
        $work = preg_replace('/<\/slide>\s*<slide\b[^>]*>/i', "\n\n----\n\n", $work, -1, $slideSepCount) ?? $work;
        $slideOuterCount = 0;
        $work = preg_replace('/<\/?slide\b[^>]*>/i', '', $work, -1, $slideOuterCount) ?? $work;
        $changes += $slideSepCount + $slideOuterCount;

        // 4. Flatten legacy `<progress><bar value="50" type="success" .../></progress>` -> `<progress value="50" theme="success" />`
        $work = preg_replace_callback(
            '/<progress\b[^>]*>\s*<bar\b([^>]*)\/?>\s*(?:<\/bar>\s*)?<\/progress>/is',
            static function (array $m) use (&$changes): string {
                $attrs = Attributes::parse('<bar' . $m[1] . '>');
                $normalized = self::normalizeTagAttributes('bar', 'progress', $attrs);
                $changes++;
                return '<progress' . ($normalized !== '' ? ' ' . $normalized : '') . ' />';
            },
            $work
        ) ?? $work;

        // 5. Convert legacy icons plugin syntax: `{{bi>star?24}}`, `{{fa>info-circle}}`, `{{glyphicon>ok}}`
        $work = preg_replace_callback(
            '/\{\{(bi|fa|fas|far|fab|glyphicon|mdi)>([a-zA-Z0-9_-]+)(?:\?([^}]*))?\}\}/',
            static function (array $m) use (&$changes, &$warnings): string {
                $pack = strtolower($m[1]);
                $rawName = strtolower($m[2]);
                $params = trim($m[3] ?? '');

                $targetName = self::resolveBootstrapIcon($pack, $rawName);
                if ($targetName === null) {
                    $warnings[] = "Unmapped icon syntax kept as-is: {$m[0]}";
                    return $m[0];
                }

                $parts = ['name="' . $targetName . '"'];
                if ($params !== '') {
                    foreach (preg_split('/[&\s]+/', $params) ?: [] as $part) {
                        if (preg_match('/^\d+(px|rem|em)?$/', $part)) {
                            $parts[] = 'size="' . $part . '"';
                        } elseif (preg_match('/^size=([0-9.]+(?:px|rem|em)?)$/', $part, $sm)) {
                            $parts[] = 'size="' . $sm[1] . '"';
                        }
                    }
                }

                $changes++;
                return '<icon ' . implode(' ', $parts) . ' />';
            },
            $work
        ) ?? $work;

        // 6. Detect any remaining legacy tags requiring manual review
        foreach (self::MANUAL_REVIEW_TAGS as $legacyTag) {
            if (preg_match('/<' . preg_quote($legacyTag, '/') . '\b/i', $work)) {
                $warnings[] = "Legacy <{$legacyTag}> tag detected (manual review recommended)";
            }
        }

        // 7. Restore protected blocks verbatim
        if (!empty($protected)) {
            $work = strtr($work, $protected);
        }

        return [
            'text'     => $work,
            'changes'  => $changes,
            'warnings' => array_values(array_unique($warnings)),
        ];
    }

    /**
     * @param array<string, string|bool> $attrs
     */
    private static function normalizeTagAttributes(string $oldTag, string $newTag, array $attrs): string
    {
        $out = [];

        if ($oldTag === 'lead') {
            $out['size'] = 'lead';
        }

        foreach ($attrs as $key => $val) {
            if ($key === 'type') {
                $theme = Attributes::theme(['type' => $val]);
                if ($theme !== '') {
                    $out['theme'] = $theme;
                }
                continue;
            }
            if ($key === 'dismiss') {
                if (Attributes::flag(['dismiss' => $val], 'dismiss')) {
                    $out['dismissible'] = true;
                }
                continue;
            }
            if ($oldTag === 'bar' && $key === 'showvalue') {
                if (Attributes::flag(['showvalue' => $val], 'showvalue') && isset($attrs['value'])) {
                    $out['label'] = (string) $attrs['value'] . '%';
                }
                continue;
            }
            if ($oldTag === 'tooltip' && $key === 'title' && !isset($attrs['text'])) {
                $out['text'] = $val;
                continue;
            }
            if ($oldTag === 'affix') {
                if ($key === 'position-top' || ($key === 'offset-top' && !isset($attrs['position-top']))) {
                    $len = Attributes::cssLength((string) $val);
                    if ($len !== '') {
                        $out['top'] = $len;
                    }
                } elseif ($key === 'position-bottom' || ($key === 'offset-bottom' && !isset($attrs['position-bottom']))) {
                    $len = Attributes::cssLength((string) $val);
                    if ($len !== '') {
                        $out['bottom'] = $len;
                    }
                } elseif ($key === 'position-right') {
                    $len = Attributes::cssLength((string) $val);
                    if ($len !== '') {
                        $out['right'] = $len;
                    }
                } elseif ($key === 'position-left') {
                    $len = Attributes::cssLength((string) $val);
                    if ($len !== '') {
                        $out['left'] = $len;
                    }
                }
                continue;
            }
            if ($key === 'theme') {
                $theme = Attributes::theme(['theme' => $val]);
                if ($theme !== '') {
                    $out['theme'] = $theme;
                }
                continue;
            }
            $out[$key] = $val;
        }

        $chunks = [];
        foreach ($out as $k => $v) {
            if ($v === true) {
                $chunks[] = $k;
            } elseif (is_string($v)) {
                $escaped = str_replace('"', '&quot;', $v);
                $chunks[] = $k . '="' . $escaped . '"';
            }
        }

        return implode(' ', $chunks);
    }

    private static function resolveBootstrapIcon(string $pack, string $name): ?string
    {
        if ($pack === 'bi' && IconLoader::exists($name)) {
            return $name;
        }
        if (isset(self::ICON_MAP[$name]) && IconLoader::exists(self::ICON_MAP[$name])) {
            return self::ICON_MAP[$name];
        }
        if (IconLoader::exists($name)) {
            return $name;
        }
        return null;
    }
}
