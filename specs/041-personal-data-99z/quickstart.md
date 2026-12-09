# Quickstart: проверка спеки 041

Стенд http://localhost:8080 поднят (`make init`), `php artisan mails:secure-files` выполнена.

## Автотесты
```bash
docker compose exec php ./vendor/bin/phpunit --filter 'MailAttachmentAccess|Consent|LegalLinks|LoginThrottle|FeedbackForm|CartOrder|Authentication|RouteRegistry'
```
Затем полный `make test`, Pint по изменённым файлам, `make test-frontend`.

## Руками на стенде
1. Админка → Страницы → создать две статические страницы по черновику (`docs/superpowers/specs/2026-12-09-privacy-policy-draft.md`), slug из `config/legal.php`.
2. Главная → подвал → обе ссылки открываются; 320/768/1440 без горизонтальной прокрутки.
3. DevTools → Network: при загрузке страницы нет запросов к `recaptcha`.
4. «Оставить заявку» без галочки → ошибка у галочки, запросов к recaptcha и `/send_mail` нет. С галочкой и файлом → «Письмо успешно отправлено».
5. Адрес `/storage/files/<имя>` в приватном окне → 404. Админка (manager) → Заявки → файл скачивается с исходным именем. Viewer → редирект назад с сообщением «Для вашего аккаунта это действие недоступно».
6. Корзина → заказ без галочки → ошибка; с галочкой → «Заявка принята».
7. «Настройки cookie» → «Отказаться» → перезагрузка → нет запросов к mc.yandex.ru и googletagmanager.
8. 6 неверных паролей на /login → сообщение о паузе на русском.
