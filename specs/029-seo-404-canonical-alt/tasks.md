# Tasks: SEO-исправления — 404, canonical, alt

**Input**: [plan.md](plan.md), [spec.md](spec.md), [research.md](research.md)
**Tests**: обязательны (конституция V) — пишутся первыми и краснеют до правки.

## Phase 1: Setup

- [X] T001 Создать `tests/Feature/SeoBasicsTest.php` (RefreshDatabase, хелперы: статическая страница, скамья/кашпо/урна с фото по образцу `tests/Feature/UrnPagesTest.php`)

## Phase 3: User Story 1 — 404 для несуществующей статической страницы (P1)

**Independent test**: `/napravleniya/nesushhestvuet` → 404 без текста исключения.

- [X] T002 [US1] Тесты в `tests/Feature/SeoBasicsTest.php`: нет страницы → 404 и нет `Call to a member function`; выключенная → 404; включённая → 200
- [X] T003 [US1] В `app/Http/Controllers/StaticPagesController.php` поиск страницы вынести до `try`, `abort_unless($pageContent, 404)`

## Phase 4: User Story 2 — canonical по умолчанию (P1)

**Independent test**: любая публичная страница с `?utm_source=x` → один canonical без параметров.

- [X] T004 [US2] Тесты в `tests/Feature/SeoBasicsTest.php`: главная, `/blog`, коллекция, статическая страница с `?utm_source=x&foo=1` → ровно один canonical = `url(path)`; `?page=2&utm_source=x` → canonical с `?page=2`; карточка товара → один canonical (свой); 404 → canonical нет
- [X] T005 [US2] В `resources/views/layouts/elitvid/elitvid.blade.php`: `@hasSection('cannonicalUrl')` → секция; иначе, если нет секции `404`, `<link rel="canonical" href="url()->current() [+ ?page=N]">`

## Phase 5: User Story 3 — alt фото товара (P2)

**Independent test**: карточка товара с фото без описания → alt = название товара.

- [X] T006 [US3] Тесты в `tests/Feature/SeoBasicsTest.php`: пустое описание → alt = название в карточке скамьи, кашпо, урны, в коллекции и в списке урн; заданное описание остаётся; название с `"` экранировано
- [X] T007 [P] [US3] `description_image ?: $product->name` (и `$rand_product->name`) в `resources/views/elitvid/site/benches/bench_product_page.blade.php`, `pots/pot_product_page.blade.php`, `urns/urn_product_page.blade.php`
- [X] T008 [P] [US3] То же в `resources/views/elitvid/site/urns.blade.php` и `resources/views/components/elitvid/collection-page.blade.php`

## Phase 6: Polish

- [X] T009 `make test`, `make lint` (Pint), `make test-frontend`, `make lighthouse` — зелёные, без ухудшений
- [X] T010 Ручная проверка на http://localhost:8080 по [quickstart.md](quickstart.md)
- [X] T011 Документация `docs/ai/` и `docs/human/` (SEO страниц), `scripts/stop-checks.sh`

## Dependencies

T001 → (US1, US2, US3 независимы) → Phase 6. Внутри истории тест раньше кода. T007 и T008 — параллельно.

## Strategy

MVP — US1 (500 → 404). Затем US2, US3.
