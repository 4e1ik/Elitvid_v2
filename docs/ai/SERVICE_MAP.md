# Elitvid — карта сервиса

Только точки входа, которые есть в коде.

## Публичный сайт

| Часть | Где |
|---|---|
| Маршруты | `routes/web.php` |
| Главная, блог, направления, декор | `app/Http/Controllers/MainController.php` |
| Общий каркас | `resources/views/layouts/elitvid/elitvid.blade.php` |

## Каталог скамеек

| Часть | Где |
|---|---|
| Сайт | `app/Http/Controllers/BenchController.php` |
| Админка коллекций | `app/Http/Controllers/Admin/BenchController.php` |
| Street furniture | на сайте коллекции нет: `/napravleniya/skami/street-furniture` → 301 на скамейки, товар → 301 через `BenchService::streetFurnitureTarget`; в админке пункт остался |
| Товар и коллекция | `app/Models/Product.php`, `app/Models/Bench.php` |

## Каталог кашпо

| Часть | Где |
|---|---|
| Сайт | `app/Http/Controllers/PotController.php` |
| Админка форм | `app/Http/Controllers/Admin/PotController.php` |
| Товар | `app/Models/Product.php`, `app/Models/Pot.php` |

## Урны

| Часть | Где |
|---|---|
| Сайт | `app/Http/Controllers/UrnController.php` (`/napravleniya/urny`, `/napravleniya/urny/{slug}`) |
| Выборки | `app/Repositories/UrnRepository.php`, `app/Repositories/Admin/UrnRepository.php` |
| Админка списка | `app/Http/Controllers/Admin/UrnController.php` (`/admin/urns`) |
| Создание и правка | общий `Admin/ProductController`, тип товара `urn` |
| Товар | `app/Models/Product.php` (`product_type = urn`), `app/Models/Urn.php` |

## Растения (спека 017)

| Часть | Где |
|---|---|
| Сайт | `app/Http/Controllers/PlantController.php` (`/napravleniya/rasteniya`, `plants`) → `Services/PlantService::page()` (10 на странице, `in_cart`) → `Repositories/PlantRepository` |
| Админка | `app/Http/Controllers/Admin/PlantController.php` (`/admin/plants*`) → `Create/UpdatePlantRequest` → `DTO/PlantData` → `Services/Admin/PlantService` (фото через `ImageService`) → `Repositories/Admin/PlantRepository` |
| Товар | `Product` (`product_type = plant`, страницы товара нет) + `app/Models/Plant.php` (`length`, `width`, `height`, `sizes()`) |
| Корзина | `AddToCartRequest`, `CartService::lines()` — тип `plant`, ключ позиции `dimensions` |
| Вид | `site/plants.blade.php`, `components/elitvid/{dimensions,pagination}.blade.php`; текст и галерея — `page_contents.page = plants` |

## Цветы (спека 018)

То же устройство, что у растений (файлы `Flower*` вместо `Plant*`); `/napravleniya/cvety` (`flowers`), админка `/admin/flowers*`.
`Flower` — `size` (строка ≤ 100, необязательно). Корзина — тип `flower`, ключ позиции `size`. Вид `site/flowers.blade.php` на классах `rd-plants`/`rd-plant`; `page_contents.page = flowers`.
Спека 038: `FlowerGroup` (`flower_groups.name`) — строка списка; `flowers.flower_group_id` обязателен, FK без каскада. Сайт пагинирует группы (`FlowerRepository::activeGroupsPage`), виды — включённые, по id. Админка групп — `Admin\FlowerGroupController` (`/admin/flower-groups*`, список на `admin_flowers.index`), удаляет только пустую (`FlowerGroupRepository::deleteIfEmpty`). Стрелки, попап и возврат к виду после корзины (`sessionStorage`) — `redesign.js`; стили — `.rd-light`, `.rd-flower*` в `redesign.css`.

## Главная картинка товара

| Часть | Где |
|---|---|
| Правило | `Product::mainImage()`: `images.main_image = 1`, иначе картинка с наименьшим `id` |
| Одна на товар | `App\Repositories\ImageRepository::clearOtherProductMainImages`, вызов из `ImageService::save` и `ImageService::update`; только `imageable_type = Product` |
| Поля форм | `main_image` в `UpdateImageRequest` (`sometimes|boolean`, `PUT images.update`); `image_data[i][main_image]` в `products.store` / `products.update` |
| Админка | `resources/views/includes/elitvid/admin/update_product.blade.php`, превью в `public/elitvid_assets/newDesign/newDesign/js/{create,update}_{pot,bench}_product.js` |
| Витрина | `components/elitvid/collection-page.blade.php`, `site/urns.blade.php`, `site/pots/square_rectangular_pots.blade.php`, страницы товара (`#first_image` с `data-color`, `data-texture`) |
| Переключатели | `public/elitvid_assets/newDesign/newDesign/js/imageUpdater.js` |
| Данные | миграция `2026_11_26_000000_set_product_main_images`: пористая `ivory` — главная |

## Хранение фото (спека 023)

| Часть | Где |
|---|---|
| Загрузка | `ImageService::save`: `scaleDown(MAX_SIDE)` + `toWebp(WEBP_QUALITY)` — 1920 px, q80 |
| Пережать старые | `php artisan images:compress` → `Console/Commands/CompressImages.php`, пути — `ImageRepository::paths()` |
| Лимиты (спека 024) | файл 10 МБ: `docker/php/uploads.ini` (`upload_max_filesize`) = `UploadedImageRule`; запрос 100 МБ: `post_max_size` = nginx `client_max_body_size`; отсечённый PHP файл — сообщение `uploaded` в `lang/ru/validation.php` или `UploadedImageRule`; до отправки — скрипт в `layouts/elitvid/admin/admin.blade.php` |
| Решение | `decisions/0003-szhatie-foto.md` |

