# Tasks: Отложенные сторонние скрипты и согласие на cookies

**Input**: `specs/027-deferred-third-party-scripts/` — plan.md, spec.md

## Phase 1: Тесты сначала

- [X] T001 `make lighthouse` до правки, цифры в отчёт
- [X] T002 [US1][US2][US3] `tests/visual/third-party-scripts.spec.ts`
- [X] T003 Прогон — красный по своей причине

## Phase 2: Правка

- [X] T004 [US1][US2] `layouts/elitvid/elitvid.blade.php`: заглушки, загрузчик, плашка, без `<noscript>`
- [X] T005 [US3] `onClick` и `cart.blade.php`: `recaptchaReady`
- [X] T006 [US1] `redesign.css`: плашка; `?v=` в макете
- [X] T007 Тест зелёный, `make test-frontend` зелёный

## Phase 3: Проверка

- [X] T008 `make test`, `make lint`, `make lighthouse` после; базовая линия, если выросла
- [X] T009 Браузер: сеть до/после, плашка 320 / 1440, заявка и заказ, чат
- [X] T010 Документация, `open-questions.md`, `stop-checks.sh`, отчёт

## Dependencies

T001–T003 → T004–T007 → T008–T010.
