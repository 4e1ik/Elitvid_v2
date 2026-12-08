# Tasks: В sitemap только HTML-страницы

**Input**: [spec.md](spec.md), [plan.md](plan.md)
**Tests**: да — конституция V, тест до кода.

## Phase 1: Setup

- [x] T001 Замер «до» записан в spec.md (раздел «Замер до правки»)

## Phase 2: Tests first

- [x] T002 Тест `tests/Feature/SitemapTest.php`: в `/sitemap.xml` нет `.pdf`; каждый `<loc>` начинается с `url('/')`,
  отдаёт 200 с `text/html` и canonical страницы равен `<loc>`. Прогнать — красный.

## Phase 3: User Story 1 — только страницы (P1)

- [x] T003 [US1] `app/Http/Controllers/SitemapController.php`: удалить адреса `pots.pdf` и `benches.pdf`

## Phase 4: Polish

- [x] T004 `docs/routes/public.md`: строка про sitemap — только HTML-страницы
- [x] T005 phpunit целиком, Pint по изменённым файлам, PHPStan, `scripts/stop-checks.sh`
- [x] T006 Стенд: все `<loc>` из `http://localhost:8080/sitemap.xml` — 200, canonical = `<loc>`, `.pdf` нет;
  «Скачать каталог» на `/napravleniya/kashpo` отдаёт PDF
