# Quickstart: проверка «Растений»

1. `docker compose up -d`; `docker exec php_elitvid php artisan migrate`.
2. `make test` — зелёный, в том числе `PlantsPageTest`, `PlantsAdminTest`.
3. Админка: войти (`ADMIN_EMAIL`/`ADMIN_PASSWORD` из `.env`), «Растения» → «Добавить растение»:
   создать 11 растений с фото, L/W/H, артикулом; одно выключить, одно изменить (новое фото), одно удалить.
4. http://localhost:8080/napravleniya/rasteniya: 10 строк, пагинация; страница 2 — остальные;
   `?page=99` → 404; выключенного нет.
5. «Добавить в корзину» в строке → кнопка «Удалить»; /cart — фото, название, L/W/H, артикул; «Удалить» в строке — убрано.
6. «Контент страниц» → «Растения»: «Описание категории» и галерея → видны под списком.
7. Каталог (главная) и подвал: «Растения» ведёт на страницу.
8. Ширины 320/768/1440, `make test-frontend`, `docker compose run --rm playwright node tests/visual/lighthouse.mjs /napravleniya/rasteniya` ≥ 95.
