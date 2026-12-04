# Tasks: Обновление Laravel ради закрытия уязвимостей

**Input**: `specs/015-laravel-13-43/` — plan.md, spec.md, research.md, quickstart.md
**Tests**: один новый тест-фиксация до обновления (research R3, конституция V).

**Организация**: US1 (уязвимости закрыты) и US2 (сайт работает как раньше) — обе P1. Все команды — из корня
при `docker compose up -d`. Обновлять только `laravel/framework`; `--with-all-dependencies` и
`composer update` без имени пакета — запрещены.

## Format: `[ID] [P?] [Story] Description`

---

## Phase 1: Setup

- [X] T001 Сверить `laravel/framework` 13.45.0 с GitHub Security Advisories (на 2026-12-03 — 0 записей, research R1); появились — стоп и вопрос владельцу
- [X] T002 Записать снимок «до» в `specs/015-laravel-13-43/research.md` (раздел «Снимок до»): версии всех пакетов из `docker exec -w /var/www/html php_elitvid composer show --locked --format=json` (копия в scratchpad), результаты `make test`, `make lint`, `make test-frontend` — все зелёные

---

## Phase 2: Foundational (тест-фиксация до обновления)

**⚠️ CRITICAL**: обновление (US1) не начинать, пока тест не зелёный на 13.42

- [X] T003 Создать `tests/Feature/FeedbackFormTest.php` по образцу `tests/Feature/CartOrderTest.php` (`RefreshDatabase`, `Mail::fake()`, `Http::fake` для `https://www.google.com/recaptcha/api/siteverify` → `{"success": true}`): (а) `POST /send_mail` с полями `name`, `email` (`test@example.com`), `country`, `phone`, `g-recaptcha-response` → ответ `success: true`, `FeedbackMail` отправлено на `el_vid@mail.ru`, запись в таблице `mails` с этим email; (б) `email` без `@` → ошибка валидации поля `email`, письма нет, записи нет; (в) неуспешная капча (`success: false`) → ошибка поля `g-recaptcha-response`. Формат `phone` и `country` взять из `app/Http/Requests/MailRequest.php` и формы на главной, не придумывать
- [X] T004 `make test` — весь набор зелёный на 13.42.0 вместе с `FeedbackFormTest`

**Checkpoint**: поведение формы заявки, корзины и заказа зафиксировано тестами

---

## Phase 3: User Story 1 — Уязвимости фреймворка закрыты (P1) 🎯 MVP

**Goal**: Laravel 13.45.0, проверка зависимостей проходит без 10 исключений.

**Independent Test**: `make audit` — код 0, в `composer.json` нет 10 PKSA от 2026-12-03.

- [X] T005 [US1] `docker exec -e XDEBUG_MODE=off -w /var/www/html php_elitvid composer update laravel/framework --with laravel/framework:13.45.0 --no-interaction` → `composer.lock`; ошибка разрешения зависимостей — стоп и вопрос владельцу (не расширять обновление)
- [X] T006 [US1] Сравнить `composer show --locked` с T002: изменился только `laravel/framework` (13.42.0 → 13.45.0); иначе — каждый пакет и причину в отчёт, без согласия владельца не продолжать. `composer.json` (`require`) не изменился
- [X] T007 [US1] Удалить из `composer.json` → `config.audit.ignore` 10 записей: PKSA-qvhs-ry2j-51w5, PKSA-zz6c-99qn-3hnd, PKSA-2jm5-zg8t-gmsk, PKSA-xggw-63vc-6cjz, PKSA-3x2y-3rbt-8qtd, PKSA-4zx3-v5y3-4kd2, PKSA-c3qv-pyjx-rn63, PKSA-zqv1-wb2k-m778, PKSA-6gnv-zb3x-x4nv, PKSA-nrwf-drgv-dtyn; форматирование файла не менять
- [X] T008 [US1] `make audit` — код 0. Если 13.45.0 закрывает и какие-то из 6 старых записей (`composer audit` перестанет их находить) — удалить и их, перечислить в отчёте (research R4)

**Checkpoint**: US1 готова — уязвимостей Laravel нет в аудите и в исключениях

---

## Phase 4: User Story 2 — Сайт и админка работают как раньше (P1)

**Goal**: после обновления все проверки и ручные сценарии проходят без новых исключений.

**Independent Test**: quickstart.md пп. 4–5.

- [X] T009 [US2] `make test` — зелёный (включая `FeedbackFormTest`, `CartOrderTest`, `RouteRegistryTest`). Падение → разбор; правка кода только для совместимости, с тестом, причина в research.md. Ужесточение валидации фреймворка не обходить — пример владельцу
- [X] T010 [US2] `make lint` — чисто; `phpstan-baseline.neon` не растёт (`git diff --stat phpstan-baseline.neon` пуст). Новые ошибки из-за типов 13.45 — разобрать, не добавлять в базовую линию без согласия владельца
- [X] T011 [P] [US2] `make test-frontend` — 63/63 без правок `tests/visual/known-issues.ts`; посмотреть скриншоты главной и корзины 320 и 1440 в `tests/visual/screenshots/`
- [X] T012 [P] [US2] `make lighthouse` — без ухудшений; `tests/visual/lighthouse-baseline.json` не перезаписывать
- [X] T013 [US2] Руками на http://localhost:8080 во встроенном браузере: заявка с главной → «спасибо» и запись в админке (капча на стенде не пропускает — так и записать, не обходить); товар в корзину → оформление → заказ в админке; вход в админку (`ADMIN_EMAIL`/`ADMIN_PASSWORD` из `.env`, значения не копировать) → разделы товаров, заявок, заказов. Тестовые заявку и заказ перечислить в отчёте

**Checkpoint**: US1 и US2 готовы

---

## Phase 5: Polish

- [X] T014 [P] `docs/ai/CONSTITUTION.md` — версия Laravel 13.45; `open-questions.md` — пункт про обновление Laravel закрыть (оставить строку только про не закрытое, если есть)
- [X] T015 Пройти `specs/015-laravel-13-43/quickstart.md` целиком; `scripts/check-docs.sh` — ok; пересобрать граф; отчёт владельцу: версии до/после, результаты каждой команды, ручные сценарии, что не проверено

---

## Dependencies & Execution Order

- T001–T002 → T003–T004 (тест зелёный на 13.42) → US1 (T005–T008) → US2 (T009–T013) → Polish.
- US2 проверяет результат US1 — отдельно от неё не выполняется.
- Параллельно: T011 ‖ T012 (разные проверки, после T009–T010); T014 — независим от T015 до финального прогона.

## Parallel Example

```text
После T010: make test-frontend (T011) ‖ make lighthouse (T012) — оба читают стенд, ничего не пишут
```

## Implementation Strategy

1. **MVP** — Setup + Foundational + US1: уязвимости закрыты, тесты зелёные.
2. **+US2** — полный набор проверок и ручные сценарии; только после этого фича «готово».
