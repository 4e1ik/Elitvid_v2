# Contracts: маршруты

Все — Blade/redirect, JSON нет (кроме уже существующего `cart.add` при `expectsJson()`).

| Метод | Адрес | Имя | Доступ | Результат |
|-------|-------|-----|--------|-----------|
| GET | /napravleniya/rasteniya | plants | все | страница; `?page=N`, N > последней → 404 |
| GET | /admin/plants | admin_plants.index | admin, manager, viewer | список |
| GET | /admin/plants/create | admin_plants.create | admin, manager, viewer | форма |
| GET | /admin/plants/{plant}/edit | admin_plants.edit | admin, manager, viewer | форма |
| POST | /admin/plants | admin_plants.store | не viewer | redirect на список |
| PUT | /admin/plants/{plant} | admin_plants.update | не viewer | redirect на список |
| DELETE | /admin/plants/{plant} | admin_plants.destroy | admin | redirect на список |

`{plant}` — id строки `plants` (чужой товар-урну по нему не открыть).

Поля формы: `name`, `article`, `length`, `width`, `height`, `active` (чекбокс), `image` (файл; обязателен при создании).
Корзина: `cart.add` с `product_id` растения; `cart.update` с `quantity=0` убирает.
