---
description: "Tasks for 040-admin-pages-merge"
---

# Tasks: Раздел админки «Страницы» и картинка меню в плитках

**Input**: `specs/040-admin-pages-merge/` — plan.md, spec.md, research.md, data-model.md, contracts/admin-and-site.md, quickstart.md
**Tests**: обязательны (конституция V, IX): тест пишется и падает до кода.
**Пути** — от корня `Elitvid_v2/`.

## Phase 1: Setup

- [X] T001 Убедиться, что ветка `040-admin-pages-merge`, стенд http://localhost:8080 открывается, `./vendor/bin/phpunit` зелёный до правок (зафиксировать число тестов)

## Phase 2: Foundational (блокирует все истории)

- [X] T002 Миграция `database/migrations/2026_12_09_120000_add_header_fields_to_page_contents.php`: `title` text nullable, `subtitle` text nullable, `menu_name` string(255) nullable после `page`; down удаляет три колонки
- [X] T003 [P] Трейт `app/Models/Concerns/HasPageImages.php`: `images()` morphMany `Image` по `imageable`; `mainImage(): ?Image` и `menuImage(): ?Image` — из коллекции `images` по флагу `main_image` / `menu_image`, возвращают `null`, если записи нет или `fileExists()` false
- [X] T004 `app/Models/PageContent.php`: `fillable` + `title`, `subtitle`, `menu_name`; `use HasPageImages`. `app/Models/StaticPage.php`: `use HasPageImages`, свой `images()` удалить
- [X] T005 Запустить миграцию в контейнере стенда и в тестовой базе; полный phpunit зелёный

**Checkpoint**: поля и связи есть, поведение сайта не изменилось.

## Phase 3: US1 — картинка меню видна в плитке (P1) 🎯 MVP

**Цель**: плитки направлений берут картинку меню и название в меню из админки, иначе — текущие.
**Независимая проверка**: загрузить картинку меню у «Ротонды и колонны» → плитка на главной и /directions новая.

- [X] T006 [P] [US1] Тест `tests/Feature/DirectionTilesTest.php`: (а) у StaticPage `kamennye-rotondy-kolonny` картинка меню с файлом на fake-диске `public` → главная и `directions` содержат её URL и не содержат `rotunda.webp`; (б) у PageContent `pots` `menu_name` и картинка меню → подпись и URL в плитке, alt = `description_image`; (в) без данных — `rotunda.webp`, `pots.webp` и подписи как сейчас; (г) запись картинки есть, файла нет → картинка по умолчанию; (д) нет записи PageContent `pots` → без ошибки
- [X] T007 [P] [US1] Тест в `tests/Feature/AdminPagesTest.php`: PUT `admin_page_contents.update` с `menu_name` (`nullable|string|max:255`), `menu_image` (UploadedImageRule, ≤ 10 МБ) и `menu_image_description` (`nullable|string|max:5000`) → сохранено, повторная загрузка заменяет прежнюю (одна запись `menu_image`); .pdf и файл > 10 МБ → ошибка валидации, старая картинка на месте; viewer → 403; несуществующий id → 404
- [X] T008 [P] [US1] `app/Repositories/PageContentRepository.php`: `getPageContent` грузит `images`; новый `getByPages(array $pages)` с `images`, ключ — `page`. `app/Repositories/StaticPageRepository.php`: `getBySlugs(array $slugs)` с `images`, ключ — `slug`
- [X] T009 [US1] `app/Providers/ViewServiceProvider.php`: composer на `includes.elitvid.redesign-directions` отдаёт `$menuPages` = страницы сайта (`flowerbeds`, `pots`, `flowers`, `plants`, `benches`, `urns`) + статические (`kamennye-rotondy-kolonny`, `kamennye-navesy-i-parklety`, `stolby-i-nakryvki-iz-kamnya`) через репозитории из T008
- [X] T010 [US1] `resources/views/includes/elitvid/redesign-directions.blade.php`: у каждой плитки, кроме «Навесы и беседки», `:image` = `$menuPages[key]?->menuImage()?->url() ?? $photo(...)`, `label` = `menu_name ?: текущая подпись`, `alt` = описание картинки меню ?: подпись (проверить, что `x-elitvid.direction-card` принимает `alt`)
- [X] T011 [US1] `app/DTO/PageContentData.php` (поля из data-model.md) и `toData()` в `app/Http/Requests/UpdatePageContentRequest.php` с правилами `menu_name` `nullable|string|max:255`, `menu_image` `nullable` + `UploadedImageRule`, `menu_image_description` `nullable|string|max:5000`
- [X] T012 [US1] `app/Services/ImageService.php`: публичный `replaceFlagged(Model $model, UploadedFile $file, string $flag, ?string $description)` — удаляет прежнюю картинку модели с этим флагом через `delete()`, сохраняет новую через `save()` в одной транзакции
- [X] T013 [US1] `app/Services/Admin/PageContentService.php` принимает `PageContentData`: прежняя логика SEO/галереи без изменений + `menu_name` и `replaceFlagged(..., 'menu_image', ...)`. `app/Http/Controllers/Admin/PageContentController.php::update` передаёт `$request->toData()`
- [X] T014 [US1] `resources/views/elitvid/admin/page_contents/edit.blade.php`: блок «Картинка меню» (текущая, описание, удалить, загрузка с превью) и «Название в меню» — по образцу `elitvid/admin/static_pages/edit.blade.php` строки 154–213 и JS превью; форма `enctype="multipart/form-data"`
- [X] T015 [US1] Тесты T006–T007 зелёные, полный phpunit зелёный, Pint по изменённым файлам

