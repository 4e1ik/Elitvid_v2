---
description: "Задачи фичи 014: автоматические проверки качества"
---

# Tasks: Автоматические проверки качества

**Input**: `specs/014-quality-checks/` — plan.md, spec.md, research.md, data-model.md, contracts/commands.md, quickstart.md

**Tests**: фича сама — набор проверок. По конституции (V) каждая проверка сначала доказывается
падением на подложенной поломке, затем — прохождением на текущем сайте (quickstart §2).

**Организация**: по пользовательским историям; US1 и US2 — P1, US3 — P2, US4 — P3.
Все команды — из корня репозитория при `docker compose up -d`. `composer update` — запрещён.

## Format: `[ID] [P?] [Story] Description`

- **[P]**: можно параллельно (разные файлы, нет зависимостей от незавершённых задач)
- **[Story]**: история из spec.md (US1–US4)

---

## Phase 1: Setup

**Purpose**: проверить новые зависимости и подготовить общие файлы

- [X] T001 Проверить на известные уязвимости (GitHub Security Advisories, страница пакета) версии `larastan/larastan` 3.15.0, `phpstan/phpstan` 2.x (последняя ^2.3.5), `@playwright/test` 1.65.2, `lighthouse` 13.7.0 и образ `mcr.microsoft.com/playwright:v1.65.2-noble`; результат записать в `specs/014-quality-checks/research.md` (раздел «Проверка уязвимостей»). Есть уязвимость без исправленной версии — стоп и вопрос владельцу
- [X] T002 [P] Добавить в `.gitignore` строки `/tests/visual/screenshots/`, `/tests/visual/report/`, `/test-results/`, `/playwright-report/`
- [X] T003 [P] Добавить в `Makefile` переменные `APP = docker exec -w /var/www/html php_elitvid` и `PW = docker compose run --rm playwright`, обновить `.PHONY` (цели добавляются в задачах историй)

---

## Phase 2: Foundational

**Purpose**: общее для US1 и US4 — контейнер браузера и проверка доступности стенда

**⚠️ CRITICAL**: US1 и US4 не начинать до конца фазы

- [X] T004 Добавить в `docker-compose.yml` сервис `playwright`: образ `mcr.microsoft.com/playwright:v1.65.2-noble`, `profiles: [tools]`, `working_dir: /var/www/html`, том `./:/var/www/html`, `depends_on: [web]`, сеть по умолчанию (стенд доступен как `http://web`)
- [X] T005 Установить в контейнере `playwright` точные dev-версии: `npm install -D --save-exact @playwright/test@1.65.2 lighthouse@13.7.0` → `package.json`, `package-lock.json`; убедиться (`git diff package.json`), что версии существующих пакетов не изменились
- [X] T006 Создать `playwright.config.ts`: `testDir: 'tests/visual'`, `baseURL: process.env.SITE_URL ?? 'http://web'`, `reporter: [['list'], ['html', { outputFolder: 'tests/visual/report', open: 'never' }]]`, проекты `mobile-320` (320×800), `tablet-768` (768×1024), `desktop-1440` (1440×900); `globalSetup`, который одним запросом проверяет стенд и при ошибке бросает «стенд http://localhost:8080 не отвечает»
- [X] T007 Создать `tests/visual/pages.ts` — список ключевых страниц по data-model («`path` — адрес от корня сайта, отдаёт 200 без редиректа»; `name`; `from` — страница-список для первой ссылки; `lighthouse` — булево): 17 путей из research R3 + 4 страницы с параметром через `from` (`/blog` → `blog/post/`, `/napravleniya/urny` → `urny/`, `/napravleniya/kashpo` → карточка кашпо, `/napravleniya/skami` → карточка скамьи); `lighthouse: true` у главной, направлений, скамей, кашпо, урн, клумб, блога, корзины

**Checkpoint**: `docker compose run --rm playwright npx playwright --version` печатает 1.65.2

---

## Phase 3: User Story 1 — Проверка вёрстки одной командой (P1) 🎯 MVP

**Goal**: `make test-frontend` проверяет все ключевые страницы на 320/768/1440 и сохраняет скриншоты.

**Independent Test**: на текущем сайте проходит; элемент `width:2000px` на одной странице роняет её с указанием страницы, ширины, элемента.

