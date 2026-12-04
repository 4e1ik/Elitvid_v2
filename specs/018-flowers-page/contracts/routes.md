# Contracts: маршруты

| Метод | Адрес | Имя | Доступ | Результат |
|-------|-------|-----|--------|-----------|
| GET | /napravleniya/cvety | flowers | все | страница; `?page=N` > последней → 404 |
| GET | /admin/flowers | admin_flowers.index | admin, manager, viewer | список |
| GET | /admin/flowers/create | admin_flowers.create | admin, manager, viewer | форма |
| GET | /admin/flowers/{flower}/edit | admin_flowers.edit | admin, manager, viewer | форма |
| POST | /admin/flowers | admin_flowers.store | не viewer | redirect на список |
| PUT | /admin/flowers/{flower} | admin_flowers.update | не viewer | redirect на список |
| DELETE | /admin/flowers/{flower} | admin_flowers.destroy | admin | redirect на список |

Поля формы: `name`, `size`, `article`, `active`, `image`.
