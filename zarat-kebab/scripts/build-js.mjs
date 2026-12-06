import { readFileSync, writeFileSync, mkdirSync } from 'node:fs';
import { dirname, resolve } from 'node:path';
import { fileURLToPath } from 'node:url';
import { stripTypeScriptTypes } from 'node:module';

const __dirname = dirname(fileURLToPath(import.meta.url));
const rootDir = resolve(__dirname, '..');

const orderedFiles = [
  'src/ts/types.ts',
  'src/ts/open-status.ts',
  'src/ts/menu-filter.ts',
  'src/ts/gallery-lightbox.ts',
  'src/ts/privacy-cookies.ts',
  'src/ts/navigation.ts',
  'src/ts/main.ts',
];

const strippedParts = orderedFiles.map((relPath) => {
  const source = readFileSync(resolve(rootDir, relPath), 'utf8');
  const js = stripTypeScriptTypes(source, { mode: 'strip' });
  return js
    .replace(/^\s*import\s+[\s\S]*?from\s+['"][^'"]+['"];?\s*$/gm, '')
    .replace(/^\s*export\s+(?=(async\s+)?function|const|let|var|class)/gm, '')
    .trim();
});

const outPath = resolve(rootDir, 'assets/js/main.js');
mkdirSync(dirname(outPath), { recursive: true });

const banner = `/**
 * Zarat Kebab Jičín – kompilovaný klientský skript (zdroj: src/ts/*.ts).
 * Bez externích závislostí.
 */
(function () {
  'use strict';
`;

const footer = `\n})();\n`;

writeFileSync(outPath, banner + strippedParts.filter(Boolean).join('\n\n') + footer, 'utf8');
console.log('Built', outPath);
