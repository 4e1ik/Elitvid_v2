# Implementation Plan: SEO-исправления — 404, canonical, alt

**Branch**: `029-seo-404-canonical-alt` | **Date**: 2026-12-08 | **Spec**: [spec.md](spec.md)

## Summary

Сейчас:
- `StaticPagesController::index` ищет страницу внутри `try`, не находит → `null` уходит во вьюху →
  `$pageContent->images()` бросает `Error`, его `catch (\Exception)` не ловит → 500.
- Canonical выводят только три карточки товара через `@section('cannonicalUrl')` в макете.
- Фото товара: `alt="{{ $image->description_image ?? '' }}"` — пустое описание даёт пустой alt.
  В `plants`/`flowers` уже принят образец `description_image ?: $product->name`.

Правка:
1. Контроллер: поиск страницы до `try`, `abort_unless($pageContent, 404)` — без лишней записи в лог на каждый мусорный адрес.
2. Макет `layouts/elitvid/elitvid.blade.php`: если секции `cannonicalUrl` нет и страница не 404
   (секция `404`), вывести `<link rel="canonical">` = `url()->current()` плюс `?page=N`, если `page` есть в запросе.
3. Alt фото товара → `description_image ?: name` в: карточках скамьи, кашпо, урны (главное фото,
   галерея, «похожие товары»), `urns.blade.php`, `components/elitvid/collection-page.blade.php`.

## Technical Context

**Language/Version**: PHP 8.5, Laravel 13, Blade
**Testing**: PHPUnit (`make test`), Playwright (`make test-frontend`), Lighthouse (`make lighthouse`)
**Target Platform**: публичный сайт, http://localhost:8080
**Constraints**: без зависимостей, без миграций; вёрстка не меняется

Тесты пишутся до кода — `tests/Feature/SeoBasicsTest.php`:
- несуществующая и выключенная статическая страница → 404 без текста исключения; включённая → 200;
- главная, каталог, статья, статическая страница → один canonical без параметров при `?utm_source=x&foo=1`;
- `?page=2` сохраняется в canonical; карточка товара → один canonical (свой);
- 404 → canonical нет;
- фото товара без описания → alt = название в карточке и в каталоге коллекции/урн; заданное описание остаётся;
- название с кавычками экранируется (тест на опасный ввод).

## Constitution Check

| Принцип | Статус | Как соблюдается |
|---------|--------|-----------------|
| I. Слои | ⚠️ обоснованно | новых слоёв нет: правка одной строки в существующем контроллере, рефакторинг на слои вне задачи (VIII) |
| II. Логика на бэкенде | ✅ | canonical — URL текущего запроса, alt — fallback на название, решений домена нет |
| III. Стек | ✅ | зависимостей нет |
| V. Тесты | ✅ | тест краснеет до правки; Pint, test-frontend, lighthouse |
| VIII. Минимальность | ✅ | один контроллер, макет, 5 вьюх |
| IX. Безопасность | ✅ | ввода нет; название в alt экранируется `{{ }}`, тест на кавычки |

## Project Structure

```text
app/Http/Controllers/StaticPagesController.php
resources/views/layouts/elitvid/elitvid.blade.php
resources/views/elitvid/site/{benches/bench,pots/pot,urns/urn}_product_page.blade.php
resources/views/elitvid/site/urns.blade.php
resources/views/components/elitvid/collection-page.blade.php
tests/Feature/SeoBasicsTest.php
docs/ai/… и docs/human/… — SEO-раздел
```