- [X] T008 [US1] Создать `tests/visual/known-issues.ts` по data-model: записи `{ page, match, reason, question }`, `reason` обязателен (проверка падает на записи без причины); первая запись — ошибка `burgerMenu.js` на `/` (причина и ссылка на `open-questions.md`); список внешних доменов, ошибки которых не учитываются (google.com/recaptcha, gstatic.com, mc.yandex.ru, fonts.googleapis.com, fonts.gstatic.com)
- [X] T009 [US1] Создать `tests/visual/layout.spec.ts`: для каждой страницы из `pages.ts` (адрес `from`-страниц — первая подходящая ссылка со списка) открыть страницу, проверить ответ 200; собрать ошибки консоли и ответы ≥ 400 на ресурсы своего хоста; перенести проверки из `scripts/layout-check.js` (горизонтальная прокрутка, элементы за краем кроме fixed/sticky и обрезанных контейнером, пересечение соседних блоков `body > header`, `main > section`, `main > div`, `body > section`, `body > footer`) с отключёнными анимациями (`reducedMotion: 'reduce'`); полноразмерный скриншот в `tests/visual/screenshots/<name>-<width>.png`; сообщение об ошибке — страница, ширина, элементы
- [X] T010 [US1] Добавить цель `test-frontend` в `Makefile`: `$(PW) npx playwright test`
- [X] T011 [US1] Проверка падением (quickstart §2): временно добавить в одну Blade-страницу `<div style="width:2000px">`, `<script>console.error('x')</script>`, `<img src="/nope.png" alt="">` — по одной; `make test-frontend` падает с правильным сообщением на каждой; правки откатить, `git diff resources/` пуст
- [X] T012 [US1] `make test-frontend` на текущем сайте — код 0, 21 страница × 3 ширины, скриншоты на месте; открыть и посмотреть скриншоты 320 и 1440 главной и корзины; найденные новые расхождения сайта — в `open-questions.md`, не чинить
- [X] T013 [US1] Проверка недоступного стенда: `docker compose stop web` → `make test-frontend` падает одной строкой; `docker compose start web`

**Checkpoint**: US1 работает отдельно

---

## Phase 4: User Story 2 — Единые команды проверки бэкенда (P1)

**Goal**: `make test`, `make lint`, `make audit` дают итог «прошло / не прошло»; анализ и аудит ловят только новое.

**Independent Test**: все три команды проходят на текущем коде; вызов несуществующего метода в новом файле роняет `make lint`.

- [X] T014 [P] [US2] Добавить цель `test` в `Makefile`: `$(APP) ./vendor/bin/phpunit`
- [X] T015 [US2] В контейнере PHP: `composer require --dev larastan/larastan:3.15.0` → `composer.json`, `composer.lock`; сверить `composer.lock` до/после — изменились только новые пакеты (larastan, phpstan, iamcal/sql-parser и их зависимости). Иначе — откатить и стоп
- [X] T016 [US2] Создать `phpstan.neon`: `includes: [vendor/larastan/larastan/extension.neon, phpstan-baseline.neon]`, `paths: [app, routes]`, `level: 6`; сгенерировать `phpstan-baseline.neon` командой `vendor/bin/phpstan analyse --generate-baseline --memory-limit=1G`
- [X] T017 [US2] Добавить цель `lint` в `Makefile`: `$(APP) ./vendor/bin/pint --test --dirty` и `$(APP) ./vendor/bin/phpstan analyse --no-progress --memory-limit=1G`
- [X] T018 [US2] Проверка падением: временный файл в `app/` с вызовом несуществующего метода → `make lint` падает с файлом и строкой; файл удалить; `make lint` — код 0
- [X] T019 [US2] В `composer.json` → `config.audit.ignore` записать 6 текущих advisories (`composer audit --format=json`) в виде `{ "<id>": "<причина: обновление пакетов — отдельной задачей с согласия владельца, см. open-questions.md>" }`
- [X] T020 [P] [US2] Создать `tests/known-npm-advisories.json` по data-model (`[{ "id", "package", "reason" }]`) из текущего `npm audit --json` (17 записей, причина — неиспользуемый скелет Breeze/Vite) и `scripts/npm-audit.mjs`: запускает `npm audit --json`, печатает и падает только на advisories, которых нет в списке, и на записях без `reason`
- [X] T021 [US2] Добавить цель `audit` в `Makefile`: `$(APP) composer audit` и `$(PW) node scripts/npm-audit.mjs`; `make audit` — код 0
- [X] T022 [US2] `make test` — зелёный (34+ тестов)

**Checkpoint**: US1 и US2 работают независимо

---

## Phase 5: User Story 3 — Реестр маршрутов (P2)

**Goal**: `docs/routes.md` совпадает с маршрутами приложения, расхождение роняет `make test`.

**Independent Test**: маршрут без записи — тест падает с методом и адресом.

