# Research: Страница «Растения»

## R1. Где хранить растение
- **Decision**: `products` (`product_type = plant`) + таблица `plants` (`product_id`, `length`, `width`, `height`).
- **Rationale**: корзина, заказы (`order_items.product_id`, `article`), фото (`images` morph), флаг `active`
  уже работают на `products` — растение попадает в корзину без новой логики хранения. Так же устроены
  урны (`urns`). «Цветы» лягут тем же образом: `product_type = flower` + `flowers.size`.
- **Alternatives**: отдельная таблица без `products` — корзину и заказы пришлось бы учить второму виду id;
  JSON `data` как у урн — L/W/H не валидируются как числа и не видны в схеме.

## R2. Админка: общий «товар» или свой раздел
- **Decision**: свой раздел `admin/plants` с простой формой.
- **Rationale**: общие формы `create_product`/`update_product` заточены под материал, коллекции и варианты
  «Размер/Вес/Цена» (обязательны в `CreateProductRequest`); у растения их нет. Новый код — по слоям конституции.
- **Alternatives**: ветки `plant` в общих формах и `ProductService` — раздувает старый код, обходящий слои.

## R3. Текст, фон первого экрана, картинка плитки
- **Decision**: в коде по макету (ответ владельца). Фон — `redesign/images/plants-hero.webp` из Figma,
  плитка — уже лежащий `redesign/images/plants.webp`.

## R4. Пагинация
- **Decision**: `paginate(10)` по `id` по возрастанию, вид — свой Blade-компонент по кадру (стрелки, номера,
  «…»). Страница выше последней → 404 (контроллер).

## R5. «В корзине ли» строка
- **Decision**: `PlantService::page()` проставляет каждому растению `in_cart` через `CartService::has()`.
- **Rationale**: правило считает бэкенд, вьюха только показывает (конституция II).

## R6. Корзина
- **Decision**: тип `plant` добавить в `AddToCartRequest` и `CartService::lines()` (два места из заметки 016);
  у позиции новый ключ `dimensions` — `['L' => 95, 'W' => 110, 'H' => 135]` без пустых. Остальные ключи без изменений.
