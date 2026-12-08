# Implementation Plan: Возврат в список своей коллекции после сохранения скамьи

**Branch**: `037-bench-admin-redirect` | **Date**: 2026-12-08 | **Spec**: [spec.md](spec.md)

## Summary

Адрес возврата после `products.store`, `products.update` и `products.destroy` выбирает
`App\Helpers\ProductRouteCreatingHelper::route()` по типу товара и коллекции. В таблице скамеек перепутаны две строки:
`'lines' => admin_benches_solo` и `'Solo' => admin_benches_lines`. Списки `Admin\BenchController@lines` / `@solo`
фильтруют `lines` / `Solo` верно. Правка: поменять местами два значения в хелпере.

## Technical Context

**Language/Version**: PHP 8.5, Laravel 13
**Testing**: `tests/Feature/ProductAdminRedirectTest.php` до кода; затем phpunit, Pint, PHPStan; стенд — создание и правка скамьи LINES и SOLO
**Constraints**: без зависимостей; возврат остальных коллекций не меняется
**Data model / contracts**: нет

## Constitution Check

| Принцип | Статус | Как соблюдается |
|---------|--------|-----------------|
| II. Логика на бэкенде | ✅ | правка в хелпере |
| III. Стек | ✅ | зависимостей нет |
| V. Тесты | ✅ | тест краснеет до правки |

## Project Structure

```text
app/Helpers/ProductRouteCreatingHelper.php     # поменять местами lines / Solo
tests/Feature/ProductAdminRedirectTest.php     # новый тест: все коллекции + PUT скамьи
```

Документация: `docs/routes/admin.md` адрес возврата не описывает — правок нет.

## Complexity Tracking

Нет.
