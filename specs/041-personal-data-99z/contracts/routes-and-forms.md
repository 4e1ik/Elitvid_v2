# Contracts: маршруты и формы

## Маршруты
| Метод | Адрес | Имя | Доступ | Было |
|---|---|---|---|---|
| GET | `/storage/files/{filename}` | `mail_attachment.show` | — | удаляется |
| GET | `/admin/mails/{mail}/file` | `admin_mails.file` | auth, `role.access:admin,manager` (viewer — редирект назад с сообщением) | новый; 200 download с исходным именем, 404 если у заявки нет файла или он пропал |
| POST | `/send_mail` | `send_mail` | все | + поле `consent` |
| POST | `/cart/order` | `cart.place` | все | + поле `consent` |
| POST | `/login` | — | все | через `LoginRequest`, 5 попыток на e-mail+IP |

## Поле `consent`
- `<input type="checkbox" name="consent" value="1">`, по умолчанию снят, рядом текст:
  «Я согласен(на) на обработку персональных данных в соответствии с <a>Политикой обработки персональных данных</a>».
- Нет или не `1` → `/send_mail`: 422 `{errors: {consent: [...]}}`; `/cart/order`: редирект назад с ошибкой `consent`.

## Публичная разметка
- Подвал (обе версии): ссылки «Политика обработки персональных данных», «Политика использования cookie», кнопка «Настройки cookie».
- Окно cookie: ссылка на политику cookie в тексте.
- До отправки формы в документе нет `<script src*="recaptcha">`.
