# Implementation Plan: Корзина по новому макету

**Branch**: `016-cart-redesign` (текущая ветка) | **Date**: 2026-12-04 | **Spec**: [spec.md](spec.md)

## Summary

Корзина хранит в сессии только id товаров (`CartRepository`), это не меняется. `CartService::lines()` начинает отдавать для позиции фото, артикул и варианты (`data` из `bench`/`pot`/`urn`) и список видимых колонок; запрос товаров уходит из сервиса в новый `ProductRepository` (конституция I). Вьюха `cart.blade.php` перевёрстана по макету, стили — в `redesign.css`. Новая колонка `products.article` (nullable, 50) — поле в общих формах `create_product` / `update_product`, правило в `CreateProductRequest` / `UpdateProductRequest`. Новая колонка `order_items.article` — заполняется в `CartService::place()`, выводится в `mail/order_mail.blade.php`.

## Technical Context

**Language/Version**: PHP 8.5, Laravel 13, Blade, CSS `public/elitvid_assets/redesign/redesign.css`
**Storage**: MariaDB: `products.article`, `order_items.article` (обе nullable string(50))
**Testing**: PHPUnit `tests/Feature/CartPageTest.php` (новый), база `elitvid_testing`; `make test-frontend`
**Constraints**: окно заявки, маршруты `cart.*`, правило `canOrder` не меняются; новые маршруты не нужны
**Scale/Scope**: 82 товара; корзина — единицы позиций, один запрос товаров, связи типа и картинки — лениво

## Constitution Check

- I. Слои: новый запрос — `ProductRepository::forCart()` (без `with()`, связи лениво — см. tasks T003); сервис к модели напрямую больше не ходит в `lines()`. Админская форма товара — существующий код (`ProductController` без DTO), добавляется только поле; слои админки товара не перестраиваются (не трогать соседнее).
- II. Доступность, видимые колонки и `canOrder` считает бэкенд; вьюха выводит готовое.
- III. Новых библиотек нет. IV. Новых маршрутов нет; правка товара уже закрыта `deny.roles:viewer`.
- V. Тест до кода; вёрстка 320/768/1440. IX. Артикул: `nullable|string|max:50`, вывод через `{{ }}`.
- VIII. Формат позиции: ключ `variants` (размер/вес/стоимость). Растения добавят свой ключ, не ломая этот — кода «на будущее» не пишем.

## Project Structure

```text
database/migrations/2026_12_04_000000_add_article_to_products_and_order_items.php
app/Models/Product.php, app/Models/OrderItem.php      # fillable article
app/Repositories/ProductRepository.php                 # forCart(ids)
app/Services/CartService.php                           # lines(), place()
app/Http/Requests/{Create,Update}ProductRequest.php    # article
resources/views/includes/elitvid/admin/{create,update}_product.blade.php
resources/views/elitvid/site/cart.blade.php
resources/views/mail/order_mail.blade.php
public/elitvid_assets/redesign/redesign.css (+ ?v= в layouts/elitvid/elitvid.blade.php)
tests/Feature/CartPageTest.php
```

**Structure Decision**: правки в существующих слоях, новый класс — только `ProductRepository`.

## Complexity Tracking

Нарушений нет.
