# Implementation Plan: Кнопки корзины без перезагрузки

**Branch**: `039-cart-without-reload` | **Date**: 2026-12-09 | **Spec**: [spec.md](spec.md)

## Summary

Новый компонент `x-elitvid.cart-toggle` выводит обе формы товара («добавить» → `cart.add`,
«удалить» → `cart.update` с `quantity=0`), лишняя — с `hidden`; у форм `data-cart-product`.
`redesign.js` перехватывает submit таких форм, шлёт `fetch` с `Accept: application/json`, при 2xx
переключает `hidden` у всех форм товара и переводит фокус; иначе — `form.submit()` (старое поведение).
`CartController::update` при `expectsJson()` отвечает JSON. Компонент встаёт в `cart-buttons`,
`flowers`, `plants`. Страница корзины не трогается.

## Constitution Check

- I. Слои: контроллер меняет только формат ответа, сервис тот же. PASS.
- II. Правила корзины — на бэкенде (`AddToCartRequest`); при отказе — обычная отправка, сообщение сервера. PASS.
- III. Без новых библиотек: `fetch`, `FormData`. PASS.
- V. Тесты: JSON удаления, обе формы и `hidden` на страницах, гость/выключенный товар — 422 JSON. PASS.

## Files

```text
app/Http/Controllers/CartController.php
resources/views/components/elitvid/cart-toggle.blade.php (новый), cart-buttons.blade.php
resources/views/elitvid/site/{flowers,plants}.blade.php
public/elitvid_assets/redesign/{redesign.js,redesign.css}, layouts/elitvid/elitvid.blade.php (?v=)
tests/Feature/CartWithoutReloadTest.php, PlantsPageTest.php, FlowersPageTest.php
docs/human/katalog.md, docs/ai/SERVICE_MAP.md
```
