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

## Проверка перед «готово»
- Из контейнера PHP (`make app`) запустить `./vendor/bin/phpunit` (весь набор или `--filter <имя>`).
  Запускать только с разрешения владельца. Тесты: `tests/Feature/CartOrderTest.php` (корзина и
  заказы), `tests/Feature/Auth/AuthenticationTest.php` (вход и выход) и тесты страниц в `tests/Feature/`.
  `phpunit.xml` направляет тесты в отдельную базу `elitvid_testing`, `elitvid_db` они не трогают.
  Базу создаёт `make test-db` (и `make init`).
- Если у спеки есть `quickstart.md`, пройти его сценарий на http://localhost:8080.

## После изменений
- Маршрут, контроллер, сервис или модуль добавлен или изменён → `docs/ai/SERVICE_MAP.md`.
- Модель, таблица, роль или стек → `docs/ai/CONSTITUTION.md`.
- Поведение, которое видит человек на сайте или в админке → нужный файл `docs/human/`
  (индекс — `docs/README.md`).
- Значимое решение → `docs/ai/decisions/NNNN-<суть>.md`.
- Затем `scripts/check-docs.sh` и пересборка графа ([../AGENTS.md](../AGENTS.md), «Граф»).
