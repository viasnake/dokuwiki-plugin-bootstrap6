<?php

declare(strict_types=1);

/**
 * Automated unit & integration test suite for dokuwiki-plugin-bootstrap6.
 *
 * Tests Attributes parser, IconLoader, all 15 syntax plugins (with minimal DokuWiki stubs),
 * and Migrator legacy bootswrapper/icons conversions.
 *
 * @license Apache-2.0
 */

namespace dokuwiki\Extension {
    if (!class_exists(SyntaxPlugin::class)) {
        abstract class SyntaxPlugin
        {
            public object $Lexer;
        }
    }
}

namespace {
    if (!defined('DOKU_LEXER_ENTER')) {
        define('DOKU_LEXER_ENTER', 1);
        define('DOKU_LEXER_UNMATCHED', 3);
        define('DOKU_LEXER_EXIT', 4);
        define('DOKU_LEXER_SPECIAL', 5);
    }

    if (!class_exists('Doku_Handler')) {
        class Doku_Handler {}
    }

    if (!class_exists('Doku_Renderer')) {
        class Doku_Renderer
        {
            public string $doc = '';
            public string $metaText = '';
            public function _xmlEntities(string $s): string
            {
                return htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
            }
            public function cdata(string $s): void
            {
                $this->metaText .= $s;
            }
        }
    }

    require_once dirname(__DIR__) . '/src/Attributes.php';
    require_once dirname(__DIR__) . '/src/IconLoader.php';
    require_once dirname(__DIR__) . '/src/BaseSyntax.php';
    require_once dirname(__DIR__) . '/src/Migrator.php';

    use dokuwiki\plugin\bootstrap6\Attributes;
    use dokuwiki\plugin\bootstrap6\IconLoader;
    use dokuwiki\plugin\bootstrap6\Migrator;

    $passes = 0;
    $failures = [];

    function check(bool $cond, string $msg): void
    {
        global $passes, $failures;
        if ($cond) {
            $passes++;
        } else {
            $failures[] = $msg;
            fwrite(STDERR, "FAIL: {$msg}\n");
        }
    }

    // -----------------------------------------------------------------------
    // 1. Attributes parser & sanitizers
    // -----------------------------------------------------------------------
    $parsed = Attributes::parse('<alert theme="warning" title="Hello World" dismissible>');
    check(($parsed['theme'] ?? null) === 'warning', 'Attributes::parse extracts double-quoted value');
    check(($parsed['title'] ?? null) === 'Hello World', 'Attributes::parse preserves spaces inside quotes');
    check(($parsed['dismissible'] ?? null) === true, 'Attributes::parse extracts bare boolean flag');

    check(Attributes::theme(['theme' => 'success']) === 'success', 'Attributes::theme accepts valid theme');
    check(Attributes::theme(['type' => 'default']) === 'secondary', 'Attributes::theme maps default -> secondary');
    check(Attributes::theme(['theme' => 'javascript:evil'], 'info') === 'info', 'Attributes::theme rejects invalid theme');
    check(Attributes::cssLength('24') === '24px', 'Attributes::cssLength appends px to bare integer');
    check(Attributes::cssLength('1.25rem') === '1.25rem', 'Attributes::cssLength accepts rem');
    check(Attributes::cssLength('10px;background:red') === '', 'Attributes::cssLength rejects CSS injection');
    check(
        Attributes::colClasses(['xs' => '12', 'md' => '6', 'lg' => 'auto']) === ['col-12', 'md:col-6', 'lg:col-auto'],
        'Attributes::colClasses emits Bootstrap 6 prefix classes'
    );

    // -----------------------------------------------------------------------
    // 2. IconLoader
    // -----------------------------------------------------------------------
    check(IconLoader::exists('info-circle'), 'IconLoader finds bundled info-circle SVG');
    check(!IconLoader::exists('../../etc/passwd'), 'IconLoader rejects path traversal');
    $svg = IconLoader::render('star-fill', 'warning', '20', 'Favorite');
    check(str_contains($svg, 'bs6-icon-warning'), 'IconLoader applies theme class');
    check(str_contains($svg, 'width:20px;height:20px;'), 'IconLoader applies safe size style');
    check(str_contains($svg, 'role="img" aria-label="Favorite"'), 'IconLoader applies accessible label');

