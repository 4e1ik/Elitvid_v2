# Tasks: Сдвиг вёрстки от плашки cookies и шрифтов

**Input**: [plan.md](plan.md), [spec.md](spec.md), [research.md](research.md)

## Phase 1: Setup

- [x] T001 Ветка `033-cookie-banner-cls` от `main`; `tests/visual/lighthouse.mjs` из ветки `032-image-dimensions`
- [x] T002 Замер «до»: `/` и три карточки, медиана трёх прогонов — в spec.md

## Phase 2: User Story 1 — страница не прыгает при подгрузке шрифтов (P1)

- [x] T003 [US1] Тест `tests/Feature/FontPreloadTest.php`: на `/` и `/cart` есть `preload` трёх шрифтов с `as="font"` и `crossorigin`, файлы существуют; прогнать — красный
- [x] T004 [US1] `resources/views/layouts/elitvid/elitvid.blade.php`: три `<link rel="preload" as="font">`; тест зелёный

## Phase 3: Polish

- [x] T005 phpunit целиком, Pint по изменённым PHP, PHPStan
- [x] T006 Замер «после» (`/` и три карточки) и `make lighthouse`
- [x] T007 `make test-frontend`, ручная проверка плашки на стенде
- [x] T008 `docs/ai/seo-i-foto.md` — раздел о сдвиге вёрстки; `scripts/stop-checks.sh` (граф)
