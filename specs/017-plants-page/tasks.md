# Tasks: Страница «Растения»

**Input**: [spec.md](spec.md), [plan.md](plan.md), [data-model.md](data-model.md), [contracts/routes.md](contracts/routes.md)

## Phase 1: Основа
- [x] T001 Миграция `database/migrations/2026_12_04_100000_create_plants_table.php` (таблица `plants` + строка `page_contents` `plants`), модель `app/Models/Plant.php`, `Product::plant()`, `config/pages.php`.

## Phase 2: US1 — страница (P1)
- [x] T002 [US1] Тест `tests/Feature/PlantsPageTest.php`: только активные, 10 на странице, страница 2, `?page=99` → 404, нет пагинации при ≤ 10, L/W/H/артикул, текст и галерея из «Контента страниц», ссылки в каталоге/подвале, HTML в названии экранируется.
- [x] T003 [US1] `app/Repositories/PlantRepository.php`, `app/Services/PlantService.php`, `app/Http/Controllers/PlantController.php`, маршрут `plants`, крошки, sitemap.
- [x] T004 [US1] Вёрстка по Figma: `resources/views/elitvid/site/plants.blade.php`, `components/elitvid/pagination.blade.php`, CSS в `redesign.css`, фон `redesign/images/plants-hero.webp`, `?v=` в каркасе; плитка и подвал — ссылки.

## Phase 3: US2 — корзина (P2)
- [x] T005 [US2] Тест в `PlantsPageTest`: добавить из списка → «Удалить»; корзина показывает L/W/H и артикул; выключенное растение не добавляется.
- [x] T006 [US2] `AddToCartRequest`, `CartService::lines()` (`dimensions`), `cart.blade.php`, стили.

## Phase 4: US3 — админка (P3)
- [x] T007 [US3] Тест `tests/Feature/PlantsAdminTest.php`: создать/изменить (замена фото)/удалить; гость → login; viewer не пишет; manager не удаляет; не-картинка, > 10 МБ, длинные поля, отрицательные L/W/H — отказ; `{plant}` чужого id → 404.
- [x] T008 [US3] `app/DTO/PlantData.php`, `CreatePlantRequest`, `UpdatePlantRequest`, `Admin/PlantController`, `Services/Admin/PlantService`, `Repositories/Admin/PlantRepository`, маршруты с ролями, вьюхи `elitvid/admin/plants/{index,form}`, пункт меню.

## Phase 5: Проверка и документация
- [x] T009 `docs/routes/*.md`, `docs/ai/SERVICE_MAP.md`, `docs/ai/CONSTITUTION.md`, `docs/human/`, решение `docs/ai/decisions/`, `tests/visual/pages.ts`, `open-questions.md` (PDF каталога).
- [x] T010 `make test`, `make lint`, `make audit`, `make test-frontend`, Lighthouse, quickstart руками, граф, `check-docs.sh`. Lighthouse новой страницы ниже 95 по общим для сайта причинам — см. отчёт владельцу.
