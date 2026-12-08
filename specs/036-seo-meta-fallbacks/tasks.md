# Tasks: Свои title и description у страниц без заполненных мета

**Input**: [spec.md](spec.md), [plan.md](plan.md)
**Tests**: да — конституция V, тест до кода.

## Phase 1: Setup

- [x] T001 Замер «до» записан в spec.md (раздел «Замер до правки»); результат обхода — во временном файле сессии

## Phase 2: Tests first

- [x] T002 Тест `tests/Feature/SeoMetaFallbackTest.php`: карточки урны, кашпо, скамьи без мета → title и description
  по названию (сценарии 1–2); те же карточки с заполненными мета → мета из БД (сценарий 5); `urny`, `rasteniya`,
  `cvety`, `sbornye-klumby` с пустыми мета в `page_contents` → текст по h1, с заполненными → мета из БД (сценарии 3, 5);
  `/cart` → свои title и description (сценарий 4); мета из одних пробелов считаются пустыми. Прогнать — красный.

## Phase 3: User Story 1 — у каждой страницы свои title и description (P1)

- [x] T003 [US1] `resources/views/layouts/elitvid/elitvid.blade.php`: порядок `$pageContent` → `$metaTitle` /
  `$metaDescription` → секции `seoTitle` / `seoDescription` → дефолт сайта, через `filled()`
- [x] T004 [US1] `app/Providers/ViewServiceProvider.php`: убрать дефолт `metaTitle` / `metaDescription`
- [x] T005 [US1] `app/Models/Product.php`: `seoTitle(string $kind)` и `seoDescription(string $kind)`
- [x] T006 [US1] `app/Http/Controllers/{Urn,Pot,Bench}Controller.php`: вызвать методы модели вместо «Товар»
- [x] T007 [US1] `resources/views/elitvid/site/{urns,plants,flowers,flowerbeds,cart}.blade.php`: секции
  `seoTitle` / `seoDescription`

## Phase 4: Polish

- [x] T008 `docs/ai/seo-i-foto.md`: порядок выбора title и description
- [x] T009 phpunit целиком, Pint по изменённым файлам, PHPStan, `make test-frontend`, `make lighthouse`,
  `scripts/stop-checks.sh`
- [x] T010 Стенд: повторный обход sitemap и меню — 0 групп дублей title и description, 0 страниц с «Товар»
