# Implementation Plan: Сжатие фото и Lighthouse «Растений» и «Цветов»

**Branch**: `main` | **Date**: 2026-12-04 | **Spec**: [spec.md](spec.md)

## Summary

1. `app/Services/ImageService.php`: константы `MAX_SIDE = 1920`, `WEBP_QUALITY = 80`; в `save()` перед кодированием
   `scaleDown(MAX_SIDE, MAX_SIDE)`, `toWebp(WEBP_QUALITY)` вместо `toWebp(100)`. Фолбэки чтения (Imagick, «как есть»)
   не меняются.
2. Новая команда `images:compress` (`app/Console/Commands/CompressImages.php`): пути из
   `ImageRepository::paths()` (уникальные `images.image`), только `.webp` на диске `public`; чтение GD, правило из
   констант `ImageService`; пишет поверх, если копия легче хотя бы на 10 %; итог — пережато / оставлено / пропущено
   (с путями). `ConvertImagesToWebP` не меняется: он про формат, путь к файлу из `images.image` берём так же
   (`str_replace('public/', '', …)`).
3. `layouts/elitvid/elitvid.blade.php`: `meta viewport` = `width=device-width, initial-scale=1`; убрать
   `swiper.min.css` и `swiper.min.js` (та же 11.2.4 есть в `swiper-bundle.min.*`); `@stack('preload')` в `<head>`.
4. `site/plants.blade.php`, `site/flowers.blade.php`: `@push('preload')` — `<link rel="preload" as="image">` на
   `redesign/images/plants-hero.webp` / `flowers-hero.webp` (одна картинка и на mobile, и на desktop — `redesign.css`).
5. Сторонние скрипты не трогаем. Базовая линия Lighthouse — после согласия владельца по цифрам.

## Technical Context

**Testing**: сначала тесты (красные до правки):
- `tests/Feature/ImageCompressionTest.php` — `Storage::fake('public')`: `ImageService::save` с
  `UploadedFile::fake()->image(2400×1600)` → webp 1920×1280; 800×600 → 800×600 webp. Команда: большой webp →
  1920 px, запись в `images` прежняя; второй запуск файл не меняет; отсутствующий файл назван в выводе, код 0.
- `PlantsPageTest` / `FlowersPageTest` — в ответе `rel="preload"` на hero, `viewport` без `user-scalable=no`.

Затем `make test`, `make lint`, `make audit`, `make test-frontend` (снимки и вёрстка слайдеров), `make lighthouse`,
браузер: загрузка фото в админке и страницы на 320/768/1440.

## Constitution Check

| Принцип | Статус | Как соблюдается |
|---------|--------|-----------------|
| I. Слои | ✅ | запрос путей — в `ImageRepository`, команда без запросов |
| III. Стек | ✅ | Intervention Image 3 уже стоит, новых зависимостей нет |
| V. Тесты | ✅ | тесты до кода; test-frontend, lighthouse, браузер |
| VIII. Минимальность | ✅ | правило — две константы, без настроек |

## Project Structure

```text
app/Services/ImageService.php                       # константы, scaleDown + q80
app/Repositories/ImageRepository.php                # + paths()
app/Console/Commands/CompressImages.php             # новая команда images:compress
resources/views/layouts/elitvid/elitvid.blade.php   # viewport, Swiper один раз, @stack('preload')
resources/views/elitvid/site/{plants,flowers}.blade.php  # preload hero
tests/Feature/ImageCompressionTest.php, PlantsPageTest.php, FlowersPageTest.php
docs/ai/SERVICE_MAP.md, docs/ai/decisions/0003-szhatie-foto.md, admin-changes-prod.md
```

## Итог реализации (2026-12-04)

- Тесты до правки красные (размер 2400, нет `images:compress`, нет preload/viewport), после — зелёные; `make test`
  80/80, `make lint`, `make audit` — без новых; `make test-frontend` 72/72.
- Lighthouse (медиана 3 прогонов), «Растения» / «Цветы»: mobile performance 77/76 → 83/83, accessibility 94/93 →
  100, best-practices 77 (Метрика). Остальные страницы — accessibility 100 (блог 94/90), performance в шуме стенда:
  A/B HEAD против правки на `/` и «Урнах» — 61–70 против 64–73, систематической разницы нет.
- Базовая линия записана только для двух страниц (согласие владельца): rasteniya mobile 73 (шум прогона), cvety 82;
  проверка по ним — «ухудшений нет». Остаток (сторонние скрипты) — в `open-questions.md`.
- Браузер http://localhost:8080: «Растения» 320, «Цветы» 1440 — вид прежний, hero грузится через preload; главная —
  3/3 слайдера инициализированы; админка «Растения → Добавить» с JPEG 2400×1600 (829 КБ) → webp 1920×1280, 174 КБ,
  показан на сайте; тестовое растение удалено вместе с файлом.
- Сухой прогон `images:compress` на локальных данных (без записи): 1118 пережать, 9 оставить; 162 МБ → 37 МБ.
