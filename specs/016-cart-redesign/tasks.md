# Tasks: Корзина по новому макету

**Input**: [spec.md](spec.md), [plan.md](plan.md), [quickstart.md](quickstart.md)

**Tests**: `tests/Feature/CartPageTest.php` — пишется до кода.

## Phase 1: Foundational

- [X] T001 Тест `tests/Feature/CartPageTest.php` (красный): пустая корзина — «ВАША КОРЗИНА ПУСТА», подпись, ссылка на `route('directions')`; заполненная — «ВАША КОРЗИНА», все варианты кашпо, артикул, нет колонки «Стоимость» у скамейки без цены, фото главной картинки; недоступный товар — без таблицы; заявка сохраняет артикул в `order_items` и показывает его в письме; админка: артикул сохраняется, >50 символов — ошибка, `viewer` — отказ; HTML в артикуле экранируется
- [X] T002 Миграция `database/migrations/2026_12_04_000000_add_article_to_products_and_order_items.php`: `products.article` и `order_items.article`, `string(50)->nullable()`; `fillable` в `Product` и `OrderItem`

## Phase 2: US1 + US2 — страница корзины (P1)

- [X] T003 `app/Repositories/ProductRepository.php::forCart(array $ids)` — товары по ключу id; связи грузятся лениво (типизация связей `Product` для `with()` ломает базовую линию PHPStan в чужом коде)
- [X] T004 `CartService::lines()` через `forCart`: у доступной позиции `image` (URL главной картинки или null), `article`, `variants` (непустые варианты `data` типа), `columns` (колонки size/weight/price, непустые хотя бы в одном варианте)
- [X] T005 Перевёрстка `resources/views/elitvid/site/cart.blade.php`: заголовки и подпись, позиции, «Удалить», «Оставить заявку» (`open-order`), «Перейти в каталог», крошки и «Очистить корзину» остаются
- [X] T006 Стили `.cart-page*` в `public/elitvid_assets/redesign/redesign.css`, поднять `?v=`

## Phase 3: US3 — артикул (P2)

- [X] T007 Поле «Артикул» в `create_product.blade.php` и `update_product.blade.php`; `'article' => 'nullable|string|max:50'` и сообщение в обоих Form Request
- [X] T008 `CartService::place()` пишет `article` в позицию; `mail/order_mail.blade.php` выводит «(арт. …)»

## Phase 4: Polish

- [X] T009 `make test`, `make lint`, `make audit`
- [X] T010 Вёрстка 320/768/1440, `make test-frontend`, `make lighthouse` на `/cart`; quickstart руками
- [X] T011 Документация: `docs/ai/SERVICE_MAP.md`, `docs/ai/CONSTITUTION.md` (колонки), `docs/human/` (корзина, админка товара); `check-docs.sh`, граф
