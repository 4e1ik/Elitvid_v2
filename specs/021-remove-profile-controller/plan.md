# Implementation Plan: Удалить мёртвый ProfileController

**Branch**: `main` | **Date**: 2026-12-04 | **Spec**: [spec.md](spec.md)

## Summary

1. Удалить `app/Http/Controllers/Admin/Auth/ProfileController.php` и `app/Http/Requests/ProfileUpdateRequest.php`
   (ею пользуется только контроллер).
2. `phpstan.neon`: убрать `excludePaths` с комментарием. `phpstan-baseline.neon`: убрать одну запись про
   `ProfileUpdateRequest::rules()` — иначе phpstan сообщит о несработавшем игноре.
3. JSX-заготовку Breeze (`resources/js`) и `HandleInertiaRequests` не трогать — соседнее, контроллер не вызывают.

## Technical Context

**Testing**: проверка сначала — убрать исключение из `phpstan.neon` и увидеть красный `make lint` (фатальная
ошибка типа в контроллере), затем удалить файлы — зелёный. Плюс `make test`, `make audit`, вход в админку в браузере.
Вёрстка не затронута — `make test-frontend` и `make lighthouse` не нужны.

## Constitution Check

| Принцип | Статус | Как соблюдается |
|---------|--------|-----------------|
| V. Тесты и самопроверка | ✅ | phpstan красный → зелёный; `make test`; ручной вход в админку |
| VIII. Минимальность | ✅ | только удаление и две правки конфигов анализа |

Остальные принципы не затрагиваются.

## Project Structure

```text
app/Http/Controllers/Admin/Auth/ProfileController.php   # − файл
app/Http/Requests/ProfileUpdateRequest.php              # − файл
phpstan.neon                                            # − excludePaths
phpstan-baseline.neon                                   # − 1 запись
```

## Итог реализации (2026-12-04)

- До правки без исключения `make lint` красный: 4 ошибки в `ProfileController` (3 × `unionType.mixed`). После — `No errors`.
- `make test` 76/76, `make audit` без новых, `check-docs` ok, граф собран с `7674609`.
- Браузер, http://localhost:8080, роль «Администратор» (вход — владелец): главная админки и 18 GET-страниц
  разделов (кашпо, урны, растения, цветы, скамейки, контент, статические страницы, блог, письма, заказы,
  пользователи и формы создания) — 200; `/profile` и `/admin/profile` — 404, как и до правки (маршрутов не было).
