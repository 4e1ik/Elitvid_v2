# Tasks: Доступные имена полей формы заявки

**Input**: `specs/022-form-field-labels/` — plan.md, spec.md

## Phase 1: Тест сначала

- [X] T001 [US1] `tests/visual/form-labels.spec.ts`: попап заявки на главной, имена 6 полей
- [X] T002 [US1] Прогнать тест — красный именно на именах полей (вывод записать)

## Phase 2: Правка

- [X] T003 [US1] `popup_application.blade.php`: `id` у подписей, `aria-labelledby` у 5 полей, `aria-label` у списка кода
- [X] T004 [US1] Тест — зелёный

## Phase 3: Проверка

- [X] T005 [US1] `make test-frontend`, `make lighthouse`, `make test`, `make lint`
- [X] T006 [US1] Браузер: http://localhost:8080/, открыть заявку, имена полей в дереве доступности
- [X] T007 `open-questions.md` — пункт убрать; `scripts/stop-checks.sh`; отчёт

## Dependencies

T001 → T002 → T003 → T004 → T005–T007.
