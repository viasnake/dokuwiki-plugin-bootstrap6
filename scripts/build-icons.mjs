import { cpSync, mkdirSync, readdirSync, rmSync } from 'node:fs';
import { dirname, resolve } from 'node:path';
import { fileURLToPath } from 'node:url';

const __dirname = dirname(fileURLToPath(import.meta.url));
const rootDir = resolve(__dirname, '..');
const srcDir = resolve(rootDir, 'node_modules/bootstrap-icons/icons');
const outDir = resolve(rootDir, 'assets/icons');

rmSync(outDir, { recursive: true, force: true });
mkdirSync(outDir, { recursive: true });

const files = readdirSync(srcDir).filter((f) => f.endsWith('.svg'));
for (const file of files) {
  cpSync(resolve(srcDir, file), resolve(outDir, file));
}

console.log(`Bundled ${files.length} MIT Bootstrap Icons SVGs into assets/icons/.`);
