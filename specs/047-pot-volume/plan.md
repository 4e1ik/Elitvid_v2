# Implementation Plan: Литраж кашпо

**Branch**: `047-pot-volume` | **Date**: 2026-12-24 | **Spec**: [spec.md](spec.md)

**Input**: Feature specification from `/specs/047-pot-volume/spec.md`

## Summary

У каждого размера кашпо появляется необязательный литраж в том же наборе вариантов, где уже лежат размер, вес и цена. Админка кашпо принимает строку до 6 символов. Страница товара показывает колонку «Литраж» между размером и весом, если литраж есть хотя бы у одного размера. Корзина и письмо дописывают литраж выбранного размера. Текстовые колонки кашпо, скамейки и урны разделяются линиями. Кнопки строки размера у кашпо и скамеек — 28 px. Текущие кашпо не заполняются.

## Technical Context

**Language/Version**: PHP 8.5, Laravel 13, Blade, CSS
**Primary Dependencies**: нет новых
**Storage**: JSON вариантов кашпо, без новой таблицы и без миграции данных
**Testing**: PHPUnit (`PotVolumeTest`, правки `CartPageTest` / `CartOrderTest` только если проверка колонок корзины этого требует)
**Target Platform**: публичный сайт и админка, http://localhost:8080
**Project Type**: веб-приложение Blade
**Constraints**: без новых библиотек сайта; поднять `?v=` у CSS; `style.css` собирается из `style.scss`; пробелы в литраже — значение, не пустота
**Scale/Scope**: формы и списки кашпо, страница кашпо, корзина, письмо заказа, линии у скамеек и урн, кнопки строки размера

## Constitution Check

- I. Сохранение товара уже идёт через существующий `ProductService` без нового слоя. Новых контроллеров нет. PASS.
- II. Показ колонки «Литраж» на странице кашпо считает сервер: есть ли непустая строка хотя бы у одного размера. Blade не решает это сам. В корзине колонка зависит от выбранного размера. PASS.
- III. Новых библиотек сайта нет. PASS.
- IV. Пишущие маршруты товаров уже закрыты для `viewer`. Новых маршрутов нет. PASS.
- V. Сначала тесты, затем код. Вёрстка 320/768/1440. PASS.
- VIII. Одно поле в существующих формах, без новой модели. PASS.
- IX. Проверка длины, отказ гостю и `viewer`, опасный ввод. PASS.

Повтор после проектирования: нарушений нет.

## Project Structure

### Documentation (this feature)

```text
specs/047-pot-volume/
├── plan.md
├── research.md
├── data-model.md
├── quickstart.md
├── contracts/
└── tasks.md
```

### Source Code (repository root)

```text
app/Http/Requests/{Create,Update}ProductRequest.php
app/Http/Controllers/PotController.php
app/Services/CartService.php
resources/views/includes/elitvid/admin/{create,update}_pot_form.blade.php
resources/views/elitvid/admin/pots/{pots_round,pots_square_rectangular}.blade.php
resources/views/elitvid/site/pots/pot_product_page.blade.php
resources/views/elitvid/site/benches/bench_product_page.blade.php
resources/views/elitvid/site/urns/urn_product_page.blade.php
resources/views/elitvid/site/cart.blade.php
public/elitvid_assets/newDesign/newDesign/{style.scss,style.css}
public/elitvid_assets/redesign/redesign.css
resources/views/layouts/elitvid/elitvid.blade.php
tests/Feature/PotVolumeTest.php
docs/human/katalog.md
docs/human/zayavki.md
docs/ai/CONSTITUTION.md
```

**Structure Decision**: один репозиторий Laravel. Литраж живёт в существующих вариантах кашпо. Отдельный модуль не заводится.

## Files

Список выше. `tasks.md` появится на шаге задач.

## Complexity Tracking

Нарушений конституции нет.
