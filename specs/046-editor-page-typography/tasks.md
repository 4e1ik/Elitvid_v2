# Tasks: Типографика текста из редактора на сайте

**Input**: [plan.md](plan.md), [spec.md](spec.md)
**Tests**: обязательны — первыми, краснеют до правки. Конституция V.

## Phase 1: Setup

Не нужна: новых каталогов и зависимостей нет.

## Phase 2: Foundational

Не нужна. База и HTML текстов не меняются.

## Phase 3: User Story 1 — клумбы как в редакторе (P1)

**Goal**: на `/napravleniya/sbornye-klumby` текст из редактора выглядит как в TinyMCE.

**Independent Test**: `EditorPageTypographyTest` и страница клумб на стенде.

- [X] T001 [US1] Тест `tests/Feature/EditorPageTypographyTest.php`: класс текста редактора на клумбах, CSS обычного вида TinyMCE, нет правила 32px у `.rd-text`, версия CSS, сохранённый HTML страницы на месте
- [X] T002 [US1] `resources/views/elitvid/site/flowerbeds.blade.php`: класс текста редактора на блоке описания
- [X] T003 [US1] `public/elitvid_assets/redesign/redesign.css`: обычный вид TinyMCE у текста редактора, снять типографику макета у `.rd-text`; `resources/views/layouts/elitvid/elitvid.blade.php`: поднять `?v=` у CSS

## Phase 4: User Story 2 — каталог, статика, блог (P1)

**Goal**: то же правило на остальных блоках HTML из TinyMCE.

**Independent Test**: тест ловит классы и CSS; стенд — кашпо, беседки, статья.

- [X] T004 [US2] Тест: класс текста редактора на кашпо, направлениях, статике, блоге; нет капса и `font: inherit` у `.rd-seo`; HTML описаний не пустой после правок стилей
- [X] T005 [P] [US2] Классы в `pots.blade.php`, `benches.blade.php`, `urns.blade.php`, `plants.blade.php`, `flowers.blade.php`, `collection-page.blade.php`, `directions.blade.php`, `includes/elitvid/description.blade.php`
- [X] T006 [P] [US2] Классы в `static_page.blade.php`, `blog/blog.blade.php`, `blog/blog_post.blade.php`
- [X] T007 [US2] `redesign.css` и `style.scss`/`style.css`: снять типографику макета у `.rd-seo`, `.text`, `.blog`; поднять `?v=` у CSS

## Phase 5: Polish

- [X] T008 `make test`, `make lint`, `make audit`
- [X] T009 Стенд и `quickstart.md`: клумбы, кашпо, беседки, статья; 320/768/1440; `make test-frontend`
- [X] T010 Документация `docs/human/obzor.md`, `docs/human/admin.md`, решение `docs/ai/decisions/0008-tipografika-teksta-iz-redaktora.md`; `scripts/stop-checks.sh`

## Dependencies

US1 → US2 (общий CSS). Polish после обеих историй.

## Implementation Strategy

Сначала тест и клумбы. Затем остальные контейнеры тем же классом. HTML в базе не трогать.
