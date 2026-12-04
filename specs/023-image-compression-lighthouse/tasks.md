# Tasks: Сжатие фото и Lighthouse «Растений» и «Цветов»

**Input**: `specs/023-image-compression-lighthouse/` — plan.md, spec.md

## Phase 1: Тесты сначала

- [X] T001 [US1][US2] `tests/Feature/ImageCompressionTest.php`: загрузка 2400×1600 и 800×600, команда (пережать, повтор, нет файла)
- [X] T002 [US3] `PlantsPageTest`, `FlowersPageTest`: preload hero, viewport без запрета масштабирования
- [X] T003 Прогнать — красные по своим причинам (вывод записать)

## Phase 2: Правка

- [X] T004 [US1] `ImageService`: константы, `scaleDown` + q80
- [X] T005 [US2] `ImageRepository::paths()`, команда `images:compress`
- [X] T006 [US3] Макет: viewport, Swiper один раз, `@stack('preload')`; `@push` на двух страницах
- [X] T007 Тесты — зелёные

## Phase 3: Проверка

- [X] T008 `make test`, `make lint`, `make audit`, `make test-frontend` (снимки просмотреть)
- [X] T009 `make lighthouse` — цифры до/после владельцу; базовая линия двух страниц — только после его «да»
- [X] T010 Браузер: загрузка фото в админке (размер файла), страницы на 320/768/1440, слайдеры
- [X] T011 Документация (`SERVICE_MAP`, решение 0003), `admin-changes-prod.md`, `open-questions.md`, `stop-checks.sh`, отчёт

## Dependencies

T001–T003 → T004–T007 → T008–T011.