    // -----------------------------------------------------------------------
    // 3. All 15 Syntax Components Rendering
    // -----------------------------------------------------------------------
    $root = dirname(__DIR__);
    foreach (glob($root . '/syntax/*.php') ?: [] as $file) {
        require_once $file;
    }

    function renderPair(object $plugin, string $openTag, string $innerText): string
    {
        $handler = new Doku_Handler();
        $renderer = new Doku_Renderer();
        $plugin->render('xhtml', $renderer, $plugin->handle($openTag, DOKU_LEXER_ENTER, 0, $handler));
        $plugin->render('xhtml', $renderer, $plugin->handle($innerText, DOKU_LEXER_UNMATCHED, 0, $handler));
        $plugin->render('xhtml', $renderer, $plugin->handle('', DOKU_LEXER_EXIT, 0, $handler));
        return $renderer->doc;
    }

    function renderVoid(object $plugin, string $tag): string
    {
        $handler = new Doku_Handler();
        $renderer = new Doku_Renderer();
        $plugin->render('xhtml', $renderer, $plugin->handle($tag, DOKU_LEXER_SPECIAL, 0, $handler));
        return $renderer->doc;
    }

    Attributes::resetCounter();

    $iconOut = renderVoid(new syntax_plugin_bootstrap6_icon(), '<icon name="rocket-takeoff" theme="primary" size="1.5rem" />');
    check(str_contains($iconOut, '<svg') && str_contains($iconOut, 'bs6-icon-primary'), '<icon> renders inline SVG');

    $alertOut = renderPair(new syntax_plugin_bootstrap6_alert(), '<alert theme="danger" dismissible icon="exclamation-triangle">', 'Danger!');
    check(str_contains($alertOut, 'alert theme-danger') && str_contains($alertOut, 'data-bs-dismiss="alert"'), '<alert> renders BS6 dismissible alert');

    $calloutOut = renderPair(new syntax_plugin_bootstrap6_callout(), '<callout theme="warning" title="Note" icon="info-circle">', 'Body');
    check(str_contains($calloutOut, 'bs6-callout-warning') && str_contains($calloutOut, 'Note'), '<callout> renders titled callout');

    $cardOut = renderPair(new syntax_plugin_bootstrap6_card(), '<card title="Head" subtitle="Sub" footer="Foot" theme="info">', 'Content');
    check(
        str_contains($cardOut, 'bs6-card-info')
        && str_contains($cardOut, 'bs6-card-title">Head')
        && str_contains($cardOut, 'bs6-card-footer">Foot'),
        '<card> renders header, subtitle, body, and footer'
    );

    // Nested card footer stack safety
    $cardPlugin = new syntax_plugin_bootstrap6_card();
    $h = new Doku_Handler();
    $r = new Doku_Renderer();
    $cardPlugin->render('xhtml', $r, $cardPlugin->handle('<card title="Outer" footer="OuterFoot">', DOKU_LEXER_ENTER, 0, $h));
    $cardPlugin->render('xhtml', $r, $cardPlugin->handle('<card title="Inner" footer="InnerFoot">', DOKU_LEXER_ENTER, 0, $h));
    $cardPlugin->render('xhtml', $r, $cardPlugin->handle('', DOKU_LEXER_EXIT, 0, $h));
    $cardPlugin->render('xhtml', $r, $cardPlugin->handle('', DOKU_LEXER_EXIT, 0, $h));
    check(
        strpos($r->doc, 'InnerFoot') < strpos($r->doc, 'OuterFoot'),
        '<card> maintains stack order when nested'
    );

    $colOut = renderPair(new syntax_plugin_bootstrap6_col(), '<col md="6" lg="4">', 'Column');
    check(str_contains($colOut, 'md:col-6 lg:col-4'), '<col> renders BS6 prefix grid classes');

