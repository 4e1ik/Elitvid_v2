# Quickstart: 030

1. `make test` — `SeoOpenGraphTest` и весь набор зелёные.
2. http://localhost:8080/napravleniya/urny/<slug>?utm_source=x — `og:image` = фото урны, `og:url` без метки.
3. http://localhost:8080/napravleniya/skami/lines — `og:image` = `lines-hero.webp`, BreadcrumbList из 4 пунктов.
4. Главная — `og:image` = `hero.webp`, Organization одна, BreadcrumbList нет.
5. Все `og:image` открываются (200); `make test-frontend`, `make lighthouse` без ухудшений.
