# Implementation Plan: Сдвиг вёрстки от плашки cookies и шрифтов

**Branch**: `033-cookie-banner-cls` | **Date**: 2026-12-08 | **Spec**: [spec.md](spec.md)

## Summary

Сейчас: плашка `div.cookie-consent` в начале `body` с `position: fixed; bottom: 16px` (спека 027) — контент не толкает.
Шрифты объявлены в `style.css` и `redesign.css` с `font-display: swap`, браузер узнаёт о них только после разбора CSS,
поэтому первый кадр рисуется запасным шрифтом. Подмена меняет высоту плашки (прижата низом — сдвигается верх),
переносит строки заголовка первого экрана и сдвигает шапку. Трасса — [research.md](research.md).

Правка — `layouts/elitvid/elitvid.blade.php`, рядом с существующими `preload`:
`<link rel="preload" as="font" type="font/woff2" crossorigin>` для `Montserrat-Regular.woff2`, `Montserrat-Medium.woff2`,
`Montserrat-Light-cyrillic.woff2`. CSS, разметка и скрипт плашки не меняются.

`tests/visual/lighthouse.mjs` взят из ветки `032-image-dimensions` целиком (печать CLS, прогон любого адреса) —
нужен для замера; при слиянии 032 конфликта нет, файл тот же.

## Technical Context

**Language/Version**: PHP 8.5, Laravel 13, Blade
**Testing**: `tests/Feature/FontPreloadTest.php` до кода; затем phpunit, Pint, PHPStan, `make test-frontend`, `make lighthouse` + `/` и три карточки
**Constraints**: без зависимостей; вид страниц не меняется (`swap` остаётся)
**Data model / contracts**: нет — данных и внешних интерфейсов задача не трогает

## Constitution Check

| Принцип | Статус | Как соблюдается |
|---------|--------|-----------------|
| II. Логика на бэкенде | ✅ | логики нет — три тега в макете |
| III. Стек | ✅ | зависимостей нет |
| V. Тесты | ✅ | тест краснеет до правки; вёрстка — снапшоты `make test-frontend` (320/768/1440) |
| VII. Документация | ✅ | `docs/ai/seo-i-foto.md` — раздел о сдвиге вёрстки, ≤ 150 строк |
| VIII. Минимальность | ✅ | одна вьюха; CSS и скрипт плашки не трогаем |

## Files

- `resources/views/layouts/elitvid/elitvid.blade.php` — три `preload`
- `tests/Feature/FontPreloadTest.php` — новый
- `tests/visual/lighthouse.mjs` — из ветки 032
- `docs/ai/seo-i-foto.md`, `docs/ai/graphify-out/` — документация и граф
