# Quickstart: проверка фичи 015

Предусловие: `docker compose up -d`, стенд http://localhost:8080 отвечает.

1. Версия: `docker exec -w /var/www/html php_elitvid composer show laravel/framework | grep versions` → `v13.45.0`.
2. Объём: `git diff composer.lock` — меняется только блок `laravel/framework` (и `content-hash`).
3. Аудит: `make audit` — код 0; в `composer.json` нет 10 PKSA от 2026-12-03.
4. Проверки: `make test && make lint && make test-frontend && make lighthouse` — каждая код 0, без новых
   исключений в `tests/visual/known-issues.ts` и без роста `phpstan-baseline.neon`.
5. Руками на http://localhost:8080:
   - заявка с главной (имя, телефон, email) → «спасибо», заявка видна в админке;
   - товар в корзину → оформление → заказ виден в админке;
   - вход в админку (`ADMIN_EMAIL`/`ADMIN_PASSWORD` из `.env`) → разделы товаров, заявок, заказов открываются.
6. Тестовые заявку и заказ после проверки — оставить или удалить по решению владельца (база локальная).
