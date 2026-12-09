---
description: "Tasks for 041-personal-data-99z"
---

# Tasks: Персональные данные по Закону РБ № 99-З

**Input**: `specs/041-personal-data-99z/` — plan.md, spec.md, research.md, data-model.md, contracts/routes-and-forms.md, quickstart.md
**Tests**: обязательны (конституция V, IX): тест пишется и падает до кода.
**Пути** — от корня `Elitvid_v2/`. Тесты запускаются в контейнере: `docker compose exec php ./vendor/bin/phpunit --filter <Имя>`.

## Phase 1: Setup

- [X] T001 Убедиться, что ветка `041-personal-data-99z`, стенд http://localhost:8080 открывается, полный phpunit зелёный до правок (зафиксировать число тестов)

## Phase 2: Foundational (блокирует US2 и US3)

- [X] T002 Создать `config/legal.php`: `'privacy' => 'politika-obrabotki-personalnyh-dannyh'`, `'cookies' => 'politika-cookie'` (slug двух статических страниц, research R6)

**Checkpoint**: поведение сайта не изменилось.

## Phase 3: US1 — файлы заявок не открываются посторонним (P1) 🎯 MVP

**Цель**: файл заявки лежит на диске `local` в `files/<random40>/<исходное имя>` и отдаётся только admin и manager.
**Независимая проверка**: заявка с файлом → гость получает 404 по старому адресу; manager скачивает файл с исходным именем; viewer → 403.

- [X] T003 [P] [US1] Тест `tests/Feature/MailAttachmentAccessTest.php` (fake-диски `local` и `public`, `Mail::fake()`, reCAPTCHA через `Http::fake`): (а) POST `/send_mail` с файлом `ТЗ (1).pdf` и `consent=1` → файл на `local` по пути `files/{40 символов}/ТЗ (1).pdf`, на `public` нет, `mails.file` хранит этот путь; (б) две заявки с одинаковым именем файла → разные пути, оба файла целы; (в) GET `admin_mails.file` гостем → редирект на login; viewer → редирект назад с сообщением; manager и admin → 200, `Content-Disposition` с `ТЗ (1).pdf`; (г) заявка без файла или файл удалён с диска → 404; (д) маршрута `mail_attachment.show` больше нет, GET `/storage/files/ТЗ.pdf` → 404; (е) `FeedbackMail` несёт вложение с именем `ТЗ (1).pdf`
- [X] T004 [P] [US1] Тест команды `mails:secure-files` в `tests/Feature/MailAttachmentAccessTest.php`: файл `files/old.pdf` на `public` и заявка с `file = 'files/old.pdf'` → после запуска команды файла на `public` нет, на `local` он в `files/{random40}/old.pdf`, `mails.file` обновлён; файл без заявки тоже перенесён; повторный запуск — «Перенесено файлов: 0»
- [X] T005 [US1] `app/Http/Controllers/MailController.php`: сохранять файл `Storage::disk('local')->putFileAs('files/'.Str::random(40), $file, $originalName)`; остальное без изменений (Complexity Tracking плана)
- [X] T006 [US1] `app/Mail/FeedbackMail.php`: вложение `Attachment::fromStorageDisk('local', $path)->as(basename($path))`
- [X] T007 [US1] `app/Services/MailAttachmentDownloader.php`: `download(Mail $mail): StreamedResponse` — 404 при пустом `file` или отсутствии файла на `local`, иначе `download($mail->file, basename($mail->file))`
- [X] T008 [US1] `app/Http/Controllers/Admin/MailController.php`: метод `file(Mail $mail, MailAttachmentDownloader $downloader)`; `routes/web.php`: `GET /admin/mails/{mail}/file` → `admin_mails.file` внутри группы `role.access:admin,manager`; удалить маршрут `/storage/files/{filename}` и `app/Http/Controllers/MailAttachmentController.php`
- [X] T009 [US1] `resources/views/elitvid/admin/mails/index.blade.php`: ссылка на файл → `route('admin_mails.file', $mail)`, текст — `basename($mail->file)`
- [X] T010 [US1] Команда `app/Console/Commands/SecureMailFiles.php` (`mails:secure-files`): для каждого файла `public:files/*` — `local:files/{Str::random(40)}/{имя}`, удалить с `public`, обновить `mails.file` с совпадающим путём (research R2: миграция в тестах трогала файлы стенда)
- [X] T011 [US1] Прогнать T003–T004 и `FeedbackFormTest` — зелёные; выполнить `mails:secure-files` на стенде; шаг для прода — в `admin-changes-prod.md`

**Checkpoint**: файлы закрыты, письмо и админка работают.

## Phase 4: US2 — явное согласие перед отправкой (P1)

