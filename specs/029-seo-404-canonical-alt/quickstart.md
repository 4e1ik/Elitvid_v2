# Quickstart: 029

1. `make test` — `SeoBasicsTest` и весь набор зелёные.
2. http://localhost:8080/napravleniya/nesushhestvuet — 404, страница «не найдено».
3. http://localhost:8080/napravleniya/kashpo?utm_source=x — в исходнике один canonical без `?utm_source`.
4. Карточка скамьи — один canonical; alt фото непустые.
5. `make test-frontend`, `make lighthouse` — без ухудшений.
