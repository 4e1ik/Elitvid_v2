# SEO и фото товаров

Карта кода для спек 029–033. Остальное — [SERVICE_MAP.md](SERVICE_MAP.md).

## SEO в макете

canonical — `layouts/elitvid/elitvid.blade.php`: секция `cannonicalUrl` карточки товара, иначе адрес без параметров, кроме `page`; у 404 нет. alt фото товара — `description_image ?: name` во вьюхах товаров и `components/elitvid/collection-page.blade.php`. Open Graph — там же, `og:image` из секции `ogImage` страницы или `hero.webp`. JSON-LD: Organization — `includes/elitvid/seo-organization.blade.php`, BreadcrumbList — `includes/elitvid/breadcrumbs-jsonld.blade.php` внутри видов крошек.

## Фото товара

Адрес — `Image::url()` / `Product::mainImageUrl()`: нет записи или файла → `redesign/images/no-photo.webp`. Последнее фото товара не удаляется — `DeleteImageRequest`; замена фото скамейки — `ProductService::update`.

## Размеры картинок (CLS)

`width`/`height` фото товара — `Image::size()` / `Product::mainImageSize()`: из заголовка файла, нет файла или не картинка → 800×600 (заглушка); в БД не хранятся. Статичные картинки (цвета, фактуры, `components/elitvid/form-row`) — размеры числами во вьюхах; сменили файл — поправить числа. В карточке товара `redesign.css` ставит `height: auto` картинкам, атрибуты задают только пропорцию; фото галереи `.main-image__image` скрыты CSS, `imageUpdater.js` показывает выбранное. CLS печатает `make lighthouse`; карточку товара можно прогнать адресом: `docker compose run --rm playwright node tests/visual/lighthouse.mjs /napravleniya/urny/skandi`.

## Сдвиг вёрстки от шрифтов

Плашка cookies (`.cookie-consent`, спека 027) — `fixed`, контент не толкает; Lighthouse приписывал ей сдвиг подмены шрифтов. Регулярный, средний и лёгкий-кириллица Montserrat предзагружаются в `layouts/elitvid/elitvid.blade.php` (спека 033), `font-display: swap` прежний. Новый шрифт в первом экране всех страниц — добавить туда же. CLS печатает `tests/visual/lighthouse.mjs`.
