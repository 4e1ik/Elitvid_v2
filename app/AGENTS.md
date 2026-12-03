# app/AGENTS.md — бэкенд Laravel

Читай, когда задача касается серверного кода (`app/`, `routes/`, `database/`, `config/`, `tests/`).
Общие правила — [../AGENTS.md](../AGENTS.md). Фронт — [../resources/views/AGENTS.md](../resources/views/AGENTS.md).

## Карта
- `Http/Controllers` (админка — `Http/Controllers/Admin`), `Http/Requests` — Form Request, `DTO/`,
  `Services` (`Services/Admin`), `Repositories` (`Repositories/Admin`), `Models/`, `Enums/`,
  `Http/Middleware/`, `Helpers/`.
- `routes/web.php` — все HTTP-входы сайта и админки. `database/` — миграции.
  `config/pages.php` — ключи фиксированных страниц. `tests/` — PHPUnit.

## Архитектура
- Новый серверный код фичи: Controller → Request → DTO → Service → Repository, в этом порядке.
  Правила слоёв и эталоны — `docs/ai/layers.md`.
- Controller принимает запрос и вызывает сервис с DTO. Данные собирает Form Request через `toData()`.
  Образец — `app/Http/Controllers/CartController.php`.
- Валидация — в Form Request (`app/Http/Requests`). Контроллер её не пишет.
- DTO несёт данные и не содержит логики. Образец — `app/DTO/PlaceOrderData.php`.
- Service принимает DTO и выполняет сценарий. К базе и моделям напрямую не обращается.
  Образец — `app/Services/Admin/OrderService.php`.
- Repository — единственный слой запросов. Образец — `app/Repositories/OrderRepository.php`.
- Существующий код, который обходит слои (например, `CartService::lines()` читает `Product`
  напрямую, `app/Helpers`), в новый код как образец не копировать.
- Публичный сайт и админка отдают Blade. JSON — только там, где экран его уже ждёт
  (как `cart.add` при `expectsJson()`).
- Правило предметной области живёт на бэкенде. Вьюха его вторым источником истины не заводит.

## Жёсткие инварианты
- Маршрут, имя маршрута и payload подтверждать в `routes/web.php`, контроллере и Blade. Не выдумывать.
- Версии PHP 8.5, Laravel 13 и уже стоящих библиотек не менять. `composer update` не запускать:
  `composer.lock` зафиксирован под PHP 8.5 (образ `docker/php/Dockerfile`). Новую библиотеку ставить
  только если без неё задачу не сделать, и в версии, которая стыкуется с PHP 8.5.
- В Service и Repository не заводить внутренний метод с одним вызывающим. Такой шаг остаётся в
  методе, который его использует.
- Роли — `App\Enums\UserRole`: `admin`, `manager`, `viewer`. Доступ задаётся в `routes/web.php`:
  `role.access:<роли>` (разрешить) и `deny.roles:<роли>` (запретить). Пишущие маршруты закрыты для
  `viewer` через `deny.roles:viewer`, удаление — `role.access:admin`. Меню админки по роли —
  `resources/views/layouts/elitvid/admin/admin.blade.php`; скрытая кнопка не заменяет middleware.
- Код, миграции, конфиги и базу менять только по активной спеке в `specs/`.
- Дампы `cr48940_elitvid*.sql` не править. `make init` и `make db-import` перезаливают
  `elitvid_db`: без прямой просьбы не запускать.

## Тесты (PHPUnit)
- Сначала тест, потом код: новая функция, маршрут, правило — сначала падающий feature-тест по образцу
  `tests/Feature/CartOrderTest.php`, затем код, затем зелёный тест. Helper — unit-тест в `tests/Unit/` (папка `Helpers`).
- Тесты безопасности к каждой фиче, что принимает ввод или пишет данные: роль без прав (`viewer`,
  гость) получает отказ, опасный ввод (HTML, слишком длинные строки, чужие id) не проходит,
  загрузка файла отклоняет не-картинку и слишком большой файл.
- Чужие тесты не менять без причины, записанной в спеке. Красный набор — задача не сделана.

## Проверка перед «готово»
Без отдельного разрешения, после каждой итерации правок:
1. `make test` — весь набор PHPUnit зелёный (в нём и сверка реестра маршрутов `docs/routes.md`).
   Тесты идут в отдельную базу `elitvid_testing` (`phpunit.xml`), `elitvid_db` не трогают.
   Базы нет — `make test-db`. Один тест — `docker exec -w /var/www/html php_elitvid ./vendor/bin/phpunit --filter <имя>`.
2. `make lint` — Pint по изменённым файлам и PHPStan (уровень 6) чистые. Старые ошибки лежат в
   `phpstan-baseline.neon`: старый код не трогать, базовую линию руками не править и не наращивать.
3. `make audit` — `composer audit` и `npm audit` без новых уязвимостей. Известные — `config.audit.ignore`
   в `composer.json` и `tests/known-npm-advisories.json`, у каждой причина; сообщить владельцу,
   обновление — отдельной задачей с его согласия (`composer update` без согласия запрещён).
   Перед установкой любой библиотеки проверить её версию на известные уязвимости в интернете
   (GitHub Security Advisories, страница пакета) и ставить версию без них.
4. Сайт и админка на http://localhost:8080 — сценарий задачи руками; есть `quickstart.md` у спеки —
   пройти его. Затронута вёрстка — самопроверка из `resources/views/AGENTS.md`.
Контейнеры не запущены — `docker compose up -d` (не `make init`: он перезаливает базу).

## После изменений
- Маршрут, контроллер, сервис или модуль добавлен или изменён → `docs/ai/SERVICE_MAP.md`;
  маршрут — ещё строка в реестре `docs/routes.md` (иначе `make test` красный).
- Модель, таблица, роль или стек → `docs/ai/CONSTITUTION.md`.
- Поведение, которое видит человек на сайте или в админке → нужный файл `docs/human/`
  (индекс — `docs/README.md`).
- Значимое решение → `docs/ai/decisions/NNNN-<суть>.md`.
- Затем `scripts/check-docs.sh` и пересборка графа ([../AGENTS.md](../AGENTS.md), «Граф»).
