import { test, expect } from '@playwright/test';

// Кнопки «Оставить заявку» по мобильному макету; на 1440 вид прежний (спека 026).
test('блог: «Оставить заявку» в первом экране только на узком экране', async ({ page }, info) => {
  await page.goto('/blog');
  const btn = page.locator('main .rd-hero .open_popup_application');
  if (info.project.name === 'desktop-1440') {
    await expect(btn).toBeHidden();
    return;
  }
  await expect(btn).toBeVisible();
  await expect(btn).toHaveText('Оставить заявку');
  await btn.click();
  await expect(page.locator('#mail_form')).toBeVisible();
});

test('главная: кнопка блока логотипов', async ({ page }, info) => {
  await page.goto('/');
  const block = page.locator('main .rd-split');
  const more = block.locator('a.rd-btn');
  const request = block.locator('.open_popup_application');
  if (info.project.name === 'desktop-1440') {
    await expect(more).toBeVisible();
    await expect(more).toHaveText('Подробнее');
    await expect(more).toHaveAttribute('href', /\/dekorativnye-elementy-polistouna$/);
    await expect(request).toBeHidden();
    return;
  }
  await expect(more).toBeHidden();
  await expect(request).toBeVisible();
  await expect(request).toHaveText('Оставить заявку');
  await expect(request).toHaveCSS('text-transform', 'none');
  await request.click();
  await expect(page.locator('#mail_form')).toBeVisible();
});
