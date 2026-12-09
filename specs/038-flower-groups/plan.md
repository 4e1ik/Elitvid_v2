# Implementation Plan: «Цветы» — группы и попап

**Branch**: `038-flower-groups` | **Date**: 2026-12-08 | **Spec**: [spec.md](spec.md)

## Summary

Новая таблица `flower_groups` (название); у `flowers` — обязательный `flower_group_id`
(внешний ключ без каскада: непустую группу удалить нельзя). Миграция переносит каждый существующий
цветок в свою группу с его названием. Публичная страница пагинирует группы (10), у группы — включённые
виды по порядку добавления. Строка выводит все виды разметкой, видим один (`hidden` у остальных) —
без JS работает первый. Стрелки, попап (клон показанного вида) и возврат к виду после корзины
(`sessionStorage`) — в `redesign.js`. Светлый фон — обёртка `rd-light` только на «Цветах».

## Technical Context

**Language/Version**: PHP 8.5, Laravel 13, Blade, ванильный JS в `redesign.js`
**Primary Dependencies**: новых нет
**Storage**: MariaDB — `flower_groups`, `flowers.flower_group_id`
**Testing**: `tests/Feature/FlowersPageTest.php`, `FlowersAdminTest.php`, новый `FlowerGroupsAdminTest.php`
**Constraints**: без горизонтальной прокрутки на 320/768/1440; базовая линия PHPStan не растёт

## Constitution Check

- I. Слои: группы — Controller → `FlowerGroupRequest::toData()` → `FlowerGroupData` → Service → Repository. PASS.
- II. Видимость группы (есть включённые виды) и `in_cart` считает бэкенд. PASS.
- III. Новых библиотек нет. PASS.
- IV. Роли: чтение — как раздел «Цветы», запись — `deny.roles:viewer`, удаление — `role.access:admin`. PASS.
- V. Тесты до кода: страница по группам, группа без включённых видов, пагинация групп, CRUD групп, отказ удалить непустую, viewer, HTML/длина, цветок без группы и с чужим id. PASS.
- VI. Развилки заданы владельцу 2026-12-08, ответы в spec.md. PASS.
- VII. Документация: `SERVICE_MAP`, `CONSTITUTION`, `docs/routes.md`, `docs/human`. PASS.

## Files

```text
database/migrations/2026_12_08_100000_create_flower_groups_table.php
app/Models/FlowerGroup.php, app/Models/Flower.php (group())
app/DTO/FlowerGroupData.php, app/DTO/FlowerData.php (+groupId)
app/Http/Requests/FlowerGroupRequest.php, CreateFlowerRequest.php (+flower_group_id)
app/Http/Controllers/Admin/FlowerGroupController.php, Admin/FlowerController.php (группы в форму и список)
app/Services/Admin/FlowerGroupService.php, app/Repositories/Admin/FlowerGroupRepository.php
app/Repositories/Admin/FlowerRepository.php (flower_group_id), app/Repositories/FlowerRepository.php (группы)
app/Services/FlowerService.php, app/Http/Controllers/FlowerController.php
routes/web.php, docs/routes.md
resources/views/elitvid/site/flowers.blade.php
resources/views/elitvid/admin/flowers/{index,form,group-form}.blade.php
public/elitvid_assets/redesign/{redesign.css,redesign.js}, layouts/elitvid/elitvid.blade.php (?v=)
tests/Feature/FlowersPageTest.php, FlowersAdminTest.php, FlowerGroupsAdminTest.php
```

## Routes (админка)

| Метод | Путь | Имя | Доступ |
|---|---|---|---|
| GET | /admin/flower-groups/create | admin_flower_groups.create | как «Цветы» |
| GET | /admin/flower-groups/{flowerGroup}/edit | admin_flower_groups.edit | как «Цветы» |
| POST | /admin/flower-groups | admin_flower_groups.store | не viewer |
| PUT | /admin/flower-groups/{flowerGroup} | admin_flower_groups.update | не viewer |
| DELETE | /admin/flower-groups/{flowerGroup} | admin_flower_groups.destroy | admin |

Список групп — на `admin_flowers.index`, отдельного маршрута нет.
