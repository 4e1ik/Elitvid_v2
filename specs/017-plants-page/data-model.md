# Data Model: Растения

## products (существует)
Растение — строка с `product_type = 'plant'`. Используются: `name` (обязательно, ≤ 255), `article`
(≤ 50, необязательно), `active`. `slug`, `meta_*` — пустые (страницы растения нет).
Фото — одна запись `images` (`imageable_type = Product`), `main_image = true`. Новое фото заменяет старое
(старый файл удаляется).

## plants (новая)
| Поле | Тип | Правило |
|------|-----|---------|
| id | bigint PK | |
| product_id | FK → products.id, `ON DELETE CASCADE`, unique | одно растение на товар |
| length | smallint unsigned, null | L, целые см, 1–9999 |
| width | smallint unsigned, null | W, целые см, 1–9999 |
| height | smallint unsigned, null | H, целые см, 1–9999 |
| timestamps | | |

Связь: `Product::plant()` hasOne, `Plant::product()` belongsTo.

## page_contents (строка данных)
`page = 'plants'` — создаёт миграция (как `flowerbeds`, `urns`); `config/pages.php`: `'plants' => 'Растения'`.

## Позиция корзины (`CartService::lines()`)
Для `plant` добавляется `dimensions`: `['L' => int, 'W' => int, 'H' => int]` без пустых; `variants` = [].

## Аналогия для «Цветов» (не делается)
`product_type = 'flower'` + таблица `flowers` (`product_id`, `size` строка) — тот же раздел админки и строка списка.
