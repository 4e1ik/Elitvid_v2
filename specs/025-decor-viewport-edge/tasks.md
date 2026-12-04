# Tasks: Декор старого дизайна не выходит за край экрана

**Input**: `specs/025-decor-viewport-edge/` — plan.md, spec.md

## Phase 1: Тесты сначала

- [X] T001 Эталон скриншотов трёх страниц до правки (320/375/768/1440/1920), повтор без правок совпал
- [X] T002 [US1] Убрать запись о декоре из `knownOutOfViewport` в `tests/visual/known-issues.ts`
- [X] T003 `make test-frontend` — красный по своей причине (вывод записать)

## Phase 2: Правка

- [X] T004 [US1] `style.css` + `style.scss`: `--edge` у `main`, класс `decor-bleed`, поправки смещений; `?v=` в макете
- [X] T005 [US1] `decor-bleed` в секциях `decorations`, `bollards_and_fencing`, `blog/blog_post` (+ линия блога)
- [X] T006 `make test-frontend` зелёный, сверка скриншотов — 0 пикселей разницы

## Phase 3: Проверка

- [X] T007 `make test`, `make lint`, `make lighthouse`
- [X] T008 Браузер 375 / 768 / 1440: три страницы
- [X] T009 Документация, `open-questions.md`, удалить временную сверку, `stop-checks.sh`, отчёт

## Dependencies

T001–T003 → T004–T006 → T007–T009.
