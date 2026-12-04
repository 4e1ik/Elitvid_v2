# Tasks: Ошибки в консоли — меню и попап заявки

**Input**: `specs/020-console-errors/` — plan.md, spec.md

## Phase 1: Тест сначала

- [X] T001 [US1] `tests/visual/known-issues.ts`: удалить 2 записи `knownConsoleErrors`; у записи hero `question` → «подтверждено владельцем 2026-12-04»
- [X] T002 [US1] `make test-frontend` — красный именно на этих ошибках (список страниц записать)

## Phase 2: Правка

- [X] T003 [US1] Макет: убрать `<script ... burgerMenu.js>`; `popupSubmitApplication.js?v=1.2`
- [X] T004 [US1] `popupSubmitApplication.js`: весь код — внутри `if (popup)`
- [X] T005 [US1] `make test-frontend` — зелёный

## Phase 3: Проверка

- [X] T006 [US2] Браузер, 375 px: главная и страница направления — бургер открывает/закрывает меню, «Оставить заявку» открывает форму, крестик и подложка закрывают; консоль главной и `/thank_you` чистая
- [X] T007 `make test`, `make lint`, `make audit`, `make lighthouse` — без ухудшений
- [X] T008 `open-questions.md` — оба пункта убрать; `scripts/stop-checks.sh`; отчёт

## Dependencies

T001 → T002 → T003–T004 → T005 → T006–T008.
