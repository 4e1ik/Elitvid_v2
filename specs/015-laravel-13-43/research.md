# Research: Обновление Laravel

Факты сняты 2026-12-03: установлено `laravel/framework` v13.42.0, `laravel/horizon` v5.51.0, ограничение `^13.0`.

## R1. Версия и объём обновления
- **Decision**: v13.45.0 (выпуск 2026-12-01) — решение владельца. Команда
  `composer update laravel/framework --with laravel/framework:13.45.0`.
- **Rationale**: пробный прогон (`--dry-run`) — меняется только `laravel/framework`; то же для 13.43.0.
  10 advisories от 2026-12-03 закрыты с 13.43.0 (выпуск 2026-11-17); 13.44–13.45 добавляют исправления
  (MAC по всем ключам шифрования, отмена «доверять всем адресам» в TrustProxies, SVG в `dimensions`).
- **Advisories**: GitHub Security Advisories на `laravel/framework@13.45.0` — 0 записей (2026-12-03).
- **Alternatives**: 13.43.0 — минимальный шаг; `--with-all-dependencies` — тронул бы чужие пакеты, запрещено.

## R2. Что из изменений 13.43–13.45 касается сайта (по коду)
| Изменение фреймворка | Где в Elitvid | Риск | Чем проверяется |
|---|---|---|---|
| email по RFC 5321 | `MailRequest`, `PlaceOrderRequest`, `UserRequest`, `CreateUserRequest` (`email`) | обычные адреса не меняются, отклоняются только некорректные | новый `FeedbackFormTest`, `CartOrderTest` |
| `exists`: int/bool сравниваются как строки, `where` буквально | `AddToCartRequest` (`Rule::exists('products','id')->where(fn)`) | where — замыкание, не затронут | `CartOrderTest` (6 тестов) |
| экранирование атрибутов Blade-компонентов | `resources/views/auth/*` (`<x-…>`) — Breeze, вход в админку | вывод атрибутов экранируется строже | вход в админку руками, `make test-frontend` |
| проверка файлов: пустое поле ≠ загрузка | загрузка картинок в админке (`UploadedImageRule`) | только закрывает обход | `ProductMainImageTest`, загрузка руками не нужна |
| `laravel/horizon` < 5.47 конфликтует | установлен 5.51.0 | нет | `composer update` без ошибок |
| TrustProxies: Forge/Vapor, wildcard | `App\Http\Middleware\TrustProxies` (`$proxies` пуст) | нет | `make test` |
- **Decision**: правок кода заранее не планируется; падение любой проверки → разбор, правка только для
  совместимости, с тестом.

## R3. Тест-фиксация до обновления
- **Decision**: `FeedbackFormTest` — у формы заявки (`MailController`, `MailRequest`) тестов нет, а её
  валидация email меняется. Тест: валидная заявка принимается и уходит письмом (`Mail::fake`), адрес без `@` —
  ошибка поля `email`. Пишется и проходит на 13.42, затем должен пройти на 13.45.
- **Alternatives**: только ручная отправка — не повторяется автоматически.

## R4. Исключения аудита
- **Decision**: удалить ровно 10 PKSA `laravel/framework` от 2026-12-03; 6 старых записей (laravel/framework и
  symfony/*) проверить — если 13.45.0 их тоже закрывает, `composer audit` скажет об этом, их тоже убрать с записью в отчёте.

## Итог реализации (2026-12-03)
- Снимок до: 130 пакетов в `composer.lock`; `make test` 38/38 (с новым `FeedbackFormTest`), `make lint` чисто,
  `make test-frontend` 63/63 (прогоны спеки 014 на том же коде).
- После `composer update laravel/framework --with laravel/framework:13.45.0`: изменился только
  `laravel/framework` v13.42.0 → v13.45.0; `composer.json` (`require`) не изменился.
- Аудит без списка игнора: 13.45.0 закрывает все 10 новых advisories и старую PKSA-nbbk-znnv-3y2b — удалены
  11 записей; остались 5 по symfony/* (http-kernel, mailer, routing).
- Код сайта не менялся. Ручная отправка заявки и заказа на стенде невозможна без ключей reCAPTCHA (не заданы
  в `.env`) — было так и до обновления; вопрос в `open-questions.md`.
