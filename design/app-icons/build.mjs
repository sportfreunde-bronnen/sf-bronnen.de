#!/usr/bin/env node
/**
 * Exports the app icons of the web app (manifest, "add to home screen") as PNG to public/assets/images/sfb/icons:
 *
 *   icon-192.png            192 x 192 px  purpose "any" (src/icon.svg)
 *   icon-512.png            512 x 512 px  purpose "any" (src/icon.svg)
 *   icon-maskable-512.png   512 x 512 px  purpose "maskable", crest inside the safe zone (src/icon-maskable.svg)
 *   apple-touch-icon.png    180 x 180 px  icon for the home screen of iOS (src/icon.svg)
 *
 * The icons show the crest (public/assets/images/sfb/logo.svg) on the dark blue of the header.
 *
 * Usage (Node.js 20 or newer, Google Chrome / Chromium installed, no npm packages needed):
 *
 *   node design/app-icons/build.mjs
 *
 * Another browser can be selected with the environment variable CHROME, e.g.
 *   CHROME="/Applications/Chromium.app/Contents/MacOS/Chromium" node design/app-icons/build.mjs
 */
import { existsSync, mkdirSync, mkdtempSync, readFileSync, rmSync, writeFileSync } from 'node:fs';
import { spawnSync } from 'node:child_process';
import { tmpdir } from 'node:os';
import { dirname, join, resolve } from 'node:path';
import { fileURLToPath, pathToFileURL } from 'node:url';

const root = dirname(fileURLToPath(import.meta.url));
const srcDir = join(root, 'src');
const outDir = resolve(root, '..', '..', 'public', 'assets', 'images', 'sfb', 'icons');

const ICONS = [
  { source: 'icon.svg', file: 'icon-192.png', size: 192 },
  { source: 'icon.svg', file: 'icon-512.png', size: 512 },
  { source: 'icon-maskable.svg', file: 'icon-maskable-512.png', size: 512 },
  { source: 'icon.svg', file: 'apple-touch-icon.png', size: 180 },
];

const CHROME_CANDIDATES = [
  process.env.CHROME,
  '/Applications/Google Chrome.app/Contents/MacOS/Google Chrome',
  '/Applications/Chromium.app/Contents/MacOS/Chromium',
  '/Applications/Microsoft Edge.app/Contents/MacOS/Microsoft Edge',
  'google-chrome',
  'google-chrome-stable',
  'chromium',
  'chromium-browser',
].filter(Boolean);

function findChrome() {
  for (const candidate of CHROME_CANDIDATES) {
    if (candidate.includes('/') ? existsSync(candidate) : spawnSync(candidate, ['--version']).status === 0) {
      return candidate;
    }
  }
  throw new Error('Chrome/Chromium not found. Set the environment variable CHROME to the browser executable.');
}

/**
 * Replaces the relative file references (href="...") with a data URI, so the SVG renders without access to the project files.
 */
function embedFiles(svg) {
  return svg.replace(/(\s(?:xlink:)?href=)"([^"]+)"/g, (match, attribute, reference) => {
    if (/^(data:|#|https?:|\/\/)/.test(reference)) {
      return match;
    }

    const file = resolve(srcDir, reference);
    return `${attribute}"data:image/svg+xml;base64,${readFileSync(file).toString('base64')}"`;
  });
}

function pngSize(file) {
  const buffer = readFileSync(file);
  return { width: buffer.readUInt32BE(16), height: buffer.readUInt32BE(20) };
}

mkdirSync(outDir, { recursive: true });

const chrome = findChrome();
const tmpDir = mkdtempSync(join(tmpdir(), 'sfb-app-icons-'));

try {
  for (const { source, file, size } of ICONS) {
    const svgFile = join(tmpDir, source);
    const pngFile = join(outDir, file);

    writeFileSync(svgFile, embedFiles(readFileSync(join(srcDir, source), 'utf8')));

    const result = spawnSync(chrome, [
      '--headless=new',
      '--disable-gpu',
      '--hide-scrollbars',
      '--force-device-scale-factor=1',
      `--window-size=${size},${size}`,
      '--virtual-time-budget=5000',
      `--screenshot=${pngFile}`,
      pathToFileURL(svgFile).href,
    ], { encoding: 'utf8', timeout: 120000 });

    if (result.status !== 0 || !existsSync(pngFile)) {
      console.error(`Export of ${file} failed:\n${result.stderr}`);
      process.exit(1);
    }

    const { width, height } = pngSize(pngFile);
    const hint = width === size && height === size ? '' : `  (WARNING: expected ${size} x ${size})`;
    console.log(`${file}: ${width} x ${height}${hint}`);
  }
} finally {
  rmSync(tmpDir, { recursive: true, force: true });
}
