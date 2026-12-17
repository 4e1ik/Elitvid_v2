# Tasks: Количество в корзине по размеру

**Input**: specs/043-cart-size-quantity/

**Prerequisites**: plan.md, spec.md, research.md, data-model.md, contracts/, quickstart.md

## Phase 1 — US1, размеры кашпо и скамеек

- [x] T001 [US1] Тесты: два добавления одного размера дают 2, чужой размер не нужен в корзине, на карточке кашпо нет «Добавить в корзину» — `tests/Feature/CartOrderTest.php`, `tests/Feature/CartPageTest.php`
- [x] T002 [US1] Сессия `размер → штуки`, отказ чужого размера — `app/Services/CartService.php`, `app/Http/Requests/AddToCartRequest.php`, `app/Http/Requests/UpdateCartRequest.php`, `app/Http/Controllers/CartController.php`
- [x] T003 [US1] Строка размера: `resources/views/components/elitvid/cart-qty.blade.php`, карточки кашпо и скамеек, `cart-buttons` без общей кнопки

## Phase 2 — US2, растения и цветы

- [x] T004 [US2] Тесты страниц: после добавления число 1, у цветка вне корзины число 0 — `tests/Feature/CartWithoutReloadTest.php`, `tests/Feature/PlantsPageTest.php`, `tests/Feature/FlowersPageTest.php`
- [x] T005 [US2] Режим `plant` у `cart-qty`, число с `PlantService` и `FlowerService`, ячейки «+» и «−» не сдвигают кнопку — `redesign.css`

## Phase 3 — US3, корзина и шапка

- [x] T006 [US3] Страница корзины: только выбранный размер и штуки; «−» и «+» меняют число; удаление одного размера — `resources/views/elitvid/site/cart.blade.php`, `tests/Feature/CartPageTest.php`
- [x] T007 [US3] Счётчик в шапке, JSON `count`, обновление после очистки — `header.blade.php`, `ViewServiceProvider.php`, `redesign.js`

## Phase 4 — US4, письмо

- [x] T008 [US4] Письмо списком, в названии позиции размер и штуки — `resources/views/mail/order_mail.blade.php`, `app/Mail/OrderMail.php`, `CartService::place`
- [x] T009 [US4] Получатель письма заказа — `el_vid@mail.ru` в `CartService` (FR-009)

## Phase 5 — проверка и документация

- [x] T010 Браузер на localhost:8080: кашпо CUBE, цветы, шапка, `/cart` (quickstart.md)
- [x] T011 `docs/human/zayavki.md`, `docs/ai/SERVICE_MAP.md`, `docs/ai/decisions/0007-korzina-po-razmeru.md`
