# Implementation Plan: Товар без фото

**Branch**: `031-product-without-photo` | **Date**: 2026-12-08 | **Spec**: [spec.md](spec.md)

## Summary

Сейчас: вьюхи сами собирают адрес фото `asset('storage/' . str_replace('public/', '', $img->image))`; на
`$product->mainImage()` = null карточка (`$firstImage->color`) и «Другие формы» (`$rand_product->mainImage()->image`)
падают; списки дают `src=""`; пропавший файл — сломанная картинка. `DELETE /images/{image}/delete`
(`Admin\ImageController::destroy`, `Request`) удаляет и последнее фото товара. `UpdateProductRequest` для
скамейки запрещает 1 существующее + 1 новое.

Правка:
1. Заглушка `public/elitvid_assets/redesign/images/no-photo.webp` — логотип (PNG из `logo.svg`) по центру на #1a1b20, 800×600, генерируется один раз GD и коммитится.
2. `Image::url()` — адрес файла, если он есть на диске `public`, иначе заглушка. `Product::mainImageUrl()` — `mainImage()?->url()` или заглушка. Адреса фото товаров во вьюхах (карточки, галерея, «Другие формы», `urns`, `collection-page`, `plants`, `flowers`) и в `CartService` — через них.
3. Карточки: `$firstImage?->color` / `?->texture`; og:image — только если фото есть и файл на месте (`Image::fileExists()`), иначе по умолчанию (030).
4. `DeleteImageRequest` (новый Form Request) для `ImageController::destroy`: фото товара (`imageable` — `Product`) и оно последнее → ошибка `image`. Остальные фото — без изменений.
5. `UpdateProductRequest` (скамейка): новых > 1 → ошибка; 1 новое при существующем — разрешено. `ProductService::update`: для скамейки с новым фото — сохранить новое, затем удалить старые (в той же транзакции).

## Technical Context

**Language/Version**: PHP 8.5, Laravel 13, Blade, GD (WebP)
**Testing**: `tests/Feature/ProductWithoutPhotoTest.php` до кода (Storage::fake('public')); затем `make test`, Pint, PHPStan, `make test-frontend`, `make lighthouse`
**Constraints**: без зависимостей и миграций

## Constitution Check

| Принцип | Статус | Как соблюдается |
|---------|--------|-----------------|
| I. Слои | ✅ | валидация — Form Request (`DeleteImageRequest`, `UpdateProductRequest`), замена — `ProductService` |
| II. Логика на бэкенде | ✅ | «есть ли фото» решают модели (`url()`, `mainImageUrl()`), вьюхи берут готовый адрес |
| III. Стек | ✅ | зависимостей нет |
| IV. Роли | ✅ | маршрут удаления остаётся под `deny.roles:viewer` |
| V. Тесты | ✅ | тесты краснеют до правки |
| VIII. Минимальность | ✅ | два метода моделей, один Form Request, правка вьюх по месту |
| IX. Безопасность | ✅ | тесты: viewer, чужое фото блога, последнее фото, два файла у скамейки |