**Цель**: одна неотмеченная галочка в форме заявки и корзине; без неё сервер отклоняет, reCAPTCHA не грузится.
**Независимая проверка**: «Отправить» без галочки → ошибка, нет запросов к recaptcha и `/send_mail`.

- [X] T012 [P] [US2] Тест `tests/Feature/ConsentTest.php`: (а) `/send_mail` без `consent` → 422, `errors.consent` = «Отметьте согласие на обработку персональных данных.», письма нет, записи `mails` нет; (б) `consent=0` → то же; (в) `consent=1` → 200; (г) `/cart/order` без `consent` → редирект назад с ошибкой `consent`, заказа нет; с `consent=1` → «Заявка принята»; (д) главная и корзина содержат `name="consent"` без `checked` и ссылку на `route('static_page', ['slug' => config('legal.privacy')])`; (е) HTML главной не содержит `recaptcha/api.js` в `afterLoad` (строка `load(RECAPTCHA)` встречается только внутри `recaptchaReady`)
- [X] T013 [US2] Обновить `tests/Feature/FeedbackFormTest.php` и `tests/Feature/CartOrderTest.php`: в валидные данные добавить `'consent' => '1'` (причина: новое обязательное поле спеки 041)
- [X] T014 [P] [US2] `app/Http/Requests/MailRequest.php` и `app/Http/Requests/PlaceOrderRequest.php`: правило `'consent' => 'accepted'`, сообщение `consent.accepted` = «Отметьте согласие на обработку персональных данных.»
- [X] T015 [US2] `resources/views/includes/elitvid/popup_application.blade.php`: вместо абзаца «Отправляя заявку…» — `<label><input type="checkbox" name="consent" value="1"> Я согласен(на) на обработку персональных данных в соответствии с <a href="{{ route('static_page', ['slug' => config('legal.privacy')]) }}" target="_blank">Политикой обработки персональных данных</a></label>` и блок `.form_error` для `consent`
- [X] T016 [US2] `resources/views/elitvid/site/cart.blade.php`: та же галочка и `@error('consent')`; в `submitOrder()` — если галочка снята, показать ошибку у неё и выйти до `recaptchaReady()`
- [X] T017 [US2] `resources/views/layouts/elitvid/elitvid.blade.php`: в `onClick()` — проверка галочки до `recaptchaReady()` с той же ошибкой через `showErrors({consent: [...]})`; в `afterLoad()` удалить `load(RECAPTCHA)` (research R5)
- [X] T018 [P] [US2] `public/elitvid_assets/redesign/redesign.css`: стиль строки галочки в `.rd-form` и в корзине (чекбокс ≥ 20 px, текст переносится, без горизонтальной прокрутки на 320 px)
- [X] T019 [US2] Прогнать `ConsentTest`, `FeedbackFormTest`, `CartOrderTest` — зелёные

**Checkpoint**: без согласия заявки и заказы не уходят, reCAPTCHA до отправки не грузится.

## Phase 5: US3 — посетитель читает политики (P2)

**Цель**: две статические страницы, ссылки в подвале и окне cookie.
**Независимая проверка**: подвал любой страницы → обе ссылки открываются.

- [X] T020 [P] [US3] Тест `tests/Feature/LegalLinksTest.php`: (а) главная содержит ссылки на обе политики (`config('legal.privacy')`, `config('legal.cookies')`) в подвале и ссылку на политику cookie в `.cookie-consent`; (б) активная статическая страница без главной картинки открывается со статусом 200 и показывает `content`; (в) статические страницы политик не попадают в плитки направлений главной
- [X] T021 [US3] `resources/views/elitvid/site/static_page.blade.php`: блок `.stages .image` выводить только если есть главная картинка (сейчас `->first()->image` падает на null)
- [X] T022 [US3] `resources/views/components/elitvid/footer.blade.php`: в обеих версиях подвала (десктоп и `.rd-footer__mobile`) ссылки «Политика обработки персональных данных» и «Политика использования cookie»
- [X] T023 [US3] `resources/views/layouts/elitvid/elitvid.blade.php`: в `.cookie-consent__text` ссылка «Политика использования cookie»
- [X] T024 [P] [US3] `public/elitvid_assets/redesign/redesign.css`: блок юридических ссылок в `.rd-footer`; текст статьи на странице политики читается на 320/768/1440
- [X] T025 [US3] Завести в админке две статические страницы по черновику `docs/superpowers/specs/2026-12-09-privacy-policy-draft.md` (slug из `config/legal.php`, текст без пометок `(!)` для реализованного; `[[…]]` оставить до ответа владельца); шаги записать в `admin-changes-prod.md`, текст — в `prod-uploads/041-personal-data-99z/`

## Phase 6: US4 — изменить выбор по cookie (P2)

