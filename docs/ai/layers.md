# Слои бэкенда: Controller + Request → DTO → Service → Repository

Обязательная схема нового серверного кода (конституция, принцип I). Цель — чтобы
middle-разработчик за минуту понял, где что лежит и куда добавлять новое.
Схема и эталоны перенесены из SevTech и подогнаны под соглашения Elitvid.

```
HTTP-запрос (форма Blade, POST с @csrf)
   ▼
Request (Form Request)  — валидация входа, toData()
   ▼
Controller              — принимает Request, вызывает Service, отдаёт view / redirect
   ▼ DTO
Service                 — сценарий, правила предметной области
   ▼ DTO / простые типы
Repository              — только доступ к данным (Eloquent), транзакции записи
   ▼
MariaDB
```

## Правила слоёв
| Слой | Можно | Нельзя |
|------|-------|--------|
| **Request** | правила валидации, `authorize()`, `messages()` по-русски, `toData(): XxxData` из проверенных полей | бизнес-логика, запросы в БД (кроме правил `exists`/`unique`) |
| **Controller** | взять DTO из Request, вызвать один метод Service, вернуть `view()` / `redirect()`; JSON — только где экран его уже ждёт | бизнес-логика, Eloquent, `DB::`, валидация |
| **DTO** | `final readonly`, свойства через конструктор, простые типы и другие DTO | логика, обращение к БД, мутации |
| **Service** | сценарий и правила предметной области, вызов репозиториев и других сервисов | Eloquent напрямую, `Request`, `Auth`, HTTP-ответы |
| **Repository** | Eloquent и построение запросов, `DB::transaction` для нескольких записей | бизнес-правила, валидация, HTTP |

## Соглашения Elitvid
- Именование (как в существующем коде): `PlaceOrderRequest`, `CartController`, `App\DTO\PlaceOrderData`,
  `App\Services\CartService` (админка — `App\Services\Admin\…`), `App\Repositories\OrderRepository`
  (админка — `App\Repositories\Admin\…`).
- Repository — конкретный класс без интерфейса, методы экземпляра (не `static`), приходит в
  конструктор сервиса через DI Laravel. Интерфейсы не заводить без спеки.
- Один публичный метод сервиса = один сценарий (`add`, `place`, `page`, `csv` …).
  Внутреннего метода с одним вызывающим нет — шаг остаётся в методе, который его использует.
- Правило предметной области (доступен ли товар, можно ли заказать) считает Service,
  контроллер передаёт готовое значение во вьюху (`canOrder` в корзине).
- Доступ — middleware в `routes/web.php` (`role.access:…`, `deny.roles:viewer`), не в Request.
- Ожидаемая ошибка сценария → `\DomainException` с русским текстом; контроллер возвращает
  `back()->withErrors(...)`. Прочие ошибки — в общий обработчик Laravel.
- Тесты — feature HTTP по образцу `tests/Feature/CartOrderTest.php`: маршрут → результат в
  базе и на странице. Отдельный unit-тест — для Helper и нетривиальной логики сервиса.

## Повторяющийся код — в Helper, не в Trait
- Код, который повторяется в двух и более местах, выносится в `App\Helpers\<Что делает>Helper`:
  `final`-класс со `static`-методами. Trait'ы для этого не использовать.
- Helper — чистая функция: без БД, сети, Auth, Request и состояния. Нужна БД — это Service
  или метод Repository.
- Существующие `app/Helpers/` (`WebResponse`, `save_image.php`, методы экземпляра) этому не
  следуют и образцом не служат.

## Эталонные примеры
Абстрактная сущность `Entity`. Живые образцы в коде — `app/Http/Controllers/CartController.php`,
`app/Http/Requests/PlaceOrderRequest.php`, `app/DTO/PlaceOrderData.php`,
`app/Services/Admin/OrderService.php`, `app/Repositories/OrderRepository.php`.

| Слой | Файл |
|------|------|
| Controller | [examples/Controller.php](examples/Controller.php) |
| Request | [examples/Request.php](examples/Request.php) |
| DTO | [examples/Dto.php](examples/Dto.php) |
| Service | [examples/Service.php](examples/Service.php) |
| Repository | [examples/Repository.php](examples/Repository.php) |
| Helper | [examples/Helper.php](examples/Helper.php) |
