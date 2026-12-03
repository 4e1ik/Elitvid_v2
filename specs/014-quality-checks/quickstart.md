# Quickstart: проверка фичи 014

Предусловие: `docker compose up -d`, http://localhost:8080 отвечает 200, база `elitvid_testing` есть (`make test-db`).

## 1. Все команды проходят на текущем сайте (SC-002)
```bash
make test && make lint && make audit && make test-frontend && make lighthouse
```
Ожидается: каждая — код 0. В `tests/visual/screenshots/` — по 3 PNG на каждую ключевую страницу.

## 2. Поломки ловятся (SC-003) — каждую правку откатить после проверки
| Поломка | Команда | Ожидается |
|---------|---------|-----------|
| в `resources/views/elitvid/site/` на одну страницу добавить `<div style="width:2000px">` | `make test-frontend` | падение: страница, ширина, элемент |
| там же `<script>console.error('x')</script>` | `make test-frontend` | падение: новая ошибка консоли |
| там же `<img src="/nope.png" alt="">` | `make test-frontend` | падение: 404 `/nope.png` |
| в новом классе `app/` вызов несуществующего метода | `make lint` | падение: файл и строка |
| в `routes/web.php` маршрут без записи в `docs/routes.md` | `make test` | падение: метод и адрес |
| на главной картинка 5 МБ без размеров | `make lighthouse` | падение: страница, категория, было/стало |

## 3. Известные исключения не роняют (SC-004)
- Ошибка `burgerMenu.js` на главной — `make test-frontend` проходит; в `known-issues.ts` у неё есть причина.
- `make audit` проходит при 6 известных PHP- и 17 npm-advisories; у каждого — причина.

## 4. Стенд выключен
`docker compose stop web` → `make test-frontend` падает сразу одной строкой о недоступном стенде.
`docker compose start web` — вернуть.

## 5. Реестр маршрутов (SC-005)
`make test` зелёный ⇔ `docs/routes.md` совпадает с маршрутами приложения.
