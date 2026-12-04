# Tasks: Кнопки «Оставить заявку» на узком экране — как в мобильном макете

**Input**: `specs/026-mobile-request-buttons/` — plan.md, spec.md

## Phase 1: Тесты сначала

- [X] T001 Эталон скриншотов `/` и `/blog` на 1440 до правки, повтор без правок совпал
- [X] T002 [US1][US2] `tests/visual/request-buttons.spec.ts`
- [X] T003 Прогон — красный на 320 / 768 по своей причине (вывод записать)

## Phase 2: Правка

- [X] T004 [US1] `blog/blog.blade.php`: кнопка в первом экране
- [X] T005 [US2] `index.blade.php`: `rd-wide` у «Подробнее», кнопка `rd-narrow`
- [X] T006 [US1][US2] `redesign.css`: видимость, размер и сдвиг кнопки блога; `?v=` в макете
- [X] T007 `make test-frontend` зелёный, сверка 1440 — 0 пикселей разницы

## Phase 3: Проверка

- [X] T008 `make test`, `make lint`, `make lighthouse`
- [X] T009 Браузер 375 / 1440: блог и главная, нажатие открывает окно заявки
- [X] T010 Документация, `open-questions.md` (21–22), удалить временную сверку, `stop-checks.sh`, отчёт

## Dependencies

T001–T003 → T004–T007 → T008–T010.
