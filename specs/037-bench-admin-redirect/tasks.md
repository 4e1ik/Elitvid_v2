# Tasks: Возврат в список своей коллекции после сохранения скамьи

**Input**: [spec.md](spec.md), [plan.md](plan.md)
**Tests**: да — конституция V, тест до кода.

## Phase 1: Setup

- [x] T001 Замер «до» записан в spec.md (раздел «Замер до правки»)

## Phase 2: Tests first

- [x] T002 Тест `tests/Feature/ProductAdminRedirectTest.php`: для 5 коллекций скамеек, 2 кашпо и урны хелпер даёт
  список своей коллекции; PUT скамьи `lines` и `Solo` редиректит в её список. Прогнать — красный.

## Phase 3: User Story 1 — возврат в свой список (P1)

- [x] T003 [US1] `app/Helpers/ProductRouteCreatingHelper.php`: `lines` → `admin_benches_lines`, `Solo` → `admin_benches_solo`

## Phase 4: Polish

- [x] T004 phpunit целиком, Pint по изменённым файлам, PHPStan, `scripts/stop-checks.sh`
- [x] T005 Стенд `http://localhost:8080`, админ: создать и поправить скамью LINES и SOLO — открывается список своей
  коллекции; тестовые скамьи удалить
