# Tasks: Лимиты загрузки фото в админке

**Input**: `specs/024-upload-limits/` — plan.md, spec.md

## Phase 1: Тесты сначала

- [X] T001 [US3] `tests/Unit/UploadedImageRuleTest.php`: ошибка `UPLOAD_ERR_INI_SIZE` → «Файл превышает 10 МБ.»; PNG 3 МБ проходит
- [X] T002 Прогнать — красный по своей причине (вывод записать)

## Phase 2: Правка

- [X] T003 [US1][US2] `docker/php/uploads.ini` + `COPY` в Dockerfile; пересобрать `php-fpm`, проверить `ini_get`
- [X] T004 [US3] `UploadedImageRule`: сообщение для файла, отсечённого по размеру
- [X] T005 [US3] Скрипт проверки размера в `layouts/elitvid/admin/admin.blade.php`
- [X] T006 Тесты — зелёные

## Phase 3: Проверка

- [X] T007 `make test`, `make lint`, `make audit`
- [X] T008 Браузер: PNG ~3 МБ, галерея 5×3 МБ, файл 12 МБ, файлы > 100 МБ
- [X] T009 Документация (`docs/human`, `docs/ai`), `admin-changes-prod.md`, `open-questions.md`, `stop-checks.sh`, отчёт

## Dependencies

T001–T002 → T003–T006 → T007–T009.