    $badgeOut = renderPair(new syntax_plugin_bootstrap6_badge(), '<badge theme="success" variant="subtle" pill>', 'New');
    check(str_contains($badgeOut, 'badge theme-success') && str_contains($badgeOut, 'badge-subtle') && str_contains($badgeOut, 'rounded-pill'), '<badge> renders BS6 badge');

    $btnOut = renderPair(new syntax_plugin_bootstrap6_button(), '<button theme="primary" variant="outline" size="sm">', 'Link');
    check(str_contains($btnOut, 'bs6-btn-outline theme-primary bs6-btn-sm'), '<button> renders BS6 button wrapper');

    $progOut = renderVoid(new syntax_plugin_bootstrap6_progress(), '<progress value="75" max="100" theme="success" label="75%" striped />');
    check(str_contains($progOut, 'width:75%') && str_contains($progOut, 'progress-bar theme-success progress-bar-striped'), '<progress> renders BS6 progress bar');

    $accItemOut = renderPair(new syntax_plugin_bootstrap6_item(), '<item title="Q1" open>', 'Answer');
    check(str_contains($accItemOut, '<details class="accordion-item bs6-accordion-item" open>') && str_contains($accItemOut, '<summary'), '<item> renders native <details> accordion item');

    $dlgOut = renderPair(new syntax_plugin_bootstrap6_dialog(), '<dialog title="Confirm" button="Open" theme="danger">', 'Are you sure?');
    check(str_contains($dlgOut, 'data-bs-toggle="dialog"') && str_contains($dlgOut, '<dialog class="dialog bs6-dialog"'), '<dialog> renders native BS6 <dialog>');

    $tabOut = renderPair(new syntax_plugin_bootstrap6_tab(), '<tab title="First" active>', 'Tab body');
    check(str_contains($tabOut, 'data-bs6-tab-title="First"') && str_contains($tabOut, 'data-bs6-tab-active="1"'), '<tab> renders progressive tab pane');

    $drawerOut = renderPair(new syntax_plugin_bootstrap6_drawer(), '<drawer title="Notes" button="Open Drawer" placement="end">', 'Drawer body');
    check(str_contains($drawerOut, 'data-bs-toggle="drawer"') && str_contains($drawerOut, 'drawer drawer-end bs6-drawer'), '<drawer> renders native BS6 drawer');

    $collapseOut = renderPair(new syntax_plugin_bootstrap6_collapse(), '<collapse title="More" open>', 'Hidden details');
    check(str_contains($collapseOut, '<details class="bs6-collapse" open>') && str_contains($collapseOut, 'More'), '<collapse> renders standalone native <details>');

    $tooltipOut = renderPair(new syntax_plugin_bootstrap6_tooltip(), '<tooltip text="Hint" placement="bottom">', 'Hover');
    check(str_contains($tooltipOut, 'data-bs-toggle="tooltip"') && str_contains($tooltipOut, 'data-bs-title="Hint"'), '<tooltip> renders BS6 tooltip trigger');

    $popoverOut = renderPair(new syntax_plugin_bootstrap6_popover(), '<popover title="Help" content="Details">', 'Click');
    check(str_contains($popoverOut, 'data-bs-toggle="popover"') && str_contains($popoverOut, 'data-bs-content="Details"'), '<popover> renders BS6 popover trigger');

    $toastOut = renderPair(new syntax_plugin_bootstrap6_toast(), '<toast title="Saved" button="Notify" theme="success">', 'Done!');
    check(str_contains($toastOut, 'data-bs6-toast-target="#') && str_contains($toastOut, 'bs6-toast-success'), '<toast> renders triggered BS6 toast');

    $carouselOut = renderPair(new syntax_plugin_bootstrap6_carousel(), '<carousel indicators controls>', '');
    check(str_contains($carouselOut, 'bs6-carousel') && str_contains($carouselOut, 'data-bs6-indicators="1"'), '<carousel> renders BS6 carousel container');

