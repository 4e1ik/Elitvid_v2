# Implementation Plan: Лимиты загрузки фото в админке

**Branch**: `main` | **Date**: 2026-12-04 | **Spec**: [spec.md](spec.md)

## Summary

Сейчас: PHP в контейнере на умолчаниях (`upload_max_filesize=2M`, `post_max_size=8M`, `max_file_uploads=20`),
nginx `client_max_body_size 100M` (`docker/web/default.conf`), `UploadedImageRule` — 10 МБ. Узкое место — PHP.

1. `docker/php/uploads.ini`: `upload_max_filesize = 10M`, `post_max_size = 100M`; `COPY` в `docker/php/Dockerfile`
   рядом с `xdebug.ini`. Пересобрать `php-fpm` (кэш слоёв — пересобирается последний слой). nginx не меняется.
2. `app/Rules/UploadedImageRule.php`: файл, отсечённый PHP по размеру (`UPLOAD_ERR_INI_SIZE` / `UPLOAD_ERR_FORM_SIZE`),
   → «Файл превышает 10 МБ.» вместо «Файл невалиден…». Правило общее для всех форм с картинками.
3. `layouts/elitvid/admin/admin.blade.php`: короткий скрипт на `submit` форм с `type="file"`: файл больше 10 МБ или
   все файлы формы больше 100 МБ → отправка отменена, `alert` с именем файла и пределом. Покрывает и запрос
   больше 100 МБ, который иначе получает 413 от nginx до Laravel. Все загрузки фото админки — обычный `submit`
   (fetch на страницах галерей отправляет только подписи).
4. `admin-changes-prod.md`: ручной шаг для прода — те же два значения PHP, `client_max_body_size` веб-сервера ≥ 100M,
   перезапуск php-fpm.

## Technical Context

**Testing**: сначала тест (красный до правки): `tests/Unit/UploadedImageRuleTest.php` — `UploadedFile` с ошибкой
`UPLOAD_ERR_INI_SIZE` даёт «Файл превышает 10 МБ.»; файл 3 МБ PNG проходит; не-картинка — прежнее сообщение.
Затем `make test`, `make lint`, `make audit`; в контейнере `ini_get` показывает 10M/100M; браузер: PNG ~3 МБ в
форме растения, 5 фото по ~3 МБ в галерею страницы, файл 12 МБ — сообщение, файлы > 100 МБ — сообщение до отправки.
Вёрстка не меняется — `test-frontend`/`lighthouse` не нужны.

**Память**: PNG 10 МБ 4300×2900 пережимается GD с пиком ~100 МБ при `memory_limit=128M` — лимит памяти не трогаем.

## Constitution Check

| Принцип | Статус | Как соблюдается |
|---------|--------|-----------------|
| I. Слои | ✅ | валидация — в существующем правиле Form Request |
| III. Стек | ✅ | без новых библиотек; ini-файл по образцу `xdebug.ini` |
| V. Тесты | ✅ | тест до кода, браузер |
| VIII. Минимальность | ✅ | одно ini, одна ветка в правиле, один скрипт в макете админки |
| IX. Безопасность | ✅ | серверная проверка 10 МБ остаётся; клиентская — только удобство |
