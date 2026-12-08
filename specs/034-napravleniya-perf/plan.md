# Implementation Plan: Скорость страницы «Наши направления» на телефоне

**Branch**: `034-napravleniya-perf` | **Date**: 2026-12-08 | **Spec**: [spec.md](spec.md)

## Summary

Сейчас `layouts/elitvid/elitvid.blade.php` подключает на всех страницах `swiper-bundle.min.css`, `swiper-bundle.min.js`
и `js/sliders/main_slider.js`. На `/napravleniya` слайдера нет, а скрипт (~150 КБ) попадает в расчёт LCP. Разбор —
[research.md](research.md).

Правка:

1. Новый partial `includes/elitvid/swiper.blade.php`: `@once @push('swiper')` — три тега в прежнем порядке
   (стили, библиотека, `main_slider.js` с `defer`). В макете на месте `<link>` стилей слайдера — `@stack('swiper')`,
   теги скриптов слайдера из макета убираются.
2. `@include('includes.elitvid.swiper')` — во всех вьюхах со слайдером: `components/elitvid/works.blade.php`,
   `elitvid/site/index.blade.php`, `static_page`, `bollards_and_fencing`, `decorations`,
   `pots/pot_product_page`, `benches/bench_product_page`, `urns/urn_product_page`.
3. Фото плиток (`public/elitvid_assets/redesign/images/{beds,pots,flowers,plants,benches,rotunda,parklets,pillars,gazebo,urns}.webp`)
   пережимаются на месте до ширины 800 px (webp 70; портретные обрезаны по центру до 367:280). Имена и разметка не меняются.

## Technical Context

**Language/Version**: PHP 8.5, Laravel 13, Blade
**Testing**: `tests/Feature/SwiperAssetsTest.php` до кода; затем phpunit, Pint, PHPStan, `make test-frontend`, `make lighthouse`
**Constraints**: без зависимостей; вид страниц не меняется; слайдеры работают как прежде
**Data model / contracts**: нет — данных и внешних интерфейсов задача не трогает

## Constitution Check

| Принцип | Статус | Как соблюдается |
|---------|--------|-----------------|
| II. Логика на бэкенде | ✅ | логики нет — подключение тегов во вьюхах |
| III. Стек | ✅ | зависимостей нет; сжатие — Imagick, уже есть в контейнере |
| V. Тесты | ✅ | тест краснеет до правки; вёрстка и консоль — `make test-frontend` (320/768/1440) |
| VII. Документация | ✅ | `docs/ai/seo-i-foto.md` — раздел о скорости, ≤ 150 строк |
| VIII. Минимальность | ✅ | partial с одним назначением; JS и CSS слайдера не трогаем |

## Files

- `resources/views/layouts/elitvid/elitvid.blade.php` — `@stack('swiper')` вместо трёх тегов
- `resources/views/includes/elitvid/swiper.blade.php` — новый
- 8 вьюх со слайдером — `@include`
- `public/elitvid_assets/redesign/images/*.webp` — 10 плиток
- `tests/Feature/SwiperAssetsTest.php` — новый
- `docs/ai/seo-i-foto.md`, `docs/ai/graphify-out/` — документация и граф
