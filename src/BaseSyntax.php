<?php

declare(strict_types=1);

namespace dokuwiki\plugin\bootstrap6;

use dokuwiki\Extension\SyntaxPlugin;

require_once __DIR__ . '/Attributes.php';
require_once __DIR__ . '/IconLoader.php';

/**
 * Shared base class for HTML-like Bootstrap 6 container and void syntax plugins.
 *
 * @license Apache-2.0
 */
abstract class BaseSyntax extends SyntaxPlugin
{
    /** Tag name (lowercase, e.g. 'alert', 'card', 'icon'). */
    protected string $tagName = '';

    /** True for self-closing void tags (`<icon ... />`, `<progress ... />`). */
    protected bool $isVoid = false;

    /** True for inline tags (`<icon>`, `<badge>`, `<button>`). */
    protected bool $isInline = false;

    /** @var array<int, array<string, string|bool>> */
    private array $openStack = [];

    public function getType(): string
    {
        return $this->isVoid ? 'substition' : ($this->isInline ? 'formatting' : 'container');
    }

    public function getPType(): string
    {
        return $this->isInline || $this->isVoid ? 'normal' : 'stack';
    }

    public function getAllowedTypes(): array
    {
        if ($this->isVoid) {
            return [];
        }
        return ['container', 'formatting', 'substition', 'disabled', 'protected', 'paragraphs'];
    }

    public function getSort(): int
    {
        return 190;
    }

    public function connectTo($mode): void
    {
        $tag = preg_quote($this->tagName, '/');
        if ($this->isVoid) {
            $this->Lexer->addSpecialPattern('<' . $tag . '(?:\s+[^>]*)?\s*/?>', $mode, $this->getModeName());
        } else {
            $this->Lexer->addEntryPattern(
                '<' . $tag . '(?:\s+[^>]*)?>(?=.*?</' . $tag . '>)',
                $mode,
                $this->getModeName()
            );
        }
    }

    public function postConnect(): void
    {
        if (!$this->isVoid) {
            $this->Lexer->addExitPattern('</' . preg_quote($this->tagName, '/') . '>', $this->getModeName());
        }
    }

    public function handle($match, $state, $pos, \Doku_Handler $handler): array
    {
        return match ($state) {
            DOKU_LEXER_ENTER, DOKU_LEXER_SPECIAL => [$state, Attributes::parse($match)],
            DOKU_LEXER_UNMATCHED                 => [$state, $match],
            DOKU_LEXER_EXIT                      => [$state, []],
            default                              => [$state, $match],
        };
    }

    public function render($format, \Doku_Renderer $renderer, $data): bool
    {
        [$state, $payload] = $data;

        if ($format === 'metadata') {
            if ($state === DOKU_LEXER_UNMATCHED && method_exists($renderer, 'cdata')) {
                $renderer->cdata((string) $payload);
            }
            return true;
        }

        if ($format !== 'xhtml') {
            return false;
        }

        if ($state === DOKU_LEXER_SPECIAL) {
            $renderer->doc .= $this->renderSpecial(is_array($payload) ? $payload : []);
            return true;
        }

        if ($state === DOKU_LEXER_ENTER) {
            $attrs = is_array($payload) ? $payload : [];
            $this->openStack[] = $attrs;
            $renderer->doc .= $this->renderOpen($attrs);
            return true;
        }

        if ($state === DOKU_LEXER_UNMATCHED) {
            $renderer->doc .= $renderer->_xmlEntities((string) $payload);
            return true;
        }

        if ($state === DOKU_LEXER_EXIT) {
            $attrs = array_pop($this->openStack) ?? [];
            $renderer->doc .= $this->renderClose($attrs);
            return true;
        }

        return false;
    }

    /**
     * @param array<string, string|bool> $attrs
     */
    protected function renderSpecial(array $attrs): string
    {
        return '';
    }

    /**
     * @param array<string, string|bool> $attrs
     */
    protected function renderOpen(array $attrs): string
    {
        return '';
    }

    /**
     * @param array<string, string|bool> $attrs
     */
    protected function renderClose(array $attrs = []): string
    {
        return '';
    }

    protected function getModeName(): string
    {
        return 'plugin_bootstrap6_' . $this->tagName;
    }

    protected static function esc(string $text): string
    {
        return htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}
