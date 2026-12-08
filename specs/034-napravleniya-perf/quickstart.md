# Quickstart: проверка спеки 034

1. `docker exec -e XDEBUG_MODE=off -w /var/www/html php_elitvid ./vendor/bin/phpunit --filter SwiperAssetsTest`
2. `docker compose run --rm playwright node tests/visual/lighthouse.mjs /napravleniya` — performance mobile выше 83;
   в запросах нет `swiper-bundle`.
3. `make lighthouse` — без ухудшений; `make test-frontend` — зелёный.
4. Стенд http://localhost:8080: `/` (партнёры, «Больше примеров»), `/napravleniya/kashpo` («Примеры работ»), карточка
   кашпо (похожие товары) — слайдеры листаются, консоль без ошибок; `/napravleniya` — плитки чёткие на 320/768/1440.