    $textOut = renderPair(new syntax_plugin_bootstrap6_text(), '<text theme="warning" size="lead">', 'Lead text');
    check(str_contains($textOut, 'bs6-text-warning bs6-text-lead'), '<text> renders themed lead text');

    $textSizedOut = renderPair(new syntax_plugin_bootstrap6_text(), '<text theme="warning" size="30px" background="primary">', 'Big');
    check(str_contains($textSizedOut, 'bs6-text-bg-primary bs6-text-warning') && str_contains($textSizedOut, 'font-size:30px;'), '<text> renders CSS length size and background theme');

    $listOut = renderPair(new syntax_plugin_bootstrap6_list(), '<list flush numbered>', 'Items');
    check(str_contains($listOut, 'bs6-list-group bs6-list-flush bs6-list-numbered'), '<list> renders BS6 list group wrapper');

    $stickyOut = renderPair(new syntax_plugin_bootstrap6_sticky(), '<sticky top="100px" right="24px">', 'Shortcut');
    check(
        str_contains($stickyOut, 'bs6-sticky bs6-sticky-floating')
        && str_contains($stickyOut, '--bs6-sticky-top:100px')
        && str_contains($stickyOut, '--bs6-sticky-right:24px'),
        '<sticky> renders floating CSS sticky panel'
    );

    // XSS escaping check
    $xssOut = renderPair(new syntax_plugin_bootstrap6_card(), '<card title="<script>alert(1)</script>">', 'Safe');
    check(!str_contains($xssOut, '<script>alert(1)</script>') && str_contains($xssOut, '&lt;script&gt;'), '<card> escapes XSS in title attribute');

    // Metadata rendering (preserves inner plain text for DokuWiki abstracts & RSS)
    $metaHandler = new Doku_Handler();
    $metaRenderer = new Doku_Renderer();
    $alertPlugin = new syntax_plugin_bootstrap6_alert();
    $alertPlugin->render('metadata', $metaRenderer, $alertPlugin->handle('<alert theme="info">', DOKU_LEXER_ENTER, 0, $metaHandler));
    $alertPlugin->render('metadata', $metaRenderer, $alertPlugin->handle('Important abstract text', DOKU_LEXER_UNMATCHED, 0, $metaHandler));
    $alertPlugin->render('metadata', $metaRenderer, $alertPlugin->handle('', DOKU_LEXER_EXIT, 0, $metaHandler));
    check($metaRenderer->metaText === 'Important abstract text', 'BaseSyntax forwards unmatched text to metadata renderer');

    // Edge cases: icon-only callout, subtitle-only card, secondary card, click-toggle popover, low-pct progress label, same bg/theme text, dismissible sticky
    $calloutIconOnly = renderPair(new syntax_plugin_bootstrap6_callout(), '<callout theme="success" icon="check-circle">', 'No title');
    check(str_contains($calloutIconOnly, 'bs6-callout-has-icon') && str_contains($calloutIconOnly, '<svg'), '<callout> renders icon even when title is omitted');

    $cardSubOnly = renderPair(new syntax_plugin_bootstrap6_card(), '<card subtitle="Sub only" theme="secondary">', 'Body');
    check(str_contains($cardSubOnly, 'bs6-card-secondary') && str_contains($cardSubOnly, 'bs6-card-subtitle">Sub only'), '<card> renders subtitle without title and supports secondary theme');

    check(str_contains($popoverOut, 'data-bs-trigger="click"'), '<popover> uses click trigger for clean toggle');

    $progLowOut = renderVoid(new syntax_plugin_bootstrap6_progress(), '<progress value="5" theme="info" label="5% Complete" />');
    check(str_contains($progLowOut, 'bs6-progress-label" aria-hidden="true">5% Complete'), '<progress> uses unclipped overlay label for low percentages');

    $textSameOut = renderPair(new syntax_plugin_bootstrap6_text(), '<text theme="primary" background="primary">', 'Readable');
    check(str_contains($textSameOut, 'bs6-text-bg-primary') && !str_contains($textSameOut, 'bs6-text-primary'), '<text> drops redundant foreground class when theme matches background');

