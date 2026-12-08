# Tasks: Open Graph и структурированные данные

**Input**: [plan.md](plan.md), [spec.md](spec.md), [research.md](research.md)
**Tests**: обязательны (конституция V) — первыми, краснеют до правки.

## Phase 1: Setup

- [X] T001 Создать `tests/Feature/SeoOpenGraphTest.php` (RefreshDatabase; хелперы товара и статической страницы по образцу `tests/Feature/SeoBasicsTest.php`; разбор meta и JSON-LD)

## Phase 3: User Story 1 — Open Graph (P1)

- [X] T002 [US1] Тесты: полный набор og на главной; `og:title` = title; `og:url` = canonical при `?utm_source=x`; `og:image` по правилу: главная → `hero.webp`, `/napravleniya` → `catalog-hero.webp`, `/blog` → `blog-hero.webp`, коллекция кашпо → `square-pots-hero.webp`, урна → её фото, урна без фото → `hero.webp`, статическая страница → её фото; на 404 нет `og:url`
- [X] T003 [US1] Макет `resources/views/layouts/elitvid/elitvid.blade.php`: `$seoTitle`, `$seoDescription`, `$canonical` в `@php`; блок Open Graph; `og:image` из секции `ogImage` или `hero.webp`
- [X] T004 [P] [US1] `@section('ogImage')` в разделах: `directions`, `pots`, `benches`, `urns`, `flowerbeds`, `plants`, `flowers`, `blog/blog` (`resources/views/elitvid/site/…`)
- [X] T005 [P] [US1] `@section('ogImage')` в коллекциях: `pots/round_pots`, `pots/square_rectangular_pots`, `benches/{lines,solo,stones,verona}_benches`
- [X] T006 [P] [US1] `@section('ogImage')` из фото: `benches/bench_product_page`, `pots/pot_product_page`, `urns/urn_product_page`, `blog/blog_post`, `static_page` (нет фото — секции нет)

## Phase 4: User Story 2 — Organization (P2)

- [X] T007 [US2] Тесты: одна Organization на главной и на карточке; JSON разбирается; name, url, logo, email, 4 телефона
- [X] T008 [US2] `resources/views/includes/elitvid/seo-organization.blade.php` + подключение в `<head>` макета

## Phase 5: User Story 3 — BreadcrumbList (P2)

- [X] T009 [US3] Тесты: коллекция скамеек Lines → Главная, Каталог, Скамьи, коллекция с позициями и абсолютными адресами; главная — нет; название с `</script>` в крошках статьи не ломает JSON
- [X] T010 [US3] `resources/views/includes/elitvid/breadcrumbs-jsonld.blade.php`, подключить в `resources/views/includes/elitvid/breadcrumbs.blade.php` и `resources/views/components/elitvid/breadcrumbs.blade.php`

## Phase 6: Polish

- [X] T011 `make test`, Pint, PHPStan, `make test-frontend`, `make lighthouse`
- [X] T012 Стенд http://localhost:8080 по [quickstart.md](quickstart.md); каждый `og:image` отвечает 200
- [X] T013 Документация `docs/ai/SERVICE_MAP.md` (SEO в макете), `docs/human/obzor.md`; `scripts/stop-checks.sh`

## Dependencies

T001 → US1 → (US2, US3 независимы) → Phase 6. T004–T006 параллельно. Внутри истории тест раньше кода.
