import { test, expect } from '@playwright/test';

// Поля попапа заявки названы видимыми подписями (спека 022).
test('попап заявки: у полей есть доступные имена', async ({ page }) => {
  await page.goto('/');
  await page.locator('main .open_popup_application').first().click();
  const form = page.locator('#mail_form');
  await expect(form.locator('[name="name"]')).toHaveAccessibleName('Ваше имя');
  await expect(form.locator('[name="email"]')).toHaveAccessibleName('Ваш E-mail');
  await expect(form.locator('[name="phone"]')).toHaveAccessibleName('Номер телефона');
  await expect(form.locator('[name="name_corp"]')).toHaveAccessibleName('Название организации');
  await expect(form.locator('[name="textarea"]')).toHaveAccessibleName('Интересует что-то конкретное?');
  // список скрыт, его заменяет кнопка .rd-phone-code — имя то же
  await expect(form.locator('select[name="country"]')).toHaveAttribute('aria-label', 'Код страны');
});
