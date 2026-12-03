# Implementation Plan: Автоматические проверки качества

**Branch**: `014-quality-checks` | **Date**: 2026-12-03 | **Spec**: [spec.md](spec.md)

**Input**: Feature specification from `specs/014-quality-checks/spec.md`

## Summary

Перенести из SevTech автоматические проверки и дать им короткие команды: Playwright-проверки вёрстки
ключевых страниц на 320/768/1440 (логика из `scripts/layout-check.js`), PHPStan/Larastan с базовой
линией, реестр маршрутов с PHPUnit-тестом, Lighthouse с базовой линией, аудит зависимостей со
списком известных advisories. Код приложения и версии существующих пакетов не меняются; добавляются
dev-зависимости, конфиги проверок, тесты, сервис Compose для Playwright и make-цели. Детали — [research.md](research.md).

## Technical Context

**Language/Version**: PHP 8.5.13 (Laravel v13.42.0); TypeScript/Node ≥ 22.19 внутри образа Playwright

**Primary Dependencies** (новые, только dev): `larastan/larastan` 3.15.0 (+ `phpstan/phpstan` ^2.3.5),
`@playwright/test` 1.65.2, `lighthouse` 13.7.0

**Storage**: не меняется; тесты PHP — база `elitvid_testing`

**Testing**: PHPUnit 12 (есть), Playwright (новый), Lighthouse (новый)

**Target Platform**: машина разработчика, Docker Compose, стенд http://localhost:8080

**Project Type**: веб-приложение Laravel + Blade (один репозиторий)

**Performance Goals**: `make test-frontend` ≤ 5 минут на все страницы × 3 ширины (SC-001)

**Constraints**: без `composer update` и без обновления существующих npm-пакетов; без правок `app/`,
`resources/`, `routes/` (фича их только читает); известные проблемы — исключениями

**Scale/Scope**: ~21 публичная страница, 84 маршрута, ~6 make-целей

## Constitution Check

*GATE: Must pass before Phase 0 research. Re-check after Phase 1 design.*

| Принцип | Статус | Как соблюдается |
|---------|--------|-----------------|
| I. Слои бэкенда | ✅ | серверного кода фичи нет; тест реестра — только чтение маршрутов |
| II. Правила на бэкенде | ✅ | не затрагивается |
| III. Стек и зависимости | ✅ | только dev-зависимости, обоснованы в спеке (FR-011); версии PHP/Laravel и существующих пакетов не меняются; `composer require` одного пакета вместо `composer update` |
| IV. Доступ по ролям | ✅ | реестр документирует роли из `routes/web.php`, ничего не меняет |
| V. Тесты и самопроверка | ✅ | фича сама реализует принцип V; каждая проверка доказывается подложенной поломкой (quickstart §2) |
| VI. Режим детектива | ✅ | открытых вопросов нет; спорные значения (уровень PHPStan 6, допуск 5) записаны в research |
| VII. Документация | ✅ | `docs/routes.md`, правила `AGENTS.md`, `app/AGENTS.md`, `resources/views/AGENTS.md`, `docs/README.md` |
| VIII. Минимальность | ✅ | без своих фреймворков: штатные baseline PHPStan, `audit.ignore` Composer; единственный свой скрипт — фильтр `npm audit` (у npm нет ignore) |
| IX. Безопасность | ✅ | версии новых пакетов проверяются на advisories до установки; `make audit` в «готово» |

Нарушений нет — раздел Complexity Tracking не нужен.
**Пост-дизайн**: перепроверено после data-model/contracts — нарушений не появилось.

## Project Structure

### Documentation (this feature)

```text
specs/014-quality-checks/
├── plan.md
├── research.md
├── data-model.md
├── quickstart.md
├── contracts/commands.md
└── tasks.md             # /speckit-tasks
```

### Source Code (repository root)

```text
Makefile                        # + test, lint, audit, test-frontend, lighthouse, lighthouse-baseline
docker-compose.yml              # + сервис playwright (profile: tools)
composer.json                   # + require-dev larastan; config.audit.ignore с причинами
package.json / package-lock.json# + devDependencies @playwright/test, lighthouse (точные версии)
phpstan.neon, phpstan-baseline.neon
playwright.config.ts            # 3 проекта: 320 / 768 / 1440, baseURL http://web
.gitignore                      # + tests/visual/screenshots/, tests/visual/report/, test-results/
tests/
├── Feature/RouteRegistryTest.php
├── known-npm-advisories.json
└── visual/
    ├── pages.ts                # ключевые страницы (R3)
    ├── known-issues.ts         # исключения консоли и перекрытий (R4)
    ├── layout.spec.ts          # проверки FR-002, скриншоты FR-003
    ├── lighthouse.mjs          # оценка и сравнение с базовой линией (R5)
    └── lighthouse-baseline.json
scripts/
├── npm-audit.mjs               # фильтр npm audit по известным advisories
└── layout-check.js             # удаляется: логика переехала в layout.spec.ts
docs/routes.md                  # реестр маршрутов
AGENTS.md, app/AGENTS.md, resources/views/AGENTS.md, docs/README.md   # правила на make-цели
```

**Structure Decision**: один Laravel-репозиторий; браузерные проверки — в `tests/visual/` рядом с
PHPUnit (`tests/Feature`, `tests/Unit`), как `frontend/tests/visual/` в SevTech. Playwright и Lighthouse
работают в отдельном контейнере, чтобы не зависеть от Node на хосте и в контейнере PHP (Node 20).

## Порядок работ (для /speckit-tasks)

1. Проверка advisories для larastan 3.15.0, phpstan 2.x, @playwright/test 1.65.2, lighthouse 13.7.0.
2. US2 (P1): larastan + baseline → `make lint`; `audit.ignore` + `npm-audit.mjs` → `make audit`; `make test`.
3. US1 (P1): сервис Compose, Playwright, `pages.ts`, `known-issues.ts`, `layout.spec.ts` → `make test-frontend`.
4. US3 (P2): `docs/routes.md` + `RouteRegistryTest` (сначала тест — падает, затем реестр).
5. US4 (P3): `lighthouse.mjs`, базовая линия → `make lighthouse`.
6. Правила агента и документация (FR-013), удаление `scripts/layout-check.js`, quickstart целиком.
