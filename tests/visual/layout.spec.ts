import { test, expect, type Page } from '@playwright/test';
import { SITE } from '../../playwright.config';
import { pages, type KeyPage } from './pages';
import { knownConsoleErrors, knownOverlaps, knownOutOfViewport, externalDomains, isKnown } from './known-issues';

// Проверки вёрстки ключевых страниц на 320 / 768 / 1440 (спека 014, FR-002, FR-003).
for (const issue of [...knownConsoleErrors, ...knownOverlaps, ...knownOutOfViewport]) {
  if (!issue.reason?.trim()) throw new Error(`known-issues.ts: запись «${issue.match}» без причины`);
}

async function resolvePath(page: Page, p: KeyPage): Promise<string> {
  if (p.path) return p.path;
  await page.goto(p.from!);
  const hrefs = await page.$$eval('a[href]', (as) => as.map((a) => new URL((a as HTMLAnchorElement).href).pathname));
  const found = hrefs.find((h) => p.link!.test(h));
  if (!found) throw new Error(`${p.name}: на ${p.from} нет ссылки вида ${p.link}`);
  return found;
}

for (const p of pages) {
  test(p.name, async ({ page }, info) => {
    const path = await resolvePath(page, p);
    const consoleErrors: string[] = [];
    const brokenResources: string[] = [];
    page.on('console', (msg) => {
      if (msg.type() !== 'error') return;
      const text = `${msg.text()} @ ${msg.location().url}`;
      if (externalDomains.some((d) => text.includes(d))) return;
      if (isKnown(knownConsoleErrors, path, text)) return;
      consoleErrors.push(text);
    });
    page.on('pageerror', (err) => {
      if (isKnown(knownConsoleErrors, path, err.message)) return;
      consoleErrors.push(err.message);
    });
    page.on('response', (res) => {
      if (res.status() >= 400 && res.url().startsWith(SITE)) brokenResources.push(`${res.status()} ${res.url()}`);
    });

    // страница уходит сама по таймеру (/thank_you через 3 с) — останавливаем её таймеры, проверяем ту, что открыли
    if (p.freezeTimers) {
      await page.clock.install();
      await page.clock.pauseAt(Date.now() + 1000);
    }
    const response = await page.goto(path, { waitUntil: 'load' });
    expect(response?.status(), `${path}: код ответа`).toBe(200);
    // shortcut: сеть без тишины 10 с (метрика, капча) — проверяем как есть
    await page.waitForLoadState('networkidle', { timeout: 10_000 }).catch(() => {});

    // прокрутить до низа, чтобы подгрузились картинки loading="lazy" и слайдеры, затем вернуться наверх
    const height = await page.evaluate(() => document.body.scrollHeight);
    const step = page.viewportSize()!.height;
    for (let y = 0; y < height; y += step) {
      await page.evaluate((top) => window.scrollTo(0, top), y);
      await page.waitForTimeout(100);
    }
    await page.evaluate(() => window.scrollTo(0, 0));
    await page.waitForLoadState('networkidle', { timeout: 5_000 }).catch(() => {});

    const result = await page.evaluate(() => {
      const vw = document.documentElement.clientWidth;
      const describe = (el: Element) => el.tagName.toLowerCase()
        + (el.id ? `#${el.id}` : '')
        + (typeof el.className === 'string' && el.className.trim() ? `.${el.className.trim().split(/\s+/).join('.')}` : '');
      const visible = (el: Element) => {
        const s = getComputedStyle(el);
        const r = el.getBoundingClientRect();
        return s.display !== 'none' && s.visibility !== 'hidden' && r.width > 0 && r.height > 0;
      };
      // fixed/sticky (шапка, меню, баннеры) могут перекрывать страницу — не считаем
      const pinned = (el: Element) => {
        for (let n: Element | null = el; n && n !== document.body; n = n.parentElement) {
          if (['fixed', 'sticky'].includes(getComputedStyle(n).position)) return true;
        }
        return false;
      };
      // спрятанное overflow у предка (слайдеры) за край не выходит; overflow-x: hidden у main и блоков
      // верхнего уровня стоит на весь сайт и только прячет вылезший контент — его не считаем
      const clipped = (el: Element) => {
        for (let n = el.parentElement; n && n !== document.body && n.tagName !== 'MAIN' && n.parentElement !== document.body; n = n.parentElement) {
          if (['hidden', 'clip', 'auto', 'scroll'].includes(getComputedStyle(n).overflowX)) return true;
        }
        return false;
      };
      const horizontalScroll = document.documentElement.scrollWidth > vw;
      const outOfViewport = [...document.body.querySelectorAll('*')]
        .filter((el) => visible(el) && !pinned(el) && !clipped(el))
        .filter((el) => { const r = el.getBoundingClientRect(); return r.left < -1 || r.right > vw + 1; })
        .slice(0, 20)
        .map(describe);
      // shortcut: пересечение проверяется только у соседних блоков верхнего уровня; внутри блока — скриншот
      const blocks = [...document.querySelectorAll('body > header, main > section, main > div, body > section, body > footer')]
        .filter((el) => visible(el) && !pinned(el));
      const overlaps: string[] = [];
      for (let i = 1; i < blocks.length; i++) {
        const a = blocks[i - 1].getBoundingClientRect();
        const b = blocks[i].getBoundingClientRect();
        if (a.bottom - b.top > 1 && a.top < b.top) overlaps.push(`${describe(blocks[i - 1])} ↔ ${describe(blocks[i])}`);
      }
      return { horizontalScroll, outOfViewport, overlaps, scrollWidth: document.documentElement.scrollWidth, vw };
    });

    await page.screenshot({ path: `tests/visual/screenshots/${p.name}-${info.project.name.split('-')[1]}.png`, fullPage: true });

    const where = `${path} на ${info.project.name}`;
    expect.soft(result.horizontalScroll, `${where}: горизонтальная прокрутка (${result.scrollWidth} > ${result.vw})`).toBe(false);
    expect.soft(result.outOfViewport.filter((o) => !isKnown(knownOutOfViewport, path, o)), `${where}: элементы за краем экрана`).toEqual([]);
    expect.soft(result.overlaps.filter((o) => !isKnown(knownOverlaps, path, o)), `${where}: пересекаются соседние блоки`).toEqual([]);
    expect.soft(consoleErrors, `${where}: новые ошибки в консоли`).toEqual([]);
    expect.soft(brokenResources, `${where}: ресурсы с ошибкой`).toEqual([]);
  });
}
