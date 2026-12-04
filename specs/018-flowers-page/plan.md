# Implementation Plan: Страница «Цветы»

**Branch**: `018-flowers-page` (работа в `main`, как у 016/017) | **Date**: 2026-12-04 | **Spec**: [spec.md](spec.md)

## Summary

Цветок — `products` с `product_type = flower` плюс строка таблицы `flowers` (`size`, строка до 100) —
решение 0002. Слои и файлы — параллельно растениям (`Flower*` вместо `Plant*`), вёрстка строки и
пагинация — переиспользуются (`rd-plants`/`rd-plant` в `redesign.css`, `x-elitvid.pagination`).
Общий код с растениями не выделяется: это переделка работающего раздела, на неё нет согласия (FR-010).
Корзина пускает `flower`, у позиции ключ `size`.

## Technical Context

**Language/Version**: PHP 8.5, Laravel 13, Blade
**Primary Dependencies**: имеющиеся (`ImageService`), новых нет
**Storage**: MariaDB — таблица `flowers`, строка `page_contents` `flowers`; фото — `images`
**Testing**: `tests/Feature/FlowersPageTest.php`, `FlowersAdminTest.php`, Playwright `tests/visual/pages.ts`
**Constraints**: без горизонтальной прокрутки на 320/768/1440; базовая линия PHPStan не растёт

## Constitution Check

- I. Слои: Controller → Request (`toData()`) → `FlowerData` → Service → Repository. PASS.
- II. `in_cart` считает сервис; доступность в корзине — `AddToCartRequest`, `CartService::lines`. PASS.
- III. Новых библиотек нет. PASS.
- IV. Роли в маршрутах, как у растений. PASS.
- V. Тесты до кода, включая безопасность (гость, viewer, manager, HTML, длины, файл, чужой id). PASS.
- VI. Вопрос владельцу задан, ответ в spec.md. PASS.
- VII. Документация: `SERVICE_MAP`, `CONSTITUTION`, `docs/routes`, `docs/human`, решение 0002 дополнить. PASS.

## Files

```text
database/migrations/2026_12_04_110000_create_flowers_table.php   # таблица + page_contents 'flowers'
app/Models/Flower.php, app/Models/Product.php (flower()), config/pages.php
app/DTO/FlowerData.php, app/Http/Requests/{Create,Update}FlowerRequest.php
app/Http/Controllers/FlowerController.php, app/Http/Controllers/Admin/FlowerController.php
app/Services/FlowerService.php, app/Services/Admin/FlowerService.php
app/Repositories/FlowerRepository.php, app/Repositories/Admin/FlowerRepository.php
app/Http/Requests/AddToCartRequest.php, app/Services/CartService.php, resources/views/elitvid/site/cart.blade.php
routes/web.php, routes/breadcrumbs.php, app/Http/Controllers/SitemapController.php
resources/views/elitvid/site/flowers.blade.php, elitvid/admin/flowers/{index,form}.blade.php, layouts/elitvid/admin/admin.blade.php
includes/elitvid/redesign-directions.blade.php, components/elitvid/footer.blade.php
public/elitvid_assets/redesign/redesign.css, images/flowers-hero.webp, layouts/elitvid/elitvid.blade.php (?v=)
tests/Feature/FlowersPageTest.php, FlowersAdminTest.php, tests/visual/pages.ts
```

## Design

[data-model.md](data-model.md), [contracts/routes.md](contracts/routes.md), [quickstart.md](quickstart.md).
Research не нужен: все решения приняты в 017 (research.md там) и решении 0002.
