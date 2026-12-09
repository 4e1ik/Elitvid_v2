# Implementation Plan: Раздел админки «Страницы» и картинка меню в плитках

**Branch**: `040-admin-pages-merge` | **Date**: 2026-12-09 | **Spec**: [spec.md](spec.md)
**Input**: Feature specification from `specs/040-admin-pages-merge/spec.md`

## Summary
Плитки направлений и шапки страниц сайта начинают читать картинку меню, название, H1, подзаголовок
и главную картинку из админки с откатом на текущие значения. Страницам сайта (`PageContent`)
добавляются эти поля; два раздела админки сводятся в один список «Страницы». Решения — [research.md](research.md).

## Technical Context
**Language/Version**: PHP 8.5, Laravel 13, Blade
**Primary Dependencies**: установленные (Intervention Image через `ImageService`), новых нет
**Storage**: MariaDB — 3 колонки в `page_contents`; файлы — диск `public/images`
**Testing**: PHPUnit (Feature, база `elitvid_testing`), Pint, `make test-frontend`
**Target Platform**: Docker-стенд http://localhost:8080
**Project Type**: веб-сайт + админка (монолит)
**Performance Goals**: плитки — не больше 2 запросов на страницу (страницы сайта + статические с картинками)
**Constraints**: без данных в админке вывод идентичен текущему
**Scale/Scope**: ~19 страниц сайта, 3 статические в плитках, 10 плиток

## Constitution Check
| Принцип | Статус |
|---|---|
| I. Слои | ✅ Request `toData()` → `PageContentData` → `PageContentService` → репозитории; composer плиток читает через репозитории |
| II. Правила на бэкенде | ✅ «есть ли картинка» решают методы модели; тексты из админки больше не хардкодятся |
| III. Стек | ✅ без новых библиотек |
| IV. Роли в маршрутах | ✅ маршруты и middleware прежние; redirect `static_pages.index` в той же группе |
| V. Тесты | ✅ Feature-тесты до кода; Pint; 320/768/1440; проход на стенде |
| VI. Ясность | ✅ развилки решены владельцем 2026-12-09 |
| VII. Документация | ✅ `docs/routes.md`, `docs/ai`, `docs/human` по разделу «После изменений» `app/AGENTS.md` |
| VIII. Минимальность | ✅ `StaticPageService` не трогаем; старый `directions.blade.php` не трогаем |
| IX. Безопасность | ✅ тесты: viewer → 403, не-картинка, файл > 10 МБ, чужой id → 404 |

Повторная проверка после Phase 1: нарушений нет.

## Project Structure

### Documentation (this feature)
```text
specs/040-admin-pages-merge/
├── plan.md, research.md, data-model.md, quickstart.md
├── contracts/admin-and-site.md
└── tasks.md   # /speckit-tasks
```

### Source Code
```text
database/migrations/2026_12_09_*_add_header_fields_to_page_contents.php   # новый
app/Models/Concerns/HasPageImages.php                                    # новый трейт
app/Models/PageContent.php, app/Models/StaticPage.php
app/DTO/PageContentData.php                                              # новый
app/Http/Requests/UpdatePageContentRequest.php                           # правила + toData()
app/Http/Controllers/Admin/PageContentController.php                    # index: оба списка; update: DTO
app/Http/Controllers/Admin/StaticPageController.php                     # index → redirect
app/Services/Admin/PageContentService.php                               # поля + картинки
app/Services/ImageService.php                                           # replaceFlagged()
app/Repositories/PageContentRepository.php, StaticPageRepository.php    # +images, выборка для плиток
app/Repositories/Admin/PageContentRepository.php                        # порядок config/pages.php
app/Providers/ViewServiceProvider.php                                   # composer плиток
resources/views/includes/elitvid/redesign-directions.blade.php
resources/views/components/elitvid/collection-page.blade.php
resources/views/elitvid/site/{index,directions,pots,benches,flowerbeds,plants,flowers,urns,decorations,bollards_and_fencing}.blade.php, blog/blog.blade.php
resources/views/elitvid/admin/page_contents/{index,edit}.blade.php
resources/views/elitvid/admin/admin.blade.php, layouts/elitvid/admin/admin.blade.php
public/elitvid_assets/redesign/redesign.css                             # 2 правила --rd-hero-photo
tests/Feature/AdminPagesTest.php, tests/Feature/DirectionTilesTest.php, tests/Feature/PageHeaderFromAdminTest.php
docs/routes.md, docs/ai/…, docs/human/…
```

**Structure Decision**: монолит Laravel, существующие папки; новые файлы — миграция, трейт, DTO, три теста.

## Complexity Tracking
Нарушений нет.
