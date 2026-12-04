# Implementation Plan: Обновление Laravel ради закрытия уязвимостей

**Branch**: `015-laravel-13-43` | **Date**: 2026-12-03 | **Spec**: [spec.md](spec.md)

**Input**: Feature specification from `specs/015-laravel-13-43/spec.md`

## Summary

Обновить `laravel/framework` 13.42.0 → **13.45.0** одной командой, затрагивающей только этот пакет; убрать 10
записей уязвимостей Laravel из `config.audit.ignore`; доказать, что сайт и админка работают как раньше: перед
обновлением дописать недостающий тест формы заявки, затем весь набор проверок спеки 014 и ручные сценарии.
Детали и разбор изменений фреймворка — [research.md](research.md).

## Technical Context

**Language/Version**: PHP 8.5.13; Laravel v13.42.0 → v13.45.0

**Primary Dependencies**: меняется только `laravel/framework` (пробный прогон: других пакетов не трогает);
ограничение в `composer.json` — `^13.0`, не меняется

**Storage**: MariaDB 10.3 (`elitvid_db`), схема не меняется; тесты — `elitvid_testing`

**Testing**: `make test` (PHPUnit), `make lint`, `make audit`, `make test-frontend`, `make lighthouse`

**Target Platform**: локальный стенд Docker, http://localhost:8080; прод — отдельно после слияния

**Project Type**: веб-приложение Laravel + Blade

**Constraints**: без `composer update` других пакетов; код сайта — только если проверки упадут; базовые
линии (PHPStan, Lighthouse) не наращивать

**Scale/Scope**: 1 пакет, `composer.json` (audit.ignore), `composer.lock`, 1 новый тест, документация

## Constitution Check

| Принцип | Статус | Как соблюдается |
|---------|--------|-----------------|
| I. Слои бэкенда | ✅ | серверный код не пишется; тест — по образцу `CartOrderTest` |
| II. Правила на бэкенде | ✅ | не затрагивается |
| III. Стек и зависимости | ✅ | обновление фреймворка согласовано владельцем 2026-12-03 (версия 13.45.0); `composer update laravel/framework` без `--with-all-dependencies`; PHP не меняется |
| IV. Доступ по ролям | ✅ | маршруты и middleware не меняются; `make test` сверяет реестр маршрутов |
| V. Тесты и самопроверка | ✅ | недостающий тест формы заявки пишется до обновления; полный набор make-целей и ручные сценарии после |
| VI. Режим детектива | ✅ | версия выбрана владельцем; ужесточение валидации, если всплывёт, — вопрос владельцу, не обход |
| VII. Документация | ✅ | `docs/ai/CONSTITUTION.md` (версия стека), `open-questions.md`, `admin-changes-prod.md` не нужен |
| VIII. Минимальность | ✅ | один пакет, без правок кода «заодно» |
| IX. Безопасность | ✅ | цель фичи; 13.45.0 сверяется с advisories до установки, `make audit` без исключений Laravel |

Нарушений нет — Complexity Tracking не нужен. **Пост-дизайн**: перепроверено, нарушений нет.

## Project Structure

### Documentation (this feature)

```text
specs/015-laravel-13-43/
├── plan.md
├── research.md
├── quickstart.md
└── tasks.md             # /speckit-tasks
```

data-model.md и contracts/ не нужны: данных и внешних интерфейсов фича не меняет.

### Source Code (repository root)

```text
composer.json                       # − 10 записей laravel/framework в config.audit.ignore
composer.lock                       # laravel/framework v13.45.0
tests/Feature/FeedbackFormTest.php  # новый: заявка с формы сохраняется и уходит письмом; кривой email — отказ
docs/ai/CONSTITUTION.md             # версия Laravel
```

**Structure Decision**: структура не меняется.

## Порядок работ (для /speckit-tasks)

1. Сверка `laravel/framework` 13.45.0 с GitHub Security Advisories.
2. Тест формы заявки (`MailRequest`, проверка email) — зелёный на 13.42 как фиксация поведения.
3. Снимок до: `make test`, `make test-frontend` — зелёные; версии пакетов в `composer.lock`.
4. `composer update laravel/framework --with laravel/framework:13.45.0`; сравнить lock — изменился только фреймворк.
5. Убрать 10 записей из `audit.ignore`; `make audit`, `make test`, `make lint`, `make test-frontend`, `make lighthouse`.
6. Ручные сценарии: заявка с главной, корзина → заказ, вход в админку, разделы заявок и заказов.
7. Документация, `open-questions.md`, граф, отчёт.
