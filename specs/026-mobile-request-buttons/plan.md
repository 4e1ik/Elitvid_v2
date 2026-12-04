# Implementation Plan: Кнопки «Оставить заявку» на узком экране — как в мобильном макете

**Branch**: `main` | **Date**: 2026-12-04 | **Spec**: [spec.md](spec.md)

## Summary

Сейчас: `blog/blog.blade.php` — в `.rd-hero--blog` заголовок и картинка, кнопки нет; `index.blade.php` — в `.rd-split`
одна ссылка `rd-btn rd-btn--accent` «Подробнее» на `route('decorations')`, прописными (`.rd-split .rd-btn`).
Окно заявки открывает `redesign.js` по любому `.open_popup_application` — скрипт не меняется.

Замер мобильного макета (`блог.png`, 320 × 2): картинка 185 px, кнопка 234 × 43 по центру, верх кнопки на 21 px выше
низа картинки (кнопка центрирована по нижнему краю картинки). Кнопка блока логотипов — та же 234 × 43, не прописными.

Правка:
1. `blog.blade.php`: в `.rd-hero--blog` после картинки — `<button class="rd-btn rd-btn--accent open_popup_application
   rd-narrow">Оставить заявку</button>`.
2. `index.blade.php`: у ссылки «Подробнее» класс `rd-wide`, рядом `<button … open_popup_application rd-narrow>Оставить
   заявку</button>`.
3. `redesign.css` (в конце): `.rd-page .rd-btn.rd-narrow { display: none }`; в `@media (max-width: 900px)` —
   `.rd-wide` скрыт, `.rd-narrow` `display: flex`; у кнопки блога 234 × 43 и `margin-top: -21.5px`; у кнопки блока
   логотипов `text-transform: none`. `display: none` убирает скрытую кнопку и с клавиатуры, и у экранного чтеца.
   `?v=` у `redesign.css` в макете поднять.

## Technical Context

**Testing**: сначала тест `tests/visual/request-buttons.spec.ts` (проекты 320 / 768 / 1440): узкий — кнопки видны,
подпись «Оставить заявку», нажатие открывает `#mail_form`; 1440 — в блоге кнопки нет, в блоке логотипов видна
ссылка «Подробнее» на `/dekorativnye-elementy-polistouna`. До правки краснеет на 320 / 768. Скриншоты `/` и `/blog`
на 1440 до/после — попиксельно (временная сверка, не в репозиторий). Затем `make test-frontend`, `make lighthouse`,
`make test`, `make lint`, браузер 375 / 1440.

## Constitution Check

| Принцип | Статус | Как соблюдается |
|---------|--------|-----------------|
| III. Стек | ✅ | Blade и CSS, скрипт не меняется |
| V. Тесты | ✅ | Playwright-тест краснеет до правки |
| VIII. Минимальность | ✅ | два класса видимости, две кнопки |
