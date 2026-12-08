// Оценка Lighthouse ключевых страниц против базовой линии (спека 014, US4, research R5).
// make lighthouse — сравнить; make lighthouse-baseline — перезаписать lighthouse-baseline.json.
// Падает, если категория ниже базовой линии больше чем на TOLERANCE или страница без линии ниже 95.
import { readFileSync, writeFileSync, existsSync } from 'node:fs';
import lighthouse from 'lighthouse';
import * as chromeLauncher from 'chrome-launcher';
import { chromium } from '@playwright/test';

const SITE = 'http://localhost:8080';
const STAND = new URL(process.env.STAND_URL ?? 'http://web');
const BASELINE = new URL('./lighthouse-baseline.json', import.meta.url);
const CATEGORIES = ['performance', 'seo', 'accessibility', 'best-practices'];
const TOLERANCE = 5;
const RUNS = 3; // медиана трёх прогонов: у одного шум скорости на mobile доходит до 5 пунктов
const NEW_PAGE_MIN = 95;
const writeBaseline = process.argv.includes('--baseline');

// pages.ts — TypeScript; берём пути простым разбором, чтобы не тянуть сборщик
const source = readFileSync(new URL('./pages.ts', import.meta.url), 'utf8');
const only = process.argv.slice(2).filter((a) => a.startsWith('/')); // необязательно: проверить только эти адреса
// адрес не из pages.ts (например, карточка товара) тоже можно прогнать, базовой линии у него нет
const paths = only.length ? only : [...source.matchAll(/path: '([^']+)', lighthouse: true/g)].map((m) => m[1]);

const chrome = await chromeLauncher.launch({
  chromePath: chromium.executablePath(),
  // сайт отдаёт абсолютные адреса localhost:8080 — внутри контейнера ведём их на стенд
  chromeFlags: ['--headless=new', '--no-sandbox', `--host-resolver-rules=MAP localhost:8080 ${STAND.hostname}:${STAND.port || 80}`],
});

const scores = {};
try {
  for (const path of paths) {
    for (const preset of ['mobile', 'desktop']) {
      const config = preset === 'desktop'
        ? (await import('lighthouse/core/config/desktop-config.js')).default
        : undefined;
      const runs = [];
      for (let i = 0; i < RUNS; i++) {
        const { lhr } = await lighthouse(`${SITE}${path}`, { port: chrome.port, onlyCategories: CATEGORIES, logLevel: 'error' }, config);
        if (lhr.runtimeError) throw new Error(`${path} (${preset}): ${lhr.runtimeError.message}`);
        runs.push(lhr);
      }
      const median = (c) => runs.map((r) => Math.round((r.categories[c].score ?? 0) * 100)).sort((a, b) => a - b)[Math.floor(RUNS / 2)];
      scores[path] ??= {};
      scores[path][preset] = Object.fromEntries(CATEGORIES.map((c) => [c, median(c)]));
      // CLS только печатаем: в базовую линию не пишем, сравнение по оценке performance
      const cls = runs.map((r) => r.audits['cumulative-layout-shift'].numericValue).sort((a, b) => a - b)[Math.floor(RUNS / 2)];
      console.log(`${path} ${preset}: ${CATEGORIES.map((c) => `${c} ${scores[path][preset][c]}`).join(', ')}, CLS ${cls.toFixed(3)}`);
    }
  }
} finally {
  await chrome.kill();
}

if (writeBaseline) {
  const prev = existsSync(BASELINE) ? JSON.parse(readFileSync(BASELINE, 'utf8')) : {};
  writeFileSync(BASELINE, JSON.stringify({ ...prev, ...scores }, null, 2) + '\n');
  console.log(`Базовая линия записана: tests/visual/lighthouse-baseline.json`);
  process.exit(0);
}

const baseline = existsSync(BASELINE) ? JSON.parse(readFileSync(BASELINE, 'utf8')) : {};
const failures = [];
for (const [path, presets] of Object.entries(scores)) {
  for (const [preset, cats] of Object.entries(presets)) {
    for (const c of CATEGORIES) {
      const was = baseline[path]?.[preset]?.[c];
      const now = cats[c];
      if (was === undefined ? now < NEW_PAGE_MIN : now < was - TOLERANCE) {
        failures.push(`${path} ${preset} ${c}: было ${was ?? `— (порог ${NEW_PAGE_MIN})`}, стало ${now}`);
      }
    }
  }
}
if (failures.length) {
  console.error('Оценки ухудшились:\n  ' + failures.join('\n  '));
  process.exit(1);
}
console.log('Lighthouse: ухудшений нет');
