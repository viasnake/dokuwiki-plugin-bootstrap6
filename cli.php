<?php

declare(strict_types=1);

use dokuwiki\Extension\CLIPlugin;
use dokuwiki\plugin\bootstrap6\Migrator;
use splitbrain\phpcli\Options;

require_once __DIR__ . '/src/Migrator.php';

/**
 * CLI utility for migrating legacy `bootswrapper` / `icons` syntax to Bootstrap 6 plugin syntax
 * and searching bundled Bootstrap Icons.
 *
 * Usage:
 *   php bin/plugin.php bootstrap6 migrate --dry-run
 *   php bin/plugin.php bootstrap6 migrate --apply
 *   php bin/plugin.php bootstrap6 icons [query]
 *
 * @license Apache-2.0
 */
class cli_plugin_bootstrap6 extends CLIPlugin
{
    protected function setup(Options $options): void
    {
        $options->setHelp('Bootstrap 6 plugin maintenance and legacy syntax migration utility.');

        $options->registerCommand('migrate', 'Scan or migrate legacy bootswrapper/icons syntax to Bootstrap 6 syntax');
        $options->registerOption('dry-run', 'Preview changes without modifying wiki pages (default)', 'd', false, 'migrate');
        $options->registerOption('apply', 'Write migrated wiki pages via saveWikiText() with revision history', 'a', false, 'migrate');
        $options->registerOption('namespace', 'Limit migration to a specific namespace (e.g. guide)', 'n', 'ns', 'migrate');
        $options->registerOption('summary', 'Custom edit summary when applying changes', 's', 'text', 'migrate');

        $options->registerCommand('icons', 'Search bundled Bootstrap Icons names');
        $options->registerArgument('query', 'Optional substring filter', false, 'icons');
    }

    protected function main(Options $options): void
    {
        $cmd = $options->getCmd();
        if ($cmd === 'migrate') {
            $this->runMigrate($options);
            return;
        }
        if ($cmd === 'icons') {
            $this->runIcons($options);
            return;
        }

        echo $options->help();
    }

    private function runMigrate(Options $options): void
    {
        global $conf;

        $apply = (bool) $options->getOpt('apply', false);
        $ns = cleanID((string) $options->getOpt('namespace', ''));
        $summary = (string) $options->getOpt('summary', 'Migrate legacy bootswrapper/icons syntax to Bootstrap 6 plugin');

        $dataDir = rtrim((string) $conf['datadir'], '/');
        $scanRoot = $ns !== '' ? $dataDir . '/' . str_replace(':', '/', $ns) : $dataDir;

        if (!is_dir($scanRoot)) {
            $this->error("Directory not found: {$scanRoot}");
            return;
        }

        $pagesScanned = 0;
        $pagesChanged = 0;
        $totalChanges = 0;
        $totalWarnings = 0;

        $iterator = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($scanRoot, FilesystemIterator::SKIP_DOTS)
        );

        foreach ($iterator as $file) {
            if (!$file->isFile() || $file->getExtension() !== 'txt') {
                continue;
            }

            $rel = ltrim(str_replace($dataDir, '', $file->getPathname()), '/');
            $pageId = str_replace('/', ':', substr($rel, 0, -4));
            $pagesScanned++;

            $raw = rawWiki($pageId);
            $result = Migrator::migrate($raw);

            if ($result['changes'] === 0 && empty($result['warnings'])) {
                continue;
            }

            if ($result['changes'] > 0) {
                $pagesChanged++;
                $totalChanges += $result['changes'];
                $modeLabel = $apply ? 'UPDATED' : 'WOULD UPDATE';
                $this->info("[{$modeLabel}] {$pageId} ({$result['changes']} change(s))");

                if ($apply) {
                    saveWikiText($pageId, $result['text'], $summary);
                }
            }

            foreach ($result['warnings'] as $warning) {
                $totalWarnings++;
                $this->warning("  [WARN] {$pageId}: {$warning}");
            }
        }

        $this->success(sprintf(
            'Scanned %d page(s): %d page(s) with %d conversion(s), %d warning(s). Mode: %s',
            $pagesScanned,
            $pagesChanged,
            $totalChanges,
            $totalWarnings,
            $apply ? 'APPLY' : 'DRY-RUN'
        ));
    }

    private function runIcons(Options $options): void
    {
        $args = $options->getArgs();
        $query = strtolower(trim((string) ($args[0] ?? '')));
        $iconDir = __DIR__ . '/assets/icons';

        if (!is_dir($iconDir)) {
            $this->error('Bundled icons directory not found.');
            return;
        }

        $matches = [];
        foreach (scandir($iconDir) ?: [] as $file) {
            if (!str_ends_with($file, '.svg')) {
                continue;
            }
            $name = substr($file, 0, -4);
            if ($query === '' || str_contains($name, $query)) {
                $matches[] = $name;
            }
        }

        sort($matches);
        foreach (array_slice($matches, 0, 100) as $name) {
            echo $name . "\n";
        }
        $this->info(sprintf('Matched %d icon(s)%s.', count($matches), count($matches) > 100 ? ' (showing first 100)' : ''));
    }
}
