# Tasks: Страница «Цветы»

**Input**: [spec.md](spec.md), [plan.md](plan.md), [data-model.md](data-model.md), [contracts/routes.md](contracts/routes.md)

## Phase 1: Основа
- [x] T001 Миграция `database/migrations/2026_12_04_110000_create_flowers_table.php`, модель `app/Models/Flower.php`, `Product::flower()`, `config/pages.php`.

## Phase 2: US1 — страница (P1)
- [x] T002 [US1] Тест `tests/Feature/FlowersPageTest.php`: только активные, размер/артикул, 10 на странице, страница 2, 404, нет пагинации при ≤ 10, экранирование, контент страницы, ссылка в каталоге.
- [x] T003 [US1] `FlowerRepository`, `FlowerService`, `FlowerController`, маршрут `flowers`, крошки, sitemap.
- [x] T004 [US1] Вёрстка `site/flowers.blade.php` на классах растений, фон `flowers-hero.webp`, CSS, `?v=`; плитка и подвал — ссылки.

## Phase 3: US2 — корзина (P2)
- [x] T005 [US2] Тест в `FlowersPageTest`: добавить → «Удалить»; корзина показывает размер и артикул; выключенный не добавляется.
- [x] T006 [US2] `AddToCartRequest`, `CartService::lines()` (`size`), `cart.blade.php`.

## Phase 4: US3 — админка (P3)
- [x] T007 [US3] Тест `tests/Feature/FlowersAdminTest.php`: CRUD, замена фото, роли, валидация, чужой id → 404.
- [x] T008 [US3] `FlowerData`, `Create/UpdateFlowerRequest`, `Admin/FlowerController`, `Admin/FlowerService`, `Admin/FlowerRepository`, маршруты, вьюхи, пункт меню.

## Phase 5: Проверка и документация
- [x] T009 Документация (`docs/routes`, `SERVICE_MAP`, `CONSTITUTION`, `docs/human`, решение 0002), `tests/visual/pages.ts`, `open-questions.md`.
- [x] T010 `make test`, `make lint`, `make audit`, `make test-frontend`, Lighthouse, quickstart руками, граф, `check-docs.sh`.
