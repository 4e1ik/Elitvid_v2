# Implementation Plan: Ошибки в консоли — меню и попап заявки

**Branch**: `main` | **Date**: 2026-12-04 | **Spec**: [spec.md](spec.md)

## Summary

1. Убрать из общего макета `resources/views/layouts/elitvid/elitvid.blade.php` подключение
   `burgerMenu.js`: `#burger` нет ни в одном шаблоне, бургер `.rd-header__burger` обслуживает `redesign.js`.
   Сам файл не удаляем — его подключают старые статические макеты `public/elitvid_assets/newDesign/*.html`.
2. В `public/elitvid_assets/newDesign/newDesign/js/popupSubmitApplication.js` обработчики вешать только если
   на странице есть `.popup_application` (одна проверка вокруг всего кода). Подключение в макете оставить —
   попап включают сами страницы через `@include('includes.elitvid.popup_application')`, а перенос скрипта по
   страницам — правка в десятке шаблонов.
3. `tests/visual/known-issues.ts`: удалить 2 записи `knownConsoleErrors`; у записи hero — `question`
   «подтверждено владельцем 2026-12-04».

## Technical Context

**Testing**: тест-сначала — сначала убрать записи из `known-issues.ts` и увидеть красный `make test-frontend`,
затем правка, затем зелёный. Плюс `make test`, `make lint`, `make audit`, `make lighthouse`, ручная проверка в браузере.

**Constraints**: версию в `?v=` у `popupSubmitApplication.js` поднять (1.1 → 1.2), иначе браузеры возьмут старый файл из кэша.

## Constitution Check

| Принцип | Статус | Как соблюдается |
|---------|--------|-----------------|
| V. Тесты и самопроверка | ✅ | проверка консоли в `layout.spec.ts` на всех страницах и ширинах; ручной сценарий на 375 |
| VIII. Минимальность | ✅ | одна строка в макете, одна проверка в скрипте |

Остальные принципы не затрагиваются.

## Project Structure

```text
resources/views/layouts/elitvid/elitvid.blade.php                     # − подключение burgerMenu.js, ?v=1.2
public/elitvid_assets/newDesign/newDesign/js/popupSubmitApplication.js # проверка наличия попапа
tests/visual/known-issues.ts                                          # − 2 записи, question у hero
```

## Итог реализации (2026-12-04)

- До правки `make test-frontend` красный: `addEventListener` — 69 из 69 прогонов (все 23 страницы × 3 ширины),
  `onclick` — 3 (`/thank_you`). После — 69/69 зелёный без исключений для этих ошибок.
- Браузер 375 px: главная и `/napravleniya/kashpo` — бургер открывает и закрывает меню, форма заявки
  открывается, крестик и подложка закрывают; `/thank_you` — бургер работает, кнопки заявки ничего не делают и
  ошибок не дают; консоль пустая на всех трёх.
- `make test` 76/76, `make lint` чисто, `make audit` без новых.
- `make lighthouse`: best-practices 73 → 77 на всех страницах. Mobile performance ниже базовой линии на 5 страницах —
  разброс стенда: на `/` и «Клумбах» код HEAD без правки дал 62 / 71, с правкой — 69–71 / 69–70.
  Базовая линия не менялась. Растения и цветы ниже порога — известно (`open-questions.md`, спека 017).