**Цель**: кнопка «Настройки cookie» в подвале снова открывает окно.
**Независимая проверка**: «Принять» → «Настройки cookie» → «Отказаться» → перезагрузка → нет запросов к mc.yandex.ru и googletagmanager.

- [X] T026 [P] [US4] Тест в `tests/Feature/LegalLinksTest.php`: подвал содержит кнопку `data-cookie-settings` с текстом «Настройки cookie»
- [X] T027 [US4] `resources/views/components/elitvid/footer.blade.php`: `<button type="button" data-cookie-settings>Настройки cookie</button>` в обеих версиях подвала
- [X] T028 [US4] `resources/views/layouts/elitvid/elitvid.blade.php`: клик по `[data-cookie-settings]` снимает `hidden` с `.cookie-consent`; существующий обработчик сохраняет выбор; cookie не удаляются (ответ владельца)

## Phase 7: US5 — лимит попыток входа (P3)

**Цель**: 5 неудачных попыток → пауза с сообщением на русском.
**Независимая проверка**: 6-я попытка, даже с верным паролем, отклонена.

- [X] T029 [P] [US5] Тест `tests/Feature/Auth/LoginThrottleTest.php`: 5 неверных паролей → 6-я с верным паролем отклонена, `assertGuest`, ошибка `email` содержит «Слишком много попыток»; после `RateLimiter::clear` вход проходит; неверный пароль → редирект на `login` с ошибкой `email` и старым вводом
- [X] T030 [US5] Создать `lang/ru/auth.php`: `failed` = «Неверный e-mail или пароль.», `throttle` = «Слишком много попыток входа. Повторите через :seconds сек.»
- [X] T031 [US5] `app/Http/Requests/Auth/LoginRequest.php`: `protected $redirectRoute = 'login';` `app/Http/Controllers/Admin/Auth/LoginController.php`: `login(LoginRequest $request)` — уже вошёл → `admin`; иначе `$request->authenticate()`, `session()->regenerate()`, редирект на `admin`
- [X] T032 [US5] Прогнать `LoginThrottleTest` и `tests/Feature/Auth/AuthenticationTest.php` — зелёные

## Phase 8: Polish & Cross-Cutting

- [X] T033 [P] `docs/routes/public.md` и `docs/routes/admin.md`: убрать `/storage/files/{filename}`, добавить `/admin/mails/{mail}/file`; `RouteRegistryTest` зелёный
- [X] T034 [P] `docs/ai/decisions/0004-storonnie-skripty-i-cookies.md`: reCAPTCHA грузится только при отправке с согласием; кнопка «Настройки cookie». Новое `docs/ai/decisions/0006-fajly-zayavok-i-soglasie.md`: закрытый диск, выдача по id, одна галочка без слов о загранице (решение владельца)
- [X] T035 [P] `docs/ai` и `docs/human` по разделу «После изменений» `app/AGENTS.md`: где файлы заявок, как менеджеру их скачать, где править политики
- [X] T036 Полный phpunit зелёный; Pint по изменённым файлам чистый; `make test-frontend` без новых нарушений
- [X] T037 Проход на стенде по `quickstart.md`, шаги 1–8: адрес, роль, что нажато, что на экране; скриншоты 320/768/1440 подвала, формы заявки, корзины и страницы политики
- [X] T038 `open-questions.md` п. 17–21 актуальны; выдать владельцу список того, что блокирует выкладку политики (`[[…]]`)
- [X] T039 `scripts/stop-checks.sh < /dev/null`: граф пересобран, `check-docs.sh` зелёный

## Dependencies & Execution Order

- Phase 1 → Phase 2 → истории. US1 и US5 от Phase 2 не зависят.
- US2 зависит от T002 (ссылка у галочки). US3 зависит от T002. US4 правит тот же подвал, что US3, — после T022.
- `elitvid.blade.php` правят T017, T023, T028 — последовательно. `footer.blade.php` — T022, T027 последовательно.
- Polish — после всех историй.

## Parallel Examples

- US1: T003 и T004 (один файл теста — писать подряд), затем T005–T007 в разных файлах можно вести параллельно.
- Между историями: US1 (бэкенд файлов), US5 (вход) и T014 (правила согласия) — разные файлы, параллельно.
- Тесты [P]: T003, T012, T020, T029 — разные файлы.

## Implementation Strategy

1. MVP — US1 (утечка файлов закрыта): Phase 1 → T005–T011.
2. US2 (согласие и reCAPTCHA) — вторая выкладка вместе с US3, потому что ссылка у галочки ведёт на политику.
3. US3 + US4 — страницы политик и настройки cookie; на прод только после снятия `[[…]]`.
4. US5 — в любой момент, независимо.
