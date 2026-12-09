# Implementation Plan: Персональные данные по Закону РБ № 99-З

**Branch**: `041-personal-data-99z` | **Date**: 2026-12-09 | **Spec**: [spec.md](spec.md)
**Input**: Feature specification from `specs/041-personal-data-99z/spec.md`

## Summary
Файлы заявок уходят с публичного диска на закрытый, в папку со случайным именем, и отдаются
только admin и manager по маршруту админки `/admin/mails/{mail}/file`; старые файлы переносит
команда `mails:secure-files` (один запуск на проде). Форма заявки и корзина получают обязательную галочку `consent` (проверка в Form Request),
reCAPTCHA грузится только при отправке. Политики — две статические страницы из админки; подвал,
галочки и окно cookie ссылаются на них; в подвале кнопка «Настройки cookie». Вход в админку
идёт через готовый `LoginRequest` с лимитом 5 попыток. Решения — [research.md](research.md).

## Technical Context
**Language/Version**: PHP 8.5, Laravel 13, Blade, ванильный JS в шаблонах
**Primary Dependencies**: установленные, новых нет
**Storage**: MariaDB — схема без изменений, данные `mails.file` правит команда `mails:secure-files`; файлы — диск `local` (`storage/app/files/<random>/<имя>`)
**Testing**: PHPUnit (Feature, база `elitvid_testing`), Pint, `make test-frontend`, проход на стенде
**Target Platform**: Docker-стенд http://localhost:8080; прод — hoster.by
**Project Type**: веб-сайт + админка (монолит)
**Performance Goals**: на странице без отправки формы 0 запросов к google.com/recaptcha
**Constraints**: письмо с заявкой по-прежнему несёт файл во вложении; без согласия — 422 / ошибка формы
**Scale/Scope**: 2 формы, 1 маршрут файлов, десятки старых файлов в `storage/app/public/files`

## Constitution Check
| Принцип | Статус |
|---|---|
| I. Слои | ✅ новый код: `consent` в Form Request; выдача файла — Controller → `MailAttachmentDownloader`; ⚠️ сохранение файла остаётся в существующем `MailController::send` (см. Complexity Tracking) |
| II. Правила на бэкенде | ✅ согласие проверяет сервер; галочка в Blade только дублирует |
| III. Стек | ✅ без библиотек |
| IV. Роли в маршрутах | ✅ `/admin/mails/{mail}/file` в группе `role.access:admin,manager` |
| V. Тесты | ✅ Feature-тесты до кода; Pint; 320/768/1440 для подвала, форм и страницы политики; проход на стенде |
| VI. Ясность | ✅ 3 развилки решены владельцем 2026-12-09 |
| VII. Документация | ✅ `docs/routes/*.md`, решение `0004` (reCAPTCHA), новое `0006`, `docs/human` |
| VIII. Минимальность | ✅ без новой сущности: политики — статические страницы; лимит — готовый `LoginRequest` |
| IX. Безопасность | ✅ тесты: гость → login, viewer → редирект с сообщением, файла нет, чужой путь и `../` невозможны (выдача по id), без согласия → отказ, 6-я попытка входа → отказ |

Повторная проверка после Phase 1: нарушений, кроме записанного ниже, нет.

## Project Structure

### Documentation (this feature)
```text
specs/041-personal-data-99z/
├── plan.md, research.md, data-model.md, quickstart.md
├── contracts/routes-and-forms.md
└── tasks.md   # /speckit-tasks
```

### Source Code
```text
app/Console/Commands/SecureMailFiles.php                                # новый: перенос старых файлов
app/Http/Controllers/MailController.php            # диск local, папка files/<random>/
app/Mail/FeedbackMail.php                           # вложение с диска local
app/Http/Controllers/Admin/MailController.php      # + file(Mail $mail)
app/Services/MailAttachmentDownloader.php           # выдача по пути из заявки, диск local
app/Http/Controllers/MailAttachmentController.php   # удаляется
app/Http/Requests/MailRequest.php, PlaceOrderRequest.php   # 'consent' => 'accepted'
app/Http/Requests/Auth/LoginRequest.php             # $redirectRoute = 'login'
app/Http/Controllers/Admin/Auth/LoginController.php # login(LoginRequest)
lang/ru/auth.php                                    # новый: failed, throttle
routes/web.php                                      # − /storage/files/{filename}, + /admin/mails/{mail}/file
resources/views/includes/elitvid/popup_application.blade.php, elitvid/site/cart.blade.php   # галочка
resources/views/layouts/elitvid/elitvid.blade.php   # reCAPTCHA не в afterLoad, ссылка в окне, кнопка настроек
resources/views/components/elitvid/footer.blade.php # ссылки на политики, «Настройки cookie»
resources/views/elitvid/site/static_page.blade.php  # без главной картинки страница не падает
resources/views/elitvid/admin/mails/index.blade.php # ссылка на файл → маршрут админки
config/legal.php                                    # новый: slug двух политик
public/elitvid_assets/redesign/redesign.css         # галочка и кнопка в подвале
tests/Feature/MailAttachmentAccessTest.php, ConsentTest.php, LegalLinksTest.php, Auth/LoginThrottleTest.php
docs/routes/public.md, docs/routes/admin.md, docs/ai/decisions/0004-*.md, 0006-*.md, docs/human/…
admin-changes-prod.md, prod-uploads/041-*/                # шаги заведения двух страниц
```

**Structure Decision**: монолит Laravel, существующие папки; новые файлы — команда, конфиг,
`lang/ru/auth.php`, четыре теста.

## Complexity Tracking
| Violation | Why Needed | Simpler Alternative Rejected Because |
|-----------|------------|-------------------------------------|
| Сохранение файла остаётся в `MailController::send` (существующий код без слоёв) | Меняются две строки: диск и папка | Перевод формы заявки на Request → DTO → Service → Repository — отдельный рефакторинг, спека его не просит (VIII) |
