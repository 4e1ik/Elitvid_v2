# Implementation Plan: Свои title и description у страниц без заполненных мета

**Branch**: `036-seo-meta-fallbacks` | **Date**: 2026-12-08 | **Spec**: [spec.md](spec.md)

## Summary

Title и description считает `resources/views/layouts/elitvid/elitvid.blade.php`. Сейчас порядок такой:
если есть `$pageContent`, берутся его мета, иначе `$metaTitle` из контроллера. Пусто — подставляется дефолт сайта.
Тот же дефолт `ViewServiceProvider` заранее кладёт в `$metaTitle`, поэтому `$metaTitle` никогда не бывает пустым.
Карточки урн, кашпо и скамей (`UrnController`, `PotController`, `BenchController`) при пустых мета товара
передают «Товар» и «Описание товара».

Правка:

1. Макет — один порядок для всех страниц, пустая строка и пробелы считаются пустыми (`filled`):
   мета `$pageContent` → `$metaTitle` / `$metaDescription` контроллера → секции страницы `seoTitle` /
   `seoDescription` → дефолт сайта. Дефолт остаётся только в макете, из `ViewServiceProvider` он убирается.
2. `Product::seoTitle(string $kind)` и `Product::seoDescription(string $kind)`: заполненные мета или текст по
   названию («Урна MONRO из полистоуна — Elitvid» и т. д.). Три контроллера вызывают их вместо «Товар».
3. Секции `seoTitle` / `seoDescription` рядом с h1 во вьюхах `urns`, `plants`, `flowers`, `flowerbeds` и `cart`.
   Для категорий это запасной текст: мета из админки его перекрывают (п. 1).

## Technical Context

**Language/Version**: PHP 8.5, Laravel 13, Blade
**Testing**: `tests/Feature/SeoMetaFallbackTest.php` до кода; затем phpunit, Pint, PHPStan, `make test-frontend`,
`make lighthouse`; стенд — повторный обход sitemap и меню скриптом
**Constraints**: без зависимостей и миграций; тексты в БД и админке не меняются
**Data model / contracts**: нет новых полей; два метода модели `Product`

## Constitution Check

| Принцип | Статус | Как соблюдается |
|---------|--------|-----------------|
| I. Слои | ✅ | новых слоёв не нужно: текст по полям модели, контроллеры уже передают `metaTitle` |
| II. Логика на бэкенде; тексты из админки не хардкодятся | ✅ | мета из админки всегда важнее; во вьюхах только запасной текст |
| III. Стек | ✅ | зависимостей нет |
| V. Тесты | ✅ | тест краснеет до правки; стенд — обход |
| VII. Документация | ✅ | `docs/ai/seo-i-foto.md` — порядок выбора title/description |
| VIII. Минимальность | ✅ | блог и главная не трогаются (у блога мета заполнены) |

## Project Structure

```text
resources/views/layouts/elitvid/elitvid.blade.php      # порядок выбора мета, filled(), секции
app/Providers/ViewServiceProvider.php                  # убрать дефолт metaTitle/metaDescription
app/Models/Product.php                                 # seoTitle(), seoDescription()
app/Http/Controllers/{Urn,Pot,Bench}Controller.php     # вызвать методы модели
resources/views/elitvid/site/{urns,plants,flowers,flowerbeds,cart}.blade.php  # секции seoTitle/seoDescription
tests/Feature/SeoMetaFallbackTest.php                  # новый тест
docs/ai/seo-i-foto.md                                  # порядок выбора мета
```

## Complexity Tracking

Нет.
