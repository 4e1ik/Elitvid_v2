# Tasks: Литраж кашпо

**Input**: [plan.md](plan.md), [spec.md](spec.md), [data-model.md](data-model.md), [contracts/pot-volume.md](contracts/pot-volume.md)
**Tests**: обязательны — первыми, краснеют до правки. Конституция V.

## Phase 1: Setup

Не нужна: новых каталогов и зависимостей сайта нет.

## Phase 2: Foundational

**Purpose**: литраж сохраняется у кашпо и проходит проверку. Без этого истории нечем кормить.

- [X] T001 Тест `tests/Feature/PotVolumeTest.php`: сохранение литража `1000 л` и строки из пробелов; отказ при 7 символах; гость и `viewer` не сохраняют; у урны поле не пишется
- [X] T002 `app/Http/Requests/CreateProductRequest.php` и `app/Http/Requests/UpdateProductRequest.php`: `data.*.volume` — nullable string, max 6; правило только для кашпо
- [X] T003 Убедиться, что существующее сохранение вариантов в `app/Services/Admin/ProductService.php` записывает `volume` вместе с size/weight/price без новой таблицы

## Phase 3: User Story 2 — админка кашпо (P1)

**Goal**: редактор задаёт литраж и видит его в списках.

**Independent Test**: форма и списки кашпо; форма урны без поля.

- [X] T004 [US2] Тест `tests/Feature/PotVolumeTest.php`: форма создания и правки кашпо содержит поле литража между размером и весом; списки круглых и квадратных кашпо показывают заполненный литраж; форма урны поля не содержит
- [X] T005 [P] [US2] `resources/views/includes/elitvid/admin/create_pot_form.blade.php` и `update_pot_form.blade.php`: колонка «Литраж» между размером и весом только при `$productType === 'pot'`
- [X] T006 [P] [US2] `resources/views/elitvid/admin/pots/pots_round.blade.php` и `pots_square_rectangular.blade.php`: показать заполненный литраж у варианта

## Phase 4: User Story 1 — страница кашпо (P1) 🎯 MVP

**Goal**: посетитель видит литраж между размером и весом, линии и меньшие кнопки.

**Independent Test**: страница CUBE с частичным литражом и без литража; 320/768/1440.

- [X] T007 [US1] Тест `tests/Feature/PotVolumeTest.php`: колонка «Литраж» есть во всех строках, если заполнен хотя бы один размер, в том числе пробелами; колонки нет, если литраж пуст у всех; линии в разметке
- [X] T008 [US1] `app/Http/Controllers/PotController.php`: передать во view готовый признак показа колонки литража; пустая строка — нет значения, пробелы — значение
- [X] T009 [US1] `resources/views/elitvid/site/pots/pot_product_page.blade.php`: колонка «Литраж» и линии между текстовыми колонками
- [X] T010 [US1] `public/elitvid_assets/redesign/redesign.css` и `public/elitvid_assets/newDesign/newDesign/style.scss`/`style.css`: сетка с литражом, одна строка параметров, кнопки строки 28 px; `resources/views/layouts/elitvid/elitvid.blade.php`: поднять `?v=` у CSS

## Phase 5: User Story 3 — корзина и письмо (P2)

**Goal**: литраж выбранного размера виден в корзине и в письме.

**Independent Test**: корзина и письмо с литражом и без него.

- [X] T011 [US3] Тест `tests/Feature/PotVolumeTest.php` (и при необходимости `tests/Feature/CartPageTest.php`, `tests/Feature/CartOrderTest.php`): колонки корзины размер, литраж, вес, стоимость; без литража колонки нет; письмо `CUBE, 40x40x40, 1000 л — 2 шт.`
- [X] T012 [US3] `app/Services/CartService.php`: колонка литража у кашпо, если строка непустая; в подписи заказа литраж после размера
- [X] T013 [US3] `resources/views/elitvid/site/cart.blade.php`: заголовок «Литраж» для колонки volume

## Phase 6: User Story 4 — линии и кнопки скамеек (P2)

**Goal**: линии у скамеек и урн; меньшие кнопки у скамеек; урны, растения и цветы без смены кнопок.

**Independent Test**: карточки скамейки и урны.

- [X] T014 [US4] Тест `tests/Feature/PotVolumeTest.php`: на страницах скамейки и урны линии между размером, весом и ценой; кнопки урны без класса уменьшения строки кашпо
- [X] T015 [P] [US4] `resources/views/elitvid/site/benches/bench_product_page.blade.php` и `resources/views/elitvid/site/urns/urn_product_page.blade.php`: линии между текстовыми колонками
- [X] T016 [US4] CSS кнопок 28 px действует на строки размера скамеек так же, как на кашпо

## Phase 7: Polish

- [X] T017 `make test`, `make lint`, `make audit`
- [X] T018 Стенд и [quickstart.md](quickstart.md): админка, CUBE, корзина, письмо, скамейка, урна; 320/768/1440; `make test-frontend`, `make lighthouse`
- [X] T019 Документация `docs/human/katalog.md`, `docs/human/zayavki.md`, `docs/ai/CONSTITUTION.md`; `scripts/stop-checks.sh`

## Dependencies

Foundational → US2 и US1. US3 после сохранения литража. US4 после CSS кнопок US1. Polish после всех историй.

## Parallel opportunities

T005 и T006 — разные файлы. T015 можно после T009.

## Implementation Strategy

Сначала красные тесты сохранения, затем админка и страница кашпо. Потом корзина, письмо, скамейки и урны.
