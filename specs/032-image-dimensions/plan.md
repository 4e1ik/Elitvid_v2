# Implementation Plan: Размеры картинок против сдвига вёрстки

**Branch**: `032-image-dimensions` | **Date**: 2026-12-08 | **Spec**: [spec.md](spec.md)

## Summary

Сейчас: `#first_image` и фото «Других форм» — без `width`/`height`; фото галереи `.main-image__image`
прячет `imageUpdater.js` только после `DOMContentLoaded`; образцы цветов (48×48, 72×72), фактур (120×60,
240×120), фото форм кашпо (420×340) и коллекций скамеек (500×260) — без размеров. CSS у этих картинок
задаёт только ширину, поэтому атрибут `height` без `height: auto` растянул бы картинку.

Правка:
1. `Image::size()` — `[ширина, высота]` из заголовка файла на диске `public` (`getimagesize`); файла нет или он не картинка — `Image::PLACEHOLDER_SIZE` = `[800, 600]`. `Product::mainImageSize()` — `mainImage()?->size()` или заглушка. Рядом с `mainImageUrl()` (031).
2. Карточки `benches/bench_product_page`, `pots/pot_product_page`, `urns/urn_product_page`: `width`/`height` у `#first_image` и у фото «Других форм»; у образцов цветов и фактур — размеры файлов числами.
3. `redesign.css`: `main .product img, main .offered_products img { height: auto; }` — атрибут задаёт только пропорцию; правила, где высота задана явно (фактуры на mobile), сильнее. `.main-image__image { display: none; }` — галерея скрыта сразу, скрипт показывает выбранное фото inline-стилем, как сейчас.
4. `components/elitvid/form-row`: пропсы `width`, `height` → атрибуты; `pots`, `benches` передают размеры. CSS `.rd-form-row__image`: `width: 100%; object-fit: contain` вместо `width: auto` — рамка во всю колонку, фото по центру того же размера (как `justify-self: center` раньше), высота резервируется по пропорции.
5. `tests/visual/lighthouse.mjs`: печатать медиану CLS; адреса из аргументов прогоняются и вне `pages.ts` (для карточек товаров).

## Technical Context

**Language/Version**: PHP 8.5, Laravel 13, Blade, CSS
**Testing**: `tests/Feature/ImageDimensionsTest.php` до кода (Storage::fake('public'), `UploadedFile::fake()->image`); затем `make test`, Pint, PHPStan, `make test-frontend`, `make lighthouse` + карточки товаров
**Constraints**: без зависимостей и миграций; вид страниц не меняется

## Constitution Check

| Принцип | Статус | Как соблюдается |
|---------|--------|-----------------|
| I. Слои | ✅ | размеры дают модели, вьюхи выводят |
| II. Логика на бэкенде | ✅ | «какой размер, если файла нет» решают `Image::size()` / `Product::mainImageSize()` |
| III. Стек | ✅ | зависимостей нет, `getimagesize` из PHP |
| V. Тесты | ✅ | тесты краснеют до правки |
| VIII. Минимальность | ✅ | два метода, атрибуты по месту, два CSS-правила; размеры в БД не храним |
