import { test, expect, type Page, type Route } from '@playwright/test';

// Чат — после загрузки страницы, аналитика — только после «Принять» (спека 027),
// reCAPTCHA — только при отправке формы с отмеченным согласием (спека 041).
// Сторонние запросы перехватываются и отдаются заглушкой: интернет не нужен, письмо не уходит.
const ANALYTICS = /mc\.yandex\.ru|googletagmanager\.com/;
const CHAT = /writer-cloud\.com/;
const RECAPTCHA = /google\.com\/recaptcha/;
const RECAPTCHA_STUB = `window.grecaptcha = { ready: function (f) { f(); }, execute: function () {
  window.__executed = (window.__executed || 0) + 1; return Promise.resolve('stub-token'); } };
((window.___grecaptcha_cfg || {}).fns || []).forEach(function (f) { f(); });`;

async function stubThirdParty(page: Page, onRecaptcha?: (route: Route) => Promise<void>) {
  const requested: string[] = [];
  await page.route((url) => !url.host.startsWith('localhost'), async (route) => {
    const url = route.request().url();
    requested.push(url);
    if (RECAPTCHA.test(url) && onRecaptcha) return onRecaptcha(route);
    await route.fulfill({ contentType: 'text/javascript', body: RECAPTCHA.test(url) ? RECAPTCHA_STUB : '' });
  });
  return requested;
}

// сторонние скрипты задачи, запрошенные до события load (видео YouTube на главной — контент, не считаем)
const beforeLoad = (page: Page) => page.evaluate(() => {
  const nav = performance.getEntriesByType('navigation')[0] as PerformanceNavigationTiming;
  return performance.getEntriesByType('resource')
    .filter((r) => /mc\.yandex|googletagmanager|writer-cloud|google\.com\/recaptcha/.test(r.name) && r.startTime < nav.loadEventStart)
    .map((r) => r.name);
});

test('без выбора: чат после загрузки, reCAPTCHA и аналитики нет, плашка видна', async ({ page }) => {
  const requested = await stubThirdParty(page);
  await page.goto('/');
  await page.waitForLoadState('networkidle');
  expect(await beforeLoad(page)).toEqual([]);
  expect(requested.some((u) => CHAT.test(u))).toBe(true);
  expect(requested.filter((u) => RECAPTCHA.test(u))).toEqual([]);
  expect(requested.filter((u) => ANALYTICS.test(u))).toEqual([]);
  const banner = page.locator('.cookie-consent');
  await expect(banner).toBeVisible();
  await expect(banner).toContainText('Мы используем cookies для аналитики посещений');
});

test('«Принять»: аналитика сразу и на следующих страницах, плашки нет', async ({ page }) => {
  const requested = await stubThirdParty(page);
  await page.goto('/');
  await page.getByRole('button', { name: 'Принять' }).click();
  await expect(page.locator('.cookie-consent')).toBeHidden();
  await expect.poll(() => requested.filter((u) => ANALYTICS.test(u)).length).toBe(3);
  requested.length = 0;
  await page.goto('/blog');
  await page.waitForLoadState('networkidle');
  await expect(page.locator('.cookie-consent')).toBeHidden();
  expect(requested.filter((u) => ANALYTICS.test(u)).length).toBe(3);
});

test('«Отказаться»: аналитики нет и после перезагрузки, плашки нет', async ({ page }) => {
  const requested = await stubThirdParty(page);
  await page.goto('/');
  await page.getByRole('button', { name: 'Отказаться' }).click();
  await expect(page.locator('.cookie-consent')).toBeHidden();
  await page.reload();
  await page.waitForLoadState('networkidle');
  await expect(page.locator('.cookie-consent')).toBeHidden();
  expect(requested.filter((u) => ANALYTICS.test(u))).toEqual([]);
});

test('заявка до загрузки reCAPTCHA: скрипт догружается, токен уходит с формой', async ({ page }) => {
  let release!: () => void;
  const held = new Promise<void>((r) => { release = r; });
  await stubThirdParty(page, async (route) => {
    await held; // ответ api.js задержан, пока посетитель не нажал «Заказать»
    await route.fulfill({ contentType: 'text/javascript', body: RECAPTCHA_STUB });
  });
  let sent = '';
  await page.route('**/send_mail', async (route) => {
    sent = route.request().postData() ?? '';
    await route.fulfill({ status: 422, contentType: 'application/json', body: '{"errors":{}}' });
  });
  await page.goto('/');
  await page.locator('.open_popup_application:visible').first().click();
  await page.locator('#application-consent').check();
  await page.locator('#mail_form .form__form-button').click();
  expect(await page.evaluate(() => (window as any).__executed)).toBeUndefined();
  release();
  await expect.poll(() => sent).toContain('stub-token');
  expect(await page.evaluate(() => (window as any).__executed)).toBe(1);
});

test('заявка без согласия: ошибка у галочки, reCAPTCHA не грузится, заявка не уходит', async ({ page }) => {
  const requested = await stubThirdParty(page);
  let sent = false;
  await page.route('**/send_mail', async (route) => { sent = true; await route.abort(); });
  await page.goto('/');
  await page.waitForLoadState('networkidle');
  await page.locator('.open_popup_application:visible').first().click();
  await page.locator('#mail_form .form__form-button').click();
  await expect(page.locator('#mail_form .rd-consent .form_error')).toHaveText('Отметьте согласие на обработку персональных данных.');
  expect(requested.filter((u) => RECAPTCHA.test(u))).toEqual([]);
  expect(sent).toBe(false);
});

test('«Настройки cookie»: после «Принять» можно отказаться, аналитики нет после перезагрузки', async ({ page }) => {
  const requested = await stubThirdParty(page);
  await page.goto('/');
  await page.getByRole('button', { name: 'Принять' }).click();
  await expect(page.locator('.cookie-consent')).toBeHidden();
  await page.locator('[data-cookie-settings]:visible').first().click();
  await expect(page.locator('.cookie-consent')).toBeVisible();
  await page.getByRole('button', { name: 'Отказаться' }).click();
  await expect(page.locator('.cookie-consent')).toBeHidden();
  requested.length = 0;
  await page.reload();
  await page.waitForLoadState('networkidle');
  await expect(page.locator('.cookie-consent')).toBeHidden();
  expect(requested.filter((u) => ANALYTICS.test(u))).toEqual([]);
});
