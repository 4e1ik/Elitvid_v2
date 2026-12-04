# Implementation Plan: Обновление компонентов Symfony ради закрытия уязвимостей

**Branch**: `main` | **Date**: 2026-12-04 | **Spec**: [spec.md](spec.md)

## Summary

Поднять `symfony/http-kernel`, `symfony/mailer`, `symfony/routing` до исправленных патч-версий ветки 8.1 одной
командой `composer update` с явным списком пакетов; убрать 5 записей из `config.audit.ignore`; прогнать весь
набор проверок.

## Technical Context

**Language/Version**: PHP 8.5.13; Laravel v13.45.0 (не меняется)

**Primary Dependencies** (пробный прогон 2026-12-04):

| Пакет | До | После | Почему |
|---|---|---|---|
| symfony/http-kernel | v8.1.11 | v8.1.13 | CVE-2026-133743 (исправлено с 8.1.12) |
| symfony/mailer | v8.1.10 | v8.1.12 | CVE-2026-133751, CVE-2026-133755 (с 8.1.12) |
| symfony/routing | v8.1.11 | v8.1.12 | CVE-2026-133746, CVE-2026-133754 (с 8.1.12) |
| symfony/http-foundation | v8.1.11 | v8.1.13 | http-kernel 8.1.12+ требует `^8.1.12` |

`--with-dependencies` без ограничений поднял бы ещё http-foundation, mime, event-dispatcher, error-handler до
8.2.0, var-dumper, egulias/email-validator и добавил бы `symfony/polyfill-deepclone` — отклонено (не минимально).

**Команда**: `composer update symfony/http-kernel symfony/mailer symfony/routing symfony/http-foundation
--with 'symfony/http-foundation:~8.1.12'` в контейнере `php_elitvid`.

**Testing**: `make test`, `make lint`, `make audit`, `make test-frontend`

**Constraints**: `composer.json` `require` не меняется; базовые линии не наращиваются; код сайта не меняется.

## Constitution Check

| Принцип | Статус | Как соблюдается |
|---------|--------|-----------------|
| III. Стек и зависимости | ✅ | обновление согласовано владельцем 2026-12-04; только патч-версии, явный список пакетов, PHP и Laravel не меняются |
| V. Тесты и самопроверка | ✅ | поведение заявки, корзины, заказа, маршрутов уже зафиксировано тестами (015, 016); полный набор make-целей |
| VIII. Минимальность | ✅ | 4 пакета, без правок кода |
| IX. Безопасность | ✅ | цель фичи; `make audit` без исключений |

Остальные принципы не затрагиваются. Нарушений нет.

## Project Structure

```text
specs/019-symfony-security-update/  spec.md, plan.md, tasks.md, checklists/
composer.json                       # − 5 записей в config.audit.ignore
composer.lock                       # 4 пакета symfony
```

data-model.md, contracts/, research.md не нужны: данных и интерфейсов фича не меняет, исследование — в таблице выше.

## Итог реализации (2026-12-04)

- Изменились ровно 4 пакета из таблицы выше (130 пакетов до и после); `composer.json` `require` не изменился,
  блок `config.audit` удалён (5 записей — единственное его содержимое).
- `make audit` — «No security vulnerability advisories found», npm — новых нет; `make test` 76/76;
  `make lint` чисто, базовая линия PHPStan не менялась; `make test-frontend` 69/69; главная, `/cart`,
  `/napravleniya/sbornye-klumby` — 200. Код сайта не менялся.
