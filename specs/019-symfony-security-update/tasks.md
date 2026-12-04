# Tasks: Обновление компонентов Symfony ради закрытия уязвимостей

**Input**: `specs/019-symfony-security-update/` — plan.md, spec.md
**Tests**: новых не нужно — поведение уже зафиксировано (`FeedbackFormTest`, `CartOrderTest`, `RouteRegistryTest`).
Все команды — из корня при `docker compose up -d`. `--with-all-dependencies` и `composer update` без списка пакетов запрещены.

## Phase 1: Setup

- [X] T001 Снимок «до»: `composer show --locked --format=json` в scratchpad; `make test` зелёный

## Phase 2: User Story 1 — Уязвимости закрыты (P1) 🎯 MVP

- [X] T002 [US1] `docker exec -e XDEBUG_MODE=off -w /var/www/html php_elitvid composer update symfony/http-kernel symfony/mailer symfony/routing symfony/http-foundation --with 'symfony/http-foundation:~8.1.12' --no-interaction`; ошибка разрешения — стоп и вопрос владельцу
- [X] T003 [US1] Сравнить `composer show --locked` с T001: изменились только 4 пакета из plan.md, `composer.json` `require` не изменился
- [X] T004 [US1] Удалить из `composer.json` → `config.audit.ignore` 5 записей: PKSA-k1tg-4k6j-w4xf, PKSA-vqxj-j8fm-1q3k, PKSA-9r8k-3vgs-8f3v, PKSA-pbtx-4qgh-mmkh, PKSA-2vy6-qchn-f13r (ключ `ignore` пустеет — удалить блок `audit` целиком, если он больше ничего не содержит)
- [X] T005 [US1] `make audit` — код 0, уязвимостей не найдено

## Phase 3: User Story 2 — Сайт работает как раньше (P1)

- [X] T006 [US2] `make test` — зелёный
- [X] T007 [US2] `make lint` — чисто; `phpstan-baseline.neon` не изменился
- [X] T008 [US2] `make test-frontend` — зелёный без правок `tests/visual/known-issues.ts`
- [X] T009 [US2] Смоук на http://localhost:8080: главная, страница товара, корзина открываются (HTTP 200)

## Phase 4: Polish

- [X] T010 `open-questions.md` — пункт «Безопасность зависимостей» убрать; `scripts/check-docs.sh` ok; граф пересобрать; отчёт владельцу

## Dependencies

T001 → T002–T005 → T006–T009 → T010.
