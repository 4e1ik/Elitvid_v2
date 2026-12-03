# Research: Автоматические проверки качества

Факты сняты 2026-12-03 на локальном стенде (PHP 8.5.13, Laravel v13.42.0, Composer 2.11.2,
Node в контейнере PHP — 20, на хосте — 25).

## R1. Статический анализ
- **Decision**: `larastan/larastan` **v3.15.0** (тянет `phpstan/phpstan` ^2.3.5) как dev-зависимость;
  `phpstan.neon` с `level: 6`, `paths: [app, routes]`, базовая линия `phpstan-baseline.neon`.
- **Rationale**: v3.15.0 — последняя стабильная, требует `php ^8.2` и `illuminate/* ^13` — совместима
  с установленными PHP 8.5 и Laravel 13.42 без обновления существующих пакетов. Ветка 4.x — dev.
  Уровень 6 проверяет типы нового кода; уровни 8–9 у Eloquent-легаси дают тысячи записей базовой
  линии без пользы. С базовой линией старый код не правится (FR-005).
- **Установка**: `composer require --dev larastan/larastan:3.15.0` в контейнере — добавляет только новые
  пакеты; после установки сверить, что версии существующих пакетов в `composer.lock` не изменились.
  Перед установкой — проверка версий larastan и phpstan на GitHub Security Advisories (конституция IX).
- **Alternatives**: чистый PHPStan без Larastan — не понимает фасады и Eloquent, шум; Psalm — нет в
  образце SevTech, другой формат базовой линии.

## R2. Проверки вёрстки
- **Decision**: `@playwright/test` **1.65.2** (точная версия), отдельный сервис `playwright` в
  `docker-compose.yml` (профиль `tools`, образ `mcr.microsoft.com/playwright:v1.65.2-noble`),
  тесты в `tests/visual/`, `baseURL` — `http://web` (nginx внутри сети Compose).
- **Rationale**: как в SevTech; браузеры уже в образе, хостовый Node и контейнер PHP (Node 20) не нужны.
  Логика проверок переносится из `scripts/layout-check.js` (проверена на главной 320/768/1440).
- **Alternatives**: Playwright на хосте — зависит от версии Node и установленных браузеров у
  разработчика; Laravel Dusk — тянет ChromeDriver, нет 404/консоли из коробки.

## R3. Список ключевых страниц
- **Decision**: все публичные GET-маршруты без параметров и без редиректа:
  `/`, `/napravleniya`, `/napravleniya/skami` и `lines`, `solo`, `stones`, `verona`,
  `/napravleniya/kashpo`, `kruglye`, `kvadratnye-i-pryamougolnye`, `/napravleniya/sbornye-klumby`,
  `/napravleniya/urny`, `/napravleniya/bollardy-ograzhdeniya`, `/dekorativnye-elementy-polistouna`,
  `/blog`, `/cart`, `/thank_you`; плюс по одной странице каждого шаблона с параметром — статья блога
  (`blog/post/{slug}`), урна (`urny/{slug}`), кашпо и скамья (`{collection}/{slug}`). Их адрес — первая
  ссылка со страницы-списка, а не хардкод: в локальной базе слаги могут отличаться.
- **Rationale**: снято `route:list`. `street-furniture`, `kvadratnye`, `pryamougolnye` — 301 (спеки 006,
  012), проверяются конечные страницы. `login`, `admin/*`, `sitemap.xml`, `api/*` — не вёрстка сайта.
- Список задаётся в одном файле `tests/visual/pages.ts` (FR-004).

## R4. Известные исключения
- **Decision**: `tests/visual/known-issues.ts` — ошибки консоли (страница + текст + причина),
  допустимые перекрытия; ошибки внешних ресурсов (reCAPTCHA, Метрика, Google Fonts) игнорируются
  по домену. PHP-уязвимости — штатный `config.audit.ignore` в `composer.json` с причиной
  (Composer ≥ 2.6). npm — `scripts/npm-audit.mjs`: читает `npm audit --json`, падает только на
  advisories, которых нет в `tests/known-npm-advisories.json`.
- **Rationale**: сейчас `composer audit` — 6 advisories (laravel/framework, symfony/*), `npm audit` —
  17 (1 low, 5 moderate, 11 high) в неиспользуемом скелете Breeze/Vite. Чинить — не в этой фиче (FR-012).

## R5. Оценка страниц
- **Decision**: `lighthouse` **13.7.0** (Node ≥ 22.19 — есть в образе Playwright), запуск из того же
  сервиса `playwright` с Chromium из образа, категории performance / seo / accessibility /
  best-practices, preset desktop и mobile. Подмножество страниц: главная, направления, скамьи,
  кашпо, урны, клумбы, блог, корзина. Базовая линия `tests/visual/lighthouse-baseline.json`;
  допуск — 5 пунктов; страница без записи в базовой линии — порог 95.
- **Rationale**: локальный стенд без прод-кэша даёт шумные оценки скорости — допуск гасит шум (SC-003).
  `@lhci/cli` избыточен (сервер отчётов не нужен).

## R6. Реестр маршрутов
- **Decision**: `docs/routes.md` — таблица «метод | адрес | имя | назначение | доступ»;
  `tests/Feature/RouteRegistryTest.php` сравнивает пары «метод + адрес» из таблицы с маршрутами
  приложения, у которых действие — замыкание из `routes/` или контроллер `App\…`. Маршруты пакетов
  (Horizon, Sanctum, `storage/{path}`) исключаются тем же правилом.
- **Rationale**: как в SevTech; сейчас 84 маршрута без пакетов.

## R7. Make-цели
- **Decision**: `test`, `lint`, `audit`, `test-frontend`, `lighthouse`, `lighthouse-baseline` — все
  неинтерактивные (`docker exec -w /var/www/html php_elitvid …` и `docker compose run --rm playwright …`).
  `make app` остаётся интерактивным входом.

## Проверка уязвимостей (T001, 2026-12-03)
GitHub Security Advisories (`api.github.com/advisories?affects=…`): `lighthouse@13.7.0`, `@playwright/test@1.65.2`,
`playwright@1.65.2`, `larastan/larastan@3.15.0`, `phpstan/phpstan@2.3.5` — 0 advisories. Единственная запись по
`playwright` (GHSA-7mvr-c777-76hp) касается версий `< 1.55.1`. Транзитивные зависимости проверяет `make audit`
после установки. Образ `mcr.microsoft.com/playwright:v1.65.2-noble` сканером образов не проверялся.

## Уточнения при реализации (2026-12-03)
- Сайт отдаёт абсолютные адреса `http://localhost:8080`, поэтому `baseURL` — `http://localhost:8080`, а
  Chromium резолвит его в `web:80` (`--host-resolver-rules`); `page.route` с подменой адреса ломал шрифты (CORS).
  Подробно — `docs/ai/decisions/0001-proverki-v-konteinere-playwright.md`.
- Шум Lighthouse на mobile (скорость) у одного прогона — до 5 пунктов: берётся медиана 3 прогонов.
- `/thank_you` сама уходит на главную через 3 с — для неё таймеры страницы останавливаются (`freezeTimers`).
- npm при установке поднял транзитивные `debug` 4.3.4→4.4.3 и `ms` 2.1.2→2.1.3 (нужны lighthouse);
  прямые зависимости не изменились, `npm audit` — те же 17 пакетов.
