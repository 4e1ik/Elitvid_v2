# Quickstart: проверка спеки 033

1. `docker exec -e XDEBUG_MODE=off -w /var/www/html php_elitvid ./vendor/bin/phpunit --filter FontPreloadTest` — зелёный.
2. `docker compose run --rm playwright node tests/visual/lighthouse.mjs / /napravleniya/kashpo/kruglye/plate /napravleniya/skami/lines/sk-ys-003 /napravleniya/kashpo/kvadratnye-i-pryamougolnye/box`
   — CLS `/` mobile ≤ 0,01; карточки не хуже замера в [spec.md](spec.md) (допуск 0,01).
3. `make lighthouse` — «ухудшений нет»; `make test-frontend` — зелёный, снапшоты без расхождений.
4. http://localhost:8080 в чистом профиле: плашка внизу, вид прежний; «Принять» — плашка скрыта, после перезагрузки не появляется.
