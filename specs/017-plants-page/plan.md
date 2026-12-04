# Implementation Plan: Страница «Растения»

**Branch**: `017-plants-page` (работа в `main`, как у 016) | **Date**: 2026-12-04 | **Spec**: [spec.md](spec.md)

## Summary

Растение — запись `products` с `product_type = plant` плюс строка новой таблицы `plants`
(`length`, `width`, `height`). Так же лягут «Цветы»: `product_type = flower` + таблица `flowers`
(`size`). Публичная страница `GET /napravleniya/rasteniya` (`plants`) — вёрстка по кадру 318:4013 на
каркасе редизайна (`rd-hero--crumbs`, `x-elitvid.works`), 10 растений на странице, кнопки корзины
в строке. Текст и галерея — запись `page_contents.page = plants` (как у урн). Админка — свой
раздел «Растения» (CRUD) по слоям Controller → Request → DTO → Service → Repository.
Корзина (спека 016) пускает `plant` и отдаёт у позиции `dimensions` (L/W/H).

## Technical Context

**Language/Version**: PHP 8.5, Laravel 13, Blade
**Primary Dependencies**: имеющиеся (Intervention Image через `ImageService`, Swiper, jQuery); новых нет
**Storage**: MariaDB — новая таблица `plants`, строка `page_contents`; фото — `images` (morph на `products`)
**Testing**: PHPUnit feature-тесты (`tests/Feature/PlantsPageTest.php`, `PlantsAdminTest.php`), Playwright (`tests/visual/pages.ts`)
**Target Platform**: сайт http://localhost:8080 (Docker)
**Constraints**: без горизонтальной прокрутки на 320/768/1440; PHPStan не наращивать базовую линию
**Scale/Scope**: десятки растений; пагинация по 10

## Constitution Check

- I. Слои — новый код (админ CRUD, публичный список) идёт Controller → Request (`toData()`) → DTO →
  Service → Repository. Переиспользуется `ImageService` (существующий) для фото. PASS.
- II. Доступность товара в корзине решает бэкенд (`AddToCartRequest`, `CartService::lines`), «в корзине ли»
  считает сервис, вьюха берёт готовое `in_cart`. Тексты первого экрана — в коде по решению владельца
  (в админке не правятся), «Описание категории» и галерея — из админки. PASS.
- III. Новых библиотек нет. PASS.
- IV. Роли в маршрутах: чтение — все роли админки, запись — `deny.roles:viewer`, удаление — `role.access:admin`. PASS.
- V. Тесты до кода, включая безопасность (гость/viewer, HTML, длина, не-картинка, большой файл, чужой id). PASS.
- VI. Вопросы владельцу заданы и записаны в spec.md. PASS.
- VII. Документация: `docs/ai/SERVICE_MAP.md`, `docs/ai/CONSTITUTION.md`, `docs/routes/*.md`, `docs/human/`, решение `docs/ai/decisions/`. PASS.
- VIII. Отдельной страницы товара нет, slug растению не генерируется. PASS.

## Design

Подробно — [research.md](research.md), [data-model.md](data-model.md), [contracts/routes.md](contracts/routes.md).

## Files

```text
database/migrations/2026_12_04_100000_create_plants_table.php        # таблица + page_contents 'plants'
app/Models/Plant.php, app/Models/Product.php (plant())
app/DTO/PlantData.php
app/Http/Requests/CreatePlantRequest.php, UpdatePlantRequest.php
app/Http/Controllers/PlantController.php                               # сайт
app/Http/Controllers/Admin/PlantController.php                         # админка
app/Services/PlantService.php, app/Services/Admin/PlantService.php
app/Repositories/PlantRepository.php, app/Repositories/Admin/PlantRepository.php
app/Http/Requests/AddToCartRequest.php, app/Services/CartService.php   # plant в корзине
app/Http/Controllers/SitemapController.php, routes/web.php, routes/breadcrumbs.php, config/pages.php
resources/views/elitvid/site/plants.blade.php, components/elitvid/pagination.blade.php
resources/views/elitvid/admin/plants/{index,form}.blade.php, layouts/elitvid/admin/admin.blade.php
resources/views/elitvid/site/cart.blade.php, includes/elitvid/redesign-directions.blade.php, components/elitvid/footer.blade.php
public/elitvid_assets/redesign/redesign.css, images/plants-hero.webp, layouts/elitvid/elitvid.blade.php (?v=)
tests/Feature/PlantsPageTest.php, tests/Feature/PlantsAdminTest.php, tests/visual/pages.ts
```

## Post-design Constitution Check

Повторная проверка после data-model и contracts — нарушений нет.