    check(str_contains($stickyOut, 'bs6-sticky-dismissible'), '<sticky> adds dismissible class when close button is rendered');

    // -----------------------------------------------------------------------
    // 4. Migrator (legacy bootswrapper + icons -> BS6 HTML-like syntax)
    // -----------------------------------------------------------------------
    $legacySample = <<<'WIKI'
<alert type="info" dismiss="true">
Hello {{fa>info-sign}} and {{glyphicon>ok?24}} and {{bi>star-fill}}
</alert>

<panel type="primary" title="My Panel">
<panelbody>
Body text with <label type="success">OK</label>
</panelbody>
</panel>

<well>Note inside well</well>
<modal title="Old Modal">Modal body</modal>
<progress><bar value="60" type="success" showvalue="true" /></progress>

<accordion>
<panel title="Enchant 1">Effect 1</panel>
<panel title="Enchant 2">Effect 2</panel>
</accordion>
<tooltip title="Damage boost">Sharpness</tooltip>
<text type="warning" size="30px" background="primary">Big</text>
<carousel><slide>One</slide><slide>Two</slide></carousel>

<code html>
<panel type="danger">Do not touch code blocks {{fa>home}}</panel>
</code>

<affix offset-top="50" position-top="100" position-right="100">Legacy affix</affix>
<thumbnail>Legacy thumbnail</thumbnail>
{{fa>nonexistent-xyz-icon}}
WIKI;

    $mig = Migrator::migrate($legacySample);
    check($mig['changes'] >= 10, 'Migrator counts legacy conversions accurately');
    check(str_contains($mig['text'], '<alert theme="info" dismissible>'), 'Migrator converts <alert type=... dismiss="true">');
    check(str_contains($mig['text'], '<icon name="info-circle-fill" />'), 'Migrator converts {{fa>info-sign}}');
    check(str_contains($mig['text'], '<icon name="check-lg" size="24" />'), 'Migrator converts {{glyphicon>ok?24}}');
    check(str_contains($mig['text'], '<icon name="star-fill" />'), 'Migrator converts {{bi>star-fill}}');
    check(str_contains($mig['text'], '<card theme="primary" title="My Panel">') && !str_contains($mig['text'], '<panelbody>'), 'Migrator converts <panel> + strips <panelbody>');
    check(str_contains($mig['text'], '<badge theme="success">OK</badge>'), 'Migrator converts <label> -> <badge>');
    check(str_contains($mig['text'], '<callout>Note inside well</callout>'), 'Migrator converts <well> -> <callout>');
    check(str_contains($mig['text'], '<dialog title="Old Modal">Modal body</dialog>'), 'Migrator converts <modal> -> <dialog>');
    check(str_contains($mig['text'], '<progress value="60" theme="success" label="60%" />'), 'Migrator flattens <progress><bar .../></progress>');
    check(str_contains($mig['text'], '<item title="Enchant 1">Effect 1</item>') && str_contains($mig['text'], '<item title="Enchant 2">Effect 2</item>'), 'Migrator converts <panel> inside <accordion> -> <item>');
    check(str_contains($mig['text'], '<tooltip text="Damage boost">Sharpness</tooltip>'), 'Migrator normalizes <tooltip title=...> -> text=');
    check(str_contains($mig['text'], '<text theme="warning" size="30px" background="primary">Big</text>'), 'Migrator preserves <text> CSS size and background');
    check(str_contains($mig['text'], "One\n\n----\n\nTwo"), 'Migrator flattens <slide> into ---- separators');
    check(str_contains($mig['text'], '<panel type="danger">Do not touch code blocks {{fa>home}}</panel>'), 'Migrator preserves <code> blocks verbatim');
    check(str_contains($mig['text'], '<sticky top="100px" right="100px">Legacy affix</sticky>'), 'Migrator converts <affix> -> <sticky>');
    check(count($mig['warnings']) === 2, 'Migrator reports warnings for <thumbnail> and unmapped icon');

    echo "Passed: {$passes}, Failed: " . count($failures) . "\n";
    exit(count($failures) === 0 ? 0 : 1);
}
