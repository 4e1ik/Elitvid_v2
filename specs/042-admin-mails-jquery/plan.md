# Implementation Plan: Кнопка «Развернуть / Свернуть» в заявках админки

**Branch**: `042-admin-mails-jquery` | **Date**: 2026-12-09 | **Spec**: [spec.md](spec.md)

## Summary
`$(function () { … })` в `resources/views/elitvid/admin/mails/index.blade.php` заменяется на
`document.addEventListener('DOMContentLoaded', function () { … })` — приём уже принят на страницах
статических страниц и контента. Скрипты в конце `<body>` выполняются до `DOMContentLoaded`, поэтому `$` и
`bs.collapse` к этому моменту есть.

## Technical Context
**Language/Version**: Blade, jQuery и Bootstrap 3 каркаса админки
**Testing**: PHPUnit (разметка: нет вызова `$` до подключения jQuery), проход на стенде (консоль, клики)
**Constraints**: каркас админки и другие страницы не меняются

## Constitution Check
| Принцип | Статус |
|---|---|
| I–IV | ✅ серверный код и маршруты не меняются |
| V. Тесты | ✅ тест до правки; полный PHPUnit; проход на стенде |
| VI. Ясность | ✅ развилок нет |
| VII. Документация | ✅ поведение для человека не меняется (кнопка работает как описано); `docs/human` не трогаем |
| VIII. Минимальность | ✅ одна строка в одном файле |
| IX. Безопасность | ✅ ввода и записи нет |

## Project Structure
```text
resources/views/elitvid/admin/mails/index.blade.php
tests/Feature/AdminMailsScriptTest.php   # новый
```

## Complexity Tracking
Нарушений нет.