- [X] T023 [US3] Сначала тест: `tests/Feature/RouteRegistryTest.php` — читает таблицу `docs/routes.md` (ключ «метод + адрес», метод `GET|HEAD` считается как `GET`), берёт маршруты приложения, у которых действие — замыкание или контроллер `App\…` (пакеты Horizon, Sanctum, `storage/{path}` исключаются), падает со списком «нет в реестре» и «лишние в реестре»; запустить — падает (реестра нет)
- [X] T024 [US3] Создать `docs/routes.md` по data-model (колонки «Метод | Адрес | Имя | Назначение | Доступ»): все маршруты из `php artisan route:list --except-vendor`, доступ — по `auth`, `role.access`, `deny.roles` из `routes/web.php`; файл > 150 строк — разбить на `docs/routes/public.md` и `docs/routes/admin.md`, `docs/routes.md` — индекс, тест читает все файлы
- [X] T025 [US3] `make test` — `RouteRegistryTest` зелёный; проверка падением: временный маршрут в `routes/web.php` → тест называет его; откатить

---

## Phase 6: User Story 4 — Оценка качества страниц (P3)

**Goal**: `make lighthouse` ловит ухудшение оценок относительно базовой линии; новая страница — порог 95.

**Independent Test**: повторный запуск без изменений проходит; тяжёлая картинка на главной роняет проверку.

- [X] T026 [US4] Создать `tests/visual/lighthouse.mjs`: для страниц `lighthouse: true` из `pages.ts` запустить Lighthouse (Chromium из образа Playwright, категории performance, seo, accessibility, best-practices; пресеты mobile и desktop); режим `--baseline` пишет `tests/visual/lighthouse-baseline.json` в формате data-model; обычный режим падает, если категория ниже базовой линии больше чем на 5 или страница без базовой линии ниже 95; сообщение — страница, пресет, категория, было/стало
- [X] T027 [US4] Добавить цели `lighthouse` (`$(PW) node tests/visual/lighthouse.mjs`) и `lighthouse-baseline` (`… --baseline`) в `Makefile`; записать базовую линию `make lighthouse-baseline`; `make lighthouse` дважды подряд — код 0 (если шум > 5 — поднять число прогонов и брать медиану, записать в research.md)
- [X] T028 [US4] Проверка падением: временно на главной картинка ≥ 5 МБ без `width/height` → `make lighthouse` падает; откатить

---

## Phase 7: Polish & Cross-Cutting

- [X] T029 Удалить `scripts/layout-check.js`; в `resources/views/AGENTS.md` шаги 3–4 самопроверки заменить на `make test-frontend` (скриншоты смотреть в `tests/visual/screenshots/`), исключения — `tests/visual/known-issues.ts`
- [X] T030 [P] В `app/AGENTS.md` «Проверка перед готово» заменить длинные команды на `make test`, `make lint`, `make audit`; известные уязвимости — `config.audit.ignore` и `tests/known-npm-advisories.json`; «После изменений»: маршрут → `docs/routes.md`
- [X] T031 [P] В `AGENTS.md` обновить карту (`tests/visual/`, `docs/routes.md`), «Определение готово» — через make-цели; в `docs/README.md` добавить строку про `routes.md`; в конституции `.specify/memory/constitution.md` заменить упоминание `scripts/layout-check.js` на `make test-frontend` (PATCH → 1.1.1)
- [X] T032 Пройти `specs/014-quality-checks/quickstart.md` целиком; `scripts/check-docs.sh` — ok; пересобрать граф; отчёт владельцу с результатами каждой команды

---

## Dependencies & Execution Order

- **Setup (T001–T003)** → **Foundational (T004–T007)** → US1 и US4.
- **US2 (T014–T022)** зависит только от Setup (T001, T003) — можно параллельно с Foundational/US1.
- **US3 (T023–T025)** зависит от T014 (`make test`).
- **US4 (T026–T028)** зависит от Foundational; базовая линия — после того как US1 подтвердил, что страницы открываются.
- **Polish (T029–T032)** — после всех историй.

## Parallel Example

```text
После T003: T014 (make test) ‖ T004 (сервис playwright)
В US2: T019 (composer audit.ignore) ‖ T020 (npm-advisories + скрипт)
В Polish: T030 ‖ T031
```

## Implementation Strategy

1. **MVP** — Setup + Foundational + US1: `make test-frontend` заменяет ручную самопроверку вёрстки для задач корзины, «Растений», «Цветов».
2. **+US2** — `make test / lint / audit`.
3. **+US3** — реестр маршрутов.
4. **+US4** — Lighthouse.
После каждой истории — её Independent Test и остановка с отчётом.
