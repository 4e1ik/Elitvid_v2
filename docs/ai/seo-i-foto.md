# SEO и фото товаров

Карта кода для спек 029–034. Остальное — [SERVICE_MAP.md](SERVICE_MAP.md).

## SEO в макете

canonical — `layouts/elitvid/elitvid.blade.php`: секция `cannonicalUrl` карточки товара, иначе адрес без параметров, кроме `page`; у 404 нет. alt фото товара — `description_image ?: name` во вьюхах товаров и `components/elitvid/collection-page.blade.php`. Open Graph — там же, `og:image` из секции `ogImage` страницы или `hero.webp`. JSON-LD: Organization — `includes/elitvid/seo-organization.blade.php`, BreadcrumbList — `includes/elitvid/breadcrumbs-jsonld.blade.php` внутри видов крошек.

title и description (спека 036) — там же, первое непустое: мета `$pageContent` из админки → `$metaTitle` / `$metaDescription` контроллера → секции страницы `seoTitle` / `seoDescription` → общий дефолт. Карточки урн, кашпо, скамей передают `Product::seoTitle('Урна')` / `seoDescription()`: мета товара или текст по названию. Секции с запасным текстом по h1 — у `urns`, `plants`, `flowers`, `flowerbeds`; у `cart` — свои title и description.

## Фото товара

Адрес — `Image::url()` / `Product::mainImageUrl()`: нет записи или файла → `redesign/images/no-photo.webp`. Последнее фото товара не удаляется — `DeleteImageRequest`; замена фото скамейки — `ProductService::update`.

## Размеры картинок (CLS)

`width`/`height` фото товара — `Image::size()` / `Product::mainImageSize()`: из заголовка файла, нет файла или не картинка → 800×600 (заглушка); в БД не хранятся. Статичные картинки (цвета, фактуры, `components/elitvid/form-row`) — размеры числами во вьюхах; сменили файл — поправить числа. В карточке товара `redesign.css` ставит `height: auto` картинкам, атрибуты задают только пропорцию; фото галереи `.main-image__image` скрыты CSS, `imageUpdater.js` показывает выбранное. CLS печатает `make lighthouse`; карточку товара можно прогнать адресом: `docker compose run --rm playwright node tests/visual/lighthouse.mjs /napravleniya/urny/skandi`.

## Сдвиг вёрстки от шрифтов

Плашка cookies (`.cookie-consent`, спека 027) — `fixed`, контент не толкает; Lighthouse приписывал ей сдвиг подмены шрифтов. Регулярный, средний и лёгкий-кириллица Montserrat предзагружаются в `layouts/elitvid/elitvid.blade.php` (спека 033), `font-display: swap` прежний. Новый шрифт в первом экране всех страниц — добавить туда же. CLS печатает `tests/visual/lighthouse.mjs`.

## Скорость: слайдер и плитки

Swiper (стили, библиотека, `js/sliders/main_slider.js`) подключается только на страницах со слайдером (спека 034): `includes/elitvid/swiper.blade.php` пушит теги в `@stack('swiper')` макета, `@once` — без дублей. Новая вьюха с разметкой `class="… swiper"` — добавить `@include('includes.elitvid.swiper')`, иначе слайдер не запустится; `SwiperAssetsTest` это ловит. Причина: на странице без слайдера скрипт попадал в расчёт LCP Lighthouse (разбор — `specs/034-napravleniya-perf/research.md`). Фото плиток `redesign-directions` (`redesign/images/{beds,pots,…,urns}.webp`) — ширина ≤ 800 px, webp 70, портретные обрезаны по центру до 367:280; новую плитку готовить так же.
