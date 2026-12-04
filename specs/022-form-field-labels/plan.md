# Implementation Plan: Доступные имена полей формы заявки

**Branch**: `main` | **Date**: 2026-12-04 | **Spec**: [spec.md](spec.md)

## Summary

Одна правка общего инклуда `resources/views/includes/elitvid/popup_application.blade.php`:
1. Видимым подписям `<p>` над полями — `id` (`application-name-label` и т. д.), полям — `aria-labelledby` на них.
   `<p>` не меняется на `<label>`: стили `.popup__input p` и вид остаются как есть.
2. Скрытому `<select name="country">` — `aria-label="Код страны"`, как у видимой кнопки `.rd-phone-code`.
3. Поле файла, закомментированный старый попап, дубль `id="name-corp"` — соседнее, не трогаем.

## Technical Context

**Testing**: сначала тест `tests/visual/form-labels.spec.ts` (Playwright, 320/768/1440): открыть попап заявки на
главной, у каждого из 5 видимых полей ожидаемое доступное имя, у скрытого списка — `aria-label`. Красный до
правки → зелёный после. Плюс `make test-frontend` (снимки и вёрстка), `make lighthouse`, `make test`, `make lint`,
ручная проверка в браузере. Lighthouse поля не видит (попап скрыт) — его роль: оценка не ниже прежней.

## Constitution Check

| Принцип | Статус | Как соблюдается |
|---------|--------|-----------------|
| V. Тесты и самопроверка | ✅ | тест до кода; test-frontend, lighthouse, браузер |
| VIII. Минимальность | ✅ | только атрибуты в одном инклуде |

Остальные принципы не затрагиваются.

## Project Structure

```text
resources/views/includes/elitvid/popup_application.blade.php   # + id у 5 подписей, aria-* у 6 полей
tests/visual/form-labels.spec.ts                                # + тест
```

## Итог реализации (2026-12-04)

- До правки `form-labels.spec.ts` красный на 320/768/1440: имя поля `name` = «Имя*» (placeholder). После — 3/3 зелёный.
- `make test-frontend` 72/72 (было 69 + новый тест ×3), снимки без изменений; `make test` 76/76; `make lint`, `make audit` — без новых.
- `make lighthouse`: `/` accessibility 95/95 как в базе, «ухудшений нет». Красные только `/napravleniya/rasteniya` и
  `/napravleniya/cvety` — без базовой линии, порог 95, известно со спек 017–018, правкой не задеты.
- Браузер, http://localhost:8080/, без входа: «Оставить заявку» в первом экране → попап открылся, вид прежний;
  у 6 полей имена «Ваше имя», «Ваш E-mail», «Код страны», «Номер телефона», «Название организации»,
  «Интересует что-то конкретное?».
