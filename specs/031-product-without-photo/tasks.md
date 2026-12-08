# Tasks: Товар без фото

**Input**: [plan.md](plan.md), [spec.md](spec.md)
**Tests**: обязательны — первыми, краснеют до правки.

## Phase 1: Setup

- [X] T001 Сгенерировать `public/elitvid_assets/redesign/images/no-photo.webp` (логотип из `logo.svg` на #1a1b20, 800×600)
- [X] T002 Создать `tests/Feature/ProductWithoutPhotoTest.php` (RefreshDatabase, Storage::fake('public'), хелперы товаров)

## Phase 3: User Story 1 — заглушка (P1)

- [X] T003 [US1] Тесты: урна без фото → 200 и заглушка; файл пропал → заглушка на карточке, в списке урн, в коллекции, в «Других формах» соседа; галерея — пропавшее фото заглушкой, целое — своим адресом; растения/цветы/корзина — заглушка; og:image товара без фото — `hero.webp`
- [X] T004 [US1] `app/Models/Image.php`: `fileExists()`, `url()`; `app/Models/Product.php`: `mainImageUrl()`
- [X] T005 [US1] Вьюхи `benches/bench_product_page`, `pots/pot_product_page`, `urns/urn_product_page` (главное, галерея, «Другие формы», og), `urns`, `components/elitvid/collection-page`, `plants`, `flowers`; `app/Services/CartService.php`

## Phase 4: User Story 2 — запрет удаления последнего фото (P1)

- [X] T006 [US2] Тесты: последнее фото товара → ошибка `image`, запись и файл на месте; из двух — удаляется; последнее фото блога — удаляется; viewer — отказ
- [X] T007 [US2] `app/Http/Requests/DeleteImageRequest.php`, подключить в `app/Http/Controllers/Admin/ImageController.php::destroy`

## Phase 5: User Story 3 — замена фото скамейки (P2)

- [X] T008 [US3] Тесты: скамейка с фото + одно новое → одно фото, новое, старый файл удалён; два новых → ошибка, без изменений; кашпо — добавляется
- [X] T009 [US3] `app/Http/Requests/UpdateProductRequest.php` (скамейка: новых > 1 — ошибка), `app/Services/Admin/ProductService.php::update` (скамейка: после сохранения нового удалить старые)

## Phase 6: Polish

- [X] T010 `make test`, Pint, PHPStan, `make test-frontend`, `make lighthouse`
- [X] T011 Стенд: страница скамейки без фото-файла, «Другие формы», админка — удаление последнего фото, замена фото скамейки
- [X] T012 Документация `docs/human/katalog.md`, `docs/human/admin.md`, `docs/ai/SERVICE_MAP.md`; убрать пункт из `open-questions.md`; `scripts/stop-checks.sh`
