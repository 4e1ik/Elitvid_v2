# Research: 040-admin-pages-merge

## R1. Почему картинка меню не видна
- Decision: плитки направлений (`includes/elitvid/redesign-directions.blade.php`) переводятся на данные из базы, старый `includes/elitvid/directions.blade.php` не трогаем.
- Rationale: сохранение картинки меню (`StaticPageService::update`) работает, но после редизайна плитки зашиты как `elitvid_assets/redesign/images/*.webp`, а старый шаблон, который читал `menu_image`, нигде не подключён.
- Alternatives: подключить старый шаблон — нет, у него другая вёрстка.

## R2. Где хранить новые поля страницы сайта
- Decision: колонки `title`, `subtitle` (text, nullable), `menu_name` (string, nullable) в `page_contents`; главная картинка и картинка меню — записи `images` (morph `imageable` на `PageContent`) с флагами `main_image` / `menu_image`, как у `StaticPage`.
- Rationale: те же поля и флаги уже есть у статических страниц; форма и `ImageService::save` переиспользуются.
- Alternatives: отдельная таблица шапок — лишняя сущность.

## R3. Как подменить фото шапки
- Decision: фото шапки редизайна задаётся CSS-фоном по классу (`.rd-page .rd-hero--pots`, на мобильном `.rd-hero--pots .rd-hero__photo`). При загруженной главной картинке у `<section class="rd-hero">` ставится `style="--rd-hero-photo: url(...)"`; в `redesign.css` два правила с селектором `[style*="--rd-hero-photo"]` (специфичность выше классовых) берут `var(--rd-hero-photo)` для секции и для `.rd-hero__photo`.
- Rationale: две строки CSS вместо правки 15+ правил; без картинки разметка не меняется.
- Страницы старой вёрстки («Декоративные элементы», «Болларды») — заменяется `src` у `<img class="main-page-up">`.
- Alternatives: `<img>` в шапке — меняет вёрстку и Lighthouse-проверки.

## R4. Тексты шапки
- Decision: `{!! $pageContent?->title ?: 'текущий текст' !!}`, то же для подзаголовка. Для «Болларды» цепочка `pageContent->title ?: staticPage->title ?: текст` — там уже читается статическая страница.
- Для страниц коллекций — в компоненте `x-elitvid.collection-page`, который уже получает `$pageContent`.

## R5. Данные для плиток
- Decision: view composer в `ViewServiceProvider` на `includes.elitvid.redesign-directions` отдаёт `$menuPages` — коллекцию по ключу (`page` у страниц сайта, `slug` у статических) с загруженными `images`. Запросы — в `App\Repositories\PageContentRepository` и `App\Repositories\StaticPageRepository`. Список плиток (ключ, маршрут, картинка и подпись по умолчанию) остаётся в Blade.
- Rationale: composer уже используется в проекте; шаблон подключён на двух страницах — данные нужны в обоих.
- Плитка «Навесы и беседки» без ключа — не меняется.

## R6. Общий список «Страницы»
- Decision: `PageContentController@index` отдаёт оба списка в один шаблон (`elitvid/admin/page_contents/index.blade.php`): страницы сайта в порядке `config/pages.php`, затем статические. `GET static_pages` (index) — redirect на `admin_page_contents.index`, чтобы закладки и редиректы после сохранения статических страниц вели в общий список. Меню и дашборд админки — один пункт «Страницы».
- Alternatives: новый контроллер и маршрут — лишние сущности.

## R7. Слои
- Decision: обновление страницы сайта — `UpdatePageContentRequest::toData()` → `App\DTO\PageContentData` → `PageContentService::update`. Замена флагованной картинки — новый публичный `ImageService::replaceFlagged(Model, UploadedFile, string $flag, ?string $description)`, вызов из `PageContentService` (статические страницы не трогаем, VIII).
- Методы моделей `mainImage()` / `menuImage()` — трейт `HasPageImages` на `PageContent` и `StaticPage` (`images()` morphMany уже есть у `StaticPage`).
