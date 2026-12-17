# Implementation Plan: Количество в корзине по размеру

**Branch**: `043-cart-size-quantity` | **Date**: 2026-12-17 | **Spec**: [spec.md](spec.md)

## Summary

Корзина в сессии хранит у товара размеры и штуки: `product_id → {размер: штуки}`. Пустой размер — растение, цветок, урна и старая корзина. Кашпо и скамейка добавляются только с размером из ряда. Повтор того же размера увеличивает число, а не заводит вторую строку.

На карточке кашпо и скамейки общая кнопка корзины выключена (`show-cart="false"`). В строке размера — `x-elitvid.cart-qty` режим `size`: «−», иконка, «+». На «Растениях» и «Цветах» тот же компонент в режиме `plant`: три ячейки всегда, боковые кнопки при нуле невидимы, место занято. Шапка получает число штук из `CartService::count()` и обновляет его из JSON (`quantity`, `count`). Страница корзины показывает одну строку на размер. Письмо — простой HTML-список на `el_vid@mail.ru`.

## Technical Context

**Language/Version**: PHP 8.5, Laravel 13
**Primary Dependencies**: нет новых
**Storage**: сессия `cart`; заказ — прежние `orders` / `order_items` (`quantity` уже есть, размер дописывается в `product_name`)
**Testing**: PHPUnit (`CartPageTest`, `CartOrderTest`, `CartWithoutReloadTest`, `PlantsPageTest`, `FlowersPageTest`)
**Target Platform**: публичный сайт, http://localhost:8080
**Project Type**: веб-приложение Blade
**Constraints**: без новых библиотек; урны и форма заявки не меняются; адрес письма вернуть перед продом

## Constitution Check

- I. Слои: `CartController` вызывает `CartService`, проверка полей — `AddToCartRequest` / `UpdateCartRequest`. Сервис по-прежнему ходит в репозитории. PASS.
- II. Можно ли добавить размер и сколько штук — решает сервис. Blade показывает готовое число. JSON только у кнопок, которые уже ждут его (спека 039). PASS.
- III. Новых библиотек нет: те же формы и `fetch`. PASS.
- V. Тесты корзины обновлены под новое поведение и прогнаны. Pint по изменённым файлам. Браузер: кашпо CUBE, цветы, шапка, страница корзины. PASS.
- VIII. Один компонент `cart-qty` на оба режима, без второй модели. PASS.
- IX. Чужой размер — ошибка проверки. Больше 999 и меньше 0 не принимаются. PASS.

Повтор после проектирования: нарушений нет.

## Files

```text
app/Services/CartService.php
app/Http/Controllers/{Cart,Pot,Bench}Controller.php
app/Http/Requests/{AddToCart,UpdateCart}Request.php
app/Services/{Plant,Flower}Service.php
app/Providers/ViewServiceProvider.php
app/Mail/OrderMail.php
resources/views/components/elitvid/{cart-qty,cart-buttons,header}.blade.php
resources/views/elitvid/site/{pots/pot_product_page,benches/bench_product_page,plants,flowers,cart}.blade.php
resources/views/mail/order_mail.blade.php
resources/views/layouts/elitvid/elitvid.blade.php
public/elitvid_assets/redesign/{redesign.js,redesign.css}
tests/Feature/{CartPage,CartOrder,CartWithoutReload,PlantsPage,FlowersPage}Test.php
docs/human/zayavki.md
docs/ai/SERVICE_MAP.md
docs/ai/decisions/0007-korzina-po-razmeru.md
```