**Checkpoint**: исходный баг закрыт.

## Phase 4: US2 — шапка страниц сайта из админки (P2)

**Цель**: H1, подзаголовок и главная картинка страниц сайта берутся из админки, иначе — текущие.
**Независимая проверка**: H1 и главная картинка у «Кашпо» → /pots с новой шапкой.

- [X] T016 [P] [US2] Тест `tests/Feature/PageHeaderFromAdminTest.php`: (а) `pots` с `title` `Кашпо<br>тест` и `subtitle` → в ответе `/pots` `Кашпо<br>тест` без экранирования; (б) главная картинка с файлом → в ответе `--rd-hero-photo: url(` с её URL; (в) без данных — `Вазоны и кашпо`, нет `--rd-hero-photo`; (г) коллекция `round_pots` через `x-elitvid.collection-page` — те же проверки (а)–(в); (д) `decorations` — `src` главной картинки; (е) `bollards_and_fencing`: `pageContent->title` важнее `staticPage->title`
- [X] T017 [P] [US2] Дополнить `tests/Feature/AdminPagesTest.php`: `title`, `subtitle` (`nullable|string|max:5000`), `main_image` (UploadedImageRule), `main_image_description` (`nullable|string|max:5000`) сохраняются; замена главной картинки оставляет одну запись; не-картинка → ошибка
- [X] T018 [US2] Правила и поля `title`, `subtitle`, `main_image`, `main_image_description` в `UpdatePageContentRequest`, `PageContentData`, `PageContentService` (`replaceFlagged(..., 'main_image', ...)`)
- [X] T019 [US2] `resources/views/elitvid/admin/page_contents/edit.blade.php`: поля «Заголовок (H1)», «Подзаголовок» с подсказкой про HTML и блок «Главная картинка» по образцу `static_pages/edit.blade.php` строки 21–40 и 100–152
- [X] T020 [US2] `public/elitvid_assets/redesign/redesign.css`: `.rd-page .rd-hero[style*="--rd-hero-photo"] { background-image: var(--rd-hero-photo); }` после правил `.rd-hero--*` и внутри мобильного media-блока строк ~1634–1680 `.rd-hero[style*="--rd-hero-photo"] .rd-hero__photo { background-image: var(--rd-hero-photo); }`
- [X] T021 [US2] Шапки редизайна: `{!! $pageContent?->title ?: '<текущий H1>' !!}`, `{!! $pageContent?->subtitle ?: '<текущий текст>' !!}`, у `<section class="rd-hero">` `style="--rd-hero-photo: url('…')"` только если `mainImage()` есть — в `resources/views/elitvid/site/{index,directions,pots,benches,flowerbeds,plants,flowers,urns}.blade.php`, `blog/blog.blade.php`, `resources/views/components/elitvid/collection-page.blade.php`. Проверить, что контроллер каждой страницы передаёт `$pageContent` (blog — добавить через `PageContentRepository` при отсутствии)
- [X] T022 [US2] Старая вёрстка: `resources/views/elitvid/site/decorations.blade.php` и `bollards_and_fencing.blade.php` — H1, подзаголовок и `src` у `img.main-page-up` из `$pageContent` с откатом (у «Боллардов» — `pageContent->title ?: staticPage->title ?: текст`)
- [X] T023 [US2] Тесты T016–T017 зелёные, полный phpunit, Pint

