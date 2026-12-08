# Implementation Plan: Отложенные сторонние скрипты и согласие на cookies

**Branch**: `main` | **Date**: 2026-12-04 | **Spec**: [spec.md](spec.md)

## Summary

Сейчас: `layouts/elitvid/elitvid.blade.php` в конце `<body>` сразу грузит reCAPTCHA (`api.js?render=`), Метрику
(`tag.js`), GTM (`gtm.js`), gtag (`gtag/js`) и чат writer-cloud (`widget-loader.js`); в `<noscript>` — iframe GTM и
пиксель Метрики. `grecaptcha.ready` вызывают `onClick` в макете (форма заявки, попапы) и `submitOrder` в
`cart.blade.php`. Целей в коде нет (`ym`/`gtag`/`dataLayer` больше нигде не вызываются).

Правка — один загрузчик в макете, без зависимостей:
1. Заглушки-очереди остаются сразу: `ym` (+ `init`), `dataLayer` (+ `gtm.start`), `gtag` (+ `js`, `config`), `mw`
   (+ `mw(config)`). Вызовы до загрузки копятся, скрипты сами разбирают очередь — так они устроены.
2. `load(src, id)` вставляет `<script async>` один раз. После `load` окна — чат (`id="mw"`, как в исходном коде) и
   reCAPTCHA; аналитика — если в `localStorage['cookie-consent']` лежит `accepted`.
3. Плашка `.cookie-consent` (`hidden`, показывается без сохранённого выбора); «Принять» / «Отказаться» сохраняют
   `accepted` / `declined`, скрывают плашку; «Принять» сразу грузит аналитику. Хранилище недоступно — `try/catch`,
   выбор живёт до ухода со страницы.
4. `recaptchaReady(cb)`: грузит reCAPTCHA и, если `grecaptcha.ready` уже есть, зовёт его; иначе кладёт `cb` в
   `___grecaptcha_cfg.fns` — очередь, которую `api.js` выполняет при загрузке (документированный приём Google).
   `onClick` и `submitOrder` зовут `recaptchaReady` вместо `grecaptcha.ready`.
5. `<noscript>` GTM и Метрики убрать.
6. Стиль плашки — в конце `redesign.css` на `--rd-*`, `position: fixed` внизу; `?v=` поднять.

## Technical Context

**Testing**: сначала `tests/visual/third-party-scripts.spec.ts`: сторонние запросы перехватываются (`page.route`) и
отдаются заглушкой — интернет не нужен. Проверяет: до `load` сторонних запросов нет; после — чат и reCAPTCHA есть,
аналитики нет, плашка видна; «Принять» — аналитика загружена, после перезагрузки плашки нет и аналитика грузится;
«Отказаться» — после перезагрузки плашки нет, аналитики нет; ранняя отправка заявки (ответ `api.js` задержан до
нажатия) — `execute` вызван, токен ушёл в `/send_mail` (перехвачен, письмо не уходит). Затем `make test`
(`FeedbackFormTest`, `CartOrderTest`), `make test-frontend`, `make lint`, `make lighthouse` до/после, браузер:
сеть, настоящая reCAPTCHA на заявке и корзине, чат.

## Constitution Check

| Принцип | Статус | Как соблюдается |
|---------|--------|-----------------|
| III. Стек | ✅ | Blade, CSS, встроенный скрипт; зависимостей нет |
| V. Тесты | ✅ | Playwright-тест краснеет до правки |
| VI. Ясность | ✅ | таймаут, плашка, текст, GTM — решения владельца в спеке |
| VIII. Минимальность | ✅ | один загрузчик, плашка в макете, два вызова заменены |
