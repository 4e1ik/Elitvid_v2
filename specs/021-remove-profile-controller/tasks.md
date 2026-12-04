# Tasks: Удалить мёртвый ProfileController

**Input**: `specs/021-remove-profile-controller/` — plan.md, spec.md

## Phase 1: Проверка сначала

- [X] T001 [US1] `phpstan.neon`: убрать `excludePaths` с комментарием
- [X] T002 [US1] `make lint` — красный именно на `ProfileController` (вывод записать)

## Phase 2: Правка

- [X] T003 [US1] Удалить `ProfileController.php` и `ProfileUpdateRequest.php`
- [X] T004 [US1] `phpstan-baseline.neon`: убрать запись `ProfileUpdateRequest`
- [X] T005 [US1] `make lint` — зелёный

## Phase 3: Проверка

- [X] T006 [US1] `make test`, `make audit` — без ухудшений
- [X] T007 [US1] Браузер: вход в админку на http://localhost:8080/login, разделы админки открываются
- [X] T008 `open-questions.md` — пункт убрать; `scripts/stop-checks.sh`; отчёт

## Dependencies

T001 → T002 → T003–T004 → T005 → T006–T008.
