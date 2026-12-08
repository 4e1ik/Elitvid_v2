# Implementation Plan: Open Graph и структурированные данные

**Branch**: `030-og-jsonld` | **Date**: 2026-12-08 | **Spec**: [spec.md](spec.md)

## Summary

Сейчас в `<head>` макета `layouts/elitvid/elitvid.blade.php` только title, description и canonical (029);
Open Graph и JSON-LD нет. Хлебные крошки — Tabuna (`routes/breadcrumbs.php`), видимые выводят
`includes/elitvid/breadcrumbs.blade.php` (старый вид) и `components/elitvid/breadcrumbs.blade.php` (новый, без «Главной»).

Правка:
1. Макет: title, description и canonical считаются один раз в `@php` и используются в `<title>`,
   `meta description`, `link canonical` и Open Graph. `og:image` = секция `ogImage`, иначе `hero.webp`.
2. Вьюхи задают `@section('ogImage', …)`: разделы — свою картинку шапки (та же, что в `redesign.css`),
   коллекции — в своих 6 вьюхах, товары — `mainImage()`, статья — `$blog->main_image`, статическая
   страница — её главное фото. Нет фото — секции нет.
3. `includes/elitvid/seo-organization.blade.php` — JSON-LD Organization (из шапки/подвала: почта, 4 телефона,
   логотип `logo.svg`), подключается в `<head>` макета.
4. `includes/elitvid/breadcrumbs-jsonld.blade.php` — BreadcrumbList из `Breadcrumbs::current()` (весь путь,
   с «Главной»); подключается внутри обоих видов крошек → разметка есть ровно там, где крошки видны.
5. JSON — `json_encode(…, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG)`.

## Technical Context

**Language/Version**: PHP 8.5, Laravel 13, Blade; `tabuna/breadcrumbs` уже установлен
**Testing**: `tests/Feature/SeoOpenGraphTest.php` до кода; затем `make test`, Pint, PHPStan, `make test-frontend`, `make lighthouse`
**Constraints**: без зависимостей, миграций и изменений вёрстки

## Constitution Check

| Принцип | Статус | Как соблюдается |
|---------|--------|-----------------|
| II. Логика на бэкенде | ✅ | доменных решений нет: разметка из уже показанных данных |
| III. Стек | ✅ | зависимостей нет |
| V. Тесты | ✅ | тест краснеет до правки; Pint, test-frontend, lighthouse |
| VIII. Минимальность | ✅ | два партиала, макет, однострочные секции во вьюхах |
| IX. Безопасность | ✅ | ввода нет; `JSON_HEX_TAG` + тест с `</script>` в названии |
