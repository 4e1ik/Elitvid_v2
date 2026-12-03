// npm audit, который падает только на новых уязвимостях (спека 014, FR-012).
// Известные — tests/known-npm-advisories.json: [{ id, package, reason }]; id — GHSA из ссылки advisory.
// У npm нет штатного списка игнора, поэтому фильтр свой.
import { execSync } from 'node:child_process';
import { readFileSync } from 'node:fs';

const known = JSON.parse(readFileSync(new URL('../tests/known-npm-advisories.json', import.meta.url), 'utf8'));
const noReason = known.filter((k) => !k.reason?.trim());
if (noReason.length) {
  console.error(`known-npm-advisories.json: записи без причины: ${noReason.map((k) => k.id).join(', ')}`);
  process.exit(1);
}

let raw;
try {
  raw = execSync('npm audit --json', { encoding: 'utf8', stdio: ['ignore', 'pipe', 'inherit'] });
} catch (e) {
  raw = e.stdout; // npm audit выходит с 1, когда находит уязвимости
}
const report = JSON.parse(raw);
if (report.error) {
  console.error(`npm audit не отработал: ${report.error.summary ?? JSON.stringify(report.error)}`);
  process.exit(1);
}

const found = new Map();
for (const v of Object.values(report.vulnerabilities ?? {})) {
  for (const via of v.via) {
    if (typeof via !== 'object') continue;
    const id = via.url.split('/').pop();
    found.set(id, { id, package: via.name, severity: via.severity, title: via.title });
  }
}

const knownIds = new Set(known.map((k) => k.id));
const fresh = [...found.values()].filter((a) => !knownIds.has(a.id));
const fixed = known.filter((k) => !found.has(k.id));
if (fixed.length) console.log(`Уже не находятся (можно убрать из списка): ${fixed.map((k) => k.id).join(', ')}`);
if (fresh.length) {
  console.error('Новые уязвимости npm:');
  for (const a of fresh) console.error(`  ${a.id} ${a.package} (${a.severity}): ${a.title}`);
  process.exit(1);
}
console.log(`npm audit: новых уязвимостей нет (известных: ${found.size})`);
