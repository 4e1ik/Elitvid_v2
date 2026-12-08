# Research: 029

- **Canonical для постраничных списков** — Decision: сохранять `page`. Rationale: каждая страница списка
  самостоятельна (рекомендация Google), склейка скрыла бы товары. Alternatives: canonical на первую страницу — отвергнут.
- **Где проверять 404** — Decision: до `try` в контроллере. Rationale: `HttpException` не попадёт в
  `WebResponse::error` и не запишется в лог как ошибка. Alternatives: `firstOrFail` внутри `try` — шум в логе.
- **Пустое описание** — Decision: `?:` вместо `??`. Rationale: в базе бывает и `null`, и пустая строка; образец уже есть в `plants`/`flowers`.
