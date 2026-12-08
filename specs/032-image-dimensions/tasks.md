# Tasks: Размеры картинок против сдвига вёрстки

**Input**: [plan.md](plan.md), [spec.md](spec.md)
**Tests**: обязательны — первыми, краснеют до правки.

## Phase 1: Setup

- [X] T001 `tests/visual/lighthouse.mjs`: печать CLS, прогон адресов вне `pages.ts`; замер «до» (ключевые страницы, коллекции, три карточки)

## Phase 3: User Story 1 — страница товара (P1)

- [X] T002 [US1] Тесты `tests/Feature/ImageDimensionsTest.php`: главное фото — `width`/`height` файла; файл пропал или не картинка — 800×600; «Другие формы» — размеры своих файлов; образцы цветов и фактур — размеры
- [X] T003 [US1] `app/Models/Image.php`: `PLACEHOLDER_SIZE`, `size()`; `app/Models/Product.php`: `mainImageSize()`
- [X] T004 [US1] Вьюхи `benches/bench_product_page`, `pots/pot_product_page`, `urns/urn_product_page`: атрибуты главного фото, «Других форм», цветов, фактур
- [X] T005 [US1] `public/elitvid_assets/redesign/redesign.css`: `height: auto` для картинок карточки, скрытая галерея; версия CSS в `layouts/elitvid/elitvid.blade.php`

## Phase 4: User Story 2 — формы и коллекции (P2)

- [X] T006 [US2] Тест: «Кашпо» — фото форм 420×340, «Скамьи» — коллекции 500×260
- [X] T007 [US2] `components/elitvid/form-row.blade.php` (пропсы), `pots.blade.php`, `benches.blade.php`, CSS `.rd-form-row__image`

## Phase 5: Polish

- [X] T008 `make test`, Pint, PHPStan, `make test-frontend`, `make lighthouse` + карточки; цифры до/после
- [X] T009 Стенд: карточки товаров — выбор цвета и фактуры показывает нужное фото; «Кашпо», «Скамьи» — вид прежний
- [X] T010 Документация (`docs/`), `scripts/stop-checks.sh`
