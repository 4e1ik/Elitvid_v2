# Contracts: 040-admin-pages-merge

## Маршруты админки (имена не меняются)
| Метод, путь | Имя | Доступ | Изменение |
|---|---|---|---|
| GET /admin/page-contents | admin_page_contents.index | все роли админки | общий список «Страницы» |
| GET /admin/page-contents/{id}/edit | admin_page_contents.edit | все роли | + поля шапки и меню |
| PUT /admin/page-contents/{id} | admin_page_contents.update | не viewer | + title, subtitle, menu_name, main_image(_description), menu_image(_description) |
| GET /admin/static_pages | static_pages.index | все роли | 302 → admin_page_contents.index |
| create/store/edit/update/destroy static_pages | без изменений | как сейчас | — |

Ответы: успех — redirect на список с flash; ошибка валидации — назад с ошибками, старая картинка не удаляется.

## Общий список
Колонки: название, тип («Страница сайта» / «Создана в админке»), действия.
- Страница сайта: «Редактировать».
- Статическая: «Редактировать», «Удалить» (только admin, как сейчас). Кнопка «Создать» → `static_pages.create`.

## Меню админки
`layouts/elitvid/admin/admin.blade.php` (два меню) и дашборд `elitvid/admin/admin.blade.php`: один пункт «Страницы» → `admin_page_contents.index`.

## Сайт
- Плитки направлений: картинка = `menuImage` страницы (если файл есть) иначе текущий webp; подпись = `menu_name` иначе текущая; alt = описание картинки меню иначе подпись.
- Шапка: H1/подзаголовок = поля страницы иначе текущие; фото = `mainImage` иначе текущий CSS-фон.
