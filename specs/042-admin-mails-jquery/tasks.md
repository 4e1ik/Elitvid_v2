---
description: "Tasks for 042-admin-mails-jquery"
---

# Tasks: Кнопка «Развернуть / Свернуть» в заявках админки

**Input**: `specs/042-admin-mails-jquery/` — spec.md, plan.md
**Tests**: обязательны (конституция V).

## Phase 1: US1 — подпись кнопки следует за состоянием (P1) 🎯 MVP

- [X] T001 [US1] Тест `tests/Feature/AdminMailsScriptTest.php`: manager открывает `admin_mails.index` (есть одна заявка) → в HTML нет `$(function` раньше подключения `jquery.min.js`; кнопка `mail-toggle-details` на месте
- [X] T002 [US1] `resources/views/elitvid/admin/mails/index.blade.php`: `$(function () {` → `document.addEventListener('DOMContentLoaded', function () {`, закрытие `});` без изменений
- [X] T003 [US1] Полный PHPUnit зелёный; проход на стенде http://localhost:8080 под manager: консоль без ошибок, «Развернуть» ↔ «Свернуть»
