# Data Model: Цветы

## products (существует)
Цветок — `product_type = 'flower'`: `name` (≤ 255), `article` (≤ 50, необязательно), `active`,
`slug` из названия (обязателен по схеме, страницы нет). Фото — одна запись `images`, `main_image = true`.

## flowers (новая)
| Поле | Тип | Правило |
|------|-----|---------|
| id | bigint PK | |
| product_id | FK → products.id, cascade, unique | |
| size | varchar(100), null | свободный текст |
| timestamps | | |

`Product::flower()` hasOne, `Flower::product()` belongsTo.

## page_contents
`page = 'flowers'` — создаёт миграция; `config/pages.php`: `'flowers' => 'Цветы'`.

## Позиция корзины
Для `flower` — ключ `size` (строка или null); остальные ключи как раньше.
