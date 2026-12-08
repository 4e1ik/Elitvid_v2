# Implementation Plan: В sitemap только HTML-страницы

**Branch**: `035-sitemap-no-pdf` | **Date**: 2026-12-08 | **Spec**: [spec.md](spec.md)

## Summary

`/sitemap.xml` строит `App\Http\Controllers\SitemapController@index` (маршрут `routes/web.php`, статического
`public/sitemap.xml` нет). В список адресов вручную добавлены два PDF-каталога с жёстким доменом
`https://elitvid.com/elitvid_assets/newDesign/newDesign/files/{pots,benches}.pdf`. Остальные адреса строятся через
`route()` и проверены на стенде: 200, canonical = `<loc>`.

Правка: удалить два блока с PDF из `SitemapController`. Ссылки «Скачать каталог» во вьюхах не трогаем.

## Technical Context

**Language/Version**: PHP 8.5, Laravel 13
**Testing**: `tests/Feature/SitemapTest.php` до кода; затем phpunit, Pint, PHPStan; стенд — обход всех `<loc>`
**Constraints**: без зависимостей; состав остальных адресов не меняется
**Data model / contracts**: нет

## Constitution Check

| Принцип | Статус | Как соблюдается |
|---------|--------|-----------------|
| II. Логика на бэкенде | ✅ | правка в контроллере sitemap |
| III. Стек | ✅ | зависимостей нет |
| V. Тесты | ✅ | тест краснеет до правки |

## Project Structure

```text
app/Http/Controllers/SitemapController.php   # убрать 2 адреса PDF
tests/Feature/SitemapTest.php                # новый тест
docs/routes/public.md                        # пометка: в sitemap только HTML-страницы
```

## Complexity Tracking

Нет.