## Сборные клумбы

| Часть | Где |
|---|---|
| Сайт | `MainController::flowerbeds` (`/napravleniya/sbornye-klumby`), контент по ключу `flowerbeds` |

## Болларды и ограждения

| Часть | Где |
|---|---|
| Сайт | `app/Http/Controllers/BollardsAndFencingController.php` |

## SEO и фото товаров

См. [seo-i-foto.md](seo-i-foto.md): canonical, Open Graph, JSON-LD, заглушка фото, правила удаления и замены фото.

## Страницы: фиксированные (`PageContent`) и статические (`StaticPage`), спека 040

| Часть | Где |
|---|---|
| Ключи фиксированных | `config/pages.php` |
| Админка, общий список | `Admin\PageContentController@index` (`GET static_pages` → redirect сюда) |
| Правка фиксированной | `PageContentController@update` → `UpdatePageContentRequest::toData()` → `PageContentData` → `PageContentService` |
| Правка статической | `app/Http/Controllers/Admin/StaticPageController.php`; сайт по slug — `StaticPagesController` (нет/выключена → 404) |
| Шапка, картинка меню | трейт `app/Models/Concerns/HasPageImages.php` (`mainImage()`, `menuImage()`); замена — `ImageService::replaceFlagged` |
| Плитки направлений | список ключей `config/direction_tiles.php` (и `hasMenuTile()` — поля меню в админке только у них); composer в `ViewServiceProvider` → `includes/elitvid/redesign-directions.blade.php`; фото шапки — `--rd-hero-photo` в `redesign.css` |
| Картинки страниц | `app/Http/Controllers/Admin/StaticImagesController.php`, `app/Models/StaticImages.php` |

## Блог

| Часть | Где |
|---|---|
| Сайт | `MainController` (`blog_posts`, `show_blog_post`) |
| Кнопки по ширине | `.rd-wide` / `.rd-narrow` в `redesign.css` (≤900 px — мобильный макет): «Оставить заявку» в первом экране блога и в блоке логотипов главной, спека 026 |
| Админка | `app/Http/Controllers/Admin/BlogController.php` |
| Модель | `app/Models/Blog.php` |

## Заявки

| Часть | Где |
|---|---|
| Приём формы | `POST /send_mail`, `app/Http/Controllers/MailController.php` |
| Список в админке | `app/Http/Controllers/Admin/MailController.php` |
| Запись | `app/Models/Mail.php` |
| Проверка полей | `app/Http/Requests/MailRequest.php` (`consent` обязателен, спека 041) |
| Файл вложения | закрытый диск `local`, `files/<random40>/<имя>`; выдача `GET /admin/mails/{mail}/file` → `Admin\MailController@file` → `app/Services/MailAttachmentDownloader.php` (admin, manager) |
| Перенос старых файлов | `php artisan mails:secure-files`, `app/Console/Commands/SecureMailFiles.php` |

## Корзина и заказы

| Часть | Где |
|---|---|
| Маршруты | `GET /cart`, `POST /cart/items`, `POST /cart/items/{product}`, `POST /cart/clear`, `POST /cart/order` |
| Контроллер | `app/Http/Controllers/CartController.php` |
| Логика | `app/Services/CartService.php` (`lines()`: фото, артикул, варианты `data`, видимые колонки), хранение в сессии — `app/Repositories/CartRepository.php`, товары — `app/Repositories/ProductRepository.php` (`forCart()`) |
| Страница | `resources/views/elitvid/site/cart.blade.php`, стили `.cart-page*` в `redesign.css` (спека 016) |
| Проверка | `AddToCartRequest`, `UpdateCartRequest`, `PlaceOrderRequest` |
| Запись | `app/Repositories/OrderRepository.php`, `app/Models/Order.php`, `app/Models/OrderItem.php` (`article` — артикул на момент заявки) |
| Кнопки на карточке | `resources/views/components/elitvid/cart-buttons.blade.php` |
| Без перезагрузки (039) | `components/elitvid/cart-toggle.blade.php` — обе формы товара (`data-cart-product`, `data-cart-action`), лишняя `hidden`; `redesign.js` шлёт фоном с `Accept: application/json` (`cart.add`, `cart.update` отвечают JSON), переключает формы товара; не 2xx / нет сети — обычная отправка. Используется в `cart-buttons`, `flowers`, `plants`. Страница корзины: формы «Удалить» и «Очистить» с `data-cart-refresh` — `redesign.js` шлёт фоном, сервер отвечает переходом на `/cart`, блок `section.cart-page` подменяется свежим; если впервые появилось окно заказа — полная загрузка |
| Админка | `app/Http/Controllers/Admin/OrderController.php`, `app/Services/Admin/OrderService.php` (`/admin/orders`, `/admin/orders/export`) |

## Админка и пользователи

| Часть | Где |
|---|---|
| Вход | `GET|POST /login`, `app/Http/Controllers/Admin/Auth/LoginController.php` → `app/Http/Requests/Auth/LoginRequest.php` (5 попыток на e-mail+IP, тексты `lang/ru/auth.php`) |
| Сводка | `app/Http/Controllers/Admin/AdminController.php` |
| Пользователи | `app/Http/Controllers/Admin/UserController.php` |
| Меню | `resources/views/layouts/elitvid/admin/admin.blade.php` |
