# Tasks: Скорость страницы «Наши направления» на телефоне

**Input**: [spec.md](spec.md), [plan.md](plan.md), [research.md](research.md), [quickstart.md](quickstart.md)
**Tests**: да — конституция V, тест до кода.

## Phase 1: Setup

- [x] T001 Замер «до» записан в spec.md (раздел «Замер до правки»)

## Phase 2: Tests first

- [x] T002 Тест `tests/Feature/SwiperAssetsTest.php`: на `/napravleniya` нет `swiper-bundle` и `main_slider.js`;
  на `/` и странице кашпо теги слайдера есть ровно по одному разу; 10 файлов плиток
  `public/elitvid_assets/redesign/images/*.webp` не шире 800 px. Прогнать — красный.

## Phase 3: User Story 1 + 2 — слайдер только там, где он есть (P1)

- [x] T003 [US1] `resources/views/includes/elitvid/swiper.blade.php`: `@once @push('swiper')` — стили, библиотека, `main_slider.js`
- [x] T004 [US1] `resources/views/layouts/elitvid/elitvid.blade.php`: `@stack('swiper')` на месте `<link>` стилей слайдера, теги скриптов слайдера убрать
- [x] T005 [US2] `@include('includes.elitvid.swiper')` в `components/elitvid/works`, `elitvid/site/index`, `static_page`,
  `bollards_and_fencing`, `decorations`, `pots/pot_product_page`, `benches/bench_product_page`, `urns/urn_product_page`

## Phase 4: User Story 1 — плитки (P1)

- [x] T006 [P] [US1] Пережать 10 плиток в `public/elitvid_assets/redesign/images/` до ширины 800 px (webp 70, портретные — центр 367:280)

## Phase 5: Polish

- [x] T007 phpunit целиком, Pint по изменённым файлам, PHPStan
- [x] T008 `make test-frontend`; стенд: слайдеры на `/`, `/napravleniya/kashpo`, карточке кашпо листаются, консоль чистая
- [x] T009 `make lighthouse` и `lighthouse.mjs /napravleniya` — цифры «после» пользователю; базовую линию — только с согласия
- [x] T010 `docs/ai/seo-i-foto.md` — раздел о скорости (≤ 150 строк); граф — `scripts/stop-checks.sh`

## Dependencies

T002 → T003–T006 → T007–T010. T006 не зависит от T003–T005.
