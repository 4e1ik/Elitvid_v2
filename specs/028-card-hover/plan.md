# Implementation Plan: Анимация плиток при наведении

**Spec**: `specs/028-card-hover/spec.md` | **Branch**: `main`

## Summary

Перенести эффект наведения старого дизайна (`newDesign/style.css`, `.produce .direction:hover`) на плитки
направлений нового вида. Только CSS в `redesign/redesign.css`, разметка не меняется.

## Решение

- Охват — `.rd-mosaic a.rd-card`: `.rd-mosaic` есть только в `includes/elitvid/redesign-directions.blade.php`
  (главная и «Направления»), `a` отсекает плитку без ссылки. Урны (`.rd-grid`), товары и блог не задеты.
- Подпись: `transition` цвета 0.2s, при наведении фон `#fff`, текст `#1A1B20` — внутри `@media (hover: hover)`.
- Картинка: `transform: scale(1.1)` при наведении; рамка `.rd-card__photo` уже с `overflow: hidden`.
  Переход картинки — внутри `prefers-reduced-motion: no-preference` (правило `resources/views/AGENTS.md`).
- Поднять `?v=` у `redesign.css` в `layouts/elitvid/elitvid.blade.php`.

## Проверка

`make test-frontend`; браузер 1440 — наведение на плитку на `/` и `/napravleniya`, плитка урн и «Навесы и беседки»
без эффекта; 320 / 768 — вид без изменений.