## Phase 5: US3 — один раздел «Страницы» (P3)

**Цель**: в админке один пункт «Страницы» с общим списком.
**Независимая проверка**: меню админки → «Страницы» → в списке «Кашпо» и «Ротонды».

- [X] T024 [P] [US3] Дополнить `tests/Feature/AdminPagesTest.php`: index содержит название страницы сайта и статической; у страницы сайта нет формы `DELETE`; у статической есть (admin) и нет (manager); ссылка «Создать» → `static_pages.create`; GET `static_pages.index` → 302 на `admin_page_contents.index`; меню админки содержит «Страницы» и не содержит «Контент страниц» и «Статические страницы»; viewer видит список
- [X] T025 [US3] `app/Repositories/Admin/PageContentRepository.php::getAllPages` — сортировка по порядку ключей `config/pages.php`, неизвестные ключи в конце
- [X] T026 [US3] `app/Http/Controllers/Admin/PageContentController.php::index` — передаёт `pageContents` и `staticPages` (`Admin\StaticPageRepository::getAll`); `app/Http/Controllers/Admin/StaticPageController.php::index` — `redirect()->route('admin_page_contents.index')`
- [X] T027 [US3] `resources/views/elitvid/admin/page_contents/index.blade.php`: заголовок «Страницы», кнопка «Создать» → `static_pages.create` (скрыта для viewer, как в текущем `static_pages/index.blade.php`), таблица: название, тип («Страница сайта» / «Создана в админке»), действия по contracts/admin-and-site.md; удаление статической — та же форма и проверка роли, что в `static_pages/index.blade.php`
- [X] T028 [US3] Меню: `resources/views/layouts/elitvid/admin/admin.blade.php` (оба места, строки ~174 и ~742) и дашборд `resources/views/elitvid/admin/admin.blade.php` (строки 13–14 и 65–105) — один пункт / одна плитка «Страницы» → `admin_page_contents.index`
- [X] T029 [US3] Тест T024 зелёный, полный phpunit, Pint

## Phase 6: Polish

- [X] T030 Вёрстка 320/768/1440 на главной, `/directions`, `/pots`, `/round-pots` с данными из админки и без; `make test-frontend` без новых ошибок; консоль без ошибок и 404
- [ ] T031 Проход quickstart.md на стенде ролями admin и viewer — admin пройден 2026-12-09; viewer на стенде не пройден (нет учётки), покрыт тестами
- [X] T032 [P] Документация: `docs/routes.md` (redirect `static_pages.index`), `docs/ai` и `docs/human` по разделу «После изменений» `app/AGENTS.md`
- [X] T033 [P] `admin-changes-prod.md`: на проде — миграция T002; контент вносится через админку
- [X] T034 Граф `docs/ai/graphify-out/` пересобрать с текущего коммита (конституция VII)

## Phase 7: Поля меню только у страниц с плиткой (FR-010)

- [X] T035 Тест `tests/Feature/AdminPagesTest.php`: форма страницы с плиткой показывает `menu_name`, без плитки — нет; создание статической без полей меню; присланные `menu_name`/`menu_image` для страницы без плитки не сохраняются (страница сайта и статическая)
- [X] T036 `config/direction_tiles.php` — список 9 ключей плиток; `hasMenuTile()` в `PageContent` и `StaticPage`; `ViewServiceProvider` берёт ключи из конфига
- [X] T037 Request: `UpdatePageContentRequest`, `UpdateStaticPageRequest` — `exclude` полей меню, если у страницы нет плитки; `CreateStaticPageRequest` — правила полей меню убрать
- [X] T038 Blade: `page_contents/edit`, `static_pages/edit` — блок меню под `hasMenuTile()`; `static_pages/create` — блок меню и его JS убрать
- [ ] T039 Полный phpunit, lint, документация, граф, проход на стенде

## Dependencies

- Phase 2 → все истории. US1 → US2 (общие Request, DTO, Service, edit.blade.php). US3 независима от US1/US2 по файлам, кроме `PageContentController` (разные методы).
- Внутри истории: тест → репозиторий/DTO → сервис → Blade.

## Parallel

- T003 ‖ T002. US1: T006 ‖ T007 ‖ T008. US2: T016 ‖ T017, затем T020 ‖ T021 ‖ T022. US3 (T024–T028) можно вести параллельно с US2. Polish: T032 ‖ T033.

## Strategy

MVP — Phase 1–3 (баг с картинкой меню). Затем US2, US3, Polish; после каждой истории — полный phpunit и проверка на стенде.
