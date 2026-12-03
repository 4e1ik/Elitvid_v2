# Data Model: Автоматические проверки качества

Базы данных фича не меняет. «Сущности» — файлы конфигурации проверок в репозитории.

## Ключевая страница — `tests/visual/pages.ts`
| Поле | Тип | Правило |
|------|-----|---------|
| `path` | строка | адрес от корня сайта, отдаёт 200 без редиректа |
| `name` | строка | короткое имя для отчёта и файла скриншота |
| `from` | строка, необяз. | страница-список, с которой берётся первая ссылка (статья блога, урна) |
| `lighthouse` | булево | входит ли в оценку качества (R5) |
| `freezeTimers` | булево | страница сама уходит по таймеру — таймеры останавливаются |

## Известное исключение
- **Консоль / перекрытие / за краем** — `tests/visual/known-issues.ts` (`knownConsoleErrors`, `knownOverlaps`, `knownOutOfViewport`): `page` (путь или `*`), `match` (подстрока
  текста ошибки или селектор), `reason` (обязательно), `question` (ссылка на пункт `open-questions.md`).
- **PHP-уязвимость** — `composer.json` → `config.audit.ignore`: `{ "<advisory-id>": "<причина>" }`.
- **npm-уязвимость** — `tests/known-npm-advisories.json`: `[{ "id", "package", "reason" }]`.
Правило: исключение без `reason` — ошибка конфигурации, проверка падает.

## Базовые линии
- **PHPStan** — `phpstan-baseline.neon`, генерируется `phpstan analyse --generate-baseline`, руками не
  правится; уменьшается при исправлении старого кода, растёт — никогда.
- **Lighthouse** — `tests/visual/lighthouse-baseline.json`: `{ "<path>": { "<preset>": { "performance",
  "seo", "accessibility", "best-practices" } } }`, значения 0–100. Пишется `make lighthouse-baseline`.

## Запись реестра маршрутов — `docs/routes.md`
| Поле | Пример |
|------|--------|
| Метод | `GET`, `POST`, `PUT`, `DELETE` (несколько — через `|`) |
| Адрес | `/napravleniya/urny` (с параметрами в `{}` как в `route:list`) |
| Имя | `urns` или `—` |
| Обработчик | `Контроллер@метод` или «замыкание» |
| Доступ | `все`, `auth`, роли из `role.access` / `deny.roles` |
Ключ сверки с приложением — пара «метод + адрес».
