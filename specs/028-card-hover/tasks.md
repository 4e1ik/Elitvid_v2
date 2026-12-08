# Tasks: Анимация плиток при наведении

**Input**: `specs/028-card-hover/` — plan.md, spec.md

## Phase 1: Правка

- [X] T001 [US1] `redesign.css`: hover для `.rd-mosaic a.rd-card` — приближение картинки и цвет подписи
- [X] T002 Поднять `?v=` у `redesign.css` в `layouts/elitvid/elitvid.blade.php`

## Phase 2: Проверка

- [X] T003 Браузер 1440: наведение на `/` и `/napravleniya`; урны и «Навесы и беседки» без эффекта
- [X] T004 Браузер 320 / 768 / 1440 без наведения — вид прежний
- [X] T005 `make test-frontend` зелёный

## Dependencies

T001–T002 → T003–T005.
