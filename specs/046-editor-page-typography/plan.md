# Implementation Plan: Типографика текста из редактора на сайте

**Branch**: `046-editor-page-typography` | **Date**: 2026-12-23 | **Spec**: [spec.md](spec.md)

## Summary

Стили макета сейчас перекрывают оформление TinyMCE: клумбы 32px, каталог капсом, жирный на каталоге сброшен. У контейнеров HTML из редактора будет обычный вид TinyMCE (системный шрифт, 16px, интерлиньяж 1.4). Инлайн-стили и теги из сохранённого HTML остаются. База и админка не меняются.

## Technical Context

**Language/Version**: PHP 8.5, Laravel 13, Blade, CSS
**Primary Dependencies**: нет новых
**Storage**: без изменений, HTML не переписывается
**Testing**: PHPUnit `EditorPageTypographyTest`; браузер на клумбах, кашпо, беседках, статье
**Target Platform**: публичный сайт, http://localhost:8080
**Project Type**: веб-приложение Blade
**Constraints**: без новых библиотек; поднять `?v=` у CSS; `style.css` собирается из `style.scss`
**Scale/Scope**: контейнеры HTML из редактора, правила типографики, ссылки на CSS

## Constitution Check

- I–II. Серверный код и предметная область не меняются. PASS.
- III. Новых библиотек нет. PASS.
- V. Сначала тест, затем стили и классы. Браузер 320/768/1440. PASS.
- VIII. Один класс на контейнер и правила обычного вида редактора. PASS.
- IX. Ввод и запись данных не меняются. Сохранённые тексты не трогаем. PASS.

Повтор после проектирования: нарушений нет.

## Files

```text
resources/views/elitvid/site/flowerbeds.blade.php
resources/views/elitvid/site/pots.blade.php
resources/views/elitvid/site/benches.blade.php
resources/views/elitvid/site/urns.blade.php
resources/views/elitvid/site/plants.blade.php
resources/views/elitvid/site/flowers.blade.php
resources/views/components/elitvid/collection-page.blade.php
resources/views/elitvid/site/directions.blade.php
resources/views/includes/elitvid/description.blade.php
resources/views/elitvid/site/static_page.blade.php
resources/views/elitvid/site/blog/blog.blade.php
resources/views/elitvid/site/blog/blog_post.blade.php
public/elitvid_assets/redesign/redesign.css
public/elitvid_assets/newDesign/newDesign/style.scss
public/elitvid_assets/newDesign/newDesign/style.css
resources/views/layouts/elitvid/elitvid.blade.php
tests/Feature/EditorPageTypographyTest.php
docs/human/obzor.md
docs/human/admin.md
docs/ai/decisions/0008-tipografika-teksta-iz-redaktora.md
docs/ai/decisions/README.md
```

## Structure Decision

Публичные стили уже в `redesign.css` и `style.css`. Новых каталогов нет. Класс ставится на существующие контейнеры HTML из редактора.
