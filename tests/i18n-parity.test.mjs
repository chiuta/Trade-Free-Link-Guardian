// Paritate i18n: toate blocurile JSON de traduceri din index.html au aceleași chei în fiecare limbă;
// fișierele README.<lang>.md există pentru fiecare limbă declarată. Rulare: node tests/i18n-parity.test.mjs
import { readFileSync, existsSync } from 'node:fs';
import { fileURLToPath } from 'node:url';
import { dirname, join } from 'node:path';
const root = join(dirname(fileURLToPath(import.meta.url)), '..');
const html = readFileSync(join(root, 'index.html'), 'utf8');
let ok = 0, fail = 0;
const t = (c, m) => { if (c) ok++; else { fail++; console.log('  FAIL ' + m); } };
const blocks = [...html.matchAll(/<script type="application\/json" id="([^"]*i18n[^"]*)">([\s\S]*?)<\/script>/g)];
t(blocks.length > 0, 'există cel puțin un bloc i18n');
const flat = (o, p = '') => Object.entries(o).flatMap(([k, v]) => v && typeof v === 'object' ? flat(v, p + k + '.') : [p + k]);
const isLang = k => /^[a-z]{2,3}$/.test(k);
for (const [, id, body] of blocks) {
  let j; try { j = JSON.parse(body); } catch (e) { t(false, id + ': JSON invalid'); continue; }
  const top = Object.keys(j);
  const sets = []; // [label, {lang: keys}]
  if (top.length && top.every(isLang)) sets.push([id, j]);
  else for (const k of top) { const v = j[k]; if (v && typeof v === 'object' && Object.keys(v).length && Object.keys(v).every(isLang)) sets.push([id + '.' + k, v]); }
  for (const [label, langs] of sets) {
    const ls = Object.keys(langs); if (ls.length < 2) continue;
    const base = new Set(flat(langs[ls.includes('ro') ? 'ro' : ls[0]]));
    for (const l of ls) {
      const s = new Set(flat(langs[l]));
      const miss = [...base].filter(k => !s.has(k));
      t(miss.length === 0, `${label}: limba ${l} nu are ${miss.length} chei (ex. ${miss.slice(0, 3).join(', ')})`);
    }
  }
}
for (const l of ['ro', 'en', 'de', 'es', 'fr', 'hu', 'it', 'pt']) {
  const f = l === 'en' ? 'README.md' : 'README.' + l + '.md';
  t(existsSync(join(root, f)), 'lipsește ' + f);
}
console.log(`${ok} ok, ${fail} fail`);
process.exit(fail ? 1 : 0);
