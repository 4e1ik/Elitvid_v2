# Implementation Plan: Декор старого дизайна не выходит за край экрана

**Branch**: `main` | **Date**: 2026-12-04 | **Spec**: [spec.md](spec.md)

## Summary

Сейчас (замер в браузере): у `main` боковые поля (`padding` 8.125em → 5em ≤1440 → … → 3.125em ≤900), секции стоят
внутри полей и `position: relative`. Декор сдвинут на 8em за край секции — то есть дальше поля `main`:
- «Декоративные элементы», «Болларды»: `img.main-page-up` (`right: -8em`, >640 px), у «Боллардов» рядом
  `div.image-gradient-overlay` (`right: 34.421875em`, в пределах экрана);
- «Декоративные элементы»: `.technique-blitz img.background-img` (`right: -8em`), `.wild-stone img.background-img` (`left: -8em`);
- статья блога: `.decorative_elements` — линии (`.vertical-line--decor` `left: 60em`, `.horizontal-line--decor` 37.5em).
Обрезает их только `overflow: hidden` у `main` — по его краю (= край экрана до 1440, = край 1440-блока шире).

Правка — секция с декором сама обрезает декор ровно по тому же краю:
1. `style.css` (и `style.scss`): ширина поля `main` в переменной `--edge` рядом с каждым `padding` у `main`
   (значения те же). Класс `decor-bleed`: `margin-inline: calc(-1 * var(--edge))`, `padding-inline: var(--edge)`,
   `overflow-x: clip`. Блок секции занимает поле `main`, контент на месте (поле и отступ компенсируют друг друга).
2. Абсолютный декор отсчитывается от рамки секции, а она стала шире на `--edge`: у `.decor-bleed` поправить
   `right/left` на `+ var(--edge)` (`main-page-up`, `image-gradient-overlay`, оба `background-img`, линия блога
   `left: 60em` — в стиле шаблона статьи). Линии со статической позицией не сдвигаются.
3. Класс `decor-bleed` — только в 5 секциях трёх шаблонов (`decorations`, `bollards_and_fencing`, `blog/blog_post`).
   Другие страницы с теми же классами (`static_page`) не меняются. `?v=` у `style.css` поднять.
4. Убрать запись `knownOutOfViewport` о декоре из `tests/visual/known-issues.ts`.

Браузер без `overflow-x: clip` (Safari < 16): обрезки у секции нет, декор режет `main` — как сейчас.

## Technical Context

**Testing**: сначала тест: убрать исключение → `make test-frontend` красный на трёх страницах (за краем — декор).
После правки — зелёный. Вид: временная попиксельная сверка (Playwright `toHaveScreenshot`, `maxDiffPixels: 0`,
слайдеры замаскированы) трёх страниц на 320 / 375 / 768 / 1440 / 1920 — эталон снят до правки, повторный прогон
без правок совпал. Затем браузер 375 / 768 / 1440, `make lighthouse`, `make test`, `make lint`.

## Constitution Check

| Принцип | Статус | Как соблюдается |
|---------|--------|-----------------|
| III. Стек | ✅ | только CSS и классы в шаблонах |
| V. Тесты | ✅ | проверка вёрстки краснеет до правки; сверка скриншотов до/после |
| VIII. Минимальность | ✅ | один класс, переменная поля, поправки смещений только для `.decor-bleed` |
